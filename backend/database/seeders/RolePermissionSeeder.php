<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public const GUARD_NAME = 'web';

    /**
     * Matriz normativa cargo × permiso (fuente: docs/MATRIZ_ACCESO.md).
     *
     * @var array<string, list<string>>
     */
    public const MATRIZ = [
        'presidente' => [
            'usuarios.ver',
            'usuarios.crear',
            'usuarios.cambiar-cargo',
            'usuarios.activar',
            'docentes.ver',
            'docentes.ver-historial',
            'finanzas.ver-transparencia',
            'finanzas.ver-saldo',
            'egresos.ver',
            'egresos.autorizar',
            'egresos.rechazar',
            'documentos.ver',
            'documentos.ver-reservados',
            'documentos.crear',
            'documentos.cambiar-reservado',
            'avisos.ver',
            'avisos.aprobar',
            'avisos.devolver',
            'buzon.ver-todos',
            'buzon.atender',
            'estadisticas.ver',
            'auditoria.ver',
        ],
        'secretario_general' => [
            'docentes.ver',
            'docentes.crear',
            'docentes.editar',
            'docentes.cambiar-estado',
            'docentes.ver-historial',
            'finanzas.ver-transparencia',
            'finanzas.ver-saldo',
            'egresos.ver',
            'egresos.crear',
            'documentos.ver',
            'documentos.crear',
            'documentos.cambiar-reservado',
            'avisos.ver',
            'avisos.crear',
            'avisos.editar',
            'buzon.ver-todos',
            'buzon.atender',
            'estadisticas.ver',
        ],
        'secretario_hacienda' => [
            'docentes.ver',
            'aportes.ver',
            'aportes.registrar',
            'finanzas.cerrar-mes',
            'finanzas.ver-transparencia',
            'finanzas.ver-saldo',
            'egresos.ver',
            'egresos.crear',
            'egresos.ejecutar',
            'documentos.ver',
            'documentos.crear',
            'documentos.cambiar-reservado',
            'avisos.ver',
            'buzon.ver-todos',
            'buzon.atender',
            'estadisticas.ver',
        ],
        'docente_afiliado' => [
            'finanzas.ver-transparencia',
            'documentos.ver',
            'avisos.ver',
            'buzon.enviar',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $todosLosPermisos = array_values(array_unique(array_merge(...array_values(self::MATRIZ))));

        foreach ($todosLosPermisos as $permiso) {
            Permission::findOrCreate($permiso, self::GUARD_NAME);
        }

        foreach (self::MATRIZ as $cargo => $permisos) {
            $rol = Role::findOrCreate($cargo, self::GUARD_NAME);
            $rol->syncPermissions($permisos);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        User::query()->each(function (User $user): void {
            $user->sincronizarRolesPorCargo();
        });
    }
}
