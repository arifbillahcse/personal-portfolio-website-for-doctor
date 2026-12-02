<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Verifies a Cloudflare Turnstile token server-side.
 *
 * If Cloudflare cannot be reached at all, the request is let through (and
 * logged) rather than turning patients away; the honeypot and rate limits
 * still protect the form. A token Cloudflare rejects always fails.
 */
class Turnstile implements ValidationRule
{
    public const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function __construct(private readonly ?string $ip = null) {}

    public static function enabled(): bool
    {
        return filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key'));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            $fail(__('site.form.err_captcha'));

            return;
        }

        try {
            $response = Http::asForm()->timeout(8)->post(self::VERIFY_URL, array_filter([
                'secret' => config('services.turnstile.secret_key'),
                'response' => $value,
                'remoteip' => $this->ip,
            ]));
        } catch (ConnectionException $e) {
            Log::warning('Turnstile unreachable; allowing request', ['error' => $e->getMessage()]);

            return;
        }

        if (! $response->successful() || $response->json('success') !== true) {
            $fail(__('site.form.err_captcha'));
        }
    }
}
