<?php

use Tests\Support\AuthorizationTestHelper;

it('limita los intentos de inicio de sesión por código e IP', function (): void {
    $user = AuthorizationTestHelper::user('presidente');
    $user->forceFill(['codigo_acceso' => 'PRES-THR-1'])->save();

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->postJson('/api/auth/login', [
            'codigo' => 'PRES-THR-1',
            'password' => 'clave-incorrecta',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'codigo' => 'PRES-THR-1',
        'password' => 'clave-incorrecta',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');

    $this->postJson('/api/auth/login', [
        'codigo' => 'OTRO-COD',
        'password' => 'clave-incorrecta',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
});

it('limita los intentos por código de docente', function (): void {
    $docente = AuthorizationTestHelper::docente();
    AuthorizationTestHelper::user('docente_afiliado', $docente);

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->postJson('/api/auth/login', [
            'codigo' => $docente->codigo_docente,
            'password' => 'clave-incorrecta',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'codigo' => $docente->codigo_docente,
        'password' => 'clave-incorrecta',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');

    $otroDocente = AuthorizationTestHelper::docente();
    AuthorizationTestHelper::user('docente_afiliado', $otroDocente);

    $this->postJson('/api/auth/login', [
        'codigo' => $otroDocente->codigo_docente,
        'password' => 'clave-incorrecta',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
});

it('limita los intentos de cuentas de directiva por código único', function (): void {
    $pres = AuthorizationTestHelper::user('presidente');
    $pres->forceFill(['codigo_acceso' => 'DIR-PRES'])->save();
    $sg = AuthorizationTestHelper::user('secretario_general');
    $sg->forceFill(['codigo_acceso' => 'DIR-SG'])->save();

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->postJson('/api/auth/login', [
            'codigo' => 'DIR-PRES',
            'password' => 'clave-incorrecta',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'codigo' => 'DIR-PRES',
        'password' => 'clave-incorrecta',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');

    $this->postJson('/api/auth/login', [
        'codigo' => 'DIR-SG',
        'password' => 'clave-incorrecta',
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
            'codigo' => "INT-{$intento}",
            'password' => 'clave-incorrecta',
        ])->assertStatus(401)
            ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
    }

    $this->postJson('/api/auth/login', [
        'codigo' => 'INT-31',
        'password' => 'clave-incorrecta',
    ])->assertStatus(429)
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.');
});

it('mantiene el límite por código aunque cambien las IP reenviadas', function (): void {
    $user = AuthorizationTestHelper::user('docente_afiliado');
    $user->forceFill(['codigo_acceso' => 'SPOOF-THR-1'])->save();

    for ($intento = 1; $intento <= 5; $intento++) {
        $this->withServerVariables([
            'REMOTE_ADDR' => "198.51.100.{$intento}",
            'HTTP_X_FORWARDED_FOR' => "203.0.113.{$intento}",
        ])->postJson('/api/auth/login', [
            'codigo' => 'SPOOF-THR-1',
            'password' => 'clave-incorrecta',
        ])->assertStatus(401);
    }

    $this->withServerVariables([
        'REMOTE_ADDR' => '198.51.100.6',
        'HTTP_X_FORWARDED_FOR' => '203.0.113.6',
    ])->postJson('/api/auth/login', [
        'codigo' => 'SPOOF-THR-1',
        'password' => 'clave-incorrecta',
    ])->assertStatus(429);
});
