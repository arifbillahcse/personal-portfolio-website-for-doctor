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
 * Sends a patient's serial confirmation SMS on the queue, retrying a few
 * times if the gateway is briefly unavailable, and records when it went out.
 */
class SendSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [30, 120];

    public function __construct(public AppointmentRequest $appointment, public string $message) {}

    public function handle(SmsGateway $sms): void
    {
        $sms->send($this->appointment->phone, $this->message);

        $this->appointment->forceFill(['confirmation_sms_sent_at' => now()])->saveQuietly();
    }
}
