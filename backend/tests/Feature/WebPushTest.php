<?php

use App\Models\Aviso;
use App\Models\Docente;
use App\Models\NotificacionPortal;
use App\Models\PushSubscription;
use App\Services\WebPushService;
use Tests\Support\AuthorizationTestHelper;

it('permite suscribir, consultar y eliminar dispositivos Web Push sin exponer claves privadas', function (): void {
    config([
        'webpush.vapid.subject' => 'mailto:qa@aupfich.test',
        'webpush.vapid.public_key' => 'BPUBLICKEYEXAMPLE1234567890123456789012345678901234567890123456789012345678901234567890',
        'webpush.vapid.private_key' => 'PRIVATEKEYEXAMPLE12345678901234567890123456',
    ]);

    $docente = AuthorizationTestHelper::docente();
    $user = AuthorizationTestHelper::authenticate('docente_afiliado', $docente);

    $this->postJson('/api/push/subscriptions', [
        'endpoint' => 'https://fcm.googleapis.com/fcm/send/abc-123',
        'keys' => [
            'p256dh' => str_repeat('A', 65),
            'auth' => str_repeat('B', 22),
        ],
        'content_encoding' => 'aes128gcm',
        'dispositivo_tipo' => 'mobile',
        'dispositivo_nombre' => 'Chrome en Android',
    ])->assertCreated();

    $config = $this->getJson('/api/push/config')
        ->assertOk()
        ->assertJsonPath('enabled', true)
        ->assertJsonPath('dispositivos_count', 1)
        ->assertJsonMissingPath('dispositivos.0.public_key')
        ->assertJsonMissingPath('dispositivos.0.auth_token');

    expect($config->json('dispositivos.0.dispositivo_nombre'))->toBe('Chrome en Android');

    $this->deleteJson('/api/push/subscriptions', [
        'endpoint' => 'https://fcm.googleapis.com/fcm/send/abc-123',
    ])->assertOk()->assertJsonPath('deleted', 1);

    expect(PushSubscription::where('user_id', $user->id)->count())->toBe(0);
});

it('rechaza endpoints HTTP no seguros o locales para evitar SSRF', function (): void {
    AuthorizationTestHelper::authenticate('docente_afiliado', AuthorizationTestHelper::docente());

    $this->postJson('/api/push/subscriptions', [
        'endpoint' => 'http://localhost:8080/push',
        'keys' => [
            'p256dh' => str_repeat('A', 65),
            'auth' => str_repeat('B', 22),
        ],
    ])->assertUnprocessable();

    $this->postJson('/api/push/subscriptions', [
        'endpoint' => 'https://127.0.0.1/push',
        'keys' => [
            'p256dh' => str_repeat('A', 65),
            'auth' => str_repeat('B', 22),
        ],
    ])->assertUnprocessable();

    $this->postJson('/api/push/subscriptions', [
        'endpoint' => 'https://rebind.attacker.example/push',
        'keys' => [
            'p256dh' => str_repeat('A', 65),
            'auth' => str_repeat('B', 22),
        ],
    ])->assertUnprocessable();
});

it('genera claves VAPID válidas y crea notificaciones al aprobar aviso y registrar aporte', function (): void {
    $keys = WebPushService::generateVapidKeys();
    expect(strlen($keys['publicKey']))->toBeGreaterThan(80)
        ->and(strlen($keys['privateKey']))->toBeGreaterThan(40);

    $docente = Docente::create([
        'nombres' => 'Lucia',
        'apellidos' => 'Vargas',
        'ci' => '6001122',
        'codigo_docente' => '7001',
        'estado' => 'activo',
    ]);
    $userDocente = AuthorizationTestHelper::user('docente_afiliado', $docente);

    AuthorizationTestHelper::authenticate('presidente');
    $aviso = Aviso::create([
        'tipo' => 'comunicado',
        'titulo' => 'Asamblea Extraordinaria',
        'contenido' => 'Asistencia obligatoria en auditorio FICH.',
        'estado' => 'pendiente_aprobacion',
    ]);

    $this->postJson("/api/avisos/{$aviso->id}/aprobar")->assertOk();

    expect(NotificacionPortal::where('user_id', $userDocente->id)
        ->where('enlace', '/calendario')
        ->exists())->toBeTrue();

    AuthorizationTestHelper::authenticate('secretario_hacienda');
    $this->postJson('/api/finanzas/aporte-docente', [
        'mes' => now()->month,
        'gestion' => now()->year,
        'monto_docentes' => 500.00,
    ])->assertOk();

    expect(NotificacionPortal::where('user_id', $userDocente->id)
        ->where('enlace', '/mis-aportes')
        ->exists())->toBeTrue();
});
