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
            DB::statement('ALTER TABLE documentos DROP CONSTRAINT IF EXISTS documentos_tipo_check;');
            DB::statement("ALTER TABLE documentos ADD CONSTRAINT documentos_tipo_check CHECK (tipo::text = ANY (ARRAY['acta'::text, 'resolucion'::text, 'balance'::text, 'otro'::text]));");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE documentos DROP CONSTRAINT IF EXISTS documentos_tipo_check;');
            DB::statement("ALTER TABLE documentos ADD CONSTRAINT documentos_tipo_check CHECK (tipo::text = ANY (ARRAY['acta'::text, 'resolucion'::text, 'balance'::text]));");
        }
    }
};
