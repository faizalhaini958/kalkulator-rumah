<?php

namespace Tests\Feature;

use App\Actions\Contractor\FindNearestContractors;
use App\DTOs\ContractorSearch;
use App\Enums\ContractorStatus;
use App\Models\Contractor;
use App\Models\State;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FindNearestContractorsTest extends TestCase
{
    use RefreshDatabase;

    private State $kelantan;
    private State $terengganu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kelantan = State::create(['name' => 'Kelantan', 'code' => 'KN']);
        $this->terengganu = State::create(['name' => 'Terengganu', 'code' => 'TG']);
    }

    private function createContractor(array $overrides = []): Contractor
    {
        return Contractor::create(array_merge([
            'state_id' => $this->kelantan->id,
            'company_name' => 'Test Builder',
            'phone' => '0131234567',
            'district' => 'Kota Bharu',
            'postcode' => '15000',
            'latitude' => 6.1254,
            'longitude' => 102.2381,
            'status' => ContractorStatus::Approved,
        ], $overrides));
    }

    public function test_returns_only_approved_contractors(): void
    {
        $this->createContractor(['company_name' => 'Approved']);
        $this->createContractor(['company_name' => 'Pending', 'status' => ContractorStatus::Pending]);
        $this->createContractor(['company_name' => 'Suspended', 'status' => ContractorStatus::Suspended]);

        $action = app(FindNearestContractors::class);
        $result = $action->execute(new ContractorSearch(stateId: $this->kelantan->id));

        $this->assertCount(1, $result);
        $this->assertSame('Approved', $result->first()->company_name);
    }

    public function test_filters_by_state(): void
    {
        $this->createContractor(['company_name' => 'KN Builder', 'state_id' => $this->kelantan->id]);
        $this->createContractor(['company_name' => 'TG Builder', 'state_id' => $this->terengganu->id]);

        $action = app(FindNearestContractors::class);
        $result = $action->execute(new ContractorSearch(stateId: $this->kelantan->id));

        $this->assertCount(1, $result);
        $this->assertSame('KN Builder', $result->first()->company_name);
    }

    public function test_postcode_search_prioritizes_exact_match(): void
    {
        $this->createContractor(['company_name' => 'Exact', 'postcode' => '15000']);
        $this->createContractor(['company_name' => 'Same Area', 'postcode' => '15200']);
        $this->createContractor(['company_name' => 'Different', 'postcode' => '18500']);

        $action = app(FindNearestContractors::class);
        $result = $action->execute(new ContractorSearch(
            stateId: $this->kelantan->id,
            postcode: '15000',
        ));

        $this->assertGreaterThanOrEqual(1, $result->count());
        $this->assertSame('Exact', $result->first()->company_name);
    }

    public function test_returns_empty_when_no_matching_contractors(): void
    {
        $action = app(FindNearestContractors::class);
        $result = $action->execute(new ContractorSearch(stateId: $this->kelantan->id));

        $this->assertCount(0, $result);
    }

    public function test_limits_results(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            $this->createContractor(['company_name' => "Builder {$i}"]);
        }

        $action = app(FindNearestContractors::class);
        $result = $action->execute(new ContractorSearch(stateId: $this->kelantan->id));

        $this->assertLessThanOrEqual(10, $result->count());
    }
}
