<?php

namespace Tests;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * The in-memory test database is migrated once per run and reused, so whether it is seeded
     * depends on the first test that happens to run. Seed it always, so the order of test files
     * never changes what the tests see.
     */
    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;
}
