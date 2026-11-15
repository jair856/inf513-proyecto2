<?php

use App\Models\Docente;
use App\Models\Documento;
use App\Models\Egreso;
use App\Models\Tramite;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\Support\AuthorizationTestHelper;

function crearTramiteDescargaPrivada(Docente $docente, array $overrides = []): Tramite
{
    Storage::disk('local')->put('public/respaldos_tramites/qa.pdf', "%PDF-1.4\n%%EOF\n");
    Storage::disk('local')->put('public/certificaciones_resueltas/qa.pdf', "%PDF-1.4\n%%EOF\n");

    return Tramite::create(array_merge([
        'numero_seguimiento' => 'QA-'.bin2hex(random_bytes(5)),
        'docente_id' => $docente->id,
        'tipo' => 'certificacion_gremial',
        'tipo_certificacion' => 'Trabajo',
        'motivo' => 'Motivo de prueba',
        'meses_reclamados' => [1],
        'archivo_respaldo' => '/storage/respaldos_tramites/qa.pdf',
        'archivo_resolucion' => '/storage/certificaciones_resueltas/qa.pdf',
        'estado' => 'recibido',
    ], $overrides));
}

function assertDescargaInlinePrivada(TestResponse $response, string $nombre): void
{
    $response->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('x-content-type-options', 'nosniff');

    expect($response->headers->get('content-disposition'))
        ->toContain('inline;')
        ->toContain($nombre);

    expect($response->headers->get('cache-control'))
        ->toContain('private')
        ->toContain('no-store');
}

function crearEgresoDescargaPrivada(array $overrides = []): Egreso
{
    Storage::disk('local')->put('public/comprobantes_egresos/qa.pdf', "%PDF-1.4\n%%EOF\n");

    return Egreso::create(array_merge([
        'fecha' => now()->toDateString(),
        'concepto' => 'QA',
        'monto' => 1,
        'beneficiario' => 'QA',
        'comprobante_path' => '/storage/comprobantes_egresos/qa.pdf',
        'estado' => 'pendiente',
    ], $overrides));
}

function crearDocumentoDescargaPrivada(array $overrides = []): Documento
{
    Storage::disk('local')->put('public/documentos_institucionales/qa.pdf', "%PDF-1.4\n%%EOF\n");

    return Documento::create(array_merge([
        'titulo' => 'QA',
        'tipo' => 'acta',
        'fecha' => now()->toDateString(),
        'gestion' => 2050,
        'archivo_path' => '/storage/documentos_institucionales/qa.pdf',
        'publicado' => true,
        'es_reservado' => false,
        'cargos_habilitados' => null,
    ], $overrides));
}

it('permite descargar el respaldo al dueño, a Secretaría General y a Presidente', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente);

    foreach ([
        ['docente_afiliado', $docente],
        ['secretario_general', null],
        ['presidente', null],
    ] as [$cargo, $docenteAsociado]) {
        AuthorizationTestHelper::authenticate($cargo, $docenteAsociado);

        assertDescargaInlinePrivada(
            $this->get("/api/tramites/{$tramite->id}/respaldo"),
            'respaldo-'.$tramite->numero_seguimiento.'.pdf'
        );
    }
});

it('permite descargar la resolución al dueño, a Secretaría General y a Presidente', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente);

    foreach ([
        ['docente_afiliado', $docente],
        ['secretario_general', null],
        ['presidente', null],
    ] as [$cargo, $docenteAsociado]) {
        AuthorizationTestHelper::authenticate($cargo, $docenteAsociado);

        assertDescargaInlinePrivada(
            $this->get("/api/tramites/{$tramite->id}/resolucion"),
            'resolucion-'.$tramite->numero_seguimiento.'.pdf'
        );
    }
});

it('deniega los archivos del trámite a otro docente y a Hacienda', function (string $archivo): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente);
    $otroDocente = AuthorizationTestHelper::docente();

    AuthorizationTestHelper::authenticate('docente_afiliado', $otroDocente);
    $this->get("/api/tramites/{$tramite->id}/{$archivo}")->assertForbidden();

    AuthorizationTestHelper::authenticate('secretario_hacienda');
    $this->get("/api/tramites/{$tramite->id}/{$archivo}")->assertForbidden();
})->with(['respaldo', 'resolucion']);

it('devuelve 404 si el trámite no tiene archivo de respaldo asociado', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente, ['archivo_respaldo' => '']);
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente);

    $this->getJson("/api/tramites/{$tramite->id}/respaldo")
        ->assertNotFound()
        ->assertJsonPath('message', 'El trámite no tiene un archivo de respaldo asociado.');
});

it('devuelve 404 en un reclamo sin archivo de resolución', function (): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente, [
        'tipo' => 'reclamo_daf',
        'archivo_resolucion' => null,
    ]);
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente);

    $this->getJson("/api/tramites/{$tramite->id}/resolucion")
        ->assertNotFound()
        ->assertJsonPath('message', 'El trámite no tiene una resolución adjunta.');
});

it('devuelve 404 si el archivo del trámite no existe en el disco', function (string $archivo, string $ruta): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente);
    Storage::disk('local')->delete($ruta);
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente);

    $mensaje = $archivo === 'respaldo'
        ? 'El archivo de respaldo no se encuentra disponible en el servidor.'
        : 'El archivo de resolución no se encuentra disponible en el servidor.';

    $this->getJson("/api/tramites/{$tramite->id}/{$archivo}")
        ->assertNotFound()
        ->assertJsonPath('message', $mensaje);
})->with([
    'respaldo' => ['respaldo', 'public/respaldos_tramites/qa.pdf'],
    'resolucion' => ['resolucion', 'public/certificaciones_resueltas/qa.pdf'],
]);

it('devuelve 404 ante rutas manipuladas o carpetas no permitidas', function (string $archivoRespaldo): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente, ['archivo_respaldo' => $archivoRespaldo]);
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente);

    $this->getJson("/api/tramites/{$tramite->id}/respaldo")->assertNotFound();
})->with([
    '/storage/respaldos_tramites/../qa.pdf',
    '/storage/respaldos_tramites/%2e%2e%2fqa.pdf',
    '/storage/respaldos_tramites/%2e%2e',
    '/storage/respaldos_tramites/.env',
    '/etc/passwd',
    '/storage/comprobantes_egresos/qa.pdf',
    '/storage/respaldos_tramites/subdirectorio/qa.pdf',
    'C:\\Windows\\win.ini',
]);

it('exige autenticación para descargar los archivos del trámite', function (string $archivo): void {
    $docente = AuthorizationTestHelper::docente();
    $tramite = crearTramiteDescargaPrivada($docente);

    $this->getJson("/api/tramites/{$tramite->id}/{$archivo}")->assertUnauthorized();
})->with(['respaldo', 'resolucion']);

it('permite descargar el comprobante de egreso a Presidente, Secretaría General y Hacienda', function (): void {
    $egreso = crearEgresoDescargaPrivada();

    foreach (['presidente', 'secretario_general', 'secretario_hacienda'] as $cargo) {
        AuthorizationTestHelper::authenticate($cargo);

        assertDescargaInlinePrivada(
            $this->get("/api/finanzas/egresos/{$egreso->id}/comprobante"),
            'comprobante-egreso-'.$egreso->id.'.pdf'
        );
    }
});

it('deniega el comprobante de egreso a Docente Afiliado', function (): void {
    $egreso = crearEgresoDescargaPrivada();
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $this->get("/api/finanzas/egresos/{$egreso->id}/comprobante")->assertForbidden();
});

it('devuelve 404 si el egreso no tiene comprobante adjunto', function (): void {
    $egreso = crearEgresoDescargaPrivada(['comprobante_path' => '']);
    AuthorizationTestHelper::authenticate('presidente');

    $this->getJson("/api/finanzas/egresos/{$egreso->id}/comprobante")
        ->assertNotFound()
        ->assertJsonPath('message', 'El egreso no tiene un comprobante adjunto.');
});

it('devuelve 404 si el comprobante de egreso no existe en el disco', function (): void {
    $egreso = crearEgresoDescargaPrivada();
    Storage::disk('local')->delete('public/comprobantes_egresos/qa.pdf');
    AuthorizationTestHelper::authenticate('presidente');

    $this->getJson("/api/finanzas/egresos/{$egreso->id}/comprobante")
        ->assertNotFound()
        ->assertJsonPath('message', 'El comprobante de egreso no se encuentra disponible en el servidor.');
});

it('devuelve 404 ante rutas manipuladas del comprobante de egreso', function (string $ruta): void {
    $egreso = crearEgresoDescargaPrivada(['comprobante_path' => $ruta]);
    AuthorizationTestHelper::authenticate('presidente');

    $this->getJson("/api/finanzas/egresos/{$egreso->id}/comprobante")->assertNotFound();
})->with([
    '/storage/comprobantes_egresos/../qa.pdf',
    '/storage/comprobantes_egresos/%2e%2e%2fqa.pdf',
    '/storage/comprobantes_egresos/%2e%2e',
    '/storage/comprobantes_egresos/.env',
    '/etc/passwd',
    '/storage/documentos_institucionales/qa.pdf',
    '/storage/comprobantes_egresos/subdirectorio/qa.pdf',
    'C:\\Windows\\win.ini',
]);

it('exige autenticación para descargar el comprobante de egreso', function (): void {
    $egreso = crearEgresoDescargaPrivada();

    $this->getJson("/api/finanzas/egresos/{$egreso->id}/comprobante")->assertUnauthorized();
});

it('permite descargar un documento público y publicado a los cuatro cargos', function (): void {
    $documento = crearDocumentoDescargaPrivada();

    foreach (['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado'] as $cargo) {
        AuthorizationTestHelper::authenticate($cargo);

        assertDescargaInlinePrivada(
            $this->get("/api/documentos/{$documento->id}/archivo"),
            'documento-'.$documento->id.'.pdf'
        );
    }
});

it('deniega un documento reservado a Docente Afiliado', function (): void {
    $documento = crearDocumentoDescargaPrivada([
        'es_reservado' => true,
        'cargos_habilitados' => ['secretario_general'],
    ]);
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $this->get("/api/documentos/{$documento->id}/archivo")->assertForbidden();
});

it('deniega un documento reservado a Hacienda si no está habilitada', function (): void {
    $documento = crearDocumentoDescargaPrivada([
        'es_reservado' => true,
        'cargos_habilitados' => ['secretario_general'],
    ]);
    AuthorizationTestHelper::authenticate('secretario_hacienda');

    $this->get("/api/documentos/{$documento->id}/archivo")->assertForbidden();
});

it('permite un documento reservado al cargo habilitado', function (string $cargo, array $cargosHabilitados): void {
    $documento = crearDocumentoDescargaPrivada([
        'es_reservado' => true,
        'cargos_habilitados' => $cargosHabilitados,
    ]);
    AuthorizationTestHelper::authenticate($cargo);

    assertDescargaInlinePrivada(
        $this->get("/api/documentos/{$documento->id}/archivo"),
        'documento-'.$documento->id.'.pdf'
    );
})->with([
    ['secretario_general', ['secretario_general']],
    ['secretario_hacienda', ['secretario_hacienda']],
]);

it('permite a Presidente descargar un documento reservado sin cargos habilitados', function (): void {
    $documento = crearDocumentoDescargaPrivada([
        'es_reservado' => true,
        'cargos_habilitados' => [],
    ]);
    AuthorizationTestHelper::authenticate('presidente');

    assertDescargaInlinePrivada(
        $this->get("/api/documentos/{$documento->id}/archivo"),
        'documento-'.$documento->id.'.pdf'
    );
});

it('deniega a Docente un documento no publicado', function (): void {
    $documento = crearDocumentoDescargaPrivada(['publicado' => false]);
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $this->get("/api/documentos/{$documento->id}/archivo")->assertForbidden();
});

it('permite a Presidencia y Secretarías un documento no publicado y no reservado', function (string $cargo): void {
    $documento = crearDocumentoDescargaPrivada(['publicado' => false]);
    AuthorizationTestHelper::authenticate($cargo);

    assertDescargaInlinePrivada(
        $this->get("/api/documentos/{$documento->id}/archivo"),
        'documento-'.$documento->id.'.pdf'
    );
})->with(['presidente', 'secretario_general', 'secretario_hacienda']);

it('devuelve 404 si el documento no tiene archivo asociado', function (): void {
    $documento = crearDocumentoDescargaPrivada(['archivo_path' => '']);
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $this->getJson("/api/documentos/{$documento->id}/archivo")
        ->assertNotFound()
        ->assertJsonPath('message', 'El documento no tiene un archivo asociado.');
});

it('devuelve 404 si el archivo del documento no existe en el disco', function (): void {
    $documento = crearDocumentoDescargaPrivada();
    Storage::disk('local')->delete('public/documentos_institucionales/qa.pdf');
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $this->getJson("/api/documentos/{$documento->id}/archivo")
        ->assertNotFound()
        ->assertJsonPath('message', 'El archivo del documento no se encuentra disponible en el servidor.');
});

it('devuelve 404 ante rutas manipuladas del documento', function (string $ruta): void {
    $documento = crearDocumentoDescargaPrivada(['archivo_path' => $ruta]);
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $this->getJson("/api/documentos/{$documento->id}/archivo")->assertNotFound();
})->with([
    '/storage/documentos_institucionales/../qa.pdf',
    '/storage/documentos_institucionales/%2e%2e%2fqa.pdf',
    '/storage/documentos_institucionales/%2e%2e',
    '/storage/documentos_institucionales/.env',
    '/etc/passwd',
    '/storage/comprobantes_egresos/qa.pdf',
    '/storage/documentos_institucionales/subdirectorio/qa.pdf',
    'C:\\Windows\\win.ini',
]);

it('exige autenticación para descargar el documento', function (): void {
    $documento = crearDocumentoDescargaPrivada();

    $this->getJson("/api/documentos/{$documento->id}/archivo")->assertUnauthorized();
});

it('mantiene paridad entre listado y descarga de documentos por cargo', function (string $cargo): void {
    $documentos = [
        crearDocumentoDescargaPrivada(['titulo' => 'Público publicado']),
        crearDocumentoDescargaPrivada(['titulo' => 'Público no publicado', 'publicado' => false]),
        crearDocumentoDescargaPrivada([
            'titulo' => 'Reservado habilitado SG',
            'es_reservado' => true,
            'cargos_habilitados' => ['secretario_general'],
        ]),
        crearDocumentoDescargaPrivada([
            'titulo' => 'Reservado habilitado Hacienda',
            'es_reservado' => true,
            'cargos_habilitados' => ['secretario_hacienda'],
        ]),
        crearDocumentoDescargaPrivada([
            'titulo' => 'Reservado sin habilitar',
            'es_reservado' => true,
            'cargos_habilitados' => [],
        ]),
    ];

    AuthorizationTestHelper::authenticate($cargo);

    $visibles = collect($this->getJson('/api/documentos')->assertOk()->json())
        ->pluck('id')
        ->all();

    foreach ($documentos as $documento) {
        $response = $this->get("/api/documentos/{$documento->id}/archivo");

        if (in_array($documento->id, $visibles, true)) {
            $response->assertOk();
        } else {
            $response->assertForbidden();
        }
    }
})->with(['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado']);
