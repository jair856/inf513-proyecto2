<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function index(User $user): Response
    {
        return $user->tienePermisoActivo('usuarios.ver')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }

    public function create(User $user): Response
    {
        return $user->tienePermisoActivo('usuarios.crear')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }

    public function updateCargo(User $user, User $cuenta): Response
    {
        return $user->tienePermisoActivo('usuarios.cambiar-cargo')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }

    public function toggleActivo(User $user, User $cuenta): Response
    {
        return $user->tienePermisoActivo('usuarios.activar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }
}
