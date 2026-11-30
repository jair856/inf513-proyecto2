<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('cargo', [
                'presidente',
                'secretario_general',
                'secretario_hacienda',
                'docente_afiliado',
            ])->default('docente_afiliado');
            $table->boolean('must_change_password')->default(true);
            $table->boolean('is_active')->default(true);
            $table->foreignId('docente_id')->nullable()->constrained('docentes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['docente_id']);
            $table->dropColumn(['cargo', 'must_change_password', 'is_active', 'docente_id']);
        });
    }
};
