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
use Illuminate\Support\Facades\Storage;
use Tests\Support\AuthorizationTestHelper;

dataset('authorization endpoints', \Tests\Support\AuthorizationRouteMatrix::pestDataset());
it('aplica la matriz de acceso a endpoints protegidos usando el cargo activo del token', function (string $endpoint, array $allowedCargos, int $allowedStatus, string $matrixMethod, string $matrixUri): void {
    expect($matrixMethod)->toBeIn(['GET', 'POST', 'PUT', 'PATCH', 'DELETE']);
    expect($matrixUri)->toStartWith('api/');

    $docente = AuthorizationTestHelper::docente();

    $target = AuthorizationTestHelper::user('docente_afiliado', $docente);
    $backup = Backup::create([
        'tipo' => 'manual', 'alcance' => 'diario', 'nombre_archivo' => 'qa.zip',
        'archivo_path' => 'backups/qa.zip', 'tamano_bytes' => 1, 'estado' => 'exitoso',
    ]);
    $this->app->storagePath('app/backups');
    \Illuminate\Support\Facades\File::ensureDirectoryExists($this->app->storagePath('app/backups'));
    file_put_contents($this->app->storagePath('app/backups/qa.zip'), 'qa');

    Storage::disk('local')->put('public/respaldos_tramites/qa.pdf', "%PDF-1.4\n%%EOF\n");
    Storage::disk('local')->put('public/certificaciones_resueltas/qa.pdf', "%PDF-1.4\n%%EOF\n");
    Storage::disk('local')->put('public/comprobantes_egresos/qa.pdf', "%PDF-1.4\n%%EOF\n");
    Storage::disk('local')->put('public/documentos_institucionales/qa.pdf', "%PDF-1.4\n%%EOF\n");

    $run = function (string $cargo) use ($endpoint, $allowedCargos, $allowedStatus, $docente, $target, $backup): void {
        $actor = AuthorizationTestHelper::authenticate($cargo, $docente, false);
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
            'beneficiario' => 'QA',
            'comprobante_path' => $endpoint === 'egresos.comprobante'
                ? '/storage/comprobantes_egresos/qa.pdf'
                : 'qa.pdf',
            'estado' => 'pendiente',
        ]);
        $documento = Documento::create([
            'titulo' => 'QA', 'tipo' => 'acta', 'fecha' => now()->toDateString(),
            'gestion' => 2050,
            'archivo_path' => $endpoint === 'documentos.archivo'
                ? '/storage/documentos_institucionales/qa.pdf'
                : 'qa.pdf',
            'publicado' => true,
        ]);
        $aviso = Aviso::create([
            'tipo' => 'comunicado', 'titulo' => 'QA', 'contenido' => 'Prueba',
            'estado' => $endpoint === 'avisos.editar-propio' ? 'borrador' : 'pendiente_aprobacion', 'redactado_por' => $actor->id,
        ]);
        $archivoRespaldo = $endpoint === 'tramites.respaldo'
            ? '/storage/respaldos_tramites/qa.pdf'
            : null;
        $archivoResolucion = $endpoint === 'tramites.resolucion'
            ? '/storage/certificaciones_resueltas/qa.pdf'
            : null;
        $tramite = Tramite::create([
            'numero_seguimiento' => 'QA-'.bin2hex(random_bytes(5)), 'docente_id' => $docente->id,
            'tipo' => $endpoint === 'tramites.resolver-reclamo' ? 'reclamo_daf' : 'certificacion_gremial', 'tipo_certificacion' => 'Trabajo', 'motivo' => 'Motivo de prueba',
            'meses_reclamados' => [1],
            'archivo_respaldo' => $archivoRespaldo,
            'archivo_resolucion' => $archivoResolucion,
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
            'egresos.comprobante' => $this->get("/api/finanzas/egresos/{$egreso->id}/comprobante"),
            'documentos.listar' => $this->getJson('/api/documentos'),
            'documentos.crear-acta', 'documentos.crear-balance', 'documentos.crear-resolucion' => $this->post('/api/documentos', ['titulo' => 'QA', 'tipo' => match ($endpoint) { 'documentos.crear-acta' => 'acta', 'documentos.crear-balance' => 'balance', default => 'resolucion' }, 'fecha' => now()->toDateString(), 'gestion' => 2050, 'archivo' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf')]),
            'documentos.reservado' => $this->postJson("/api/documentos/{$documento->id}/toggle-reservado", ['es_reservado' => true, 'cargos_habilitados' => ['secretario_general']]),
            'documentos.archivo' => $this->get("/api/documentos/{$documento->id}/archivo"),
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
            'tramites.respaldo' => $this->get("/api/tramites/{$tramite->id}/respaldo"),
            'tramites.resolucion' => $this->get("/api/tramites/{$tramite->id}/resolucion"),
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
