<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /** Lower-case letters, digits, dot, dash and underscore; 3 to 30 characters. */
    public const USERNAME_RULE = 'regex:/^[a-z0-9._-]{3,30}$/';

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            $user->username = $user->username !== null ? strtolower(trim($user->username)) : null;
            $user->username ??= static::freeUsername((string) strstr((string) $user->email, '@', true));
        });
    }

    /** A free username based on $base, e.g. "arif", then "arif2", "arif3"… */
    public static function freeUsername(string $base): string
    {
        $base = substr(preg_replace('/[^a-z0-9._-]/', '', strtolower($base)) ?: 'user', 0, 26);
        $base = strlen($base) < 3 ? str_pad($base, 3, '0') : $base;
        $username = $base;

        for ($i = 2; static::where('username', $username)->exists(); $i++) {
            $username = $base.$i;
        }

        return $username;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role instanceof UserRole;
    }
}
