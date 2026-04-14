<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Material;
use App\Models\MaterialPrice;
use App\Models\State;
use Livewire\Component;

final class MaterialPriceEditor extends Component
{
    public string $effectiveDate = '';

    /** @var array<int, array<int, string>> material_id => [state_id => price] */
    public array $prices = [];

    /** @var array<int, array{id: int, name: string}> */
    public array $states = [];

    /** @var array<int, array{id: int, name: string, unit: string}> */
    public array $materials = [];

    public bool $saved = false;

    public function mount(): void
    {
        $this->effectiveDate = now()->format('Y-m-d');
        $this->states = State::orderBy('name')->get(['id', 'name'])->toArray();
        $this->materials = Material::orderBy('name')->get(['id', 'name', 'unit'])->toArray();
        $this->loadPrices();
    }

    public function loadPrices(): void
    {
        $this->prices = [];

        $existing = MaterialPrice::all()->groupBy('material_id');

        foreach ($this->materials as $mat) {
            foreach ($this->states as $state) {
                $price = $existing->get($mat['id'])?->firstWhere('state_id', $state['id']);
                $this->prices[$mat['id']][$state['id']] = $price ? (string) $price->price_per_unit : '';
            }
        }
    }

    public function save(): void
    {
        $this->validate([
            'prices.*.*' => ['required', 'numeric', 'min:0'],
            'effectiveDate' => ['required', 'date'],
        ]);

        foreach ($this->prices as $materialId => $statePrices) {
            foreach ($statePrices as $stateId => $price) {
                MaterialPrice::updateOrCreate(
                    [
                        'material_id' => $materialId,
                        'state_id' => $stateId,
                        'effective_date' => $this->effectiveDate,
                    ],
                    ['price_per_unit' => $price]
                );
            }
        }

        $this->saved = true;
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.material-price-editor');
    }
}
