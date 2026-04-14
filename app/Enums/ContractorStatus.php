<?php

declare(strict_types=1);

namespace App\Enums;

enum ContractorStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Kelulusan',
            self::Approved => 'Diluluskan',
            self::Suspended => 'Digantung',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Approved => 'green',
            self::Suspended => 'red',
        };
    }
}
