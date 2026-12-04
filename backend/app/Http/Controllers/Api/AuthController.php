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
        $codigoInput = mb_strtoupper(trim($request->validated('codigo')));
        $inputPassword = $request->validated('password');
        $user = User::where('is_active', true)
            ->whereRaw('UPPER(TRIM(codigo_acceso)) = ?', [$codigoInput])
            ->first();
        $docente = null;

        if (! $user) {
            $docente = Docente::whereRaw('UPPER(TRIM(codigo_docente)) = ?', [$codigoInput])->first();
            $user = $docente ? User::where('docente_id', $docente->id)->first() : null;
        }

        $activeCargo = $user ? ($user->cargo ?? 'docente_afiliado') : 'docente_afiliado';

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
                "Intento de ingreso (código: {$codigoInput})"
            );

            return response()->json([
                'message' => 'Credenciales incorrectas o cuenta inactiva.',
                'errors' => [
                    'codigo' => ['Código o contraseña incorrectos.'],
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
                'docente' => $this->datosDocente($docenteModel),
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
            'docente' => $this->datosDocente($user->docente),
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
                'docente' => $this->datosDocente($user->docente),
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

    /** @return array<string, mixed>|null */
    private function datosDocente(?Docente $docente): ?array
    {
        return $docente?->only(['id', 'nombres', 'apellidos', 'codigo_docente', 'estado']);
    }
}
