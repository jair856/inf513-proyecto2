<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Tests\Support\AuthorizationTestHelper;

uses(TestCase::class, RefreshDatabase::class)->in('Feature');
require_once __DIR__.'/Support/AuthorizationTestHelper.php';

beforeEach(function (): void {
    if (config('database.default') !== 'sqlite'
        || config('database.connections.sqlite.database') !== ':memory:') {
        throw new RuntimeException('Las pruebas requieren SQLite en memoria; se aborta para proteger cualquier otra base.');
    }

    $this->app->useStoragePath(sys_get_temp_dir().'/aupfich-authorization-tests/'.bin2hex(random_bytes(8)));
    Storage::fake('local');
});

afterEach(function (): void {
    $path = $this->app->storagePath();
    if (str_starts_with($path, sys_get_temp_dir().'/aupfich-authorization-tests/')) {
        \Illuminate\Support\Facades\File::deleteDirectory($path);
    }
});
