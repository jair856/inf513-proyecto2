<?php

use App\Models\AuditLog;
use Tests\Support\AuthorizationTestHelper;

it('rechaza el acceso a la bitacora de auditoria a usuarios no autorizados', function (): void {
    $this->getJson('/api/auditoria')->assertUnauthorized();

    $docente = AuthorizationTestHelper::docente();

    // Secretario General no tiene auditoria.ver
    AuthorizationTestHelper::authenticate('secretario_general', $docente, false);
    $this->getJson('/api/auditoria')->assertForbidden();

    // Secretario Hacienda no tiene auditoria.ver
    AuthorizationTestHelper::authenticate('secretario_hacienda', $docente, false);
    $this->getJson('/api/auditoria')->assertForbidden();

    // Docente Afiliado no tiene auditoria.ver
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente, false);
    $this->getJson('/api/auditoria')->assertForbidden();
});

it('permite al presidente consultar la bitacora paginada y con filtros', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $actor = AuthorizationTestHelper::authenticate('presidente', $docente, false);

    AuditLog::create([
        'user_id' => $actor->id,
        'accion' => 'login',
        'detalles' => 'Login exitoso',
        'ip' => '192.168.1.100',
        'created_at' => now()->subHours(2),
    ]);

    AuditLog::create([
        'user_id' => null,
        'accion' => 'login_fallido',
        'detalles' => 'Credenciales inválidas',
        'ip' => '192.168.1.200',
        'created_at' => now()->subHour(),
    ]);

    $res = $this->getJson('/api/auditoria');
    $res->assertOk()
        ->assertJsonStructure([
            'logs' => [
                'data',
                'current_page',
                'total',
                'per_page',
            ],
            'resumen_intentos_fallidos',
            'acciones_disponibles',
        ]);

    expect($res->json('logs.data'))->not->toBeEmpty()
        ->and($res->json('acciones_disponibles'))->toContain('login')
        ->and($res->json('acciones_disponibles'))->toContain('login_fallido');

    // Filtro por acción
    $resFiltrado = $this->getJson('/api/auditoria?accion=login_fallido');
    $resFiltrado->assertOk();
    $dataFiltrada = $resFiltrado->json('logs.data');
    expect($dataFiltrada)->not->toBeEmpty();
    foreach ($dataFiltrada as $item) {
        expect($item['accion'])->toBe('login_fallido');
    }
});
