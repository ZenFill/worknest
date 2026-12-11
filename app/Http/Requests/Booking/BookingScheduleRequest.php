<?php

namespace App\Http\Requests\Booking;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Shared schedule validation for creating and rescheduling bookings.
 */
abstract class BookingScheduleRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    protected function scheduleRules(): array
    {
        return [
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['required', 'string', 'min:5', 'max:255'],
        ];
    }

    /**
     * Enforce business-hour, minimum-duration, and same-day cutoff rules once base formats pass.
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $bookingDate = (string) $this->input('booking_date');
                $startRaw = (string) $this->input('start_time');
                $endRaw = (string) $this->input('end_time');

                $start = Carbon::createFromFormat('H:i', $startRaw);
                $end = Carbon::createFromFormat('H:i', $endRaw);

                if ($start->format('H:i') < '07:00' || $end->format('H:i') > '22:00') {
                    $validator->errors()->add('start_time', 'Jam operasional ruang adalah 07:00 hingga 22:00 WIB.');

                    return;
                }

                if ($start->diffInMinutes($end) < 60) {
                    $validator->errors()->add('end_time', 'Durasi pemesanan minimal 1 jam.');

                    return;
                }

                $startDateTime = Carbon::createFromFormat('Y-m-d H:i', "{$bookingDate} {$startRaw}");
                if ($startDateTime->lte(now())) {
                    $validator->errors()->add('start_time', 'Jam mulai untuk hari ini harus lebih dari waktu sekarang.');
                }
            },
        ];
    }
}
