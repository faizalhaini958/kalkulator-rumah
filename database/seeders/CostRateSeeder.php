<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CostCategory;
use App\Models\CostRate;
use App\Models\State;
use Illuminate\Database\Seeder;

final class CostRateSeeder extends Seeder
{
    public function run(): void
    {
        $states = State::pluck('id', 'code');
        $categories = CostCategory::pluck('id', 'slug');

        // RM per sqft rates — from PRD §9.3 (midpoint values)
        // Format: [slug => [KN, TG, PH]]
        $rates = [
            'kerja-tanah'     => [10.00, 10.00, 12.50],
            'struktur'        => [55.00, 55.00, 60.00],
            'dinding-plaster' => [18.50, 18.50, 20.00],
            'bumbung'         => [23.00, 23.00, 25.00],
            'tingkap-pintu'   => [10.00, 10.00, 11.00],
            'elektrik'        => [10.00, 10.00, 10.00],
            'paip-sanitari'   => [8.00,  8.00,  8.00],
            'kemasan'         => [27.50, 27.50, 30.00],
            'lain-lain'       => [12.50, 12.50, 12.50],
        ];

        $stateCodes = ['KN', 'TG', 'PH'];
        $effectiveDate = '2026-04-01';

        foreach ($rates as $catSlug => $stateRates) {
            foreach ($stateCodes as $i => $code) {
                CostRate::updateOrCreate(
                    [
                        'state_id' => $states[$code],
                        'cost_category_id' => $categories[$catSlug],
                        'house_type_id' => null,
                        'effective_date' => $effectiveDate,
                    ],
                    ['rate_per_sqft' => $stateRates[$i]]
                );
            }
        }
    }
}
