<?php

namespace Tests\Feature;

use App\Filament\Resources\DoctorProfileResource\Pages\EditDoctorProfile;
use App\Models\DoctorProfile;
use App\Models\Position;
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

    public function test_about_section_shows_the_bundled_photo_career_highlight_and_sign_off(): void
    {
        $first = Position::published()->ordered()->first();
        $this->assertNotNull($first, 'the seeded career has positions');

        $this->get('/')->assertOk()
            ->assertSee('class="about-visual is-default"', false)
            ->assertSee(asset('assets/img/about-photo.webp'), false)
            ->assertSee('Career highlight')
            ->assertSee($first->getTranslation('title', 'en'))
            ->assertSee('class="about-monogram" aria-hidden="true">MH<', false)
            ->assertSee('Chest, Asthma &amp; Medicine Specialist', false)
            ->assertDontSee('class="about-years"', false);

        $this->get('/bn')->assertOk()->assertSee('কর্মজীবনের বিশেষ দায়িত্ব')->assertSee($first->getTranslation('title', 'bn'));
    }

    public function test_years_of_practice_badge_appears_once_the_year_is_set(): void
    {
        $this->travelTo(now()->setDate(2026, 6, 1));
        DoctorProfile::current()->update(['practice_since_year' => 1992, 'registration_number' => 'A-12345']);

        $this->get('/')->assertOk()
            ->assertSee('<strong>34+</strong><span>years of practice</span>', false)
            ->assertSee('BMDC registration no. A-12345');
        $this->get('/bn')->assertOk()->assertSee('<strong>৩৪+</strong><span>বছরের অভিজ্ঞতা</span>', false);

        DoctorProfile::current()->update(['practice_since_year' => 2026]);
        $this->get('/')->assertDontSee('class="about-years"', false);
    }

    public function test_an_uploaded_about_photo_replaces_the_bundled_one(): void
    {
        DoctorProfile::current()->addMedia(UploadedFile::fake()->image('ward.jpg', 1600, 1200))->toMediaCollection('about_photo');

        $html = $this->get('/')->assertOk()
            ->assertSee('class="about-visual"', false)
            ->assertDontSee('about-photo.webp')
            ->getContent();
        $this->assertMatchesRegularExpression('#<figure class="about-photo">\s*<img src="[^"]*/conversions/[^"]*large\.webp"\s+srcset="#', $html);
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
