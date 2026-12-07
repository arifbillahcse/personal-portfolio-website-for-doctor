<?php

namespace Tests\Feature;

use App\Models\Chamber;
use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class HomeVisitTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_the_four_visit_steps_beside_the_orbit(): void
    {
        $chamber = Chamber::published()->ordered()->first();
        $this->assertNotNull($chamber, 'the seeded site has a chamber');

        $html = $this->get('/')->assertOk()
            ->assertSee('<section class="expect" id="what-to-expect">', false)
            ->assertSee('What to expect at the chamber')
            // The steps: step one lit, the booking button and the gallery link.
            ->assertSee('<li class="ex-step is-on">', false)
            ->assertSee('<span class="ex-num">01</span>', false)
            ->assertSee('A clear plan to go home with')
            ->assertSee('Bring old prescriptions, X-rays and reports.')
            ->assertSee('href="'.url('/appointment').'#serial-form"', false)
            ->assertSee('<a class="ex-link" href="'.url('/gallery').'">', false)
            // The orbit: decorative, with the ticket (real chamber) and a node per step.
            ->assertSee('<div class="ex-orbit" data-orbit aria-hidden="true">', false)
            ->assertSee('<strong class="ex-ticket-no" data-count="12">12</strong>', false)
            ->assertSee('<span class="ex-ticket-meta">'.e(Str::before($chamber->name, ' —')).'</span>', false)
            ->assertSee('Confirmed by phone')
            ->assertSee('<span class="ex-node ex-n1 is-on" style="--i: 0">01<small>Before you come</small></span>', false)
            ->assertSee('<span class="ex-node ex-n4" style="--i: 3">04<small>Before you leave</small></span>', false)
            ->assertDontSee('vs-card', false)
            ->getContent();

        $this->assertSame(4, substr_count($html, '<li class="ex-step'));
        $this->assertSame(4, substr_count($html, '<div class="ex-layer'));
        foreach (['consultation', 'examination', 'plan'] as $photo) {
            $this->assertStringContainsString(asset("assets/img/visit/{$photo}.webp"), $html);
            $this->assertFileExists(public_path("assets/img/visit/{$photo}.webp"));
        }

        $this->get('/bn')->assertOk()
            ->assertSee('চেম্বারে এলে যা যা হবে')
            ->assertSee('<span class="ex-num">০১</span>', false)
            ->assertSee('<strong class="ex-ticket-no" data-count="12">১২</strong>', false)
            ->assertSee('<span class="ex-node ex-n3" style="--i: 2">০৩<small>পরীক্ষা</small></span>', false)
            ->assertSee('আগের প্রেসক্রিপশন, এক্স-রে ও রিপোর্ট সঙ্গে আনুন।')
            ->assertSee('href="'.url('/bn/appointment').'#serial-form"', false)
            ->assertSee('<a class="ex-link" href="'.url('/bn/gallery').'">', false);
    }

    public function test_the_homepage_no_longer_loads_gallery_photos(): void
    {
        GalleryItem::create(['caption' => ['en' => 'Only in the gallery']]);

        $this->get('/')->assertOk()->assertDontSee('Only in the gallery')->assertDontSee('gallery-placeholder.webp');
    }

    public function test_both_languages_have_the_same_four_steps(): void
    {
        $en = trans('site.visit.steps', [], 'en');
        $bn = trans('site.visit.steps', [], 'bn');

        $this->assertCount(4, $en, 'the orbit has four nodes');
        $this->assertCount(4, $bn);
        foreach ($en as $i => $step) {
            $this->assertSame(['kicker', 'title', 'text'], array_keys($step), "step {$i} fields");
            $this->assertSame(array_keys($step), array_keys($bn[$i]), "step {$i} has the same fields in Bangla");
        }
    }
}
