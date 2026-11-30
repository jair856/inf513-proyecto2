<?php

use App\Models\User;
use Tests\Support\AuthorizationTestHelper;

it('Secretaría General registra un docente y la cuenta creada tiene must_change_password false', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', [
        'nombres' => 'Ana',
        'apellidos' => 'Perez',
        'ci' => '9000001',
        'codigo_docente' => '9001',
        'carrera' => 'Arquitectura',
        'celular' => '70000001',
        'direccion' => 'Av. Siempre Viva',
        'email' => 'ana.perez@example.test',
    ])->assertCreated();

    $user = User::where('ci', '9000001')->first();
    expect($user)->not->toBeNull();
    expect($user->cargo)->toBe('docente_afiliado');
    expect($user->must_change_password)->toBeFalse();
});

it('El Presidente crea una cuenta de cargo y la cuenta creada tiene must_change_password true como bandera informativa', function (): void {
    AuthorizationTestHelper::authenticate('presidente');

    $this->postJson('/api/usuarios', [
        'name' => 'Carlos QA',
        'email' => 'carlos.qa@example.test',
        'ci' => '9000002',
        'cargo' => 'secretario_hacienda',
        'codigo_acceso' => 'SH-90002',
    ])->assertCreated();

    $user = User::where('ci', '9000002')->first();
    expect($user)->not->toBeNull();
    expect($user->cargo)->toBe('secretario_hacienda');
    expect($user->must_change_password)->toBeTrue();
});
