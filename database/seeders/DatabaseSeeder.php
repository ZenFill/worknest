<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\RoomStatus;
use App\Enums\RoomType;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@worknest.test'],
            [
                'name' => 'Alya Pratama (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $memberOne = User::query()->updateOrCreate(
            ['email' => 'member@worknest.test'],
            [
                'name' => 'Raka Wijaya',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );

        $memberTwo = User::query()->updateOrCreate(
            ['email' => 'nadia@worknest.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );

        $spacesData = [
            [
                'name' => 'Skyline Boardroom',
                'slug' => 'skyline-boardroom',
                'type' => RoomType::MeetingRoom,
                'capacity' => 12,
                'floor_location' => 'Lantai 3, Sayap Utara',
                'facilities' => ['High-Speed Wi-Fi', '4K Projector', 'Smart TV', 'Whiteboard', 'Air Conditioning', 'Coffee & Tea', 'Power Outlets'],
                'price_per_hour' => 250000,
                'description' => 'Ruang rapat eksekutif bermandikan cahaya alami untuk presentasi klien, sprint planning, dan diskusi strategis. Dilengkapi dinding kaca akustik, meja kayu oak hangat, dan layar 4K nirkabel.',
                'photo_path' => 'rooms/skyline-boardroom.jpg',
                'status' => RoomStatus::Available,
            ],
            [
                'name' => 'Aurora Huddle Room',
                'slug' => 'aurora-huddle-room',
                'type' => RoomType::MeetingRoom,
                'capacity' => 6,
                'floor_location' => 'Lantai 2, Studio Timur',
                'facilities' => ['High-Speed Wi-Fi', 'Smart TV', 'Whiteboard', 'Air Conditioning', 'Power Outlets'],
                'price_per_hour' => 140000,
                'description' => 'Ruang diskusi kreatif yang akrab dengan panel akustik biru lembut dan papan tulis kaca penuh. Ideal untuk brainstorming produk, review desain, dan rapat tim harian.',
                'photo_path' => 'rooms/aurora-huddle.jpg',
                'status' => RoomStatus::Available,
            ],
            [
                'name' => 'Cloud Studio Office',
                'slug' => 'cloud-studio-office',
                'type' => RoomType::PrivateOffice,
                'capacity' => 8,
                'floor_location' => 'Lantai 4, Sky Deck',
                'facilities' => ['High-Speed Wi-Fi', 'Air Conditioning', 'Coffee & Tea', 'Soundproof', 'Power Outlets', 'Whiteboard'],
                'price_per_hour' => 220000,
                'description' => 'Ruang kantor privat yang tenang dengan pencahayaan pagi alami. Dilengkapi kursi ergonomis, tanaman hijau dalam ruangan, dan peredam suara nyaman untuk kolaborasi tim fokus.',
                'photo_path' => 'rooms/cloud-studio-office.jpg',
                'status' => RoomStatus::Available,
            ],
            [
                'name' => 'Breeze Duo Pod',
                'slug' => 'breeze-duo-pod',
                'type' => RoomType::FocusPod,
                'capacity' => 2,
                'floor_location' => 'Lantai 1, Atrium Taman',
                'facilities' => ['High-Speed Wi-Fi', 'Air Conditioning', 'Soundproof', 'Power Outlets'],
                'price_per_hour' => 75000,
                'description' => 'Pod kedap suara yang nyaman untuk sesi mentoring 1-on-1, wawancara daring, atau pair programming. Nikmati privasi akustik penuh tepat di samping atrium taman yang cerah.',
                'photo_path' => 'rooms/breeze-focus-pod.jpg',
                'status' => RoomStatus::Available,
            ],
            [
                'name' => 'Solaris Solo Booth',
                'slug' => 'solaris-solo-booth',
                'type' => RoomType::FocusPod,
                'capacity' => 1,
                'floor_location' => 'Lantai 2, Zona Tenang',
                'facilities' => ['High-Speed Wi-Fi', 'Air Conditioning', 'Soundproof', 'Power Outlets'],
                'price_per_hour' => 50000,
                'description' => 'Bilik akustik solo minimalis dengan pencahayaan lembut dan aksen kayu hangat. Dirancang khusus untuk video call penting, fokus menulis, dan persiapan ujian tanpa gangguan.',
                'photo_path' => 'rooms/solaris-focus-pod.jpg',
                'status' => RoomStatus::Available,
            ],
            [
                'name' => 'Horizon Event Lounge',
                'slug' => 'horizon-event-hall',
                'type' => RoomType::EventSpace,
                'capacity' => 35,
                'floor_location' => 'Lantai 5, Paviliun Rooftop',
                'facilities' => ['High-Speed Wi-Fi', '4K Projector', 'Air Conditioning', 'Coffee & Tea', 'Power Outlets', 'Smart TV'],
                'price_per_hour' => 450000,
                'description' => 'Ruang acara & workshop unggulan kami yang lapang dengan tempat duduk modular dan pemandangan kota. Cocok untuk seminar kampus, kelas desain, meetup komunitas, dan demo day.',
                'photo_path' => 'rooms/horizon-event-hall.jpg',
                'status' => RoomStatus::Available,
            ],
        ];

        $rooms = [];
        foreach ($spacesData as $item) {
            $rooms[$item['slug']] = Room::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();
        $nextWeek = now()->addDays(3)->toDateString();

        $sampleBookings = [
            [
                'booking_code' => 'WN-DEMO-1001',
                'user_id' => $memberOne->id,
                'room_id' => $rooms['skyline-boardroom']->id,
                'booking_date' => $today,
                'start_time' => '09:00:00',
                'end_time' => '11:00:00',
                'purpose' => 'Perencanaan Roadmap Produk & Kickoff Sprint',
                'total_price' => 500000,
                'status' => BookingStatus::Approved,
                'admin_note' => 'Proyektor 4K dan spidol papan tulis sudah disiapkan.',
            ],
            [
                'booking_code' => 'WN-DEMO-1002',
                'user_id' => $memberTwo->id,
                'room_id' => $rooms['aurora-huddle-room']->id,
                'booking_date' => $today,
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'purpose' => 'Review Desain UI/UX & Uji Prototipe',
                'total_price' => 280000,
                'status' => BookingStatus::Pending,
                'admin_note' => null,
            ],
            [
                'booking_code' => 'WN-DEMO-1003',
                'user_id' => $memberOne->id,
                'room_id' => $rooms['breeze-duo-pod']->id,
                'booking_date' => $tomorrow,
                'start_time' => '10:00:00',
                'end_time' => '12:00:00',
                'purpose' => 'Wawancara Teknis & Sesi Live Coding',
                'total_price' => 150000,
                'status' => BookingStatus::Pending,
                'admin_note' => null,
            ],
            [
                'booking_code' => 'WN-DEMO-1004',
                'user_id' => $memberTwo->id,
                'room_id' => $rooms['horizon-event-hall']->id,
                'booking_date' => $nextWeek,
                'start_time' => '14:00:00',
                'end_time' => '17:00:00',
                'purpose' => 'Workshop Komunitas Laravel & Frontend Modern',
                'total_price' => 1350000,
                'status' => BookingStatus::Approved,
                'admin_note' => 'Tata kursi teater modular untuk 30 peserta sudah dikonfirmasi.',
            ],
        ];

        foreach ($sampleBookings as $booking) {
            Booking::query()->updateOrCreate(
                ['booking_code' => $booking['booking_code']],
                $booking
            );
        }
    }
}
