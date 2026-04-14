<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class MaterialEstimate
{
    public function __construct(
        public string $materialName,
        public string $unit,
        public float $quantity,
        public float $pricePerUnit,
        public float $totalCost,
    ) {}
}
