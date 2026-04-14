<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\CostCategory;
use App\Models\CostRate;
use App\Models\HouseType;
use App\Models\State;
use Livewire\Component;

final class CostRateEditor extends Component
{
    public ?int $houseTypeId = null;
    public string $effectiveDate = '';

    /** @var array<int, array<int, string>> category_id => [state_id => rate] */
    public array $rates = [];

    /** @var array<int, array{id: int, name: string}> */
    public array $states = [];

    /** @var array<int, array{id: int, name: string}> */
    public array $categories = [];

    /** @var array<int, array{id: int, name: string}> */
    public array $houseTypes = [];

    public bool $saved = false;

    public function mount(): void
    {
        $this->effectiveDate = now()->format('Y-m-d');
        $this->states = State::orderBy('name')->get(['id', 'name'])->toArray();
        $this->categories = CostCategory::orderBy('sort_order')->get(['id', 'name'])->toArray();
        $this->houseTypes = HouseType::orderBy('sort_order')->get(['id', 'name'])->toArray();
        $this->loadRates();
    }

    public function updatedHouseTypeId(): void
    {
        $this->loadRates();
    }

    public function loadRates(): void
    {
        $this->rates = [];

        $existing = CostRate::query()
            ->when($this->houseTypeId, fn ($q) => $q->where('house_type_id', $this->houseTypeId))
            ->when(! $this->houseTypeId, fn ($q) => $q->whereNull('house_type_id'))
            ->get()
            ->groupBy('cost_category_id');

        foreach ($this->categories as $cat) {
            foreach ($this->states as $state) {
                $rate = $existing->get($cat['id'])?->firstWhere('state_id', $state['id']);
                $this->rates[$cat['id']][$state['id']] = $rate ? (string) $rate->rate_per_sqft : '';
            }
        }
    }

    public function save(): void
    {
        $this->validate([
            'rates.*.*' => ['required', 'numeric', 'min:0'],
            'effectiveDate' => ['required', 'date'],
        ]);

        foreach ($this->rates as $categoryId => $stateRates) {
            foreach ($stateRates as $stateId => $rate) {
                CostRate::updateOrCreate(
                    [
                        'state_id' => $stateId,
                        'cost_category_id' => $categoryId,
                        'house_type_id' => $this->houseTypeId,
                        'effective_date' => $this->effectiveDate,
                    ],
                    ['rate_per_sqft' => $rate]
                );
            }
        }

        $this->saved = true;
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.cost-rate-editor');
    }
}
