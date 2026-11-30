<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('etiqueta', 100);
            $table->string('ruta', 150)->unique();
            $table->string('icono', 60);
            $table->unsignedSmallInteger('orden')->default(0);
            $table->foreignId('padre_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $table->string('permiso_requerido', 100)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['activo', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
