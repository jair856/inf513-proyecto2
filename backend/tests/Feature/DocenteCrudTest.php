<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocenteCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $secGeneral;

    private User $presidente;

    private User $docAfiliado;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secGeneral = User::factory()->create([
            'cargo' => 'secretario_general',
            'is_active' => true,
        ]);
        $this->secGeneral->sincronizarRolesPorCargo();

        $this->presidente = User::factory()->create([
            'cargo' => 'presidente',
            'is_active' => true,
        ]);
        $this->presidente->sincronizarRolesPorCargo();

        $this->docAfiliado = User::factory()->create([
            'cargo' => 'docente_afiliado',
            'is_active' => true,
        ]);
        $this->docAfiliado->sincronizarRolesPorCargo();
    }

    public function test_secretario_general_y_presidente_pueden_listar_padron_pero_docente_afiliado_no(): void
    {
        Docente::factory()->count(3)->create();

        // Secretario General puede listar
        $tokenSecGen = $this->secGeneral->createToken('test', ['cargo:secretario_general'])->plainTextToken;
        $resSecGen = $this->withHeader('Authorization', "Bearer {$tokenSecGen}")
            ->getJson('/api/docentes');
        $resSecGen->assertOk()
            ->assertJsonStructure(['data', 'current_page', 'total']);

        // Presidente puede listar
        $this->app['auth']->forgetGuards();
        $tokenPres = $this->presidente->createToken('test', ['cargo:presidente'])->plainTextToken;
        $resPres = $this->withHeader('Authorization', "Bearer {$tokenPres}")
            ->getJson('/api/docentes');
        $resPres->assertOk();

        // Docente afiliado NO puede listar el padrón (403)
        $this->app['auth']->forgetGuards();
        $tokenDoc = $this->docAfiliado->createToken('test', ['cargo:docente_afiliado'])->plainTextToken;
        $resDoc = $this->withHeader('Authorization', "Bearer {$tokenDoc}")
            ->getJson('/api/docentes');
        $resDoc->assertForbidden();
    }

    public function test_busqueda_rapida_autocompletado_de_docentes(): void
    {
        Docente::factory()->create([
            'nombres' => 'Carlos Alberto',
            'apellidos' => 'Montenegro Suarez',
            'codigo_docente' => '4455',
            'ci' => '6543210',
        ]);

        $tokenSecGen = $this->secGeneral->createToken('test', ['cargo:secretario_general'])->plainTextToken;
        $res = $this->withHeader('Authorization', "Bearer {$tokenSecGen}")
            ->getJson('/api/docentes/search?q=Montenegro');

        $res->assertOk();
        $this->assertNotEmpty($res->json());
        $this->assertEquals('4455', $res->json()[0]['codigo_docente']);
    }

    public function test_secretario_general_puede_registrar_docente_y_se_crea_cuenta_asociada(): void
    {
        $tokenSecGen = $this->secGeneral->createToken('test', ['cargo:secretario_general'])->plainTextToken;

        $payload = [
            'nombres' => 'Raul Fernando',
            'apellidos' => 'Perez Rojas',
            'ci' => '7891234',
            'codigo_docente' => '9876',
            'carrera' => 'Ingeniería Informática',
            'celular' => '70012345',
            'direccion' => 'Av. Busch #500',
            'email' => 'raul.perez@uagrm.edu.bo',
        ];

        $res = $this->withHeader('Authorization', "Bearer {$tokenSecGen}")
            ->postJson('/api/docentes', $payload);

        $res->assertCreated()
            ->assertJsonFragment(['codigo_docente' => '9876']);

        $this->assertDatabaseHas('docentes', [
            'codigo_docente' => '9876',
            'ci' => '7891234',
            'estado' => 'activo',
        ]);

        // Verifica que se creó la cuenta en users vinculada
        $this->assertDatabaseHas('users', [
            'email' => 'raul.perez@uagrm.edu.bo',
            'cargo' => 'docente_afiliado',
            'is_active' => true,
        ]);
    }

    public function test_presidente_no_puede_registrar_docente(): void
    {
        $tokenPres = $this->presidente->createToken('test', ['cargo:presidente'])->plainTextToken;

        $payload = [
            'nombres' => 'Raul Fernando',
            'apellidos' => 'Perez Rojas',
            'ci' => '7891235',
            'codigo_docente' => '9877',
            'email' => 'raul2@uagrm.edu.bo',
        ];

        $res = $this->withHeader('Authorization', "Bearer {$tokenPres}")
            ->postJson('/api/docentes', $payload);

        $res->assertForbidden();
    }

    public function test_secretario_general_puede_actualizar_datos_del_docente(): void
    {
        $docente = Docente::factory()->create([
            'nombres' => 'Nombre Viejo',
            'apellidos' => 'Apellido Viejo',
            'codigo_docente' => '3344',
            'ci' => '5566778',
        ]);

        $tokenSecGen = $this->secGeneral->createToken('test', ['cargo:secretario_general'])->plainTextToken;

        $res = $this->withHeader('Authorization', "Bearer {$tokenSecGen}")
            ->putJson("/api/docentes/{$docente->id}", [
                'nombres' => 'Nombre Actualizado',
                'apellidos' => 'Apellido Actualizado',
                'codigo_docente' => '3344',
                'ci' => '5566778',
                'carrera' => 'Redes y Telecomunicaciones',
                'celular' => '71122334',
            ]);

        $res->assertOk();
        $this->assertDatabaseHas('docentes', [
            'id' => $docente->id,
            'nombres' => 'Nombre Actualizado',
            'carrera' => 'Redes y Telecomunicaciones',
        ]);
    }

    public function test_secretario_general_puede_cambiar_estado_y_se_registra_en_historial(): void
    {
        $docente = Docente::factory()->create([
            'estado' => 'activo',
        ]);

        $tokenSecGen = $this->secGeneral->createToken('test', ['cargo:secretario_general'])->plainTextToken;

        $res = $this->withHeader('Authorization', "Bearer {$tokenSecGen}")
            ->postJson("/api/docentes/{$docente->id}/cambiar-estado", [
                'nuevo_estado' => 'inactivo',
                'motivo' => 'Licencia por año sabático',
            ]);

        $res->assertOk();
        $this->assertDatabaseHas('docentes', [
            'id' => $docente->id,
            'estado' => 'inactivo',
        ]);

        $this->assertDatabaseHas('docente_estado_historial', [
            'docente_id' => $docente->id,
            'estado_anterior' => 'activo',
            'estado_nuevo' => 'inactivo',
            'motivo' => 'Licencia por año sabático',
        ]);

        // Consultar historial
        $resHistorial = $this->withHeader('Authorization', "Bearer {$tokenSecGen}")
            ->getJson("/api/docentes/{$docente->id}/historial-estados");
        $resHistorial->assertOk();
        $this->assertCount(1, $resHistorial->json());
    }
}
