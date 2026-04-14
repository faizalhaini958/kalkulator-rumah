<?php

declare(strict_types=1);

namespace App\Actions\Estimate;

use App\DTOs\BuildingInput;
use App\DTOs\CostBreakdown;
use App\Models\CostCategory;
use App\Models\CostRate;

final class CalculateCostEstimate
{
    // Double-storey multipliers per cost category slug
    private const STOREY_FACTORS = [
        'kerja-tanah'     => 1.0,
        'struktur'        => 1.6,
        'dinding-plaster' => 1.7,
        'bumbung'         => 1.0,
        'tingkap-pintu'   => 1.5,
        'elektrik'        => 1.6,
        'paip-sanitari'   => 1.4,
        'kemasan'         => 1.9,
        'lain-lain'       => 1.3,
    ];

    public function execute(BuildingInput $input): CostBreakdown
    {
        $categories = CostCategory::orderBy('sort_order')->get();

        $latestDate = CostRate::forState($input->stateId)
            ->forHouseType($input->houseTypeId)
            ->max('effective_date') ?? now()->toDateString();

        $rates = CostRate::forState($input->stateId)
            ->forHouseType($input->houseTypeId)
            ->where('effective_date', '<=', now())
            ->latestEffective()
            ->get()
            ->groupBy('cost_category_id');

        $breakdown = [];
        $subtotal = 0.0;

        foreach ($categories as $category) {
            // Prefer house-type-specific rate, fall back to generic (null house_type_id)
            $ratesForCat = $rates->get($category->id, collect());
            $rate = $ratesForCat->firstWhere('house_type_id', $input->houseTypeId)
                ?? $ratesForCat->firstWhere('house_type_id', null);

            if (! $rate) {
                continue;
            }

            $baseCost = (float) $rate->rate_per_sqft * $input->builtUpSqft;

            // Apply storey factor for double-storey
            if ($input->floors === 2) {
                $factor = self::STOREY_FACTORS[$category->slug] ?? 1.3;
                $baseCost *= $factor;
            }

            $breakdown[] = [
                'name' => $category->name,
                'slug' => $category->slug,
                'rate' => (float) $rate->rate_per_sqft,
                'cost' => round($baseCost, 2),
            ];

            $subtotal += $baseCost;
        }

        $overheadPercent = (float) config('estimation.overhead_percent', 10);
        $overheadAmount = round($subtotal * $overheadPercent / 100, 2);
        $grandTotal = round($subtotal + $overheadAmount, 2);

        return new CostBreakdown(
            categories: $breakdown,
            subtotal: round($subtotal, 2),
            overheadPercent: $overheadPercent,
            overheadAmount: $overheadAmount,
            grandTotal: $grandTotal,
            priceDate: $latestDate,
        );
    }
}
