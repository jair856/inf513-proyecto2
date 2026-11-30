<?php

namespace App\Policies;

use App\Models\Aviso;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AvisoPolicy
{
    public function pendientes(User $user): Response
    {
        return $user->tienePermisoActivo('avisos.aprobar')
            ? Response::allow()
            : Response::deny('Acceso denegado.');
    }

    public function create(User $user): Response
    {
        return $user->tienePermisoActivo('avisos.crear')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a General puede redactar avisos.');
    }

    public function update(User $user, Aviso $aviso): Response
    {
        if (! $user->tienePermisoActivo('avisos.editar')) {
            return Response::deny('Acceso denegado: solo Secretario/a General puede editar avisos.');
        }

        return (int) $aviso->redactado_por === (int) $user->id
            ? Response::allow()
            : Response::deny('Acceso denegado: solo el autor puede editar este aviso.');
    }

    public function aprobar(User $user, Aviso $aviso): Response
    {
        return $user->tienePermisoActivo('avisos.aprobar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede aprobar avisos.');
    }

    public function devolver(User $user, Aviso $aviso): Response
    {
        return $user->tienePermisoActivo('avisos.devolver')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede devolver avisos.');
    }
}
