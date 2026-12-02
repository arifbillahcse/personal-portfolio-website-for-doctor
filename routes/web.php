<?php

use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site, once per language
|--------------------------------------------------------------------------
|
| routes/site.php is registered for every locale in config/site.php.
| The default locale has no prefix ("/"), others do ("/bn").
| Route names are prefixed with the locale: "en.home", "bn.home".
| Use localized_route('home') in views.
|
| The admin panel (/admin) is registered by Filament.
|
*/

foreach (Locales::codes() as $locale) {
    Route::middleware(SetLocale::class.':'.$locale)
        ->prefix(Locales::prefix($locale))
        ->name($locale.'.')
        ->group(base_path('routes/site.php'));
}
