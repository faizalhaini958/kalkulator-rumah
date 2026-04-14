<?php

namespace Tests\Unit\Enums;

use App\Enums\HouseFloor;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function test_house_floor_values(): void
    {
        $this->assertSame(1, HouseFloor::SingleStorey->value);
        $this->assertSame(2, HouseFloor::DoubleStorey->value);
    }

    public function test_user_role_values(): void
    {
        $this->assertSame('admin', UserRole::Admin->value);
        $this->assertSame('contractor', UserRole::Contractor->value);
        $this->assertSame('guest', UserRole::Guest->value);
    }
}
