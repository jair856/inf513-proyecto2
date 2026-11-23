<?php

use App\Models\Aviso;
use App\Models\NotificacionPortal;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Tests\Support\AuthorizationTestHelper;

it('rechaza degradar al único Presidente activo con 422', function (): void {
    $presidente = AuthorizationTestHelper::authenticate('presidente');

    $this->putJson("/api/usuarios/{$presidente->id}/cargo", ['cargo' => 'secretario_general'])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'No se puede degradar al único Presidente activo.');
});

it('rechaza asignar Docente Afiliado sin docente_id con 422', function (): void {
    $presidente = AuthorizationTestHelper::authenticate('presidente');
    $cuenta = AuthorizationTestHelper::user('secretario_general');

    $this->putJson("/api/usuarios/{$cuenta->id}/cargo", ['cargo' => 'docente_afiliado'])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'No se puede asignar el cargo Docente Afiliado: la cuenta no tiene un registro de docente asociado.');
});

it('filtra para Hacienda el listado de avisos a solo publicados', function (): void {
    $hacienda = AuthorizationTestHelper::authenticate('secretario_hacienda');
    $publicado = Aviso::create(['tipo' => 'comunicado', 'titulo' => 'Visible QA', 'contenido' => 'Visible', 'estado' => 'publicado']);
    $borrador = Aviso::create(['tipo' => 'comunicado', 'titulo' => 'Oculto QA', 'contenido' => 'Oculto', 'estado' => 'borrador']);

    $response = $this->getJson('/api/avisos')->assertOk();
    $ids = collect($response->json())->pluck('id')->all();

    expect($ids)->toContain($publicado->id)->not->toContain($borrador->id);
});

it('revoca el token del usuario cuyo cargo fue cambiado', function (): void {
    $presidente = AuthorizationTestHelper::user('presidente');
    $titularAnterior = AuthorizationTestHelper::user('secretario_general');
    $presidenteToken = $presidente->createToken('qa-presidente', ['cargo:presidente'])->plainTextToken;
    $tokenRevocado = $titularAnterior->createToken('qa-titular', ['cargo:secretario_general'])->plainTextToken;

    $this->withToken($presidenteToken)
        ->putJson("/api/usuarios/{$titularAnterior->id}/cargo", ['cargo' => 'secretario_hacienda'])
        ->assertOk();

    Auth::forgetGuards();
    $this->withToken($tokenRevocado)->getJson('/api/auth/me')->assertUnauthorized();
});

it('deniega marcar una notificación ajena con 403', function (): void {
    $propietario = AuthorizationTestHelper::user('docente_afiliado');
    $notificacion = NotificacionPortal::create([
        'user_id' => $propietario->id,
        'titulo' => 'QA',
        'mensaje' => 'Notificación de prueba',
        'leido' => false,
    ]);
    AuthorizationTestHelper::authenticate('presidente');

    $this->postJson("/api/notificaciones/{$notificacion->id}/leer")->assertForbidden();
});

it('no expone ci, password ni remember_token en login, me, usuarios ni docentes', function (): void {
    $cuenta = AuthorizationTestHelper::user('presidente');
    $login = $this->postJson('/api/auth/login', [
        'email' => $cuenta->email,
        'cargo' => 'presidente',
        'password' => 'Test-password-123',
    ])->assertOk();
    $token = $login->json('token');

    $responses = [
        $login->json(),
        $this->withToken($token)->getJson('/api/auth/me')->assertOk()->json(),
        $this->getJson('/api/usuarios')->assertOk()->json(),
        $this->getJson('/api/docentes')->assertOk()->json(),
    ];

    $keys = [];
    $collectKeys = function (mixed $value) use (&$collectKeys, &$keys): void {
        if (!is_array($value)) {
            return;
        }
        foreach ($value as $key => $item) {
            if (is_string($key)) {
                $keys[] = strtolower($key);
            }
            $collectKeys($item);
        }
    };
    foreach ($responses as $response) {
        $collectKeys($response);
    }

    expect($keys)->not->toContain('ci', 'password', 'remember_token');
});

it('rechaza desactivar al único Presidente activo desde el padrón con 422', function (): void {
    $docentePresidente = AuthorizationTestHelper::docente();
    $presidente = AuthorizationTestHelper::user('presidente', $docentePresidente);
    AuthorizationTestHelper::authenticate('secretario_general');

    $this->postJson("/api/docentes/{$docentePresidente->id}/cambiar-estado", [
        'nuevo_estado' => 'inactivo',
        'motivo' => 'Intento de inactivación de prueba',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'No se puede desactivar al único Presidente activo.');
});
