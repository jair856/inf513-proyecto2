<?php

namespace App\Policies;

use App\Models\Documento;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DocumentoPolicy
{
    public function create(User $user, mixed $tipo): Response
    {
        if ($tipo === 'balance') {
            return $user->isPresidente() || $user->isSecretarioHacienda()
                ? Response::allow()
                : Response::deny('Acceso denegado: solo Secretaría de Hacienda o Presidente puede publicar balances.');
        }

        if (in_array($tipo, ['acta', 'resolucion'], true)) {
            return $user->isPresidente() || $user->isSecretarioGeneral()
                ? Response::allow()
                : Response::deny('Acceso denegado: solo Secretaría General o Presidente puede publicar actas y resoluciones.');
        }

        return $user->isDocenteAfiliado()
            ? Response::deny('Acceso denegado: solo el personal administrativo puede publicar documentos.')
            : Response::allow();
    }

    public function toggleReservado(User $user, Documento $documento): Response
    {
        return $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede cambiar la condición de reservado.');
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
