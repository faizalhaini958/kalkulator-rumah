<?php

namespace Tests\Feature;

use App\Models\CostCategory;
use App\Models\CostRate;
use App\Models\HouseType;
use App\Models\Material;
use App\Models\MaterialFormula;
use App\Models\MaterialPrice;
use App\Models\State;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_states_seeder(): void
    {
        $this->seed(\Database\Seeders\StateSeeder::class);

        $this->assertDatabaseCount('states', 3);
        $this->assertDatabaseHas('states', ['code' => 'KN']);
        $this->assertDatabaseHas('states', ['code' => 'TG']);
        $this->assertDatabaseHas('states', ['code' => 'PH']);
    }

    public function test_house_types_seeder(): void
    {
        $this->seed(\Database\Seeders\HouseTypeSeeder::class);

        $this->assertDatabaseCount('house_types', 7);
        $this->assertDatabaseHas('house_types', ['slug' => 'rumah-banglo-setingkat']);
    }

    public function test_cost_categories_seeder(): void
    {
        $this->seed(\Database\Seeders\CostCategorySeeder::class);

        $this->assertDatabaseCount('cost_categories', 9);
        $this->assertDatabaseHas('cost_categories', ['slug' => 'struktur']);
    }

    public function test_full_seeder_runs_without_errors(): void
    {
        $this->seed();

        $this->assertGreaterThan(0, State::count());
        $this->assertGreaterThan(0, HouseType::count());
        $this->assertGreaterThan(0, CostCategory::count());
        $this->assertGreaterThan(0, CostRate::count());
        $this->assertGreaterThan(0, Material::count());
        $this->assertGreaterThan(0, MaterialPrice::count());
        $this->assertGreaterThan(0, MaterialFormula::count());
    }

    public function test_every_state_has_cost_rates(): void
    {
        $this->seed();

        State::all()->each(function (State $state) {
            $this->assertGreaterThan(
                0,
                CostRate::where('state_id', $state->id)->count(),
                "State {$state->code} has no cost rates",
            );
        });
    }

    public function test_every_state_has_material_prices(): void
    {
        $this->seed();

        State::all()->each(function (State $state) {
            $this->assertGreaterThan(
                0,
                MaterialPrice::where('state_id', $state->id)->count(),
                "State {$state->code} has no material prices",
            );
        });
    }
}
