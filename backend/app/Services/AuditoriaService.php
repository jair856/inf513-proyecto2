<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Throwable;

class AuditoriaService
{
    /**
     * Registra un evento de auditoría en base de datos sin interrumpir la operación de negocio.
     */
    public static function registrar(string $accion, mixed $detalles = null, ?User $user = null): void
    {
        try {
            $req = request();
            $userId = $user instanceof User
                ? $user->id
                : (auth('sanctum')->id() ?? auth()->id());

            $detallesTexto = match (true) {
                $detalles === null => null,
                is_string($detalles) => $detalles,
                default => json_encode($detalles, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: null,
            };

            $ruta = $req->path();
            if ($ruta !== '' && ! str_starts_with($ruta, '/')) {
                $ruta = '/'.$ruta;
            }

            AuditLog::create([
                'user_id' => is_numeric($userId) ? (int) $userId : null,
                'accion' => mb_substr($accion, 0, 150),
                'detalles' => $detallesTexto,
                'ip' => $req->ip(),
                'user_agent' => $req->userAgent(),
                'ruta' => $ruta !== '' ? mb_substr($ruta, 0, 255) : null,
                'created_at' => now(),
            ]);
        } catch (Throwable) {
            // Nunca interrumpir la operación de negocio si falla la escritura en bitácora.
        }
    }
}
