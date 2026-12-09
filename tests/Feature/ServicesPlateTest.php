<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesPlateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // The test database is seeded with the real services; start from five known ones.
        Service::query()->delete();
        foreach (['Asthma', 'Pneumonia', 'Tuberculosis', 'Chronic cough', 'COPD'] as $i => $title) {
            Service::create([
                'slug' => 'svc-'.$i, 'icon' => 'lungs', 'sort_order' => $i, 'is_published' => true, 'is_featured' => true,
                'title' => ['en' => $title, 'bn' => 'রোগ '.$i], 'summary' => ['en' => "About $title.", 'bn' => 'সারাংশ '.$i],
            ]);
        }
    }

    /** The titles in each column of the plate, with the list's start number. */
    private function columns(string $html): array
    {
        preg_match_all('#<ol class="svc-col (is-left|is-right)" start="(\d+)"[^>]*>(.*?)</ol>#s', $html, $cols, PREG_SET_ORDER);

        return array_map(function (array $col): array {
            preg_match_all('#class="svc-title">(.*?)</h[23]>#s', $col[3], $titles);

            return [$col[1], (int) $col[2], $titles[1]];
        }, $cols);
    }

    public function test_the_homepage_splits_the_services_down_both_sides_of_the_lungs(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // The larger half on the left; numbering carries on in the right-hand list.
        $this->assertSame([
            ['is-left', 1, ['Asthma', 'Pneumonia', 'Tuberculosis']],
            ['is-right', 4, ['Chronic cough', 'COPD']],
        ], $this->columns($html));
        $this->assertStringContainsString('<svg class="svc-lungs" viewBox="0 0 200 180" data-lungs="big"></svg>', $html);
        $this->assertStringContainsString('<span class="svc-cap">5 conditions · one specialist</span>', $html);
        // The heading sits inside the night panel, and the summaries are shown.
        $this->assertMatchesRegularExpression('#<div class="svc-plate">\s*<div class="section-head on-dark svc-head"#', $html);
        $this->assertStringContainsString('<span class="svc-sum">About COPD.</span>', $html);
    }

    public function test_the_bangla_plate_uses_bangla_digits(): void
    {
        $this->get('/bn')->assertOk()
            ->assertSee('<span class="svc-num" aria-hidden="true">০৪</span>', false)
            ->assertSee('<span class="svc-cap">৫টি রোগ · একজন বিশেষজ্ঞ</span>', false);
    }

    public function test_the_services_page_has_the_plate_without_a_second_heading(): void
    {
        $html = $this->get('/services')->assertOk()->getContent();

        $this->assertCount(2, $this->columns($html));
        $this->assertStringContainsString('<h2 class="svc-title">Asthma</h2>', $html);
        $this->assertStringNotContainsString('svc-head', $html);
    }

    public function test_a_single_service_fills_the_left_side_only(): void
    {
        Service::where('slug', '!=', 'svc-0')->delete();

        $this->assertSame([['is-left', 1, ['Asthma']]], $this->columns($this->get('/services')->getContent()));
    }
}
