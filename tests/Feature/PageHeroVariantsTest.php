<?php

namespace Tests\Feature;

use App\Models\Chamber;
use App\Models\Qualification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/** Each main inner page opens with its own banner picture (resources/views/site/partials/page-hero/). */
class PageHeroVariantsTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_page_gets_its_banner(): void
    {
        foreach ([
            '/about' => 'portrait',
            '/services' => 'xray',
            '/chamber' => 'photo',
            '/videos' => 'air',
            '/faq' => 'air',
            '/articles' => 'breath',
        ] as $url => $variant) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('<section class="page-hero phx phx-'.$variant.'"', $html, $url);
            $this->assertSame(1, substr_count($html, '<h1 '), $url);
            // The words stay the same on every banner: breadcrumb, live status and the call link.
            $this->assertStringContainsString('<ol class="breadcrumb">', $html, $url);
            $this->assertStringContainsString('class="ph-call" href="tel:', $html, $url);
            $this->assertStringNotContainsString('page-hero-grid', $html, $url);
        }
    }

    public function test_other_pages_keep_the_plain_banner(): void
    {
        $html = $this->get('/appointment')->assertOk()->getContent();

        $this->assertStringContainsString('<section class="page-hero">', $html);
        $this->assertStringContainsString('page-hero-grid', $html);
        $this->assertStringNotContainsString('phx', $html);
    }

    public function test_the_about_banner_rises_word_by_word_beside_the_about_photo(): void
    {
        $html = $this->get('/about')->assertOk()->getContent();

        $this->assertStringContainsString('<h1 class="page-title is-words"><span class="w"><span style="--wi:0">Prof.</span></span>', $html);
        $this->assertMatchesRegularExpression('#<span class="w"><em style="--wi:\d+">[^<]+</em></span></h1>#', $html);
        $this->assertStringContainsString('class="status status-light', $html);
        $this->assertStringContainsString('assets/img/about-photo.webp', $html);
        $this->assertStringContainsString('data-ring="372"', $html);

        // The credentials band repeats what the page lists in full, so screen readers skip it.
        $first = Qualification::published()->ordered()->first();
        $this->assertStringContainsString('<div class="ticker phx-portrait-band" aria-hidden="true">', $html);
        $this->assertStringContainsString('<li><strong>'.e($first->abbreviation).'</strong>', $html);
    }

    public function test_the_services_banner_is_an_x_ray_lightbox(): void
    {
        $this->get('/services')->assertOk()
            ->assertSee('<svg class="phx-xray-chest" viewBox="70 10 260 352" data-chest></svg>', false)
            ->assertSee('Chest X-ray · PA view');
        $this->get('/bn/services')->assertOk()->assertSee('বুকের এক্স-রে · পিএ ভিউ');
    }

    public function test_the_chamber_banner_names_the_main_chamber_and_its_room(): void
    {
        $chamber = Chamber::published()->ordered()->first();
        $chamber->update(['name' => ['en' => 'Medinova Medical — Malibagh Branch', 'bn' => 'মেডিনোভা — মালিবাগ শাখা'], 'room' => ['en' => 'Room 610 (Lift 5)', 'bn' => 'রুম-৬১০']]);

        $html = $this->get('/chamber')->assertOk()->getContent();
        $this->assertStringContainsString('assets/img/visit/consultation.webp', $html);
        $this->assertStringContainsString('<b>Medinova Medical</b><small>Malibagh Branch</small>', $html);
        $this->assertStringContainsString('<b>Room 610 (Lift 5)</b>', $html);
        $this->assertStringContainsString('<small>'.e(trim(Str::before($chamber->address, ','))).'</small>', $html);

        $this->get('/bn/chamber')->assertOk()->assertSee('<b>মেডিনোভা</b><small>মালিবাগ শাখা</small>', false);
    }

    public function test_the_air_banner_draws_on_a_canvas(): void
    {
        foreach (['/videos', '/faq'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('<canvas class="phx-air-canvas" data-airflow></canvas>', false)
                ->assertSee('Air in · oxygen to every alveolus');
        }
    }

    public function test_the_health_tips_banner_guides_a_breath_in_both_languages(): void
    {
        $this->get('/articles')->assertOk()
            ->assertSee('data-breath data-in="in" data-hold="hold" data-out="out"', false)
            ->assertSee('<b class="phx-breath-word">in</b><em class="phx-breath-count">4</em>', false)
            ->assertSee('Inhale 4s');

        $this->get('/bn/articles')->assertOk()
            ->assertSee('data-in="নিন" data-hold="ধরে রাখুন" data-out="ছাড়ুন"', false)
            ->assertSee('<em class="phx-breath-count">৪</em>', false)
            ->assertSee('শ্বাস নিন ৪ সে.');
    }
}
