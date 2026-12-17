<?php

namespace App\Support;

/**
 * Bangladeshi mobile numbers: 01[3-9] followed by 8 digits.
 * Accepts Bangla digits, spaces, dashes and the +880 / 880 / 0088 prefixes.
 * Landlines (an 02–09 area code, 9 to 11 digits) are only shown, never used for SMS.
 */
final class BangladeshPhone
{
    private const BANGLA_DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    public static function normalize(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $digits = str_replace(self::BANGLA_DIGITS, range(0, 9), $input);
        $digits = preg_replace('/\D+/', '', $digits) ?? '';
        $digits = preg_replace('/^(00)?880/', '0', $digits) ?? '';

        return self::isValid($digits) ? $digits : null;
    }

    public static function isValid(?string $number): bool
    {
        return $number !== null && preg_match('/^01[3-9]\d{8}$/', $number) === 1;
    }

    /** A landline as digits ("0222 6666 814" → "02226666814"), or null if it is not one. */
    public static function normalizeLandline(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', str_replace(self::BANGLA_DIGITS, range(0, 9), $input)) ?? '';
        $digits = preg_replace('/^(00)?880/', '0', $digits) ?? '';

        return preg_match('/^0[2-9]\d{7,9}$/', $digits) === 1 ? $digits : null;
    }

    /**
     * Dhaka landlines in the client's grouping: "02226666814" → "0222 6666 814",
     * "0258313811" → "02 5831 3811". Other area codes are shown as they are.
     */
    public static function formatLandline(string $number, string $locale = 'en'): string
    {
        $formatted = preg_replace(['/^(02\d{2})(\d{4})(\d{3})$/', '/^(02)(\d{4})(\d{4})$/'], ['$1 $2 $3', '$1 $2 $3'], $number) ?? $number;

        return $locale === 'bn' ? Bangla::digits($formatted) : $formatted;
    }

    /** 01712345678 → +8801712345678 (for tel: links and schema.org). Landlines work the same way. */
    public static function toE164(string $number): string
    {
        return '+88'.$number;
    }

    /** 01712345678 → "01712 345678"-style readable format used on the flyer: "01790 11 88 55". */
    public static function format(string $number, string $locale = 'en'): string
    {
        $formatted = preg_replace('/^(\d{5})(\d{2})(\d{2})(\d{2})$/', '$1 $2 $3 $4', $number) ?? $number;

        return $locale === 'bn' ? Bangla::digits($formatted) : $formatted;
    }
}
