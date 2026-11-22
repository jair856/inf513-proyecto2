<?php

use App\Models\Documento;
use App\Models\Egreso;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\Support\AuthorizationTestHelper;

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

function crearEgresoEjecucionDescargaPrivada(array $overrides = []): Egreso
{
    Storage::disk('local')->put('public/comprobantes_ejecucion_egresos/qa.pdf', "%PDF-1.4\n%%EOF\n");

    return Egreso::create(array_merge([
        'fecha' => now()->toDateString(),
        'concepto' => 'QA',
        'monto' => 1,
        'beneficiario' => 'QA',
        'comprobante_path' => '/storage/comprobantes_egresos/qa.pdf',
        'comprobante_ejecucion_path' => '/storage/comprobantes_ejecucion_egresos/qa.pdf',
        'estado' => 'autorizado',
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

it('permite descargar el comprobante de ejecución a Presidente, Secretaría General y Hacienda', function (): void {
    $egreso = crearEgresoEjecucionDescargaPrivada();

    foreach (['presidente', 'secretario_general', 'secretario_hacienda'] as $cargo) {
        AuthorizationTestHelper::authenticate($cargo);

        assertDescargaInlinePrivada(
            $this->get("/api/finanzas/egresos/{$egreso->id}/comprobante-ejecucion"),
            'comprobante-ejecucion-egreso-'.$egreso->id.'.pdf'
        );
    }
});

it('deniega el comprobante de ejecución a Docente Afiliado', function (): void {
    $egreso = crearEgresoEjecucionDescargaPrivada();
    AuthorizationTestHelper::authenticate('docente_afiliado');

    $this->get("/api/finanzas/egresos/{$egreso->id}/comprobante-ejecucion")->assertForbidden();
});

it('devuelve 404 si el egreso no tiene comprobante de ejecución adjunto', function (): void {
    $egreso = crearEgresoEjecucionDescargaPrivada(['comprobante_ejecucion_path' => '']);
    AuthorizationTestHelper::authenticate('presidente');

    $this->getJson("/api/finanzas/egresos/{$egreso->id}/comprobante-ejecucion")
        ->assertNotFound()
        ->assertJsonPath('message', 'El egreso no tiene un comprobante de ejecución adjunto.');
});

it('devuelve 404 si el comprobante de ejecución no existe en el disco', function (): void {
    $egreso = crearEgresoEjecucionDescargaPrivada();
    Storage::disk('local')->delete('public/comprobantes_ejecucion_egresos/qa.pdf');
    AuthorizationTestHelper::authenticate('presidente');

    $this->getJson("/api/finanzas/egresos/{$egreso->id}/comprobante-ejecucion")
        ->assertNotFound()
        ->assertJsonPath('message', 'El comprobante de ejecución del egreso no se encuentra disponible en el servidor.');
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
