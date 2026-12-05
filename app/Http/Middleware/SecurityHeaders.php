<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Browser security headers for every response, plus a strict
 * Content-Security-Policy on the public site.
 *
 * Inline scripts on public pages carry a per-request nonce
 * (Vite::cspNonce()), so an injected <script> cannot run. The admin panel
 * (Filament/Livewire/Alpine) needs dynamic script evaluation, so it gets
 * the other headers but not this CSP.
 */
class SecurityHeaders
{
    /** Paths that are not part of the public site. */
    private const NO_CSP = ['admin', 'admin/*', 'livewire/*', 'filament/*', 'storage/*'];

    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Str::random(32);
        Vite::useCspNonce($nonce);

        $response = $next($request);
        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure() && app()->isProduction()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $isHtml = str_contains((string) $headers->get('Content-Type'), 'text/html');

        if ($isHtml && ! $request->is(...self::NO_CSP)) {
            $headers->set('Content-Security-Policy', $this->policy($nonce, $request->isSecure()));
        }

        return $response;
    }

    private function policy(string $nonce, bool $secure): string
    {
        $directives = [
            'default-src' => ["'self'"],
            'script-src' => ["'self'", "'nonce-{$nonce}'", 'https://challenges.cloudflare.com', 'https://www.googletagmanager.com'],
            // Inline style attributes (animation delays) need 'unsafe-inline' for styles only.
            'style-src' => ["'self'", "'unsafe-inline'", 'https://fonts.googleapis.com'],
            'font-src' => ["'self'", 'https://fonts.gstatic.com'],
            'img-src' => ["'self'", 'data:', 'https://i.ytimg.com', 'https://*.google-analytics.com', 'https://*.googletagmanager.com'],
            'frame-src' => ['https://www.google.com', 'https://www.youtube-nocookie.com', 'https://www.facebook.com', 'https://challenges.cloudflare.com'],
            'connect-src' => ["'self'", 'https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com', 'https://challenges.cloudflare.com'],
            'form-action' => ["'self'"],
            'base-uri' => ["'self'"],
            'object-src' => ["'none'"],
            'frame-ancestors' => ["'self'"],
        ];

        $policy = collect($directives)->map(fn (array $v, string $k) => $k.' '.implode(' ', $v))->implode('; ');

        return $secure ? $policy.'; upgrade-insecure-requests' : $policy;
    }
}
