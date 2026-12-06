<?php

use App\Http\Controllers\PublicStorageController;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // Outside the "web" group (no session or cookies): uploaded images when the
        // public/storage link is missing. See PublicStorageController.
        then: function () {
            Route::get('storage/{path}', PublicStorageController::class)
                ->where('path', '.*')
                ->name('storage.public');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
        // Behind Cloudflare / a reverse proxy: trust its X-Forwarded-* headers
        // (see config/site.php) so HTTPS, client IPs and URLs are correct.
        $middleware->replace(TrustProxies::class, App\Http\Middleware\TrustProxies::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // A patient who leaves the serial form open for hours gets an expired
        // session (419). Send them back to the form with what they typed
        // instead of an error page.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 && $request->isMethod('post') && ! $request->is('admin/*', 'livewire/*')) {
                return back()->withInput($request->except(['_token', 'website']))
                    ->withErrors(['form' => __('site.form.err_expired')]);
            }
        });
    })->create();
