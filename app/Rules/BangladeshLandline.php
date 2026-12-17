<?php

namespace App\Rules;

use App\Support\BangladeshPhone;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A Bangladeshi landline with its area code, e.g. "0222 6666 814" or "02-58313811". */
class BangladeshLandline implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || BangladeshPhone::normalizeLandline($value) === null) {
            $fail('Use a landline with its area code, e.g. 0222 6666 814 or 02-58313811.');
        }
    }
}
