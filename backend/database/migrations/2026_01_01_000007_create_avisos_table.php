<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avisos', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['comunicado', 'convocatoria', 'actividad', 'aviso']);
            $table->string('titulo', 200);
            $table->text('contenido');
            $table->date('fecha_evento')->nullable();
            $table->string('hora_evento', 30)->nullable();
            $table->string('lugar_evento', 150)->nullable();
            $table->text('orden_del_dia')->nullable();
            $table->enum('estado', [
                'borrador',
                'pendiente_aprobacion',
                'publicado',
                'devuelto',
            ])->default('pendiente_aprobacion');
            $table->text('observacion')->nullable(); // observación de Presidente al devolver
            $table->foreignId('redactado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_publicacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avisos');
    }
};
