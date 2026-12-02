<?php

namespace App\Support;

final class Bangla
{
    /** Convert ASCII digits to Bangla digits: "610" → "৬১০". */
    public static function digits(string|int $value): string
    {
        return strtr((string) $value, ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']);
    }
}
