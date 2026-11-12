<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bitácora de auditoría (SRV-D1)
        Schema::create('auditoria_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cargo', 50)->nullable();
            $table->string('accion', 100);
            $table->text('detalles')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // Avisos y notificaciones del portal (SRV-D2)
        Schema::create('notificaciones_portal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('cargo_destino', 50)->nullable(); // o notificar a un cargo
            $table->string('titulo', 150);
            $table->text('mensaje');
            $table->string('enlace', 255)->nullable();
            $table->boolean('leido')->default(false);
            $table->timestamps();
        });

        // Historial de copias de seguridad (SEG-D2)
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

    public function down(): void
    {
        Schema::dropIfExists('backups');
        Schema::dropIfExists('notificaciones_portal');
        Schema::dropIfExists('auditoria_logs');
    }
};

