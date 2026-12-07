<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AddGalleryPhotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
    }

    public function test_bundled_photos_are_added_once_with_resized_versions(): void
    {
        // The queue worker on shared hosting may not run: the command must not depend on it.
        config(['media-library.queue_conversions_by_default' => true]);
        Queue::fake();

        $existing = GalleryItem::create(['caption' => ['en' => 'Uploaded earlier'], 'sort_order' => 7]);
        $existing->addMedia(UploadedFile::fake()->image('earlier.jpg'))->toMediaCollection('image');
        $manifest = require database_path('content/gallery.php');

        $this->artisan('site:add-gallery-photos')->assertSuccessful()->expectsOutputToContain('5 photo(s) added');

        $added = GalleryItem::where('id', '!=', $existing->id)->ordered()->get();
        $this->assertCount(5, $added);
        $this->assertSame(array_keys($manifest), $added->map(fn ($i) => $i->getFirstMedia('image')->getCustomProperty('bundled'))->all());
        $this->assertSame(range(8, 12), $added->pluck('sort_order')->all(), 'added after the photos already there');
        $this->assertTrue($added->every->is_published);
        $this->assertSame('Chest examination', $added->first()->getTranslation('caption', 'en'));
        $this->assertSame('বুক পরীক্ষা', $added->first()->getTranslation('caption', 'bn'));

        foreach ($added as $item) {
            $media = $item->getFirstMedia('image');
            $this->assertSame('public', $media->disk);
            $this->assertTrue($media->hasGeneratedConversion('card'));
            Storage::disk('public')->assertExists($media->getPathRelativeToRoot('thumb'));
        }

        foreach (array_keys($manifest) as $file) {
            $this->assertFileExists(database_path('content/gallery/'.$file), 'the bundled file is copied, not moved');
        }

        $this->artisan('site:add-gallery-photos')->assertSuccessful()->expectsOutputToContain('0 photo(s) added');
        $this->assertSame(6, GalleryItem::count());
    }

    public function test_bundled_photos_show_on_the_homepage_and_gallery(): void
    {
        $this->artisan('site:add-gallery-photos')->assertSuccessful();

        $html = $this->get('/')->assertOk()
            ->assertSee('<span class="mo-cap">Chest examination</span>', false)
            ->assertSee('Explaining a chest X-ray')
            ->getContent();
        $this->assertStringNotContainsString('gallery-placeholder.webp', $html);

        $this->get('/bn/gallery')->assertOk()->assertSee('ওয়ার্ড রাউন্ডে');
    }
}
