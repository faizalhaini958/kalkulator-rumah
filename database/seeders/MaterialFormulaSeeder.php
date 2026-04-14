<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Material;
use App\Models\MaterialFormula;
use Illuminate\Database\Seeder;

final class MaterialFormulaSeeder extends Seeder
{
    public function run(): void
    {
        $materials = Material::pluck('id', 'slug');

        // Generic formulas (house_type_id = null) — quantity per sqft
        $formulas = [
            'simen'          => ['qty' => 0.3500, 'notes' => '~0.35 beg simen per kps'],
            'pasir'          => ['qty' => 0.0012, 'notes' => '~0.0012 lori pasir per kps'],
            'batu'           => ['qty' => 0.0010, 'notes' => '~0.001 lori batu per kps'],
            'besi'           => ['qty' => 0.0040, 'notes' => '~0.004 tan besi per kps'],
            'bata-blok'      => ['qty' => 8.0000, 'notes' => '~8 unit blok per kps'],
            'atap'           => ['qty' => 0.1200, 'notes' => '~0.12 keping atap per kps'],
            'jubin'          => ['qty' => 0.1100, 'notes' => '~0.11 kotak jubin per kps'],
            'cat'            => ['qty' => 0.0250, 'notes' => '~0.025 tin cat per kps'],
            'kayu'           => ['qty' => 0.1500, 'notes' => '~0.15 batang kayu per kps'],
            'paip-pvc'       => ['qty' => 0.0800, 'notes' => '~0.08 batang paip per kps'],
            'wayar-elektrik' => ['qty' => 1.5000, 'notes' => '~1.5 meter wayar per kps'],
        ];

        foreach ($formulas as $slug => $data) {
            MaterialFormula::updateOrCreate(
                [
                    'material_id' => $materials[$slug],
                    'house_type_id' => null,
                ],
                [
                    'quantity_per_sqft' => $data['qty'],
                    'notes' => $data['notes'],
                ]
            );
        }
    }
}
