<?php

use Illuminate\Support\Facades\App;
use Tests\Support\AuthorizationTestHelper;

it('devuelve en español el error de validación de meses_reclamados', function (): void {
    App::setLocale('es');

    $docente = AuthorizationTestHelper::docente();
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente);

    $response = $this->postJson('/api/tramites/reclamo', [
        'motivo' => 'Solicito revisar el descuento de aporte del mes indicado.',
        'meses_reclamados' => 'no-es-un-arreglo',
    ]);

    $response->assertUnprocessable();

    $message = $response->json('errors.meses_reclamados.0');

    expect($message)->not->toContain('must be')
        ->and($message)->toContain('meses reclamados');
});

it('devuelve el mensaje de autenticación en español para la API', function (): void {
    App::setLocale('es');

    $this->getJson('/api/backups')
        ->assertUnauthorized()
        ->assertJsonPath('message', 'No has iniciado sesión.');
});
