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

    public function test_homepage_shows_the_four_visit_steps_with_the_ticket_and_photos(): void
    {
        $chamber = Chamber::published()->ordered()->first();
        $this->assertNotNull($chamber, 'the seeded site has a chamber');

        $html = $this->get('/')->assertOk()
            ->assertSee('<section class="expect" id="what-to-expect">', false)
            ->assertSee('What to expect at the chamber')
            ->assertSee('href="'.url('/gallery').'"', false)
            // Step one: the serial ticket with the real chamber, and the booking button.
            ->assertSee('<li class="vs-card vs-paper" style="--i: 0">', false)
            ->assertSee('<strong class="vs-ticket-no" data-count="12">12</strong>', false)
            ->assertSee('<span class="vs-ticket-meta">'.e(Str::before($chamber->name, ' —')).'</span>', false)
            ->assertSee('href="'.url('/appointment').'#serial-form"', false)
            ->assertSee('Confirmed by phone')
            // The other steps, their photos and the "please bring" list.
            ->assertSee('<span class="vs-num">04</span>', false)
            ->assertSee('A clear plan to go home with')
            ->assertSee('<p class="vs-label">Please bring</p>', false)
            ->assertSee('X-rays and test reports')
            ->assertDontSee('class="mo-item', false)
            ->getContent();

        $this->assertSame(4, substr_count($html, '<li class="vs-card '));
        foreach (['consultation', 'examination', 'plan'] as $photo) {
            $this->assertStringContainsString(asset("assets/img/visit/{$photo}.webp"), $html);
            $this->assertFileExists(public_path("assets/img/visit/{$photo}.webp"));
        }

        $this->get('/bn')->assertOk()
            ->assertSee('চেম্বারে এলে যা যা হবে')
            ->assertSee('<strong class="vs-ticket-no" data-count="12">১২</strong>', false)
            ->assertSee('<span class="vs-num">০১</span>', false)
            ->assertSee('<p class="vs-label">সঙ্গে আনুন</p>', false)
            ->assertSee('href="'.url('/bn/appointment').'#serial-form"', false);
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

        $this->assertCount(4, $en);
        $this->assertCount(4, $bn);
        foreach ($en as $i => $step) {
            $this->assertSame(array_keys($step), array_keys($bn[$i]), "step {$i} has the same fields");
            $this->assertCount(count($step['points']), $bn[$i]['points'], "step {$i} has as many points");
        }
    }
}
