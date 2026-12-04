<?php

use App\Models\MensajeBuzon;
use App\Models\NotificacionPortal;
use Tests\Support\AuthorizationTestHelper;

function crearMensajeBuzon(int $userId, array $overrides = []): MensajeBuzon
{
    return MensajeBuzon::create(array_merge([
        'user_id' => $userId,
        'tipo' => 'sugerencia',
        'asunto' => 'Asunto de prueba',
        'mensaje' => 'Mensaje de prueba con longitud suficiente.',
        'estado' => 'pendiente',
    ], $overrides));
}

it('un docente solo ve sus propios mensajes en el buzón', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $autor = AuthorizationTestHelper::authenticate('docente_afiliado', $docente);
    $otro = AuthorizationTestHelper::user('docente_afiliado', AuthorizationTestHelper::docente());

    $propio = crearMensajeBuzon($autor->id);
    crearMensajeBuzon($otro->id);

    $response = $this->getJson('/api/buzon/mios')->assertOk();

    expect($response->json('mensajes'))->toHaveCount(1)
        ->and($response->json('mensajes.0.id'))->toBe($propio->id);
});

it('al enviar un mensaje notifica a cada directivo activo con user_id y sin cargo_destino', function (): void {
    $directivos = collect([
        AuthorizationTestHelper::user('presidente'),
        AuthorizationTestHelper::user('secretario_general'),
        AuthorizationTestHelper::user('secretario_hacienda'),
    ]);
    AuthorizationTestHelper::user('presidente', null, false);

    AuthorizationTestHelper::authenticate('docente_afiliado', AuthorizationTestHelper::docente());

    $resp = $this->postJson('/api/buzon', [
        'tipo' => 'reclamo',
        'asunto' => 'Aporte no registrado',
        'mensaje' => 'Solicito revisar el aporte del mes de marzo.',
    ])->assertCreated();
    $mensajeId = $resp->json('mensaje.id');

    $notificaciones = NotificacionPortal::where('titulo', 'Nuevo mensaje en el buzón')->get();

    expect($notificaciones)->toHaveCount(3);

    foreach ($directivos as $directivo) {
        $notificacion = $notificaciones->firstWhere('user_id', $directivo->id);

        expect($notificacion)->not->toBeNull()
            ->and($notificacion->cargo_destino)->toBeNull()
            ->and($notificacion->enlace)->toBe("/buzon?mensaje={$mensajeId}");
    }
});

it('al atender un mensaje notifica solo a su autor con user_id y sin cargo_destino', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $autor = AuthorizationTestHelper::user('docente_afiliado', $docente);
    $mensaje = crearMensajeBuzon($autor->id);

    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson("/api/buzon/{$mensaje->id}/atender", [
        'estado' => 'en_proceso',
        'respuesta' => 'Estamos revisando su caso.',
    ])->assertOk();

    $notificaciones = NotificacionPortal::where('titulo', 'Respuesta a su mensaje del buzón')->get();

    expect($notificaciones)->toHaveCount(1)
        ->and($notificaciones->first()->user_id)->toBe($autor->id)
        ->and($notificaciones->first()->cargo_destino)->toBeNull()
        ->and($notificaciones->first()->enlace)->toBe('/mi-buzon');
});

it('un mensaje resuelto no admite nuevas respuestas', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $autor = AuthorizationTestHelper::user('docente_afiliado', $docente);
    $mensaje = crearMensajeBuzon($autor->id, [
        'estado' => 'resuelto',
        'respuesta' => 'Caso concluido.',
        'fecha_respuesta' => now(),
    ]);

    AuthorizationTestHelper::authenticate('secretario_hacienda');

    $this->postJson("/api/buzon/{$mensaje->id}/atender", [
        'estado' => 'en_proceso',
        'respuesta' => 'Nueva respuesta.',
    ])->assertStatus(422)
        ->assertJsonPath('message', 'Este mensaje ya fue respondido por la directiva y no admite otra respuesta.');
});

it('el listado de directivos no expone ci ni password del autor', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $autor = AuthorizationTestHelper::user('docente_afiliado', $docente);
    crearMensajeBuzon($autor->id);

    AuthorizationTestHelper::authenticate('presidente');

    $response = $this->getJson('/api/buzon')->assertOk();

    $response->assertJsonMissingPath('mensajes.0.autor.ci')
        ->assertJsonMissingPath('mensajes.0.autor.password');

    expect(array_keys($response->json('mensajes.0.autor')))->toEqualCanonicalizing(['id', 'name']);
});

it('el presidente puede atender un mensaje en el buzón', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $autor = AuthorizationTestHelper::user('docente_afiliado', $docente);
    $mensaje = crearMensajeBuzon($autor->id);

    AuthorizationTestHelper::authenticate('presidente');

    $this->postJson("/api/buzon/{$mensaje->id}/atender", [
        'estado' => 'en_proceso',
        'respuesta' => 'El presidente revisa su caso.',
    ])->assertOk();

    expect($mensaje->fresh()->estado)->toBe('en_proceso');
});
