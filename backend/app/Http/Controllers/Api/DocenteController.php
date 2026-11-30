<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActualizarDocenteRequest;
use App\Http\Requests\RegistroDocenteRequest;
use App\Models\Docente;
use App\Models\DocenteEstadoHistorial;
use App\Models\User;
use App\Services\AuditoriaService;
use App\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DocenteController extends Controller
{
    /**
     * Búsqueda rápida de docentes por nombre, apellido o CI (HU-10, CU-07).
     * Autocompletado desde el 3er carácter. Denegado al Docente Afiliado.
     */
    public function search(Request $request): JsonResponse
    {
        $this->authorize('search', Docente::class);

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
        $this->authorize('index', Docente::class);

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
     * Crea cuenta de usuario con rol Docente Afiliado usando el CI como contraseña inicial.
     */
    public function store(RegistroDocenteRequest $request): JsonResponse
    {
        $this->authorize('create', Docente::class);

        return DB::transaction(function () use ($request) {
            $hasCi = $request->filled('ci');
            $ci = $hasCi ? trim((string) $request->ci) : null;
            $email = $request->filled('email') ? trim((string) $request->email) : null;

            $docente = Docente::create([
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'ci' => $ci,
                'codigo_docente' => $request->codigo_docente,
                'carrera' => $request->filled('carrera') ? trim((string) $request->carrera) : null,
                'celular' => $request->filled('celular') ? trim((string) $request->celular) : null,
                'direccion' => $request->filled('direccion') ? trim((string) $request->direccion) : null,
                'email' => $email,
                'estado' => 'activo',
            ]);

            // Crear cuenta con rol Docente Afiliado (PAD-01 -> SEG-05):
            // Si tiene CI: el CI es la contraseña inicial y la cuenta queda activa para ingresar al sistema.
            // Si NO tiene CI: se genera una contraseña aleatoria inaccesible y la cuenta queda inactiva,
            // de modo que el docente NO podrá acceder al sistema sin su CI de contraseña.
            $cuentaDocente = User::create([
                'name' => "{$docente->nombres} {$docente->apellidos}",
                'email' => $email,
                'password' => $hasCi ? Hash::make($ci) : Hash::make(Str::random(60)),
                'ci' => $ci,
                'cargo' => 'docente_afiliado',
                'must_change_password' => false,
                'is_active' => $hasCi,
                'docente_id' => $docente->id,
            ]);

            AuditoriaService::registrar(
                'Registro de docente afiliado',
                "Docente: {$docente->nombre_completo} (Código: {$docente->codigo_docente}) registrado con estado Activo."
            );

            $mensaje = $hasCi
                ? 'Docente afiliado registrado con éxito y cuenta de acceso creada. El CI registrado será su contraseña inicial de acceso.'
                : 'Docente afiliado registrado con éxito. Nota: Al no registrarse Cédula de Identidad (CI), el docente no podrá acceder al sistema hasta que se registre su CI.';

            return response()->json([
                'message' => $mensaje,
                'docente' => $docente->makeHidden('ci'),
                'cuenta' => [
                    'email' => $cuentaDocente->email,
                ],
            ], 201);
        });
    }

    /**
     * Edición de datos de un docente afiliado.
     * Rol: Secretario/a General.
     */
    public function update(ActualizarDocenteRequest $request, Docente $docente): JsonResponse
    {
        $this->authorize('update', $docente);

        return DB::transaction(function () use ($request, $docente) {
            $hasCi = $request->filled('ci');
            $ci = $hasCi ? trim((string) $request->ci) : null;
            $email = $request->filled('email') ? trim((string) $request->email) : null;

            $docente->update([
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'ci' => $ci,
                'codigo_docente' => $request->codigo_docente,
                'carrera' => $request->filled('carrera') ? trim((string) $request->carrera) : null,
                'celular' => $request->filled('celular') ? trim((string) $request->celular) : null,
                'direccion' => $request->filled('direccion') ? trim((string) $request->direccion) : null,
                'email' => $email,
            ]);

            if ($docente->user) {
                $userUpdates = [
                    'name' => "{$docente->nombres} {$docente->apellidos}",
                    'email' => $email,
                    'ci' => $ci,
                ];

                // Si se registró/actualizó el CI, actualizar contraseña y habilitar acceso
                if ($hasCi) {
                    $userUpdates['password'] = Hash::make($ci);
                    if ($docente->estado === 'activo') {
                        $userUpdates['is_active'] = true;
                    }
                } else {
                    // Si no tiene CI, bloquear acceso
                    $userUpdates['is_active'] = false;
                    $userUpdates['password'] = Hash::make(Str::random(60));
                }

                $docente->user->update($userUpdates);

                if (! $hasCi) {
                    $docente->user->tokens()->delete();
                    WebPushService::revokeForUser($docente->user);
                }
            } elseif ($hasCi) {
                User::create([
                    'name' => "{$docente->nombres} {$docente->apellidos}",
                    'email' => $email,
                    'password' => Hash::make($ci),
                    'ci' => $ci,
                    'cargo' => 'docente_afiliado',
                    'must_change_password' => false,
                    'is_active' => $docente->estado === 'activo',
                    'docente_id' => $docente->id,
                ]);
            }

            AuditoriaService::registrar(
                'Edición de docente afiliado',
                "Docente: {$docente->nombre_completo} (Código: {$docente->codigo_docente}) actualizado."
            );

            return response()->json([
                'message' => 'Docente actualizado exitosamente.',
                'docente' => $docente->fresh()->load('user'),
            ]);
        });
    }

    /**
     * Cambio de estado de afiliación (HU-08, CU-06).
     * Rol: Secretario/a General.
     */
    public function cambiarEstado(Request $request, Docente $docente): JsonResponse
    {
        $this->authorize('cambiarEstado', $docente);
        $user = $request->user();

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

        $cuentaDocente = $docente->user;
        if ($nuevoEstado === 'inactivo' && $cuentaDocente && $cuentaDocente->is_active && $cuentaDocente->cargo === 'presidente') {
            $presidentesActivos = User::where('cargo', 'presidente')
                ->where('is_active', true)
                ->count();

            if ($presidentesActivos <= 1) {
                return response()->json([
                    'message' => 'No se puede desactivar al único Presidente activo.',
                ], 422);
            }
        }

        if ($nuevoEstado === 'activo' && $cuentaDocente
            && ($titular = User::titularActivoDeCargo($cuentaDocente->cargo, $cuentaDocente->id))) {
            return response()->json([
                'message' => 'No se puede activar al docente: el cargo '.User::cargoLabel($cuentaDocente->cargo)." ya está ocupado por {$titular->name} ({$titular->email}).",
            ], 422);
        }

        if ($nuevoEstado === 'activo' && $cuentaDocente && $cuentaDocente->codigo_acceso
            && User::where('id', '!=', $cuentaDocente->id)
                ->where('is_active', true)
                ->whereRaw('UPPER(TRIM(codigo_acceso)) = ?', [mb_strtoupper(trim($cuentaDocente->codigo_acceso))])
                ->exists()) {
            return response()->json([
                'message' => 'No se puede reactivar la cuenta: el código de acceso ya está asignado a otra cuenta activa.',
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

        // Si pasa a inactivo, desactivar su cuenta y revocar sus tokens
        if ($cuentaDocente) {
            $cuentaDocente->is_active = ($nuevoEstado === 'activo');
            $cuentaDocente->save();

            if ($nuevoEstado === 'inactivo') {
                $cuentaDocente->tokens()->delete();
                WebPushService::revokeForUser($cuentaDocente);
            }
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
    public function historialEstados(Request $request, Docente $docente): JsonResponse
    {
        $this->authorize('historialEstados', $docente);

        $historial = $docente->historialEstados()
            ->with('responsable')
            ->orderBy('fecha', 'desc')
            ->get();

        return response()->json($historial);
    }
}
