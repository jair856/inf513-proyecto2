<?php

use App\Models\User;
use Tests\Support\AuthorizationTestHelper;

it('reactivar cuenta con codigo_acceso ya usado por otra activa da 422', function (): void {
    AuthorizationTestHelper::authenticate('presidente');

    $otra = AuthorizationTestHelper::user('docente_afiliado');
    $otra->forceFill(['codigo_acceso' => 'SG-01'])->save();

    $inactiva = AuthorizationTestHelper::user('secretario_general', null, false);
    $inactiva->forceFill(['codigo_acceso' => 'SG-01'])->save();

    $response = $this->postJson("/api/usuarios/{$inactiva->id}/toggle-activo");

    $response->assertUnprocessable()
        ->assertJsonPath('message', 'No se puede reactivar la cuenta: el código de acceso ya está asignado a otra cuenta activa.');
});

it('reactivar cuenta sin conflicto da 200 e is_active true', function (): void {
    AuthorizationTestHelper::authenticate('presidente');

    $inactiva = AuthorizationTestHelper::user('secretario_general', null, false);
    $inactiva->forceFill(['codigo_acceso' => 'OTRO-01'])->save();

    $response = $this->postJson("/api/usuarios/{$inactiva->id}/toggle-activo");

    $response->assertOk()->assertJsonPath('is_active', true);
    expect($inactiva->fresh()->is_active)->toBeTrue();
});
