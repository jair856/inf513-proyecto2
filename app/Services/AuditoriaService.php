<?php

namespace App\Services;

use App\Models\User;

class AuditoriaService
{
    /**
     * Módulo de bitácora de auditoría eliminado por requerimiento de usuario.
     */
    public static function registrar(string $accion, mixed $detalles = null, ?User $user = null): mixed
    {
        return null;
    }
}
