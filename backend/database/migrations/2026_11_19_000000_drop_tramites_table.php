<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Retirar el módulo de Trámites Gremiales.
     */
    public function up(): void
    {
        if (Schema::hasTable('notificaciones_portal')) {
            DB::table('notificaciones_portal')
                ->where('enlace', 'like', '/tramites/%')
                ->orWhere('enlace', 'like', '/mis-tramites%')
                ->update(['enlace' => null]);
        }

        Schema::dropIfExists('tramites');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No se requiere recrearla ya que el módulo fue retirado del sistema
    }
};
