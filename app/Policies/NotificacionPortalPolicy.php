<?php

namespace App\Policies;

use App\Models\NotificacionPortal;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NotificacionPortalPolicy
{
    public function marcarLeida(User $user, NotificacionPortal $notificacion): Response
    {
        return (int) $notificacion->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('No autorizado.');
    }
}
