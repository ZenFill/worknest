<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'booking_code',
    'user_id',
    'room_id',
    'booking_date',
    'start_time',
    'end_time',
    'purpose',
    'total_price',
    'status',
    'admin_note',
])]
class Booking extends Model
{
    use HasFactory;

    /**
     * Clean 24-hour half-hour operating slots (07:00 - 22:00).
     *
     * @return list<string>
     */
    public static function operatingTimeOptions(bool $forEnd = false): array
    {
        $slots = [];
        $startHour = $forEnd ? 8 : 7;
        $endHour = $forEnd ? 22 : 21;

        for ($hour = $startHour; $hour <= $endHour; $hour++) {
            $slots[] = sprintf('%02d:00', $hour);
            if ($hour < $endHour) {
                $slots[] = sprintf('%02d:30', $hour);
            }
        }

        return $slots;
    }

    /**
     * Validate a Y-m-d calendar date safely (prevents invalid dates like 2026-99-99 from crashing Carbon/MySQL).
     */
    public static function parseSafeDate(?string $raw, bool $allowPast = false): string
    {
        $today = now()->toDateString();

        if (! $raw || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return $today;
        }

        try {
            $parsed = Carbon::createFromFormat('!Y-m-d', $raw);
        } catch (\Throwable) {
            return $today;
        }

        if (! $parsed || $parsed->format('Y-m-d') !== $raw) {
            return $today;
        }

        $date = $parsed->toDateString();

        if (! $allowPast && $date < $today) {
            return $today;
        }

        return $date;
    }

    /**
     * Check whether the session's scheduled start timestamp has already passed.
     */
    public function hasStarted(): bool
    {
        $date = $this->booking_date->toDateString();
        $start = substr((string) $this->start_time, 0, 5);

        return Carbon::createFromFormat('Y-m-d H:i', "{$date} {$start}")->lte(now());
    }

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'status' => BookingStatus::class,
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Include soft-deleted rooms so historical bookings never lose their room name or photo.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function scopeBlocking(Builder $query): Builder
    {
        return $query->whereIn('status', [
            BookingStatus::Pending->value,
            BookingStatus::Approved->value,
        ]);
    }

    /**
     * Exact interval overlap check: existing.start < new.end AND existing.end > new.start.
     * Adjacent slots (e.g. 09:00-10:00 and 10:00-11:00) do NOT conflict.
     */
    public function scopeOverlapping(
        Builder $query,
        int $roomId,
        string $bookingDate,
        string $startTime,
        string $endTime,
        ?int $ignoreBookingId = null,
    ): Builder {
        return $query
            ->where('room_id', $roomId)
            ->whereDate('booking_date', $bookingDate)
            ->blocking()
            ->when($ignoreBookingId, fn (Builder $q) => $q->where('id', '!=', $ignoreBookingId))
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);
    }

    public function durationHours(): float
    {
        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);

        return round($start->diffInMinutes($end) / 60, 2);
    }

    protected function timeRange(): Attribute
    {
        return Attribute::get(function (): string {
            $start = substr((string) $this->start_time, 0, 5);
            $end = substr((string) $this->end_time, 0, 5);

            return "{$start} - {$end}";
        });
    }

    protected function formattedTotalPrice(): Attribute
    {
        return Attribute::get(
            fn (): string => 'Rp '.number_format($this->total_price, 0, ',', '.')
        );
    }
}
