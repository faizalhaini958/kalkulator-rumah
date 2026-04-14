<?php

declare(strict_types=1);

namespace App\Actions\Estimate;

use App\DTOs\BuildingInput;
use App\DTOs\MaterialEstimate;
use App\Models\MaterialFormula;
use App\Models\MaterialPrice;
use Illuminate\Support\Collection;

final class CalculateMaterialQuantity
{
    // Double-storey multipliers for material groups
    private const STRUCTURE_MATERIALS = ['simen', 'pasir', 'batu', 'besi', 'bata-blok'];
    private const FINISHING_MATERIALS = ['jubin', 'cat'];
    private const ROOFING_MATERIALS = ['atap', 'kayu'];

    private const STRUCTURE_FACTOR = 1.6;
    private const FINISHING_FACTOR = 1.9;
    private const ROOFING_FACTOR = 1.0;
    private const DEFAULT_FACTOR = 1.3;

    /**
     * @return Collection<int, MaterialEstimate>
     */
    public function execute(BuildingInput $input): Collection
    {
        // Get formulas — prefer house-type-specific, fall back to generic
        $formulas = MaterialFormula::with('material')
            ->where(function ($q) use ($input) {
                $q->where('house_type_id', $input->houseTypeId)
                  ->orWhereNull('house_type_id');
            })
            ->get()
            ->groupBy('material_id')
            ->map(function ($group) use ($input) {
                return $group->firstWhere('house_type_id', $input->houseTypeId)
                    ?? $group->firstWhere('house_type_id', null);
            })
            ->filter();

        // Get latest prices for the state
        $prices = MaterialPrice::forState($input->stateId)
            ->where('effective_date', '<=', now())
            ->latestEffective()
            ->get()
            ->groupBy('material_id')
            ->map->first();

        return $formulas->map(function ($formula) use ($input, $prices) {
            $material = $formula->material;
            $baseQty = (float) $formula->quantity_per_sqft * $input->builtUpSqft;

            // Apply storey factor
            if ($input->floors === 2) {
                $factor = $this->getStoreyFactor($material->slug);
                $baseQty *= $factor;
            }

            $quantity = round($baseQty, 2);
            $price = $prices->get($material->id);
            $pricePerUnit = $price ? (float) $price->price_per_unit : 0.0;
            $totalCost = round($quantity * $pricePerUnit, 2);

            return new MaterialEstimate(
                materialName: $material->name,
                unit: $material->unit,
                quantity: $quantity,
                pricePerUnit: $pricePerUnit,
                totalCost: $totalCost,
            );
        })->values();
    }

    private function getStoreyFactor(string $slug): float
    {
        if (in_array($slug, self::STRUCTURE_MATERIALS, true)) {
            return self::STRUCTURE_FACTOR;
        }
        if (in_array($slug, self::FINISHING_MATERIALS, true)) {
            return self::FINISHING_FACTOR;
        }
        if (in_array($slug, self::ROOFING_MATERIALS, true)) {
            return self::ROOFING_FACTOR;
        }

        return self::DEFAULT_FACTOR;
    }
}
