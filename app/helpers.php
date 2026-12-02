<?php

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
