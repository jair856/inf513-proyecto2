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
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE avisos DROP CONSTRAINT IF EXISTS avisos_tipo_check;');
            DB::statement("ALTER TABLE avisos ADD CONSTRAINT avisos_tipo_check CHECK (tipo::text = ANY (ARRAY['comunicado'::text, 'convocatoria'::text, 'actividad'::text, 'aviso'::text]));");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE avisos DROP CONSTRAINT IF EXISTS avisos_tipo_check;');
            DB::statement("ALTER TABLE avisos ADD CONSTRAINT avisos_tipo_check CHECK (tipo::text = ANY (ARRAY['comunicado'::text, 'convocatoria'::text]));");
        }
    }
};
