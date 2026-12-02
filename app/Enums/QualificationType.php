<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum QualificationType: string implements HasLabel
{
    case Degree = 'degree';
    case Fellowship = 'fellowship';
    case Membership = 'membership';
    case Award = 'award';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }
}
