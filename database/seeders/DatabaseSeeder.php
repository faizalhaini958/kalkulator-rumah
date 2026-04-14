<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            StateSeeder::class,
            CostCategorySeeder::class,
            MaterialSeeder::class,
            HouseTypeSeeder::class,
            CostRateSeeder::class,
            MaterialPriceSeeder::class,
            MaterialFormulaSeeder::class,
            AdminUserSeeder::class,
            ContractorSeeder::class,
        ]);
    }
}
