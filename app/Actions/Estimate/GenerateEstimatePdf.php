<?php

declare(strict_types=1);

namespace App\Actions\Estimate;

use App\DTOs\BuildingInput;
use App\DTOs\CostBreakdown;
use App\DTOs\MaterialEstimate;
use App\Models\HouseType;
use App\Models\State;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPDF;
use Illuminate\Support\Collection;

final class GenerateEstimatePdf
{
    /**
     * @param Collection<int, MaterialEstimate> $materials
     */
    public function execute(BuildingInput $input, CostBreakdown $cost, Collection $materials, HouseType $houseType): DomPDF
    {
        $state = State::findOrFail($input->stateId);

        return Pdf::loadView('pdf.estimate', [
            'houseType' => $houseType,
            'state' => $state,
            'input' => $input,
            'cost' => $cost,
            'materials' => $materials,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');
    }
}
