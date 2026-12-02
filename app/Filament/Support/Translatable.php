<?php

namespace App\Filament\Support;

use App\Support\Locales;
use Closure;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

/**
 * Helpers for spatie/laravel-translatable fields in Filament.
 *
 * Translatable columns hold JSON like {"en": "...", "bn": "..."}. Filament
 * fills fields named "title.en" / "title.bn" straight from that array, and
 * spatie stores the array back on save, so no extra glue is needed.
 */
final class Translatable
{
    /**
     * One tab per site language. The closure receives the locale code and
     * whether it is the default locale (use that to make fields required:
     * missing translations fall back to the default language on the site).
     *
     * @param  Closure(string $locale, bool $isDefault): array<int, mixed>  $fields
     */
    public static function tabs(Closure $fields, string $label = 'Content'): Tabs
    {
        $tabs = [];

        foreach (config('site.locales') as $code => $meta) {
            $isDefault = $code === Locales::default();
            $tabs[] = Tab::make($meta['name'])
                ->label($meta['name'].($isDefault ? ' (required)' : ' (optional — falls back to '.config('site.locales.'.Locales::default().'.name').')'))
                ->schema($fields($code, $isDefault));
        }

        return Tabs::make($label)->tabs($tabs)->columnSpanFull();
    }

    /**
     * Table search across every language of the given JSON columns.
     *
     * @param  list<string>  $columns
     * @return Closure(Builder, string): Builder
     */
    public static function search(array $columns): Closure
    {
        return function (Builder $query, string $search) use ($columns): Builder {
            return $query->where(function (Builder $q) use ($columns, $search) {
                foreach ($columns as $column) {
                    foreach (Locales::codes() as $locale) {
                        $q->orWhere("{$column}->{$locale}", 'like', "%{$search}%");
                    }
                }
            });
        };
    }
}
