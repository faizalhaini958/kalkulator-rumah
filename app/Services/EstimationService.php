<?php

declare(strict_types=1);

namespace App\Services;

use App\Actions\Estimate\CalculateCostEstimate;
use App\Actions\Estimate\CalculateMaterialQuantity;
use App\DTOs\BuildingInput;
use App\DTOs\CostBreakdown;
use App\DTOs\MaterialEstimate;
use App\Models\Estimate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

final class EstimationService
{
    public function __construct(
        private readonly CalculateCostEstimate $calculateCost,
        private readonly CalculateMaterialQuantity $calculateMaterials,
    ) {}

    /**
     * @return array{cost: CostBreakdown, materials: Collection<int, MaterialEstimate>}
     */
    public function calculate(BuildingInput $input): array
    {
        $cost = $this->calculateCost->execute($input);
        $materials = $this->calculateMaterials->execute($input);

        $this->logEstimate($input, $cost, $materials);

        return [
            'cost' => $cost,
            'materials' => $materials,
        ];
    }

    /**
     * Calculate without logging (for comparison pages, PDF re-generation, etc.).
     *
     * @return array{cost: CostBreakdown, materials: Collection<int, MaterialEstimate>}
     */
    public function calculateWithoutLog(BuildingInput $input): array
    {
        $cost = $this->calculateCost->execute($input);
        $materials = $this->calculateMaterials->execute($input);

        return [
            'cost' => $cost,
            'materials' => $materials,
        ];
    }

    /**
     * @param Collection<int, MaterialEstimate> $materials
     */
    private function logEstimate(BuildingInput $input, CostBreakdown $cost, Collection $materials): void
    {
        Estimate::create([
            'session_id' => session()->getId(),
            'house_type_id' => $input->houseTypeId,
            'state_id' => $input->stateId,
            'built_up_sqft' => $input->builtUpSqft,
            'floors' => $input->floors,
            'lot_width' => $input->lotWidth,
            'lot_depth' => $input->lotDepth,
            'total_cost' => $cost->grandTotal,
            'cost_breakdown' => $cost->categories,
            'material_breakdown' => $materials->map(fn (MaterialEstimate $m) => [
                'name' => $m->materialName,
                'unit' => $m->unit,
                'quantity' => $m->quantity,
                'price_per_unit' => $m->pricePerUnit,
                'total_cost' => $m->totalCost,
            ])->toArray(),
        ]);
    }
}
