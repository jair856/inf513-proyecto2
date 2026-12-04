<?php

use App\Models\Aviso;
use App\Models\Docente;
use App\Models\Documento;
use App\Models\Egreso;
use Tests\Support\AuthorizationTestHelper;

it('permite buscar documentos y avisos publicos en endpoint sin autenticacion', function (): void {
    Documento::create([
        'titulo' => 'Estatuto Publico QA',
        'tipo' => 'resolucion',
        'fecha' => '2026-05-10',
        'gestion' => 2026,
        'archivo_path' => 'docs/estatuto.pdf',
        'publicado' => true,
        'es_reservado' => false,
    ]);

    Documento::create([
        'titulo' => 'Acta Secreta Reservada QA',
        'tipo' => 'acta',
        'fecha' => '2026-05-11',
        'gestion' => 2026,
        'archivo_path' => 'docs/acta.pdf',
        'publicado' => true,
        'es_reservado' => true,
        'cargos_habilitados' => ['presidente'],
    ]);

    Aviso::create([
        'titulo' => 'Convocatoria Asamblea QA',
        'contenido' => 'Reunión ordinaria en auditorio central',
        'tipo' => 'convocatoria',
        'estado' => 'publicado',
    ]);

    Aviso::create([
        'titulo' => 'Borrador Confidencial QA',
        'contenido' => 'Solo directiva',
        'tipo' => 'comunicado',
        'estado' => 'borrador',
    ]);

    // Búsqueda con menos de 2 caracteres devuelve vacío
    $resCorta = $this->getJson('/api/publico/buscar?q=a');
    $resCorta->assertOk()
        ->assertJson([
            'query' => 'a',
            'documentos' => [],
            'avisos' => [],
        ]);

    // Búsqueda con match
    $res = $this->getJson('/api/publico/buscar?q=QA');
    $res->assertOk();

    $docs = $res->json('documentos');
    $avisos = $res->json('avisos');

    expect($docs)->toHaveCount(1)
        ->and($docs[0]['titulo'])->toBe('Estatuto Publico QA')
        ->and($avisos)->toHaveCount(1)
        ->and($avisos[0]['titulo'])->toBe('Convocatoria Asamblea QA');
});

it('filtra los resultados de busqueda autenticada segun los permisos del rol activo', function (): void {
    $docente = AuthorizationTestHelper::docente();

    Docente::create([
        'nombres' => 'Alberto QA',
        'apellidos' => 'Investigador',
        'ci' => '7891234QA',
        'codigo_docente' => '9988',
        'carrera' => 'Informatica',
        'estado' => 'activo',
    ]);

    Egreso::create([
        'fecha' => '2026-06-01',
        'concepto' => 'Compra Equipos QA',
        'justificacion' => 'Laboratorio',
        'monto' => 500.00,
        'estado' => 'pendiente',
    ]);

    Documento::create([
        'titulo' => 'Reglamento Interno QA',
        'tipo' => 'resolucion',
        'fecha' => '2026-05-10',
        'gestion' => 2026,
        'archivo_path' => 'docs/reglamento.pdf',
        'publicado' => true,
        'es_reservado' => false,
    ]);

    // 1. Docente afiliado (no tiene docentes.ver ni egresos.ver ni usuarios.ver)
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente, false);
    $resAfiliado = $this->getJson('/api/buscar?q=QA');
    $resAfiliado->assertOk()
        ->assertJson([
            'docentes' => [],
            'egresos' => [],
            'usuarios' => [],
        ]);
    expect($resAfiliado->json('documentos'))->not->toBeEmpty();

    // 2. Presidente (tiene todos los permisos)
    AuthorizationTestHelper::authenticate('presidente', $docente, false);
    $resPresidente = $this->getJson('/api/buscar?q=QA');
    $resPresidente->assertOk();

    expect($resPresidente->json('docentes'))->not->toBeEmpty()
        ->and($resPresidente->json('egresos'))->not->toBeEmpty()
        ->and($resPresidente->json('documentos'))->not->toBeEmpty();
});

it('rechaza terminos de busqueda excesivamente largos y tipos no textuales', function (): void {
    $this->getJson('/api/publico/buscar?q='.str_repeat('A', 101))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('q');

    $this->getJson('/api/publico/buscar?q[]=valor')
        ->assertUnprocessable()
        ->assertJsonValidationErrors('q');
});

it('trata un payload de inyeccion SQL como texto de busqueda', function (): void {
    Documento::create([
        'titulo' => 'Documento Publico QA',
        'tipo' => 'resolucion',
        'fecha' => '2026-05-10',
        'gestion' => 2026,
        'archivo_path' => 'docs/documento.pdf',
        'publicado' => true,
        'es_reservado' => false,
    ]);

    $payload = rawurlencode("' OR 1=1 --");
    $this->getJson('/api/publico/buscar?q='.$payload)
        ->assertOk()
        ->assertJsonCount(0, 'documentos')
        ->assertJsonCount(0, 'avisos');
});
