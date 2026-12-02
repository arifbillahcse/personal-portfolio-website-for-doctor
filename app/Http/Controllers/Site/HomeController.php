<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('site.home', [
            'doctor' => DoctorProfile::current(),
            'qualifications' => Qualification::published()->ordered()->get(),
            'positions' => Position::published()->where('is_highlighted', true)->ordered()->get(),
            'services' => Service::published()->ordered()->get(),
            'chamber' => Chamber::published()->ordered()->first(),
        ]);
    }
}
