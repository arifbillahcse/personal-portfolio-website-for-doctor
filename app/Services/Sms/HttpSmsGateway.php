<?php

namespace App\Services\Sms;

use App\Support\BangladeshPhone;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Generic HTTP gateway driven entirely by config/sms.php, so any
 * Bangladeshi SMS provider can be used without code changes.
 */
class HttpSmsGateway implements SmsGateway
{
    /** @param array<string, mixed> $config */
    public function __construct(private readonly array $config) {}

    public function send(string $to, string $message): void
    {
        if (blank($this->config['url'] ?? null)) {
            throw new SmsException('SMS_HTTP_URL is not configured.');
        }

        parse_str((string) ($this->config['extra'] ?? ''), $extra);

        $payload = [
            ...$extra,
            $this->config['to_param'] => $this->formatNumber($to),
            $this->config['message_param'] => $message,
        ];

        $request = Http::timeout($this->config['timeout'] ?? 15)->acceptJson();
        $response = ($this->config['method'] ?? 'POST') === 'GET'
            ? $request->get($this->config['url'], $payload)
            : $request->asForm()->post($this->config['url'], $payload);

        $expected = $this->config['success_contains'] ?? null;

        if ($response->failed() || (filled($expected) && ! str_contains($response->body(), $expected))) {
            throw new SmsException('SMS gateway rejected the message: HTTP '.$response->status().' '.Str::limit($response->body(), 200));
        }
    }

    private function formatNumber(string $number): string
    {
        return match ($this->config['number_format'] ?? '88') {
            'local' => $number,
            'e164' => BangladeshPhone::toE164($number),
            default => '88'.$number,
        };
    }
}
