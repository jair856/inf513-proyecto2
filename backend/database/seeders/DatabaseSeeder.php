<?php

namespace Database\Seeders;

use App\Models\Docente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            MenuItemSeeder::class,
        ]);

        $emailsDirectiva = [
            'presidente@aupfich.org',
            'general@aupfich.org',
            'hacienda@aupfich.org',
        ];

        if (User::whereIn('email', $emailsDirectiva)->count() === count($emailsDirectiva)) {
            return;
        }

        // 1. Docentes de la Mesa Directiva Fundacional
        $docenteMendoza = Docente::create([
            'nombres' => 'Carlos',
            'apellidos' => 'Mendoza',
            'ci' => '1234567',
            'codigo_docente' => '10001',
            'carrera' => 'Arquitectura',
            'celular' => '71234567',
            'direccion' => 'Av. San Martín #100',
            'email' => 'presidente@aupfich.org',
            'estado' => 'activo',
        ]);

        $docenteRojas = Docente::create([
            'nombres' => 'María Elena',
            'apellidos' => 'Rojas',
            'ci' => '2345678',
            'codigo_docente' => '10002',
            'carrera' => 'Diseño Integral',
            'celular' => '72345678',
            'direccion' => 'Barrio Sirari #200',
            'email' => 'general@aupfich.org',
            'estado' => 'activo',
        ]);

        $docenteJustiniano = Docente::create([
            'nombres' => 'Roberto',
            'apellidos' => 'Justiniano',
            'ci' => '3456789',
            'codigo_docente' => '10003',
            'carrera' => 'Planificación Territorial',
            'celular' => '73456789',
            'direccion' => 'Av. Bush #300',
            'email' => 'hacienda@aupfich.org',
            'estado' => 'activo',
        ]);

        // 2. Cuentas de Acceso Directivas (Contraseña inicial es su CI)
        User::create([
            'name' => 'Arq. Carlos Mendoza',
            'email' => 'presidente@aupfich.org',
            'ci' => '1234567',
            'password' => Hash::make('1234567'),
            'cargo' => 'presidente',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docenteMendoza->id,
        ]);

        User::create([
            'name' => 'Lic. María Elena Rojas',
            'email' => 'general@aupfich.org',
            'ci' => '2345678',
            'password' => Hash::make('2345678'),
            'cargo' => 'secretario_general',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docenteRojas->id,
        ]);

        User::create([
            'name' => 'Ing. Roberto Justiniano',
            'email' => 'hacienda@aupfich.org',
            'ci' => '3456789',
            'password' => Hash::make('3456789'),
            'cargo' => 'secretario_hacienda',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docenteJustiniano->id,
        ]);

        User::whereIn('email', $emailsDirectiva)->each(function (User $user): void {
            $user->sincronizarRolesPorCargo();
        });

        $this->call(DocentesSeeder::class);
    }
}
