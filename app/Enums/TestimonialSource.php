<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TestimonialSource: string implements HasLabel
{
    case Google = 'google';
    case Facebook = 'facebook';
    case InPerson = 'in_person';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Google => 'Google review',
            self::Facebook => 'Facebook',
            self::InPerson => 'In person / written',
            self::Other => 'Other',
        };
    }
}
