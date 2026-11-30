<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Elimina las 9 tablas huérfanas heredadas del esquema previo al proyecto Laravel.
     */
    public function up(): void
    {
        // Se eliminan en orden inverso a sus restricciones de clave foránea
        Schema::dropIfExists('gasto');
        Schema::dropIfExists('aporte');
        Schema::dropIfExists('solicitudgasto');
        Schema::dropIfExists('documentorespaldo');
        Schema::dropIfExists('backup');
        Schema::dropIfExists('reporte');
        Schema::dropIfExists('rol');
        Schema::dropIfExists('usuario');
        Schema::dropIfExists('persona');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tablas obsoletas no pertenecientes a la arquitectura del sistema actual
    }
};
