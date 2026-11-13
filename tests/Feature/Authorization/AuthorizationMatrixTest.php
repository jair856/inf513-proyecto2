<?php

use App\Models\Aporte;
use App\Models\Aviso;
use App\Models\Backup;
use App\Models\Documento;
use App\Models\Docente;
use App\Models\Egreso;
use App\Models\NotificacionPortal;
use App\Models\Tramite;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\Support\AuthorizationTestHelper;

dataset('authorization endpoints', [
    'auth.me' => ['auth.me', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'auth.logout' => ['auth.logout', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'auth.switch-role' => ['auth.switch-role', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'auth.change-password' => ['auth.change-password', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'notificaciones.listar' => ['notificaciones.listar', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'notificaciones.marcar-propia' => ['notificaciones.marcar-propia', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'notificaciones.marcar-ajena' => ['notificaciones.marcar-ajena', [], 200],
    'notificaciones.marcar-todas' => ['notificaciones.marcar-todas', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'usuarios.listar' => ['usuarios.listar', ['presidente'], 200],
    'usuarios.crear' => ['usuarios.crear', ['presidente'], 201],
    'usuarios.cambiar-cargo' => ['usuarios.cambiar-cargo', ['presidente'], 200],
    'usuarios.activar-desactivar' => ['usuarios.activar-desactivar', ['presidente'], 200],
    'docentes.buscar' => ['docentes.buscar', ['presidente', 'secretario_general', 'secretario_hacienda'], 200],
    'docentes.listar' => ['docentes.listar', ['presidente', 'secretario_general', 'secretario_hacienda'], 200],
    'docentes.registrar' => ['docentes.registrar', ['secretario_general'], 201],
    'docentes.cambiar-estado' => ['docentes.cambiar-estado', ['secretario_general'], 200],
    'docentes.historial' => ['docentes.historial', ['presidente', 'secretario_general'], 200],
    'backups.listar' => ['backups.listar', ['presidente'], 200],
    'backups.generar' => ['backups.generar', ['presidente'], 201],
    'backups.descargar' => ['backups.descargar', ['presidente'], 200],
    'aportes.estado-mes' => ['aportes.estado-mes', ['secretario_hacienda'], 200],
    'aportes.listar-mes' => ['aportes.listar-mes', ['secretario_hacienda'], 200],
    'aportes.crear' => ['aportes.crear', ['secretario_hacienda'], 201],
    'aportes.eliminar' => ['aportes.eliminar', ['secretario_hacienda'], 200],
    'aportes.cerrar-mes' => ['aportes.cerrar-mes', ['secretario_hacienda'], 200],
    'aportes.propios' => ['aportes.propios', ['docente_afiliado'], 200],
    'egresos.saldo' => ['egresos.saldo', ['presidente', 'secretario_general', 'secretario_hacienda'], 200],
    'egresos.listar' => ['egresos.listar', ['presidente', 'secretario_general', 'secretario_hacienda'], 200],
    'egresos.crear' => ['egresos.crear', ['secretario_hacienda'], 201],
    'egresos.autorizar' => ['egresos.autorizar', ['presidente'], 200],
    'egresos.rechazar' => ['egresos.rechazar', ['presidente'], 200],
    'documentos.listar' => ['documentos.listar', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'documentos.crear-acta' => ['documentos.crear-acta', ['presidente', 'secretario_general'], 201],
    'documentos.crear-balance' => ['documentos.crear-balance', ['presidente', 'secretario_hacienda'], 201],
    'documentos.reservado' => ['documentos.reservado', ['presidente'], 200],
    'avisos.listar' => ['avisos.listar', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'avisos.pendientes' => ['avisos.pendientes', ['presidente'], 200],
    'avisos.crear' => ['avisos.crear', ['secretario_general'], 201],
    'avisos.editar-propio' => ['avisos.editar-propio', ['secretario_general'], 200],
    'avisos.aprobar' => ['avisos.aprobar', ['presidente'], 200],
    'avisos.devolver' => ['avisos.devolver', ['presidente'], 200],
    'avisos.calendario' => ['avisos.calendario', ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], 200],
    'tramites.propio' => ['tramites.propio', ['docente_afiliado'], 200],
    'tramites.crear-certificacion' => ['tramites.crear-certificacion', ['docente_afiliado'], 201],
    'tramites.crear-reclamo' => ['tramites.crear-reclamo', ['docente_afiliado'], 201],
    'tramites.bandeja' => ['tramites.bandeja', ['presidente', 'secretario_general'], 200],
    'tramites.iniciar-revision' => ['tramites.iniciar-revision', ['presidente', 'secretario_general'], 200],
    'tramites.resolver-certificacion' => ['tramites.resolver-certificacion', ['secretario_general'], 200],
    'tramites.resolver-reclamo' => ['tramites.resolver-reclamo', ['secretario_general'], 200],
    'tramites.rechazar' => ['tramites.rechazar', ['presidente', 'secretario_general'], 200],
]);

it('aplica la matriz de acceso a endpoints protegidos usando el cargo activo del token', function (string $endpoint, array $allowedCargos, int $allowedStatus): void {
    $docente = AuthorizationTestHelper::docente();

    $actor = AuthorizationTestHelper::authenticate(
        in_array('docente_afiliado', $allowedCargos, true) ? 'docente_afiliado' : 'presidente',
        $docente
    );

    $target = AuthorizationTestHelper::user('docente_afiliado', $docente);
    $backup = Backup::create([
        'tipo' => 'manual', 'alcance' => 'diario', 'nombre_archivo' => 'qa.zip',
        'archivo_path' => 'backups/qa.zip', 'tamano_bytes' => 1, 'estado' => 'exitoso',
    ]);
    $this->app->storagePath('app/backups');
    \Illuminate\Support\Facades\File::ensureDirectoryExists($this->app->storagePath('app/backups'));
    file_put_contents($this->app->storagePath('app/backups/qa.zip'), 'qa');

    $run = function (string $cargo) use ($endpoint, $allowedCargos, $allowedStatus, $docente, $target, $backup): void {
        $actor = AuthorizationTestHelper::authenticate($cargo, $docente);
        $ownNotification = NotificacionPortal::create([
            'user_id' => $actor->id, 'titulo' => 'QA', 'mensaje' => 'Prueba', 'leido' => false,
        ]);
        $foreignNotification = NotificacionPortal::create([
            'user_id' => $target->id, 'titulo' => 'QA ajena', 'mensaje' => 'Prueba', 'leido' => false,
        ]);
        $aporte = Aporte::create([
            'docente_id' => $docente->id, 'mes' => array_search($cargo, ['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'], true) + 1, 'gestion' => 2050,
            'monto' => 100, 'estado' => 'conciliado', 'fecha_digitacion' => now(),
        ]);
        $egreso = Egreso::create([
            'fecha' => now()->toDateString(), 'concepto' => 'QA', 'monto' => 1,
            'beneficiario' => 'QA', 'comprobante_path' => 'qa.pdf', 'estado' => 'pendiente',
        ]);
        $documento = Documento::create([
            'titulo' => 'QA', 'tipo' => 'acta', 'fecha' => now()->toDateString(),
            'gestion' => 2050, 'archivo_path' => 'qa.pdf', 'publicado' => true,
        ]);
        $aviso = Aviso::create([
            'tipo' => 'comunicado', 'titulo' => 'QA', 'contenido' => 'Prueba',
            'estado' => $endpoint === 'avisos.editar-propio' ? 'borrador' : 'pendiente_aprobacion', 'redactado_por' => $actor->id,
        ]);
        $tramite = Tramite::create([
            'numero_seguimiento' => 'QA-'.bin2hex(random_bytes(5)), 'docente_id' => $docente->id,
            'tipo' => $endpoint === 'tramites.resolver-reclamo' ? 'reclamo_daf' : 'certificacion_gremial', 'tipo_certificacion' => 'Trabajo', 'motivo' => 'Motivo de prueba',
            'meses_reclamados' => [1],
            'estado' => 'recibido',
        ]);

        $response = match ($endpoint) {
            'auth.me' => $this->getJson('/api/auth/me'),
            'auth.logout' => $this->postJson('/api/auth/logout'),
            'auth.switch-role' => $this->postJson('/api/auth/switch-role', ['cargo' => $cargo]),
            'auth.change-password' => $this->postJson('/api/auth/change-password', ['current_password' => 'Test-password-123', 'new_password' => 'New-test-password-123', 'new_password_confirmation' => 'New-test-password-123']),
            'notificaciones.listar' => $this->getJson('/api/notificaciones'),
            'notificaciones.marcar-propia' => $this->postJson("/api/notificaciones/{$ownNotification->id}/leer"),
            'notificaciones.marcar-ajena' => $this->postJson("/api/notificaciones/{$foreignNotification->id}/leer"),
            'notificaciones.marcar-todas' => $this->postJson('/api/notificaciones/leer-todas'),
            'usuarios.listar' => $this->getJson('/api/usuarios'),
            'usuarios.crear' => $this->postJson('/api/usuarios', ['name' => 'Cuenta QA', 'email' => uniqid().'@example.test', 'ci' => uniqid(), 'cargo' => 'secretario_hacienda']),
            'usuarios.cambiar-cargo' => $this->putJson("/api/usuarios/{$target->id}/cargo", ['cargo' => 'secretario_hacienda']),
            'usuarios.activar-desactivar' => $this->postJson("/api/usuarios/{$target->id}/toggle-activo"),
            'docentes.buscar' => $this->getJson('/api/docentes/search?q=QA'),
            'docentes.listar' => $this->getJson('/api/docentes'),
            'docentes.registrar' => $this->postJson('/api/docentes', ['nombres' => 'QA', 'apellidos' => 'Docente', 'ci' => uniqid(), 'codigo_docente' => str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT), 'carrera' => 'QA', 'celular' => '70000000', 'direccion' => 'QA', 'email' => uniqid().'@example.test']),
            'docentes.cambiar-estado' => $this->postJson("/api/docentes/{$docente->id}/cambiar-estado", ['nuevo_estado' => 'inactivo']),
            'docentes.historial' => $this->getJson("/api/docentes/{$docente->id}/historial-estados"),
            'backups.listar' => $this->getJson('/api/backups'),
            'backups.generar' => $this->postJson('/api/backups/generar-manual', ['password' => 'Test-password-123', 'alcance' => 'diario']),
            'backups.descargar' => $this->get("/api/backups/{$backup->id}/descargar"),
            'aportes.estado-mes' => $this->getJson('/api/finanzas/estado-mes'),
            'aportes.listar-mes' => $this->getJson('/api/finanzas/aportes-mes'),
            'aportes.crear' => $this->postJson('/api/finanzas/aportes', ['docente_id' => $docente->id, 'mes' => 1, 'gestion' => 2049]),
            'aportes.eliminar' => $this->deleteJson("/api/finanzas/aportes/{$aporte->id}"),
            'aportes.cerrar-mes' => $this->postJson('/api/finanzas/cerrar-mes', ['mes' => 12, 'gestion' => 2049, 'total_impreso' => 0]),
            'aportes.propios' => $this->getJson('/api/finanzas/mis-aportes'),
            'egresos.saldo' => $this->getJson('/api/finanzas/saldo'),
            'egresos.listar' => $this->getJson('/api/finanzas/egresos'),
            'egresos.crear' => $this->post('/api/finanzas/egresos', ['fecha' => now()->toDateString(), 'concepto' => 'QA', 'monto' => 1, 'beneficiario' => 'QA', 'comprobante' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf')]),
            'egresos.autorizar' => $this->postJson("/api/finanzas/egresos/{$egreso->id}/autorizar"),
            'egresos.rechazar' => $this->postJson("/api/finanzas/egresos/{$egreso->id}/rechazar", ['motivo_rechazo' => 'Motivo QA']),
            'documentos.listar' => $this->getJson('/api/documentos'),
            'documentos.crear-acta', 'documentos.crear-balance' => $this->post('/api/documentos', ['titulo' => 'QA', 'tipo' => $endpoint === 'documentos.crear-acta' ? 'acta' : 'balance', 'fecha' => now()->toDateString(), 'gestion' => 2050, 'archivo' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf')]),
            'documentos.reservado' => $this->postJson("/api/documentos/{$documento->id}/toggle-reservado", ['es_reservado' => true, 'cargos_habilitados' => ['secretario_general']]),
            'avisos.listar' => $this->getJson('/api/avisos'),
            'avisos.pendientes' => $this->getJson('/api/avisos/pendientes'),
            'avisos.crear' => $this->postJson('/api/avisos', ['tipo' => 'comunicado', 'titulo' => 'QA', 'contenido' => 'Prueba']),
            'avisos.editar-propio' => $this->putJson("/api/avisos/{$aviso->id}", ['titulo' => 'Actualizado', 'contenido' => 'Prueba']),
            'avisos.aprobar' => $this->postJson("/api/avisos/{$aviso->id}/aprobar"),
            'avisos.devolver' => $this->postJson("/api/avisos/{$aviso->id}/devolver", ['observacion' => 'Ajustar texto']),
            'avisos.calendario' => $this->getJson('/api/avisos/calendario'),
            'tramites.propio' => $this->getJson('/api/tramites/mis-tramites'),
            'tramites.crear-certificacion' => $this->postJson('/api/tramites/certificacion', ['tipo_certificacion' => 'Trabajo', 'motivo' => 'Solicito constancia de trabajo']),
            'tramites.crear-reclamo' => $this->postJson('/api/tramites/reclamo', ['motivo' => 'Reclamo de descuento de aporte', 'meses_reclamados' => [1]]),
            'tramites.bandeja' => $this->getJson('/api/tramites/bandeja'),
            'tramites.iniciar-revision' => $this->postJson("/api/tramites/{$tramite->id}/iniciar-revision"),
            'tramites.resolver-certificacion' => $this->post("/api/tramites/{$tramite->id}/resolver-certificacion", ['archivo_resolucion' => UploadedFile::fake()->create('resolucion.pdf', 1, 'application/pdf')]),
            'tramites.resolver-reclamo' => $this->postJson("/api/tramites/{$tramite->id}/resolver-reclamo", ['resultado_reclamo' => 'corregido', 'respuesta' => 'Se verificó y corrigió el aporte']),
            'tramites.rechazar' => $this->postJson("/api/tramites/{$tramite->id}/rechazar", ['respuesta' => 'No corresponde según antecedentes']),
        };

        $expected = $endpoint === 'notificaciones.marcar-ajena'
            ? ($actor->id === $target->id ? 200 : 403)
            : (in_array($cargo, $allowedCargos, true) ? $allowedStatus : 403);

        $response->assertStatus($expected);
    };

    foreach (['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'] as $cargo) {
        $run($cargo);
    }
})->with('authorization endpoints');
