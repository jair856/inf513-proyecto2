<?php

namespace Tests;

use Database\Seeders\MenuItemSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (Schema::hasTable(config('permission.table_names.roles', 'roles'))) {
            $this->app->make(PermissionRegistrar::class)->forgetCachedPermissions();
            (new RolePermissionSeeder)->run();
        }

        if (Schema::hasTable('menu_items')) {
            (new MenuItemSeeder)->run();
        }
    }

    public function createApplication()
    {
        $app = parent::createApplication();

        if (config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:') {
            throw new \RuntimeException('Las pruebas requieren SQLite en memoria; se aborta antes de migrar cualquier otra base.');
        }

        return $app;
    }
}
