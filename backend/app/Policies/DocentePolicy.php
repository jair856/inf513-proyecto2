<?php

namespace App\Policies;

use App\Models\Docente;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DocentePolicy
{
    public function search(User $user): Response
    {
        return $user->tienePermisoActivo('docentes.ver')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo el personal administrativo puede realizar búsquedas en el padrón.');
    }

    public function index(User $user): Response
    {
        return $user->tienePermisoActivo('docentes.ver')
            ? Response::allow()
            : Response::deny('Acceso denegado.');
    }

    public function create(User $user): Response
    {
        return $user->tienePermisoActivo('docentes.crear')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a General puede registrar docentes.');
    }

    public function update(User $user, Docente $docente): Response
    {
        return $user->tienePermisoActivo('docentes.editar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a General puede editar docentes.');
    }

    public function cambiarEstado(User $user, Docente $docente): Response
    {
        return $user->tienePermisoActivo('docentes.cambiar-estado')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a General puede cambiar el estado de afiliación.');
    }

    public function historialEstados(User $user, Docente $docente): Response
    {
        return $user->tienePermisoActivo('docentes.ver-historial')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a General o Presidente pueden consultar el historial.');
    }
}
