<?php

namespace Tests\Feature;

use App\Enums\ContractorStatus;
use App\Enums\UserRole;
use App\Models\Contractor;
use App\Models\CostCategory;
use App\Models\CostRate;
use App\Models\FloorPlan;
use App\Models\HouseType;
use App\Models\Material;
use App\Models\MaterialFormula;
use App\Models\MaterialPrice;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guest;
    private State $state;
    private HouseType $houseType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@bina.my',
            'password' => bcrypt('password'),
            'role' => UserRole::Admin,
        ]);

        $this->guest = User::create([
            'name' => 'Guest',
            'email' => 'guest@bina.my',
            'password' => bcrypt('password'),
            'role' => UserRole::Guest,
        ]);

        $this->state = State::create(['name' => 'Kelantan', 'code' => 'KN']);

        $this->houseType = HouseType::create([
            'name' => 'Banglo',
            'slug' => 'banglo',
            'min_sqft' => 800,
            'max_sqft' => 5000,
            'default_rooms' => 3,
            'default_bathrooms' => 2,
            'floors' => 1,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    // ── Auth Tests ──

    public function test_guest_cannot_access_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_gets_403(): void
    {
        $this->actingAs($this->guest)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_login(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@bina.my',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_login_with_wrong_password_fails(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@bina.my',
            'password' => 'wrong',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_see_dashboard(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_admin_can_logout(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));
    }

    // ── House Type CRUD Tests ──

    public function test_admin_can_list_house_types(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.house-types.index'))
            ->assertOk()
            ->assertSee('Banglo');
    }

    public function test_admin_can_create_house_type(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.house-types.store'), [
                'name' => 'Teres',
                'min_sqft' => 600,
                'max_sqft' => 2000,
                'default_rooms' => 3,
                'default_bathrooms' => 2,
                'floors' => 2,
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.house-types.index'));

        $this->assertDatabaseHas('house_types', ['name' => 'Teres', 'slug' => 'teres']);
    }

    public function test_admin_can_update_house_type(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.house-types.update', $this->houseType), [
                'name' => 'Banglo Mewah',
                'min_sqft' => 1000,
                'max_sqft' => 8000,
                'default_rooms' => 4,
                'default_bathrooms' => 3,
                'floors' => 2,
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.house-types.index'));

        $this->houseType->refresh();
        $this->assertEquals('Banglo Mewah', $this->houseType->name);
        $this->assertEquals('banglo-mewah', $this->houseType->slug);
    }

    public function test_admin_can_delete_house_type(): void
    {
        $ht = HouseType::create([
            'name' => 'Deletable',
            'slug' => 'deletable',
            'min_sqft' => 500,
            'max_sqft' => 1000,
            'default_rooms' => 2,
            'default_bathrooms' => 1,
            'floors' => 1,
            'is_active' => false,
            'sort_order' => 99,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.house-types.destroy', $ht))
            ->assertRedirect(route('admin.house-types.index'));

        $this->assertDatabaseMissing('house_types', ['id' => $ht->id]);
    }

    public function test_admin_cannot_delete_house_type_with_linked_data(): void
    {
        $category = CostCategory::create([
            'name' => 'Struktur',
            'slug' => 'struktur',
            'sort_order' => 1,
        ]);

        CostRate::create([
            'state_id' => $this->state->id,
            'cost_category_id' => $category->id,
            'house_type_id' => $this->houseType->id,
            'rate_per_sqft' => 55.00,
            'effective_date' => '2025-01-01',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.house-types.destroy', $this->houseType))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('house_types', ['id' => $this->houseType->id]);
    }

    public function test_admin_can_toggle_active_status(): void
    {
        $this->assertTrue($this->houseType->is_active);

        $this->actingAs($this->admin)
            ->patch(route('admin.house-types.toggle-active', $this->houseType))
            ->assertRedirect();

        $this->houseType->refresh();
        $this->assertFalse($this->houseType->is_active);
    }

    // ── Floor Plan Tests ──

    public function test_admin_can_upload_floor_plan(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('plan.jpg', 800, 600);

        $this->actingAs($this->admin)
            ->post(route('admin.house-types.floor-plans.store', $this->houseType), [
                'variant_name' => 'Layout A',
                'image' => $file,
                'is_default' => true,
            ])
            ->assertRedirect(route('admin.house-types.edit', $this->houseType));

        $plan = FloorPlan::first();
        $this->assertNotNull($plan);
        $this->assertEquals('Layout A', $plan->variant_name);
        Storage::disk('public')->assertExists($plan->image_path);
    }

    // ── Contractor Admin Tests ──

    public function test_admin_can_approve_contractor(): void
    {
        $contractor = Contractor::create([
            'state_id' => $this->state->id,
            'company_name' => 'Test Co',
            'phone' => '0123456789',
            'district' => 'Kota Bharu',
            'postcode' => '15000',
            'status' => ContractorStatus::Pending,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.contractors.approve', $contractor))
            ->assertRedirect();

        $contractor->refresh();
        $this->assertEquals(ContractorStatus::Approved, $contractor->status);
    }

    public function test_admin_can_suspend_contractor(): void
    {
        $contractor = Contractor::create([
            'state_id' => $this->state->id,
            'company_name' => 'Bad Co',
            'phone' => '0123456789',
            'district' => 'Kota Bharu',
            'postcode' => '15000',
            'status' => ContractorStatus::Approved,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.contractors.suspend', $contractor))
            ->assertRedirect();

        $contractor->refresh();
        $this->assertEquals(ContractorStatus::Suspended, $contractor->status);
    }

    // ── Cost Rate Tests ──

    public function test_admin_can_view_cost_rates_page(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.cost-rates.index'))
            ->assertOk();
    }

    // ── Material Prices Tests ──

    public function test_admin_can_view_material_prices_page(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.material-prices.index'))
            ->assertOk();
    }

    // ── Audit Log Tests ──

    public function test_audit_log_records_cost_rate_changes(): void
    {
        $category = CostCategory::create([
            'name' => 'Kerja Tanah',
            'slug' => 'kerja-tanah',
            'sort_order' => 1,
        ]);

        $rate = CostRate::create([
            'state_id' => $this->state->id,
            'cost_category_id' => $category->id,
            'house_type_id' => null,
            'rate_per_sqft' => 10.00,
            'effective_date' => '2025-01-01',
        ]);

        $this->actingAs($this->admin);

        $rate->update(['rate_per_sqft' => 12.00]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'updated',
            'auditable_type' => CostRate::class,
            'auditable_id' => $rate->id,
        ]);
    }

    public function test_audit_log_view_loads(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.audit-log.index'))
            ->assertOk()
            ->assertSee('Log Audit');
    }

    // ── Dashboard Tests ──

    public function test_dashboard_shows_correct_counts(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Anggaran Hari Ini')
            ->assertSee('Kontraktor');
    }

    // ── Security Tests ──

    public function test_all_admin_routes_require_auth(): void
    {
        $routes = [
            ['GET', route('admin.dashboard')],
            ['GET', route('admin.house-types.index')],
            ['GET', route('admin.cost-rates.index')],
            ['GET', route('admin.material-prices.index')],
            ['GET', route('admin.contractors.index')],
            ['GET', route('admin.audit-log.index')],
        ];

        foreach ($routes as [$method, $url]) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }
}
