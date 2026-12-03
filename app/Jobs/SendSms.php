<?php

namespace App\Jobs;

use App\Models\AppointmentRequest;
use App\Services\Sms\SmsGateway;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Sends a patient SMS (serial confirmation or visit reminder) on the queue,
 * retrying a few times if the gateway is briefly unavailable, and records
 * when it went out in the matching column.
 */
class SendSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [30, 120];

    public const CONFIRMATION = 'confirmation_sms_sent_at';

    public const REMINDER = 'reminder_sms_sent_at';

    public function __construct(
        public AppointmentRequest $appointment,
        public string $message,
        public string $sentColumn = self::CONFIRMATION,
    ) {
        if (! in_array($sentColumn, [self::CONFIRMATION, self::REMINDER], true)) {
            throw new \InvalidArgumentException("Unknown SMS column [{$sentColumn}].");
        }
    }

    public function handle(SmsGateway $sms): void
    {
        $sms->send($this->appointment->phone, $this->message);

        $this->appointment->forceFill([$this->sentColumn => now()])->saveQuietly();
    }
}
