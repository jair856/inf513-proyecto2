<?php

namespace App\Policies;

use App\Models\Backup;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BackupPolicy
{
    public function index(User $user): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede acceder a las copias de seguridad.');
    }

    public function generarManual(User $user): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado.');
    }

    public function descargar(User $user, Backup $backup): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado.');
    }
}
