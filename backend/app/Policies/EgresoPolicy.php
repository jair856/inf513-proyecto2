<?php

namespace App\Policies;

use App\Models\Egreso;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EgresoPolicy
{
    public function index(User $user): Response
    {
        return $user->tienePermisoActivo('egresos.ver')
            ? Response::allow()
            : Response::deny('Acceso denegado: no puede consultar egresos.');
    }

    public function saldo(User $user): Response
    {
        return $user->tienePermisoActivo('finanzas.ver-saldo')
            ? Response::allow()
            : Response::deny('Acceso denegado: no puede consultar el saldo.');
    }

    public function create(User $user): Response
    {
        return $user->tienePermisoActivo('egresos.crear')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretaría General o Secretaría de Hacienda pueden registrar egresos.');
    }

    public function autorizar(User $user, Egreso $egreso): Response
    {
        return $user->tienePermisoActivo('egresos.autorizar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede autorizar solicitudes de egreso.');
    }

    public function rechazar(User $user, Egreso $egreso): Response
    {
        return $user->tienePermisoActivo('egresos.rechazar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Presidente puede rechazar solicitudes de egreso.');
    }

    public function ejecutar(User $user, Egreso $egreso): Response
    {
        return $user->tienePermisoActivo('egresos.ejecutar')
            ? Response::allow()
            : Response::deny('Acceso denegado: solo Secretaría de Hacienda puede ejecutar egresos autorizados.');
    }

    public function descargarComprobanteEjecucion(User $user, Egreso $egreso): Response
    {
        return $user->tienePermisoActivo('finanzas.ver-transparencia')
            ? Response::allow()
            : Response::deny('Acceso denegado: no tiene permiso para descargar este comprobante.');
    }
}
