<?php

use Tests\Support\AuthorizationTestHelper;

function baseUsuarioCodigoPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Cuenta QA',
        'email' => uniqid('qa-usuario-').'@example.test',
        'ci' => uniqid('ci-'),
        'cargo' => 'secretario_general',
    ], $overrides);
}

it('exige codigo_acceso para una cuenta directiva sin docente', function (): void {
    AuthorizationTestHelper::authenticate('presidente');

    $response = $this->postJson('/api/usuarios', baseUsuarioCodigoPayload());

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['codigo_acceso']);
});

it('guarda el codigo_acceso en mayusculas', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    $payload = baseUsuarioCodigoPayload(['codigo_acceso' => 'sg-01']);

    $this->postJson('/api/usuarios', $payload)
        ->assertCreated();

    $this->assertDatabaseHas('users', [
        'email' => $payload['email'],
        'codigo_acceso' => 'SG-01',
    ]);
});

it('rechaza un codigo_acceso ya usado por una cuenta activa', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    $existente = AuthorizationTestHelper::user('docente_afiliado');
    $existente->forceFill(['codigo_acceso' => 'SG-01'])->save();

    $response = $this->postJson('/api/usuarios', baseUsuarioCodigoPayload(['codigo_acceso' => 'sg-01']));

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['codigo_acceso'])
        ->assertJsonPath('errors.codigo_acceso.0', 'El código de acceso ya está asignado a otra cuenta activa.');
});

it('rechaza un codigo_acceso con caracteres invalidos', function (): void {
    AuthorizationTestHelper::authenticate('presidente');

    $this->postJson('/api/usuarios', baseUsuarioCodigoPayload(['codigo_acceso' => 'SG 01!']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['codigo_acceso']);
});

it('permite reutilizar el codigo_acceso de una cuenta inactiva', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    $anterior = AuthorizationTestHelper::user('docente_afiliado', null, false);
    $anterior->forceFill(['codigo_acceso' => 'SG-01'])->save();

    $payload = baseUsuarioCodigoPayload(['codigo_acceso' => 'SG-01']);

    $this->postJson('/api/usuarios', $payload)
        ->assertCreated();

    $this->assertDatabaseHas('users', [
        'email' => $payload['email'],
        'codigo_acceso' => 'SG-01',
        'is_active' => true,
    ]);
});
