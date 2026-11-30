<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\PageCounter;
use App\Models\PageVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitasCounterTest extends TestCase
{
    use RefreshDatabase;

    public function test_visita_publica_registra_evento_y_retorna_total_acumulado(): void
    {
        $res1 = $this->postJson('/api/visitas', [
            'ruta' => '/login',
        ]);

        $res1->assertOk()
            ->assertJson([
                'ruta' => '/login',
                'total' => 1,
            ]);

        $this->assertDatabaseHas('page_visits', [
            'ruta' => '/login',
            'accion' => 'ver',
            'user_id' => null,
        ]);

        $this->assertDatabaseHas('page_counters', [
            'ruta' => '/login',
            'total' => 1,
        ]);

        // Segunda visita incrementa el total a 2
        $res2 = $this->postJson('/api/visitas', [
            'ruta' => '/login',
        ]);

        $res2->assertOk()
            ->assertJson([
                'ruta' => '/login',
                'total' => 2,
            ]);

        $this->assertEquals(2, PageCounter::where('ruta', '/login')->value('total'));
    }

    public function test_visita_asocia_user_id_cuando_hay_token_bearer(): void
    {
        $user = User::factory()->create([
            'cargo' => 'docente_afiliado',
            'is_active' => true,
        ]);
        $token = $user->createToken('test', ['cargo:docente_afiliado'])->plainTextToken;

        $res = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/visitas', [
                'ruta' => '/mis-aportes',
            ]);

        $res->assertOk()
            ->assertJson([
                'ruta' => '/mis-aportes',
                'total' => 1,
            ]);

        $this->assertDatabaseHas('page_visits', [
            'ruta' => '/mis-aportes',
            'accion' => 'ver',
            'user_id' => $user->id,
        ]);
    }

    public function test_ruta_fuera_de_whitelist_devuelve_422(): void
    {
        $res = $this->postJson('/api/visitas', [
            'ruta' => '/ruta-maliciosa/invalida',
        ]);

        $res->assertStatus(422)
            ->assertJsonStructure(['message']);
    }

    public function test_acciones_distintas_de_ver_no_incrementan_contador(): void
    {
        // Insertar visita 'ver' inicial
        $this->postJson('/api/visitas', ['ruta' => '/padron']);
        $this->assertEquals(1, PageCounter::where('ruta', '/padron')->value('total'));

        // Insertar manualmente visita 'crear'
        PageVisit::create([
            'ruta' => '/padron',
            'accion' => 'crear',
            'user_id' => null,
            'created_at' => now(),
        ]);

        // El contador debe seguir en 1
        $this->assertEquals(1, PageCounter::where('ruta', '/padron')->value('total'));
        $this->assertEquals(2, PageVisit::where('ruta', '/padron')->count());
    }

    public function test_middleware_registrar_accion_visita_captura_mutaciones_exitosas(): void
    {
        $secGeneral = User::factory()->create([
            'cargo' => 'secretario_general',
            'is_active' => true,
        ]);
        $secGeneral->sincronizarRolesPorCargo();
        $token = $secGeneral->createToken('test', ['cargo:secretario_general'])->plainTextToken;

        // Registrar un docente mediante POST /api/docentes (acción 'crear')
        $res = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/docentes', [
                'nombres' => 'Mario',
                'apellidos' => 'Vargas Rojas',
                'codigo_docente' => '9988',
                'ci' => '4455667',
                'email' => 'mario.vargas@uagrm.edu.bo',
            ]);

        $res->assertCreated();

        // El middleware debe haber registrado en page_visits una acción 'crear' para '/padron'
        $this->assertDatabaseHas('page_visits', [
            'ruta' => '/padron',
            'accion' => 'crear',
            'user_id' => $secGeneral->id,
        ]);
    }
}
