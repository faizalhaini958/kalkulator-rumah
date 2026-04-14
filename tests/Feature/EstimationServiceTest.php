<?php

namespace Tests\Feature;

use App\DTOs\BuildingInput;
use App\Models\CostCategory;
use App\Models\CostRate;
use App\Models\HouseType;
use App\Models\Material;
use App\Models\MaterialFormula;
use App\Models\MaterialPrice;
use App\Models\State;
use App\Services\EstimationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstimationServiceTest extends TestCase
{
    use RefreshDatabase;

    private State $state;
    private HouseType $houseType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->state = State::create(['name' => 'Kelantan', 'code' => 'KN']);

        $this->houseType = HouseType::create([
            'name' => 'Rumah Banglo Setingkat',
            'slug' => 'rumah-banglo-setingkat',
            'description' => 'Test',
            'min_sqft' => 800,
            'max_sqft' => 5000,
            'default_rooms' => 3,
            'default_bathrooms' => 2,
            'floors' => 1,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $category = CostCategory::create([
            'name' => 'Struktur',
            'slug' => 'struktur',
            'description' => 'Kerja struktur',
            'sort_order' => 1,
        ]);

        CostRate::create([
            'state_id' => $this->state->id,
            'house_type_id' => $this->houseType->id,
            'cost_category_id' => $category->id,
            'rate_per_sqft' => 55.00,
            'effective_date' => '2025-01-01',
        ]);

        $material = Material::create([
            'name' => 'Simen',
            'slug' => 'simen',
            'unit' => 'beg',
            'description' => 'Simen biasa',
        ]);

        MaterialFormula::create([
            'material_id' => $material->id,
            'house_type_id' => null,
            'quantity_per_sqft' => 0.35,
        ]);

        MaterialPrice::create([
            'material_id' => $material->id,
            'state_id' => $this->state->id,
            'price_per_unit' => 22.00,
            'effective_date' => '2025-01-01',
        ]);
    }

    public function test_calculate_returns_cost_and_materials(): void
    {
        $input = new BuildingInput(
            builtUpSqft: 1000,
            floors: 1,
            stateId: $this->state->id,
            houseTypeId: $this->houseType->id,
        );

        $service = app(EstimationService::class);
        $result = $service->calculate($input);

        $this->assertArrayHasKey('cost', $result);
        $this->assertArrayHasKey('materials', $result);

        $cost = $result['cost'];
        $this->assertGreaterThan(0, $cost->subtotal);
        $this->assertGreaterThan(0, $cost->grandTotal);
        $this->assertSame(10.0, $cost->overheadPercent);
    }

    public function test_cost_calculation_is_accurate(): void
    {
        $input = new BuildingInput(
            builtUpSqft: 1000,
            floors: 1,
            stateId: $this->state->id,
            houseTypeId: $this->houseType->id,
        );

        $service = app(EstimationService::class);
        $result = $service->calculate($input);

        $cost = $result['cost'];

        // 1000 sqft × RM55/sqft = RM55,000
        $this->assertSame(55000.0, $cost->subtotal);

        // 10% overhead = RM5,500
        $this->assertSame(5500.0, $cost->overheadAmount);

        // Grand total = RM60,500
        $this->assertSame(60500.0, $cost->grandTotal);
    }

    public function test_material_quantity_calculation(): void
    {
        $input = new BuildingInput(
            builtUpSqft: 1000,
            floors: 1,
            stateId: $this->state->id,
            houseTypeId: $this->houseType->id,
        );

        $service = app(EstimationService::class);
        $result = $service->calculate($input);

        $materials = $result['materials'];
        $this->assertCount(1, $materials);

        $simen = $materials->first();
        $this->assertSame('Simen', $simen->materialName);
        // 1000 × 0.35 = 350 beg
        $this->assertSame(350.0, $simen->quantity);
        // 350 × RM22 = RM7,700
        $this->assertSame(7700.0, $simen->totalCost);
    }

    public function test_double_storey_applies_factor(): void
    {
        $input1 = new BuildingInput(
            builtUpSqft: 1000,
            floors: 1,
            stateId: $this->state->id,
            houseTypeId: $this->houseType->id,
        );

        $input2 = new BuildingInput(
            builtUpSqft: 1000,
            floors: 2,
            stateId: $this->state->id,
            houseTypeId: $this->houseType->id,
        );

        $service = app(EstimationService::class);
        $result1 = $service->calculate($input1);
        $result2 = $service->calculate($input2);

        // Double-storey should cost more due to storey factor
        $this->assertGreaterThan(
            $result1['cost']->subtotal,
            $result2['cost']->subtotal,
        );

        // Struktur factor is 1.6, so double storey = 55000 * 1.6 = 88000
        $this->assertSame(88000.0, $result2['cost']->subtotal);
    }

    public function test_estimate_is_logged_to_database(): void
    {
        $input = new BuildingInput(
            builtUpSqft: 1000,
            floors: 1,
            stateId: $this->state->id,
            houseTypeId: $this->houseType->id,
        );

        $service = app(EstimationService::class);
        $service->calculate($input);

        $this->assertDatabaseHas('estimates', [
            'house_type_id' => $this->houseType->id,
            'state_id' => $this->state->id,
            'built_up_sqft' => 1000,
            'floors' => 1,
        ]);
    }
}
