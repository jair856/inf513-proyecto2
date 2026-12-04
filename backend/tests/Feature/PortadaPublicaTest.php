<?php

use App\Models\Aviso;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('devuelve avisos publicados y presidente activo en portada publica sin exponer borradores ni datos sensibles', function (): void {
    User::create([
        'name' => 'Arq. Presidente Activo',
        'email' => 'presi-portada@aupfich.org',
        'ci' => '9876543',
        'password' => Hash::make('9876543'),
        'cargo' => 'presidente',
        'is_active' => true,
    ]);

    Aviso::create([
        'tipo' => 'comunicado',
        'titulo' => 'Comunicado Oficial Publicado',
        'contenido' => 'Contenido del comunicado oficial para docentes.',
        'estado' => 'publicado',
        'fecha_publicacion' => now()->subDay(),
    ]);

    Aviso::create([
        'tipo' => 'aviso',
        'titulo' => 'Aviso Importante Publicado',
        'contenido' => 'Recordatorio administrativo importante.',
        'estado' => 'publicado',
        'fecha_publicacion' => now(),
    ]);

    Aviso::create([
        'tipo' => 'actividad',
        'titulo' => 'Taller Gremial Proximo',
        'contenido' => 'Jornada de planificacion docente.',
        'fecha_evento' => now()->addDays(5)->toDateString(),
        'hora_evento' => '18:30',
        'lugar_evento' => 'Auditorio FICH',
        'estado' => 'publicado',
        'fecha_publicacion' => now(),
    ]);

    Aviso::create([
        'tipo' => 'aviso',
        'titulo' => 'Aviso en Borrador Privado',
        'contenido' => 'No debe aparecer en portada.',
        'estado' => 'borrador',
    ]);

    $response = $this->getJson('/api/publico/portada');

    $response->assertOk()
        ->assertJsonPath('presidente', 'Arq. Presidente Activo');

    $json = $response->json();

    expect(collect($json['avisos_importantes'])->pluck('titulo'))
        ->toContain('Aviso Importante Publicado')
        ->not->toContain('Aviso en Borrador Privado');

    expect(collect($json['noticias'])->pluck('titulo'))
        ->toContain('Comunicado Oficial Publicado')
        ->not->toContain('Aviso en Borrador Privado');

    expect(collect($json['actividades'])->pluck('titulo'))
        ->toContain('Taller Gremial Proximo');

    expect(json_encode($json))->not->toContain('9876543');
});
