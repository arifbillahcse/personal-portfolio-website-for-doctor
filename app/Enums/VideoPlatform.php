<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum VideoPlatform: string implements HasColor, HasLabel
{
    case YouTube = 'youtube';
    case Facebook = 'facebook';

    public function getLabel(): string
    {
        return match ($this) {
            self::YouTube => 'YouTube',
            self::Facebook => 'Facebook',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::YouTube => 'danger',
            self::Facebook => 'info',
        };
    }
}
