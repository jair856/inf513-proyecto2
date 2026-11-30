<?php

use Tests\TestCase;

class Corte5LimpiezaTest extends TestCase
{
    public function test_raiz_responde_json_y_no_blade(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertJson([
                'aplicacion' => 'AUPFICH API',
                'estado' => 'activo',
            ]);
    }

    public function test_ruta_api_inexistente_responde_404_json(): void
    {
        $response = $this->getJson('/api/ruta-totalmente-inexistente-12345');

        $response->assertNotFound()
            ->assertJson([
                'message' => 'Recurso no encontrado.',
            ]);
    }

    public function test_no_existen_archivos_vue_ni_blade_en_backend_resources(): void
    {
        $this->assertFalse(file_exists(resource_path('views/app.blade.php')));
        $this->assertFalse(is_dir(resource_path('js')));
        $this->assertFalse(is_dir(base_path('node_modules')));
        $this->assertFalse(file_exists(base_path('package.json')));
        $this->assertFalse(file_exists(base_path('vite.config.ts')));
    }
}
