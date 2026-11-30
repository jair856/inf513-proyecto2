<?php

namespace App\Policies;

use App\Models\NotificacionPortal;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NotificacionPortalPolicy
{
    public function marcarLeida(User $user, NotificacionPortal $notificacion): Response
    {
        $esPropia = (int) $notificacion->user_id === (int) $user->id;
        $esDelCargoActivo = $notificacion->cargo_destino !== null
            && $notificacion->cargo_destino === $user->active_cargo;

        return $esPropia || $esDelCargoActivo
            ? Response::allow()
            : Response::deny('No autorizado.');
    }
}
