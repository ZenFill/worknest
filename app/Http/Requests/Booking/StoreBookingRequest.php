<?php

namespace App\Http\Requests\Booking;

class StoreBookingRequest extends BookingScheduleRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            ...$this->scheduleRules(),
        ];
    }
}
