<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingStatusRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));
        $rawDate = trim((string) $request->query('date', ''));
        // Ignore malformed date query values instead of falling back to today's date silently.
        $date = $rawDate !== '' && Booking::parseSafeDate($rawDate, allowPast: true) === $rawDate
            ? $rawDate
            : '';

        $bookings = Booking::query()
            ->with(['user', 'room'])
            ->when(
                $status !== '' && BookingStatus::tryFrom($status) !== null,
                fn ($query) => $query->where('status', $status)
            )
            ->when($date !== '', fn ($query) => $query->whereDate('booking_date', $date))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('room', fn ($r) => $r->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('booking_date')
            ->latest('start_time')
            ->paginate(12)
            ->withQueryString();

        $rawCounts = Booking::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusCounts = [
            'all' => (int) $rawCounts->sum(),
        ];
        foreach (BookingStatus::cases() as $case) {
            $statusCounts[$case->value] = (int) ($rawCounts[$case->value] ?? 0);
        }

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => BookingStatus::cases(),
            'statusCounts' => $statusCounts,
            'selectedStatus' => $status,
            'search' => $search,
            'selectedDate' => $date,
        ]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $target = BookingStatus::from($request->string('status')->value());

        $this->bookingService->transitionStatus(
            $booking,
            $target,
            $request->input('admin_note')
        );

        return back()->with('success', "Status pemesanan {$booking->booking_code} diubah menjadi {$target->label()}.");
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $code = $booking->booking_code;
        $booking->delete();

        return back()->with('success', "Data pemesanan {$code} berhasil dihapus.");
    }
}
