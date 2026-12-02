<?php

namespace App\Support\Seo;

use App\Models\Article;
use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\Faq;
use App\Models\Qualification;
use App\Models\Service;
use App\Models\Video;
use App\Settings\GeneralSettings;
use App\Support\BangladeshPhone;
use App\Support\Locales;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

/**
 * schema.org JSON-LD for search engines.
 *
 * Every page carries the doctor (Physician) and the website; individual
 * pages add breadcrumbs, condition pages, articles, FAQs or videos.
 * Deliberately no AggregateRating: Google ignores self-published review
 * stars for businesses, and showing them can count as spam.
 */
final class JsonLd
{
    /** Stable IDs so all pages describe the same entities. */
    public static function physicianId(): string
    {
        return rtrim(route(Locales::default().'.home'), '/').'/#physician';
    }

    public static function websiteId(): string
    {
        return rtrim(route(Locales::default().'.home'), '/').'/#website';
    }

    /** @param  array<string, mixed>|list<array<string, mixed>>  $data */
    public static function script(array $data): HtmlString
    {
        $json = json_encode(
            ['@context' => 'https://schema.org', ...(array_is_list($data) ? ['@graph' => $data] : $data)],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR,
        );

        return new HtmlString('<script type="application/ld+json">'.$json.'</script>');
    }

    /** @return list<array<string, mixed>> */
    public static function site(DoctorProfile $doctor, ?Chamber $chamber, GeneralSettings $general, Collection $qualifications): array
    {
        $locale = app()->getLocale();
        $phones = array_values(array_filter([$general->primary_phone, $general->secondary_phone]));

        $physician = array_filter([
            '@type' => 'Physician',
            '@id' => self::physicianId(),
            'name' => $doctor->fullName(),
            'alternateName' => collect(Locales::codes())
                ->map(fn ($l) => trim($doctor->getTranslation('title_prefix', $l, false).' '.$doctor->getTranslation('name', $l, false)))
                ->filter()->unique()->reject(fn ($n) => $n === $doctor->fullName())->values()->all() ?: null,
            'description' => $doctor->short_bio ?: null,
            'url' => route($locale.'.home'),
            'image' => $doctor->portraitUrl('large'),
            'medicalSpecialty' => 'Pulmonary',
            'telephone' => $phones ? BangladeshPhone::toE164($phones[0]) : null,
            'availableLanguage' => ['bn', 'en'],
            'priceRange' => null,
            'sameAs' => array_values(array_filter([$general->facebook_url, $general->youtube_url])) ?: null,
            'hasCredential' => $qualifications->map(fn (Qualification $q) => array_filter([
                '@type' => 'EducationalOccupationalCredential',
                'name' => $q->getTranslation('title', 'en'),
                'credentialCategory' => $q->type->value,
                'recognizedBy' => $q->getTranslation('awarding_body', 'en', false)
                    ? ['@type' => 'Organization', 'name' => $q->getTranslation('awarding_body', 'en')]
                    : null,
            ]))->values()->all() ?: null,
        ]);

        if ($chamber) {
            $physician['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => trim(($chamber->getTranslation('room', 'en', false) ? $chamber->getTranslation('room', 'en').', ' : '').$chamber->getTranslation('address', 'en')),
                'addressLocality' => 'Dhaka',
                'addressCountry' => 'BD',
            ];
            if ($chamber->latitude && $chamber->longitude) {
                $physician['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => (float) $chamber->latitude, 'longitude' => (float) $chamber->longitude];
            }
            if ($chamber->map_url) {
                $physician['hasMap'] = $chamber->map_url;
            }
            $physician['openingHoursSpecification'] = self::openingHours($chamber);
        }

        return [
            [
                '@type' => 'WebSite',
                '@id' => self::websiteId(),
                'url' => route(Locales::default().'.home'),
                'name' => $doctor->fullName(),
                'inLanguage' => Locales::codes(),
                'publisher' => ['@id' => self::physicianId()],
            ],
            $physician,
        ];
    }

    /** @return list<array<string, mixed>> */
    public static function openingHours(Chamber $chamber): array
    {
        $names = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $grouped = [];

        foreach ($chamber->schedule ?? [] as $slot) {
            $hours = $chamber->hoursFor((int) $slot['day']);
            $key = $hours['opens'].'-'.$hours['closes'];
            $grouped[$key] ??= ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => [], 'opens' => $hours['opens'], 'closes' => $hours['closes']];
            $grouped[$key]['dayOfWeek'][] = $names[(int) $slot['day']];
        }

        return array_values($grouped);
    }

    /** @param  array<string, string|null>  $crumbs  label => url (null for the current page) */
    public static function breadcrumbs(array $crumbs): array
    {
        $items = [['name' => __('site.home'), 'url' => localized_route('home')]];
        foreach ($crumbs as $label => $url) {
            $items[] = ['name' => $label, 'url' => $url ?? url()->current()];
        }

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ], $items, array_keys($items)),
        ];
    }

    public static function service(Service $service): array
    {
        return array_filter([
            '@type' => 'MedicalWebPage',
            'url' => url()->current(),
            'name' => $service->seo_title ?: $service->title,
            'description' => $service->seo_description ?: $service->summary,
            'inLanguage' => app()->getLocale(),
            'about' => ['@type' => 'MedicalCondition', 'name' => $service->getTranslation('title', 'en')],
            'lastReviewed' => $service->reviewed_at?->toDateString(),
            'reviewedBy' => $service->reviewed_at ? ['@id' => self::physicianId()] : null,
            'isPartOf' => ['@id' => self::websiteId()],
        ]);
    }

    public static function article(Article $article): array
    {
        return array_filter([
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $article->seo_description ?: $article->excerpt,
            'url' => url()->current(),
            'inLanguage' => app()->getLocale(),
            'datePublished' => $article->published_at?->toAtomString(),
            'dateModified' => $article->updated_at?->toAtomString(),
            'image' => $article->imageUrl('cover', 'large'),
            'author' => ['@id' => self::physicianId()],
            'publisher' => ['@id' => self::physicianId()],
            'isPartOf' => ['@id' => self::websiteId()],
        ]);
    }

    /** @param  Collection<int, Faq>  $faqs */
    public static function faq(Collection $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
            ])->values()->all(),
        ];
    }

    /** @param  Collection<int, Video>  $videos  only YouTube videos qualify (they have thumbnails) */
    public static function videos(Collection $videos): array
    {
        return $videos->filter(fn (Video $v) => $v->external_id)->map(fn (Video $v) => array_filter([
            '@type' => 'VideoObject',
            'name' => $v->title,
            'description' => $v->description ?: $v->title,
            'thumbnailUrl' => $v->thumbnailUrl(),
            'uploadDate' => ($v->recorded_at ?? $v->created_at)?->toDateString(),
            'embedUrl' => 'https://www.youtube.com/embed/'.$v->external_id,
            'contentUrl' => $v->url,
        ]))->values()->all();
    }
}
