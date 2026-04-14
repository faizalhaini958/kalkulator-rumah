<?php

declare(strict_types=1);

namespace App\Livewire;

use App\DTOs\BuildingInput;
use App\Models\HouseType;
use App\Models\State;
use App\Services\EstimationService;
use Livewire\Component;

final class CostEstimationPanel extends Component
{
    public int $houseTypeId;
    public int $builtUpSqft;
    public int $floors;
    public int $stateId;

    public array $costCategories = [];
    public float $subtotal = 0;
    public float $overheadPercent = 0;
    public float $overheadAmount = 0;
    public float $grandTotal = 0;
    public string $priceDate = '';
    public array $materials = [];

    public function mount(int $houseTypeId, int $builtUpSqft, int $floors, int $stateId): void
    {
        $this->houseTypeId = $houseTypeId;
        $this->builtUpSqft = $builtUpSqft;
        $this->floors = $floors;
        $this->stateId = $stateId;

        $this->recalculate();
    }

    public function updatedBuiltUpSqft(): void
    {
        if ($this->builtUpSqft >= 400 && $this->builtUpSqft <= 10000) {
            $this->recalculate();
        }
    }

    public function updatedFloors(): void
    {
        $this->recalculate();
    }

    public function recalculate(): void
    {
        $input = new BuildingInput(
            builtUpSqft: $this->builtUpSqft,
            floors: $this->floors,
            stateId: $this->stateId,
            houseTypeId: $this->houseTypeId,
        );

        $service = app(EstimationService::class);
        $result = $service->calculate($input);

        $cost = $result['cost'];
        $this->costCategories = $cost->categories;
        $this->subtotal = $cost->subtotal;
        $this->overheadPercent = $cost->overheadPercent;
        $this->overheadAmount = $cost->overheadAmount;
        $this->grandTotal = $cost->grandTotal;
        $this->priceDate = $cost->priceDate;

        $this->materials = $result['materials']->map(fn ($m) => [
            'name' => $m->materialName,
            'unit' => $m->unit,
            'quantity' => $m->quantity,
            'pricePerUnit' => $m->pricePerUnit,
            'totalCost' => $m->totalCost,
        ])->toArray();
    }

    public function contractorSearchUrl(): string
    {
        $houseType = HouseType::find($this->houseTypeId);
        $state = State::find($this->stateId);

        return route('contractors.index', [
            'state_id' => $this->stateId,
            'house_type' => $houseType?->name,
            'sqft' => $this->builtUpSqft,
            'floors' => $this->floors,
            'state_name' => $state?->name,
            'total_cost' => $this->grandTotal,
        ]);
    }

    public function pdfUrl(): string
    {
        $houseType = HouseType::find($this->houseTypeId);

        return route('estimate.pdf', [
            'houseType' => $houseType?->slug,
            'sqft' => $this->builtUpSqft,
            'floors' => $this->floors,
            'state' => $this->stateId,
        ]);
    }

    public function render()
    {
        return view('livewire.cost-estimation-panel');
    }
}
