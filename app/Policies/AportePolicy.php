<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class AportePolicy
{
    public function estadoMes(User $user): Response
    {
        return $user->isSecretarioHacienda()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a de Hacienda puede consultar la planilla.');
    }

    public function create(User $user): Response
    {
        return $user->isSecretarioHacienda()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a de Hacienda puede gestionar aportes.');
    }

    public function cerrarMes(User $user): Response
    {
        return $user->isSecretarioHacienda()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a de Hacienda puede cerrar el mes.');
    }
}
