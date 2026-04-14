<?php

namespace Tests\Unit\DTOs;

use App\DTOs\BuildingInput;
use PHPUnit\Framework\TestCase;

class BuildingInputTest extends TestCase
{
    public function test_it_creates_with_required_params(): void
    {
        $input = new BuildingInput(
            builtUpSqft: 1200,
            floors: 1,
            stateId: 1,
            houseTypeId: 3,
        );

        $this->assertSame(1200, $input->builtUpSqft);
        $this->assertSame(1, $input->floors);
        $this->assertSame(1, $input->stateId);
        $this->assertSame(3, $input->houseTypeId);
        $this->assertNull($input->lotWidth);
        $this->assertNull($input->lotDepth);
    }

    public function test_it_creates_with_optional_params(): void
    {
        $input = new BuildingInput(
            builtUpSqft: 2000,
            floors: 2,
            stateId: 2,
            houseTypeId: 5,
            lotWidth: 60.0,
            lotDepth: 80.0,
        );

        $this->assertSame(60.0, $input->lotWidth);
        $this->assertSame(80.0, $input->lotDepth);
    }
}
