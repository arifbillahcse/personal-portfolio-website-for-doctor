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
            ->expectsQuestion('Password', 'chamber2026secure')
            ->assertSuccessful();

        $user = User::firstWhere('email', 'reception@example.com');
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
}
