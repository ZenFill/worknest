<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoomStatus;
use App\Enums\RoomType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomRequest;
use App\Http\Requests\Admin\UpdateRoomRequest;
use App\Models\Room;
use App\Services\RoomPhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class RoomController extends Controller
{
    public function __construct(private readonly RoomPhotoService $photoService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $type = (string) $request->query('type', '');
        $showArchived = $request->boolean('archived');

        $rooms = Room::query()
            ->when($showArchived, fn ($query) => $query->onlyTrashed())
            ->withCount('bookings')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('floor_location', 'like', "%{$search}%");
                });
            })
            ->when(
                $type !== '' && RoomType::tryFrom($type) !== null,
                fn ($query) => $query->where('type', $type)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.rooms.index', [
            'rooms' => $rooms,
            'roomTypes' => RoomType::cases(),
            'search' => $search,
            'selectedType' => $type,
            'showArchived' => $showArchived,
            'archivedCount' => Room::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.rooms.create', [
            'roomTypes' => RoomType::cases(),
            'roomStatuses' => RoomStatus::cases(),
            'facilitiesList' => Room::availableFacilities(),
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $photoPath = $this->photoService->store($request->file('photo'));

        try {
            $room = Room::query()->create([
                'name' => trim($validated['name']),
                'slug' => Room::generateUniqueSlug($validated['name']),
                'type' => $validated['type'],
                'capacity' => $validated['capacity'],
                'floor_location' => trim($validated['floor_location']),
                'facilities' => array_values($validated['facilities'] ?? []),
                'price_per_hour' => $validated['price_per_hour'],
                'description' => trim($validated['description']),
                'status' => $validated['status'],
                'photo_path' => $photoPath,
            ]);
        } catch (Throwable $e) {
            // Avoid leaving an orphaned upload on disk if the insert fails.
            $this->photoService->delete($photoPath);

            throw $e;
        }

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil ditambahkan.");
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', [
            'room' => $room,
            'roomTypes' => RoomType::cases(),
            'roomStatuses' => RoomStatus::cases(),
            'facilitiesList' => Room::availableFacilities(),
        ]);
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $validated = $request->validated();
        $oldPhotoPath = $room->photo_path;
        $newPhotoPath = $request->hasFile('photo')
            ? $this->photoService->store($request->file('photo'))
            : null;

        try {
            $room->update([
                'name' => trim($validated['name']),
                'slug' => $room->name !== trim($validated['name'])
                    ? Room::generateUniqueSlug($validated['name'], $room->id)
                    : $room->slug,
                'type' => $validated['type'],
                'capacity' => $validated['capacity'],
                'floor_location' => trim($validated['floor_location']),
                'facilities' => array_values($validated['facilities'] ?? []),
                'price_per_hour' => $validated['price_per_hour'],
                'description' => trim($validated['description']),
                'status' => $validated['status'],
                'photo_path' => $newPhotoPath ?? $oldPhotoPath,
            ]);
        } catch (Throwable $e) {
            if ($newPhotoPath !== null) {
                $this->photoService->delete($newPhotoPath);
            }

            throw $e;
        }

        // Delete the previous file only after the database record points to the new upload.
        if ($newPhotoPath !== null) {
            $this->photoService->delete($oldPhotoPath);
        }

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil diperbarui.");
    }

    public function destroy(Room $room): RedirectResponse
    {
        $name = $room->name;

        // Soft-delete rooms with booking history so member/admin records keep resolving cleanly.
        if ($room->bookings()->exists()) {
            $room->delete();

            return redirect()
                ->route('admin.rooms.index')
                ->with('success', "Ruangan \"{$name}\" diarsipkan agar riwayat booking tetap aman.");
        }

        $photoPath = $room->photo_path;
        $room->forceDelete();
        $this->photoService->delete($photoPath);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$name}\" berhasil dihapus permanen.");
    }

    public function restore(int $roomId): RedirectResponse
    {
        $room = Room::onlyTrashed()->findOrFail($roomId);
        $room->restore();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil dipulihkan ke daftar aktif.");
    }
}
