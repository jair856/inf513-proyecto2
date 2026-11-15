<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTramiteRequest;
use App\Models\Tramite;
use App\Services\ArchivoService;
use App\Services\AuditoriaService;
use App\Services\NotificacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TramiteController extends Controller
{
    /**
     * Consulta del estado de mis trámites (HU-50, CU-23).
     * Rol: Docente Afiliado.
     */
    public function misTramites(Request $request): JsonResponse
    {
        $this->authorize('misTramites', Tramite::class);
        $user = $request->user();

        if (!$user->docente_id) {
            return response()->json(['message' => 'No tiene un registro de docente asociado.'], 422);
        }

        $tramites = Tramite::where('docente_id', $user->docente_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($tramites);
    }

    /**
     * Solicitud de certificación gremial (HU-48, CU-21).
     * Rol: Docente Afiliado. No hay opción anónima (RN-03).
     */
    public function solicitarCertificacion(StoreTramiteRequest $request): JsonResponse
    {
        $this->authorize('solicitarCertificacion', Tramite::class);
        $user = $request->user();

        if (!$user->docente_id) {
            return response()->json(['message' => 'Solo los docentes afiliados pueden solicitar certificaciones.'], 422);
        }

        $respaldoPath = null;
        if ($request->hasFile('archivo_respaldo')) {
            $respaldoPath = ArchivoService::guardar($request->file('archivo_respaldo'), 'respaldos_tramites');
        }

        $numeroSeguimiento = 'TRM-CERT-' . date('Y') . '-' . strtoupper(Str::random(6));

        $tramite = Tramite::create([
            'numero_seguimiento' => $numeroSeguimiento,
            'docente_id' => $user->docente_id,
            'tipo' => 'certificacion_gremial',
            'tipo_certificacion' => $request->tipo_certificacion,
            'motivo' => $request->motivo,
            'archivo_respaldo' => $respaldoPath,
            'estado' => 'recibido',
        ]);

        // Notificar a Secretaría General
        NotificacionService::avisar(
            'Nueva solicitud de certificación gremial',
            "El docente {$user->name} solicitó certificación ({$tramite->tipo_certificacion}). Código: {$numeroSeguimiento}",
            null,
            'secretario_general',
            '/tramites/bandeja'
        );

        AuditoriaService::registrar(
            'Solicitud de certificación gremial',
            "Trámite #{$numeroSeguimiento} registrado por {$user->name}."
        );

        return response()->json([
            'message' => 'Solicitud enviada con éxito. Guarde su número de seguimiento.',
            'numero_seguimiento' => $numeroSeguimiento,
            'tramite' => $tramite,
        ], 201);
    }

    /**
     * Registro de reclamo ante la DAF (HU-49, CU-22).
     * Rol: Docente Afiliado.
     */
    public function registrarReclamo(StoreTramiteRequest $request): JsonResponse
    {
        $this->authorize('registrarReclamo', Tramite::class);
        $user = $request->user();

        if (!$user->docente_id) {
            return response()->json(['message' => 'Solo docentes afiliados pueden registrar reclamos.'], 422);
        }

        $respaldoPath = null;
        if ($request->hasFile('archivo_respaldo')) {
            $respaldoPath = ArchivoService::guardar($request->file('archivo_respaldo'), 'respaldos_tramites');
        }

        $numeroSeguimiento = 'TRM-DAF-' . date('Y') . '-' . strtoupper(Str::random(6));

        $tramite = Tramite::create([
            'numero_seguimiento' => $numeroSeguimiento,
            'docente_id' => $user->docente_id,
            'tipo' => 'reclamo_daf',
            'motivo' => $request->motivo,
            'meses_reclamados' => $request->meses_reclamados,
            'archivo_respaldo' => $respaldoPath,
            'estado' => 'recibido',
        ]);

        // Notificar a Secretaría General
        NotificacionService::avisar(
            'Nuevo reclamo DAF recibido',
            "Reclamo de descuento DAF presentado por {$user->name}. Código: {$numeroSeguimiento}",
            null,
            'secretario_general',
            '/tramites/bandeja'
        );

        AuditoriaService::registrar(
            'Registro de reclamo ante la DAF',
            "Reclamo #{$numeroSeguimiento} registrado por {$user->name}."
        );

        return response()->json([
            'message' => 'Reclamo registrado con éxito. La asociación gestionará su caso ante la DAF.',
            'numero_seguimiento' => $numeroSeguimiento,
            'tramite' => $tramite,
        ], 201);
    }

    /**
     * Descarga protegida del respaldo adjunto al trámite.
     */
    public function respaldo(Tramite $tramite): BinaryFileResponse|JsonResponse
    {
        $this->authorize('descargarRespaldo', $tramite);

        return ArchivoService::respuestaArchivo(
            $tramite->archivo_respaldo,
            ['respaldos_tramites'],
            ['pdf', 'jpg', 'jpeg', 'png'],
            'respaldo-' . $tramite->numero_seguimiento,
            'El trámite no tiene un archivo de respaldo asociado.',
            'El archivo de respaldo no se encuentra disponible en el servidor.'
        );
    }

    /**
     * Descarga protegida de la resolución adjunta al trámite.
     */
    public function resolucion(Tramite $tramite): BinaryFileResponse|JsonResponse
    {
        $this->authorize('descargarResolucion', $tramite);

        return ArchivoService::respuestaArchivo(
            $tramite->archivo_resolucion,
            ['certificaciones_resueltas'],
            ['pdf'],
            'resolucion-' . $tramite->numero_seguimiento,
            'El trámite no tiene una resolución adjunta.',
            'El archivo de resolución no se encuentra disponible en el servidor.'
        );
    }

    /**
     * Bandeja de trámites recibidos (HU-51, CU-24).
     * Rol: Secretario/a General o Presidente.
     * Ordena del más antiguo al más reciente.
     */
    public function bandeja(Request $request): JsonResponse
    {
        $this->authorize('bandeja', Tramite::class);

        $query = Tramite::with('docente');

        if ($request->has('tipo') && in_array($request->tipo, ['certificacion_gremial', 'reclamo_daf'])) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->has('estado') && in_array($request->estado, ['recibido', 'en_revision', 'resuelto', 'rechazado'])) {
            $query->where('estado', $request->estado);
        }

        // Ordenados por antigüedad (más antiguo primero)
        $tramites = $query->orderBy('created_at', 'asc')->get();

        return response()->json($tramites);
    }

    /**
     * Iniciar revisión del trámite (HU-51: al abrir cambia a «En revisión»).
     */
    public function iniciarRevision(Request $request, Tramite $tramite): JsonResponse
    {
        $this->authorize('iniciarRevision', $tramite);

        if ($tramite->estado === 'recibido') {
            $tramite->estado = 'en_revision';
            $tramite->save();
        }

        return response()->json([
            'message' => 'Trámite en revisión.',
            'tramite' => $tramite->load('docente'),
        ]);
    }

    /**
     * Resolución de certificación gremial (HU-52, HU-55, CU-25, CU-27).
     * Rol: Secretario/a General.
     */
    public function resolverCertificacion(Request $request, Tramite $tramite): JsonResponse
    {
        $this->authorize('resolverCertificacion', $tramite);
        $user = $request->user();

        if ($tramite->tipo !== 'certificacion_gremial') {
            return response()->json([
                'message' => 'Este trámite no corresponde a una certificación gremial.',
            ], 422);
        }

        if (!in_array($tramite->estado, ['recibido', 'en_revision'], true)) {
            return response()->json([
                'message' => 'Solo se pueden resolver certificaciones recibidas o en revisión.',
            ], 422);
        }

        $request->validate([
            'archivo_resolucion' => 'required|file|mimes:pdf|max:10240',
            'respuesta' => 'nullable|string|max:500',
        ]);

        $pdfPath = ArchivoService::guardar($request->file('archivo_resolucion'), 'certificaciones_resueltas', ['pdf']);

        $tramite->estado = 'resuelto';
        $tramite->archivo_resolucion = $pdfPath;
        $tramite->respuesta = $request->respuesta ?? 'Certificación gremial emitida con éxito.';
        $tramite->fecha_resolucion = now();
        $tramite->resuelto_por = $user->id;
        $tramite->save();

        // Notificar por correo y portal al Docente Afiliado (HU-55, CU-27)
        $docente = $tramite->docente;
        NotificacionService::avisar(
            'Tu trámite de certificación ha sido resuelto',
            "Tu trámite #{$tramite->numero_seguimiento} ha sido Resuelto. Ya puedes descargar tu documento en PDF desde el portal.",
            $docente?->user?->id,
            null,
            '/mis-tramites',
            $docente?->email
        );

        AuditoriaService::registrar(
            'Resolución de certificación gremial',
            "Trámite #{$tramite->numero_seguimiento} resuelto por {$user->cargo}."
        );

        return response()->json([
            'message' => 'Certificación resuelta y notificada al docente.',
            'tramite' => $tramite,
        ]);
    }

    /**
     * Resolución de reclamo ante la DAF (HU-53, HU-55, CU-26, CU-27).
     * Rol: Secretario/a General.
     */
    public function resolverReclamo(Request $request, Tramite $tramite): JsonResponse
    {
        $this->authorize('resolverReclamo', $tramite);
        $user = $request->user();

        if ($tramite->tipo !== 'reclamo_daf') {
            return response()->json([
                'message' => 'Este trámite no corresponde a un reclamo DAF.',
            ], 422);
        }

        if (!in_array($tramite->estado, ['recibido', 'en_revision'], true)) {
            return response()->json([
                'message' => 'Solo se pueden resolver reclamos recibidos o en revisión.',
            ], 422);
        }

        $request->validate([
            'resultado_reclamo' => 'required|in:corregido,no_procede',
            'respuesta' => 'required|string|min:5|max:1000',
        ]);

        $tramite->estado = 'resuelto';
        $tramite->resultado_reclamo = $request->resultado_reclamo;
        $tramite->respuesta = $request->respuesta;
        $tramite->fecha_resolucion = now();
        $tramite->resuelto_por = $user->id;
        $tramite->save();

        // Notificar por correo y portal al Docente Afiliado (HU-55, CU-27)
        $docente = $tramite->docente;
        $resultadoTexto = $tramite->resultado_reclamo === 'corregido' ? 'Favorable / Corregido' : 'No procede';

        NotificacionService::avisar(
            'Resultado de tu reclamo ante la DAF',
            "Tu reclamo #{$tramite->numero_seguimiento} fue resuelto con resultado: {$resultadoTexto}. Detalle: {$tramite->respuesta}",
            $docente?->user?->id,
            null,
            '/mis-tramites',
            $docente?->email
        );

        AuditoriaService::registrar(
            'Resolución de reclamo DAF',
            "Reclamo #{$tramite->numero_seguimiento} resuelto ({$tramite->resultado_reclamo}) por {$user->cargo}."
        );

        return response()->json([
            'message' => 'Reclamo resuelto y notificado al docente.',
            'tramite' => $tramite,
        ]);
    }

    /**
     * Rechazo de trámite con motivo.
     */
    public function rechazar(Request $request, Tramite $tramite): JsonResponse
    {
        $this->authorize('rechazar', $tramite);

        $user = $request->user();

        if (in_array($tramite->estado, ['resuelto', 'rechazado'], true)) {
            return response()->json([
                'message' => 'No se puede rechazar un trámite ya resuelto o rechazado.',
            ], 422);
        }

        $request->validate([
            'respuesta' => 'required|string|min:5|max:500',
        ]);

        $tramite->estado = 'rechazado';
        $tramite->respuesta = $request->respuesta;
        $tramite->fecha_resolucion = now();
        $tramite->resuelto_por = $user->id;
        $tramite->save();

        $docente = $tramite->docente;
        NotificacionService::avisar(
            'Tu trámite ha sido rechazado',
            "El trámite #{$tramite->numero_seguimiento} fue rechazado. Motivo: {$tramite->respuesta}",
            $docente?->user?->id,
            null,
            '/mis-tramites',
            $docente?->email
        );

        AuditoriaService::registrar(
            'Rechazo de trámite',
            "Trámite #{$tramite->numero_seguimiento} rechazado por {$user->cargo}."
        );

        return response()->json([
            'message' => 'Trámite rechazado correctamente.',
            'tramite' => $tramite,
        ]);
    }
}

