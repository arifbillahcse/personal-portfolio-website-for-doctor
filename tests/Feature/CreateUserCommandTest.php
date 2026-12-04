<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateUserCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_a_staff_user_with_a_prompted_password(): void
    {
        $this->artisan('site:user', ['email' => 'Reception@Example.com', '--name' => 'Reception', '--role' => 'staff'])
            ->expectsQuestion('Username (for login)', 'Reception')
            ->expectsQuestion('Password', 'chamber2026secure')
            ->assertSuccessful();

        $user = User::firstWhere('email', 'reception@example.com');
        $this->assertSame('reception', $user->username);
        $this->assertSame(UserRole::Staff, $user->role);
        $this->assertTrue(Hash::check('chamber2026secure', $user->password));
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_rejects_an_unknown_role(): void
    {
        $this->artisan('site:user', ['email' => 'x@example.com', '--name' => 'X', '--role' => 'owner'])
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_username_option_is_validated_and_must_be_free(): void
    {
        User::factory()->create(['username' => 'admin', 'email' => 'first@example.com']);

        $this->artisan('site:user', ['email' => 'second@example.com', '--username' => 'admin', '--name' => 'X'])
            ->expectsOutput('That username is already taken.')
            ->assertFailed();
        $this->artisan('site:user', ['email' => 'second@example.com', '--username' => 'a b', '--name' => 'X'])
            ->assertFailed();

        $this->artisan('site:user', ['email' => 'second@example.com', '--username' => 'Doctor', '--name' => 'X'])
            ->expectsQuestion('Password', 'chamber2026secure')
            ->assertSuccessful();
        $this->assertSame('doctor', User::firstWhere('email', 'second@example.com')->username);
    }

    public function test_existing_user_keeps_their_username_when_the_password_is_reset(): void
    {
        User::factory()->create(['username' => 'arif', 'email' => 'arif@example.com', 'name' => 'Arif']);

        $this->artisan('site:user', ['email' => 'arif@example.com'])
            ->expectsQuestion('New password (leave empty to keep the current one)', 'brandNewPass2026')
            ->assertSuccessful();

        $user = User::firstWhere('email', 'arif@example.com');
        $this->assertSame('arif', $user->username);
        $this->assertTrue(Hash::check('brandNewPass2026', $user->password));
    }
}
