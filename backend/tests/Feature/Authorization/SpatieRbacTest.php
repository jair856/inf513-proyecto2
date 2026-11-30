<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Support\AuthorizationTestHelper;

it('siembra roles y permisos con el guard web y los asigna exactamente según la matriz', function (): void {
    $this->seed(RolePermissionSeeder::class);

    $roles = Role::all();
    $permisos = Permission::all();

    expect($roles)->toHaveCount(4);
    expect($roles->pluck('guard_name')->unique()->all())->toBe(['web']);
    expect($permisos->pluck('guard_name')->unique()->all())->toBe(['web']);

    foreach (RolePermissionSeeder::MATRIZ as $cargo => $esperados) {
        $rol = Role::findByName($cargo, 'web');
        $actuales = $rol->permissions->pluck('name')->sort()->values()->all();
        $ordenados = collect($esperados)->sort()->values()->all();

        expect($actuales)->toBe($ordenados);
    }
});

it('evalúa permisos solo sobre el rol activo del token Bearer aunque el usuario tenga doble rol', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $user = AuthorizationTestHelper::user('presidente', $docente);

    expect($user->getRoleNames()->sort()->values()->all())
        ->toBe(['docente_afiliado', 'presidente']);

    // Token emitido como presidente
    $tokenPresidente = $user->createToken('test', ['cargo:presidente'])->plainTextToken;

    $this->withToken($tokenPresidente)
        ->getJson('/api/usuarios')
        ->assertOk();

    $this->withToken($tokenPresidente)
        ->getJson('/api/buzon/mios')
        ->assertStatus(403);

    // Cambiar a modo docente mediante switch-role
    $switchResponse = $this->withToken($tokenPresidente)
        ->postJson('/api/auth/switch-role', ['cargo' => 'docente_afiliado'])
        ->assertOk();

    $tokenDocente = $switchResponse->json('token');

    // En pruebas Pest el RequestGuard cachea el usuario entre peticiones del mismo test;
    // limpiamos guards para simular una nueva petición HTTP con el nuevo token.
    $this->app['auth']->forgetGuards();

    // En modo docente pierde permisos de presidente aunque conserve el rol en BD
    $this->withToken($tokenDocente)
        ->getJson('/api/usuarios')
        ->assertStatus(403);

    $this->withToken($tokenDocente)
        ->getJson('/api/buzon/mios')
        ->assertOk();

    // No puede cambiar a un rol que no posee
    $this->withToken($tokenDocente)
        ->postJson('/api/auth/switch-role', ['cargo' => 'secretario_hacienda'])
        ->assertStatus(403);
});

it('bloquea con 403 tanto desde las Policies como desde el middleware permiso cuando falta el permiso activo', function (): void {
    $secretarioGeneral = AuthorizationTestHelper::authenticate('secretario_general');
    $docente = AuthorizationTestHelper::authenticate('docente_afiliado');

    // Middleware permiso: bloquea antes de llegar al controlador
    $this->actingAs($secretarioGeneral, 'sanctum')
        ->getJson('/api/usuarios')
        ->assertStatus(403);

    // Policy también deniega si se consulta directamente
    expect(Gate::forUser($secretarioGeneral)->denies('index', User::class))->toBeTrue();
    expect(Gate::forUser($docente)->denies('create', User::class))->toBeTrue();
});

it('sincroniza roles de Spatie al crear usuarios, cambiar cargo y ejecutar el seeder sobre usuarios existentes', function (): void {
    $presidente = AuthorizationTestHelper::authenticate('presidente');
    $docente = AuthorizationTestHelper::docente();

    // Usuario creado vía endpoint obtiene el rol Spatie correspondiente
    $createResponse = $this->actingAs($presidente)
        ->postJson('/api/usuarios', [
            'name' => 'Secretario Nuevo',
            'email' => 'sec.nuevo@example.test',
            'ci' => '9988776',
            'cargo' => 'secretario_hacienda',
            'codigo_acceso' => 'HAC-99',
        ])
        ->assertCreated();

    $creado = User::findOrFail($createResponse->json('user.id'));
    expect($creado->getRoleNames()->all())->toBe(['secretario_hacienda']);

    // Usuario con docente vinculado recibe doble rol al reasignarle cargo
    $usuarioDocente = AuthorizationTestHelper::user('docente_afiliado', $docente);
    $this->actingAs($presidente)
        ->putJson("/api/usuarios/{$usuarioDocente->id}/cargo", [
            'cargo' => 'secretario_general',
        ])
        ->assertOk();

    $usuarioDocente->refresh();
    expect($usuarioDocente->getRoleNames()->sort()->values()->all())
        ->toBe(['docente_afiliado', 'secretario_general']);

    // Usuario sin roles previos es sincronizado al correr RolePermissionSeeder
    $sinRol = User::withoutEvents(fn () => User::create([
        'name' => 'Legado Sin Rol',
        'email' => 'legado@example.test',
        'password' => Hash::make('12345678'),
        'ci' => '5544332',
        'cargo' => 'docente_afiliado',
        'is_active' => true,
        'must_change_password' => false,
    ]));

    expect($sinRol->getRoleNames()->all())->toBe([]);

    $this->seed(RolePermissionSeeder::class);
    $sinRol->refresh();
    expect($sinRol->getRoleNames()->all())->toBe(['docente_afiliado']);
});
