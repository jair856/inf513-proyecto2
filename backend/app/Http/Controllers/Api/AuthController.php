<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\Docente;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Inicio de sesión con control de acceso por rol (HU-01, CU-01).
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = null;
        $docente = null;
        $activeCargo = 'docente_afiliado';
        $inputPassword = trim((string) $request->password);
        $codigoInput = $request->filled('codigo')
            ? mb_strtoupper(trim((string) $request->input('codigo')))
            : null;

        // 0. Acceso por código único de acceso o por número de registro del docente.
        if ($codigoInput !== null) {
            $user = User::where('is_active', true)
                ->whereRaw('UPPER(TRIM(codigo_acceso)) = ?', [$codigoInput])
                ->first();

            if (! $user) {
                $docente = Docente::whereRaw('UPPER(TRIM(codigo_docente)) = ?', [$codigoInput])->first();

                if ($docente) {
                    $user = User::where('docente_id', $docente->id)->first();
                }
            }

            if ($user) {
                $activeCargo = $user->cargo ?? 'docente_afiliado';
            }
        }

        // 1. Acceso Directiva: Por selección de cargo (Presidente, Secretario/a General, Secretario/a de Hacienda)
        if ($codigoInput === null && $request->filled('cargo') && in_array(trim($request->cargo), ['presidente', 'secretario_general', 'secretario_hacienda'])) {
            $cargo = trim($request->cargo);
            $activeCargo = $cargo;

            // Buscar entre los usuarios activos que tengan este cargo
            $candidates = User::where('cargo', $cargo)
                ->where('is_active', true)
                ->with('docente')
                ->get();

            // Solo el hash almacenado decide si la contraseña es válida.
            $user = $candidates->first(
                fn (User $cand) => Hash::check($inputPassword, $cand->password)
            );
        }

        // 2. Acceso Docente: Por Número de Registro o Código de Docente y CI
        if ($codigoInput === null && ! $user && ($request->filled('numero_registro') || $request->filled('registro') || $request->input('modo_acceso') === 'docente')) {
            $activeCargo = 'docente_afiliado';
            $regInput = trim($request->input('numero_registro') ?? $request->input('registro') ?? '');
            $regClean = strtolower($regInput);
            $digitsOnly = preg_replace('/\D/', '', $regInput);

            // 2.1 Buscar docente por código de docente o CI
            $docente = Docente::where(function ($q) use ($regClean, $digitsOnly) {
                if (! empty($regClean)) {
                    $q->whereRaw('LOWER(TRIM(codigo_docente)) = ?', [$regClean])
                        ->orWhereRaw('LOWER(TRIM(ci)) = ?', [$regClean]);
                }
                if (! empty($digitsOnly)) {
                    $q->orWhereRaw('LOWER(TRIM(codigo_docente)) LIKE ?', ["%{$digitsOnly}%"])
                        ->orWhereRaw('LOWER(TRIM(ci)) = ?', [$digitsOnly]);
                }
            })->first();

            if ($docente) {
                $userQuery = User::where('docente_id', $docente->id);

                if (is_string($docente->email) && trim($docente->email) !== '') {
                    $userQuery->orWhereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($docente->email))]);
                }

                $user = $userQuery->first();

                if (! $user && is_string($docente->ci) && trim($docente->ci) !== '') {
                    $user = User::where('ci', $docente->ci)->first();
                }
            }

            // 2.2 Si no se encontró por docente, buscar directamente en User por CI
            if (! $user && ! empty($regInput)) {
                $user = User::where(function ($q) use ($regInput, $digitsOnly) {
                    $q->where('ci', $regInput);
                    if (! empty($digitsOnly)) {
                        $q->orWhere('ci', $digitsOnly);
                    }
                })->first();
                if ($user && $user->docente) {
                    $docente = $user->docente;
                }
            }
        }

        // 3. Soporte por email o alias (compatibilidad con tests)
        if ($codigoInput === null && ! $user && $request->filled('email')) {
            $input = strtolower(trim($request->email));

            if (in_array($input, ['presidente', 'secretario_general', 'secretario_hacienda'])) {
                $user = User::where('cargo', $input)->where('is_active', true)->first();
                $activeCargo = $user->cargo ?? $input;
            } else {
                $aliases = [
                    'admin' => 'presidente@aupfich.org',
                    'admin@aupfich.org' => 'presidente@aupfich.org',
                    'presidente' => 'presidente@aupfich.org',
                    'general' => 'general@aupfich.org',
                    'hacienda' => 'hacienda@aupfich.org',
                    'docente' => 'docente.aldia@aupfich.org',
                ];

                $targetEmail = $aliases[$input] ?? $input;

                $user = User::whereRaw('LOWER(TRIM(email)) = ?', [$targetEmail])->first();

                // Probar también si el input ingresado es el código de docente
                if (! $user) {
                    $docente = Docente::whereRaw('LOWER(TRIM(codigo_docente)) = ?', [$input])
                        ->orWhereRaw('LOWER(TRIM(ci)) = ?', [$input])
                        ->first();
                    if ($docente) {
                        $userQuery = User::where('docente_id', $docente->id);

                        if (is_string($docente->email) && trim($docente->email) !== '') {
                            $userQuery->orWhere('email', $docente->email);
                        }

                        $user = $userQuery->first();
                    }
                }
                $activeCargo = $user->cargo ?? 'docente_afiliado';
            }
        }

        // Vincular docente automáticamente al usuario si no lo tenía y existe coincidencia por CI
        if ($user && ! $user->docente_id) {
            $hasUserCi = is_string($user->ci) && trim($user->ci) !== '';
            $hasUserEmail = is_string($user->email) && trim($user->email) !== '';

            if ($hasUserCi || $hasUserEmail) {
                $linkedDocente = Docente::query()
                    ->where(function ($query) use ($user, $hasUserCi, $hasUserEmail): void {
                        if ($hasUserCi) {
                            $query->where('ci', $user->ci);
                        }
                        if ($hasUserEmail) {
                            $emailMethod = $hasUserCi ? 'orWhereRaw' : 'whereRaw';
                            $query->{$emailMethod}('LOWER(TRIM(email)) = ?', [strtolower(trim($user->email))]);
                        }
                    })
                    ->first();
                if ($linkedDocente) {
                    $user->docente_id = $linkedDocente->id;
                    $user->save();
                }
            }
        }

        // Validar contraseña únicamente contra el hash almacenado.
        $passwordValid = $user !== null && Hash::check($inputPassword, $user->password);

        // Si las credenciales son incorrectas, mostrar error indicando el campo afectado
        if (! $user || ! $passwordValid || ! $user->is_active) {
            AuditoriaService::registrar(
                'Inicio de sesión fallido',
                "Intento de ingreso (codigo: {$request->codigo}, cargo: {$request->cargo}, registro: {$request->numero_registro}, email: {$request->email})"
            );

            if ($user && ! $user->is_active) {
                return response()->json([
                    'message' => 'Credenciales incorrectas o cuenta inactiva.',
                    'error_field' => 'codigo',
                    'errors' => [
                        'codigo' => ['Esta cuenta se encuentra inactiva. Contacte a la directiva.'],
                    ],
                ], 401);
            }

            if (! $user) {
                return response()->json([
                    'message' => 'Credenciales incorrectas o cuenta inactiva.',
                    'error_field' => 'codigo',
                    'errors' => [
                        'codigo' => ['Código no encontrado o incorrecto.'],
                    ],
                ], 401);
            }

            return response()->json([
                'message' => 'Credenciales incorrectas o cuenta inactiva.',
                'error_field' => 'password',
                'errors' => [
                    'password' => ['Contraseña incorrecta.'],
                ],
            ], 401);
        }

        // Crear token de Sanctum con habilidad del cargo activo con el que ingresó
        $token = $user->createToken('aupfich_token', ["cargo:{$activeCargo}"])->plainTextToken;

        AuditoriaService::registrar(
            'Inicio de sesión exitoso',
            "Cargo activo: {$activeCargo} (Cargo institucional: {$user->cargo})",
            $user
        );

        $docenteModel = $user->docente ?? $docente;
        $user->load('roles.permissions');

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'cargo' => $activeCargo,
                'cargo_activo' => $activeCargo,
                'cargo_institucional' => $user->cargo,
                'roles' => $user->getRoleNames()->values()->all(),
                'permisos' => $user->permisosDeCargo($activeCargo),
                'abilities' => ["cargo:{$activeCargo}"],
                'must_change_password' => $user->must_change_password,
                'docente_id' => $user->docente_id ?? $docenteModel?->id,
                'docente' => $docenteModel,
            ],
        ]);
    }

    /**
     * Información del usuario en sesión.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['docente', 'roles.permissions']);
        $activeCargo = $user->active_cargo;
        $token = $user->currentAccessToken();
        $abilities = $token instanceof PersonalAccessToken
            ? array_values($token->abilities ?? [])
            : ["cargo:{$activeCargo}"];

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'cargo' => $activeCargo,
            'cargo_activo' => $activeCargo,
            'cargo_institucional' => $user->cargo,
            'roles' => $user->getRoleNames()->values()->all(),
            'permisos' => $user->permisosActivos(),
            'abilities' => $abilities,
            'must_change_password' => $user->must_change_password,
            'docente_id' => $user->docente_id,
            'docente' => $user->docente,
        ]);
    }

    /**
     * Alternar rol entre directiva y docente afiliado para usuarios con doble rol.
     */
    public function switchRole(Request $request): JsonResponse
    {
        $request->validate([
            'cargo' => 'required|in:presidente,secretario_general,secretario_hacienda,docente_afiliado',
        ]);

        $user = $request->user()->load('docente');
        $targetCargo = $request->cargo;

        if ($user->roles()->count() === 0) {
            $user->sincronizarRolesPorCargo();
        }

        if (! $user->hasRole($targetCargo)) {
            return response()->json(['message' => 'No tiene permisos para cambiar a este rol.'], 403);
        }

        $currentToken = $user->currentAccessToken();
        if ($currentToken instanceof PersonalAccessToken) {
            $currentToken->delete();
        }
        $newToken = $user->createToken('aupfich_token', ["cargo:{$targetCargo}"])->plainTextToken;
        $user->load('roles.permissions');

        return response()->json([
            'message' => 'Rol cambiado exitosamente.',
            'token' => $newToken,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'cargo' => $targetCargo,
                'cargo_activo' => $targetCargo,
                'cargo_institucional' => $user->cargo,
                'roles' => $user->getRoleNames()->values()->all(),
                'permisos' => $user->permisosDeCargo($targetCargo),
                'abilities' => ["cargo:{$targetCargo}"],
                'must_change_password' => $user->must_change_password,
                'docente_id' => $user->docente_id,
                'docente' => $user->docente,
            ],
        ]);
    }

    /**
     * Cambio de contraseña (HU-02, CU-02).
     */
    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'La contraseña actual es obligatoria.',
            'new_password.required' => 'La nueva contraseña es obligatoria.',
            'new_password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'new_password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $user = $request->user();

        // Validar contraseña actual
        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'La contraseña actual no es correcta.',
            ], 422);
        }

        // No permitir conservar la misma contraseña o la temporal
        if ($request->current_password === $request->new_password) {
            return response()->json([
                'message' => 'La nueva contraseña debe ser diferente a la anterior.',
            ], 422);
        }

        // El CI es la contraseña inicial; no puede seguir siendo la definitiva.
        if ((string) $request->new_password === (string) $user->ci) {
            return response()->json([
                'message' => 'La nueva contraseña no puede ser igual al CI.',
            ], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->must_change_password = false;
        $user->save();

        // Revocar otros tokens para seguridad
        $currentToken = $user->currentAccessToken();
        $tokensQuery = $user->tokens();
        if ($currentToken instanceof PersonalAccessToken) {
            $tokensQuery->where('id', '!=', $currentToken->id);
        }
        $tokensQuery->delete();

        AuditoriaService::registrar(
            'Cambio de contraseña',
            'El usuario actualizó su contraseña con éxito.',
            $user
        );

        return response()->json([
            'message' => 'Contraseña actualizada con éxito.',
        ]);
    }

    /**
     * Cierre de sesión (HU-03).
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user) {
            $currentToken = $user->currentAccessToken();
            if ($currentToken instanceof PersonalAccessToken) {
                $currentToken->delete();
            }
            AuditoriaService::registrar('Cierre de sesión', null, $user);
        }

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
        ]);
    }
}
