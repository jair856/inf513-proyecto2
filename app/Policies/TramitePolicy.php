<?php

namespace App\Policies;

use App\Models\Tramite;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TramitePolicy
{
    public function misTramites(User $user): Response
    {
        return $user->isDocenteAfiliado()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Docente Afiliado puede consultar sus trámites.');
    }

    public function solicitarCertificacion(User $user): Response
    {
        return $user->isDocenteAfiliado()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Docente Afiliado puede solicitar certificaciones.');
    }

    public function registrarReclamo(User $user): Response
    {
        return $user->isDocenteAfiliado()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Docente Afiliado puede registrar reclamos.');
    }

    public function bandeja(User $user): Response
    {
        return $user->isSecretarioGeneral() || $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado.');
    }

    public function iniciarRevision(User $user, Tramite $tramite): Response
    {
        return $user->isSecretarioGeneral() || $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado.');
    }

    public function resolverCertificacion(User $user, Tramite $tramite): Response
    {
        return $user->isSecretarioGeneral()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a General puede resolver certificaciones.');
    }

    public function resolverReclamo(User $user, Tramite $tramite): Response
    {
        return $user->isSecretarioGeneral()
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretario/a General puede resolver reclamos.');
    }

    public function rechazar(User $user, Tramite $tramite): Response
    {
        return $user->isSecretarioGeneral() || $user->isPresidente()
            ? Response::allow()
            : Response::deny('Acceso denegado.');
    }

    public function descargarRespaldo(User $user, Tramite $tramite): Response
    {
        return $this->puedeDescargarArchivo($user, $tramite)
            ? Response::allow()
            : Response::deny('Acceso denegado: no tiene permiso para descargar este archivo.');
    }

    public function descargarResolucion(User $user, Tramite $tramite): Response
    {
        return $this->puedeDescargarArchivo($user, $tramite)
            ? Response::allow()
            : Response::deny('Acceso denegado: no tiene permiso para descargar este archivo.');
    }

    private function puedeDescargarArchivo(User $user, Tramite $tramite): bool
    {
        if ($user->isPresidente() || $user->isSecretarioGeneral()) {
            return true;
        }

        return $user->isDocenteAfiliado()
            && $user->docente_id !== null
            && (int) $user->docente_id === (int) $tramite->docente_id;
    }
}
