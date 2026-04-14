<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Material;
use App\Models\MaterialFormula;
use Livewire\Component;

final class MaterialFormulaEditor extends Component
{
    public int $houseTypeId;

    /** @var array<int, string> material_id => quantity_per_sqft */
    public array $formulas = [];

    /** @var array<int, array{id: int, name: string, unit: string}> */
    public array $materials = [];

    public bool $saved = false;

    public function mount(int $houseTypeId): void
    {
        $this->houseTypeId = $houseTypeId;
        $this->materials = Material::orderBy('name')->get(['id', 'name', 'unit'])->toArray();

        $existing = MaterialFormula::where('house_type_id', $houseTypeId)->get()->keyBy('material_id');

        foreach ($this->materials as $mat) {
            $formula = $existing->get($mat['id']);
            $this->formulas[$mat['id']] = $formula ? (string) $formula->quantity_per_sqft : '';
        }
    }

    public function save(): void
    {
        $this->validate([
            'formulas.*' => ['required', 'numeric', 'min:0'],
        ]);

        foreach ($this->formulas as $materialId => $qty) {
            MaterialFormula::updateOrCreate(
                [
                    'material_id' => $materialId,
                    'house_type_id' => $this->houseTypeId,
                ],
                ['quantity_per_sqft' => $qty]
            );
        }

        $this->saved = true;
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.material-formula-editor');
    }
}
