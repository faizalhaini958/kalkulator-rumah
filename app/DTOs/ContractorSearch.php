<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class ContractorSearch
{
    public function __construct(
        public ?int $stateId = null,
        public ?string $postcode = null,
        public ?float $latitude = null,
        public ?float $longitude = null,
        public int $radiusKm = 50,
        public int $limit = 10,
    ) {}
}
