<?php

namespace Tests\Feature;

use App\Settings\SeoSettings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    public function test_english_homepage_renders_seeded_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('A.K.M. Mostafa Hossain')
            ->assertSee('FRCP (Edin)')
            ->assertSee('Asthma &amp; breathlessness', false)
            ->assertSee('Gemcon Business Center')
            ->assertSee('tel:+8801790118855', false);
    }

    public function test_bangla_homepage_renders_under_bn_prefix(): void
    {
        $this->get('/bn')
            ->assertOk()
            ->assertSee('<html lang="bn">', false)
            ->assertSee('এ.কে.এম মোস্তফা হোসেন')
            ->assertSee('অ্যাজমা ও শ্বাসকষ্ট')
            ->assertSee('০১৭৯০ ১১ ৮৮ ৫৫');
    }

    public function test_pages_link_to_each_other_with_hreflang(): void
    {
        $this->get('/')
            ->assertSee('hreflang="bn" href="'.url('/bn').'"', false)
            ->assertSee('hreflang="x-default" href="'.url('/').'"', false);
    }

    public function test_site_is_noindex_until_indexing_is_enabled(): void
    {
        $this->get('/')->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $seo = app(SeoSettings::class);
        $seo->allow_indexing = true;
        $seo->save();

        $this->get('/')->assertDontSee('noindex', false);
    }

    public function test_unknown_locale_prefix_is_not_a_page(): void
    {
        $this->get('/fr')->assertNotFound();
    }
}
