<?php

namespace App\Filament\Concerns;

/**
 * Restricts a resource or page to admins. Staff users only see
 * appointment requests (see AppointmentRequestResource).
 */
trait AdminOnly
{
    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }
}
