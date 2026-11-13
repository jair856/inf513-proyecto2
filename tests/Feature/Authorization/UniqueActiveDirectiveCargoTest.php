<?php

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Tests\Support\AuthorizationTestHelper;

it('rechaza crear una cuenta para un cargo directivo ocupado', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    $titular = AuthorizationTestHelper::user('secretario_general');

    $this->postJson('/api/usuarios', [
        'name' => 'Nuevo Secretario',
        'email' => 'nuevo-secretario@example.test',
        'ci' => '9100001',
        'cargo' => 'secretario_general',
    ])->assertUnprocessable()
        ->assertJsonPath('message', "No se puede crear la cuenta: el cargo secretario_general ya está ocupado por {$titular->name} ({$titular->email}).");
});

it('rechaza reactivar una cuenta directiva si otra persona ocupa el cargo', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    $titular = AuthorizationTestHelper::user('secretario_general');
    $inactivo = AuthorizationTestHelper::user('secretario_general', null, false);

    $this->postJson("/api/usuarios/{$inactivo->id}/toggle-activo")
        ->assertUnprocessable()
        ->assertJsonPath('message', "No se puede reactivar la cuenta: el cargo secretario_general ya está ocupado por {$titular->name} ({$titular->email}).");
});

it('rechaza reactivar un docente cuya cuenta directiva está ocupada', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');
    $titular = AuthorizationTestHelper::user('secretario_hacienda');
    $docente = AuthorizationTestHelper::docente(['estado' => 'inactivo']);
    $cuentaDocente = AuthorizationTestHelper::user('secretario_hacienda', $docente, false);

    $this->postJson("/api/docentes/{$docente->id}/cambiar-estado", ['nuevo_estado' => 'activo'])
        ->assertUnprocessable()
        ->assertJsonPath('message', "No se puede activar al docente: el cargo secretario_hacienda ya está ocupado por {$titular->name} ({$titular->email}).");

    expect($docente->fresh()->estado)->toBe('inactivo')
        ->and($cuentaDocente->fresh()->is_active)->toBeFalse();
});

it('releva al titular anterior al cambiar normalmente el cargo', function (): void {
    AuthorizationTestHelper::authenticate('presidente');
    $docenteTitular = AuthorizationTestHelper::docente();
    $titular = AuthorizationTestHelper::user('secretario_general', $docenteTitular);
    $docenteNuevo = AuthorizationTestHelper::docente();
    $nuevoTitular = AuthorizationTestHelper::user('docente_afiliado', $docenteNuevo);

    $this->putJson("/api/usuarios/{$nuevoTitular->id}/cargo", ['cargo' => 'secretario_general'])
        ->assertOk();

    expect($titular->fresh()->cargo)->toBe('docente_afiliado')
        ->and($nuevoTitular->fresh()->cargo)->toBe('secretario_general');
});

it('impide directamente insertar dos titulares activos del mismo cargo', function (): void {
    AuthorizationTestHelper::user('presidente');

    expect(fn () => User::create([
        'name' => 'Segundo Presidente',
        'email' => 'segundo-presidente@example.test',
        'ci' => '9100002',
        'password' => 'Test-password-123',
        'cargo' => 'presidente',
        'is_active' => true,
    ]))->toThrow(UniqueConstraintViolationException::class);
});
