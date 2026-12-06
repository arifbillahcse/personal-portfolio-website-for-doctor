<?php

namespace Tests\Feature;

use App\Enums\QualificationType;
use App\Filament\Resources\DoctorProfileResource\Pages\EditDoctorProfile;
use App\Models\DoctorProfile;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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

    public function test_about_spread_shows_the_bundled_photo_sign_off_and_credentials(): void
    {
        $first = Position::published()->ordered()->first();
        $this->assertNotNull($first, 'the seeded career has positions');

        $this->get('/')->assertOk()
            ->assertSee('<section class="about-spread" id="about" data-mark="Hossain">', false)
            ->assertSee('class="as-photo is-default"', false)
            ->assertSee(asset('assets/img/about-photo.webp'), false)
            ->assertSee('A career devoted to <em>chest medicine</em>', false)
            ->assertSee('class="as-monogram" aria-hidden="true">MH<', false)
            ->assertSee('<span>Chest, Asthma &amp; Medicine Specialist</span>', false)
            ->assertDontSee('class="as-years"', false)
            ->assertDontSee('class="as-reg"', false)
            // The credentials bento, not the journey timeline.
            ->assertSee('<div class="cv-grid" data-stagger>', false)
            ->assertDontSee('class="journey"', false)
            ->assertSee('<li><strong>MBBS</strong><span>Bachelor of Medicine, Bachelor of Surgery</span></li>', false)
            ->assertSee('<span class="cv-medal" aria-hidden="true"><strong>FRCP</strong><small>Edin</small></span>', false)
            ->assertSee('<span class="sr-only">FRCP (Edin): </span>Royal College of Physicians of Edinburgh', false)
            ->assertSee('<span class="cv-num" aria-hidden="true">01</span>', false)
            ->assertSee($first->getTranslation('title', 'en'), false)
            ->assertSee('<a class="cv-tile cv-today" href="'.url('/chamber').'">', false)
            ->assertSee('data-status><span class="status-dot"></span>', false);

        $this->get('/bn')->assertOk()
            ->assertSee('data-mark="হোসেন"', false)
            ->assertSee('বক্ষব্যাধি চিকিৎসায় নিবেদিত <em>একটি পেশাজীবন</em>', false)
            ->assertSee('<strong>FRCP</strong><small>Edin</small>', false)
            ->assertSee('<span class="cv-num" aria-hidden="true">০১</span>', false)
            ->assertSee('<a class="cv-tile cv-today" href="'.url('/bn/chamber').'">', false)
            ->assertSee($first->getTranslation('title', 'bn'));

        // The About page keeps the journey timeline.
        $this->get('/about')->assertOk()->assertSee('<ol class="journey" data-stagger>', false)->assertSee("MBBS\u{00A0}· DTCD", false);
    }

    public function test_credentials_bento_closes_up_when_a_group_is_empty(): void
    {
        Qualification::where('type', QualificationType::Fellowship)->update(['is_published' => false]);

        $this->get('/')->assertOk()
            ->assertSee('<div class="cv-grid no-fellow" data-stagger>', false)
            ->assertDontSee('class="cv-medal"', false)
            ->assertSee('<strong>MBBS</strong>', false);
    }

    public function test_years_of_practice_badge_appears_once_the_year_is_set(): void
    {
        $this->travelTo(now()->setDate(2026, 6, 1));
        DoctorProfile::current()->update(['practice_since_year' => 1992, 'registration_number' => 'A-12345']);

        $this->get('/')->assertOk()
            ->assertSee('<strong>34+</strong><span>years of practice</span>', false)
            ->assertSee('<span class="as-reg">BMDC registration no. A-12345</span>', false);
        $this->get('/bn')->assertOk()->assertSee('<strong>৩৪+</strong><span>বছরের অভিজ্ঞতা</span>', false);

        DoctorProfile::current()->update(['practice_since_year' => 2026]);
        $this->get('/')->assertDontSee('class="as-years"', false);
    }

    public function test_an_uploaded_about_photo_replaces_the_bundled_one(): void
    {
        DoctorProfile::current()->addMedia(UploadedFile::fake()->image('ward.jpg', 1600, 1200))->toMediaCollection('about_photo');

        $html = $this->get('/')->assertOk()
            ->assertSee('<figure class="as-photo" data-reveal>', false)
            ->assertDontSee('about-photo.webp')
            ->getContent();
        $this->assertMatchesRegularExpression('#<figure class="as-photo" data-reveal>\s*<img src="[^"]*/conversions/[^"]*large\.webp"\s+srcset="#', $html);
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
