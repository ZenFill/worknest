<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Cancelled => 'Dibatalkan',
            self::Completed => 'Selesai',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-[#FFF5EB] text-[#D97706] border-[#FDE68A]',
            self::Approved => 'bg-[#ECFDF3] text-[#15803D] border-[#BBF7D0]',
            self::Rejected => 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]',
            self::Cancelled => 'bg-[#F1F5F9] text-[#475569] border-[#CBD5E1]',
            self::Completed => 'bg-[#E0F2FE] text-[#0369A1] border-[#BAE6FD]',
        };
    }

    public function blocksSlot(): bool
    {
        return in_array($this, [self::Pending, self::Approved], true);
    }

    public function canBeEditedByMember(): bool
    {
        return $this === self::Pending;
    }

    public function canBeCancelledByMember(): bool
    {
        return in_array($this, [self::Pending, self::Approved], true);
    }

    /**
     * @return list<self>
     */
    public function allowedAdminTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Approved, self::Rejected],
            self::Approved => [self::Completed, self::Cancelled],
            default => [],
        };
    }
}
