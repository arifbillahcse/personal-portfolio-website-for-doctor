<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Validation\ValidationException;
use SensitiveParameter;

/**
 * Admin login with a username and password. An email address typed into
 * the same box also works, for people who only remember their email
 * (it is what "Forgot password?" uses).
 *
 * Filament's rate limit (5 attempts a minute) and timing protection are
 * kept: only the field and the credential lookup change.
 */
class Login extends BaseLogin
{
    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('username')
            ->label('Username')
            ->required()
            ->maxLength(190)
            ->autocomplete('username')
            ->extraInputAttributes(['autocapitalize' => 'none', 'spellcheck' => 'false'])
            ->autofocus();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function getCredentialsFromFormData(#[SensitiveParameter] array $data): array
    {
        $login = strtolower(trim((string) $data['username']));

        return [
            str_contains($login, '@') ? 'email' : 'username' => $login,
            'password' => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.username' => __('filament-panels::auth/pages/login.messages.failed'),
        ]);
    }
}
