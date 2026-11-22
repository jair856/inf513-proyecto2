<?php

use App\Models\Aporte;
use App\Models\Docente;
use App\Models\Egreso;
use Illuminate\Http\UploadedFile;
use Tests\Support\AuthorizationTestHelper;

function egresoEjecucionPendiente(array $overrides = []): Egreso
{
    return Egreso::create(array_merge([
        'fecha' => now()->toDateString(),
        'concepto' => 'QA egreso',
        'monto' => 100,
        'beneficiario' => 'QA',
        'comprobante_path' => 'qa.pdf',
        'estado' => 'pendiente',
    ], $overrides));
}

function egresoEjecucionAutorizado(array $overrides = []): Egreso
{
    return Egreso::create(array_merge([
        'fecha' => now()->toDateString(),
        'concepto' => 'QA egreso autorizado',
        'monto' => 100,
        'beneficiario' => 'QA',
        'comprobante_path' => 'qa.pdf',
        'estado' => 'autorizado',
        'fecha_autorizacion' => now(),
    ], $overrides));
}

function aporteConciliado(?Docente $docente = null): Aporte
{
    return Aporte::create([
        'docente_id' => $docente ? $docente->id : AuthorizationTestHelper::docente()->id,
        'mes' => 1,
        'gestion' => 2050,
        'monto' => 1000,
        'estado' => 'conciliado',
        'fecha_digitacion' => now(),
    ]);
}

it('autorizar un egreso pendiente no cambia saldo_disponible y sube saldo_comprometido', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    aporteConciliado();
    $egreso = egresoEjecucionPendiente();

    $antes = $this->getJson('/api/finanzas/saldo')->json('saldo_disponible');

    $this->postJson("/api/finanzas/egresos/{$egreso->id}/autorizar")
        ->assertOk();

    $despues = $this->getJson('/api/finanzas/saldo');

    $despues->assertJsonPath('saldo_disponible', $antes);
    $despues->assertJsonPath('saldo_comprometido', 100);
    expect($egreso->fresh()->estado)->toBe('autorizado');
});

it('hacienda ejecuta egreso autorizado y saldo baja exactamente el monto real', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $antes = $this->getJson('/api/finanzas/saldo')->json('saldo_disponible');

    $response = $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ]);

    $response->assertOk();
    $response->assertJsonPath('message', 'Egreso ejecutado correctamente.');
    expect($egreso->fresh()->estado)->toBe('ejecutado');
    expect($egreso->fresh()->monto_real)->toBe('100.00');

    $despues = $this->getJson('/api/finanzas/saldo');
    $despues->assertJsonPath('saldo_disponible', $antes - 100);
    $despues->assertJsonPath('total_egresos_ejecutados', 100);
});

it('monto real distinto sin justificativo da 422 en justificativo', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $response = $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 120,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors(['justificativo']);
});

it('monto real distinto con justificativo da 200 y guarda justificativo_diferencia', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $response = $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 120,
        'justificativo' => 'Diferencia por cargo bancario.',
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ]);

    $response->assertOk();
    expect($egreso->fresh()->justificativo_diferencia)->toBe('Diferencia por cargo bancario.');
    expect($egreso->fresh()->monto_real)->toBe('120.00');
});

it('ejecutar egreso pendiente da 422', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionPendiente();

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertUnprocessable()
        ->assertJsonPath('message', 'Solo se pueden ejecutar egresos autorizados.');
});

it('ejecutar egreso rechazado da 422', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionPendiente(['estado' => 'rechazado']);

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertUnprocessable()
        ->assertJsonPath('message', 'Solo se pueden ejecutar egresos autorizados.');
});

it('secretario_general recibe 403 al ejecutar', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertForbidden();
});

it('presidente recibe 403 al ejecutar', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertForbidden();
});

it('docente_afiliado recibe 403 al ejecutar', function (): void {
    AuthorizationTestHelper::authenticate('docente_afiliado');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertForbidden();
});

it('monto real mayor que saldo disponible da 422', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 999999,
        'justificativo' => 'Diferencia de prueba.',
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertUnprocessable()
        ->assertJsonPath('message', 'El monto real supera el saldo disponible.');
});

it('monto real mayor que monto crea notificacion con cargo_destino presidente', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado(['monto' => 50]);

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 120,
        'justificativo' => 'Diferencia por cargo bancario.',
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertOk();

    expect(\App\Models\NotificacionPortal::where('cargo_destino', 'presidente')
        ->where('titulo', 'Egreso ejecutado por un monto mayor al solicitado')
        ->exists())->toBeTrue();
});

it('saldo devuelve total_egresos_ejecutados', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');
    aporteConciliado();
    $egreso = egresoEjecucionAutorizado();

    $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('qa.pdf', 1, 'application/pdf'),
    ])->assertOk();

    $this->getJson('/api/finanzas/saldo')
        ->assertJsonPath('total_egresos_ejecutados', 100);
});
