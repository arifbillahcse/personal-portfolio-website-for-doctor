<?php

namespace Tests\Feature;

use App\Enums\TestimonialSource;
use App\Enums\VideoPlatform;
use App\Filament\Resources\GalleryItemResource\Pages\CreateGalleryItem;
use App\Filament\Resources\GalleryItemResource\Pages\ListGalleryItems;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use App\Settings\GeneralSettings;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Tests\TestCase;

class MediaFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
        config(['media-library.queue_conversions_by_default' => false]);
    }

    private function photo(array $attributes = []): GalleryItem
    {
        $item = GalleryItem::create(['caption' => ['en' => 'World Asthma Day talk', 'bn' => 'বিশ্ব অ্যাজমা দিবসের আলোচনা'], ...$attributes]);
        $item->addMedia(UploadedFile::fake()->image('talk.jpg', 1600, 1200))->toMediaCollection('image');

        return $item;
    }

    public function test_gallery_shows_published_photos_with_resized_versions(): void
    {
        $this->get('/gallery')->assertOk()->assertSee('Photos will be added soon.');

        $item = $this->photo();
        $this->photo(['caption' => ['en' => 'Hidden one'], 'is_published' => false]);

        $this->get('/gallery')
            ->assertOk()
            ->assertSee('World Asthma Day talk')
            ->assertDontSee('Hidden one')
            ->assertSee('data-lightbox', false)
            ->assertSee('/conversions/', false)
            ->assertSee(' 900w', false);

        $this->get('/bn/gallery')->assertOk()->assertSee('বিশ্ব অ্যাজমা দিবসের আলোচনা')->assertSee('ছবির গ্যালারি');
        $this->assertTrue($item->getFirstMedia('image')->hasGeneratedConversion('card'));
    }

    public function test_home_moments_use_the_placeholder_until_gallery_photos_exist(): void
    {
        $placeholder = asset('assets/img/gallery-placeholder.webp');

        $html = $this->get('/')->assertOk()
            ->assertSee('Moments from the practice')
            ->assertDontSee('class="cred-index"', false)
            ->assertSee('View the gallery')
            ->assertSee('href="'.url('/gallery').'"', false)
            ->getContent();
        $this->assertSame(5, substr_count($html, 'src="'.$placeholder.'"'));
        $this->assertSame(5, substr_count($html, ' is-placeholder">'));
        $this->assertStringContainsString('<li class="mo-item is-active is-placeholder">', $html, 'the first window starts open');
        $this->assertSame(1, substr_count($html, 'aria-pressed="true"'));
        $this->assertStringContainsString('<span class="mo-cap">Photo 2</span>', $html, 'placeholders still have a name for screen readers');

        $this->photo();
        $this->photo(['caption' => ['en' => 'Hidden one'], 'is_published' => false]);

        $html = $this->get('/')->assertOk()
            ->assertSee('<li class="mo-item is-active">', false)
            ->assertSee('<span class="mo-vcap">World Asthma Day talk</span>', false)
            ->assertSee('<span class="mo-cap">World Asthma Day talk</span>', false)
            ->assertSee('<span class="mo-num" aria-hidden="true">01<small> / 05</small></span>', false)
            ->assertDontSee('Hidden one')
            ->assertSee('View the gallery')
            ->assertSee('/conversions/', false)
            ->getContent();
        $this->assertSame(4, substr_count($html, 'src="'.$placeholder.'"'), 'one real photo, four placeholders');

        $this->get('/bn')->assertOk()->assertSee('কাজের কিছু মুহূর্ত')->assertSee('বিশ্ব অ্যাজমা দিবসের আলোচনা')->assertSee('সব ছবি দেখুন')
            ->assertSee('<span class="mo-num" aria-hidden="true">০১<small> / ০৫</small></span>', false)
            ->assertSee('<span class="mo-cap">ছবি ২</span>', false);
    }

    public function test_home_moments_show_at_most_five_photos(): void
    {
        foreach (range(1, 6) as $n) {
            $this->photo(['caption' => ['en' => "Photo number {$n}"], 'sort_order' => $n]);
        }

        $html = $this->get('/')->assertOk()->assertSee('Photo number 1')->assertSee('Photo number 5')->assertDontSee('Photo number 6')->getContent();
        $this->assertStringNotContainsString('gallery-placeholder.webp', $html);
    }

    public function test_images_fall_back_to_the_original_until_conversions_exist(): void
    {
        config(['media-library.queue_conversions_by_default' => true]);
        Queue::fake();

        $item = $this->photo();

        $this->assertStringNotContainsString('/conversions/', $item->imageUrl('image', 'card'));
        $this->assertNull($item->imageSrcset('image'));
        $this->get('/gallery')->assertOk()->assertDontSee('srcset', false);
    }

    public function test_reviews_page_shows_the_average_rating(): void
    {
        foreach ([5, 4, null] as $rating) {
            Testimonial::create(['display_name' => 'P', 'body' => 'Good', 'rating' => $rating, 'source' => TestimonialSource::Google, 'consent_given' => true, 'is_published' => true]);
        }

        $this->get('/reviews')->assertSee('4.5 out of 5 from 2 rated reviews');
        $this->get('/bn/reviews')->assertSee('২ টি রেটিং থেকে গড় ৫-এর মধ্যে ৪.৫');
    }

    public function test_home_shows_latest_videos_when_none_are_featured(): void
    {
        Video::create(['platform' => VideoPlatform::YouTube, 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'title' => ['en' => 'Not featured talk']]);

        $this->get('/')->assertSee('Not featured talk');
    }

    public function test_admin_bulk_uploads_photos(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ListGalleryItems::class)
            ->callAction('bulkUpload', data: [
                'photos' => [UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.jpg')],
                'publish' => true,
            ])
            ->assertHasNoActionErrors();

        $this->assertSame(2, GalleryItem::published()->count());
        $this->assertSame(2, GalleryItem::all()->filter(fn ($i) => $i->getFirstMedia('image'))->count());
        $this->assertSame([], Storage::disk('local')->allFiles(ListGalleryItems::UPLOAD_DIR), 'temporary uploads are cleaned up');
        $this->assertSame(['public'], GalleryItem::all()->map(fn ($i) => $i->getFirstMedia('image')->disk)->unique()->values()->all());
    }

    public function test_photos_added_one_by_one_in_admin_are_stored_on_the_public_disk(): void
    {
        // Filament's own default disk follows FILESYSTEM_DISK (the private "local" disk), so a
        // collection without its own disk sent form uploads where no browser can reach them.
        config(['filament.default_filesystem_disk' => 'local']);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateGalleryItem::class)
            ->fillForm(['image' => UploadedFile::fake()->image('ward-round.jpg', 1200, 900), 'is_published' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $media = GalleryItem::sole()->getFirstMedia('image');
        $this->assertSame('public', $media->disk);
        $this->assertSame('public', $media->conversions_disk);
        Storage::disk('public')->assertExists($media->getPathRelativeToRoot());
        $this->assertStringContainsString('/storage/'.$media->id.'/', $media->getUrl());
    }

    public function test_admin_deletes_photos_from_the_list_with_their_files(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $one = $this->photo(['caption' => ['en' => 'Delete me']]);
        $two = $this->photo(['caption' => ['en' => 'Bulk one']]);
        $three = $this->photo(['caption' => ['en' => 'Bulk two']]);
        $keep = $this->photo(['caption' => ['en' => 'Keep me']]);
        $folder = (string) $one->getFirstMedia('image')->id;
        Storage::disk('public')->assertExists($folder);

        Livewire::test(ListGalleryItems::class)
            ->assertActionVisible(TestAction::make('delete')->table($one))
            ->callAction(TestAction::make('delete')->table($one))
            ->assertHasNoActionErrors();

        $this->assertModelMissing($one);
        Storage::disk('public')->assertMissing($folder);

        Livewire::test(ListGalleryItems::class)
            ->selectTableRecords([$two, $three])
            ->callAction(TestAction::make('delete')->table()->bulk())
            ->assertHasNoActionErrors();

        $this->assertSame(['Keep me'], GalleryItem::all()->map->getTranslation('caption', 'en')->all());
        $this->assertSame(1, Media::count(), 'only the kept photo has files left');
        $this->assertSame([], array_diff(Storage::disk('public')->directories(), [(string) $keep->getFirstMedia('image')->id]));
    }

    public function test_review_qr_poster(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/review-qr-poster')->assertOk()->assertSee('Add the <strong>Google reviews link</strong> first', false);

        $settings = app(GeneralSettings::class);
        $settings->google_reviews_url = 'https://g.page/r/example/review';
        $settings->save();

        $this->actingAs($admin)->get('/admin/review-qr-poster')->assertOk()->assertSee('<svg', false)->assertSee('আপনার অভিজ্ঞতা জানান');
        $this->actingAs(User::factory()->staff()->create())->get('/admin/review-qr-poster')->assertForbidden();
    }
}
