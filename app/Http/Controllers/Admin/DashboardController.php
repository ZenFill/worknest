<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();

        $metrics = [
            'total_rooms' => Room::query()->count(),
            'available_rooms' => Room::query()->where('status', RoomStatus::Available->value)->count(),
            'pending_bookings' => Booking::query()->where('status', BookingStatus::Pending->value)->count(),
            'today_bookings' => Booking::query()
                ->whereDate('booking_date', $today)
                ->blocking()
                ->count(),
            'confirmed_revenue' => (int) Booking::query()
                ->whereIn('status', [BookingStatus::Approved->value, BookingStatus::Completed->value])
                ->sum('total_price'),
        ];

        $pendingQueue = Booking::query()
            ->with(['user', 'room'])
            ->where('status', BookingStatus::Pending->value)
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        $todaySchedule = Booking::query()
            ->with(['user', 'room'])
            ->whereDate('booking_date', $today)
            ->blocking()
            ->orderBy('start_time')
            ->get();

        $recentBookings = Booking::query()
            ->with(['user', 'room'])
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'pendingQueue' => $pendingQueue,
            'todaySchedule' => $todaySchedule,
            'recentBookings' => $recentBookings,
        ]);
    }
}
