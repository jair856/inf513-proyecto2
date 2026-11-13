<?php

namespace Tests\Support;

use App\Models\Docente;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

final class AuthorizationTestHelper
{
    private static int $sequence = 0;

    public static function user(string $cargo, ?Docente $docente = null, bool $isActive = true): User
    {
        self::$sequence++;

        return User::create([
            'name' => "QA {$cargo} ".self::$sequence,
            'email' => "qa-{$cargo}-".self::$sequence.'@example.test',
            'password' => Hash::make('Test-password-123'),
            'ci' => (string) (7000000 + self::$sequence),
            'cargo' => $cargo,
            'docente_id' => $docente?->id,
            'is_active' => $isActive,
            'must_change_password' => false,
        ]);
    }

    public static function authenticate(string $cargo, ?Docente $docente = null, bool $isActive = true): User
    {
        $user = self::user($cargo, $docente, $isActive);
        Sanctum::actingAs($user, ["cargo:{$cargo}"]);

        return $user;
    }

    public static function docente(array $overrides = []): Docente
    {
        $n = ++self::$sequence;

        return Docente::create(array_merge([
            'nombres' => 'Docente QA',
            'apellidos' => "Prueba {$n}",
            'ci' => (string) (8000000 + $n),
            'codigo_docente' => str_pad((string) $n, 5, '0', STR_PAD_LEFT),
            'carrera' => 'QA',
            'celular' => '70000000',
            'direccion' => 'Dirección de prueba',
            'email' => "qa-docente-{$n}@example.test",
            'estado' => 'activo',
        ], $overrides));
    }
}
