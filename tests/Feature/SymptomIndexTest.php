<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SymptomIndexTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // The test database is seeded with the real services; keep three of the mapped ones
        // published and one unpublished, so some links and one whole symptom drop out.
        Service::query()->delete();
        $rows = [
            'asthma' => ['Asthma & breathlessness', 'অ্যাজমা ও শ্বাসকষ্ট', true],
            'copd' => ['COPD', 'সিওপিডি (COPD)', true],
            'tuberculosis' => ['Tuberculosis (TB)', 'যক্ষ্মা (TB)', true],
            'pleural-effusion' => ['Fluid around the lungs', 'ফুসফুসে পানি জমা', false],
        ];
        $i = 0;
        foreach ($rows as $slug => [$en, $bn, $published]) {
            Service::create([
                'slug' => $slug, 'icon' => 'lungs', 'sort_order' => $i++, 'is_published' => $published, 'is_featured' => true,
                'title' => ['en' => $en, 'bn' => $bn], 'summary' => ['en' => "About $en.", 'bn' => 'সারাংশ'],
            ]);
        }
    }

    /** The symptom names in the index, in order. */
    private function names(string $html): array
    {
        preg_match_all('#<h3 class="sx-name">(.*?)</h3>#s', $html, $m);

        return array_map('html_entity_decode', $m[1]);
    }

    public function test_the_services_page_opens_with_the_symptom_index_before_the_plate(): void
    {
        $html = $this->get('/services')->assertOk()->getContent();

        // On paper between the banner and the night plate, so the two night panels no longer meet.
        $this->assertMatchesRegularExpression('#</section>\s*<section class="symptoms" aria-labelledby="symptoms-title">.*?</section>\s*<section class="services">#s', $html);
        $this->assertStringContainsString('<h2 id="symptoms-title">What are you <em>feeling?</em></h2>', $html);
        $this->assertStringContainsString('<div class="sx-urgent" role="note"', $html);

        // "Chest pain when you breathe in" links only to unpublished or missing services, so it is gone.
        $this->assertSame([
            'A cough that will not go away',
            'Shortness of breath',
            'Wheezing or a tight chest',
            'Fever with a cough',
            'Coughing up blood',
            'Night sweats or weight loss',
            'Sneezing, or a cough set off by dust or smoke',
        ], $this->names($html));
        $this->assertStringContainsString('<span class="sx-n" aria-hidden="true">07</span>', $html);
    }

    public function test_each_symptom_links_to_its_published_services_in_the_configured_order(): void
    {
        $html = $this->get('/services')->assertOk()->getContent();

        preg_match('#<h3 class="sx-name">A cough that will not go away</h3>\s*<ul class="sx-links">(.*?)</ul>#s', $html, $cough);
        preg_match_all('#<a href="([^"]+)">#', $cough[1], $links);
        $this->assertSame([url('/services/tuberculosis'), url('/services/copd')], $links[1]);

        // The unpublished service is never linked from the index.
        preg_match('#<ol class="sx-list".*?</ol>#s', $html, $list);
        $this->assertStringNotContainsString('pleural-effusion', $list[0]);
    }

    public function test_the_bangla_index_is_translated_with_bangla_digits(): void
    {
        $this->get('/bn/services')->assertOk()
            ->assertSee('<h2 id="symptoms-title">আপনার কী <em>কষ্ট হচ্ছে?</em></h2>', false)
            ->assertSee('<h3 class="sx-name">যে কাশি সারছে না</h3>', false)
            ->assertSee('<span class="sx-n" aria-hidden="true">০৩</span>', false)
            ->assertSee(url('/bn/services/tuberculosis'), false);
    }

    public function test_the_index_is_left_out_when_none_of_its_services_are_published(): void
    {
        Service::query()->update(['is_published' => false]);
        Service::create([
            'slug' => 'other', 'icon' => 'lungs', 'sort_order' => 9, 'is_published' => true,
            'title' => ['en' => 'Other', 'bn' => 'অন্য'], 'summary' => ['en' => 'Other.', 'bn' => 'অন্য'],
        ]);

        $this->get('/services')->assertOk()->assertDontSee('class="symptoms"', false);
    }

    public function test_the_homepage_has_no_symptom_index(): void
    {
        $this->get('/')->assertOk()->assertDontSee('class="symptoms"', false);
    }
}
