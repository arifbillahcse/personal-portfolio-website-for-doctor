<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum VisitType: string implements HasLabel
{
    case New = 'new';
    case FollowUp = 'follow_up';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'New patient',
            self::FollowUp => 'Follow-up',
        };
    }
}
