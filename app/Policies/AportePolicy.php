<?php

namespace App\Policies;

use App\Models\Aporte;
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

    public function listarAportesMes(User $user): Response
    {
        return $user->isSecretarioHacienda()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a de Hacienda puede consultar la planilla.');
    }

    public function create(User $user): Response
    {
        return $user->isSecretarioHacienda()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a de Hacienda puede digitar la planilla de aportes.');
    }

    public function delete(User $user, Aporte $aporte): Response
    {
        return $user->isSecretarioHacienda()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a de Hacienda puede eliminar aportes.');
    }

    public function cerrarMes(User $user): Response
    {
        return $user->isSecretarioHacienda()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a de Hacienda puede cerrar el mes.');
    }

    public function misAportes(User $user): Response
    {
        return $user->isDocenteAfiliado()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Docente Afiliado puede consultar sus aportes.');
    }
}
