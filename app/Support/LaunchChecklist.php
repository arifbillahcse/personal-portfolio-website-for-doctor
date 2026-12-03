<?php

namespace App\Support;

use App\Enums\ArticleStatus;
use App\Filament\Pages\ManageGeneralSettings;
use App\Filament\Pages\ManageSeoSettings;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\ChamberResource;
use App\Filament\Resources\DoctorProfileResource;
use App\Filament\Resources\ServiceResource;
use App\Models\Article;
use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\Service;
use App\Settings\GeneralSettings;
use App\Settings\SeoSettings;

/**
 * Content to-dos before (and soon after) launch, shown on the admin
 * dashboard with a link to where each one is fixed. Server-side checks
 * stay in `php artisan site:check`.
 */
final class LaunchChecklist
{
    /** @return list<array{label: string, done: bool, hint: string, url: string}> */
    public static function items(): array
    {
        $general = app(GeneralSettings::class);
        $unreviewed = Service::published()->whereNull('reviewed_at')->count();
        $chamber = Chamber::published()->ordered()->first();
        $drafts = Article::where('status', ArticleStatus::Draft)->count();
        $live = Article::live()->count();

        return [
            [
                'label' => 'Professional portrait uploaded',
                'done' => DoctorProfile::current()->getFirstMedia('portrait') !== null,
                'hint' => 'The site still shows the photo cropped from the flyer.',
                'url' => DoctorProfileResource::getUrl('index'),
            ],
            [
                'label' => 'Condition pages checked by the doctor',
                'done' => $unreviewed === 0,
                'hint' => "{$unreviewed} page(s) still need the doctor's review date.",
                'url' => ServiceResource::getUrl('index'),
            ],
            [
                'label' => 'First health articles published',
                'done' => $live > 0,
                'hint' => "{$drafts} draft(s) waiting: preview, review and publish.",
                'url' => ArticleResource::getUrl('index'),
            ],
            [
                'label' => 'Staff email for new serial requests',
                'done' => array_filter($general->notification_emails) !== [],
                'hint' => 'Nobody is emailed when a patient sends a request.',
                'url' => ManageGeneralSettings::getUrl(),
            ],
            [
                'label' => 'WhatsApp number',
                'done' => filled($general->whatsapp_number),
                'hint' => 'The WhatsApp button is hidden until a number is set.',
                'url' => ManageGeneralSettings::getUrl(),
            ],
            [
                'label' => 'Google reviews link (for the QR poster)',
                'done' => filled($general->google_reviews_url),
                'hint' => 'Needed for the review QR poster at the chamber.',
                'url' => ManageGeneralSettings::getUrl(),
            ],
            [
                'label' => 'Chamber map location',
                'done' => $chamber && $chamber->latitude && $chamber->longitude,
                'hint' => 'Add latitude/longitude so Google shows the right spot.',
                'url' => $chamber ? ChamberResource::getUrl('edit', ['record' => $chamber]) : ChamberResource::getUrl('index'),
            ],
            [
                'label' => 'Google indexing switched on (at launch)',
                'done' => app(SeoSettings::class)->allow_indexing,
                'hint' => 'Switch on only when the site is live on its real domain.',
                'url' => ManageSeoSettings::getUrl(),
            ],
        ];
    }
}
