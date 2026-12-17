<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Enums\TestimonialSource;
use App\Enums\VideoPlatform;
use App\Models\Article;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use App\Settings\SeoSettings;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ServiceContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    private function allowIndexing(bool $allow = true): void
    {
        $seo = app(SeoSettings::class);
        $seo->allow_indexing = $allow;
        $seo->save();
    }

    /** All JSON-LD nodes on a page, flattened out of @graph wrappers. */
    private function schema(TestResponse $response): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $response->getContent(), $m);

        return collect($m[1])->flatMap(function (string $json) {
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

            return $data['@graph'] ?? [$data];
        })->all();
    }

    private function ofType(array $nodes, string $type): ?array
    {
        return collect($nodes)->first(fn ($n) => ($n['@type'] ?? null) === $type);
    }

    public function test_every_page_describes_the_physician_and_website(): void
    {
        $nodes = $this->schema($this->get('/'));
        $physician = $this->ofType($nodes, 'Physician');

        $this->assertNotNull($this->ofType($nodes, 'WebSite'));
        $this->assertSame('Prof. Dr. A.K.M. Mustafa Hussain', $physician['name']);
        $this->assertSame('+8801790118855', $physician['telephone']);
        $this->assertSame('Pulmonary', $physician['medicalSpecialty']);
        $this->assertSame(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'], $physician['openingHoursSpecification'][0]['dayOfWeek']);
        $this->assertSame('16:00', $physician['openingHoursSpecification'][0]['opens']);
        $this->assertCount(6, $physician['hasCredential']);
        $this->assertStringNotContainsString('aggregateRating', $this->get('/')->getContent());
    }

    public function test_condition_pages_have_medical_page_and_breadcrumb_schema(): void
    {
        $nodes = $this->schema($this->get('/services/asthma'));
        $page = $this->ofType($nodes, 'MedicalWebPage');

        $this->assertSame('Asthma & breathlessness', $page['about']['name']);
        $this->assertArrayNotHasKey('lastReviewed', $page, 'not claimed until the doctor has reviewed it');
        $this->assertCount(3, $this->ofType($nodes, 'BreadcrumbList')['itemListElement']);

        Service::where('slug', 'asthma')->update(['reviewed_at' => '2026-12-01']);
        $response = $this->get('/services/asthma');
        $this->assertSame('2026-12-01', $this->ofType($this->schema($response), 'MedicalWebPage')['lastReviewed']);
        $response->assertSee('Medically reviewed by Prof. Dr. A.K.M. Mustafa Hussain on 1 December 2026');
    }

    public function test_faq_and_video_schema(): void
    {
        $faq = $this->ofType($this->schema($this->get('/faq')), 'FAQPage');
        $this->assertCount(4, $faq['mainEntity']);
        $this->assertSame('How do I get a serial?', $faq['mainEntity'][0]['name']);

        Video::create(['platform' => VideoPlatform::YouTube, 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'title' => ['en' => 'Asthma talk']]);
        Video::create(['platform' => VideoPlatform::Facebook, 'url' => 'https://www.facebook.com/watch/?v=1', 'title' => ['en' => 'Facebook talk']]);

        $videos = collect($this->schema($this->get('/')))->where('@type', 'VideoObject');
        $this->assertCount(1, $videos, 'only videos with a thumbnail qualify');
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $videos->first()['embedUrl']);
    }

    public function test_canonical_and_noindex_rules(): void
    {
        $this->get('/')->assertSee('content="noindex, nofollow"', false)->assertDontSee('rel="canonical"', false);

        $this->allowIndexing();

        $this->get('/about')->assertDontSee('noindex', false)->assertSee('<link rel="canonical" href="'.url('/about').'">', false);
        // Empty listing pages stay out of the index but links are followed.
        $this->get('/reviews')->assertSee('content="noindex, follow"', false);
        // The gallery always has the honours photos, so it is indexed.
        $this->get('/gallery')->assertDontSee('noindex', false);
    }

    public function test_robots_txt_follows_the_indexing_switch(): void
    {
        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee("User-agent: *\nDisallow: /", false);

        $this->allowIndexing();

        $this->get('/robots.txt')->assertSee('Disallow: /admin')->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_sitemap_lists_every_page_in_both_languages_with_alternates(): void
    {
        Service::where('slug', 'copd')->update(['is_published' => false]);
        Article::create(['slug' => 'inhaler-technique', 'title' => ['en' => 'Inhalers'], 'status' => ArticleStatus::Published, 'published_at' => now()->subDay()]);
        Article::create(['slug' => 'draft-piece', 'title' => ['en' => 'Draft'], 'status' => ArticleStatus::Draft]);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->assertNotFalse(simplexml_load_string($response->getContent()), 'well-formed XML');
        preg_match_all('#<loc>(.*?)</loc>#', $response->getContent(), $m);
        $locs = collect($m[1]);

        $this->assertTrue($locs->contains(url('/services/asthma')));
        $this->assertTrue($locs->contains(url('/bn/services/asthma')));
        $this->assertTrue($locs->contains(url('/articles/inhaler-technique')));
        $this->assertFalse($locs->contains(url('/services/copd')), 'unpublished');
        $this->assertFalse($locs->contains(url('/articles/draft-piece')), 'draft');
        $this->assertFalse($locs->contains(url('/videos')), 'retired page');
        $this->assertFalse($locs->contains(url('/reviews')), 'empty listing');

        $response->assertSee('hreflang="bn" href="'.url('/bn/services/asthma').'"', false)
            ->assertSee('hreflang="x-default" href="'.url('/services/asthma').'"', false);
    }

    public function test_sitemap_cache_refreshes_when_content_changes(): void
    {
        $this->get('/sitemap.xml')->assertDontSee('/reviews<', false);

        Testimonial::create(['display_name' => 'A Patient', 'body' => 'Very caring.', 'source' => TestimonialSource::Google, 'consent_given' => true, 'is_published' => true]);

        $this->get('/sitemap.xml')->assertSee(url('/reviews').'</loc>', false);
    }

    public function test_service_content_fills_only_empty_fields(): void
    {
        $asthma = Service::firstWhere('slug', 'asthma');
        $this->assertStringContainsString('Spirometry', $asthma->getTranslation('body', 'en'));
        $this->assertStringContainsString('স্পাইরোমেট্রি', $asthma->getTranslation('body', 'bn'));

        $asthma->setTranslation('seo_title', 'en', 'Edited by the client')->save();
        (new ServiceContentSeeder)->run();

        $this->assertSame('Edited by the client', $asthma->fresh()->getTranslation('seo_title', 'en'));
    }

    public function test_seeded_seo_text_fits_the_admin_limits(): void
    {
        foreach (require database_path('content/services.php') as $slug => $fields) {
            foreach (['en', 'bn'] as $locale) {
                $this->assertLessThanOrEqual(70, mb_strlen($fields['seo_title'][$locale]), "$slug $locale title");
                $this->assertLessThanOrEqual(160, mb_strlen($fields['seo_description'][$locale]), "$slug $locale description");
            }
            $this->assertNotNull(Service::firstWhere('slug', $slug), "$slug exists");
        }
    }

    public function test_condition_page_shows_content_and_seo_title(): void
    {
        $this->get('/bn/services/tuberculosis')
            ->assertSee('<title>ঢাকায় যক্ষ্মা (টিবি) বিশেষজ্ঞ | অধ্যাপক ডাঃ এ.কে.এম মোস্তফা হোসেন</title>', false)
            ->assertSee('জাতীয় যক্ষ্মা নিয়ন্ত্রণ কর্মসূচি')
            ->assertSee('<h3>চিকিৎসা</h3>', false)
            ->assertSee('<h2>ধাপে ধাপে আপনার চিকিৎসা</h2>', false)
            ->assertSee('রাতে ঘাম');
    }
}
