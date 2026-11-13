<?php

use App\Models\Tramite;
use Illuminate\Http\UploadedFile;
use Tests\Support\AuthorizationTestHelper;

it('registra un reclamo con meses_reclamados multipart como array y conserva sus meses', function (): void {
    $docente = AuthorizationTestHelper::docente();
    AuthorizationTestHelper::authenticate('docente_afiliado', $docente);

    $response = $this->post('/api/tramites/reclamo', [
        'motivo' => 'Solicito revisar el descuento de aporte de los meses indicados.',
        'meses_reclamados' => [
            ['mes' => 3, 'gestion' => 2026],
            ['mes' => 4, 'gestion' => 2026],
        ],
        'archivo_respaldo' => UploadedFile::fake()->create('respaldo.pdf', 12, 'application/pdf'),
    ], ['Accept' => 'application/json']);

    $response->assertCreated();

    $tramite = Tramite::findOrFail($response->json('tramite.id'));

    expect($tramite->meses_reclamados)->toBe([
        ['mes' => 3, 'gestion' => 2026],
        ['mes' => 4, 'gestion' => 2026],
    ]);
});
