<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Services\ArchivoService;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    /**
     * Búsqueda y listado de documentos (HU-35, CU-17).
     * Aplica la regla: un documento es visible para el docente solo si está publicado y no es reservado.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Documento::with('autor');

        // Regla de visibilidad según rol
        if (!$user || $user->isDocenteAfiliado()) {
            $query->where('publicado', true)->where('es_reservado', false);
        } elseif (!$user->isPresidente()) {
            // Secretario/a General o Hacienda: ven públicos + los reservados donde su cargo esté habilitado
            $cargo = $user->cargo;
            $query->where(function ($q) use ($cargo) {
                $q->where('es_reservado', false)
                  ->orWhereJsonContains('cargos_habilitados', $cargo);
            });
        }
        // Presidente ve todo

        // Filtros de búsqueda (HU-35: palabra, tipo, fecha, etiqueta)
        if ($request->has('q') && strlen($request->q) > 0) {
            $term = $request->q;
            $like = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
            $query->where(function ($q) use ($term, $like) {
                $q->where('titulo', $like, "%{$term}%")
                  ->orWhere('etiquetas', $like, "%{$term}%");
            });
        }

        if ($request->has('tipo') && in_array($request->tipo, ['acta', 'resolucion', 'balance'])) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->has('gestion')) {
            $query->where('gestion', (int) $request->gestion);
        }

        // Ordenados del más reciente al más antiguo (HU-35)
        $documentos = $query->orderBy('fecha', 'desc')->orderBy('id', 'desc')->get();

        return response()->json($documentos);
    }

    /**
     * Publicación de actas, resoluciones o balances (HU-33, HU-34, CU-15, CU-16).
     * Rol: Secretario/a General (actas, resoluciones), Secretario/a de Hacienda (balances), Presidente.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user->isDocenteAfiliado()) {
            return response()->json(['message' => 'Acceso denegado.'], 403);
        }

        $request->validate([
            'titulo' => 'required|string|max:200',
            'tipo' => 'required|in:acta,resolucion,balance',
            'fecha' => 'required|date',
            'gestion' => 'required|integer|min:2020|max:2050',
            'etiquetas' => 'nullable|string|max:255',
            'archivo' => 'required|file|mimes:pdf|max:20480', // Obligatorio formato PDF
        ]);

        // Restricción por rol: S. Hacienda sube balances; S. General actas/resoluciones
        if ($request->tipo === 'balance' && !$user->isSecretarioHacienda() && !$user->isPresidente()) {
            return response()->json(['message' => 'Solo Secretario/a de Hacienda o Presidente pueden publicar balances.'], 403);
        }
        if (in_array($request->tipo, ['acta', 'resolucion']) && !$user->isSecretarioGeneral() && !$user->isPresidente()) {
            return response()->json(['message' => 'Solo Secretario/a General o Presidente pueden publicar actas o resoluciones.'], 403);
        }

        $archivoPath = ArchivoService::guardar($request->file('archivo'), 'documentos_institucionales', ['pdf']);

        $documento = Documento::create([
            'titulo' => $request->titulo,
            'tipo' => $request->tipo,
            'fecha' => $request->fecha,
            'gestion' => $request->gestion,
            'etiquetas' => $request->etiquetas,
            'archivo_path' => $archivoPath,
            'publicado' => true,
            'es_reservado' => false,
            'cargos_habilitados' => null,
            'subido_por' => $user->id,
        ]);

        AuditoriaService::registrar(
            'Publicación de documento',
            "Documento tipo {$documento->tipo}: '{$documento->titulo}' publicado por {$user->cargo}."
        );

        return response()->json([
            'message' => 'Documento publicado con éxito en el repositorio.',
            'documento' => $documento,
        ], 201);
    }

    /**
     * Restricción de documentos reservados (HU-32, CU-14).
     * Rol: Solo Presidente.
     */
    public function toggleReservado(Request $request, Documento $documento): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Presidente puede cambiar la condición de reservado.',
            ], 403);
        }

        $request->validate([
            'es_reservado' => 'required|boolean',
            'cargos_habilitados' => 'nullable|array',
            'cargos_habilitados.*' => 'in:secretario_general,secretario_hacienda',
        ]);

        $condicionAnterior = $documento->es_reservado ? 'Reservado' : 'Público';
        $documento->es_reservado = $request->es_reservado;
        $documento->cargos_habilitados = $request->es_reservado ? ($request->cargos_habilitados ?? []) : null;
        $documento->save();

        $condicionNueva = $documento->es_reservado ? 'Reservado' : 'Público';

        AuditoriaService::registrar(
            'Cambio de condición de documento',
            "Documento #{$documento->id} ('{$documento->titulo}') cambió de {$condicionAnterior} a {$condicionNueva}."
        );

        return response()->json([
            'message' => "Condición del documento actualizada a {$condicionNueva}.",
            'documento' => $documento,
        ]);
    }
}
