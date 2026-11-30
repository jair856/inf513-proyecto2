<?php

use App\Models\Docente;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Support\AuthorizationTestHelper;

it('permite a Secretaría General editar los datos de un docente y sincroniza su cuenta de usuario', function (): void {
    AuthorizationTestHelper::authenticate('secretario_general');

    $docente = Docente::create([
        'nombres' => 'Carlos',
        'apellidos' => 'Mendoza',
        'ci' => '6543210',
        'codigo_docente' => '4560',
        'carrera' => 'Arquitectura',
        'celular' => '70112233',
        'direccion' => 'Calle Sucre 100',
        'email' => 'carlos.mendoza@aupfich.test',
        'estado' => 'activo',
    ]);

    $usuario = User::create([
        'name' => 'Carlos Mendoza',
        'email' => 'carlos.mendoza@aupfich.test',
        'password' => Hash::make('6543210'),
        'ci' => '6543210',
        'cargo' => 'docente_afiliado',
        'docente_id' => $docente->id,
        'is_active' => true,
    ]);

    $payload = [
        'nombres' => 'Carlos Alberto',
        'apellidos' => 'Mendoza Vargas',
        'ci' => '6543210',
        'codigo_docente' => '4560',
        'carrera' => 'Urbanismo',
        'celular' => '70998877',
        'direccion' => 'Av. San Martín 200',
        'email' => 'carlos.mendoza.nuevo@aupfich.test',
    ];

    $response = $this->putJson("/api/docentes/{$docente->id}", $payload)->assertOk();

    expect($response->json('message'))->toBe('Docente actualizado exitosamente.')
        ->and($docente->fresh()->nombres)->toBe('Carlos Alberto')
        ->and($docente->fresh()->carrera)->toBe('Urbanismo')
        ->and($usuario->fresh()->name)->toBe('Carlos Alberto Mendoza Vargas')
        ->and($usuario->fresh()->email)->toBe('carlos.mendoza.nuevo@aupfich.test');
});

it('deniega la edición de docentes a Presidente, Hacienda y Docente Afiliado', function (string $rol): void {
    AuthorizationTestHelper::authenticate($rol);

    $docente = Docente::create([
        'nombres' => 'Ana',
        'apellidos' => 'Rios',
        'ci' => '7891234',
        'codigo_docente' => '9870',
        'carrera' => 'Arquitectura',
        'celular' => '71234567',
        'direccion' => 'Calle Bolivar',
        'email' => 'ana.rios@aupfich.test',
        'estado' => 'activo',
    ]);

    $this->putJson("/api/docentes/{$docente->id}", [
        'nombres' => 'Ana Modificada',
        'apellidos' => 'Rios',
        'ci' => '7891234',
        'codigo_docente' => '9870',
        'carrera' => 'Arquitectura',
        'celular' => '71234567',
        'direccion' => 'Calle Bolivar',
        'email' => 'ana.rios@aupfich.test',
    ])->assertForbidden();
})->with(['presidente', 'secretario_hacienda', 'docente_afiliado']);
