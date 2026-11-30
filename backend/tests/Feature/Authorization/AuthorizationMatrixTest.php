<?php

use App\Models\Aviso;
use App\Models\Documento;
use App\Models\Egreso;
use App\Models\MensajeBuzon;
use App\Models\MesCerrado;
use App\Models\NotificacionPortal;
use App\Models\PushSubscription;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\AuthorizationRouteMatrix;
use Tests\Support\AuthorizationTestHelper;

dataset('authorization endpoints', AuthorizationRouteMatrix::pestDataset());
it('aplica la matriz de acceso a endpoints protegidos usando el cargo activo del token', function (string $endpoint, array $allowedCargos, int $allowedStatus, string $matrixMethod, string $matrixUri): void {
    expect($matrixMethod)->toBeIn(['GET', 'POST', 'PUT', 'PATCH', 'DELETE']);
    expect($matrixUri)->toStartWith('api/');

    $docente = AuthorizationTestHelper::docente();

    $target = AuthorizationTestHelper::user('docente_afiliado', $docente);

    Storage::disk('local')->put('public/comprobantes_egresos/qa.pdf', "%PDF-1.4\n%%EOF\n");
    Storage::disk('local')->put('public/comprobantes_ejecucion_egresos/qa.pdf', "%PDF-1.4\n%%EOF\n");
    Storage::disk('local')->put('public/documentos_institucionales/qa.pdf', "%PDF-1.4\n%%EOF\n");

    $run = function (string $cargo) use ($endpoint, $allowedCargos, $allowedStatus, $docente, $target): void {
        $actor = AuthorizationTestHelper::authenticate($cargo, $docente, false);
        $ownNotification = NotificacionPortal::create([
            'user_id' => $actor->id, 'titulo' => 'QA', 'mensaje' => 'Prueba', 'leido' => false,
        ]);
        $foreignNotification = NotificacionPortal::create([
            'user_id' => $target->id, 'titulo' => 'QA ajena', 'mensaje' => 'Prueba', 'leido' => false,
        ]);
        $mesCerradoQa = MesCerrado::firstOrCreate(
            ['mes' => 12, 'gestion' => 2049],
            ['total_impreso' => 100, 'total_digitado' => 100, 'cerrado_por' => $actor->id, 'fecha_cierre' => now()]
        );
        $egreso = Egreso::create([
            'fecha' => now()->toDateString(), 'concepto' => 'QA', 'justificacion' => 'QA justificacion', 'monto' => 1,
            'comprobante_ejecucion_path' => ($endpoint === 'egresos.comprobante-ejecucion')
                ? '/storage/comprobantes_ejecucion_egresos/qa.pdf'
                : null,
            'estado' => $endpoint === 'egresos.ejecutar' ? 'autorizado' : 'pendiente',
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
        $mensajeBuzon = MensajeBuzon::create([
            'user_id' => $target->id, 'tipo' => 'sugerencia', 'asunto' => 'QA',
            'mensaje' => 'Mensaje de prueba QA', 'estado' => 'pendiente',
        ]);
        if ($endpoint === 'push.test') {
            config([
                'webpush.vapid.subject' => 'mailto:qa@aupfich.test',
                'webpush.vapid.public_key' => str_repeat('A', 87),
                'webpush.vapid.private_key' => str_repeat('B', 43),
            ]);
            PushSubscription::create([
                'user_id' => $actor->id,
                'endpoint' => 'https://fcm.googleapis.com/fcm/send/qa-'.$actor->id,
                'endpoint_hash' => hash('sha256', 'https://fcm.googleapis.com/fcm/send/qa-'.$actor->id),
                'public_key' => str_repeat('C', 87),
                'auth_token' => str_repeat('D', 22),
                'content_encoding' => 'aes128gcm',
            ]);
        }
        $response = match ($endpoint) {
            'auth.me' => $this->getJson('/api/auth/me'),
            'auth.logout' => $this->postJson('/api/auth/logout'),
            'auth.switch-role' => $this->postJson('/api/auth/switch-role', ['cargo' => $cargo]),
            'auth.change-password' => $this->postJson('/api/auth/change-password', ['current_password' => 'Test-password-123', 'new_password' => 'New-test-password-123', 'new_password_confirmation' => 'New-test-password-123']),
            'menu.listar' => $this->getJson('/api/menu'),
            'notificaciones.listar' => $this->getJson('/api/notificaciones'),
            'notificaciones.marcar-propia' => $this->postJson("/api/notificaciones/{$ownNotification->id}/leer"),
            'notificaciones.marcar-ajena' => $this->postJson("/api/notificaciones/{$foreignNotification->id}/leer"),
            'notificaciones.marcar-todas' => $this->postJson('/api/notificaciones/leer-todas'),
            'notificaciones.eliminar-leidas' => $this->deleteJson('/api/notificaciones/leidas'),
            'push.config' => $this->getJson('/api/push/config'),
            'push.store' => $this->postJson('/api/push/subscriptions', [
                'endpoint' => 'https://fcm.googleapis.com/fcm/send/qa-store-'.$actor->id,
                'keys' => [
                    'p256dh' => str_repeat('C', 87),
                    'auth' => str_repeat('D', 22),
                ],
                'content_encoding' => 'aes128gcm',
                'dispositivo_tipo' => 'desktop',
                'dispositivo_nombre' => 'Chrome en Windows',
            ]),
            'push.destroy' => $this->deleteJson('/api/push/subscriptions', [
                'endpoint' => 'https://fcm.googleapis.com/fcm/send/qa-delete-'.$actor->id,
            ]),
            'push.test' => $this->postJson('/api/push/test'),
            'usuarios.listar' => $this->getJson('/api/usuarios'),
            'usuarios.crear' => $this->postJson('/api/usuarios', ['name' => 'Cuenta QA', 'email' => uniqid().'@example.test', 'ci' => uniqid(), 'cargo' => 'secretario_hacienda', 'codigo_acceso' => 'QA-'.strtoupper(substr(uniqid(), -8))]),
            'usuarios.cambiar-cargo' => $this->putJson("/api/usuarios/{$target->id}/cargo", ['cargo' => 'secretario_hacienda']),
            'usuarios.activar-desactivar' => $this->postJson("/api/usuarios/{$target->id}/toggle-activo"),
            'docentes.buscar' => $this->getJson('/api/docentes/search?q=QA'),
            'docentes.listar' => $this->getJson('/api/docentes'),
            'docentes.registrar' => $this->postJson('/api/docentes', ['nombres' => 'QA', 'apellidos' => 'Docente', 'ci' => uniqid(), 'codigo_docente' => str_pad((string) random_int(100, 9999), 4, '0', STR_PAD_LEFT), 'carrera' => 'QA', 'celular' => '70000000', 'direccion' => 'QA', 'email' => uniqid().'@example.test']),
            'docentes.actualizar' => $this->putJson("/api/docentes/{$docente->id}", ['nombres' => 'QA Mod', 'apellidos' => 'Docente Mod', 'ci' => $docente->ci, 'codigo_docente' => $docente->codigo_docente, 'carrera' => 'QA Mod', 'celular' => '71111111', 'direccion' => 'QA Calle 1', 'email' => $docente->email]),
            'docentes.cambiar-estado' => $this->postJson("/api/docentes/{$docente->id}/cambiar-estado", ['nuevo_estado' => 'inactivo']),
            'docentes.historial' => $this->getJson("/api/docentes/{$docente->id}/historial-estados"),
            'aportes.estado-mes' => $this->getJson('/api/finanzas/estado-mes'),
            'finanzas.cierres' => $this->getJson('/api/finanzas/cierres'),
            'finanzas.aporte-docente' => $this->postJson('/api/finanzas/aporte-docente', ['mes' => 12, 'gestion' => 2049, 'monto_docentes' => 100]),
            'aportes.cerrar-mes' => $this->postJson('/api/finanzas/cerrar-mes', ['mes' => 11, 'gestion' => 2049, 'monto_docentes' => 100, 'total_impreso' => 100]),
            'finanzas.aporte-federacion' => $this->postJson('/api/finanzas/aporte-federacion', ['mes' => 12, 'gestion' => 2049, 'monto_federacion' => 50]),
            'finanzas.transparencia-mensual' => $this->getJson('/api/finanzas/transparencia-mensual?mes=12&gestion=2049'),
            'egresos.saldo' => $this->getJson('/api/finanzas/saldo'),
            'egresos.listar' => $this->getJson('/api/finanzas/egresos'),
            'egresos.crear' => $this->post('/api/finanzas/egresos', ['fecha' => now()->toDateString(), 'concepto' => 'QA', 'justificacion' => 'QA justificacion', 'monto' => 1]),
            'egresos.autorizar' => $this->postJson("/api/finanzas/egresos/{$egreso->id}/autorizar"),
            'egresos.rechazar' => $this->postJson("/api/finanzas/egresos/{$egreso->id}/rechazar", ['motivo_rechazo' => 'Motivo QA']),
            'egresos.ejecutar' => $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
                'monto_real' => 1,
                'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
            ]),
            'egresos.comprobante-ejecucion' => $this->get("/api/finanzas/egresos/{$egreso->id}/comprobante-ejecucion"),
            'documentos.listar' => $this->getJson('/api/documentos'),
            'documentos.crear-acta', 'documentos.crear-balance', 'documentos.crear-resolucion', 'documentos.crear-otro' => $this->post('/api/documentos', ['titulo' => 'QA', 'tipo' => match ($endpoint) {
                'documentos.crear-acta' => 'acta', 'documentos.crear-balance' => 'balance', 'documentos.crear-otro' => 'otro', default => 'resolucion'
            }, 'fecha' => now()->toDateString(), 'gestion' => 2050, 'archivo' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf')]),
            'documentos.reservado' => $this->postJson("/api/documentos/{$documento->id}/toggle-reservado", ['es_reservado' => true, 'cargos_habilitados' => ['secretario_general']]),
            'documentos.archivo' => $this->get("/api/documentos/{$documento->id}/archivo"),
            'avisos.listar' => $this->getJson('/api/avisos'),
            'avisos.pendientes' => $this->getJson('/api/avisos/pendientes'),
            'avisos.crear' => $this->postJson('/api/avisos', ['tipo' => 'comunicado', 'titulo' => 'QA', 'contenido' => 'Prueba']),
            'avisos.editar-propio' => $this->putJson("/api/avisos/{$aviso->id}", ['titulo' => 'Actualizado', 'contenido' => 'Prueba']),
            'avisos.aprobar' => $this->postJson("/api/avisos/{$aviso->id}/aprobar"),
            'avisos.devolver' => $this->postJson("/api/avisos/{$aviso->id}/devolver", ['observacion' => 'Ajustar texto']),
            'avisos.calendario' => $this->getJson('/api/avisos/calendario'),
            'buzon.crear' => $this->postJson('/api/buzon', ['tipo' => 'sugerencia', 'asunto' => 'QA', 'mensaje' => 'Mensaje de prueba QA.']),
            'buzon.propios' => $this->getJson('/api/buzon/mios'),
            'buzon.listar' => $this->getJson('/api/buzon'),
            'buzon.atender' => $this->postJson("/api/buzon/{$mensajeBuzon->id}/atender", ['estado' => 'en_proceso', 'respuesta' => 'En revisión.']),
            'busqueda.global' => $this->getJson('/api/buscar?q=QA'),
            'estadisticas.dashboard' => $this->getJson('/api/estadisticas'),
            'auditoria.listar' => $this->getJson('/api/auditoria'),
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
