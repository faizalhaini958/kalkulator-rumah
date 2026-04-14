<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Material;
use App\Models\MaterialPrice;
use App\Models\State;
use Illuminate\Database\Seeder;

final class MaterialPriceSeeder extends Seeder
{
    public function run(): void
    {
        $states = State::pluck('id', 'code');
        $materials = Material::pluck('id', 'slug');

        // Prices per unit — [slug => [KN, TG, PH]]
        $prices = [
            'simen'          => [22.00,  23.00,  24.00],
            'pasir'          => [250.00, 260.00, 280.00],
            'batu'           => [280.00, 290.00, 310.00],
            'besi'           => [3200.00, 3300.00, 3400.00],
            'bata-blok'      => [1.20,   1.30,   1.30],
            'atap'           => [32.00,  33.00,  35.00],
            'jubin'          => [45.00,  46.00,  48.00],
            'cat'            => [65.00,  65.00,  68.00],
            'kayu'           => [18.00,  19.00,  20.00],
            'paip-pvc'       => [12.00,  12.50,  13.00],
            'wayar-elektrik' => [2.50,   2.60,   2.70],
        ];

        $stateCodes = ['KN', 'TG', 'PH'];
        $effectiveDate = '2026-04-01';

        foreach ($prices as $slug => $statePrice) {
            foreach ($stateCodes as $i => $code) {
                MaterialPrice::updateOrCreate(
                    [
                        'material_id' => $materials[$slug],
                        'state_id' => $states[$code],
                        'effective_date' => $effectiveDate,
                    ],
                    ['price_per_unit' => $statePrice[$i]]
                );
            }
        }
    }
}
