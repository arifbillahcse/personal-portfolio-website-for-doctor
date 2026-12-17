<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Enums\TestimonialSource;
use App\Enums\VideoPlatform;
use App\Models\Article;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use App\Settings\GeneralSettings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    public static function pages(): array
    {
        $paths = ['', 'about', 'services', 'services/asthma', 'chamber', 'gallery', 'reviews', 'articles', 'faq', 'appointment'];
        $cases = [];
        foreach ($paths as $path) {
            $cases["en /$path"] = ['/'.$path, 'en'];
            $cases["bn /bn/$path"] = [rtrim('/bn/'.$path, '/'), 'bn'];
        }

        return $cases;
    }

    #[DataProvider('pages')]
    public function test_every_page_renders_in_both_languages(string $url, string $locale): void
    {
        $this->get($url)
            ->assertOk()
            ->assertSee('<html lang="'.$locale.'">', false)
            ->assertSee($locale === 'bn' ? 'এ.কে.এম মোস্তফা হোসেন' : 'A.K.M. Mustafa Hussain');
    }

    public function test_service_page_links_to_its_translation(): void
    {
        $this->get('/services/copd')
            ->assertOk()
            ->assertSee('Breathing support and long-term care plans for COPD.')
            ->assertSee('hreflang="bn" href="'.url('/bn/services/copd').'"', false);
    }

    public function test_hidden_or_unknown_content_is_not_found(): void
    {
        Service::where('slug', 'copd')->update(['is_published' => false]);

        $this->get('/services/copd')->assertNotFound();
        $this->get('/services/does-not-exist')->assertNotFound();
        $this->get('/no-such-page')->assertNotFound()->assertSee('Page not found');
    }

    public function test_home_shows_live_chamber_hours_and_status(): void
    {
        $this->travelTo(now()->parse('2026-12-05 17:00', 'Asia/Dhaka')); // Saturday, open

        $this->get('/')->assertSee('Sat – Thu · 4 PM – 9 PM')->assertSee('Chamber open now · until 9 PM');
        $this->get('/bn')->assertSee('শনি – বৃহঃ · বিকাল ৪টা – রাত ৯টা');
    }

    public function test_only_consented_published_reviews_appear(): void
    {
        Testimonial::create(['display_name' => 'Shown Patient', 'body' => 'Very caring.', 'source' => TestimonialSource::Google, 'consent_given' => true, 'is_published' => true]);
        Testimonial::create(['display_name' => 'Hidden Patient', 'body' => 'No consent.', 'source' => TestimonialSource::Google, 'consent_given' => false, 'is_published' => true]);

        $this->get('/reviews')->assertSee('Shown Patient')->assertDontSee('Hidden Patient');
        $this->get('/')->assertSee('Shown Patient')->assertDontSee('Hidden Patient');
    }

    public function test_videos_render_as_click_to_play_facades(): void
    {
        Video::create(['platform' => VideoPlatform::YouTube, 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'title' => ['en' => 'Asthma talk'], 'is_featured' => true]);

        $html = $this->get('/')
            ->assertSee('Asthma talk')
            ->assertSee('data-video-id="dQw4w9WgXcQ"', false)
            ->getContent();
        // The player loads only on click (the chamber map is the page's only iframe).
        $this->assertDoesNotMatchRegularExpression('/<iframe[^>]*youtube/i', $html);
    }

    public function test_the_videos_page_is_retired_and_the_gallery_takes_its_place(): void
    {
        $this->get('/videos')->assertStatus(301)->assertRedirect(url('/gallery'));
        $this->get('/bn/videos')->assertStatus(301)->assertRedirect(url('/bn/gallery'));

        $nav = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('<a href="'.url('/gallery').'" >Gallery</a>', str_replace('  ', ' ', $nav));
        $this->assertStringNotContainsString('>Videos</a>', $nav);

        $this->get('/gallery')->assertOk()
            ->assertSee('<section class="page-hero phx phx-album" data-motion>', false)
            ->assertSee('<b>FRCP</b><span>Fellow, Royal College of Physicians</span>', false)
            ->assertSee('10 photos');
        $this->get('/bn/gallery')->assertOk()->assertSee('১০টি ছবি');
    }

    public function test_only_live_articles_are_listed_and_html_is_sanitised(): void
    {
        Article::create(['slug' => 'live-one', 'title' => ['en' => 'Inhaler technique'], 'body' => ['en' => '<p>Shake well.</p><script>alert(1)</script><img src=x onerror="alert(2)">'], 'status' => ArticleStatus::Published, 'published_at' => now()->subDay()]);
        Article::create(['slug' => 'draft-one', 'title' => ['en' => 'Draft piece'], 'status' => ArticleStatus::Draft, 'published_at' => now()->subDay()]);
        Article::create(['slug' => 'future-one', 'title' => ['en' => 'Scheduled piece'], 'status' => ArticleStatus::Published, 'published_at' => now()->addWeek()]);

        $this->get('/articles')->assertSee('Inhaler technique')->assertDontSee('Draft piece')->assertDontSee('Scheduled piece');
        $this->get('/articles/live-one')->assertOk()->assertSee('Shake well.')->assertDontSee('<script>alert(1)', false)->assertDontSee('onerror', false);
        $this->get('/articles/draft-one')->assertNotFound();
        $this->get('/articles/future-one')->assertNotFound();
    }

    public function test_whatsapp_button_only_when_a_number_is_set(): void
    {
        $this->get('/')->assertDontSee('wa.me', false);

        $general = app(GeneralSettings::class);
        $general->whatsapp_number = '01790118855';
        $general->save();

        $this->get('/')->assertSee('https://wa.me/8801790118855', false);
    }
}
