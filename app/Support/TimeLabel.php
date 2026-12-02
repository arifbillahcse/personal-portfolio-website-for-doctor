<?php

namespace App\Support;

/**
 * Human time labels matching how the client's flyer writes them:
 * en "4 PM", "4:30 PM"; bn "বিকাল ৪টা", "রাত ৯টা", "বিকাল ৪:৩০".
 * resources/js mirrors this logic for the live "open now" badge.
 */
final class TimeLabel
{
    public static function format(string $hhmm, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        [$h, $m] = array_map('intval', explode(':', substr($hhmm, 0, 5)));
        $h12 = $h % 12 ?: 12;

        if ($locale === 'bn') {
            $period = match (true) {
                $h < 4 => 'রাত',
                $h < 6 => 'ভোর',
                $h < 12 => 'সকাল',
                $h < 15 => 'দুপুর',
                $h < 18 => 'বিকাল',
                $h < 20 => 'সন্ধ্যা',
                default => 'রাত',
            };
            $time = $m === 0 ? $h12.'টা' : $h12.':'.str_pad((string) $m, 2, '0', STR_PAD_LEFT);

            return $period.' '.Bangla::digits($time);
        }

        return ($m === 0 ? $h12 : $h12.':'.str_pad((string) $m, 2, '0', STR_PAD_LEFT)).' '.($h < 12 ? 'AM' : 'PM');
    }
}
