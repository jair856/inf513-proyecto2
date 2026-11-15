<?php

use App\Models\Docente;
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
