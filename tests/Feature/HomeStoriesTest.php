<?php

namespace Tests\Feature;

use App\Enums\TestimonialSource;
use App\Models\Testimonial;
use App\Settings\GeneralSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeStoriesTest extends TestCase
{
    use RefreshDatabase;

    private function review(string $name, ?int $rating, array $extra = []): Testimonial
    {
        return Testimonial::create([
            'display_name' => $name, 'body' => "Kind words from {$name}.", 'locale' => 'en', 'rating' => $rating,
            'source' => TestimonialSource::Google, 'consent_given' => true, 'is_published' => true, ...$extra,
        ]);
    }

    private function googleLink(?string $url): void
    {
        $settings = app(GeneralSettings::class);
        $settings->google_reviews_url = $url;
        $settings->save();
    }

    /** The markup of the homepage "Patient stories" section. */
    private function stories(string $html): string
    {
        $this->assertSame(1, preg_match('#<section class="stories" id="reviews">(.*?)</section>#s', $html, $m), 'the homepage has the stories section');

        return $m[1];
    }

    public function test_the_faq_leaves_the_homepage_but_keeps_its_own_page(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('<section class="faq"', false)
            ->assertDontSee('faq-list', false)
            ->assertDontSee('id="faq"', false);

        $this->get('/faq')->assertOk()->assertSee('How do I get a serial?');
        $this->get('/chamber')->assertOk()->assertSee('faq-list', false);
    }

    public function test_stories_turn_through_consented_published_reviews_after_the_booking_form(): void
    {
        $this->googleLink('https://g.page/r/test/review');
        $this->review('Asha Rahman', 5);
        $this->review('Karim Uddin', 4);
        $this->review('No Consent', 5, ['consent_given' => false]);
        $this->review('Hidden Draft', 5, ['is_published' => false]);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertLessThan(strpos($html, '<section class="stories"'), strpos($html, '<section class="appointment"'), 'stories come after the booking form');

        $stories = $this->stories($html);
        $this->assertSame(2, substr_count($stories, '<figure class="story'), 'only consented, published reviews');
        $this->assertStringContainsString('<figure class="story is-active" lang="en" role="group" aria-roledescription="slide" aria-label="1 of 2">', $stories);
        $this->assertStringContainsString('<strong>Karim Uddin</strong>', $stories);
        $this->assertStringNotContainsString('No Consent', $stories);
        $this->assertStringNotContainsString('Hidden Draft', $stories);

        // Two or more: the stacked cards, the counter, the progress bar and both buttons.
        $this->assertStringContainsString('<div class="stories-stage is-stacked" data-reveal', $stories);
        $this->assertStringContainsString('<div class="stories-deck" data-stories role="region" aria-roledescription="carousel" aria-label="Patient reviews">', $stories);
        $this->assertStringContainsString('<span data-current>01</span> / 02', $stories);
        $this->assertStringContainsString('aria-label="Previous review"', $stories);
        $this->assertStringContainsString('aria-label="Next review"', $stories);

        // The average of the published ratings, the reviews page and the Google link.
        $this->assertStringContainsString('<strong>4.5</strong>', $stories);
        $this->assertStringContainsString('style="--fill:90%"', $stories);
        $this->assertStringContainsString('from 2 rated reviews', $stories);
        $this->assertStringContainsString('href="'.url('/reviews').'"><span>All reviews</span>', $stories);
        $this->assertStringContainsString('href="https://g.page/r/test/review"', $stories);

        $bn = $this->stories($this->get('/bn')->assertOk()->getContent());
        $this->assertStringContainsString('<span data-current>০১</span> / ০২', $bn);
        $this->assertStringContainsString('<strong>৪.৫</strong>', $bn);
        $this->assertStringContainsString('২ টি রেটিংয়ের গড়', $bn);
        $this->assertStringContainsString('aria-label="২-এর মধ্যে ১"', $bn);
        $this->assertStringContainsString('<span>সব মতামত</span>', $bn);
    }

    public function test_one_review_stands_alone_and_long_ones_get_a_smaller_size(): void
    {
        $this->review('Only One', 5, ['body' => str_repeat('A thorough and patient doctor. ', 10)]);

        $stories = $this->stories($this->get('/')->assertOk()->getContent());

        $this->assertStringContainsString('<figure class="story is-active is-long"', $stories);
        $this->assertStringContainsString('<div class="stories-stage" data-reveal', $stories, 'no stacked cards behind a single review');
        $this->assertStringNotContainsString('stories-nav', $stories);
        $this->assertStringContainsString('from 1 rated review<', $stories);
    }

    public function test_unrated_reviews_show_without_an_average(): void
    {
        $this->review('Plain Words', null);

        $stories = $this->stories($this->get('/')->assertOk()->getContent());

        $this->assertStringContainsString('<strong>Plain Words</strong>', $stories);
        $this->assertStringNotContainsString('stories-score', $stories);
    }

    private function contact(?string $whatsapp, string $phone): void
    {
        $settings = app(GeneralSettings::class);
        $settings->whatsapp_number = $whatsapp;
        $settings->primary_phone = $phone;
        $settings->secondary_phone = null;
        $settings->save();
    }

    public function test_without_reviews_it_invites_a_google_review(): void
    {
        $this->googleLink('https://g.page/r/test/review');

        $stories = $this->stories($this->get('/')->assertOk()->getContent());
        $this->assertStringContainsString('<p class="stories-invite-title">Have you visited the chamber?</p>', $stories);
        $this->assertStringContainsString('href="https://g.page/r/test/review" target="_blank" rel="noopener"><svg', $stories);
        $this->assertStringContainsString('<span>Write a Google review</span>', $stories);
        $this->assertStringNotContainsString('data-stories', $stories);
        $this->assertStringNotContainsString('All reviews', $stories, 'nothing to list yet');
    }

    public function test_without_reviews_or_a_google_link_it_still_shows_and_asks_for_feedback(): void
    {
        $this->googleLink(null);
        $this->contact('01711000111', '01811000222');

        $stories = $this->stories($this->get('/')->assertOk()->getContent());
        $this->assertStringContainsString('<p class="stories-invite-title">Have you visited the chamber?</p>', $stories);
        $this->assertStringContainsString('Tell us about your visit.', $stories);
        $this->assertStringContainsString('href="https://wa.me/8801711000111" target="_blank" rel="noopener"><svg', $stories);
        $this->assertStringContainsString('<span>Send feedback on WhatsApp</span>', $stories);
        $this->assertStringNotContainsString('Write a Google review', $stories);

        $bn = $this->stories($this->get('/bn')->assertOk()->getContent());
        $this->assertStringContainsString('<span>হোয়াটসঅ্যাপে মতামত দিন</span>', $bn);

        // No WhatsApp: a call to the first phone instead.
        $this->contact(null, '01811000222');
        $stories = $this->stories($this->get('/')->assertOk()->getContent());
        $this->assertStringContainsString('href="tel:+8801811000222"><svg', $stories);
        $this->assertStringNotContainsString('wa.me', $stories);
    }

    public function test_the_reviews_page_keeps_its_average(): void
    {
        $this->review('Asha Rahman', 5);
        $this->review('Karim Uddin', 4);

        $this->get('/reviews')->assertOk()->assertSee('4.5 out of 5 from 2 rated reviews');
    }
}
