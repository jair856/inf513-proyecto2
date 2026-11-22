<?php

use Tests\Support\AuthorizationTestHelper;

it('limita los intentos de inicio de sesión por correo e IP', function (): void {
    $user = AuthorizationTestHelper::user('presidente');

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'clave-incorrecta',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'clave-incorrecta',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');

    $this->postJson('/api/auth/login', [
        'email' => 'otro-correo@example.test',
        'password' => 'clave-incorrecta',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
});

it('limita los intentos por número de registro', function (): void {
    $docente = AuthorizationTestHelper::docente();
    AuthorizationTestHelper::user('docente_afiliado', $docente);

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->postJson('/api/auth/login', [
            'numero_registro' => $docente->codigo_docente,
            'password' => 'clave-incorrecta',
            'modo_acceso' => 'docente',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'numero_registro' => $docente->codigo_docente,
        'password' => 'clave-incorrecta',
        'modo_acceso' => 'docente',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');

    $otroDocente = AuthorizationTestHelper::docente();
    AuthorizationTestHelper::user('docente_afiliado', $otroDocente);

    $this->postJson('/api/auth/login', [
        'numero_registro' => $otroDocente->codigo_docente,
        'password' => 'clave-incorrecta',
        'modo_acceso' => 'docente',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
});

it('limita los intentos del flujo de cargo directivo', function (): void {
    AuthorizationTestHelper::user('presidente');
    AuthorizationTestHelper::user('secretario_general');

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->postJson('/api/auth/login', [
            'cargo' => 'presidente',
            'password' => 'clave-incorrecta',
            'modo_acceso' => 'directiva',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'cargo' => 'presidente',
        'password' => 'clave-incorrecta',
        'modo_acceso' => 'directiva',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');

    $this->postJson('/api/auth/login', [
        'cargo' => 'secretario_general',
        'password' => 'clave-incorrecta',
        'modo_acceso' => 'directiva',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
});

it('limita los intentos por código de acceso', function (): void {
    $user = AuthorizationTestHelper::user('docente_afiliado');
    $user->forceFill(['codigo_acceso' => 'THROTTLE-1'])->save();

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->postJson('/api/auth/login', [
            'codigo' => 'THROTTLE-1',
            'password' => 'clave-incorrecta',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'codigo' => 'THROTTLE-1',
        'password' => 'clave-incorrecta',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');

    $this->postJson('/api/auth/login', [
        'codigo' => 'THROTTLE-2',
        'password' => 'clave-incorrecta',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
});

it('frena muchos identificadores distintos desde la misma IP', function (): void {
    for ($intento = 1; $intento <= 30; $intento++) {
        $this->postJson('/api/auth/login', [
            'email' => "intento-{$intento}@example.test",
            'password' => 'clave-incorrecta',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'email' => 'intento-31@example.test',
        'password' => 'clave-incorrecta',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');
});
