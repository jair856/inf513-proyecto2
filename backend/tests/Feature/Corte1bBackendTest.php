<?php

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Tests\Support\AuthorizationTestHelper;

it('devuelve en /api/menu solo los ítems cuyo permiso tiene el rol activo', function (): void {
    $esperadosPorCargo = [
        'presidente' => [
            '/dashboard', '/usuarios', '/auditoria', '/padron',
            '/finanzas/egresos', '/mis-aportes', '/documentos',
            '/comunicacion/pendientes', '/calendario', '/buzon',
        ],
        'secretario_general' => [
            '/dashboard', '/padron', '/finanzas/egresos', '/mis-aportes',
            '/documentos', '/comunicacion/redaccion', '/calendario', '/buzon',
        ],
        'secretario_hacienda' => [
            '/dashboard', '/padron', '/finanzas/planilla-daf', '/finanzas/egresos',
            '/mis-aportes', '/documentos', '/calendario', '/buzon',
        ],
        'docente_afiliado' => [
            '/mis-aportes', '/documentos', '/calendario', '/mi-buzon',
        ],
    ];

    foreach ($esperadosPorCargo as $cargo => $rutasEsperadas) {
        AuthorizationTestHelper::authenticate($cargo);

        $response = $this->getJson('/api/menu')->assertOk();
        $rutas = collect($response->json('items'))->pluck('ruta')->all();

        expect($response->json('cargo_activo'))->toBe($cargo);
        expect($rutas)->toBe($rutasEsperadas);
    }
});

it('filtra /api/menu según el rol activo cuando un directivo cambia a modo docente', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $directivo = AuthorizationTestHelper::user('presidente', $docente);
    $token = $directivo->createToken('test', ['cargo:docente_afiliado'])->plainTextToken;

    $respDocente = $this->withToken($token)->getJson('/api/menu')->assertOk();
    expect(collect($respDocente->json('items'))->pluck('ruta')->all())
        ->toBe(['/mis-aportes', '/documentos', '/calendario', '/mi-buzon']);
});

it('registra login fallido con IP y sin contraseña, y login exitoso en audit_logs', function (): void {
    $user = AuthorizationTestHelper::user('presidente');

    $this->withServerVariables(['REMOTE_ADDR' => '190.10.20.30'])
        ->postJson('/api/auth/login', [
            'email' => $user->email,
            'cargo' => 'presidente',
            'password' => 'ClaveIncorrecta123!',
        ])
        ->assertUnauthorized();

    $logFallido = AuditLog::where('accion', 'Inicio de sesión fallido')->latest('id')->first();
    expect($logFallido)->not->toBeNull();
    expect($logFallido->ip)->toBe('190.10.20.30');
    expect($logFallido->detalles)->toContain($user->email);
    expect($logFallido->detalles)->not->toContain('ClaveIncorrecta123!');

    $this->withServerVariables(['REMOTE_ADDR' => '190.10.20.31'])
        ->postJson('/api/auth/login', [
            'email' => $user->email,
            'cargo' => 'presidente',
            'password' => 'Test-password-123',
        ])
        ->assertOk();

    $logExitoso = AuditLog::where('accion', 'Inicio de sesión exitoso')->latest('id')->first();
    expect($logExitoso)->not->toBeNull();
    expect($logExitoso->user_id)->toBe($user->id);
    expect($logExitoso->ip)->toBe('190.10.20.31');
});

it('devuelve en /api/me cargo_activo, roles, permisos del rol activo, abilities y must_change_password', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $user = AuthorizationTestHelper::user('presidente', $docente);
    $user->forceFill(['must_change_password' => true])->save();
    $token = $user->createToken('test', ['cargo:presidente'])->plainTextToken;

    $response = $this->withToken($token)
        ->getJson('/api/auth/me')
        ->assertOk();

    $response->assertJsonPath('cargo', 'presidente')
        ->assertJsonPath('cargo_activo', 'presidente')
        ->assertJsonPath('cargo_institucional', 'presidente')
        ->assertJsonPath('must_change_password', true)
        ->assertJsonPath('abilities', ['cargo:presidente']);

    $roles = $response->json('roles');
    sort($roles);
    expect($roles)->toBe(['docente_afiliado', 'presidente']);

    $permisos = $response->json('permisos');
    sort($permisos);
    $esperados = collect(RolePermissionSeeder::MATRIZ['presidente'])->sort()->values()->all();
    expect($permisos)->toBe($esperados);
});

it('devuelve 404 JSON y no HTML para rutas API inexistentes incluso sin Accept JSON', function (): void {
    $response = $this->withoutHeader('Accept')
        ->get('/api/endpoint-que-no-existe-123');

    $response->assertNotFound()
        ->assertHeader('content-type', 'application/json')
        ->assertJsonPath('message', 'Recurso no encontrado.');
});

it('expira el token Bearer tras 16 minutos de inactividad en servidor', function (): void {
    $user = AuthorizationTestHelper::user('presidente');
    $token = $user->createToken('test', ['cargo:presidente'])->plainTextToken;

    $this->withToken($token)->getJson('/api/auth/me')->assertOk();

    $this->travel(16)->minutes();
    $this->app['auth']->forgetGuards();

    $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
});

it('permite usar rutas protegidas cuando must_change_password es true y lo limpia al cambiar clave', function (): void {
    $presidente = AuthorizationTestHelper::authenticate('presidente');

    $creado = $this->postJson('/api/usuarios', [
        'name' => 'Usuario Nuevo',
        'email' => 'nuevo.bandera@example.test',
        'ci' => '7654321',
        'cargo' => 'secretario_general',
        'codigo_acceso' => 'SG-765',
    ])->assertCreated();

    /** @var User $usuarioNuevo */
    $usuarioNuevo = User::findOrFail($creado->json('user.id'));
    expect($usuarioNuevo->must_change_password)->toBeTrue();

    $token = $usuarioNuevo->createToken('test', ['cargo:secretario_general'])->plainTextToken;
    $this->app['auth']->forgetGuards();

    $this->withToken($token)->getJson('/api/menu')->assertOk();
    $this->withToken($token)->getJson('/api/docentes')->assertOk();

    $this->withToken($token)->postJson('/api/auth/change-password', [
        'current_password' => '7654321',
        'new_password' => 'NuevaClaveSegura123',
        'new_password_confirmation' => 'NuevaClaveSegura123',
    ])->assertOk();

    expect($usuarioNuevo->fresh()->must_change_password)->toBeFalse();
});

it('devuelve mensajes de validación y auth en español y cabeceras CORS para FRONTEND_URL', function (): void {
    $loginInvalid = $this->postJson('/api/auth/login', ['email' => 'x']);
    $loginInvalid->assertUnprocessable();
    expect($loginInvalid->json('errors.password.0'))->toContain('obligatorio');

    expect(__('auth.failed'))->toBe('Estas credenciales no coinciden con nuestros registros.');

    $corsResponse = $this->withHeaders([
        'Origin' => 'http://localhost:5173',
        'Access-Control-Request-Method' => 'GET',
    ])->options('/api/menu');

    $corsResponse->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');
});
