<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Uploaded images must reach the browser on shared hosting: they live on the public disk, and
 * /storage/... still answers when the public/storage link is missing.
 */
class UploadedImagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
        config(['media-library.queue_conversions_by_default' => false]);
    }

    public function test_storage_urls_serve_public_images_without_the_link(): void
    {
        Storage::disk('public')->put('share/card.jpg', UploadedFile::fake()->image('card.jpg', 120, 63)->get());

        $response = $this->get('/storage/share/card.jpg');

        $response->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->assertStringContainsString('max-age=86400', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertEmpty($response->headers->getCookies(), 'no session cookie on image requests');
    }

    public function test_storage_urls_refuse_missing_private_and_non_image_files(): void
    {
        Storage::disk('public')->put('notes.html', '<script>alert(1)</script>');
        Storage::disk('local')->put('secret.jpg', UploadedFile::fake()->image('secret.jpg')->get());

        $this->get('/storage/missing.jpg')->assertNotFound();
        $this->get('/storage/notes.html')->assertNotFound();
        $this->get('/storage/secret.jpg')->assertNotFound();
        $this->get('/storage/..%2F..%2F.env')->assertNotFound();
    }

    public function test_uploaded_gallery_photo_is_reachable_at_its_url(): void
    {
        $item = GalleryItem::create(['caption' => ['en' => 'Seminar']]);
        $item->addMedia(UploadedFile::fake()->image('seminar.jpg', 1600, 1000))->toMediaCollection('image');

        $url = $item->imageUrl('image', 'card');
        $this->assertStringContainsString('/conversions/', $url);

        $this->get(parse_url($url, PHP_URL_PATH))->assertOk()->assertHeader('Content-Type', 'image/webp');
    }

    public function test_migration_moves_images_saved_on_the_private_disk(): void
    {
        $item = GalleryItem::create(['caption' => ['en' => 'Uploaded before the fix']]);
        $media = $item->addMedia(UploadedFile::fake()->image('old.jpg', 1600, 1000))->toMediaCollection('image', 'local');
        $this->assertSame('local', $media->disk);
        Storage::disk('local')->assertExists($media->getPathRelativeToRoot());
        Storage::disk('local')->put('gallery-bulk/keep-me.txt', 'unrelated');

        (require database_path('migrations/2026_12_06_000100_move_uploaded_images_to_the_public_disk.php'))->up();

        $media->refresh();
        $this->assertSame('public', $media->disk);
        $this->assertSame('public', $media->conversions_disk);
        Storage::disk('public')->assertExists($media->getPathRelativeToRoot());
        Storage::disk('public')->assertExists($media->getPathRelativeToRoot('card'));
        Storage::disk('local')->assertMissing((string) $media->id);
        Storage::disk('local')->assertExists('gallery-bulk/keep-me.txt');

        $this->get(parse_url($item->fresh()->imageUrl('image', 'card'), PHP_URL_PATH))->assertOk();
    }
}
