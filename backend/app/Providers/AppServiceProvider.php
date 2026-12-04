<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $trustedProxies = config('app.trusted_proxies', []);
        if ($trustedProxies !== []) {
            TrustProxies::at($trustedProxies);
        }

        Sanctum::authenticateAccessTokensUsing(function (PersonalAccessToken $accessToken, bool $isValid): bool {
            if (! $isValid) {
                return false;
            }

            $ultimaActividad = $accessToken->last_used_at ?? $accessToken->created_at;

            if ($ultimaActividad === null) {
                return false;
            }

            return ! $ultimaActividad->lt(now()->subMinutes(15));
        });

        RateLimiter::for('login', function (Request $request) {
            $identificador = mb_strtolower(implode('|', array_map(
                fn (string $campo) => trim((string) $request->input($campo)),
                ['email', 'numero_registro', 'registro', 'codigo', 'cargo'],
            )));

            return [
                Limit::perMinute(5)->by('codigo:'.$identificador),
                Limit::perMinute(30)->by('ip:'.$request->ip()),
            ];
        });

        RateLimiter::for('push-test', function (Request $request) {
            $user = $request->user();
            $userId = $user ? $user->getAuthIdentifier() : null;

            return Limit::perMinute(3)->by('push-test:user:'.($userId ?? $request->ip()));
        });

        RateLimiter::for('api-user', function (Request $request) {
            $user = $request->user();
            $key = $user ? 'user:'.$user->getAuthIdentifier() : 'ip:'.$request->ip();

            return Limit::perMinute(180)->by($key);
        });

        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
