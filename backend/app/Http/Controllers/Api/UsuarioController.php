<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroUsuarioRequest;
use App\Models\Docente;
use App\Models\User;
use App\Services\AuditoriaService;
use App\Services\WebPushService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    /**
     * Listado de cuentas y cargos (HU-04). Solo Presidente.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('index', User::class);

        $users = User::with('docente:id,nombres,apellidos,codigo_docente,estado')
            ->orderByRaw("
                CASE cargo 
                    WHEN 'presidente' THEN 1 
                    WHEN 'secretario_general' THEN 2 
                    WHEN 'secretario_hacienda' THEN 3 
                    ELSE 4 
                END ASC, id ASC
            ")
            ->get();

        return response()->json($users);
    }

    /**
     * Creación de cuenta y asignación de rol a un cargo (HU-04, CU-04).
     */
    public function store(RegistroUsuarioRequest $request): JsonResponse
    {
        $this->authorize('create', User::class);

        $titular = User::titularActivoDeCargo($request->cargo);
        if ($titular) {
            return response()->json([
                'message' => 'No se puede crear la cuenta: el cargo '.User::cargoLabel($request->cargo)." ya está ocupado por {$titular->name} ({$titular->email}).",
            ], 422);
        }

        if (! $request->filled('docente_id')
            && in_array($request->cargo, ['presidente', 'secretario_general', 'secretario_hacienda'], true)
            && ! $request->filled('codigo_acceso')) {
            throw ValidationException::withMessages([
                'codigo_acceso' => 'El código de acceso es obligatorio para las cuentas directivas sin docente asociado.',
            ]);
        }

        $ci = $request->ci;
        if (! $ci && $request->docente_id) {
            $docente = Docente::find((int) $request->input('docente_id'));
            $ci = $docente?->ci;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'ci' => $ci,
            'codigo_acceso' => $request->filled('codigo_acceso')
                ? mb_strtoupper(trim((string) $request->codigo_acceso))
                : null,
            'password' => Hash::make($ci),
            'cargo' => $request->cargo,
            'must_change_password' => true,
            'is_active' => true,
            'docente_id' => $request->docente_id,
        ]);

        $user->sincronizarRolesPorCargo();

        AuditoriaService::registrar(
            'Creación de cuenta de cargo',
            "Se creó la cuenta para el cargo {$request->cargo} ({$request->email})."
        );

        return response()->json([
            'message' => 'Cuenta creada exitosamente. El CI registrado será su contraseña inicial de acceso.',
            'user' => $user->makeHidden('ci'),
        ], 201);
    }

    /**
     * Reasignación de rol al cargo (HU-04). Conserva el historial de acciones previas.
     */
    public function updateCargo(Request $request, User $user): JsonResponse
    {
        $this->authorize('updateCargo', $user);

        $request->validate([
            'cargo' => 'required|in:presidente,secretario_general,secretario_hacienda,docente_afiliado',
        ]);

        $cargoAnterior = $user->cargo;
        $nuevoCargo = $request->cargo;

        if ($cargoAnterior === $nuevoCargo) {
            return response()->json([
                'message' => 'El usuario ya tiene el cargo indicado.',
            ], 422);
        }

        if ($nuevoCargo === 'docente_afiliado' && ! $user->docente_id) {
            return response()->json([
                'message' => 'No se puede asignar el cargo Docente Afiliado: la cuenta no tiene un registro de docente asociado.',
            ], 422);
        }

        if ($user->is_active && $user->cargo === 'presidente' && $nuevoCargo !== 'presidente') {
            $presidentesActivos = User::where('cargo', 'presidente')
                ->where('is_active', true)
                ->count();

            if ($presidentesActivos <= 1) {
                return response()->json([
                    'message' => 'No se puede degradar al único Presidente activo.',
                ], 422);
            }
        }

        if ($nuevoCargo === 'presidente' && ! $user->is_active) {
            return response()->json([
                'message' => 'No se puede asignar el cargo de Presidente a una cuenta inactiva.',
            ], 422);
        }

        // Si se asigna un cargo directivo, reasignar al anterior titular a docente_afiliado
        $titularesAnteriores = collect();

        if (in_array($nuevoCargo, ['presidente', 'secretario_general', 'secretario_hacienda'])) {
            $titularesAnteriores = User::where('cargo', $nuevoCargo)
                ->where('id', '!=', $user->id)
                ->get();

            $titularActivoSinDocente = $titularesAnteriores->first(
                fn (User $titular) => $titular->is_active && ! $titular->docente_id
            );

            if ($titularActivoSinDocente) {
                return response()->json([
                    'message' => "No se puede reasignar el cargo: el titular anterior activo {$titularActivoSinDocente->name} ({$titularActivoSinDocente->email}) no tiene un registro de docente asociado. Desactívelo o vincúlelo a un docente antes de continuar.",
                ], 422);
            }
        }

        try {
            DB::transaction(function () use ($titularesAnteriores, $user, $nuevoCargo) {
                foreach ($titularesAnteriores as $titular) {
                    // Los titulares inactivos sin docente no bloquean ni se reasignan.
                    if (! $titular->docente_id) {
                        continue;
                    }

                    $titular->cargo = 'docente_afiliado';
                    $titular->save();
                    $titular->sincronizarRolesPorCargo();
                    $titular->tokens()->delete();
                }

                $user->cargo = $nuevoCargo;
                $user->save();
                $user->sincronizarRolesPorCargo();
                $user->tokens()->delete();
            });
        } catch (UniqueConstraintViolationException) {
            $titular = User::titularActivoDeCargo($nuevoCargo, $user->id);

            return response()->json([
                'message' => $titular
                    ? "No se pudo reasignar el cargo: ya está ocupado por {$titular->name} ({$titular->email})."
                    : 'No se pudo reasignar el cargo porque ya existe otra persona activa con ese cargo.',
            ], 422);
        }

        AuditoriaService::registrar(
            'Reasignación de cargo y rol',
            "Usuario {$user->email} reasignado de {$cargoAnterior} a {$nuevoCargo}."
        );

        return response()->json([
            'message' => 'Cargo reasignado correctamente. Las sesiones del usuario fueron revocadas.',
            'user' => $user->load('docente'),
        ]);
    }

    /**
     * Cambiar estado activo/inactivo de la cuenta.
     */
    public function toggleActivo(Request $request, User $user): JsonResponse
    {
        $this->authorize('toggleActivo', $user);

        if ($user->is_active && $user->cargo === 'presidente') {
            $presidentesActivos = User::where('cargo', 'presidente')
                ->where('is_active', true)
                ->count();

            if ($presidentesActivos <= 1) {
                return response()->json([
                    'message' => 'No se puede desactivar al único Presidente activo.',
                ], 422);
            }
        }

        if (! $user->is_active && ($titular = User::titularActivoDeCargo($user->cargo, $user->id))) {
            return response()->json([
                'message' => 'No se puede reactivar la cuenta: el cargo '.User::cargoLabel($user->cargo)." ya está ocupado por {$titular->name} ({$titular->email}).",
            ], 422);
        }

        if (! $user->is_active && $user->codigo_acceso
            && User::where('id', '!=', $user->id)
                ->where('is_active', true)
                ->whereRaw('UPPER(TRIM(codigo_acceso)) = ?', [mb_strtoupper(trim($user->codigo_acceso))])
                ->exists()) {
            return response()->json([
                'message' => 'No se puede reactivar la cuenta: el código de acceso ya está asignado a otra cuenta activa.',
            ], 422);
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        if (! $user->is_active) {
            $user->tokens()->delete();
            WebPushService::revokeForUser($user);
        }

        AuditoriaService::registrar(
            'Cambio de estado de cuenta',
            "Cuenta {$user->email} ahora está ".($user->is_active ? 'Activa' : 'Inactiva')
        );

        return response()->json([
            'message' => 'Estado de cuenta actualizado.',
            'is_active' => $user->is_active,
        ]);
    }
}
