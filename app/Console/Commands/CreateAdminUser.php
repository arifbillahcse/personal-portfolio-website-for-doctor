<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Creates (or updates) an admin-panel user. Passwords are typed at the
 * prompt and never passed as a command-line argument, so they do not end
 * up in shell history or the process list.
 */
class CreateAdminUser extends Command
{
    protected $signature = 'site:user
        {email : Login email}
        {--name= : Display name}
        {--role=admin : admin (full access) or staff (appointments only)}';

    protected $description = 'Create or update a user for the admin panel';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $role = UserRole::tryFrom((string) $this->option('role'));

        if ($role === null) {
            $this->error('Role must be "admin" or "staff".');

            return self::FAILURE;
        }

        if (Validator::make(['email' => $email], ['email' => 'required|email'])->fails()) {
            $this->error('That is not a valid email address.');

            return self::FAILURE;
        }

        $user = User::firstWhere('email', $email);
        $name = $this->option('name') ?: ($user?->name ?? text('Name', required: true));

        $password = password(
            label: $user ? 'New password (leave empty to keep the current one)' : 'Password',
            required: $user === null,
            validate: fn (string $value) => $value === '' && $user
                ? null
                : (Validator::make(['p' => $value], ['p' => Password::min(12)->letters()->numbers()])->fails()
                    ? 'Use at least 12 characters with letters and numbers.'
                    : null),
        );

        $attributes = ['name' => $name, 'role' => $role];
        if ($password !== '') {
            $attributes['password'] = $password; // hashed by the model cast
        }

        $user = User::updateOrCreate(['email' => $email], $attributes);
        $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();

        $this->info(sprintf('%s user %s is ready. Log in at %s', $role->name, $email, url('/admin')));

        return self::SUCCESS;
    }
}
