<?php

namespace App\Actions;

use App\Enums\AppointmentStatus;
use App\Jobs\SendSms;
use App\Models\AppointmentRequest;
use App\Models\User;
use App\Settings\GeneralSettings;
use App\Support\Bangla;
use App\Support\BangladeshPhone;
use App\Support\TimeLabel;
use Illuminate\Support\Str;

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
        $locale = $appointment->locale === 'bn' ? 'bn' : 'en';
        $chamber = $appointment->loadMissing('chamber')->chamber;
        $date = $appointment->preferred_date->copy()->locale($locale)->translatedFormat($locale === 'bn' ? 'j F' : 'D j M');
        $hours = $chamber ? ($chamber->hoursFor($appointment->preferred_date->dayOfWeek) ?? null) : null;

        $digits = fn (string|int $v) => $locale === 'bn' ? Bangla::digits($v) : (string) $v;

        // The reference stays in Latin digits so staff can search for it.
        return __('site.sms.confirmed', [
            'serial' => $serial ?? $digits($appointment->serial_number),
            'date' => $digits($date),
            'time' => $hours ? TimeLabel::format($hours['opens'], $locale) : '',
            'place' => $chamber ? trim(Str::before($chamber->getTranslation('name', $locale), ' —').', '.$chamber->getTranslation('room', $locale), ', ') : '',
            'phone' => BangladeshPhone::format($this->settings->primary_phone, $locale),
            'reference' => $appointment->reference,
        ], $locale);
    }
}
