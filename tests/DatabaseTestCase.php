<?php

namespace Tests;

use Illuminate\Support\Facades\Artisan;
use RuntimeException;

abstract class DatabaseTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || ! empty(config('database.connections.sqlite.url'))) {
            throw new RuntimeException('Database tests require an isolated SQLite memory database.');
        }

        $this->withoutVite();
        $this->assertSame(0, Artisan::call('migrate', ['--force' => true]));
    }
}
