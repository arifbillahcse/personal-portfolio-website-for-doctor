<?php

namespace App\Http\Controllers\Site;

use App\Enums\QualificationType;
use App\Http\Controllers\Controller;
use App\Models\Chamber;
use App\Models\Faq;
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
            'services' => $services,
            'featuredServices' => $services->where('is_featured', true)->values(),
            'chambers' => Chamber::published()->ordered()->get(),
            'videos' => Video::published()->ordered()->where('is_featured', true)->limit(3)->get(),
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
        return view('site.reviews', ['reviews' => Testimonial::published()->ordered()->get()]);
    }

    public function faq(): View
    {
        return view('site.faq', ['faqs' => Faq::published()->ordered()->get()]);
    }
}
