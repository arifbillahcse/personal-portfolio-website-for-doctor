<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;

/**
 * Trusts the reverse proxies listed in config/site.php (TRUSTED_PROXIES),
 * read at request time so it also works with `php artisan config:cache`.
 *
 * Behind Cloudflare, set TRUSTED_PROXIES=* only if the server firewall
 * accepts web traffic from Cloudflare's IP ranges alone; otherwise
 * visitors could fake their IP and slip past the form rate limits.
 */
class TrustProxies extends Middleware
{
    protected function proxies()
    {
        $proxies = config('site.trusted_proxies');

        if ($proxies === null || $proxies === '' || $proxies === '*') {
            return $proxies === '*' ? '*' : null;
        }

        return array_map('trim', explode(',', $proxies));
    }
}
