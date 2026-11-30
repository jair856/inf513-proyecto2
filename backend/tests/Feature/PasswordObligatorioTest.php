<?php

use App\Models\User;
use Tests\Support\AuthorizationTestHelper;

function usuarioPasswordPendiente(): User
{
    $user = AuthorizationTestHelper::authenticate('presidente');
    $user->forceFill(['must_change_password' => true])->save();

    return $user;
}

it('bloquea una ruta protegida mientras la contraseña esté pendiente', function (): void {
    usuarioPasswordPendiente();

    $this->getJson('/api/notificaciones')
        ->assertForbidden()
        ->assertJsonPath('message', 'Debes cambiar tu contraseña antes de continuar.')
        ->assertJsonPath('code', 'password_change_required');
});

it('permite consultar el perfil con la contraseña pendiente', function (): void {
    usuarioPasswordPendiente();

    $this->getJson('/api/auth/me')
        ->assertOk()
        ->assertJsonPath('must_change_password', true);
});

it('permite cambiar la contraseña con la contraseña pendiente', function (): void {
    usuarioPasswordPendiente();

    $this->postJson('/api/auth/change-password', [
        'current_password' => 'Test-password-123',
        'new_password' => 'Nueva-clave-123',
        'new_password_confirmation' => 'Nueva-clave-123',
    ])->assertOk();
});

it('permite cerrar sesión con la contraseña pendiente', function (): void {
    usuarioPasswordPendiente();

    $this->postJson('/api/auth/logout')->assertOk();
});

it('rechaza una nueva contraseña igual al CI', function (): void {
    $user = usuarioPasswordPendiente();
    $user->forceFill(['ci' => '12345678'])->save();

    $this->postJson('/api/auth/change-password', [
        'current_password' => 'Test-password-123',
        'new_password' => '12345678',
        'new_password_confirmation' => '12345678',
    ])->assertUnprocessable()
        ->assertJsonPath('message', 'La nueva contraseña no puede ser igual al CI.');
});

it('rechaza una nueva contraseña de menos de 8 caracteres', function (): void {
    usuarioPasswordPendiente();

    $this->postJson('/api/auth/change-password', [
        'current_password' => 'Test-password-123',
        'new_password' => 'corta',
        'new_password_confirmation' => 'corta',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['new_password'])
        ->assertJsonPath('errors.new_password.0', 'La nueva contraseña debe tener al menos 8 caracteres.');
});

it('desbloquea las rutas después de cambiar la contraseña', function (): void {
    $user = usuarioPasswordPendiente();

    $this->postJson('/api/auth/change-password', [
        'current_password' => 'Test-password-123',
        'new_password' => 'Nueva-clave-123',
        'new_password_confirmation' => 'Nueva-clave-123',
    ])->assertOk();

    expect($user->fresh()->must_change_password)->toBeFalse();

    $this->getJson('/api/notificaciones')->assertOk();
});
