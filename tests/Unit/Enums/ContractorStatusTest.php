<?php

namespace Tests\Unit\Enums;

use App\Enums\ContractorStatus;
use PHPUnit\Framework\TestCase;

class ContractorStatusTest extends TestCase
{
    public function test_enum_values(): void
    {
        $this->assertSame('pending', ContractorStatus::Pending->value);
        $this->assertSame('approved', ContractorStatus::Approved->value);
        $this->assertSame('suspended', ContractorStatus::Suspended->value);
    }

    public function test_labels(): void
    {
        $this->assertSame('Menunggu Kelulusan', ContractorStatus::Pending->label());
        $this->assertSame('Diluluskan', ContractorStatus::Approved->label());
        $this->assertSame('Digantung', ContractorStatus::Suspended->label());
    }

    public function test_colors(): void
    {
        $this->assertSame('amber', ContractorStatus::Pending->color());
        $this->assertSame('green', ContractorStatus::Approved->color());
        $this->assertSame('red', ContractorStatus::Suspended->color());
    }
}
