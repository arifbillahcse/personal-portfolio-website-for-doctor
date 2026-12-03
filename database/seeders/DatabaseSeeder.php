<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Safe to run on production: content seeders only fill empty tables and
     * never overwrite what the client has edited. Admin users are created
     * with `php artisan site:user`, not here.
     */
    public function run(): void
    {
        $this->call([SiteContentSeeder::class, ServiceContentSeeder::class, ArticleContentSeeder::class]);
    }
}
