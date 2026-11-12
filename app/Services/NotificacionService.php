<?php

namespace App\Services;

use App\Models\NotificacionPortal;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificacionService
{
    /**
     * Crea un aviso en el portal y registra notificación (SRV-02).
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
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'enlace' => $enlace,
            'leido' => false,
        ]);

        // Simulación / log de envío de correo electrónico a servidor SMTP (HU-55)
        if ($emailDestino) {
            Log::info("SRV-02 [CORREO ENVIADO] A: {$emailDestino} | Título: {$titulo} | Mensaje: {$mensaje}");
        }

        return $notif;
    }
}

