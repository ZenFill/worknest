<?php

namespace App\Enums;

enum RoomStatus: string
{
    case Available = 'available';
    case Maintenance = 'maintenance';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Tersedia',
            self::Maintenance => 'Perawatan',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Available => 'bg-[#ECFDF3] text-[#15803D] border-[#BBF7D0]',
            self::Maintenance => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
        };
    }
}
