<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the locale a route group was registered for (see routes/web.php).
 * The locale comes from the route definition, never from user input.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale): Response
    {
        abort_unless(array_key_exists($locale, config('site.locales')), 404);

        app()->setLocale($locale);

        return $next($request);
    }
}
