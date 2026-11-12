<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Eliminar tablas que no se utilizan en el código del sistema.
     */
    public function up(): void
    {
        // 1. Tablas obsoletas de la aplicación
        Schema::dropIfExists('auditoria_logs');
        Schema::dropIfExists('certificados_emitidos');

        // 2. Tablas de colas de base de datos no utilizadas (la app usa queue sync)
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');

        // 3. Tablas de caché de base de datos no utilizadas (la app usa cache file/array)
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');

        // 4. Tabla de reseteo de contraseña no utilizada (la app usa autenticación directa por CI)
        Schema::dropIfExists('password_reset_tokens');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No se requiere recrearlas ya que no forman parte de la arquitectura del sistema
    }
};

