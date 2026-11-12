<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Docente;
use App\Models\DocenteEstadoHistorial;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DocenteController extends Controller
{
    /**
     * Búsqueda rápida de docentes por nombre, apellido o CI (HU-10, CU-07).
     * Autocompletado desde el 3er carácter. Denegado al Docente Afiliado.
     */
    public function search(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user->isDocenteAfiliado()) {
            return response()->json([
                'message' => 'Acceso denegado: solo el personal administrativo puede realizar búsquedas en el padrón.',
            ], 403);
        }

        $term = trim((string) $request->input('q', ''));
        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';

        $docentes = Docente::where(function ($q) use ($term, $like) {
            $q->where('nombres', $like, "%{$term}%")
              ->orWhere('apellidos', $like, "%{$term}%")
              ->orWhereRaw("CONCAT(nombres, ' ', apellidos) {$like} ?", ["%{$term}%"])
              ->orWhereRaw("CONCAT(apellidos, ' ', nombres) {$like} ?", ["%{$term}%"])
              ->orWhere('codigo_docente', 'LIKE', "%{$term}%")
              ->orWhere('ci', 'LIKE', "%{$term}%");

            $words = array_filter(explode(' ', $term));
            if (count($words) > 1) {
                $q->orWhere(function ($sub) use ($words, $like) {
                    foreach ($words as $w) {
                        $sub->where(function ($inner) use ($w, $like) {
                            $inner->where('nombres', $like, "%{$w}%")
                                  ->orWhere('apellidos', $like, "%{$w}%")
                                  ->orWhere('codigo_docente', 'LIKE', "%{$w}%");
                        });
                    }
                });
            }
        })
        ->orderBy('nombres', 'asc')
        ->limit(15)
        ->get();

        return response()->json($docentes);
    }

    /**
     * Listado general del padrón de afiliados.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user->isDocenteAfiliado()) {
            return response()->json([
                'message' => 'Acceso denegado.',
            ], 403);
        }

        $query = Docente::query()->with('user');

        if ($request->has('q') && strlen($request->q) > 0) {
            $q = trim($request->q);
            $like = DB::connection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
            $query->where(function ($b) use ($q, $like) {
                $b->where('nombres', $like, "%{$q}%")
                  ->orWhere('apellidos', $like, "%{$q}%")
                  ->orWhereRaw("CONCAT(nombres, ' ', apellidos) {$like} ?", ["%{$q}%"])
                  ->orWhereRaw("CONCAT(apellidos, ' ', nombres) {$like} ?", ["%{$q}%"])
                  ->orWhere('ci', 'LIKE', "%{$q}%")
                  ->orWhere('codigo_docente', 'LIKE', "%{$q}%");
            });
        }

        if ($request->has('estado') && in_array($request->estado, ['activo', 'inactivo'])) {
            $query->where('estado', $request->estado);
        }

        $docentes = $query->orderBy('apellidos', 'asc')->paginate(20);

        return response()->json($docentes);
    }

    /**
     * Registro de docente afiliado (HU-07, CU-05).
     * Rol: Secretario/a General.
     * Crea cuenta de usuario con rol Docente Afiliado y contraseña temporal.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSecretarioGeneral() && !$user->isPresidente()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a General puede registrar docentes.',
            ], 403);
        }

        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'ci' => 'required|string|max:25|unique:docentes,ci',
            'codigo_docente' => [
                'required',
                'string',
                'regex:/^\d{5}$/',
                'unique:docentes,codigo_docente',
            ],
            'carrera' => 'required|string|max:150',
            'celular' => 'required|string|max:30',
            'direccion' => 'required|string|max:255',
            'email' => 'required|email|max:150|unique:docentes,email|unique:users,email',
        ], [
            'codigo_docente.regex' => 'El número de registro debe contener exactamente 5 dígitos numéricos (ej. 10024).',
            'codigo_docente.unique' => 'Este número de registro ya está asignado a otro docente.',
        ]);

        return DB::transaction(function () use ($request, $user) {
            $docente = Docente::create([
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'ci' => $request->ci,
                'codigo_docente' => $request->codigo_docente,
                'carrera' => $request->carrera,
                'celular' => $request->celular,
                'direccion' => $request->direccion,
                'email' => $request->email,
                'estado' => 'activo',
            ]);

            $ciPassword = (string) $docente->ci;

            // Crear cuenta con rol Docente Afiliado (PAD-01 -> SEG-05) con contraseña su CI
            $cuentaDocente = User::create([
                'name' => "{$docente->nombres} {$docente->apellidos}",
                'email' => $docente->email,
                'password' => Hash::make($ciPassword),
                'ci' => $ciPassword,
                'cargo' => 'docente_afiliado',
                'must_change_password' => false,
                'is_active' => true,
                'docente_id' => $docente->id,
            ]);

            AuditoriaService::registrar(
                'Registro de docente afiliado',
                "Docente: {$docente->nombre_completo} (CI: {$docente->ci}, Código: {$docente->codigo_docente}) registrado con estado Activo."
            );

            return response()->json([
                'message' => 'Docente afiliado registrado con éxito y cuenta de acceso creada.',
                'docente' => $docente,
                'cuenta' => [
                    'email' => $cuentaDocente->email,
                    'ci' => $ciPassword,
                    'password' => $ciPassword,
                ],
            ], 201);
        });
    }

    /**
     * Cambio de estado de afiliación (HU-08, CU-06).
     * Rol: Secretario/a General.
     */
    public function cambiarEstado(Request $request, Docente $docente): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSecretarioGeneral() && !$user->isPresidente()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a General puede cambiar el estado de afiliación.',
            ], 403);
        }

        $request->validate([
            'nuevo_estado' => 'required|in:activo,inactivo',
            'motivo' => 'nullable|string|max:255',
        ]);

        $estadoAnterior = $docente->estado;
        $nuevoEstado = $request->nuevo_estado;

        if ($estadoAnterior === $nuevoEstado) {
            return response()->json([
                'message' => 'El docente ya se encuentra en el estado indicado.',
            ], 422);
        }

        $docente->estado = $nuevoEstado;
        $docente->save();

        // Registrar en historial de estados (PAD-D2)
        DocenteEstadoHistorial::create([
            'docente_id' => $docente->id,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $nuevoEstado,
            'fecha' => now(),
            'responsable_id' => $user->id,
            'motivo' => $request->motivo,
        ]);

        // Si pasa a inactivo, desactivar su cuenta de usuario
        if ($docente->user) {
            $docente->user->is_active = ($nuevoEstado === 'activo');
            $docente->user->save();
        }

        AuditoriaService::registrar(
            'Cambio de estado de afiliación',
            "Docente {$docente->nombre_completo} cambiado de {$estadoAnterior} a {$nuevoEstado}."
        );

        return response()->json([
            'message' => "Estado de afiliación actualizado a '{$nuevoEstado}'.",
            'docente' => $docente,
        ]);
    }

    /**
     * Historial de cambios de estado del docente (PAD-D2).
     */
    public function historialEstados(Docente $docente): JsonResponse
    {
        $historial = $docente->historialEstados()
            ->with('responsable')
            ->orderBy('fecha', 'desc')
            ->get();

        return response()->json($historial);
    }
}
