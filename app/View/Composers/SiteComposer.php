<?php

namespace App\View\Composers;

use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\Qualification;
use App\Settings\GeneralSettings;
use App\Settings\SeoSettings;
use App\Support\BangladeshPhone;
use App\Support\ChamberHours;
use App\Support\Locales;
use Illuminate\View\View;

/**
 * Data every public page needs: the doctor, contact settings, the main
 * chamber and its live status. Resolved once per request.
 */
class SiteComposer
{
    public function compose(View $view): void
    {
        // Cache per request (layout + partials all compose), never across requests.
        $attributes = request()->attributes;

        if (! $attributes->has('site.shared')) {
            $attributes->set('site.shared', $this->build());
        }

        $view->with($attributes->get('site.shared'));
    }

    /** @return array<string, mixed> */
    private function build(): array
    {
        $locale = app()->getLocale();
        $chamber = Chamber::published()->ordered()->first();
        $general = app(GeneralSettings::class);

        return [
            'locale' => $locale,
            'otherLocales' => collect(config('site.locales'))->except($locale),
            'doctor' => DoctorProfile::current(),
            'general' => $general,
            'seo' => app(SeoSettings::class),
            'mainChamber' => $chamber,
            'chamberStatus' => $chamber ? ChamberHours::status($chamber, now(), $locale) : null,
            'chamberHours' => $chamber ? ChamberHours::summary($chamber, $locale) : [],
            'chamberClosed' => $chamber ? ChamberHours::closedDays($chamber, $locale) : [],
            'phones' => array_values(array_filter([$general->primary_phone, $general->secondary_phone])),
            'landlines' => array_values(array_filter(array_map(BangladeshPhone::normalizeLandline(...), $general->landline_phones))),
            'defaultLocale' => Locales::default(),
            'siteQualifications' => Qualification::published()->ordered()->get(),
        ];
    }
}
