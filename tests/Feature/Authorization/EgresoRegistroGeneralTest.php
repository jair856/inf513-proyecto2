<?php

use App\Models\NotificacionPortal;
use Illuminate\Http\UploadedFile;
use Tests\Support\AuthorizationTestHelper;

function datosSolicitudEgresoGeneral(): array
{
    return [
        'fecha' => now()->toDateString(),
        'concepto' => 'Compra de materiales de oficina',
        'monto' => 150.75,
        'beneficiario' => 'Proveedor QA',
        'comprobante' => UploadedFile::fake()->create('comprobante.pdf', 100, 'application/pdf'),
    ];
}

it('permite a Secretaría General registrar una solicitud de egreso pendiente', function (): void {
    $registrante = AuthorizationTestHelper::authenticate('secretario_general');

    $this->post('/api/finanzas/egresos', datosSolicitudEgresoGeneral())
        ->assertCreated()
        ->assertJsonPath('egreso.estado', 'pendiente')
        ->assertJsonPath('egreso.registrado_por', $registrante->id);
});

it('rechaza el registro de egresos a un docente afiliado', function (): void {
    AuthorizationTestHelper::authenticate('docente_afiliado', AuthorizationTestHelper::docente());

    $this->post('/api/finanzas/egresos', datosSolicitudEgresoGeneral())
        ->assertForbidden();
});

it('notifica el rechazo al usuario que registró la solicitud y no a un cargo', function (): void {
    $registrante = AuthorizationTestHelper::authenticate('secretario_general');

    $egresoId = $this->post('/api/finanzas/egresos', datosSolicitudEgresoGeneral())
        ->assertCreated()
        ->json('egreso.id');

    AuthorizationTestHelper::authenticate('presidente');

    $this->postJson("/api/finanzas/egresos/{$egresoId}/rechazar", [
        'motivo_rechazo' => 'Presupuesto insuficiente',
    ])->assertOk();

    $notificacion = NotificacionPortal::where('titulo', 'Solicitud de egreso rechazada')->sole();

    expect($notificacion->user_id)->toBe($registrante->id)
        ->and($notificacion->cargo_destino)->toBeNull()
        ->and($notificacion->enlace)->toBe('/finanzas/egresos');
});

it('impide que Secretaría General autorice una solicitud de egreso', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $egresoId = $this->post('/api/finanzas/egresos', datosSolicitudEgresoGeneral())
        ->assertCreated()
        ->json('egreso.id');

    $this->postJson("/api/finanzas/egresos/{$egresoId}/autorizar")
        ->assertForbidden();
});
