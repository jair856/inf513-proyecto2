<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('backups');
    }

    public function down(): void
    {
        Schema::create('backups', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['manual', 'automatico'])->default('manual');
            $table->enum('alcance', ['diario', 'mensual', 'semestral', 'anual', 'gestion'])->default('diario');
            $table->string('nombre_archivo', 255);
            $table->string('archivo_path', 255)->nullable();
            $table->bigInteger('tamano_bytes')->default(0);
            $table->enum('estado', ['exitoso', 'fallido'])->default('exitoso');
            $table->text('error_mensaje')->nullable();
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
};
