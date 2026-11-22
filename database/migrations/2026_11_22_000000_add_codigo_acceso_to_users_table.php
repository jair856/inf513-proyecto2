<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('codigo_acceso', 20)->nullable();
        });

        DB::statement('CREATE UNIQUE INDEX users_codigo_acceso_active_unique ON users (codigo_acceso) WHERE is_active = true AND codigo_acceso IS NOT NULL');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS users_codigo_acceso_active_unique');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('codigo_acceso');
        });
    }
};
