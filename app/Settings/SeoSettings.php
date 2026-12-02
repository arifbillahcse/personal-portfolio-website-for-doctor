<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Site-wide search engine settings (Admin → Settings → SEO).
 */
class SeoSettings extends Settings
{
    /**
     * Kept OFF until launch so a staging copy never gets indexed.
     * When off, every page sends "noindex, nofollow".
     */
    public bool $allow_indexing;

    public string $default_title_en;

    public string $default_title_bn;

    public string $default_description_en;

    public string $default_description_bn;

    public ?string $google_site_verification;

    public ?string $ga4_measurement_id;

    public static function group(): string
    {
        return 'seo';
    }

    public function title(?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'bn' ? $this->default_title_bn : $this->default_title_en;
    }

    public function description(?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'bn' ? $this->default_description_bn : $this->default_description_en;
    }
}
