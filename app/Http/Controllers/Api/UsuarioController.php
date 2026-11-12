<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Docente;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Listado de cuentas y cargos (HU-04). Solo Presidente.
     */
    public function index(): JsonResponse
    {
        $users = User::with('docente')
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
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'ci' => 'nullable|string|max:20',
            'cargo' => 'required|in:presidente,secretario_general,secretario_hacienda,docente_afiliado',
            'docente_id' => 'nullable|exists:docentes,id',
        ]);

        $ci = $request->ci;
        if (!$ci && $request->docente_id) {
            $docente = Docente::find($request->docente_id);
            $ci = $docente?->ci;
        }
        if (!$ci) {
            $ci = (string) rand(1000000, 9999999);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'ci' => $ci,
            'password' => Hash::make($ci),
            'cargo' => $request->cargo,
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $request->docente_id,
        ]);

        AuditoriaService::registrar(
            'Creación de cuenta de cargo',
            "Se creó la cuenta para el cargo {$request->cargo} ({$request->email}) con contraseña CI."
        );

        return response()->json([
            'message' => 'Cuenta creada exitosamente. La contraseña es su CI.',
            'user' => $user,
            'ci' => $ci,
            'password' => $ci,
        ], 201);
    }

    /**
     * Reasignación de rol al cargo (HU-04). Conserva el historial de acciones previas.
     */
    public function updateCargo(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'cargo' => 'required|in:presidente,secretario_general,secretario_hacienda,docente_afiliado',
        ]);

        $cargoAnterior = $user->cargo;
        $nuevoCargo = $request->cargo;

        // Si se asigna un cargo directivo, reasignar al anterior titular a docente_afiliado
        if (in_array($nuevoCargo, ['presidente', 'secretario_general', 'secretario_hacienda'])) {
            User::where('cargo', $nuevoCargo)
                ->where('id', '!=', $user->id)
                ->update(['cargo' => 'docente_afiliado']);
        }

        $user->cargo = $nuevoCargo;
        $user->save();

        AuditoriaService::registrar(
            'Reasignación de cargo y rol',
            "Usuario {$user->email} reasignado de {$cargoAnterior} a {$nuevoCargo}."
        );

        return response()->json([
            'message' => 'Cargo reasignado correctamente.',
            'user' => $user->load('docente'),
        ]);
    }

    /**
     * Cambiar estado activo/inactivo de la cuenta.
     */
    public function toggleActivo(User $user): JsonResponse
    {
        $user->is_active = !$user->is_active;
        $user->save();

        AuditoriaService::registrar(
            'Cambio de estado de cuenta',
            "Cuenta {$user->email} ahora está " . ($user->is_active ? 'Activa' : 'Inactiva')
        );

        return response()->json([
            'message' => 'Estado de cuenta actualizado.',
            'is_active' => $user->is_active,
        ]);
    }
}

