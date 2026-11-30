<?php

namespace App\Policies;

use App\Models\MensajeBuzon;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MensajeBuzonPolicy
{
    public function create(User $user): Response
    {
        return $user->tienePermisoActivo('buzon.enviar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Docente Afiliado puede enviar mensajes al buzón.');
    }

    public function viewOwn(User $user): Response
    {
        return $user->tienePermisoActivo('buzon.enviar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Docente Afiliado puede consultar sus mensajes.');
    }

    public function viewAny(User $user): Response
    {
        return $user->tienePermisoActivo('buzon.ver-todos')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo la directiva puede consultar el buzón.');
    }

    public function atender(User $user, MensajeBuzon $mensajeBuzon): Response
    {
        return $user->tienePermisoActivo('buzon.atender')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo la directiva puede atender mensajes.');
    }
}
