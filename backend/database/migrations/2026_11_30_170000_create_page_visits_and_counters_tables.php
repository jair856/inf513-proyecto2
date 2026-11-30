<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('ruta', 150)->index();
            $table->string('accion', 20)->default('ver'); // ver, crear, actualizar, eliminar
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('page_counters', function (Blueprint $table) {
            $table->id();
            $table->string('ruta', 150)->unique();
            $table->unsignedBigInteger('total')->default(0);
            $table->timestamps();
        });

        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::unprepared("
                CREATE OR REPLACE FUNCTION trg_fn_increment_page_counter()
                RETURNS TRIGGER AS \$\$
                BEGIN
                    IF NEW.accion = 'ver' THEN
                        INSERT INTO page_counters (ruta, total, created_at, updated_at)
                        VALUES (NEW.ruta, 1, NOW(), NOW())
                        ON CONFLICT (ruta) DO UPDATE
                        SET total = page_counters.total + 1, updated_at = NOW();
                    END IF;
                    RETURN NEW;
                END;
                \$\$ LANGUAGE plpgsql;

                DROP TRIGGER IF EXISTS trg_increment_page_counter ON page_visits;
                CREATE TRIGGER trg_increment_page_counter
                AFTER INSERT ON page_visits
                FOR EACH ROW
                EXECUTE FUNCTION trg_fn_increment_page_counter();
            ");
        } elseif ($driver === 'sqlite') {
            DB::unprepared("
                DROP TRIGGER IF EXISTS trg_increment_page_counter;
                CREATE TRIGGER trg_increment_page_counter
                AFTER INSERT ON page_visits
                FOR EACH ROW
                WHEN NEW.accion = 'ver'
                BEGIN
                    INSERT INTO page_counters (ruta, total, created_at, updated_at)
                    VALUES (NEW.ruta, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
                    ON CONFLICT(ruta) DO UPDATE SET total = page_counters.total + 1, updated_at = CURRENT_TIMESTAMP;
                END;
            ");
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_increment_page_counter ON page_visits;');
            DB::unprepared('DROP FUNCTION IF EXISTS trg_fn_increment_page_counter();');
        } elseif ($driver === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_increment_page_counter;');
        }

        Schema::dropIfExists('page_counters');
        Schema::dropIfExists('page_visits');
    }
};
