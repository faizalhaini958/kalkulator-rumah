<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\HouseType;
use App\Models\State;
use Livewire\Attributes\Validate;
use Livewire\Component;

final class BuildingSizeForm extends Component
{
    #[Validate('nullable|numeric|min:10|max:500')]
    public ?float $lotWidth = null;

    #[Validate('nullable|numeric|min:10|max:500')]
    public ?float $lotDepth = null;

    #[Validate('required|integer|min:400|max:10000')]
    public int $builtUpSqft = 1500;

    #[Validate('required|integer|in:1,2')]
    public int $floors = 1;

    #[Validate('required|integer|exists:states,id')]
    public int $stateId = 0;

    public string $unit = 'sqft';
    public bool $showHouseTypes = false;

    /** @var array<int, array{id: int, name: string, slug: string, description: string|null, min_sqft: int, max_sqft: int, default_rooms: int, default_bathrooms: int, floors: int, thumbnail: string|null}> */
    public array $houseTypes = [];

    public function mount(?int $defaultStateId = null): void
    {
        if ($defaultStateId) {
            $this->stateId = $defaultStateId;
        }
    }

    public function setPresetSize(int $size): void
    {
        $this->builtUpSqft = $size;
    }

    public function submit(): void
    {
        $this->validate();

        $sqft = $this->unit === 'sqm'
            ? (int) round($this->builtUpSqft * 10.764)
            : $this->builtUpSqft;

        $this->houseTypes = HouseType::active()
            ->compatibleWith($sqft)
            ->get()
            ->toArray();

        $this->showHouseTypes = true;
    }

    public function render()
    {
        return view('livewire.building-size-form', [
            'states' => State::all(),
            'presetSizes' => [800, 1000, 1200, 1500, 1800, 2200, 2500],
        ]);
    }
}
