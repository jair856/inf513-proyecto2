<?php

use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Route;
use Tests\Support\AuthorizationRouteMatrix;
use Tests\Support\AuthorizationTestHelper;

it('devuelve 404 en español cuando la ruta de la API no existe', function (): void {
    $this->getJson('/api/ruta-inexistente')
        ->assertNotFound()
        ->assertJsonPath('message', 'Recurso no encontrado.');
});

it('devuelve 404 en español cuando el modelo de la ruta no existe', function (): void {
    AuthorizationTestHelper::authenticate('presidente');

    $entry = AuthorizationRouteMatrix::entries()['docentes.historial'];
    $uri = '/'.str_replace('{docente}', '999999', $entry['uri']);

    $response = $this->getJson($uri);

    $response->assertNotFound()
        ->assertJsonPath('message', 'Recurso no encontrado.');

    expect($response->json('message'))->not->toContain('No query results');
});

it('devuelve 405 en español cuando el método no está permitido', function (): void {
    $this->getJson('/api/auth/login')
        ->assertStatus(405)
        ->assertJsonPath('message', 'Método no permitido.');
});

it('devuelve 429 en español cuando se excede el límite de solicitudes', function (): void {
    Route::get('/api/prueba-limite', function (): void {
        throw new ThrottleRequestsException('Too Many Attempts.', null, ['Retry-After' => '60']);
    });

    $this->getJson('/api/prueba-limite')
        ->assertStatus(429)
        ->assertHeader('Retry-After', '60')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');
});

it('devuelve 403 en español cuando el cargo no está autorizado', function (): void {
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $response = $this->postJson('/api/usuarios', []);

    $response->assertForbidden();

    expect($response->json('message'))->toContain('Acceso denegado');
});

it('devuelve 422 en español sin cambiar el locale en la prueba', function (): void {
    $response = $this->postJson('/api/auth/login', []);

    $response->assertUnprocessable();

    $message = $response->json('message');
    $passwordError = $response->json('errors.password.0');

    expect($message)->toContain('obligatorio');
    expect($message)->not->toContain('required');
    expect($passwordError)->toContain('obligatorio');
    expect($passwordError)->not->toContain('required');
});
