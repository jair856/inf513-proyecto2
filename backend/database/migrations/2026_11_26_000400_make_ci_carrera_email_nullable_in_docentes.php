<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->string('ci', 25)->nullable()->change();
            $table->string('carrera', 150)->nullable()->change();
            $table->string('email', 150)->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        // Al reconstruir tablas con ->change(), SQLite elimina la cláusula WHERE de los índices parciales.
        if (DB::getDriverName() === 'sqlite') {
            $this->recrearIndicesParcialesUsers();
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });

        if (DB::getDriverName() === 'sqlite') {
            $this->recrearIndicesParcialesUsers();
        }

        Schema::table('docentes', function (Blueprint $table) {
            $table->string('ci', 25)->nullable(false)->change();
            $table->string('carrera', 150)->nullable(false)->change();
            $table->string('email', 150)->nullable(false)->change();
        });
    }

    private function recrearIndicesParcialesUsers(): void
    {
        DB::statement('DROP INDEX IF EXISTS users_one_active_directive_cargo');
        DB::statement("CREATE UNIQUE INDEX users_one_active_directive_cargo ON users (cargo) WHERE is_active = true AND cargo IN ('presidente','secretario_general','secretario_hacienda')");

        DB::statement('DROP INDEX IF EXISTS users_codigo_acceso_active_unique');
        DB::statement('CREATE UNIQUE INDEX users_codigo_acceso_active_unique ON users (codigo_acceso) WHERE is_active = true AND codigo_acceso IS NOT NULL');
    }
};
