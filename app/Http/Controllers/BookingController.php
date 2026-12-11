<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Booking\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function index(Request $request): View
    {
        $selectedStatus = (string) $request->query('status', '');
        $user = $request->user();

        $bookings = $user
            ->bookings()
            ->with('room')
            ->when(
                $selectedStatus !== '' && BookingStatus::tryFrom($selectedStatus) !== null,
                fn ($query) => $query->where('status', $selectedStatus)
            )
            ->latest('booking_date')
            ->latest('start_time')
            ->paginate(10)
            ->withQueryString();

        $rawCounts = $user->bookings()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $summary = [
            'pending' => (int) ($rawCounts[BookingStatus::Pending->value] ?? 0),
            'approved' => (int) ($rawCounts[BookingStatus::Approved->value] ?? 0),
            'completed' => (int) ($rawCounts[BookingStatus::Completed->value] ?? 0),
            'total' => (int) $rawCounts->sum(),
        ];

        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        // Keep today's approved session visible in the quick E-Ticket banner until its end_time passes.
        $upcomingBooking = $user->bookings()
            ->with('room')
            ->where('status', BookingStatus::Approved->value)
            ->where(function ($query) use ($today, $nowTime): void {
                $query->whereDate('booking_date', '>', $today)
                    ->orWhere(function ($sameDay) use ($today, $nowTime): void {
                        $sameDay->whereDate('booking_date', $today)
                            ->where('end_time', '>', $nowTime);
                    });
            })
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->first();

        return view('bookings.index', [
            'bookings' => $bookings,
            'statuses' => BookingStatus::cases(),
            'selectedStatus' => $selectedStatus,
            'summary' => $summary,
            'upcomingBooking' => $upcomingBooking,
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $room = Room::query()->findOrFail($request->integer('room_id'));

        $booking = $this->bookingService->createBooking(
            $request->user(),
            $room,
            $request->validated()
        );

        return redirect()
            ->route('bookings.index')
            ->with('success', "Pemesanan {$booking->booking_code} berhasil diajukan! Menunggu persetujuan admin.");
    }

    public function edit(Request $request, Booking $booking): View
    {
        Gate::authorize('update', $booking);

        $bookedSlots = $booking->room
            ->bookings()
            ->blocking()
            ->whereKeyNot($booking->id)
            ->whereDate('booking_date', $booking->booking_date->toDateString())
            ->orderBy('start_time')
            ->get(['id', 'start_time', 'end_time', 'status']);

        return view('bookings.edit', [
            'booking' => $booking->load('room'),
            'bookedSlots' => $bookedSlots,
        ]);
    }

    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('update', $booking);

        $this->bookingService->updateBooking($booking, $request->validated());

        return redirect()
            ->route('bookings.index')
            ->with('success', "Jadwal pemesanan {$booking->booking_code} berhasil diperbarui.");
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        $this->bookingService->cancelBooking($booking, $request->user()->isAdmin());

        return back()->with('success', "Pemesanan {$booking->booking_code} telah dibatalkan.");
    }

    /**
     * Return occupied slots for a room/date so the booking form can highlight conflicts live.
     */
    public function availability(Request $request, Room $room): JsonResponse
    {
        $date = Booking::parseSafeDate($request->query('date'), allowPast: true);

        // Exclude the booking currently being rescheduled so it does not conflict with itself.
        $ignoreId = $request->integer('ignore_booking_id') ?: null;

        $slots = $room->bookings()
            ->blocking()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->whereDate('booking_date', $date)
            ->orderBy('start_time')
            ->get(['start_time', 'end_time', 'status'])
            ->map(fn (Booking $item): array => [
                'start_time' => substr((string) $item->start_time, 0, 5),
                'end_time' => substr((string) $item->end_time, 0, 5),
                'time_range' => $item->time_range,
                'status' => $item->status->label(),
                'status_value' => $item->status->value,
            ]);

        return response()->json([
            'date' => $date,
            'slots' => $slots,
        ]);
    }
}
