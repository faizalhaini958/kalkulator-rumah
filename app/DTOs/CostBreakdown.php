<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class CostBreakdown
{
    /**
     * @param array<int, array{name: string, slug: string, rate: float, cost: float}> $categories
     */
    public function __construct(
        public array $categories,
        public float $subtotal,
        public float $overheadPercent,
        public float $overheadAmount,
        public float $grandTotal,
        public string $priceDate,
        public string $currency = 'RM',
    ) {}
}
