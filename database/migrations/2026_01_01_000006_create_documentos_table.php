<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->enum('tipo', ['acta', 'resolucion', 'balance', 'otro']);
            $table->date('fecha');
            $table->unsignedSmallInteger('gestion');
            $table->string('etiquetas', 255)->nullable();
            $table->string('archivo_path', 255);
            $table->boolean('publicado')->default(true);
            $table->boolean('es_reservado')->default(false);
            $table->json('cargos_habilitados')->nullable(); // cargos que pueden ver si es reservado
            $table->foreignId('subido_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
