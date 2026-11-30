<?php

namespace App\Services;

use App\Models\Aviso;
use App\Models\Docente;
use App\Models\Documento;
use App\Models\NotificacionPortal;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NotificacionService
{
    private const NOMBRES_MESES = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    /**
     * Crea un aviso en el portal y dispara notificación Web Push a los destinatarios (SRV-02).
     */
    public static function avisar(
        string $titulo,
        string $mensaje,
        ?int $userId = null,
        ?string $cargoDestino = null,
        ?string $enlace = null,
        ?string $emailDestino = null
    ): NotificacionPortal {
        $notif = NotificacionPortal::create([
            'user_id' => $userId,
            'cargo_destino' => $cargoDestino,
            'titulo' => Str::limit($titulo, 150),
            'mensaje' => $mensaje,
            'enlace' => $enlace,
            'leido' => false,
        ]);

        // Simulación / log de envío de correo electrónico a servidor SMTP (HU-55)
        if ($emailDestino) {
            Log::info("SRV-02 [CORREO ENVIADO] A: {$emailDestino} | Título: {$titulo} | Mensaje: {$mensaje}");
        }

        $recipientIds = self::resolverDestinatarios($userId, $cargoDestino);

        WebPushService::enqueueForUsers($recipientIds, [
            'title' => $notif->titulo,
            'body' => $mensaje,
            'url' => $enlace ?: '/dashboard',
            'tag' => 'aupfich-notif-'.$notif->id,
        ]);

        return $notif;
    }

    /**
     * Notifica a todos los docentes activos cuando Presidente aprueba y publica un aviso oficial.
     */
    public static function avisarPublicacionAviso(Aviso $aviso, int $actorUserId): void
    {
        $tipoLabel = match ($aviso->tipo) {
            'convocatoria' => 'Convocatoria',
            'actividad' => 'Actividad Gremial',
            default => 'Comunicado Oficial',
        };

        $titulo = Str::limit("{$tipoLabel}: {$aviso->titulo}", 150);
        $resumen = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $aviso->contenido)) ?: ''), 180);
        $mensaje = $resumen !== '' ? $resumen : 'Consulta el detalle completo en el Calendario Institucional.';

        $recipientIds = self::idsDocentesActivos($actorUserId);
        if ($recipientIds === []) {
            return;
        }

        self::crearNotificacionesEnLote($recipientIds, $titulo, $mensaje, '/calendario');

        WebPushService::enqueueForUsers($recipientIds, [
            'title' => $titulo,
            'body' => $mensaje,
            'url' => '/calendario',
            'tag' => 'aupfich-aviso-'.$aviso->id,
        ]);
    }

    /**
     * Notifica al docente cuando Secretaría de Hacienda registra su aporte en la planilla DAF (obsoleto).
     */
    public static function avisarAporteRegistrado(Docente $docente, int $mes, int $gestion, float $monto): void
    {
        // Sin efecto: la digitación individual por docente fue reemplazada por la consolidación general del período.
    }

    /**
     * Notifica a los docentes activos sobre el registro de la planilla mensual y cierre del período.
     */
    public static function avisarCierreMesAportes(int $mes, int $gestion): void
    {
        $nombreMes = self::NOMBRES_MESES[$mes] ?? (string) $mes;

        $recipientIds = User::query()
            ->where('is_active', true)
            ->whereNotNull('docente_id')
            ->pluck('id')
            ->all();

        $ids = [];
        foreach ($recipientIds as $id) {
            $intId = (int) $id;
            if ($intId > 0) {
                $ids[$intId] = $intId;
            }
        }
        $ids = array_values($ids);

        if ($ids === []) {
            return;
        }

        $titulo = "Planilla registrada y mes cerrado ({$nombreMes} {$gestion})";
        $mensaje = "La planilla del período {$nombreMes} {$gestion} fue registrada y cerrada. Puedes consultar los estados financieros en Transparencia Institucional.";

        self::crearNotificacionesEnLote($ids, $titulo, $mensaje, '/mis-aportes');

        WebPushService::enqueueForUsers($ids, [
            'title' => $titulo,
            'body' => $mensaje,
            'url' => '/mis-aportes',
            'tag' => "aupfich-cierre-{$gestion}-{$mes}",
        ]);
    }

    /**
     * Notifica a los docentes activos cuando se publica un documento público en el repositorio.
     */
    public static function avisarDocumentoPublicado(Documento $documento, int $actorUserId): void
    {
        if ($documento->es_reservado || ! $documento->publicado) {
            return;
        }

        $tipoLabel = match ($documento->tipo) {
            'acta' => 'Acta',
            'resolucion' => 'Resolución',
            'balance' => 'Reporte Financiero',
            default => 'Documento Institucional',
        };

        $titulo = Str::limit("Nuevo documento: {$documento->titulo}", 150);
        $mensaje = "Se publicó un {$tipoLabel} en el Repositorio Documental (Gestión {$documento->gestion}).";

        $recipientIds = self::idsDocentesActivos($actorUserId);
        if ($recipientIds === []) {
            return;
        }

        self::crearNotificacionesEnLote($recipientIds, $titulo, $mensaje, '/documentos');

        WebPushService::enqueueForUsers($recipientIds, [
            'title' => $titulo,
            'body' => $mensaje,
            'url' => '/documentos',
            'tag' => 'aupfich-doc-'.$documento->id,
        ]);
    }

    /**
     * @return list<int>
     */
    private static function resolverDestinatarios(?int $userId, ?string $cargoDestino): array
    {
        $ids = [];

        if ($userId !== null && $userId > 0) {
            $activo = User::query()
                ->where('id', $userId)
                ->where('is_active', true)
                ->exists();

            if ($activo) {
                $ids[] = $userId;
            }
        }

        if ($cargoDestino !== null && trim($cargoDestino) !== '') {
            $cargoIds = User::query()
                ->where('is_active', true)
                ->where('cargo', trim($cargoDestino))
                ->pluck('id')
                ->all();

            foreach ($cargoIds as $id) {
                $ids[] = (int) $id;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @return list<int>
     */
    private static function idsDocentesActivos(?int $excluirUserId = null): array
    {
        $rawIds = User::query()
            ->where('is_active', true)
            ->when($excluirUserId !== null, fn ($q) => $q->where('id', '!=', $excluirUserId))
            ->where(function ($q): void {
                $q->where('cargo', 'docente_afiliado')
                    ->orWhereNotNull('docente_id');
            })
            ->pluck('id')
            ->all();

        $ids = [];
        foreach ($rawIds as $id) {
            $intId = (int) $id;
            if ($intId > 0) {
                $ids[$intId] = $intId;
            }
        }

        return array_values($ids);
    }

    /**
     * @param  list<int>  $userIds
     */
    private static function crearNotificacionesEnLote(array $userIds, string $titulo, string $mensaje, string $enlace): void
    {
        $now = now();
        $tituloCorto = Str::limit($titulo, 150);

        $rows = array_map(static fn (int $uid): array => [
            'user_id' => $uid,
            'cargo_destino' => null,
            'titulo' => $tituloCorto,
            'mensaje' => $mensaje,
            'enlace' => $enlace,
            'leido' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ], $userIds);

        foreach (array_chunk($rows, 200) as $chunk) {
            NotificacionPortal::query()->insert($chunk);
        }
    }
}
