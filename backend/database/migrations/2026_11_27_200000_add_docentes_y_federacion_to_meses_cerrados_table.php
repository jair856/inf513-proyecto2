<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meses_cerrados', function (Blueprint $table) {
            if (! Schema::hasColumn('meses_cerrados', 'monto_docentes')) {
                $table->decimal('monto_docentes', 12, 2)->default(0)->after('gestion');
            }
            if (! Schema::hasColumn('meses_cerrados', 'monto_federacion')) {
                $table->decimal('monto_federacion', 12, 2)->default(0)->after('monto_docentes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('meses_cerrados', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('meses_cerrados', 'monto_federacion')) {
                $columnsToDrop[] = 'monto_federacion';
            }
            if (Schema::hasColumn('meses_cerrados', 'monto_docentes')) {
                $columnsToDrop[] = 'monto_docentes';
            }
            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
