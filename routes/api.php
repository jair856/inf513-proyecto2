<?php

use App\Http\Controllers\Api\{
    AuthController,
    UsuarioController,
    DocenteController,
    PlanillaAportesController,
    EgresoController,
    DocumentoController,
    AvisoController,
    TramiteController,
    BackupController,
    NotificacionController
};
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - AUPFICH Versión 1 (Basado en Diagramas y Casos de Uso)
|--------------------------------------------------------------------------
*/

// Rutas Públicas
Route::post('auth/login', [AuthController::class, 'login']); // HU-01

// Rutas Autenticadas
Route::middleware('auth:sanctum')->group(function () {
    // Autenticación y perfil común (Usuario)
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::post('auth/switch-role', [AuthController::class, 'switchRole']);
    Route::post('auth/change-password', [AuthController::class, 'changePassword']); // HU-02

    // Notificaciones del portal (SRV-02)
    Route::get('notificaciones', [NotificacionController::class, 'index']);
    Route::post('notificaciones/{notificacion}/leer', [NotificacionController::class, 'marcarLeida']);
    Route::post('notificaciones/leer-todas', [NotificacionController::class, 'marcarTodasLeidas']);

    // M1: Seguridad y Acceso (Presidente)
    Route::prefix('usuarios')->group(function () {
        Route::get('/', [UsuarioController::class, 'index']); // HU-04
        Route::post('/', [UsuarioController::class, 'store']);
        Route::put('/{user}/cargo', [UsuarioController::class, 'updateCargo']);
        Route::post('/{user}/toggle-activo', [UsuarioController::class, 'toggleActivo']);
    });

    Route::prefix('backups')->group(function () {
        Route::get('/', [BackupController::class, 'index']); // HU-63
        Route::post('/generar-manual', [BackupController::class, 'generarManual']);
        Route::get('/{backup}/descargar', [BackupController::class, 'descargar']);
    });


    // M2: Padrón de Afiliados
    Route::prefix('docentes')->group(function () {
        Route::get('/search', [DocenteController::class, 'search']); // HU-10 (Buscador rápido autocompletado)
        Route::get('/', [DocenteController::class, 'index']);
        Route::post('/', [DocenteController::class, 'store']); // HU-07
        Route::post('/{docente}/cambiar-estado', [DocenteController::class, 'cambiarEstado']); // HU-08
        Route::get('/{docente}/historial-estados', [DocenteController::class, 'historialEstados']);
    });

    // M3: Aportes y Finanzas
    Route::prefix('finanzas')->group(function () {
        // Planilla DAF y cierre de mes (S. Hacienda)
        Route::get('/estado-mes', [PlanillaAportesController::class, 'estadoMes']);
        Route::get('/aportes-mes', [PlanillaAportesController::class, 'listarAportesMes']);
        Route::post('/aportes', [PlanillaAportesController::class, 'storeAporte']); // HU-14
        Route::delete('/aportes/{aporte}', [PlanillaAportesController::class, 'destroyAporte']);
        Route::post('/cerrar-mes', [PlanillaAportesController::class, 'validarYCerrarMes']); // HU-15

        // Mis aportes (Docente Afiliado)
        Route::get('/mis-aportes', [PlanillaAportesController::class, 'misAportes']); // HU-17

        // Egresos y Saldo
        Route::get('/saldo', [EgresoController::class, 'saldo']);
        Route::get('/egresos', [EgresoController::class, 'index']);
        Route::get('/egresos/{egreso}/comprobante', [EgresoController::class, 'comprobante'])->name('egresos.comprobante');
        Route::post('/egresos', [EgresoController::class, 'store']); // HU-20
        Route::post('/egresos/{egreso}/autorizar', [EgresoController::class, 'autorizar']); // HU-22 (Presidente)
        Route::post('/egresos/{egreso}/rechazar', [EgresoController::class, 'rechazar']); // HU-23 (Presidente)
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

    // M6: Trámites Gremiales
    Route::prefix('tramites')->group(function () {
        // Docente
        Route::get('/mis-tramites', [TramiteController::class, 'misTramites']); // HU-50
        Route::post('/certificacion', [TramiteController::class, 'solicitarCertificacion']); // HU-48
        Route::post('/reclamo', [TramiteController::class, 'registrarReclamo']); // HU-49

        // Descargas protegidas de archivos adjuntos
        Route::get('/{tramite}/respaldo', [TramiteController::class, 'respaldo'])->name('tramites.respaldo');
        Route::get('/{tramite}/resolucion', [TramiteController::class, 'resolucion'])->name('tramites.resolucion');

        // Secretaría General
        Route::get('/bandeja', [TramiteController::class, 'bandeja']); // HU-51
        Route::post('/{tramite}/iniciar-revision', [TramiteController::class, 'iniciarRevision']); // HU-51
        Route::post('/{tramite}/resolver-certificacion', [TramiteController::class, 'resolverCertificacion']); // HU-52
        Route::post('/{tramite}/resolver-reclamo', [TramiteController::class, 'resolverReclamo']); // HU-53
        Route::post('/{tramite}/rechazar', [TramiteController::class, 'rechazar']);
    });
});
