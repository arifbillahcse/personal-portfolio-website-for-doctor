<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

final class Locales
{
    /** @return list<string> */
    public static function codes(): array
    {
        return array_keys(config('site.locales'));
    }

    public static function default(): string
    {
        return config('site.default_locale');
    }

    /** URL prefix for a locale: '' for the default locale, 'bn' otherwise. */
    public static function prefix(string $locale): string
    {
        return $locale === self::default() ? '' : $locale;
    }

    /**
     * URL of a named site route in a given locale.
     * Routes are registered once per locale as "{locale}.{name}".
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function route(string $name, array $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route("{$locale}.{$name}", $parameters);
    }

    /**
     * The current page in another locale (for the language switcher and
     * hreflang tags). Falls back to that locale's homepage.
     */
    public static function switchUrl(string $locale): string
    {
        $current = Route::current();
        $name = $current?->getName();

        if ($name && str_contains($name, '.')) {
            $target = $locale.'.'.substr($name, strpos($name, '.') + 1);
            if (Route::has($target)) {
                return route($target, $current->parameters());
            }
        }

        return route("{$locale}.home");
    }
}
