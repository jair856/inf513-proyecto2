<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvisoController;
use App\Http\Controllers\Api\DocenteController;
use App\Http\Controllers\Api\DocumentoController;
use App\Http\Controllers\Api\EgresoController;
use App\Http\Controllers\Api\MensajeBuzonController;
use App\Http\Controllers\Api\NotificacionController;
use App\Http\Controllers\Api\PlanillaAportesController;
use App\Http\Controllers\Api\PushSubscriptionController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - AUPFICH Versión 1 (Basado en Diagramas y Casos de Uso)
|--------------------------------------------------------------------------
*/

// Rutas Públicas
Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:login'); // HU-01

// Rutas Autenticadas
Route::middleware(['auth:sanctum', 'password.changed'])->group(function () {
    // Autenticación y perfil común (Usuario)
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::post('auth/switch-role', [AuthController::class, 'switchRole']);
    Route::post('auth/change-password', [AuthController::class, 'changePassword']); // HU-02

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
        Route::post('/test', [PushSubscriptionController::class, 'test']);
    });

    // M1: Seguridad y Acceso (Presidente)
    Route::prefix('usuarios')->group(function () {
        Route::get('/', [UsuarioController::class, 'index']); // HU-04
        Route::post('/', [UsuarioController::class, 'store']);
        Route::put('/{user}/cargo', [UsuarioController::class, 'updateCargo']);
        Route::post('/{user}/toggle-activo', [UsuarioController::class, 'toggleActivo']);
    });

    // M2: Padrón de Afiliados
    Route::prefix('docentes')->group(function () {
        Route::get('/search', [DocenteController::class, 'search']); // HU-10 (Buscador rápido autocompletado)
        Route::get('/', [DocenteController::class, 'index']);
        Route::post('/', [DocenteController::class, 'store']); // HU-07
        Route::put('/{docente}', [DocenteController::class, 'update']);
        Route::post('/{docente}/cambiar-estado', [DocenteController::class, 'cambiarEstado']); // HU-08
        Route::get('/{docente}/historial-estados', [DocenteController::class, 'historialEstados']);
    });

    // M3: Aportes y Finanzas
    Route::prefix('finanzas')->group(function () {
        // Planilla DAF, recaudaciones y cierre de mes (S. Hacienda)
        Route::get('/estado-mes', [PlanillaAportesController::class, 'estadoMes']);
        Route::get('/cierres', [PlanillaAportesController::class, 'historialCierres']);
        Route::post('/aporte-docente', [PlanillaAportesController::class, 'storeAporteDocente']);
        Route::post('/aporte-federacion', [PlanillaAportesController::class, 'storeAporteFederacion']);
        Route::post('/cerrar-mes', [PlanillaAportesController::class, 'validarYCerrarMes']); // HU-15
        Route::get('/transparencia-mensual', [PlanillaAportesController::class, 'transparenciaMensual']);

        // Egresos y Saldo
        Route::get('/saldo', [EgresoController::class, 'saldo']);
        Route::get('/egresos', [EgresoController::class, 'index']);
        Route::post('/egresos', [EgresoController::class, 'store']); // HU-20
        Route::post('/egresos/{egreso}/autorizar', [EgresoController::class, 'autorizar']); // HU-22 (Presidente)
        Route::post('/egresos/{egreso}/rechazar', [EgresoController::class, 'rechazar']); // HU-23 (Presidente)
        Route::post('/egresos/{egreso}/ejecutar', [EgresoController::class, 'ejecutar']); // Secretaría de Hacienda
        Route::get('/egresos/{egreso}/comprobante-ejecucion', [EgresoController::class, 'comprobanteEjecucion']);
    });

    // M4: Gestión Documental
    Route::prefix('documentos')->group(function () {
        Route::get('/', [DocumentoController::class, 'index']); // HU-35
        Route::post('/', [DocumentoController::class, 'store']); // HU-33, HU-34
        Route::get('/{documento}/archivo', [DocumentoController::class, 'archivo'])->name('documentos.archivo');
        Route::post('/{documento}/toggle-reservado', [DocumentoController::class, 'toggleReservado']); // HU-32 (Presidente)
    });

    // M5: Comunicación Institucional
    Route::prefix('avisos')->group(function () {
        Route::get('/', [AvisoController::class, 'index']);
        Route::get('/pendientes', [AvisoController::class, 'pendientes']); // HU-44 (Presidente)
        Route::post('/', [AvisoController::class, 'store']); // HU-38, HU-39 (S. General)
        Route::put('/{aviso}', [AvisoController::class, 'update']);
        Route::post('/{aviso}/aprobar', [AvisoController::class, 'aprobar']); // HU-44 (Presidente)
        Route::post('/{aviso}/devolver', [AvisoController::class, 'devolver']); // HU-45 (Presidente)
        Route::get('/calendario', [AvisoController::class, 'calendario']); // HU-46 (Docente)
    });

    // M7: Buzón de mensajes (sugerencias, reclamos y felicitaciones)
    Route::prefix('buzon')->group(function () {
        Route::get('/mios', [MensajeBuzonController::class, 'mios']);
        Route::post('/', [MensajeBuzonController::class, 'store']);
        Route::get('/', [MensajeBuzonController::class, 'index']);
        Route::post('/{mensajeBuzon}/atender', [MensajeBuzonController::class, 'atender']);
    });
});
