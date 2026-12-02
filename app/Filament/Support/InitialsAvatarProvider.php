<?php

namespace App\Filament\Support;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Filament's default avatars come from ui-avatars.com, which would send
 * every admin user's name to a third-party service. This draws the
 * initials locally as an inline SVG instead.
 */
class InitialsAvatarProvider implements AvatarProvider
{
    public function get(Model $record): string
    {
        $name = (string) ($record->getAttribute('name') ?? '?');
        $initials = Str::of($name)->explode(' ')->filter()->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $svg = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#083D73"/>'
            .'<text x="50%%" y="50%%" dy=".35em" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="26" font-weight="600" fill="#fff">%s</text></svg>',
            e($initials ?: '?'),
        );

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
