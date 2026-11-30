<?php

use App\Models\NotificacionPortal;
use App\Models\User;
use Tests\Support\AuthorizationTestHelper;

function crearNotificacionCargo(array $overrides = []): NotificacionPortal
{
    return NotificacionPortal::create(array_merge([
        'user_id' => null,
        'cargo_destino' => null,
        'titulo' => 'Notificación de prueba',
        'mensaje' => 'Contenido de la notificación.',
        'leido' => false,
    ], $overrides));
}

function tokenNotificacionCargo(User $user, string $cargo): string
{
    return $user->createToken("qa-notificaciones-{$cargo}", ["cargo:{$cargo}"])->plainTextToken;
}

it('en Modo Docente no lista las notificaciones del cargo institucional, pero sí las propias', function (): void {
    $directivo = AuthorizationTestHelper::user('presidente');
    $token = tokenNotificacionCargo($directivo, 'docente_afiliado');

    $propia = crearNotificacionCargo(['user_id' => $directivo->id]);
    crearNotificacionCargo(['cargo_destino' => 'presidente']);

    $response = $this->withToken($token)->getJson('/api/notificaciones')->assertOk();

    expect($response->json('notificaciones'))->toHaveCount(1)
        ->and($response->json('notificaciones.0.id'))->toBe($propia->id);
});

it('permite marcar una notificación dirigida al cargo activo', function (): void {
    $directivo = AuthorizationTestHelper::user('presidente');
    $token = tokenNotificacionCargo($directivo, 'secretario_general');

    $notificacion = crearNotificacionCargo(['cargo_destino' => 'secretario_general']);

    $this->withToken($token)->postJson("/api/notificaciones/{$notificacion->id}/leer")
        ->assertOk();

    expect($notificacion->fresh()->leido)->toBeTrue();
});

it('deniega marcar una notificación dirigida a otro cargo', function (): void {
    $directivo = AuthorizationTestHelper::user('presidente');
    $token = tokenNotificacionCargo($directivo, 'docente_afiliado');

    $notificacion = crearNotificacionCargo(['cargo_destino' => 'presidente']);

    $this->withToken($token)->postJson("/api/notificaciones/{$notificacion->id}/leer")
        ->assertForbidden();

    expect($notificacion->fresh()->leido)->toBeFalse();
});

it('leer-todas marca solo las propias y las del cargo activo', function (): void {
    $directivo = AuthorizationTestHelper::user('presidente');
    $otroUsuario = AuthorizationTestHelper::user('docente_afiliado');
    $token = tokenNotificacionCargo($directivo, 'secretario_general');

    $propia = crearNotificacionCargo(['user_id' => $directivo->id]);
    $delCargoActivo = crearNotificacionCargo(['cargo_destino' => 'secretario_general']);
    $deOtroCargo = crearNotificacionCargo(['cargo_destino' => 'presidente']);
    $deOtroUsuario = crearNotificacionCargo(['user_id' => $otroUsuario->id]);

    $this->withToken($token)->postJson('/api/notificaciones/leer-todas')->assertOk();

    expect($propia->fresh()->leido)->toBeTrue()
        ->and($delCargoActivo->fresh()->leido)->toBeTrue()
        ->and($deOtroCargo->fresh()->leido)->toBeFalse()
        ->and($deOtroUsuario->fresh()->leido)->toBeFalse();
});

it('eliminar-leidas borra solo notificaciones ya leídas propias y del cargo activo', function (): void {
    $directivo = AuthorizationTestHelper::user('presidente');
    $otroUsuario = AuthorizationTestHelper::user('docente_afiliado');
    $token = tokenNotificacionCargo($directivo, 'secretario_general');

    $propiaLeida = crearNotificacionCargo(['user_id' => $directivo->id, 'leido' => true]);
    $cargoActivoLeida = crearNotificacionCargo(['cargo_destino' => 'secretario_general', 'leido' => true]);
    $propiaNoLeida = crearNotificacionCargo(['user_id' => $directivo->id, 'leido' => false]);
    $otroCargoLeida = crearNotificacionCargo(['cargo_destino' => 'presidente', 'leido' => true]);
    $otroUsuarioLeida = crearNotificacionCargo(['user_id' => $otroUsuario->id, 'leido' => true]);

    $this->withToken($token)->deleteJson('/api/notificaciones/leidas')
        ->assertOk()
        ->assertJsonPath('eliminadas', 2);

    expect(NotificacionPortal::find($propiaLeida->id))->toBeNull()
        ->and(NotificacionPortal::find($cargoActivoLeida->id))->toBeNull()
        ->and(NotificacionPortal::find($propiaNoLeida->id))->not->toBeNull()
        ->and(NotificacionPortal::find($otroCargoLeida->id))->not->toBeNull()
        ->and(NotificacionPortal::find($otroUsuarioLeida->id))->not->toBeNull();
});
