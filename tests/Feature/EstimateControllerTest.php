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

class EstimateControllerTest extends TestCase
{
    use RefreshDatabase;

    private State $state;
    private HouseType $houseType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->state = State::create(['name' => 'Kelantan', 'code' => 'KN']);

        $this->houseType = HouseType::create([
            'name' => 'Banglo Setingkat',
            'slug' => 'banglo-setingkat',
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
            'description' => 'test',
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
        ]);

        MaterialFormula::create([
            'material_id' => $material->id,
            'quantity_per_sqft' => 0.35,
        ]);

        MaterialPrice::create([
            'material_id' => $material->id,
            'state_id' => $this->state->id,
            'price_per_unit' => 22.00,
            'effective_date' => '2025-01-01',
        ]);
    }

    public function test_homepage_returns_200(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Kalkulator Kos Pembinaan');
    }

    public function test_estimate_page_requires_sqft(): void
    {
        $response = $this->get('/estimate/banglo-setingkat');
        $response->assertRedirect();
    }

    public function test_estimate_page_validates_sqft_range(): void
    {
        $response = $this->get('/estimate/banglo-setingkat?sqft=100&floors=1&state=' . $this->state->id);
        $response->assertRedirect();
    }

    public function test_estimate_page_validates_floors(): void
    {
        $response = $this->get('/estimate/banglo-setingkat?sqft=1200&floors=5&state=' . $this->state->id);
        $response->assertRedirect();
    }

    public function test_estimate_page_validates_state_exists(): void
    {
        $response = $this->get('/estimate/banglo-setingkat?sqft=1200&floors=1&state=999');
        $response->assertRedirect();
    }

    public function test_estimate_page_shows_cost_breakdown(): void
    {
        $response = $this->get('/estimate/banglo-setingkat?sqft=1200&floors=1&state=' . $this->state->id);

        $response->assertStatus(200);
        $response->assertSee('Pecahan Kos');
        $response->assertSee('Anggaran Bahan');
    }

    public function test_nonexistent_house_type_returns_404(): void
    {
        $response = $this->get('/estimate/does-not-exist?sqft=1200&floors=1&state=' . $this->state->id);
        $response->assertStatus(404);
    }
}
