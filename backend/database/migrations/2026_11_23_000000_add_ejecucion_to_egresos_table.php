<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('egresos', function (Blueprint $table) {
            $table->decimal('monto_real', 12, 2)->nullable();
            $table->text('justificativo_diferencia')->nullable();
            $table->string('comprobante_ejecucion_path', 255)->nullable();
            $table->foreignId('ejecutado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_ejecucion')->nullable();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE egresos DROP CONSTRAINT IF EXISTS egresos_estado_check;');
            DB::statement("ALTER TABLE egresos ADD CONSTRAINT egresos_estado_check CHECK (estado::text = ANY (ARRAY['pendiente'::text, 'autorizado'::text, 'rechazado'::text, 'ejecutado'::text]));");
        } else {
            Schema::table('egresos', function (Blueprint $table) {
                $table->string('estado', 20)->default('pendiente')->change();
            });
        }

        DB::table('egresos')->where('estado', 'autorizado')->update([
            'estado' => 'ejecutado',
            'monto_real' => DB::raw('monto'),
            'ejecutado_por' => DB::raw('autorizado_por'),
            'fecha_ejecucion' => DB::raw('fecha_autorizacion'),
        ]);
    }

    public function down(): void
    {
        DB::table('egresos')->where('estado', 'ejecutado')->update([
            'estado' => 'autorizado',
        ]);

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE egresos DROP CONSTRAINT IF EXISTS egresos_estado_check;');
            DB::statement("ALTER TABLE egresos ADD CONSTRAINT egresos_estado_check CHECK (estado::text = ANY (ARRAY['pendiente'::text, 'autorizado'::text, 'rechazado'::text]));");
        } else {
            Schema::table('egresos', function (Blueprint $table) {
                $table->string('estado', 20)->default('pendiente')->change();
            });
        }

        Schema::table('egresos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ejecutado_por');
            $table->dropColumn([
                'monto_real',
                'justificativo_diferencia',
                'comprobante_ejecucion_path',
                'fecha_ejecucion',
            ]);
        });
    }
};
