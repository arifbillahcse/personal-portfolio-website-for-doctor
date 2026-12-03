<?php

namespace App\Support;

use App\Models\AppointmentRequest;
use Illuminate\Support\Str;

/**
 * The visit details shared by patient SMS texts (confirmation and
 * reminder), in the language the patient used on the website, with
 * Bangla digits for Bangla texts.
 */
final class SmsDetails
{
    /** @return array{locale: string, serial: string, date: string, time: string, place: string} */
    public static function for(AppointmentRequest $appointment, string $dateFormatEn = 'D j M', string $dateFormatBn = 'j F'): array
    {
        $locale = $appointment->locale === 'bn' ? 'bn' : 'en';
        $chamber = $appointment->loadMissing('chamber')->chamber;
        $day = $appointment->preferred_date->copy()->locale($locale);
        $hours = $chamber?->hoursFor($appointment->preferred_date->dayOfWeek);

        $digits = fn (string|int|null $v) => $locale === 'bn' ? Bangla::digits((string) $v) : (string) $v;

        return [
            'locale' => $locale,
            'serial' => $digits($appointment->serial_number),
            'date' => $digits($day->translatedFormat($locale === 'bn' ? $dateFormatBn : $dateFormatEn)),
            'time' => $hours ? TimeLabel::format($hours['opens'], $locale) : '',
            'place' => $chamber
                ? trim(Str::before($chamber->getTranslation('name', $locale), ' —').', '.$chamber->getTranslation('room', $locale), ', ')
                : '',
        ];
    }
}
