<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("CREATE UNIQUE INDEX users_one_active_directive_cargo ON users (cargo) WHERE is_active = true AND cargo IN ('presidente','secretario_general','secretario_hacienda')");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS users_one_active_directive_cargo');
    }
};
