<?php

namespace App\Providers;

use App\Http\Controllers\SeoController;
use App\Models\Article;
use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\GalleryItem;
use App\Models\Qualification;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use App\Services\Sms\HttpSmsGateway;
use App\Services\Sms\LogSmsGateway;
use App\Services\Sms\SmsGateway;
use App\Support\ShareCard;
use App\View\Composers\SiteComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsGateway::class, fn () => match (config('sms.driver')) {
            'http' => new HttpSmsGateway(config('sms.http')),
            default => new LogSmsGateway,
        });
    }

    public function boot(): void
    {
        // Catch lazy-loading (N+1) and silently discarded attributes during
        // development and tests; never throws in production.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Rebuild the cached sitemap whenever public content changes.
        foreach ([Service::class, Article::class, Video::class, Testimonial::class, GalleryItem::class] as $model) {
            $model::saved(fn () => SeoController::flush());
            $model::deleted(fn () => SeoController::flush());
        }

        // The share card shows profile, degrees, chamber and the portrait.
        foreach ([DoctorProfile::class, Qualification::class, Chamber::class, Media::class] as $model) {
            $model::saved(fn () => ShareCard::forget());
            $model::deleted(fn () => ShareCard::forget());
        }

        View::composer(['layouts.site', 'site.*', 'errors::404'], SiteComposer::class);

        // Public serial-request form: a few per IP, so a bot cannot flood
        // the reception desk with fake requests.
        // Serial status lookups: enough for a patient, too few to guess
        // reference/phone pairs.
        RateLimiter::for('serial-status', function (Request $request) {
            $tooMany = fn () => back()->withInput()->withErrors(['reference' => __('site.form.err_throttle')]);

            return [
                Limit::perMinute(10)->by('ss:'.$request->ip())->response($tooMany),
                Limit::perDay(60)->by('ss-day:'.$request->ip())->response($tooMany),
            ];
        });

        // Reminder SMS links: plenty for a patient, far too few to guess codes.
        RateLimiter::for('serial-manage', fn (Request $request) => [
            Limit::perMinute(20)->by('sm:'.$request->ip()),
            Limit::perDay(200)->by('sm-day:'.$request->ip()),
        ]);

        RateLimiter::for('appointments', function (Request $request) {
            $tooMany = fn () => back()->withInput()->withErrors(['form' => __('site.form.err_throttle')]);

            return [
                Limit::perMinutes(10, 5)->by('ip:'.$request->ip())->response($tooMany),
                Limit::perDay(20)->by('ip-day:'.$request->ip())->response($tooMany),
            ];
        });
    }
}
