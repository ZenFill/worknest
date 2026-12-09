<?php

namespace App\Enums;

enum RoomType: string
{
    case MeetingRoom = 'meeting_room';
    case PrivateOffice = 'private_office';
    case FocusPod = 'focus_pod';
    case EventSpace = 'event_space';

    public function label(): string
    {
        return match ($this) {
            self::MeetingRoom => 'Meeting Room',
            self::PrivateOffice => 'Private Office',
            self::FocusPod => 'Focus Pod',
            self::EventSpace => 'Event Space',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::MeetingRoom => 'bg-[#E0F2FE] text-[#0369A1] border-[#BAE6FD]',
            self::PrivateOffice => 'bg-[#FFF1EC] text-[#E05D38] border-[#FFD9CC]',
            self::FocusPod => 'bg-[#ECFDF3] text-[#15803D] border-[#C6F4D6]',
            self::EventSpace => 'bg-[#FEF3C7] text-[#B45309] border-[#FDE68A]',
        };
    }
}
