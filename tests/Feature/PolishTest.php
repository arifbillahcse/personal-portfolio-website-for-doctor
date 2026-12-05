<?php

namespace Tests\Feature;

use App\Filament\Widgets\AppointmentStats;
use App\Filament\Widgets\LaunchChecklistWidget;
use App\Models\Chamber;
use App\Models\DoctorProfile;
use App\Models\User;
use App\Settings\GeneralSettings;
use App\Support\LaunchChecklist;
use App\Support\ShareCard;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PolishTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        ShareCard::forget();
    }

    public function test_pages_link_favicon_touch_icon_and_manifest(): void
    {
        $this->get('/')
            ->assertSee('<link rel="icon" href="'.asset('icons/icon.svg').'" type="image/svg+xml">', false)
            ->assertSee('rel="apple-touch-icon"', false)
            ->assertSee('<link rel="manifest" href="'.asset('site.webmanifest').'">', false);

        $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('#083D73', $manifest['theme_color']);
        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
            [$w] = getimagesize(public_path(ltrim($icon['src'], '/')));
            $this->assertSame((int) explode('x', $icon['sizes'])[0], $w, $icon['src']);
        }
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
    }

    public function test_share_card_is_a_1200x630_image_used_for_social_previews(): void
    {
        $response = $this->get('/');
        $url = ShareCard::url();

        $this->assertNotNull($url);
        $response->assertSee('<meta property="og:image" content="'.$url.'">', false)
            ->assertSee('<meta property="og:image:width" content="1200">', false)
            ->assertSee('<meta name="twitter:image" content="'.$url.'">', false);

        $files = Storage::disk('public')->files('share');
        $this->assertCount(1, $files);
        [$w, $h, $type] = getimagesizefromstring(Storage::disk('public')->get($files[0]));
        $this->assertSame([1200, 630, IMAGETYPE_JPEG], [$w, $h, $type]);
    }

    public function test_share_card_is_redrawn_when_the_profile_changes(): void
    {
        $first = ShareCard::url();

        $doctor = DoctorProfile::current();
        $doctor->setTranslation('specialty', 'en', 'Respiratory Medicine Specialist')->save();
        $second = ShareCard::url();

        $this->assertNotSame($first, $second);
        $this->assertCount(1, Storage::disk('public')->files('share'), 'the old card is removed');
    }

    public function test_launch_checklist_for_admins_only(): void
    {
        $items = collect(LaunchChecklist::items());
        $this->assertFalse($items->firstWhere('label', 'WhatsApp number')['done']);

        $settings = app(GeneralSettings::class);
        $settings->whatsapp_number = '01790118855';
        $settings->save();
        $this->assertTrue(collect(LaunchChecklist::items())->firstWhere('label', 'WhatsApp number')['done']);

        $this->actingAs(User::factory()->admin()->create());
        $this->assertTrue(LaunchChecklistWidget::canView());
        Livewire::test(LaunchChecklistWidget::class)
            ->assertSee('Before launch')
            ->assertSee('Condition pages checked by the doctor')
            ->assertSee('10 page(s) still need');

        $this->actingAs(User::factory()->staff()->create());
        $this->assertFalse(LaunchChecklistWidget::canView());
    }

    public function test_dashboard_shows_today_at_the_chamber(): void
    {
        $this->actingAs(User::factory()->staff()->create());

        $this->get('/admin')->assertOk();
        Livewire::test(AppointmentStats::class)
            ->assertSee('Chamber today')
            ->assertSee('Waiting for a call-back')
            ->assertSee('Requests this week');
    }

    public function test_footer_credits_softorio_in_both_languages(): void
    {
        $this->get('/')->assertSee('Website by <a href="https://softorio.com/" target="_blank" rel="noopener">Softorio</a>', false);
        $this->get('/bn')->assertSee('ওয়েবসাইট তৈরি করেছে <a href="https://softorio.com/" target="_blank" rel="noopener">Softorio</a>', false);
    }

    public function test_chamber_card_shows_a_real_google_map(): void
    {
        $chamber = Chamber::firstOrFail();

        // No coordinates: the English address, without the "(Lift 2–6)" note.
        $url = $chamber->mapEmbedUrl('en');
        $this->assertStringStartsWith('https://www.google.com/maps?', $url);
        $this->assertStringContainsString('output=embed', $url);
        $this->assertStringContainsString(urlencode('Gemcon Business Center, 255 New Circular Road'), $url);
        $this->assertStringNotContainsString('Lift', $url);

        $this->get('/')->assertSee('<iframe class="map-frame" src="'.e($url).'"', false);
        $this->get('/bn')->assertSee(e($chamber->mapEmbedUrl('bn')), false);
        $this->assertStringContainsString('https://www.google.com', $this->get('/')->headers->get('Content-Security-Policy'));

        // Coordinates set in admin win over the address.
        $chamber->update(['latitude' => 23.7489, 'longitude' => 90.4146]);
        $this->assertStringContainsString('q=23.7489000%2C90.4146000', $chamber->fresh()->mapEmbedUrl('en'));
    }
}
