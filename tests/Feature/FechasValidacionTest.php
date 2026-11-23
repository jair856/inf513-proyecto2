<?php

use App\Models\Aviso;
use Illuminate\Http\UploadedFile;
use Tests\Support\AuthorizationTestHelper;

function datosEgresoFecha(array $overrides = []): array
{
    return array_merge([
        'fecha' => now()->toDateString(),
        'concepto' => 'Compra de insumos de prueba',
        'monto' => 120.50,
        'beneficiario' => 'Proveedor QA',
        'comprobante' => UploadedFile::fake()->create('comprobante.pdf', 100, 'application/pdf'),
    ], $overrides);
}

function datosDocumentoFecha(array $overrides = []): array
{
    return array_merge([
        'titulo' => 'Acta de asamblea QA',
        'tipo' => 'acta',
        'fecha' => now()->toDateString(),
        'gestion' => 2024,
        'archivo' => UploadedFile::fake()->create('acta.pdf', 100, 'application/pdf'),
    ], $overrides);
}

function datosAvisoFecha(array $overrides = []): array
{
    return array_merge([
        'tipo' => 'convocatoria',
        'titulo' => 'Convocatoria a asamblea extraordinaria',
        'contenido' => 'Se convoca a todos los afiliados a la asamblea.',
        'fecha_evento' => now()->addYear()->toDateString(),
        'orden_del_dia' => '1. Informe de gestión. 2. Varios.',
    ], $overrides);
}

it('rechaza un egreso con fecha anterior al 1 de enero de 2020', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->post('/api/finanzas/egresos', datosEgresoFecha(['fecha' => '2019-12-31']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fecha']);
});

it('rechaza un egreso con fecha futura', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->post('/api/finanzas/egresos', datosEgresoFecha(['fecha' => now()->addDay()->toDateString()]))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fecha']);
});

it('permite un egreso con fecha limite permitida 2020-01-01', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->post('/api/finanzas/egresos', datosEgresoFecha(['fecha' => '2020-01-01']))
        ->assertStatus(201);
});

it('rechaza un documento con fecha anterior al 1 de enero de 2020', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->post('/api/documentos', datosDocumentoFecha(['fecha' => '2019-12-31']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fecha']);
});

it('rechaza un documento con fecha futura', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->post('/api/documentos', datosDocumentoFecha(['fecha' => now()->addDay()->toDateString()]))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fecha']);
});

it('rechaza la creacion de un aviso con fecha_evento anterior al 1 de enero de 2020', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/avisos', datosAvisoFecha(['fecha_evento' => '2019-12-31']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fecha_evento']);
});

it('permite la creacion de un aviso con fecha_evento dentro de un ano', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/avisos', datosAvisoFecha(['fecha_evento' => now()->addYear()->toDateString()]))
        ->assertStatus(201);
});

it('rechaza la actualizacion de un aviso borrador con fecha_evento 1223-03-31', function (): void {
    $user = AuthorizationTestHelper::authenticate('secretario_general');

    $aviso = Aviso::create([
        'tipo' => 'convocatoria',
        'titulo' => 'Convocatoria borrador',
        'contenido' => 'Contenido borrador',
        'fecha_evento' => now()->toDateString(),
        'orden_del_dia' => 'Puntos de asamblea',
        'estado' => 'borrador',
        'redactado_por' => $user->id,
    ]);

    $this->putJson("/api/avisos/{$aviso->id}", [
        'titulo' => 'Convocatoria corregida',
        'contenido' => 'Contenido corregido',
        'fecha_evento' => '1223-03-31',
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fecha_evento']);
});

it('permite la actualizacion de un aviso borrador con fecha_evento dentro de un ano', function (): void {
    $user = AuthorizationTestHelper::authenticate('secretario_general');

    $aviso = Aviso::create([
        'tipo' => 'convocatoria',
        'titulo' => 'Convocatoria borrador',
        'contenido' => 'Contenido borrador',
        'fecha_evento' => now()->toDateString(),
        'orden_del_dia' => 'Puntos de asamblea',
        'estado' => 'borrador',
        'redactado_por' => $user->id,
    ]);

    $this->putJson("/api/avisos/{$aviso->id}", [
        'titulo' => 'Convocatoria corregida',
        'contenido' => 'Contenido corregido',
        'fecha_evento' => now()->addYear()->toDateString(),
    ])
        ->assertStatus(200);
});
