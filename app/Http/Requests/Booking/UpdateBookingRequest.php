<?php

namespace App\Http\Requests\Booking;

class UpdateBookingRequest extends BookingScheduleRequest
{
    public function authorize(): bool
    {
        $booking = $this->route('booking');

        return $booking && $this->user()?->can('update', $booking);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->scheduleRules();
    }
}
