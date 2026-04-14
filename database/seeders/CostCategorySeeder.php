<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CostCategory;
use Illuminate\Database\Seeder;

final class CostCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kerja Tanah', 'slug' => 'kerja-tanah', 'description' => 'Earthwork, site clearing, compaction', 'sort_order' => 1],
            ['name' => 'Struktur', 'slug' => 'struktur', 'description' => 'Foundation, columns, beams, slab', 'sort_order' => 2],
            ['name' => 'Dinding & Plaster', 'slug' => 'dinding-plaster', 'description' => 'Walls, plastering, rendering', 'sort_order' => 3],
            ['name' => 'Bumbung', 'slug' => 'bumbung', 'description' => 'Roofing structure and sheets', 'sort_order' => 4],
            ['name' => 'Tingkap & Pintu', 'slug' => 'tingkap-pintu', 'description' => 'Windows and doors', 'sort_order' => 5],
            ['name' => 'Elektrik', 'slug' => 'elektrik', 'description' => 'Electrical wiring, switches, DB', 'sort_order' => 6],
            ['name' => 'Paip & Sanitari', 'slug' => 'paip-sanitari', 'description' => 'Plumbing, sanitary fittings', 'sort_order' => 7],
            ['name' => 'Kemasan', 'slug' => 'kemasan', 'description' => 'Tiles, paint, ceiling finishing', 'sort_order' => 8],
            ['name' => 'Lain-lain', 'slug' => 'lain-lain', 'description' => 'Permit, plan fees, consultant', 'sort_order' => 9],
        ];

        foreach ($categories as $cat) {
            CostCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
