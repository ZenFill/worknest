<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Enums\RoomType;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkNestBookingTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleRoom(): Room
    {
        return Room::query()->create([
            'name' => 'Skyline Boardroom',
            'slug' => 'skyline-boardroom',
            'type' => RoomType::MeetingRoom,
            'capacity' => 10,
            'floor_location' => 'Level 3',
            'facilities' => ['High-Speed Wi-Fi', '4K Projector'],
            'price_per_hour' => 200000,
            'description' => 'Sunlit boardroom for presentations and team workshops.',
            'status' => RoomStatus::Available,
        ]);
    }

    public function test_public_catalog_and_space_detail_load_successfully(): void
    {
        $room = $this->createSampleRoom();

        $this->get(route('spaces.index'))
            ->assertOk()
            ->assertSee('Skyline Boardroom');

        $this->get(route('spaces.show', $room))
            ->assertOk()
            ->assertSee('Rp 200.000');
    }

    public function test_booking_calculates_price_and_blocks_overlapping_slots_while_allowing_adjacent(): void
    {
        $room = $this->createSampleRoom();
        $member = User::factory()->create(['role' => 'member']);
        $date = now()->addDays(2)->toDateString();

        // 1. Create initial 09:00 - 11:00 booking (2 hours x 200,000 = 400,000)
        $this->actingAs($member)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'purpose' => 'Product Architecture Review',
        ])->assertRedirect(route('bookings.index'));

        $booking = Booking::query()->firstOrFail();
        $this->assertSame(400000, $booking->total_price);
        $this->assertSame(BookingStatus::Pending, $booking->status);

        // 2. Partial overlap (10:00 - 12:00) must be rejected
        $this->actingAs($member)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'purpose' => 'Conflicting Session',
        ])->assertSessionHasErrors('start_time');

        // 3. Full enclosing overlap (08:00 - 12:00) must be rejected
        $this->actingAs($member)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '08:00',
            'end_time' => '12:00',
            'purpose' => 'Enclosing Conflict',
        ])->assertSessionHasErrors('start_time');

        // 4. Adjacent slot (11:00 - 13:00) must succeed
        $this->actingAs($member)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '11:00',
            'end_time' => '13:00',
            'purpose' => 'Back-to-back Follow-up',
        ])->assertRedirect(route('bookings.index'));

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_cancelled_or_rejected_slot_becomes_bookable_again(): void
    {
        $room = $this->createSampleRoom();
        $member = User::factory()->create(['role' => 'member']);
        $date = now()->addDays(3)->toDateString();

        $booking = Booking::query()->create([
            'booking_code' => 'WN-TEST-CANCEL',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '13:00:00',
            'end_time' => '15:00:00',
            'purpose' => 'Original Meeting',
            'total_price' => 400000,
            'status' => BookingStatus::Pending,
        ]);

        // Member cancels
        $this->actingAs($member)
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect();

        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);

        // Re-booking same slot now succeeds
        $this->actingAs($member)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '13:00',
            'end_time' => '15:00',
            'purpose' => 'Reclaimed Slot Meeting',
        ])->assertRedirect(route('bookings.index'));

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_idor_protection_and_admin_approval_workflow(): void
    {
        $room = $this->createSampleRoom();
        $owner = User::factory()->create(['role' => 'member']);
        $otherMember = User::factory()->create(['role' => 'member']);
        $admin = User::factory()->create(['role' => 'admin']);
        $date = now()->addDays(4)->toDateString();

        $booking = Booking::query()->create([
            'booking_code' => 'WN-TEST-IDOR',
            'user_id' => $owner->id,
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'purpose' => 'Private Team Sync',
            'total_price' => 200000,
            'status' => BookingStatus::Pending,
        ]);

        // Another member cannot edit or cancel owner's booking
        $this->actingAs($otherMember)
            ->get(route('bookings.edit', $booking))
            ->assertForbidden();

        $this->actingAs($otherMember)
            ->patch(route('bookings.cancel', $booking))
            ->assertForbidden();

        // Admin approves booking
        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $booking), [
                'status' => BookingStatus::Approved->value,
                'admin_note' => 'Ready with coffee.',
            ])
            ->assertRedirect();

        $this->assertSame(BookingStatus::Approved, $booking->fresh()->status);

        // Owner can no longer edit an approved booking
        $this->actingAs($owner)
            ->get(route('bookings.edit', $booking))
            ->assertForbidden();
    }

    public function test_same_day_past_start_time_is_rejected(): void
    {
        $room = $this->createSampleRoom();
        $member = User::factory()->create(['role' => 'member']);

        $this->travelTo(now()->setTime(14, 30));

        $this->actingAs($member)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => now()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'purpose' => 'Late Past Slot Attempt',
        ])->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_member_can_reschedule_pending_booking_and_respects_other_conflicts(): void
    {
        $room = $this->createSampleRoom();
        $member = User::factory()->create(['role' => 'member']);
        $date = now()->addDays(5)->toDateString();

        $first = Booking::query()->create([
            'booking_code' => 'WN-EDIT-1',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'purpose' => 'Initial Sync',
            'total_price' => 200000,
            'status' => BookingStatus::Pending,
        ]);

        Booking::query()->create([
            'booking_code' => 'WN-EDIT-2',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => $date,
            'start_time' => '13:00:00',
            'end_time' => '15:00:00',
            'purpose' => 'Blocked Afternoon Slot',
            'total_price' => 400000,
            'status' => BookingStatus::Approved,
        ]);

        // Moving into blocked slot fails
        $this->actingAs($member)->put(route('bookings.update', $first), [
            'booking_date' => $date,
            'start_time' => '14:00',
            'end_time' => '16:00',
            'purpose' => 'Clashing Move',
        ])->assertSessionHasErrors('start_time');

        // Moving to free slot updates time and recalculates total price (3h x 200k = 600k)
        $this->actingAs($member)->put(route('bookings.update', $first), [
            'booking_date' => $date,
            'start_time' => '10:00',
            'end_time' => '13:00',
            'purpose' => 'Extended Workshop',
        ])->assertRedirect(route('bookings.index'));

        $first->refresh();
        $this->assertSame('10:00:00', $first->start_time);
        $this->assertSame(600000, $first->total_price);

        // Availability JSON returns both active slots
        $this->getJson(route('spaces.availability', [$room, 'date' => $date]))
            ->assertOk()
            ->assertJsonCount(2, 'slots');

        // My Bookings status filter shows only approved booking when filtered
        $this->actingAs($member)
            ->get(route('bookings.index', ['status' => 'approved']))
            ->assertOk()
            ->assertSee('WN-EDIT-2')
            ->assertDontSee('WN-EDIT-1');
    }

    public function test_invalid_or_past_date_query_parameters_safely_fallback_without_500(): void
    {
        $room = $this->createSampleRoom();
        $today = now()->toDateString();

        $this->get(route('spaces.index', ['date' => '2026-99-99']))
            ->assertOk()
            ->assertViewHas('selectedDate', $today);

        $this->get(route('spaces.show', [$room, 'date' => '2026-02-30']))
            ->assertOk()
            ->assertViewHas('selectedDate', $today);

        $this->get(route('spaces.show', [$room, 'date' => '2020-01-01']))
            ->assertOk()
            ->assertViewHas('selectedDate', $today);

        $this->getJson(route('spaces.availability', [$room, 'date' => '2026-99-99']))
            ->assertOk()
            ->assertJsonPath('date', $today);
    }

    public function test_catalog_sorting_and_daily_booking_count_work(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $today = now()->toDateString();

        $cheapSmall = Room::query()->create([
            'name' => 'Pod Hemat',
            'slug' => 'pod-hemat',
            'type' => RoomType::FocusPod,
            'capacity' => 4,
            'floor_location' => 'Level 1',
            'facilities' => ['High-Speed Wi-Fi'],
            'price_per_hour' => 100000,
            'description' => 'Quiet solo focus pod for deep work sessions.',
            'status' => RoomStatus::Available,
        ]);

        $expensiveLarge = Room::query()->create([
            'name' => 'Hall Besar',
            'slug' => 'hall-besar',
            'type' => RoomType::EventSpace,
            'capacity' => 20,
            'floor_location' => 'Level 5',
            'facilities' => ['High-Speed Wi-Fi', '4K Projector'],
            'price_per_hour' => 350000,
            'description' => 'Large presentation hall for workshops and townhalls.',
            'status' => RoomStatus::Available,
        ]);

        Booking::query()->create([
            'booking_code' => 'WN-COUNT-1',
            'user_id' => $member->id,
            'room_id' => $cheapSmall->id,
            'booking_date' => $today,
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'purpose' => 'Morning Focus',
            'total_price' => 200000,
            'status' => BookingStatus::Approved,
        ]);

        $this->get(route('spaces.index', ['sort' => 'price_desc', 'date' => $today]))
            ->assertOk()
            ->assertSeeInOrder(['Hall Besar', 'Pod Hemat'])
            ->assertViewHas('rooms', function ($rooms) use ($cheapSmall, $expensiveLarge): bool {
                $small = $rooms->firstWhere('id', $cheapSmall->id);
                $large = $rooms->firstWhere('id', $expensiveLarge->id);

                return $small?->day_bookings_count === 1 && $large?->day_bookings_count === 0;
            });

        $this->get(route('spaces.index', ['sort' => 'capacity_desc', 'date' => $today]))
            ->assertOk()
            ->assertSeeInOrder(['Hall Besar', 'Pod Hemat']);
    }

    public function test_member_cannot_cancel_started_booking_and_upcoming_skips_finished_today(): void
    {
        $this->travelTo(now()->setTime(18, 0));

        $room = $this->createSampleRoom();
        $member = User::factory()->create(['role' => 'member']);

        $finishedToday = Booking::query()->create([
            'booking_code' => 'WN-PAST-TODAY',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => now()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'purpose' => 'Finished Morning Sync',
            'total_price' => 400000,
            'status' => BookingStatus::Approved,
        ]);

        $startedPending = Booking::query()->create([
            'booking_code' => 'WN-STARTED-PENDING',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => now()->toDateString(),
            'start_time' => '17:00:00',
            'end_time' => '19:00:00',
            'purpose' => 'Already Started Pending',
            'total_price' => 400000,
            'status' => BookingStatus::Pending,
        ]);

        $tomorrowBooking = Booking::query()->create([
            'booking_code' => 'WN-TOMORROW-OK',
            'user_id' => $member->id,
            'room_id' => $room->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'purpose' => 'Tomorrow Strategy Session',
            'total_price' => 400000,
            'status' => BookingStatus::Approved,
        ]);

        // Member cannot cancel a booking whose start time has already passed
        $this->actingAs($member)
            ->patch(route('bookings.cancel', $finishedToday))
            ->assertForbidden();

        // Member cannot edit a pending booking whose start time has already passed
        $this->actingAs($member)
            ->get(route('bookings.edit', $startedPending))
            ->assertForbidden();

        // Upcoming highlight must skip finished earlier-today booking and pick tomorrow's approved session
        $this->actingAs($member)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertViewHas('upcomingBooking', fn (?Booking $booking): bool => $booking?->id === $tomorrowBooking->id);
    }

    public function test_custom_indonesian_error_pages_render_for_404_and_403(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->get('/spaces/ruangan-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('Kembali ke Beranda');

        $this->actingAs($member)
            ->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee('Akses Tidak Diizinkan')
            ->assertSee('Kembali ke Beranda');
    }

    public function test_guest_detail_has_date_picker_and_member_defaults_skip_past_hours(): void
    {
        $this->travelTo(now()->setTime(15, 20));

        $room = $this->createSampleRoom();
        $member = User::factory()->create(['role' => 'member']);

        $this->get(route('spaces.show', $room))
            ->assertOk()
            ->assertSee('id="guest_date_picker"', false)
            ->assertSee('Masuk untuk memilih slot dan memesan');

        $this->actingAs($member)
            ->get(route('spaces.show', $room))
            ->assertOk()
            ->assertSee('<option value="16:00" selected>', false);
    }
}
