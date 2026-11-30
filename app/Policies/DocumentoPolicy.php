<?php

namespace App\Policies;

use App\Models\Documento;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DocumentoPolicy
{
    public function create(User $user, mixed $tipo): Response
    {
        if ($user->isPresidente() || $user->isSecretarioGeneral() || $user->isSecretarioHacienda()) {
            return Response::allow();
        }

        return Response::deny('Acceso denegado: solo el personal directivo puede publicar documentos.');
    }

    public function toggleReservado(User $user, Documento $documento): Response
    {
        return ($user->isPresidente() || $user->isSecretarioGeneral() || $user->isSecretarioHacienda())
            ? Response::allow()
            : Response::deny('Acceso denegado: solo el personal directivo puede cambiar la condición de reservado.');
    }

    public function descargarArchivo(User $user, Documento $documento): Response
    {
        $visible = Documento::query()
            ->whereKey($documento->getKey())
            ->visiblesPara($user)
            ->exists();

        return $visible
            ? Response::allow()
            : Response::deny('Acceso denegado: no tiene permiso para descargar este documento.');
    }
}
