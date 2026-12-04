<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class UsernameLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel('admin');
        RateLimiter::clear('livewire-rate-limiter:'.sha1(Login::class.'|authenticate|127.0.0.1'));
    }

    public function test_login_page_asks_for_a_username(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Username')->assertDontSee('Email address');
    }

    public function test_admin_logs_in_with_username_and_password(): void
    {
        $user = User::factory()->admin()->create(['username' => 'drmostafa', 'password' => 'correctHorse2026']);

        Livewire::test(Login::class)
            ->set('data.username', ' DrMostafa ')
            ->set('data.password', 'correctHorse2026')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_email_still_works_in_the_same_box(): void
    {
        $user = User::factory()->staff()->create(['email' => 'desk@example.com', 'password' => 'correctHorse2026']);

        Livewire::test(Login::class)
            ->set('data.username', 'desk@example.com')
            ->set('data.password', 'correctHorse2026')
            ->call('authenticate')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_shows_an_error_on_the_username_field(): void
    {
        User::factory()->admin()->create(['username' => 'drmostafa', 'password' => 'correctHorse2026']);

        Livewire::test(Login::class)
            ->set('data.username', 'drmostafa')
            ->set('data.password', 'wrong-password')
            ->call('authenticate')
            ->assertHasErrors(['data.username']);

        $this->assertGuest();
    }

    public function test_every_user_gets_a_username(): void
    {
        $this->assertSame('arif', User::factory()->create(['email' => 'Arif@Example.com'])->username);
        $this->assertSame('arif2', User::factory()->create(['email' => 'arif@another.test'])->username);
    }

    public function test_admin_sets_a_username_for_a_new_staff_member(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Reception', 'username' => 'bad name', 'email' => 'r@example.com', 'role' => 'staff', 'password' => 'receptionPass2026'])
            ->call('create')
            ->assertHasFormErrors(['username']);

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Reception', 'username' => 'Reception', 'email' => 'r@example.com', 'role' => 'staff', 'password' => 'receptionPass2026'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame('reception', User::firstWhere('email', 'r@example.com')->username);
    }
}
