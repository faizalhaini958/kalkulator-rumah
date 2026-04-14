<?php

namespace Tests\Feature;

use App\Enums\ContractorStatus;
use App\Models\Contractor;
use App\Models\State;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractorControllerTest extends TestCase
{
    use RefreshDatabase;

    private State $state;

    protected function setUp(): void
    {
        parent::setUp();

        $this->state = State::create(['name' => 'Kelantan', 'code' => 'KN']);
    }

    private function createContractor(array $overrides = []): Contractor
    {
        return Contractor::create(array_merge([
            'state_id' => $this->state->id,
            'company_name' => 'Test Builder',
            'phone' => '0131234567',
            'district' => 'Kota Bharu',
            'postcode' => '15000',
            'status' => ContractorStatus::Approved,
        ], $overrides));
    }

    public function test_contractors_index_returns_200(): void
    {
        $response = $this->get('/contractors');
        $response->assertStatus(200);
        $response->assertSee('Direktori Kontraktor');
    }

    public function test_contractor_profile_shows_approved_contractor(): void
    {
        $contractor = $this->createContractor(['company_name' => 'Azam Bina']);

        $response = $this->get("/contractors/{$contractor->id}");
        $response->assertStatus(200);
        $response->assertSee('Azam Bina');
    }

    public function test_contractor_profile_returns_404_for_pending(): void
    {
        $contractor = $this->createContractor([
            'status' => ContractorStatus::Pending,
        ]);

        $response = $this->get("/contractors/{$contractor->id}");
        $response->assertStatus(404);
    }

    public function test_contractor_profile_returns_404_for_suspended(): void
    {
        $contractor = $this->createContractor([
            'status' => ContractorStatus::Suspended,
        ]);

        $response = $this->get("/contractors/{$contractor->id}");
        $response->assertStatus(404);
    }

    public function test_contractor_profile_returns_404_for_nonexistent(): void
    {
        $response = $this->get('/contractors/999');
        $response->assertStatus(404);
    }

    public function test_registration_form_page_loads(): void
    {
        $response = $this->get('/contractors/register');
        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Kontraktor');
    }

    public function test_registration_stores_contractor_as_pending(): void
    {
        $response = $this->post('/contractors/register', [
            '_token' => csrf_token(),
            'company_name' => 'New Builder Sdn Bhd',
            'phone' => '0191234567',
            'state_id' => $this->state->id,
            'district' => 'Machang',
            'postcode' => '18500',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('contractors.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contractors', [
            'company_name' => 'New Builder Sdn Bhd',
            'status' => 'pending',
            'district' => 'Machang',
        ]);
    }

    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post('/contractors/register', [
            '_token' => csrf_token(),
        ]);

        $response->assertSessionHasErrors([
            'company_name',
            'phone',
            'state_id',
            'district',
            'postcode',
            'terms',
        ]);
    }

    public function test_registration_validates_phone_format(): void
    {
        $response = $this->post('/contractors/register', [
            '_token' => csrf_token(),
            'company_name' => 'Test',
            'phone' => '0341234567', // Not mobile format
            'state_id' => $this->state->id,
            'district' => 'KB',
            'postcode' => '15000',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors(['phone']);
    }

    public function test_registration_validates_postcode_format(): void
    {
        $response = $this->post('/contractors/register', [
            '_token' => csrf_token(),
            'company_name' => 'Test',
            'phone' => '0131234567',
            'state_id' => $this->state->id,
            'district' => 'KB',
            'postcode' => '1500', // 4 digits
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors(['postcode']);
    }

    public function test_registration_with_specializations(): void
    {
        $response = $this->post('/contractors/register', [
            '_token' => csrf_token(),
            'company_name' => 'Specialist Builder',
            'phone' => '0131234567',
            'state_id' => $this->state->id,
            'district' => 'KB',
            'postcode' => '15000',
            'specializations' => ['banglo', 'teres'],
            'terms' => '1',
        ]);

        $response->assertRedirect(route('contractors.index'));

        $contractor = Contractor::where('company_name', 'Specialist Builder')->first();
        $this->assertNotNull($contractor);
        $this->assertEquals(['banglo', 'teres'], $contractor->specializations);
    }

    public function test_contractors_index_with_search_params(): void
    {
        $response = $this->get('/contractors?state_id=' . $this->state->id . '&postcode=15000');
        $response->assertStatus(200);
    }
}
