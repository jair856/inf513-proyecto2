<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Ítems normativos del menú dinámico (filtrados en /api/menu por permiso_requerido).
     *
     * @var list<array{etiqueta: string, ruta: string, icono: string, orden: int, permiso_requerido: ?string}>
     */
    public const ITEMS = [
        [
            'etiqueta' => 'Dashboard Estadístico',
            'ruta' => '/dashboard',
            'icono' => 'LayoutDashboard',
            'orden' => 1,
            'permiso_requerido' => 'estadisticas.ver',
        ],
        [
            'etiqueta' => 'Usuarios y Cargos',
            'ruta' => '/usuarios',
            'icono' => 'Shield',
            'orden' => 2,
            'permiso_requerido' => 'usuarios.ver',
        ],
        [
            'etiqueta' => 'Bitácora de Auditoría',
            'ruta' => '/auditoria',
            'icono' => 'FileClock',
            'orden' => 3,
            'permiso_requerido' => 'auditoria.ver',
        ],
        [
            'etiqueta' => 'Padrón de Afiliados',
            'ruta' => '/padron',
            'icono' => 'Users',
            'orden' => 4,
            'permiso_requerido' => 'docentes.ver',
        ],
        [
            'etiqueta' => 'Planilla DAF y Cierre',
            'ruta' => '/finanzas/planilla-daf',
            'icono' => 'Wallet',
            'orden' => 5,
            'permiso_requerido' => 'aportes.ver',
        ],
        [
            'etiqueta' => 'Egresos',
            'ruta' => '/finanzas/egresos',
            'icono' => 'Receipt',
            'orden' => 6,
            'permiso_requerido' => 'egresos.ver',
        ],
        [
            'etiqueta' => 'Transparencia Institucional',
            'ruta' => '/mis-aportes',
            'icono' => 'ShieldCheck',
            'orden' => 7,
            'permiso_requerido' => 'finanzas.ver-transparencia',
        ],
        [
            'etiqueta' => 'Gestión Documental',
            'ruta' => '/documentos',
            'icono' => 'FolderOpen',
            'orden' => 8,
            'permiso_requerido' => 'documentos.ver',
        ],
        [
            'etiqueta' => 'Redacción de Avisos',
            'ruta' => '/comunicacion/redaccion',
            'icono' => 'Megaphone',
            'orden' => 9,
            'permiso_requerido' => 'avisos.crear',
        ],
        [
            'etiqueta' => 'Aprobación de Avisos',
            'ruta' => '/comunicacion/pendientes',
            'icono' => 'CheckCircle',
            'orden' => 10,
            'permiso_requerido' => 'avisos.aprobar',
        ],
        [
            'etiqueta' => 'Calendario Institucional',
            'ruta' => '/calendario',
            'icono' => 'Calendar',
            'orden' => 11,
            'permiso_requerido' => 'avisos.ver',
        ],
        [
            'etiqueta' => 'Bandeja del Buzón',
            'ruta' => '/buzon',
            'icono' => 'Inbox',
            'orden' => 12,
            'permiso_requerido' => 'buzon.ver-todos',
        ],
        [
            'etiqueta' => 'Mi Buzón',
            'ruta' => '/mi-buzon',
            'icono' => 'MessageSquare',
            'orden' => 13,
            'permiso_requerido' => 'buzon.enviar',
        ],
    ];

    public function run(): void
    {
        foreach (self::ITEMS as $item) {
            MenuItem::updateOrCreate(
                ['ruta' => $item['ruta']],
                [
                    'etiqueta' => $item['etiqueta'],
                    'icono' => $item['icono'],
                    'orden' => $item['orden'],
                    'padre_id' => null,
                    'permiso_requerido' => $item['permiso_requerido'],
                    'activo' => true,
                ]
            );
        }
    }
}
