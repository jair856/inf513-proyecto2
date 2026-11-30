<?php

namespace App\Console\Commands;

use App\Services\WebPushService;
use Illuminate\Console\Command;

class GenerateVapidKeysCommand extends Command
{
    protected $signature = 'webpush:vapid
                            {--show : Solo mostrar las claves generadas sin modificar .env}
                            {--force : Sobrescribir claves VAPID existentes en .env}';

    protected $description = 'Genera claves VAPID (P-256) para habilitar notificaciones Web Push en móviles y computadoras';

    public function handle(): int
    {
        $keys = WebPushService::generateVapidKeys();

        if ($this->option('show')) {
            $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
            $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);

            return self::SUCCESS;
        }

        $envPath = base_path('.env');
        if (! is_file($envPath)) {
            $this->error('No se encontró el archivo .env en la raíz del proyecto.');

            return self::FAILURE;
        }

        $contents = (string) file_get_contents($envPath);
        $hasKeys = preg_match('/^VAPID_PUBLIC_KEY=\S+/m', $contents) === 1
            && preg_match('/^VAPID_PRIVATE_KEY=\S+/m', $contents) === 1;

        if ($hasKeys && ! $this->option('force')) {
            $this->info('Las claves VAPID ya están configuradas en .env (usa --force para regenerarlas).');

            return self::SUCCESS;
        }

        $contents = $this->upsertEnvVar($contents, 'VAPID_SUBJECT', (string) config('webpush.vapid.subject', 'mailto:directiva@aupfich.org'));
        $contents = $this->upsertEnvVar($contents, 'VAPID_PUBLIC_KEY', $keys['publicKey']);
        $contents = $this->upsertEnvVar($contents, 'VAPID_PRIVATE_KEY', $keys['privateKey']);

        file_put_contents($envPath, $contents);

        $this->info('Claves VAPID generadas y guardadas correctamente en .env.');
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);

        return self::SUCCESS;
    }

    private function upsertEnvVar(string $contents, string $key, string $value): string
    {
        $pattern = '/^'.preg_quote($key, '/').'=.*$/m';
        $line = $key.'='.$value;

        if (preg_match($pattern, $contents) === 1) {
            return (string) preg_replace($pattern, $line, $contents, 1);
        }

        $separator = str_ends_with($contents, "\n") ? '' : PHP_EOL;

        return $contents.$separator.$line.PHP_EOL;
    }
}
