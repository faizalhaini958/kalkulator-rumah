<?php

declare(strict_types=1);

namespace App\Enums;

enum HouseFloor: int
{
    case SingleStorey = 1;
    case DoubleStorey = 2;

    public function label(): string
    {
        return match ($this) {
            self::SingleStorey => 'Setingkat',
            self::DoubleStorey => 'Dua Tingkat',
        };
    }
}
