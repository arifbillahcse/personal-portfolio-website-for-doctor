<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    /** Every admin-only screen. */
    public static function adminOnlyPages(): array
    {
        return array_map(fn ($u) => [$u], [
            '/admin/doctor-profile',
            '/admin/qualifications',
            '/admin/qualifications/create',
            '/admin/positions',
            '/admin/services',
            '/admin/services/create',
            '/admin/services/asthma/edit',
            '/admin/chambers',
            '/admin/chambers/1/edit',
            '/admin/faqs',
            '/admin/videos/create',
            '/admin/testimonials/create',
            '/admin/gallery-items/create',
            '/admin/articles/create',
            '/admin/article-categories',
            '/admin/users',
            '/admin/settings/general',
            '/admin/settings/seo',
        ]);
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/appointment-requests')->assertRedirect('/admin/login');
    }

    #[DataProvider('adminOnlyPages')]
    public function test_admin_can_open_every_screen(string $url): void
    {
        $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
    }

    #[DataProvider('adminOnlyPages')]
    public function test_staff_cannot_open_admin_only_screens(string $url): void
    {
        $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
    }

    public function test_staff_can_work_with_appointment_requests(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get('/admin')->assertOk();
        $this->actingAs($staff)->get('/admin/appointment-requests')->assertOk();
        $this->actingAs($staff)->get('/admin/appointment-requests/create')->assertOk();
    }
}
