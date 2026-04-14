<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

final class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            ['name' => 'Simen', 'slug' => 'simen', 'unit' => 'beg', 'description' => 'Cement 50kg bags'],
            ['name' => 'Pasir', 'slug' => 'pasir', 'unit' => 'lori', 'description' => 'Sand (lorry loads)'],
            ['name' => 'Batu', 'slug' => 'batu', 'unit' => 'lori', 'description' => 'Aggregate (lorry loads)'],
            ['name' => 'Besi', 'slug' => 'besi', 'unit' => 'tan', 'description' => 'Steel reinforcement bars'],
            ['name' => 'Bata/Blok', 'slug' => 'bata-blok', 'unit' => 'unit', 'description' => 'Bricks or concrete blocks'],
            ['name' => 'Atap', 'slug' => 'atap', 'unit' => 'keping', 'description' => 'Roofing sheets (metal deck)'],
            ['name' => 'Jubin', 'slug' => 'jubin', 'unit' => 'kotak', 'description' => 'Floor/wall tiles (boxes)'],
            ['name' => 'Cat', 'slug' => 'cat', 'unit' => 'tin', 'description' => 'Paint (5L tins)'],
            ['name' => 'Kayu', 'slug' => 'kayu', 'unit' => 'batang', 'description' => 'Timber pieces'],
            ['name' => 'Paip PVC', 'slug' => 'paip-pvc', 'unit' => 'batang', 'description' => 'PVC pipes (10ft lengths)'],
            ['name' => 'Wayar Elektrik', 'slug' => 'wayar-elektrik', 'unit' => 'meter', 'description' => 'Electrical wiring'],
        ];

        foreach ($materials as $mat) {
            Material::updateOrCreate(['slug' => $mat['slug']], $mat);
        }
    }
}
