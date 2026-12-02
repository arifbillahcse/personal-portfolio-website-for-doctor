<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Catch lazy-loading (N+1) and silently discarded attributes during
        // development and tests; never throws in production.
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
