<?php

namespace App\Http\Requests;

use App\Models\PushSubscription;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StorePushSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('manage', PushSubscription::class);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'endpoint' => [
                'required',
                'string',
                'max:2000',
                'url:https',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                    if ($host === '' || ! str_contains($host, '.')) {
                        $fail('El endpoint de notificación no es válido.');

                        return;
                    }

                    $hostsPermitidos = [
                        'fcm.googleapis.com',
                        'updates.push.services.mozilla.com',
                    ];
                    $sufijosPermitidos = [
                        '.push.services.mozilla.com',
                        '.notify.windows.com',
                        '.push.apple.com',
                    ];
                    $hostPermitido = in_array($host, $hostsPermitidos, true);
                    foreach ($sufijosPermitidos as $sufijo) {
                        $hostPermitido = $hostPermitido || str_ends_with($host, $sufijo);
                    }

                    if (! $hostPermitido) {
                        $fail('El servicio de notificaciones no está permitido.');

                        return;
                    }

                    if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
                        $fail('El endpoint de notificación no puede apuntar a una red local.');

                        return;
                    }

                    if (filter_var($host, FILTER_VALIDATE_IP) !== false
                        && filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                        $fail('El endpoint de notificación no puede apuntar a una dirección IP privada.');
                    }
                },
            ],
            'keys' => ['required', 'array'],
            'keys.p256dh' => ['required', 'string', 'min:20', 'max:255'],
            'keys.auth' => ['required', 'string', 'min:10', 'max:255'],
            'content_encoding' => ['nullable', 'string', 'in:aesgcm,aes128gcm'],
            'dispositivo_tipo' => ['nullable', 'string', 'in:mobile,desktop,tablet'],
            'dispositivo_nombre' => ['nullable', 'string', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'endpoint.required' => 'El endpoint del navegador es obligatorio.',
            'endpoint.url' => 'El servicio de notificaciones debe usar HTTPS.',
            'keys.required' => 'Faltan las claves de cifrado de la suscripción.',
            'keys.p256dh.required' => 'Falta la clave pública p256dh del dispositivo.',
            'keys.auth.required' => 'Falta el token de autenticación de la suscripción.',
        ];
    }
}
