<?php

/*
|--------------------------------------------------------------------------
| Site configuration
|--------------------------------------------------------------------------
|
| Structural settings that change rarely and belong in code. Values the
| client edits (phone numbers, social links, SEO text) live in the
| database via spatie/laravel-settings and are managed in the admin panel.
|
*/

return [

    /*
     * Public languages. The default locale is served without a URL prefix
     * ("/"), every other locale gets one ("/bn"). The keys must also be
     * the keys used inside translatable JSON columns.
     */
    'locales' => [
        'en' => ['name' => 'English', 'native' => 'English', 'hreflang' => 'en'],
        'bn' => ['name' => 'Bangla', 'native' => 'বাংলা', 'hreflang' => 'bn'],
    ],

    'default_locale' => env('SITE_DEFAULT_LOCALE', 'en'),

    /*
     * The chamber timezone. Opening-hours logic ("open now") uses this,
     * independent of the server's timezone.
     */
    'timezone' => env('SITE_TIMEZONE', 'Asia/Dhaka'),

    /*
     * Fonts. `php artisan site:fetch-fonts` downloads them from this URL into
     * public/fonts; until then the site loads them from Google directly.
     */
    'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..600&family=Cormorant+Garamond:ital,wght@0,700;1,700&family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400..700&display=swap',

    /* Shown on error pages, which cannot read the database. */
    'fallback_phone' => env('SITE_FALLBACK_PHONE', '01790118855'),

    /*
     * Reverse proxies whose X-Forwarded-* headers are trusted: comma-separated
     * IPs/CIDRs, or "*" for any (only when the firewall admits Cloudflare's
     * IP ranges alone). Empty = trust none.
     */
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    /*
     * The services page's symptom index ("What are you feeling?"): each common symptom, in
     * order, with the services (by slug) it is most often linked to, as listed under each
     * service's "Common symptoms". Labels are in lang/en/site.php and lang/bn/site.php (symptom_index.items).
     * Services that are unpublished or renamed are skipped; a symptom left with none is hidden.
     */
    'symptom_index' => [
        'cough' => ['chronic-cough', 'tuberculosis', 'copd', 'bronchitis'],
        'breath' => ['asthma', 'copd', 'pleural-effusion', 'chronic-respiratory-diseases'],
        'wheeze' => ['asthma', 'copd', 'bronchitis', 'allergic-respiratory-problems'],
        'fever' => ['pneumonia-lung-infections', 'tuberculosis', 'bronchitis', 'fever-general-medicine'],
        'chest_pain' => ['pneumonia-lung-infections', 'pleural-effusion'],
        'blood' => ['tuberculosis', 'pneumonia-lung-infections'],
        'sweats' => ['tuberculosis'],
        'triggers' => ['allergic-respiratory-problems', 'asthma'],
    ],

    'appointments' => [
        /*
         * Days on which no serial can be requested (0 = Sunday … 6 = Saturday).
         * The chamber is closed on Friday.
         */
        'closed_weekdays' => [5],

        /* How far ahead a patient may request a serial. */
        'max_days_ahead' => (int) env('APPOINTMENT_MAX_DAYS_AHEAD', 30),

        /*
         * Patient data is personal health information. Requests that are
         * finished (completed / cancelled / no-show) are deleted after this
         * many days by the scheduled model:prune command.
         */
        'retention_days' => (int) env('APPOINTMENT_RETENTION_DAYS', 365),
    ],

];
