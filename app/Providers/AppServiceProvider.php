<?php

namespace App\Providers;

use App\Services\Sms\HttpSmsGateway;
use App\Services\Sms\LogSmsGateway;
use App\Services\Sms\SmsGateway;
use App\View\Composers\SiteComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsGateway::class, fn () => match (config('sms.driver')) {
            'http' => new HttpSmsGateway(config('sms.http')),
            default => new LogSmsGateway,
        });
    }

    public function boot(): void
    {
        // Catch lazy-loading (N+1) and silently discarded attributes during
        // development and tests; never throws in production.
        Model::shouldBeStrict(! $this->app->isProduction());

        View::composer(['layouts.site', 'site.*', 'errors::404'], SiteComposer::class);

        // Public serial-request form: a few per IP, so a bot cannot flood
        // the reception desk with fake requests.
        RateLimiter::for('appointments', function (Request $request) {
            $tooMany = fn () => back()->withInput()->withErrors(['form' => __('site.form.err_throttle')]);

            return [
                Limit::perMinutes(10, 5)->by('ip:'.$request->ip())->response($tooMany),
                Limit::perDay(20)->by('ip-day:'.$request->ip())->response($tooMany),
            ];
        });
    }
}
