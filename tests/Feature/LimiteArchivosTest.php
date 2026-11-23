<?php

use App\Models\Aporte;
use App\Models\Egreso;
use Illuminate\Http\UploadedFile;
use Tests\Support\AuthorizationTestHelper;

it('rechaza comprobante de egreso mayor a 10 MB con mensaje claro', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $response = $this->post('/api/finanzas/egresos', [
        'fecha' => now()->toDateString(),
        'concepto' => 'Compra de insumos de prueba',
        'monto' => 120.50,
        'beneficiario' => 'Proveedor QA',
        'comprobante' => UploadedFile::fake()->create('grande.pdf', 10241, 'application/pdf'),
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['comprobante']);
    expect($response->json('errors.comprobante.0'))
        ->toBe('El archivo pesa más de 10 MB. Elige uno más liviano.');
});

it('rechaza archivo de documento mayor a 20 MB con mensaje claro', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $response = $this->post('/api/documentos', [
        'titulo' => 'Acta de asamblea QA',
        'tipo' => 'acta',
        'fecha' => now()->toDateString(),
        'gestion' => 2024,
        'archivo' => UploadedFile::fake()->create('grande.pdf', 20481, 'application/pdf'),
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['archivo']);
    expect($response->json('errors.archivo.0'))
        ->toBe('El archivo pesa más de 20 MB. Elige uno más liviano.');
});

it('rechaza comprobante de ejecución mayor a 10 MB con el mensaje max existente', function (): void {
    AuthorizationTestHelper::authenticate('secretario_hacienda');

    Aporte::create([
        'docente_id' => AuthorizationTestHelper::docente()->id,
        'mes' => 1,
        'gestion' => 2050,
        'monto' => 1000,
        'estado' => 'conciliado',
        'fecha_digitacion' => now(),
    ]);

    $egreso = Egreso::create([
        'fecha' => now()->toDateString(),
        'concepto' => 'QA egreso autorizado',
        'monto' => 100,
        'beneficiario' => 'QA',
        'comprobante_path' => 'qa.pdf',
        'estado' => 'autorizado',
        'fecha_autorizacion' => now(),
    ]);

    $response = $this->post("/api/finanzas/egresos/{$egreso->id}/ejecutar", [
        'monto_real' => 100,
        'comprobante_ejecucion' => UploadedFile::fake()->create('grande.pdf', 10241, 'application/pdf'),
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['comprobante_ejecucion']);
    expect($response->json('errors.comprobante_ejecucion.0'))
        ->toBe('El comprobante de ejecución no debe superar los 10 MB.');
});
