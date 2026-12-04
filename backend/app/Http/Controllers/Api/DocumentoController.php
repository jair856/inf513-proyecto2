<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentoRequest;
use App\Models\Documento;
use App\Services\ArchivoService;
use App\Services\AuditoriaService;
use App\Services\NotificacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentoController extends Controller
{
    public const EXTENSIONES_PERMITIDAS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp', 'txt', 'csv', 'rtf',
    ];

    /**
     * Búsqueda y listado de documentos (HU-35, CU-17).
     * Aplica la regla: un documento es visible para el docente solo si está publicado y no es reservado.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Documento::with('autor')->visiblesPara($user);

        // Filtros de búsqueda (HU-35: palabra, tipo, fecha, etiqueta)
        if ($request->has('q') && strlen($request->q) > 0) {
            $term = $request->q;
            $like = DB::connection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
            $query->where(function ($q) use ($term, $like) {
                $q->where('titulo', $like, "%{$term}%")
                    ->orWhere('etiquetas', $like, "%{$term}%");
            });
        }

        if ($request->has('tipo') && in_array($request->tipo, ['acta', 'resolucion', 'balance', 'otro'])) {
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
     * Descarga protegida del archivo de un documento institucional.
     */
    public function archivo(Documento $documento): BinaryFileResponse|JsonResponse
    {
        $this->authorize('descargarArchivo', $documento);

        return ArchivoService::respuestaArchivo(
            $documento->archivo_path,
            ['documentos_institucionales'],
            self::EXTENSIONES_PERMITIDAS,
            'documento-'.$documento->id,
            'El documento no tiene un archivo asociado.',
            'El archivo del documento no se encuentra disponible en el servidor.'
        );
    }

    /**
     * Publicación de actas, resoluciones o balances (HU-33, HU-34, CU-15, CU-16).
     * Rol: Secretario/a General (actas, resoluciones), Secretario/a de Hacienda (balances), Presidente.
     */
    public function store(StoreDocumentoRequest $request): JsonResponse
    {
        $this->authorize('create', [Documento::class, $request->tipo]);
        $user = $request->user();

        $archivoPath = ArchivoService::guardar(
            $request->file('archivo'),
            'documentos_institucionales',
            self::EXTENSIONES_PERMITIDAS
        );

        $esReservado = $request->boolean('es_reservado');

        $documento = Documento::create([
            'titulo' => $request->titulo,
            'tipo' => $request->tipo,
            'fecha' => $request->fecha,
            'gestion' => $request->gestion,
            'etiquetas' => $request->etiquetas,
            'archivo_path' => $archivoPath,
            'publicado' => true,
            'es_reservado' => $esReservado,
            'cargos_habilitados' => $esReservado ? ['presidente', 'secretario_general', 'secretario_hacienda'] : null,
            'subido_por' => $user->id,
        ]);

        AuditoriaService::registrar(
            'Publicación de documento',
            "Documento tipo {$documento->tipo}: '{$documento->titulo}' publicado por {$user->cargo}."
        );

        NotificacionService::avisarDocumentoPublicado($documento, $user->id);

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
        $this->authorize('toggleReservado', $documento);

        $request->validate([
            'es_reservado' => 'required|boolean',
            'cargos_habilitados' => 'nullable|array',
            'cargos_habilitados.*' => 'in:presidente,secretario_general,secretario_hacienda',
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
