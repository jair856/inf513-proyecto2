<?php

namespace Database\Seeders;

use App\Models\Aporte;
use App\Models\Aviso;
use App\Models\Docente;
use App\Models\Documento;
use App\Models\Egreso;
use App\Models\MesCerrado;
use App\Models\Tramite;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $emailsDirectiva = [
            'presidente@aupfich.org',
            'general@aupfich.org',
            'hacienda@aupfich.org',
        ];

        if (User::whereIn('email', $emailsDirectiva)->count() === count($emailsDirectiva)) {
            return;
        }

        // 1. Docentes de la Directiva y Afiliados Principales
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

        // Usuarios Principales por Cargo (Contraseña es su CI)
        $presidente = User::create([
            'name' => 'Arq. Carlos Mendoza',
            'email' => 'presidente@aupfich.org',
            'ci' => '1234567',
            'password' => Hash::make('1234567'),
            'cargo' => 'presidente',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docenteMendoza->id,
        ]);

        $secGeneral = User::create([
            'name' => 'Lic. María Elena Rojas',
            'email' => 'general@aupfich.org',
            'ci' => '2345678',
            'password' => Hash::make('2345678'),
            'cargo' => 'secretario_general',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docenteRojas->id,
        ]);

        $secHacienda = User::create([
            'name' => 'Ing. Roberto Justiniano',
            'email' => 'hacienda@aupfich.org',
            'ci' => '3456789',
            'password' => Hash::make('3456789'),
            'cargo' => 'secretario_hacienda',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docenteJustiniano->id,
        ]);

        // 2. Docentes Afiliados (Contraseña es su CI)
        $docente1 = Docente::create([
            'nombres' => 'Juan Pablo',
            'apellidos' => 'Vargas Aguilera',
            'ci' => '4589214',
            'codigo_docente' => '10024',
            'carrera' => 'Arquitectura',
            'celular' => '70891234',
            'direccion' => 'Av. Bush, Calle 4 #12',
            'email' => 'docente.aldia@aupfich.org',
            'estado' => 'activo',
        ]);

        $userDocente1 = User::create([
            'name' => $docente1->nombre_completo,
            'email' => $docente1->email,
            'ci' => $docente1->ci,
            'password' => Hash::make($docente1->ci),
            'cargo' => 'docente_afiliado',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docente1->id,
        ]);

        $docente2 = Docente::create([
            'nombres' => 'Ana Gabriela',
            'apellidos' => 'Suárez Montero',
            'ci' => '5896321',
            'codigo_docente' => '10088',
            'carrera' => 'Diseño Integral',
            'celular' => '77014589',
            'direccion' => 'Barrio Sirari, C/ Los Claveles',
            'email' => 'docente.deuda@aupfich.org',
            'estado' => 'activo',
        ]);

        $userDocente2 = User::create([
            'name' => $docente2->nombre_completo,
            'email' => $docente2->email,
            'ci' => $docente2->ci,
            'password' => Hash::make($docente2->ci),
            'cargo' => 'docente_afiliado',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docente2->id,
        ]);

        $docente3 = Docente::create([
            'nombres' => 'Fernando',
            'apellidos' => 'Rivero Paz',
            'ci' => '3214569',
            'codigo_docente' => '20045',
            'carrera' => 'Planificación Territorial',
            'celular' => '71023456',
            'direccion' => 'Av. San Martín #450',
            'email' => 'fernando.rivero@uagrm.edu.bo',
            'estado' => 'activo',
        ]);

        User::create([
            'name' => $docente3->nombre_completo,
            'email' => $docente3->email,
            'ci' => $docente3->ci,
            'password' => Hash::make($docente3->ci),
            'cargo' => 'docente_afiliado',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docente3->id,
        ]);

        $docenteJair = Docente::create([
            'nombres' => 'Jair',
            'apellidos' => 'Rojas Anzoategui',
            'ci' => '9723995',
            'codigo_docente' => '22107',
            'carrera' => 'Ingeniería',
            'celular' => '71122334',
            'direccion' => 'Facultad Integral del Chaco',
            'email' => 'jairrojas225@gmail.com',
            'estado' => 'activo',
        ]);

        User::create([
            'name' => 'Jair Rojas Anzoategui',
            'email' => 'jairrojas225@gmail.com',
            'ci' => '9723995',
            'password' => Hash::make('9723995'),
            'cargo' => 'docente_afiliado',
            'must_change_password' => false,
            'is_active' => true,
            'docente_id' => $docenteJair->id,
        ]);

        // 3. Meses Cerrados y Aportes (FIN-D1, FIN-D2)
        $gestion = 2026;

        // Mes 1 y Mes 2 cerrados
        for ($m = 1; $m <= 2; $m++) {
            Aporte::create([
                'docente_id' => $docente1->id,
                'mes' => $m,
                'gestion' => $gestion,
                'monto' => 100.00,
                'estado' => 'conciliado',
                'digitado_por' => $secHacienda->id,
                'fecha_digitacion' => now()->subMonths(3 - $m),
            ]);

            Aporte::create([
                'docente_id' => $docente3->id,
                'mes' => $m,
                'gestion' => $gestion,
                'monto' => 100.00,
                'estado' => 'conciliado',
                'digitado_por' => $secHacienda->id,
                'fecha_digitacion' => now()->subMonths(3 - $m),
            ]);

            // Docente 2 solo aportó el mes 1 (le falta el mes 2 para probar alerta de deuda)
            if ($m === 1) {
                Aporte::create([
                    'docente_id' => $docente2->id,
                    'mes' => 1,
                    'gestion' => $gestion,
                    'monto' => 100.00,
                    'estado' => 'conciliado',
                    'digitado_por' => $secHacienda->id,
                    'fecha_digitacion' => now()->subMonths(2),
                ]);
            }

            $totalMes = ($m === 1) ? 300.00 : 200.00;

            MesCerrado::create([
                'mes' => $m,
                'gestion' => $gestion,
                'total_impreso' => $totalMes,
                'total_digitado' => $totalMes,
                'cerrado_por' => $secHacienda->id,
                'fecha_cierre' => now()->subMonths(3 - $m),
            ]);
        }

        // 4. Egresos de ejemplo (FIN-D4)
        Egreso::create([
            'fecha' => now()->subDays(10)->format('Y-m-d'),
            'concepto' => 'Compra de insumos de papelería y material de oficina',
            'monto' => 150.00,
            'beneficiario' => 'Librería Universitaria',
            'comprobante_path' => '/storage/comprobantes_egresos/comprobante_ejemplo.pdf',
            'estado' => 'autorizado',
            'registrado_por' => $secHacienda->id,
            'autorizado_por' => $presidente->id,
            'fecha_autorizacion' => now()->subDays(9),
        ]);

        Egreso::create([
            'fecha' => now()->subDays(2)->format('Y-m-d'),
            'concepto' => 'Mantenimiento de computadoras de secretaría',
            'monto' => 250.00,
            'beneficiario' => 'Servicios Técnicos CompuSur',
            'comprobante_path' => '/storage/comprobantes_egresos/comprobante_ejemplo.pdf',
            'estado' => 'pendiente',
            'registrado_por' => $secHacienda->id,
        ]);

        // 5. Gestión Documental (DOC-D1)
        Documento::create([
            'titulo' => 'Acta de Asamblea General Ordinaria N° 01/2026',
            'tipo' => 'acta',
            'fecha' => now()->subMonths(1)->format('Y-m-d'),
            'gestion' => 2026,
            'etiquetas' => 'asamblea, ordinaria, directiva',
            'archivo_path' => '/storage/documentos_institucionales/acta_01.pdf',
            'publicado' => true,
            'es_reservado' => false,
            'subido_por' => $secGeneral->id,
        ]);

        Documento::create([
            'titulo' => 'Balance Financiero - Gestión 2025',
            'tipo' => 'balance',
            'fecha' => now()->subMonths(2)->format('Y-m-d'),
            'gestion' => 2025,
            'etiquetas' => 'balance, economia, aportes',
            'archivo_path' => '/storage/documentos_institucionales/balance_2025.pdf',
            'publicado' => true,
            'es_reservado' => false,
            'subido_por' => $secHacienda->id,
        ]);

        Documento::create([
            'titulo' => 'Resolución de Directorio N° 05/2026 (Reservado)',
            'tipo' => 'resolucion',
            'fecha' => now()->subDays(5)->format('Y-m-d'),
            'gestion' => 2026,
            'etiquetas' => 'acuerdo, institucional, reservado',
            'archivo_path' => '/storage/documentos_institucionales/resolucion_05.pdf',
            'publicado' => true,
            'es_reservado' => true,
            'cargos_habilitados' => ['secretario_general', 'secretario_hacienda'],
            'subido_por' => $presidente->id,
        ]);

        // 6. Avisos y Convocatorias (COM-D1)
        Aviso::create([
            'tipo' => 'convocatoria',
            'titulo' => 'Convocatoria a Asamblea General Extraordinaria',
            'contenido' => 'Se convoca a todos los docentes afiliados a la Asamblea Extraordinaria para tratar el informe de gestión y proyectos gremiales.',
            'fecha_evento' => now()->addDays(7)->format('Y-m-d'),
            'hora_evento' => '18:30 hrs',
            'lugar_evento' => 'Auditorio de la Facultad Integral del Chaco',
            'orden_del_dia' => "1. Control de asistencia.\n2. Informe financiero de la directiva.\n3. Asuntos varios.",
            'estado' => 'publicado',
            'redactado_por' => $secGeneral->id,
            'aprobado_por' => $presidente->id,
            'fecha_publicacion' => now()->subDays(1),
        ]);

        Aviso::create([
            'tipo' => 'comunicado',
            'titulo' => 'Comunicado: Horario de atención gremial en oficina',
            'contenido' => 'Se informa a la comunidad docente que la atención en oficina sindical será de Lunes a Viernes de 08:00 a 14:00 hrs.',
            'estado' => 'publicado',
            'redactado_por' => $secGeneral->id,
            'aprobado_por' => $presidente->id,
            'fecha_publicacion' => now()->subDays(3),
        ]);

        Aviso::create([
            'tipo' => 'comunicado',
            'titulo' => 'Borrador: Jornadas de integración docente 2026',
            'contenido' => 'Propuesta inicial para el campeonato y actividades de confraternización.',
            'estado' => 'pendiente_aprobacion',
            'redactado_por' => $secGeneral->id,
        ]);

        // 7. Trámites Gremiales (TRA-D1)
        Tramite::create([
            'numero_seguimiento' => 'TRM-CERT-2026-AB1234',
            'docente_id' => $docente1->id,
            'tipo' => 'certificacion_gremial',
            'tipo_certificacion' => 'Certificado de Afiliación Gremial',
            'motivo' => 'Para postulación a concurso de méritos universitarios.',
            'estado' => 'en_revision',
        ]);

        Tramite::create([
            'numero_seguimiento' => 'TRM-DAF-2026-CD5678',
            'docente_id' => $docente2->id,
            'tipo' => 'reclamo_daf',
            'motivo' => 'En la planilla del mes de febrero no figuró el descuento regular correspondiente.',
            'meses_reclamados' => [['mes' => 2, 'gestion' => 2026]],
            'estado' => 'recibido',
        ]);
    }
}
