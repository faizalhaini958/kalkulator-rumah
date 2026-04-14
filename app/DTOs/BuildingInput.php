<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class BuildingInput
{
    public function __construct(
        public int $builtUpSqft,
        public int $floors,
        public int $stateId,
        public int $houseTypeId,
        public ?float $lotWidth = null,
        public ?float $lotDepth = null,
    ) {}
}
