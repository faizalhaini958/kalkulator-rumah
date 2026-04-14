<?php

namespace Tests\Unit\DTOs;

use App\DTOs\CostBreakdown;
use PHPUnit\Framework\TestCase;

class CostBreakdownTest extends TestCase
{
    public function test_it_stores_cost_data(): void
    {
        $categories = [
            ['name' => 'Struktur', 'slug' => 'struktur', 'rate' => 55.0, 'cost' => 66000.0],
            ['name' => 'Kemasan', 'slug' => 'kemasan', 'rate' => 27.5, 'cost' => 33000.0],
        ];

        $breakdown = new CostBreakdown(
            categories: $categories,
            subtotal: 99000.0,
            overheadPercent: 10.0,
            overheadAmount: 9900.0,
            grandTotal: 108900.0,
            priceDate: '2026-01-01',
        );

        $this->assertCount(2, $breakdown->categories);
        $this->assertSame(99000.0, $breakdown->subtotal);
        $this->assertSame(10.0, $breakdown->overheadPercent);
        $this->assertSame(9900.0, $breakdown->overheadAmount);
        $this->assertSame(108900.0, $breakdown->grandTotal);
        $this->assertSame('2026-01-01', $breakdown->priceDate);
        $this->assertSame('RM', $breakdown->currency);
    }
}
