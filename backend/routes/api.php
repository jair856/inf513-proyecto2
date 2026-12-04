<?php

use App\Http\Controllers\Api\AuditoriaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvisoController;
use App\Http\Controllers\Api\BusquedaController;
use App\Http\Controllers\Api\DocenteController;
use App\Http\Controllers\Api\DocumentoController;
use App\Http\Controllers\Api\EgresoController;
use App\Http\Controllers\Api\EstadisticaController;
use App\Http\Controllers\Api\MensajeBuzonController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\NotificacionController;
use App\Http\Controllers\Api\PlanillaAportesController;
use App\Http\Controllers\Api\PublicoController;
use App\Http\Controllers\Api\PushSubscriptionController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\VisitaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - AUPFICH Versión 1 (Basado en Diagramas y Casos de Uso)
|--------------------------------------------------------------------------
*/

// Rutas Públicas
Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:login'); // HU-01
Route::post('visitas', [VisitaController::class, 'registrar'])->middleware('throttle:60,1');
Route::get('publico/buscar', [BusquedaController::class, 'buscarPublico'])->middleware('throttle:30,1');
Route::get('publico/portada', [PublicoController::class, 'portada'])->middleware('throttle:60,1');

// Rutas Autenticadas
Route::middleware(['auth:sanctum', 'throttle:api-user'])->group(function () {
    // Búsqueda global y estadísticas
    Route::get('buscar', [BusquedaController::class, 'buscar']);
    Route::get('estadisticas', [EstadisticaController::class, 'index'])->middleware('permiso:estadisticas.ver');

    // Autenticación y perfil común (Usuario)
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::post('auth/switch-role', [AuthController::class, 'switchRole']);
    Route::post('auth/change-password', [AuthController::class, 'changePassword']); // HU-02
    Route::get('menu', [MenuController::class, 'index']);

    // Notificaciones del portal (SRV-02)
    Route::get('notificaciones', [NotificacionController::class, 'index']);
    Route::post('notificaciones/{notificacion}/leer', [NotificacionController::class, 'marcarLeida']);
    Route::post('notificaciones/leer-todas', [NotificacionController::class, 'marcarTodasLeidas']);
    Route::delete('notificaciones/leidas', [NotificacionController::class, 'eliminarLeidas']);

    // Notificaciones Web Push (móviles y computadoras)
    Route::prefix('push')->group(function () {
        Route::get('/config', [PushSubscriptionController::class, 'config']);
        Route::post('/subscriptions', [PushSubscriptionController::class, 'store']);
        Route::delete('/subscriptions', [PushSubscriptionController::class, 'destroy']);
        Route::post('/test', [PushSubscriptionController::class, 'test'])->middleware('throttle:push-test');
    });

    // M1: Seguridad y Acceso (Presidente)
    Route::prefix('usuarios')->group(function () {
        Route::get('/', [UsuarioController::class, 'index'])->middleware('permiso:usuarios.ver'); // HU-04
        Route::post('/', [UsuarioController::class, 'store'])->middleware('permiso:usuarios.crear');
        Route::put('/{user}/cargo', [UsuarioController::class, 'updateCargo'])->middleware('permiso:usuarios.cambiar-cargo');
        Route::post('/{user}/toggle-activo', [UsuarioController::class, 'toggleActivo'])->middleware('permiso:usuarios.activar');
    });
    Route::get('auditoria', [AuditoriaController::class, 'index'])->middleware('permiso:auditoria.ver');

    // M2: Padrón de Afiliados
    Route::prefix('docentes')->group(function () {
        Route::get('/search', [DocenteController::class, 'search'])->middleware('permiso:docentes.ver'); // HU-10 (Buscador rápido autocompletado)
        Route::get('/', [DocenteController::class, 'index'])->middleware('permiso:docentes.ver');
        Route::post('/', [DocenteController::class, 'store'])->middleware('permiso:docentes.crear'); // HU-07
        Route::put('/{docente}', [DocenteController::class, 'update'])->middleware('permiso:docentes.editar');
        Route::post('/{docente}/cambiar-estado', [DocenteController::class, 'cambiarEstado'])->middleware('permiso:docentes.cambiar-estado'); // HU-08
        Route::get('/{docente}/historial-estados', [DocenteController::class, 'historialEstados'])->middleware('permiso:docentes.ver-historial');
    });

    // M3: Aportes y Finanzas
    Route::prefix('finanzas')->group(function () {
        // Planilla DAF, recaudaciones y cierre de mes (S. Hacienda)
        Route::get('/estado-mes', [PlanillaAportesController::class, 'estadoMes'])->middleware('permiso:aportes.ver');
        Route::get('/cierres', [PlanillaAportesController::class, 'historialCierres'])->middleware('permiso:aportes.ver');
        Route::post('/aporte-docente', [PlanillaAportesController::class, 'storeAporteDocente'])->middleware('permiso:aportes.registrar');
        Route::post('/aporte-federacion', [PlanillaAportesController::class, 'storeAporteFederacion'])->middleware('permiso:aportes.registrar');
        Route::post('/cerrar-mes', [PlanillaAportesController::class, 'validarYCerrarMes'])->middleware('permiso:finanzas.cerrar-mes'); // HU-15
        Route::get('/transparencia-mensual', [PlanillaAportesController::class, 'transparenciaMensual'])->middleware('permiso:finanzas.ver-transparencia');

        // Egresos y Saldo
        Route::get('/saldo', [EgresoController::class, 'saldo'])->middleware('permiso:finanzas.ver-saldo');
        Route::get('/egresos', [EgresoController::class, 'index'])->middleware('permiso:egresos.ver');
        Route::post('/egresos', [EgresoController::class, 'store'])->middleware('permiso:egresos.crear'); // HU-20
        Route::post('/egresos/{egreso}/autorizar', [EgresoController::class, 'autorizar'])->middleware('permiso:egresos.autorizar'); // HU-22 (Presidente)
        Route::post('/egresos/{egreso}/rechazar', [EgresoController::class, 'rechazar'])->middleware('permiso:egresos.rechazar'); // HU-23 (Presidente)
        Route::post('/egresos/{egreso}/ejecutar', [EgresoController::class, 'ejecutar'])->middleware('permiso:egresos.ejecutar'); // Secretaría de Hacienda
        Route::get('/egresos/{egreso}/comprobante-ejecucion', [EgresoController::class, 'comprobanteEjecucion'])->middleware('permiso:finanzas.ver-transparencia');
    });

    // M4: Gestión Documental
    Route::prefix('documentos')->group(function () {
        Route::get('/', [DocumentoController::class, 'index'])->middleware('permiso:documentos.ver'); // HU-35
        Route::post('/', [DocumentoController::class, 'store'])->middleware('permiso:documentos.crear'); // HU-33, HU-34
        Route::get('/{documento}/archivo', [DocumentoController::class, 'archivo'])->middleware('permiso:documentos.ver')->name('documentos.archivo');
        Route::post('/{documento}/toggle-reservado', [DocumentoController::class, 'toggleReservado'])->middleware('permiso:documentos.cambiar-reservado'); // HU-32
    });

    // M5: Comunicación Institucional
    Route::prefix('avisos')->group(function () {
        Route::get('/', [AvisoController::class, 'index'])->middleware('permiso:avisos.ver');
        Route::get('/pendientes', [AvisoController::class, 'pendientes'])->middleware('permiso:avisos.aprobar'); // HU-44 (Presidente)
        Route::post('/', [AvisoController::class, 'store'])->middleware('permiso:avisos.crear'); // HU-38, HU-39 (S. General)
        Route::put('/{aviso}', [AvisoController::class, 'update'])->middleware('permiso:avisos.editar');
        Route::post('/{aviso}/aprobar', [AvisoController::class, 'aprobar'])->middleware('permiso:avisos.aprobar'); // HU-44 (Presidente)
        Route::post('/{aviso}/devolver', [AvisoController::class, 'devolver'])->middleware('permiso:avisos.devolver'); // HU-45 (Presidente)
        Route::get('/calendario', [AvisoController::class, 'calendario'])->middleware('permiso:avisos.ver'); // HU-46 (Docente)
    });

    // M7: Buzón de mensajes (sugerencias, reclamos y felicitaciones)
    Route::prefix('buzon')->group(function () {
        Route::get('/mios', [MensajeBuzonController::class, 'mios'])->middleware('permiso:buzon.enviar');
        Route::post('/', [MensajeBuzonController::class, 'store'])->middleware('permiso:buzon.enviar');
        Route::get('/', [MensajeBuzonController::class, 'index'])->middleware('permiso:buzon.ver-todos');
        Route::post('/{mensajeBuzon}/atender', [MensajeBuzonController::class, 'atender'])->middleware('permiso:buzon.atender');
    });
});
