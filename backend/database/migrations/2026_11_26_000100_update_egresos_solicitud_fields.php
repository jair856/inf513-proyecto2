<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('egresos', 'justificacion')) {
            Schema::table('egresos', function (Blueprint $table) {
                $table->text('justificacion')->nullable();
            });
        }

        $columnsToDrop = [];
        if (Schema::hasColumn('egresos', 'beneficiario')) {
            $columnsToDrop[] = 'beneficiario';
        }
        if (Schema::hasColumn('egresos', 'comprobante_path')) {
            $columnsToDrop[] = 'comprobante_path';
        }
        if (! empty($columnsToDrop)) {
            Schema::table('egresos', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }

    public function down(): void
    {
        Schema::table('egresos', function (Blueprint $table) {
            if (Schema::hasColumn('egresos', 'justificacion')) {
                $table->dropColumn('justificacion');
            }
            if (! Schema::hasColumn('egresos', 'beneficiario')) {
                $table->string('beneficiario', 150)->nullable();
            }
            if (! Schema::hasColumn('egresos', 'comprobante_path')) {
                $table->string('comprobante_path', 255)->nullable();
            }
        });
    }
};
