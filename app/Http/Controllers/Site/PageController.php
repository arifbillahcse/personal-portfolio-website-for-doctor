<?php

namespace App\Http\Controllers\Site;

use App\Enums\QualificationType;
use App\Http\Controllers\Controller;
use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $qualifications = Qualification::published()->ordered()->get();
        $fellowships = $qualifications->where('type', QualificationType::Fellowship)->values();
        $services = Service::published()->ordered()->get();
        $reviews = Testimonial::published()->ordered()->get();

        return view('site.home', [
            'qualifications' => $qualifications,
            'fellowships' => $fellowships,
            'heroFacts' => $this->heroFacts($fellowships),
            'featuredServices' => $services->where('is_featured', true)->values(),
            // The About section's "areas of expertise" tiles: the first six services.
            'expertise' => $services->take(6)->values(),
            'chambers' => Chamber::published()->ordered()->get(),
            'videos' => $this->homeVideos(),
            // Patient stories: up to eight turn in the featured card; the average counts them all.
            'reviews' => $reviews->take(8)->values(),
            // Until the first one is published, labelled sample cards (lang: reviews.samples) take their place.
            'sampleReviews' => $reviews->isEmpty()
                ? collect(__('site.reviews.samples'))->map(fn (array $sample) => (object) [...$sample, 'locale' => app()->getLocale()])->all()
                : [],
            ...$this->ratingSummary($reviews),
        ]);
    }

    public function about(): View
    {
        $qualifications = Qualification::published()->ordered()->get();

        return view('site.about', [
            'qualifications' => $qualifications,
            'fellowships' => $qualifications->where('type', QualificationType::Fellowship)->values(),
            'positions' => Position::published()->ordered()->get(),
        ]);
    }

    public function chamber(): View
    {
        return view('site.chamber', [
            'chambers' => Chamber::published()->ordered()->get(),
            'faqs' => Faq::published()->ordered()->get(),
        ]);
    }

    /** The videos page was retired; its address now points at the gallery. Videos stay on the homepage. */
    public function videos(): RedirectResponse
    {
        return redirect(localized_route('gallery'), 301);
    }

    public function reviews(): View
    {
        $reviews = Testimonial::published()->ordered()->get();

        return view('site.reviews', ['reviews' => $reviews, ...$this->ratingSummary($reviews)]);
    }

    /**
     * The facts under the hero buttons: the years in practice ("45+" over "Years of experience")
     * when "In practice since" is set, the first two fellowships ("FRCP" over "Edin") and the
     * first published position marked "Highlight on homepage" ("Director" over "Former · NIDCH").
     *
     * @param  Collection<int, Qualification>  $fellowships
     * @return list<array{value: string, label: string}>
     */
    private function heroFacts(Collection $fellowships): array
    {
        // "FRCP (Edin)" -> ["FRCP", "Edin"]; text without brackets keeps an empty second part.
        $split = fn (string $text): array => preg_match('/^(.*?)\s*\((.*)\)$/u', $text, $m) ? [$m[1], $m[2]] : [$text, ''];

        $facts = [];
        if ($years = DoctorProfile::current()->yearsInPractice()) {
            $facts[] = ['value' => local_digits($years).'+', 'label' => __('site.hero.years')];
        }

        foreach ($fellowships->take(2) as $fellowship) {
            [$value, $label] = $split((string) $fellowship->abbreviation);
            $facts[] = ['value' => $value, 'label' => $label];
        }

        $post = Position::published()->where('is_highlighted', true)->ordered()->first();
        if ($post) {
            [$value, $note] = $split((string) $post->title);
            // The institution in short: the acronym in brackets in its English name ("NIDCH"),
            // else its name up to the first comma.
            $place = preg_match('/\(([^)]+)\)/u', (string) $post->getTranslation('institution', 'en'), $m)
                ? $m[1]
                : Str::before((string) $post->institution, ',');
            $facts[] = ['value' => $value, 'label' => implode(' · ', array_filter([Str::ucfirst($note), $place]))];
        }

        return $facts;
    }

    /**
     * The average star rating of the given reviews and how many carry one.
     *
     * @param  Collection<int, Testimonial>  $reviews
     * @return array{average: float|null, ratedCount: int}
     */
    private function ratingSummary(Collection $reviews): array
    {
        $rated = $reviews->whereNotNull('rating');

        return [
            'average' => $rated->isNotEmpty() ? round($rated->avg('rating'), 1) : null,
            'ratedCount' => $rated->count(),
        ];
    }

    public function gallery(): View
    {
        return view('site.gallery', [
            'items' => GalleryItem::published()->ordered()->with('media')->get()
                ->filter(fn (GalleryItem $item) => $item->getFirstMedia('image') !== null)
                ->values(),
        ]);
    }

    /** Featured videos, or the latest ones if none are featured yet. */
    private function homeVideos()
    {
        $featured = Video::published()->ordered()->where('is_featured', true)->limit(3)->get();

        return $featured->isNotEmpty() ? $featured : Video::published()->ordered()->limit(3)->get();
    }

    public function faq(): View
    {
        return view('site.faq', ['faqs' => Faq::published()->ordered()->get()]);
    }
}
