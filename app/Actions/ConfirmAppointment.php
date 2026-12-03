<?php

namespace App\Actions;

use App\Enums\AppointmentStatus;
use App\Jobs\SendSms;
use App\Models\AppointmentRequest;
use App\Models\User;
use App\Settings\GeneralSettings;
use App\Support\BangladeshPhone;
use App\Support\SmsDetails;

/**
 * Confirms a serial request (staff action) and, when enabled, texts the
 * patient their serial number in the language they used on the website.
 */
class ConfirmAppointment
{
    public function __construct(private readonly GeneralSettings $settings) {}

    public function handle(AppointmentRequest $appointment, int $serial, User $by, bool $sendSms = true): void
    {
        $appointment->update([
            'status' => AppointmentStatus::Confirmed,
            'serial_number' => $serial,
            'handled_by' => $by->getKey(),
        ]);

        if ($sendSms && $this->settings->sms_confirmations_enabled) {
            SendSms::dispatch($appointment, $this->message($appointment));
        }
    }

    /** @param  string|null  $serial  override for previews (e.g. "#") */
    public function message(AppointmentRequest $appointment, ?string $serial = null): string
    {
        $details = SmsDetails::for($appointment);
        $locale = $details['locale'];

        // The reference stays in Latin digits so staff can search for it.
        return __($details['time'] !== '' ? 'site.sms.confirmed' : 'site.sms.confirmed_no_time', [
            'serial' => $serial ?? $details['serial'],
            'date' => $details['date'],
            'time' => $details['time'],
            'place' => $details['place'],
            'phone' => BangladeshPhone::format($this->settings->primary_phone, $locale),
            'reference' => $appointment->reference,
        ], $locale);
    }
}
