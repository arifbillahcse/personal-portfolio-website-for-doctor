<?php

namespace App\Http\Controllers\Site;

use App\Enums\QualificationType;
use App\Http\Controllers\Controller;
use App\Models\Chamber;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $qualifications = Qualification::published()->ordered()->get();
        $services = Service::published()->ordered()->get();

        return view('site.home', [
            'qualifications' => $qualifications,
            'fellowships' => $qualifications->where('type', QualificationType::Fellowship)->values(),
            'positions' => Position::published()->ordered()->get(),
            'featuredServices' => $services->where('is_featured', true)->values(),
            'moments' => GalleryItem::published()
                ->whereHas('media', fn ($query) => $query->where('collection_name', 'image'))
                ->ordered()->with('media')->limit(5)->get(),
            'chambers' => Chamber::published()->ordered()->get(),
            'videos' => $this->homeVideos(),
            'reviews' => Testimonial::published()->ordered()->limit(8)->get(),
            'faqs' => Faq::published()->ordered()->limit(6)->get(),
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

    public function videos(): View
    {
        return view('site.videos', ['videos' => Video::published()->ordered()->get()]);
    }

    public function reviews(): View
    {
        $reviews = Testimonial::published()->ordered()->get();
        $rated = $reviews->whereNotNull('rating');

        return view('site.reviews', [
            'reviews' => $reviews,
            'average' => $rated->isNotEmpty() ? round($rated->avg('rating'), 1) : null,
            'ratedCount' => $rated->count(),
        ]);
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
