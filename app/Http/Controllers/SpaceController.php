<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Enums\RoomType;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpaceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedType = (string) $request->query('type', '');
        $validType = $selectedType !== '' && RoomType::tryFrom($selectedType) !== null;
        $minCapacity = (int) $request->query('capacity', 0);
        $sort = (string) $request->query('sort', 'price_asc');
        $selectedDate = Booking::parseSafeDate($request->query('date'), allowPast: false);

        $query = Room::query()
            ->withCount([
                'bookings as day_bookings_count' => fn ($q) => $q
                    ->blocking()
                    ->whereDate('booking_date', $selectedDate),
            ])
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('floor_location', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($validType, fn ($q) => $q->where('type', $selectedType))
            ->when($minCapacity > 0, fn ($q) => $q->where('capacity', '>=', $minCapacity))
            // Always surface bookable rooms ahead of rooms currently under maintenance.
            ->orderByRaw("CASE WHEN status = 'available' THEN 0 ELSE 1 END");

        match ($sort) {
            'price_desc' => $query->orderByDesc('price_per_hour'),
            'capacity_desc' => $query->orderByDesc('capacity'),
            default => $query->orderBy('price_per_hour'),
        };

        $rooms = $query->get();

        // Category summary cards (reuse $rooms when unfiltered to avoid a duplicate query)
        $hasFilter = $search !== '' || $validType || $minCapacity > 0;
        $availableAll = $hasFilter
            ? Room::query()->available()->get(['type', 'price_per_hour', 'photo_path'])
            : $rooms->filter(fn (Room $r): bool => $r->status === RoomStatus::Available);
        $categorySummaries = [];

        foreach (RoomType::cases() as $type) {
            $group = $availableAll->filter(fn (Room $r): bool => $r->type === $type);
            $minPrice = $group->min('price_per_hour');
            $sample = $group->first();

            $categorySummaries[] = [
                'type' => $type,
                'count' => $group->count(),
                'min_price' => $minPrice ? 'Rp '.number_format($minPrice, 0, ',', '.') : null,
                'photo_url' => $sample?->photo_url ?? asset('images/room-placeholder.svg'),
            ];
        }

        return view('spaces.index', [
            'rooms' => $rooms,
            'roomTypes' => RoomType::cases(),
            'categorySummaries' => $categorySummaries,
            'search' => $search,
            'selectedType' => $selectedType,
            'minCapacity' => $minCapacity,
            'selectedDate' => $selectedDate,
            'sort' => $sort,
        ]);
    }

    public function show(Request $request, Room $room): View
    {
        $selectedDate = Booking::parseSafeDate($request->query('date'), allowPast: false);

        $bookedSlots = $room->bookings()
            ->blocking()
            ->whereDate('booking_date', $selectedDate)
            ->orderBy('start_time')
            ->get(['id', 'start_time', 'end_time', 'status']);

        $relatedRooms = Room::query()
            ->available()
            ->whereKeyNot($room->id)
            ->where('type', $room->type->value)
            ->limit(3)
            ->get();

        return view('spaces.show', [
            'room' => $room,
            'selectedDate' => $selectedDate,
            'bookedSlots' => $bookedSlots,
            'relatedRooms' => $relatedRooms,
        ]);
    }
}
