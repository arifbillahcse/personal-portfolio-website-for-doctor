<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FontsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    /** Files this test writes; only these are removed afterwards. */
    private const CREATED = ['fonts.css', 'inter-latin-400-700.woff2', 'hind-siliguri-bengali-600.woff2', 'cormorant-garamond-latin-700.woff2', 'cormorant-garamond-latin-700-italic.woff2'];

    private bool $hadFonts = false;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hadFonts = is_file(public_path('fonts/fonts.css'));
    }

    protected function tearDown(): void
    {
        if (! $this->hadFonts) {
            File::delete(array_map(fn ($f) => public_path('fonts/'.$f), self::CREATED));
        }
        parent::tearDown();
    }

    public function test_fonts_are_downloaded_filtered_and_served_locally(): void
    {
        if ($this->hadFonts) {
            $this->markTestSkipped('Real self-hosted fonts are installed; not touching them.');
        }

        $css = <<<'CSS'
/* cyrillic */
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 400 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/inter/v1/cyr.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F;
}
/* latin */
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 400 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/inter/v1/latin.woff2) format('woff2');
  unicode-range: U+0000-00FF;
}
/* latin */
@font-face {
  font-family: 'Cormorant Garamond';
  font-style: italic;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/cormorantgaramond/v1/it700.woff2) format('woff2');
  unicode-range: U+0000-00FF;
}
/* latin */
@font-face {
  font-family: 'Cormorant Garamond';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/cormorantgaramond/v1/up700.woff2) format('woff2');
  unicode-range: U+0000-00FF;
}
/* bengali */
@font-face {
  font-family: 'Hind Siliguri';
  font-style: normal;
  font-weight: 600;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/hindsiliguri/v1/bn600.woff2) format('woff2');
  unicode-range: U+0951-0952, U+0964-0965, U+0980-09FE;
}
CSS;
        Http::fake([
            'fonts.googleapis.com/*' => Http::response($css),
            'fonts.gstatic.com/*' => Http::response('wOF2-binary'),
        ]);

        $this->get('/')->assertSee('fonts.googleapis.com/css2', false);

        $this->artisan('site:fetch-fonts')->assertSuccessful();

        $this->assertFileExists(public_path('fonts/inter-latin-400-700.woff2'));
        $this->assertFileExists(public_path('fonts/hind-siliguri-bengali-600.woff2'));
        $local = File::get(public_path('fonts/fonts.css'));
        $this->assertStringContainsString('src: url(inter-latin-400-700.woff2)', $local);
        $this->assertStringContainsString('font-display: swap', $local);
        // Upright and italic faces of the same weight get their own files.
        $this->assertStringContainsString('src: url(cormorant-garamond-latin-700-italic.woff2)', $local);
        $this->assertStringContainsString('src: url(cormorant-garamond-latin-700.woff2)', $local);
        $this->assertFileExists(public_path('fonts/cormorant-garamond-latin-700-italic.woff2'));
        $this->assertStringNotContainsString('cyr', $local);
        $this->assertStringNotContainsString('gstatic', $local);
        Http::assertSent(fn ($r) => str_contains($r->header('User-Agent')[0] ?? '', 'Chrome'));

        $this->get('/')
            ->assertSee('/fonts/fonts.css?v=', false)
            ->assertDontSee('fonts.googleapis.com/css2', false);
    }

    public function test_if_changed_skips_matching_fonts_and_refetches_after_the_list_changes(): void
    {
        if ($this->hadFonts) {
            $this->markTestSkipped('Real self-hosted fonts are installed; not touching them.');
        }

        $css = "/* latin */\n@font-face {\n  font-family: 'Inter';\n  font-style: normal;\n  font-weight: 400 700;\n  src: url(https://fonts.gstatic.com/s/inter/v1/latin.woff2) format('woff2');\n}";
        Http::fake([
            'fonts.googleapis.com/*' => Http::response($css),
            'fonts.gstatic.com/*' => Http::response('wOF2-binary'),
        ]);

        $this->artisan('site:fetch-fonts --if-changed')->assertSuccessful();
        Http::assertSentCount(2);

        $this->artisan('site:fetch-fonts --if-changed')->assertSuccessful();
        Http::assertSentCount(2);

        config(['site.google_fonts_url' => config('site.google_fonts_url').'&family=Lora']);
        $this->artisan('site:fetch-fonts --if-changed')->assertSuccessful();
        Http::assertSentCount(4);
    }

    public function test_unreachable_google_changes_nothing(): void
    {
        Http::fake(['*' => Http::failedConnection()]);

        $this->artisan('site:fetch-fonts')->assertFailed();
        $this->assertFileDoesNotExist(public_path('fonts/fonts.css'));
    }
}
