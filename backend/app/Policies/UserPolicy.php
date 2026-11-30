<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function index(User $user): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }

    public function create(User $user): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }

    public function updateCargo(User $user, User $cuenta): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }

    public function toggleActivo(User $user, User $cuenta): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede gestionar usuarios.');
    }
}
