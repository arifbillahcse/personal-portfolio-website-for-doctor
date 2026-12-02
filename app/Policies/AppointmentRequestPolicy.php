<?php

namespace App\Policies;

use App\Models\AppointmentRequest;
use App\Models\User;

/**
 * Staff can see, add (phone bookings) and update requests.
 * Only admins can delete patient records.
 */
class AppointmentRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AppointmentRequest $request): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AppointmentRequest $request): bool
    {
        return true;
    }

    public function delete(User $user, AppointmentRequest $request): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
