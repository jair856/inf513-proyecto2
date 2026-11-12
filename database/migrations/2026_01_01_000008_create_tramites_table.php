<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tramites', function (Blueprint $table) {
            $table->id();
            $table->string('numero_seguimiento', 32)->unique();
            $table->foreignId('docente_id')->constrained('docentes')->onDelete('cascade');
            $table->enum('tipo', ['certificacion_gremial', 'reclamo_daf']);
            $table->string('tipo_certificacion', 100)->nullable();
            $table->text('motivo');
            $table->json('meses_reclamados')->nullable(); // para reclamo ante la DAF
            $table->string('archivo_respaldo', 255)->nullable();
            $table->enum('estado', ['recibido', 'en_revision', 'resuelto', 'rechazado'])->default('recibido');
            $table->string('archivo_resolucion', 255)->nullable(); // PDF de certificación resuelta
            $table->enum('resultado_reclamo', ['corregido', 'no_procede'])->nullable();
            $table->text('respuesta')->nullable();
            $table->timestamp('fecha_resolucion')->nullable();
            $table->foreignId('resuelto_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tramites');
    }
};

