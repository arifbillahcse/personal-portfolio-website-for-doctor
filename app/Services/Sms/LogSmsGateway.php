<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

/** Development / no-gateway driver: records messages in the log only. */
class LogSmsGateway implements SmsGateway
{
    public function send(string $to, string $message): void
    {
        Log::info('SMS (log driver, not sent)', ['to' => substr($to, 0, 5).'******', 'message' => $message]);
    }
}
