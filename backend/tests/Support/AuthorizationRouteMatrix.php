<?php

namespace Tests\Support;

final class AuthorizationRouteMatrix
{
    /**
     * Each case records the HTTP route it exercises and its allowed active cargos.
     * Multiple cases may target one route when they cover distinct ownership rules.
     *
     * @return array<string, array{method: string, uri: string, roles: list<string>, status: int}>
     */
    public static function entries(): array
    {
        return [
            'auth.me' => ['method' => 'GET', 'uri' => 'api/auth/me', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'auth.logout' => ['method' => 'POST', 'uri' => 'api/auth/logout', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'auth.switch-role' => ['method' => 'POST', 'uri' => 'api/auth/switch-role', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'auth.change-password' => ['method' => 'POST', 'uri' => 'api/auth/change-password', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'menu.listar' => ['method' => 'GET', 'uri' => 'api/menu', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'notificaciones.listar' => ['method' => 'GET', 'uri' => 'api/notificaciones', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'notificaciones.marcar-propia' => ['method' => 'POST', 'uri' => 'api/notificaciones/{notificacion}/leer', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'notificaciones.marcar-ajena' => ['method' => 'POST', 'uri' => 'api/notificaciones/{notificacion}/leer', 'roles' => [], 'status' => 200],
            'notificaciones.marcar-todas' => ['method' => 'POST', 'uri' => 'api/notificaciones/leer-todas', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'notificaciones.eliminar-leidas' => ['method' => 'DELETE', 'uri' => 'api/notificaciones/leidas', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'push.config' => ['method' => 'GET', 'uri' => 'api/push/config', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'push.store' => ['method' => 'POST', 'uri' => 'api/push/subscriptions', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 201],
            'push.destroy' => ['method' => 'DELETE', 'uri' => 'api/push/subscriptions', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'push.test' => ['method' => 'POST', 'uri' => 'api/push/test', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'usuarios.listar' => ['method' => 'GET', 'uri' => 'api/usuarios', 'roles' => ['presidente'], 'status' => 200],
            'usuarios.crear' => ['method' => 'POST', 'uri' => 'api/usuarios', 'roles' => ['presidente'], 'status' => 201],
            'usuarios.cambiar-cargo' => ['method' => 'PUT', 'uri' => 'api/usuarios/{user}/cargo', 'roles' => ['presidente'], 'status' => 200],
            'usuarios.activar-desactivar' => ['method' => 'POST', 'uri' => 'api/usuarios/{user}/toggle-activo', 'roles' => ['presidente'], 'status' => 200],
            'docentes.buscar' => ['method' => 'GET', 'uri' => 'api/docentes/search', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'docentes.listar' => ['method' => 'GET', 'uri' => 'api/docentes', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'docentes.registrar' => ['method' => 'POST', 'uri' => 'api/docentes', 'roles' => ['secretario_general'], 'status' => 201],
            'docentes.actualizar' => ['method' => 'PUT', 'uri' => 'api/docentes/{docente}', 'roles' => ['secretario_general'], 'status' => 200],
            'docentes.cambiar-estado' => ['method' => 'POST', 'uri' => 'api/docentes/{docente}/cambiar-estado', 'roles' => ['secretario_general'], 'status' => 200],
            'docentes.historial' => ['method' => 'GET', 'uri' => 'api/docentes/{docente}/historial-estados', 'roles' => ['presidente', 'secretario_general'], 'status' => 200],
            'aportes.estado-mes' => ['method' => 'GET', 'uri' => 'api/finanzas/estado-mes', 'roles' => ['secretario_hacienda'], 'status' => 200],
            'finanzas.cierres' => ['method' => 'GET', 'uri' => 'api/finanzas/cierres', 'roles' => ['secretario_hacienda'], 'status' => 200],
            'finanzas.aporte-docente' => ['method' => 'POST', 'uri' => 'api/finanzas/aporte-docente', 'roles' => ['secretario_hacienda'], 'status' => 200],
            'aportes.cerrar-mes' => ['method' => 'POST', 'uri' => 'api/finanzas/cerrar-mes', 'roles' => ['secretario_hacienda'], 'status' => 200],
            'finanzas.aporte-federacion' => ['method' => 'POST', 'uri' => 'api/finanzas/aporte-federacion', 'roles' => ['secretario_hacienda'], 'status' => 200],
            'finanzas.transparencia-mensual' => ['method' => 'GET', 'uri' => 'api/finanzas/transparencia-mensual', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'egresos.saldo' => ['method' => 'GET', 'uri' => 'api/finanzas/saldo', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'egresos.listar' => ['method' => 'GET', 'uri' => 'api/finanzas/egresos', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'egresos.crear' => ['method' => 'POST', 'uri' => 'api/finanzas/egresos', 'roles' => ['secretario_hacienda', 'secretario_general'], 'status' => 201],
            'egresos.autorizar' => ['method' => 'POST', 'uri' => 'api/finanzas/egresos/{egreso}/autorizar', 'roles' => ['presidente'], 'status' => 200],
            'egresos.rechazar' => ['method' => 'POST', 'uri' => 'api/finanzas/egresos/{egreso}/rechazar', 'roles' => ['presidente'], 'status' => 200],
            'egresos.ejecutar' => ['method' => 'POST', 'uri' => 'api/finanzas/egresos/{egreso}/ejecutar', 'roles' => ['secretario_hacienda'], 'status' => 200],
            'egresos.comprobante-ejecucion' => ['method' => 'GET', 'uri' => 'api/finanzas/egresos/{egreso}/comprobante-ejecucion', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'documentos.listar' => ['method' => 'GET', 'uri' => 'api/documentos', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'documentos.crear-acta' => ['method' => 'POST', 'uri' => 'api/documentos', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 201],
            'documentos.crear-balance' => ['method' => 'POST', 'uri' => 'api/documentos', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 201],
            'documentos.crear-resolucion' => ['method' => 'POST', 'uri' => 'api/documentos', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 201],
            'documentos.crear-otro' => ['method' => 'POST', 'uri' => 'api/documentos', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 201],
            'documentos.reservado' => ['method' => 'POST', 'uri' => 'api/documentos/{documento}/toggle-reservado', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'documentos.archivo' => ['method' => 'GET', 'uri' => 'api/documentos/{documento}/archivo', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'avisos.listar' => ['method' => 'GET', 'uri' => 'api/avisos', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'avisos.pendientes' => ['method' => 'GET', 'uri' => 'api/avisos/pendientes', 'roles' => ['presidente'], 'status' => 200],
            'avisos.crear' => ['method' => 'POST', 'uri' => 'api/avisos', 'roles' => ['secretario_general'], 'status' => 201],
            'avisos.editar-propio' => ['method' => 'PUT', 'uri' => 'api/avisos/{aviso}', 'roles' => ['secretario_general'], 'status' => 200],
            'avisos.aprobar' => ['method' => 'POST', 'uri' => 'api/avisos/{aviso}/aprobar', 'roles' => ['presidente'], 'status' => 200],
            'avisos.devolver' => ['method' => 'POST', 'uri' => 'api/avisos/{aviso}/devolver', 'roles' => ['presidente'], 'status' => 200],
            'avisos.calendario' => ['method' => 'GET', 'uri' => 'api/avisos/calendario', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'buzon.crear' => ['method' => 'POST', 'uri' => 'api/buzon', 'roles' => ['docente_afiliado'], 'status' => 201],
            'buzon.propios' => ['method' => 'GET', 'uri' => 'api/buzon/mios', 'roles' => ['docente_afiliado'], 'status' => 200],
            'buzon.listar' => ['method' => 'GET', 'uri' => 'api/buzon', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'buzon.atender' => ['method' => 'POST', 'uri' => 'api/buzon/{mensajeBuzon}/atender', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'busqueda.global' => ['method' => 'GET', 'uri' => 'api/buscar', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 'status' => 200],
            'estadisticas.dashboard' => ['method' => 'GET', 'uri' => 'api/estadisticas', 'roles' => ['presidente', 'secretario_general', 'secretario_hacienda'], 'status' => 200],
            'auditoria.listar' => ['method' => 'GET', 'uri' => 'api/auditoria', 'roles' => ['presidente'], 'status' => 200],
        ];
    }

    /** @return array<string, array{0: string, 1: list<string>, 2: int, 3: string, 4: string}> */
    public static function pestDataset(): array
    {
        $dataset = [];

        foreach (self::entries() as $endpoint => $entry) {
            $dataset[$endpoint] = [
                $endpoint,
                $entry['roles'],
                $entry['status'],
                $entry['method'],
                $entry['uri'],
            ];
        }

        return $dataset;
    }
}
