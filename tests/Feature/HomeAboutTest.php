<?php

namespace Tests\Feature;

use App\Enums\QualificationType;
use App\Filament\Resources\DoctorProfileResource\Pages\EditDoctorProfile;
use App\Models\DoctorProfile;
use App\Models\Qualification;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HomeAboutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
        config(['media-library.queue_conversions_by_default' => false]);
    }

    /** The markup of the About section's "areas of expertise" list. */
    private function expertiseList(string $html): string
    {
        $this->assertSame(1, preg_match('#<ul class="ab-areas" data-stagger>(.*?)</ul>#s', $html, $m), 'the About has the expertise tiles');

        return $m[1];
    }

    public function test_about_shows_the_photo_chest_seal_chips_and_six_animated_expertise_tiles(): void
    {
        $html = $this->get('/')->assertOk()
            ->assertSee('<section class="about-breath" id="about" data-motion>', false)
            ->assertSee('A career devoted to <em>chest medicine</em>', false)
            // The big photo, and on its corner the decorative seal: a ring of text (fitted to the
            // circle by site.js) around the chest, which site.js draws into the empty svg.
            ->assertSee('<figure class="ab-photo is-default" data-reveal style="--d:.15s">', false)
            ->assertSee('<div class="ab-seal" data-reveal style="--d:.3s" aria-hidden="true">', false)
            ->assertSee('lengthAdjust="spacing" data-ring="524">Respiratory medicine • Chest specialist • </textPath>', false)
            ->assertSee('<svg class="ab-chest" viewBox="70 10 260 352" data-chest></svg>', false)
            ->assertSee(asset('assets/img/about-photo.webp'), false)
            // Qualifications as chips, the bracketed part set apart.
            ->assertSee('<ul class="ab-chips" aria-label="Qualifications" data-stagger>', false)
            ->assertSee('<li>MBBS</li>', false)
            ->assertSee('<li>MD <i>(Chest)</i></li>', false)
            ->assertSee('<li>Fellow-WHO <i>(Bangkok)</i></li>', false)
            ->assertSee('href="'.url('/about').'"><span>Read more</span>', false)
            // The BMDC number and years of practice (since 1981) from the client's update.
            ->assertSee('<p class="ab-reg">BMDC registration no. A-9188</p>', false)
            ->assertSee('<strong>45+</strong><span>years of experience</span>', false)
            ->assertSee('<p class="ab-label">Areas of expertise</p>', false)
            // The old night spread and credentials bento are gone; the About page keeps the journey.
            ->assertDontSee('about-spread', false)
            ->assertDontSee('cv-grid', false)
            ->getContent();

        $tiles = $this->expertiseList($html);
        $this->assertSame(6, substr_count($tiles, '<span class="ab-icon">'), 'six tiles');
        $this->assertSame(6, substr_count($tiles, 'class="icon-live"'), 'every tile icon moves');
        $this->assertStringContainsString('<a href="'.url('/services/asthma').'">', $tiles);
        $this->assertStringContainsString('<span class="ab-area-name">Bronchitis &amp; airway inflammation</span>', $tiles);
        $this->assertStringNotContainsString('allergic-respiratory-problems', $tiles, 'only the first six services');

        $bn = $this->get('/bn')->assertOk()
            ->assertSee('বক্ষব্যাধি চিকিৎসায় নিবেদিত <em>একটি পেশাজীবন</em>', false)
            ->assertSee('<li>এমডি <i>(চেস্ট)</i></li>', false)
            ->assertSee('data-ring="524">রেসপিরেটরি মেডিসিন • বক্ষব্যাধি বিশেষজ্ঞ • রেসপিরেটরি মেডিসিন • বক্ষব্যাধি বিশেষজ্ঞ • </textPath>', false)
            ->assertSee('<p class="ab-label">যেসব রোগের চিকিৎসা করেন</p>', false)
            ->getContent();
        $this->assertStringContainsString('<a href="'.url('/bn/services/asthma').'">', $this->expertiseList($bn));
        $this->assertStringContainsString('<span class="ab-area-name">অ্যাজমা ও শ্বাসকষ্ট</span>', $this->expertiseList($bn));

        $this->get('/about')->assertOk()->assertSee('<ol class="journey" data-stagger>', false)->assertSee("MBBS\u{00A0}· DTCD", false);
    }

    public function test_tiles_follow_the_published_services_in_admin_order(): void
    {
        Service::where('slug', 'asthma')->update(['is_published' => false]);

        $tiles = $this->expertiseList($this->get('/')->assertOk()->getContent());

        $this->assertStringNotContainsString('/services/asthma"', $tiles);
        $this->assertStringStartsWith('<li>', trim($tiles));
        $this->assertStringContainsString('/services/allergic-respiratory-problems"', $tiles, 'the seventh moves up');
        $this->assertSame(6, substr_count($tiles, '<span class="ab-icon">'));

        Service::query()->update(['is_published' => false]);
        $this->get('/')->assertOk()->assertDontSee('class="ab-areas"', false)->assertDontSee('class="ab-label"', false);
    }

    public function test_chips_follow_the_published_qualifications(): void
    {
        Qualification::where('type', QualificationType::Fellowship)->update(['is_published' => false]);

        $this->get('/')->assertOk()
            ->assertSee('<li>MBBS</li>', false)
            ->assertDontSee('<li>FRCP <i>(Edin)</i></li>', false);

        Qualification::query()->update(['is_published' => false]);
        $this->get('/')->assertOk()->assertDontSee('class="ab-chips"', false);
    }

    public function test_years_of_practice_badge_and_registration_appear_once_set(): void
    {
        $this->travelTo(now()->setDate(2026, 6, 1));
        DoctorProfile::current()->update(['practice_since_year' => 1992, 'registration_number' => 'A-12345']);

        $this->get('/')->assertOk()
            ->assertSee('<p class="ab-years" data-reveal style="--d:.4s"><strong>34+</strong><span>years of experience</span></p>', false)
            ->assertSee('<p class="ab-reg">BMDC registration no. A-12345</p>', false);
        $this->get('/bn')->assertOk()->assertSee('<strong>৩৪+</strong><span>বছরের অভিজ্ঞতা</span>', false);

        DoctorProfile::current()->update(['practice_since_year' => 2026]);
        $this->get('/')->assertDontSee('class="ab-years"', false);
    }

    public function test_an_uploaded_about_photo_replaces_the_bundled_one(): void
    {
        DoctorProfile::current()->addMedia(UploadedFile::fake()->image('ward.jpg', 1600, 1200))->toMediaCollection('about_photo');

        $html = $this->get('/')->assertOk()
            ->assertSee('<figure class="ab-photo" data-reveal style="--d:.15s">', false)
            ->assertDontSee('about-photo.webp')
            ->getContent();
        $this->assertMatchesRegularExpression('#<figure class="ab-photo" data-reveal style="--d:\.15s">\s*<img src="[^"]*/conversions/[^"]*large\.webp"\s+srcset="[^"]+" sizes="\(max-width: 960px\) 460px, 500px"#', $html);
    }

    public function test_animated_service_icons_keep_the_drawing_and_add_moving_parts(): void
    {
        $static = Blade::render('<x-service-icon name="virus" />');
        $live = Blade::render('<x-service-icon name="virus" animated />');

        $this->assertStringNotContainsString('icon-live', $static, 'other pages keep the still icon');
        $this->assertStringContainsString('class="icon-live"', $live);
        $this->assertStringContainsString('<g class="i-spin">', $live);
        $this->assertStringContainsString('<circle class="i-pulse" cx="12" cy="12" r="5"/>', $live);

        // Each droplet clips its water with its own id, so two on a page do not collide.
        preg_match_all('/<clipPath id="(ic-[A-Za-z0-9]+)">/', Blade::render('<x-service-icon name="droplet" animated /><x-service-icon name="droplet" animated />'), $ids);
        $this->assertCount(2, $ids[1]);
        $this->assertNotSame($ids[1][0], $ids[1][1]);

        foreach (array_keys(Service::ICONS) as $icon) {
            $this->assertStringContainsString('class="icon-live"', Blade::render('<x-service-icon :name="$icon" animated />', ['icon' => $icon]), $icon);
        }
    }

    public function test_admin_uploads_the_about_photo_to_the_public_disk(): void
    {
        config(['filament.default_filesystem_disk' => 'local']);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(EditDoctorProfile::class, ['record' => DoctorProfile::current()->getKey()])
            ->assertSee('Homepage "About" photo')
            ->fillForm(['about_photo' => UploadedFile::fake()->image('at-work.jpg', 1600, 1200)])
            ->call('save')
            ->assertHasNoFormErrors();

        $media = DoctorProfile::current()->getFirstMedia('about_photo');
        $this->assertNotNull($media);
        $this->assertSame('public', $media->disk);
        $this->assertNull(DoctorProfile::current()->getFirstMedia('portrait'), 'the portrait is untouched');
    }
}
