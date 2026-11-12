<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Meses cerrados de la planilla DAF (FIN-D2)
        Schema::create('meses_cerrados', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('mes'); // 1 - 12
            $table->unsignedSmallInteger('gestion'); // e.g. 2026
            $table->decimal('total_impreso', 12, 2);
            $table->decimal('total_digitado', 12, 2);
            $table->foreignId('cerrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_cierre');
            $table->unique(['mes', 'gestion']);
            $table->timestamps();
        });

        // Aportes mensuales por docente (FIN-D1)
        Schema::create('aportes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docente_id')->constrained('docentes')->onDelete('cascade');
            $table->unsignedTinyInteger('mes');
            $table->unsignedSmallInteger('gestion');
            $table->decimal('monto', 10, 2)->default(100.00); // 100 Bs/mes cuota fija
            $table->enum('estado', ['conciliado', 'pendiente'])->default('conciliado');
            $table->foreignId('digitado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_digitacion');
            $table->unique(['docente_id', 'mes', 'gestion']);
            $table->timestamps();
        });

        // Certificados emitidos con código QR (FIN-D3)
        Schema::create('certificados_emitidos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_verificacion', 64)->unique();
            $table->foreignId('docente_id')->constrained('docentes')->onDelete('cascade');
            $table->timestamp('fecha_emision');
            $table->timestamp('valido_hasta')->nullable();
            $table->enum('estado', ['valido', 'revocado'])->default('valido');
            $table->timestamps();
        });

        // Solicitudes de egreso (FIN-D4)
        Schema::create('egresos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('concepto', 255);
            $table->decimal('monto', 12, 2);
            $table->string('beneficiario', 150);
            $table->string('comprobante_path', 255);
            $table->enum('estado', ['pendiente', 'autorizado', 'rechazado'])->default('pendiente');
            $table->text('motivo_rechazo')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('autorizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_autorizacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egresos');
        Schema::dropIfExists('certificados_emitidos');
        Schema::dropIfExists('aportes');
        Schema::dropIfExists('meses_cerrados');
    }
};

