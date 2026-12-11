<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Centralizes booking pricing, conflict-free scheduling, and status transitions.
 */
class BookingService
{
    public function calculateTotalPrice(Room $room, string $startTime, string $endTime): int
    {
        $start = Carbon::parse($startTime);
        $end = Carbon::parse($endTime);
        $minutes = $start->diffInMinutes($end);

        if ($minutes <= 0) {
            return 0;
        }

        return (int) round(($minutes / 60) * $room->price_per_hour);
    }

    /**
     * @param  array{booking_date: string, start_time: string, end_time: string, purpose: string}  $data
     */
    public function createBooking(User $user, Room $room, array $data): Booking
    {
        $startTime = $this->normalizeTime($data['start_time']);
        $endTime = $this->normalizeTime($data['end_time']);

        return DB::transaction(function () use ($user, $room, $data, $startTime, $endTime): Booking {
            // Lock the room row to serialize concurrent booking attempts on the same space.
            $lockedRoom = Room::query()->whereKey($room->id)->lockForUpdate()->firstOrFail();

            if ($lockedRoom->status !== RoomStatus::Available) {
                throw ValidationException::withMessages([
                    'room_id' => 'Ruangan ini sedang dalam perawatan dan belum dapat dipesan.',
                ]);
            }

            $this->assertNoConflict($lockedRoom->id, $data['booking_date'], $startTime, $endTime);

            return Booking::query()->create([
                'booking_code' => $this->generateBookingCode($data['booking_date']),
                'user_id' => $user->id,
                'room_id' => $lockedRoom->id,
                'booking_date' => $data['booking_date'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'purpose' => trim($data['purpose']),
                'total_price' => $this->calculateTotalPrice($lockedRoom, $startTime, $endTime),
                'status' => BookingStatus::Pending,
            ]);
        });
    }

    /**
     * @param  array{booking_date: string, start_time: string, end_time: string, purpose: string}  $data
     */
    public function updateBooking(Booking $booking, array $data): Booking
    {
        if (! $booking->status->canBeEditedByMember()) {
            throw ValidationException::withMessages([
                'booking' => 'Hanya pemesanan berstatus menunggu yang dapat diubah jadwalnya.',
            ]);
        }

        $startTime = $this->normalizeTime($data['start_time']);
        $endTime = $this->normalizeTime($data['end_time']);

        return DB::transaction(function () use ($booking, $data, $startTime, $endTime): Booking {
            // Re-lock the room row before checking overlaps so reschedules cannot race new bookings.
            $lockedRoom = Room::query()->whereKey($booking->room_id)->lockForUpdate()->firstOrFail();

            if ($lockedRoom->status !== RoomStatus::Available) {
                throw ValidationException::withMessages([
                    'booking_date' => 'Ruangan ini sedang dalam perawatan dan tidak dapat dijadwal ulang.',
                ]);
            }

            $this->assertNoConflict(
                $lockedRoom->id,
                $data['booking_date'],
                $startTime,
                $endTime,
                $booking->id
            );

            $booking->update([
                'booking_date' => $data['booking_date'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'purpose' => trim($data['purpose']),
                'total_price' => $this->calculateTotalPrice($lockedRoom, $startTime, $endTime),
            ]);

            return $booking->fresh(['room', 'user']);
        });
    }

    public function cancelBooking(Booking $booking, bool $byAdmin = false): Booking
    {
        if (! $booking->status->canBeCancelledByMember()) {
            throw ValidationException::withMessages([
                'status' => 'Pemesanan ini tidak lagi dapat dibatalkan.',
            ]);
        }

        // Members cannot cancel once the session has begun; admins retain override access.
        if (! $byAdmin && $booking->hasStarted()) {
            throw ValidationException::withMessages([
                'status' => 'Sesi yang sudah dimulai atau terlewati tidak dapat dibatalkan.',
            ]);
        }

        $booking->update([
            'status' => BookingStatus::Cancelled,
        ]);

        return $booking->fresh();
    }

    public function transitionStatus(Booking $booking, BookingStatus $targetStatus, ?string $adminNote = null): Booking
    {
        $allowed = $booking->status->allowedAdminTransitions();

        if (! in_array($targetStatus, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => "Status tidak dapat diubah dari {$booking->status->label()} ke {$targetStatus->label()}.",
            ]);
        }

        $booking->update([
            'status' => $targetStatus,
            // Preserve any existing admin note when the new transition omits one.
            'admin_note' => $adminNote !== null && trim($adminNote) !== ''
                ? trim($adminNote)
                : $booking->admin_note,
        ]);

        return $booking->fresh(['room', 'user']);
    }

    private function assertNoConflict(
        int $roomId,
        string $bookingDate,
        string $startTime,
        string $endTime,
        ?int $ignoreBookingId = null,
    ): void {
        $conflict = Booking::query()
            ->overlapping($roomId, $bookingDate, $startTime, $endTime, $ignoreBookingId)
            ->first();

        if ($conflict) {
            throw ValidationException::withMessages([
                'start_time' => "Slot waktu bentrok dengan pemesanan lain ({$conflict->time_range} WIB). Silakan pilih jam lain.",
            ]);
        }
    }

    /**
     * Pad HH:MM inputs to HH:MM:SS so SQL TIME comparisons stay consistent across drivers.
     */
    private function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time.':00' : $time;
    }

    private function generateBookingCode(string $bookingDate): string
    {
        $datePart = str_replace('-', '', $bookingDate);

        do {
            $code = 'WN-'.$datePart.'-'.strtoupper(Str::random(4));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
