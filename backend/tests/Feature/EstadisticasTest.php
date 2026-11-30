<?php

use App\Models\AuditLog;
use App\Models\Egreso;
use App\Models\MesCerrado;
use App\Models\PageCounter;
use Tests\Support\AuthorizationTestHelper;

it('rechaza el acceso a estadisticas para usuarios sin permiso', function (): void {
    $this->getJson('/api/estadisticas')->assertUnauthorized();

    $docente = AuthorizationTestHelper::docente();
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente, false);

    $this->getJson('/api/estadisticas')->assertForbidden();
});

it('devuelve las estructuras consolidadas para directivos con permiso', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $actor = AuthorizationTestHelper::authenticate('presidente', $docente, false);

    MesCerrado::create([
        'mes' => 10,
        'gestion' => 2026,
        'monto_docentes' => 5000.00,
        'monto_federacion' => 1000.00,
        'total_impreso' => 6000.00,
        'total_digitado' => 6000.00,
        'cerrado_por' => $actor->id,
        'fecha_cierre' => now(),
    ]);

    Egreso::create([
        'fecha' => '2026-10-15',
        'concepto' => 'Mantenimiento sede',
        'justificacion' => 'Pintura y arreglos',
        'monto' => 1200.00,
        'monto_real' => 1150.00,
        'estado' => 'ejecutado',
        'ejecutado_por' => $actor->id,
        'fecha_ejecucion' => now(),
    ]);

    Egreso::create([
        'fecha' => '2026-10-20',
        'concepto' => 'Papelería y tóner',
        'justificacion' => 'Actividades de asamblea',
        'monto' => 300.00,
        'estado' => 'pendiente',
        'registrado_por' => $actor->id,
    ]);

    PageCounter::create([
        'ruta' => '/dashboard',
        'total_visitas' => 45,
    ]);

    AuditLog::create([
        'user_id' => $actor->id,
        'accion' => 'login',
        'created_at' => now(),
    ]);

    $res = $this->getJson('/api/estadisticas');
    $res->assertOk()
        ->assertJsonStructure([
            'resumen' => [
                'docentes_activos',
                'saldo_institucional',
                'documentos_publicados',
                'egresos_ejecutados',
            ],
            'aportes_por_mes',
            'egresos_por_estado',
            'visitas_por_vista',
            'logins_por_dia',
        ]);

    expect($res->json('aportes_por_mes'))->not->toBeEmpty()
        ->and($res->json('egresos_por_estado'))->toHaveCount(4)
        ->and($res->json('visitas_por_vista'))->not->toBeEmpty()
        ->and($res->json('logins_por_dia'))->toHaveCount(14);
});
