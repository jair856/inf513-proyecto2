<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->string('celular', 30)->nullable()->change();
            $table->string('direccion', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->string('celular', 30)->nullable(false)->change();
            $table->string('direccion', 255)->nullable(false)->change();
        });
    }
};
