<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docentes', function (Blueprint $table) {
            $table->id();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('ci', 25)->nullable()->unique();
            $table->string('codigo_docente', 30)->unique();
            $table->string('carrera', 150)->nullable();
            $table->string('celular', 30)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('email', 150)->nullable()->unique();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();
        });

        Schema::create('docente_estado_historial', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docente_id')->constrained('docentes')->onDelete('cascade');
            $table->string('estado_anterior', 20);
            $table->string('estado_nuevo', 20);
            $table->timestamp('fecha');
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('motivo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('docente_estado_historial');
        Schema::dropIfExists('docentes');
    }
};
