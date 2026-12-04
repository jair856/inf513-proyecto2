<?php

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Hash;
use Tests\Support\AuthorizationTestHelper;

it('inicia sesión con el código de docente y usa el cargo institucional de la cuenta', function (): void {
    $docente = AuthorizationTestHelper::docente(['codigo_docente' => '8590']);
    $user = AuthorizationTestHelper::user('secretario_general', $docente);

    $response = $this->postJson('/api/auth/login', [
        'codigo' => ' 8590 ',
        'password' => 'Test-password-123',
    ]);

    $response->assertOk()
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.cargo', 'secretario_general')
        ->assertJsonMissingPath('user.docente.ci');

    expect($response->json('token'))->toBeString()->not->toBeEmpty();
    expect($user->tokens()->first()->abilities)->toContain('cargo:secretario_general');

    $this->withToken($response->json('token'))
        ->getJson('/api/auth/me')
        ->assertOk()
        ->assertJsonMissingPath('docente.ci');
});

it('inicia sesión con el código de acceso de una cuenta sin docente', function (): void {
    $user = AuthorizationTestHelper::user('docente_afiliado');
    $user->forceFill(['codigo_acceso' => 'DOC-001'])->save();

    $this->postJson('/api/auth/login', [
        'codigo' => 'doc-001',
        'password' => 'Test-password-123',
    ])->assertOk()
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.cargo', 'docente_afiliado');
});

it('rechaza un código inexistente y una contraseña incorrecta con el mensaje de siempre', function (): void {
    $user = AuthorizationTestHelper::user('docente_afiliado');
    $user->forceFill(['codigo_acceso' => 'DOC-002'])->save();

    $codigoDesconocido = $this->postJson('/api/auth/login', [
        'codigo' => 'NO-EXISTE',
        'password' => 'Test-password-123',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');

    $claveIncorrecta = $this->postJson('/api/auth/login', [
        'codigo' => 'DOC-002',
        'password' => 'clave-incorrecta',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');

    expect($codigoDesconocido->json())->toBe($claveIncorrecta->json());
});

it('no devuelve el CI de docente anidado en la lista de cuentas', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $cuenta = AuthorizationTestHelper::user('docente_afiliado', $docente);
    AuthorizationTestHelper::authenticate('presidente');

    $response = $this->getJson('/api/usuarios')->assertOk();
    $cuentaDevuelta = collect($response->json())->firstWhere('id', $cuenta->id);

    expect(data_get($cuentaDevuelta, 'docente.ci'))->toBeNull()
        ->and(data_get($cuentaDevuelta, 'docente.codigo_docente'))->toBe($docente->codigo_docente);
});

it('en un relevo entra la cuenta activa y no la anterior', function (): void {
    $anterior = AuthorizationTestHelper::user('secretario_hacienda', null, false);
    $anterior->forceFill([
        'codigo_acceso' => 'RELEVO-1',
        'password' => Hash::make('Solo-anterior-123'),
    ])->save();

    $nuevo = AuthorizationTestHelper::user('secretario_hacienda');
    $nuevo->forceFill(['codigo_acceso' => 'RELEVO-1'])->save();

    $this->postJson('/api/auth/login', [
        'codigo' => 'RELEVO-1',
        'password' => 'Test-password-123',
    ])->assertOk()
        ->assertJsonPath('user.id', $nuevo->id);

    $this->postJson('/api/auth/login', [
        'codigo' => 'RELEVO-1',
        'password' => 'Solo-anterior-123',
    ])->assertStatus(401)
        ->assertJsonPath('message', 'Credenciales incorrectas o cuenta inactiva.');
});

it('no permite dos cuentas activas con el mismo código de acceso', function (): void {
    $primera = AuthorizationTestHelper::user('docente_afiliado');
    $primera->forceFill(['codigo_acceso' => 'DUP-1'])->save();

    expect(fn () => AuthorizationTestHelper::user('docente_afiliado')
        ->forceFill(['codigo_acceso' => 'DUP-1'])
        ->save())
        ->toThrow(UniqueConstraintViolationException::class);
});
