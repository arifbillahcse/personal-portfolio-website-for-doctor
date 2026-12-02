<?php

use App\Support\Bangla;
use App\Support\Locales;

if (! function_exists('localized_route')) {
    /**
     * route() for the public site, in the current (or given) locale.
     *
     * @param  array<string, mixed>  $parameters
     */
    function localized_route(string $name, array $parameters = [], ?string $locale = null): string
    {
        return Locales::route($name, $parameters, $locale);
    }
}

if (! function_exists('asset_v')) {
    /**
     * asset() with a cache-busting version from the file's modification
     * time, so browsers fetch new CSS/JS right after a deploy.
     */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('local_digits')) {
    /** Digits in the current language: "610" → "৬১০" on Bangla pages. */
    function local_digits(string|int $value): string
    {
        return app()->getLocale() === 'bn' ? Bangla::digits($value) : (string) $value;
    }
}
