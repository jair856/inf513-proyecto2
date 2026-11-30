<?php

use Tests\Support\AuthorizationTestHelper;

function baseDocentePayload(array $overrides = []): array
{
    return array_merge([
        'nombres' => 'QA',
        'apellidos' => 'Docente',
        'ci' => uniqid(),
        'codigo_docente' => str_pad((string) random_int(100, 9999), 4, '0', STR_PAD_LEFT),
        'carrera' => 'QA',
        'celular' => '70000000',
        'direccion' => 'QA',
        'email' => uniqid().'@example.test',
    ], $overrides);
}

it('rechaza el registro si los nombres tienen menos de 2 letras por palabra (a a)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['nombres' => 'a a']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['nombres']);
});

it('rechaza el registro si los apellidos tienen menos de 2 letras (a)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['apellidos' => 'a']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['apellidos']);
});

it('rechaza el registro si el correo no tiene dominio completo (a@g)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['email' => 'a@g']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

it('rechaza el registro si el correo no tiene extension (asdasfasf@gmail)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['email' => 'asdasfasf@gmail']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

it('rechaza el registro si el celular contiene caracteres no numericos (a)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['celular' => 'a']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['celular']);
});

it('rechaza el registro si el celular tiene menos de 8 digitos (1234567)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['celular' => '1234567']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['celular']);
});

it('registra un docente con un número de registro de 4 dígitos (8590)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['codigo_docente' => '8590']))
        ->assertStatus(201);
});

it('rechaza un número de registro con menos de 3 dígitos (12)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['codigo_docente' => '12']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['codigo_docente']);
});

it('rechaza un número de registro con más de 4 dígitos (12345)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload(['codigo_docente' => '12345']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['codigo_docente']);
});

it('permite registrar un docente con celular y direccion opcionales (nulos)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload([
        'celular' => null,
        'direccion' => null,
    ]))->assertStatus(201);
});

it('registra exitosamente un docente con datos validos incluyendo acentos (Maria Elena y Rojas Anzoategui)', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson('/api/docentes', baseDocentePayload([
        'nombres' => 'María Elena',
        'apellidos' => 'Rojas Anzoategui',
    ]))->assertStatus(201);
});
