<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Poner en pendiente los aportes de meses que aún no han sido cerrados oficialmente
        DB::statement("
            UPDATE aportes
            SET estado = 'pendiente'
            WHERE NOT EXISTS (
                SELECT 1 FROM meses_cerrados
                WHERE meses_cerrados.mes = aportes.mes
                  AND meses_cerrados.gestion = aportes.gestion
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("UPDATE aportes SET estado = 'conciliado'");
    }
};
