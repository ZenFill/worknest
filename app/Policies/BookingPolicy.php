<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function update(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id
            && $booking->status->canBeEditedByMember()
            && ! $booking->hasStarted();
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if (! $booking->status->canBeCancelledByMember()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $booking->user_id === $user->id && ! $booking->hasStarted();
    }
}
