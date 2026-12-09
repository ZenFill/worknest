<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Enums\RoomType;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminRoomCrudTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'room.png'): UploadedFile
    {
        // Valid 1x1 PNG binary (works without PHP GD extension)
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_member_cannot_access_admin_routes(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->actingAs($member)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($member)->get(route('admin.rooms.index'))->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_room_with_photo_cleanup(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        // Create
        $createResponse = $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'name' => 'Cobalt Studio',
            'type' => RoomType::MeetingRoom->value,
            'capacity' => 10,
            'floor_location' => 'Level 3, West Wing',
            'facilities' => ['High-Speed Wi-Fi', '4K Projector'],
            'price_per_hour' => 180000,
            'description' => 'Bright meeting studio with glass whiteboard and natural light.',
            'status' => RoomStatus::Available->value,
            'photo' => $this->fakePng('initial.png'),
        ]);

        $createResponse->assertRedirect(route('admin.rooms.index'));
        $room = Room::query()->where('name', 'Cobalt Studio')->firstOrFail();
        $initialPhoto = $room->photo_path;

        $this->assertNotNull($initialPhoto);
        Storage::disk('public')->assertExists($initialPhoto);

        // Update with replacement photo (old photo must be removed)
        $updateResponse = $this->actingAs($admin)->put(route('admin.rooms.update', $room), [
            'name' => 'Cobalt Studio Plus',
            'type' => RoomType::PrivateOffice->value,
            'capacity' => 12,
            'floor_location' => 'Level 4, West Wing',
            'facilities' => ['High-Speed Wi-Fi', 'Soundproof'],
            'price_per_hour' => 210000,
            'description' => 'Updated spacious office suite with panoramic sky views.',
            'status' => RoomStatus::Available->value,
            'photo' => $this->fakePng('updated.png'),
        ]);

        $updateResponse->assertRedirect(route('admin.rooms.index'));
        $room->refresh();

        $this->assertSame('Cobalt Studio Plus', $room->name);
        $this->assertNotSame($initialPhoto, $room->photo_path);
        Storage::disk('public')->assertMissing($initialPhoto);
        Storage::disk('public')->assertExists($room->photo_path);

        // Delete unused room -> permanently deleted + photo deleted
        $finalPhoto = $room->photo_path;
        $this->actingAs($admin)
            ->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
        Storage::disk('public')->assertMissing($finalPhoto);
    }

    public function test_deleting_room_with_bookings_soft_deletes_to_preserve_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member']);

        $room = Room::query()->create([
            'name' => 'Preserve Me Room',
            'slug' => 'preserve-me-room',
            'type' => RoomType::FocusPod,
            'capacity' => 2,
            'floor_location' => 'Level 1',
            'facilities' => ['High-Speed Wi-Fi'],
            'price_per_hour' => 80000,
            'description' => 'Compact quiet room used for history preservation check.',
            'status' => RoomStatus::Available,
        ]);

        $booking = Booking::query()->create([
            'booking_code' => 'WN-TEST-0001',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'purpose' => 'Sprint planning',
            'total_price' => 160000,
            'status' => BookingStatus::Approved,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect(route('admin.rooms.index'));

        $this->assertSoftDeleted('rooms', ['id' => $room->id]);
        $this->assertSame('Preserve Me Room', $booking->fresh()->room->name);

        // Admin can view archived tab and restore the room
        $this->actingAs($admin)
            ->get(route('admin.rooms.index', ['archived' => 1]))
            ->assertOk()
            ->assertSee('Preserve Me Room');

        $this->actingAs($admin)
            ->patch(route('admin.rooms.restore', $room->id))
            ->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'deleted_at' => null,
        ]);
    }

    public function test_admin_can_reject_booking_with_custom_note(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member']);

        $room = Room::query()->create([
            'name' => 'Note Room',
            'slug' => 'note-room',
            'type' => RoomType::MeetingRoom,
            'capacity' => 8,
            'floor_location' => 'Level 2',
            'facilities' => ['High-Speed Wi-Fi'],
            'price_per_hour' => 150000,
            'description' => 'Meeting room for testing admin rejection notes.',
            'status' => RoomStatus::Available,
        ]);

        $booking = Booking::query()->create([
            'booking_code' => 'WN-REJECT-NOTE',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'purpose' => 'Client Demo',
            'total_price' => 300000,
            'status' => BookingStatus::Pending,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $booking), [
                'status' => BookingStatus::Rejected->value,
                'admin_note' => 'AV projector calibration scheduled at 10:00.',
            ])
            ->assertRedirect();

        $booking->refresh();
        $this->assertSame(BookingStatus::Rejected, $booking->status);
        $this->assertSame('AV projector calibration scheduled at 10:00.', $booking->admin_note);
    }

    public function test_admin_dashboard_displays_today_schedule_and_invalid_admin_booking_date_is_safe(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member']);

        $room = Room::query()->create([
            'name' => 'Executive Lounge',
            'slug' => 'executive-lounge',
            'type' => RoomType::MeetingRoom,
            'capacity' => 8,
            'floor_location' => 'Level 3',
            'facilities' => ['High-Speed Wi-Fi'],
            'price_per_hour' => 175000,
            'description' => 'Executive room used for daily schedule dashboard checks.',
            'status' => RoomStatus::Available,
        ]);

        Booking::query()->create([
            'booking_code' => 'WN-TODAY-01',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => now()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'purpose' => 'Board Kickoff',
            'total_price' => 350000,
            'status' => BookingStatus::Approved,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Executive Lounge')
            ->assertSee('09:00')
            ->assertViewHas('todaySchedule', fn ($schedule): bool => $schedule->count() === 1);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index', ['date' => '2026-99-99']))
            ->assertOk()
            ->assertViewHas('dateFilter', '');
    }
}
