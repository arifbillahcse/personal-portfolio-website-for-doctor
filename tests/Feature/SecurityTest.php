<?php

namespace Tests\Feature;

use App\Filament\Resources\GalleryItemResource\Pages\ListGalleryItems;
use App\Models\GalleryItem;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use RuntimeException;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileUnacceptableForCollection;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    public function test_public_pages_send_a_strict_csp_with_per_request_nonces(): void
    {
        $response = $this->get('/');
        $csp = $response->headers->get('Content-Security-Policy');

        $this->assertNotNull($csp);
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-[A-Za-z0-9]{32}'/", $csp);
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);

        preg_match("/'nonce-([A-Za-z0-9]+)'/", $csp, $m);
        // Every inline (non-JSON-LD, non-src) script carries the nonce.
        preg_match_all('#<script(?![^>]*\bsrc=)(?![^>]*application/ld\+json)([^>]*)>#', $response->getContent(), $scripts);
        $this->assertNotEmpty($scripts[1]);
        foreach ($scripts[1] as $attrs) {
            $this->assertStringContainsString('nonce="'.$m[1].'"', $attrs);
        }

        $this->assertNotSame($m[1], $this->extractNonce($this->get('/')->headers->get('Content-Security-Policy')), 'nonce changes per request');
    }

    private function extractNonce(string $csp): string
    {
        preg_match("/'nonce-([A-Za-z0-9]+)'/", $csp, $m);

        return $m[1];
    }

    public function test_every_response_has_basic_security_headers(): void
    {
        foreach (['/', '/admin/login', '/sitemap.xml'] as $url) {
            $this->get($url)
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        }

        // The admin panel needs dynamic scripts, so it is excluded from the CSP…
        $this->get('/admin/login')->assertOk()->assertHeaderMissing('Content-Security-Policy');
        // …and HSTS is only sent over HTTPS in production.
        $this->get('/')->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_expired_form_session_returns_the_patient_to_the_form(): void
    {
        Route::middleware('web')->post('/_expired-test', fn () => abort(419));

        $this->from('/appointment')
            ->post('/_expired-test', ['patient_name' => 'Rahim', '_token' => 'old', 'website' => ''])
            ->assertRedirect('/appointment')
            ->assertSessionHasErrors(['form' => 'Your session expired while the page was open. Please check your details and send the request again.'])
            ->assertSessionHasInput('patient_name', 'Rahim');
    }

    public function test_server_errors_show_a_page_that_needs_no_database(): void
    {
        config(['app.debug' => false]);
        Route::get('/_boom', fn () => throw new RuntimeException('boom'));

        $this->get('/_boom')
            ->assertStatus(500)
            ->assertSee('সাময়িক সমস্যা হয়েছে')
            ->assertSee('Something went wrong')
            ->assertSee('tel:+8801790118855', false)
            ->assertDontSee('boom');
    }

    public function test_svg_and_other_non_photo_uploads_are_refused(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ListGalleryItems::class)
            ->callAction('bulkUpload', data: [
                'photos' => [UploadedFile::fake()->create('evil.svg', 2, 'image/svg+xml')],
                'publish' => true,
            ])
            ->assertHasActionErrors();
        $this->assertSame(0, GalleryItem::count());

        $this->expectException(FileUnacceptableForCollection::class);
        GalleryItem::create([])->addMedia(UploadedFile::fake()->create('evil.svg', 2, 'image/svg+xml'))->toMediaCollection('image');
    }

    public function test_forwarded_ip_is_only_trusted_from_configured_proxies(): void
    {
        Route::get('/_ip', fn () => request()->ip());
        $headers = ['X-Forwarded-For' => '203.0.113.9'];

        config(['site.trusted_proxies' => null]);
        $this->get('/_ip', $headers)->assertSee('127.0.0.1');

        config(['site.trusted_proxies' => '*']);
        $this->get('/_ip', $headers)->assertSee('203.0.113.9');
    }
}
