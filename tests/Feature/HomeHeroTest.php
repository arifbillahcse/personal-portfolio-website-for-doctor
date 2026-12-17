<?php

namespace Tests\Feature;

use App\Models\DoctorProfile;
use App\Models\Position;
use App\Models\Qualification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // The test database is seeded with the real content; start each case from known rows.
        Qualification::query()->delete();
        Position::query()->delete();
        DoctorProfile::current()->update(['practice_since_year' => null]);

        $fellowship = fn (int $order, array $abbreviation, array $title) => Qualification::create([
            'type' => 'fellowship', 'abbreviation' => $abbreviation, 'title' => $title, 'sort_order' => $order, 'is_published' => true,
        ]);
        $fellowship(1, ['en' => 'FRCP (Edin)', 'bn' => 'এফআরসিপি (এডিন)'], ['en' => 'Fellow of the Royal College of Physicians of Edinburgh', 'bn' => 'ফেলো, রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরা']);
        $fellowship(2, ['en' => 'FCCP (USA)', 'bn' => 'এফসিসিপি (আমেরিকা)'], ['en' => 'Fellow of the American College of Chest Physicians', 'bn' => 'ফেলো, আমেরিকান কলেজ অব চেস্ট ফিজিশিয়ানস']);
        $fellowship(3, ['en' => 'FWHO (Bangkok)', 'bn' => 'এফডব্লিউএইচও (ব্যাংকক)'], ['en' => 'World Health Organization Fellowship', 'bn' => 'বিশ্ব স্বাস্থ্য সংস্থা (WHO) ফেলোশিপ']);
    }

    private function position(array $title, array $institution, bool $highlighted, int $order): Position
    {
        return Position::create([
            'title' => $title, 'institution' => $institution, 'is_highlighted' => $highlighted, 'sort_order' => $order, 'is_published' => true,
        ]);
    }

    private function directorPost(): Position
    {
        return $this->position(
            ['en' => 'Director (former)', 'bn' => 'পরিচালক (প্রাক্তন)'],
            ['en' => 'National Institute of Diseases of Chest & Hospital (NIDCH), Dhaka', 'bn' => 'জাতীয় বক্ষব্যাধি ইনস্টিটিউট ও হাসপাতাল, ঢাকা'],
            true, 2,
        );
    }

    /** The facts under the hero buttons, as [value, label] pairs. */
    private function facts(string $html): array
    {
        $this->assertSame(1, preg_match('#<ul class="hero-facts">(.*?)</ul>#s', $html, $m), 'the hero has its facts row');
        preg_match_all('#<li><strong>(.*?)</strong>(?:<span>(.*?)</span>)?</li>#s', $m[1], $items, PREG_SET_ORDER);

        return array_map(fn (array $item) => [html_entity_decode($item[1]), html_entity_decode($item[2] ?? '')], $items);
    }

    public function test_the_facts_are_two_fellowships_and_the_highlighted_post(): void
    {
        // Not highlighted, and first in order: it must not be picked.
        $this->position(['en' => 'Consultant', 'bn' => 'কনসালট্যান্ট'], ['en' => 'Some Hospital, Dhaka', 'bn' => 'কোনো হাসপাতাল, ঢাকা'], false, 1);
        $this->directorPost();

        $this->assertSame(
            [['FRCP', 'Edin'], ['FCCP', 'USA'], ['Director', 'Former · NIDCH']],
            $this->facts($this->get('/')->assertOk()->getContent()),
        );
    }

    public function test_the_bangla_facts_keep_the_english_acronym_for_the_institution(): void
    {
        $this->directorPost();

        $this->assertSame(
            [['এফআরসিপি', 'এডিন'], ['এফসিসিপি', 'আমেরিকা'], ['পরিচালক', 'প্রাক্তন · NIDCH']],
            $this->facts($this->get('/bn')->assertOk()->getContent()),
        );
    }

    public function test_the_years_in_practice_come_first_when_set(): void
    {
        DoctorProfile::current()->update(['practice_since_year' => now()->year - 45]);
        $this->directorPost();

        $this->assertSame(['45+', 'Years of experience'], $this->facts($this->get('/')->getContent())[0]);
        $this->assertSame(['৪৫+', 'বছরের অভিজ্ঞতা'], $this->facts($this->get('/bn')->getContent())[0]);
        $this->assertCount(4, $this->facts($this->get('/')->getContent()));
    }

    public function test_without_a_highlighted_post_only_the_fellowships_show(): void
    {
        $this->position(['en' => 'Head of Department', 'bn' => 'বিভাগীয় প্রধান'], ['en' => 'Dhaka Medical College & Hospital, Dhaka', 'bn' => 'ঢাকা মেডিকেল কলেজ ও হাসপাতাল, ঢাকা'], false, 1);

        $this->assertSame([['FRCP', 'Edin'], ['FCCP', 'USA']], $this->facts($this->get('/')->getContent()));
    }

    public function test_a_post_without_an_acronym_uses_its_institution_up_to_the_comma(): void
    {
        $this->position(['en' => 'Head of Department', 'bn' => 'বিভাগীয় প্রধান'], ['en' => 'Dhaka Medical College & Hospital, Dhaka', 'bn' => 'ঢাকা মেডিকেল কলেজ ও হাসপাতাল, ঢাকা'], true, 1);

        $this->assertSame(['Head of Department', 'Dhaka Medical College & Hospital'], $this->facts($this->get('/')->getContent())[2]);
    }

    public function test_the_portrait_sits_on_the_night_block_with_its_rail_and_an_english_seal(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('class="hero-block"', false)
            ->assertSee('<span class="hero-rail">Respiratory medicine · Dhaka</span>', false)
            ->assertSee('class="hero-portrait"', false)
            ->assertDontSee('hero-panel', false)
            // The seal's middle holds the breathing chest (drawn by site.js), not the abbreviation,
            // and the visual pauses its loops off screen.
            ->assertSee('<svg class="seal-chest" viewBox="70 10 260 352" data-chest="mini"></svg>', false)
            ->assertDontSee('seal-mark', false)
            ->assertSee('<div class="hero-visual" data-hero-visual data-motion>', false);

        // In Bangla the rail is translated, while the seal keeps the English title round its ring:
        // Bangla script falls apart when spaced out round a small circle.
        $this->get('/bn')->assertOk()
            ->assertSee('<span class="hero-rail">বক্ষব্যাধি চিকিৎসা · ঢাকা</span>', false)
            ->assertSee('FELLOW OF THE ROYAL COLLEGE OF PHYSICIANS OF EDINBURGH ·', false)
            ->assertDontSee('ফেলো, রয়্যাল কলেজ অব ফিজিশিয়ানস অব এডিনবরা ·', false);
    }
}
