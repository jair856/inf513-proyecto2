<?php

namespace App\Services;

use App\Models\PushSubscription;
use App\Models\User;
use Base64Url\Base64Url;
use Composer\CaBundle\CaBundle;
use GuzzleHttp\Client;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    public static function publicKey(): ?string
    {
        $key = config('webpush.vapid.public_key');

        return is_string($key) && trim($key) !== '' ? trim($key) : null;
    }

    public static function isConfigured(): bool
    {
        $publicKey = config('webpush.vapid.public_key');
        $privateKey = config('webpush.vapid.private_key');
        $subject = config('webpush.vapid.subject');

        return is_string($publicKey) && trim($publicKey) !== ''
            && is_string($privateKey) && trim($privateKey) !== ''
            && is_string($subject) && trim($subject) !== '';
    }

    /**
     * Genera un par de claves VAPID EC P-256 compatible con Windows, Linux y macOS.
     *
     * @return array{publicKey: string, privateKey: string}
     */
    public static function generateVapidKeys(): array
    {
        try {
            $generated = VAPID::createVapidKeys();

            return [
                'publicKey' => (string) ($generated['publicKey'] ?? ''),
                'privateKey' => (string) ($generated['privateKey'] ?? ''),
            ];
        } catch (\Throwable) {
            $configArgs = [
                'curve_name' => 'prime256v1',
                'private_key_type' => OPENSSL_KEYTYPE_EC,
            ];

            $opensslCnf = self::resolveOpenSslConfigPath();
            if ($opensslCnf !== null) {
                $configArgs['config'] = $opensslCnf;
            }

            $key = openssl_pkey_new($configArgs);
            if ($key === false) {
                throw new \RuntimeException('No se pudo generar la clave EC P-256 mediante OpenSSL.');
            }

            $details = openssl_pkey_get_details($key);
            if (! is_array($details) || ! isset($details['ec']['x'], $details['ec']['y'], $details['ec']['d'])) {
                throw new \RuntimeException('OpenSSL no devolvió las coordenadas esperadas para la clave VAPID.');
            }

            $x = str_pad((string) $details['ec']['x'], 32, "\0", STR_PAD_LEFT);
            $y = str_pad((string) $details['ec']['y'], 32, "\0", STR_PAD_LEFT);
            $d = str_pad((string) $details['ec']['d'], 32, "\0", STR_PAD_LEFT);

            $keys = [
                'publicKey' => Base64Url::encode("\x04".$x.$y),
                'privateKey' => Base64Url::encode($d),
            ];

            VAPID::validate([
                'subject' => (string) config('webpush.vapid.subject', 'mailto:directiva@aupfich.org'),
                'publicKey' => $keys['publicKey'],
                'privateKey' => $keys['privateKey'],
            ]);

            return $keys;
        }
    }

    /**
     * Registra o actualiza la suscripción Web Push de un dispositivo para el usuario activo.
     * Si el mismo navegador cambia de cuenta, el endpoint pasa al usuario actual.
     *
     * @param  array<string, mixed>  $validated
     */
    public static function upsertSubscription(User $user, array $validated): PushSubscription
    {
        $endpoint = trim((string) $validated['endpoint']);
        $endpointHash = hash('sha256', $endpoint);

        return PushSubscription::updateOrCreate(
            ['endpoint_hash' => $endpointHash],
            [
                'user_id' => $user->id,
                'endpoint' => $endpoint,
                'public_key' => (string) data_get($validated, 'keys.p256dh'),
                'auth_token' => (string) data_get($validated, 'keys.auth'),
                'content_encoding' => (string) ($validated['content_encoding'] ?? 'aes128gcm'),
                'dispositivo_tipo' => $validated['dispositivo_tipo'] ?? null,
                'dispositivo_nombre' => $validated['dispositivo_nombre'] ?? null,
            ]
        );
    }

    /**
     * Elimina la suscripción del dispositivo actual perteneciente al usuario.
     */
    public static function deleteForUserEndpoint(User $user, string $endpoint): int
    {
        return PushSubscription::query()
            ->where('user_id', $user->id)
            ->where('endpoint_hash', hash('sha256', trim($endpoint)))
            ->delete();
    }

    /**
     * Revoca todas las suscripciones push de un usuario (por desactivación o bloqueo de cuenta).
     */
    public static function revokeForUser(User $user): void
    {
        try {
            $user->pushSubscriptions()->delete();
        } catch (QueryException) {
            // Si la migración aún no se ejecutó en el entorno local, no interrumpir la desactivación.
        }
    }

    /**
     * Programa el envío Web Push después de confirmar la respuesta HTTP y las transacciones DB.
     *
     * @param  iterable<int, int|string>  $userIds
     * @param  array<string, mixed>  $payload
     */
    public static function enqueueForUsers(iterable $userIds, array $payload): void
    {
        $ids = self::normalizeUserIds($userIds);

        if ($ids === [] || ! self::isConfigured()) {
            return;
        }

        if (app()->environment('testing') && ! config('webpush.send_in_testing', false)) {
            return;
        }

        $sanitized = self::sanitizePayload($payload);

        defer(static function () use ($ids, $sanitized): void {
            self::sendToUsers($ids, $sanitized);
        });
    }

    /**
     * Envía una notificación Web Push de prueba de manera síncrona al usuario autenticado.
     *
     * @return array{total: int, sent: int, failed: int, expired: int}
     */
    public static function sendTestNotification(User $user, ?string $onlyEndpoint = null): array
    {
        return self::sendToUsers([$user->id], [
            'title' => 'Notificaciones activas en AUPFICH',
            'body' => 'Este dispositivo recibirá avisos oficiales, respuestas del buzón y actualizaciones de aportes.',
            'url' => '/calendario',
            'tag' => 'aupfich-test-'.$user->id,
        ], $onlyEndpoint, false);
    }

    /**
     * Envía notificaciones Web Push en lote a las suscripciones activas de los usuarios indicados.
     *
     * @param  iterable<int, int|string>  $userIds
     * @param  array<string, mixed>  $payload
     * @return array{total: int, sent: int, failed: int, expired: int}
     */
    public static function sendToUsers(iterable $userIds, array $payload, ?string $onlyEndpoint = null, bool $requireActiveUser = true): array
    {
        $summary = ['total' => 0, 'sent' => 0, 'failed' => 0, 'expired' => 0];
        $ids = self::normalizeUserIds($userIds);

        if ($ids === [] || ! self::isConfigured()) {
            return $summary;
        }

        try {
            $query = PushSubscription::query()
                ->whereIn('user_id', $ids);

            if ($requireActiveUser) {
                $query->whereHas('user', fn ($q) => $q->where('is_active', true));
            }

            if ($onlyEndpoint !== null && trim($onlyEndpoint) !== '') {
                $query->where('endpoint_hash', hash('sha256', trim($onlyEndpoint)));
            }

            $subscriptions = $query->get();

            if ($subscriptions->isEmpty()) {
                return $summary;
            }

            $summary['total'] = $subscriptions->count();

            if (app()->environment('testing') && ! config('webpush.send_in_testing', false)) {
                $summary['sent'] = $summary['total'];

                return $summary;
            }

            $webPush = new WebPush(
                [
                    'VAPID' => [
                        'subject' => (string) config('webpush.vapid.subject'),
                        'publicKey' => (string) config('webpush.vapid.public_key'),
                        'privateKey' => (string) config('webpush.vapid.private_key'),
                    ],
                ],
                [
                    'TTL' => (int) config('webpush.ttl', 86400),
                    'urgency' => (string) config('webpush.urgency', 'normal'),
                ],
                self::createHttpClient()
            );
            $webPush->setReuseVAPIDHeaders(true);

            $encodedPayload = json_encode(
                self::sanitizePayload($payload),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            );

            $hashToId = [];
            foreach ($subscriptions as $sub) {
                $hashToId[$sub->endpoint] = $sub->id;
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint' => $sub->endpoint,
                        'publicKey' => $sub->public_key,
                        'authToken' => $sub->auth_token,
                        'contentEncoding' => $sub->content_encoding ?: 'aes128gcm',
                    ]),
                    $encodedPayload
                );
            }

            $sentIds = [];
            $expiredHashes = [];

            foreach ($webPush->flush() as $report) {
                $endpoint = $report->getRequest()->getUri()->__toString();

                if ($report->isSuccess()) {
                    $summary['sent']++;
                    if (isset($hashToId[$endpoint])) {
                        $sentIds[] = $hashToId[$endpoint];
                    }

                    continue;
                }

                if ($report->isSubscriptionExpired()) {
                    $summary['expired']++;
                    $expiredHashes[] = hash('sha256', $endpoint);

                    continue;
                }

                $summary['failed']++;
                Log::warning('Error al entregar notificación Web Push', [
                    'status' => $report->getResponse()?->getStatusCode(),
                    'reason' => $report->getReason(),
                ]);
            }

            if ($sentIds !== []) {
                PushSubscription::query()
                    ->whereIn('id', $sentIds)
                    ->update(['ultimo_envio_at' => now()]);
            }

            if ($expiredHashes !== []) {
                PushSubscription::query()
                    ->whereIn('endpoint_hash', $expiredHashes)
                    ->delete();
            }
        } catch (\Throwable $exception) {
            Log::warning('Fallo general en WebPushService::sendToUsers', [
                'message' => $exception->getMessage(),
            ]);
        }

        return $summary;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private static function sanitizePayload(array $payload): array
    {
        $rawUrl = (string) ($payload['url'] ?? '/dashboard');
        $safeUrl = str_starts_with($rawUrl, '/') && ! str_starts_with($rawUrl, '//')
            ? $rawUrl
            : '/dashboard';

        return [
            'title' => Str::limit(trim((string) ($payload['title'] ?? 'AUPFICH')), 110),
            'body' => Str::limit(trim(strip_tags((string) ($payload['body'] ?? ''))), 220),
            'icon' => (string) ($payload['icon'] ?? config('webpush.icon', '/images/logo-aup.png')),
            'badge' => (string) ($payload['badge'] ?? config('webpush.badge', '/images/logo-emblema.png')),
            'url' => $safeUrl,
            'tag' => Str::limit((string) ($payload['tag'] ?? 'aupfich-aviso'), 64, ''),
            'timestamp' => (int) ($payload['timestamp'] ?? now()->getTimestampMs()),
            'requireInteraction' => (bool) ($payload['requireInteraction'] ?? false),
        ];
    }

    /**
     * @param  iterable<int, int|string>  $userIds
     * @return list<int>
     */
    private static function normalizeUserIds(iterable $userIds): array
    {
        $ids = [];
        foreach ($userIds as $id) {
            $intId = (int) $id;
            if ($intId > 0) {
                $ids[$intId] = $intId;
            }
        }

        return array_values($ids);
    }

    private static function createHttpClient(): Client
    {
        $options = [
            'timeout' => (int) config('webpush.timeout', 8),
            'connect_timeout' => (int) config('webpush.connect_timeout', 4),
        ];

        $iniCa = ini_get('curl.cainfo') ?: ini_get('openssl.cafile');
        if ((! $iniCa || ! is_file($iniCa)) && class_exists(CaBundle::class)) {
            $options['verify'] = CaBundle::getSystemCaRootBundlePath();
        }

        return new Client($options);
    }

    private static function resolveOpenSslConfigPath(): ?string
    {
        $candidates = [
            getenv('OPENSSL_CONF') ?: null,
            dirname(PHP_BINARY).DIRECTORY_SEPARATOR.'extras'.DIRECTORY_SEPARATOR.'ssl'.DIRECTORY_SEPARATOR.'openssl.cnf',
            dirname(PHP_BINARY).DIRECTORY_SEPARATOR.'openssl.cnf',
            '/etc/ssl/openssl.cnf',
            '/usr/lib/ssl/openssl.cnf',
        ];

        foreach ($candidates as $path) {
            if (is_string($path) && is_file($path)) {
                return $path;
            }
        }

        return null;
    }
}
