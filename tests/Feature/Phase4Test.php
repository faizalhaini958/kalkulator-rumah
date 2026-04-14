<?php

namespace Tests\Feature;

use App\Enums\ContractorStatus;
use App\Enums\UserRole;
use App\Models\Contractor;
use App\Models\CostCategory;
use App\Models\CostRate;
use App\Models\HouseType;
use App\Models\Material;
use App\Models\MaterialFormula;
use App\Models\MaterialPrice;
use App\Models\Review;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4Test extends TestCase
{
    use RefreshDatabase;

    private State $state;
    private HouseType $houseType;
    private HouseType $houseType2;
    private Contractor $contractor;
    private User $admin;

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

        $this->houseType2 = HouseType::create([
            'name' => 'Teres Dua Tingkat',
            'slug' => 'teres-dua-tingkat',
            'description' => 'Test 2',
            'min_sqft' => 600,
            'max_sqft' => 3000,
            'default_rooms' => 4,
            'default_bathrooms' => 3,
            'floors' => 2,
            'is_active' => true,
            'sort_order' => 2,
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

        CostRate::create([
            'state_id' => $this->state->id,
            'house_type_id' => $this->houseType2->id,
            'cost_category_id' => $category->id,
            'rate_per_sqft' => 50.00,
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

        $this->contractor = Contractor::create([
            'state_id' => $this->state->id,
            'company_name' => 'ABC Builders',
            'phone' => '0191234567',
            'whatsapp' => '60191234567',
            'email' => 'abc@test.com',
            'district' => 'Kota Bharu',
            'postcode' => '15000',
            'latitude' => 6.1256,
            'longitude' => 102.2385,
            'status' => ContractorStatus::Approved,
        ]);

        $this->admin = User::factory()->create(['role' => UserRole::Admin]);
    }

    // ── PDF Export Tests ──

    public function test_pdf_download_returns_pdf(): void
    {
        $response = $this->get('/estimate/banglo-setingkat/pdf?sqft=1200&floors=1&state=' . $this->state->id);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_download_validates_params(): void
    {
        $response = $this->get('/estimate/banglo-setingkat/pdf');
        $response->assertRedirect();
    }

    public function test_pdf_download_validates_sqft_range(): void
    {
        $response = $this->get('/estimate/banglo-setingkat/pdf?sqft=100&floors=1&state=' . $this->state->id);
        $response->assertRedirect();
    }

    public function test_pdf_filename_contains_slug_and_sqft(): void
    {
        $response = $this->get('/estimate/banglo-setingkat/pdf?sqft=1500&floors=1&state=' . $this->state->id);

        $response->assertStatus(200);
        $disposition = $response->headers->get('content-disposition');
        $this->assertStringContainsString('banglo-setingkat', $disposition);
        $this->assertStringContainsString('1500kps', $disposition);
    }

    // ── Cost Comparison Tests ──

    public function test_compare_page_requires_two_types(): void
    {
        $response = $this->get('/estimate/compare?types[]=banglo-setingkat&sqft=1200&floors=1&state=' . $this->state->id);
        $response->assertRedirect();
    }

    public function test_compare_page_shows_side_by_side(): void
    {
        $response = $this->get('/estimate/compare?types[]=banglo-setingkat&types[]=teres-dua-tingkat&sqft=1200&floors=1&state=' . $this->state->id);

        $response->assertStatus(200);
        $response->assertSee('Banglo Setingkat');
        $response->assertSee('Teres Dua Tingkat');
        $response->assertSee('Paling Murah');
    }

    public function test_compare_page_validates_sqft(): void
    {
        $response = $this->get('/estimate/compare?types[]=banglo-setingkat&types[]=teres-dua-tingkat&sqft=100&floors=1&state=' . $this->state->id);
        $response->assertRedirect();
    }

    // ── Review Tests ──

    public function test_guest_can_submit_review(): void
    {
        $response = $this->post(route('contractors.reviews.store', $this->contractor), [
            'reviewer_name' => 'Ahmad Ali',
            'rating' => 5,
            'comment' => 'Kerja yang bagus!',
        ]);

        $response->assertRedirect(route('contractors.show', $this->contractor));
        $this->assertDatabaseHas('reviews', [
            'contractor_id' => $this->contractor->id,
            'reviewer_name' => 'Ahmad Ali',
            'rating' => 5,
            'status' => 'pending',
        ]);
    }

    public function test_review_requires_name_and_rating(): void
    {
        $response = $this->post(route('contractors.reviews.store', $this->contractor), [
            'comment' => 'test',
        ]);

        $response->assertSessionHasErrors(['reviewer_name', 'rating']);
    }

    public function test_review_validates_rating_range(): void
    {
        $response = $this->post(route('contractors.reviews.store', $this->contractor), [
            'reviewer_name' => 'Test',
            'rating' => 6,
        ]);

        $response->assertSessionHasErrors(['rating']);
    }

    public function test_approved_reviews_shown_on_contractor_page(): void
    {
        Review::create([
            'contractor_id' => $this->contractor->id,
            'reviewer_name' => 'Ahmad',
            'rating' => 4,
            'comment' => 'Bagus!',
            'status' => 'approved',
        ]);

        Review::create([
            'contractor_id' => $this->contractor->id,
            'reviewer_name' => 'Pending User',
            'rating' => 3,
            'comment' => 'Ok',
            'status' => 'pending',
        ]);

        $response = $this->get(route('contractors.show', $this->contractor));

        $response->assertSee('Ahmad');
        $response->assertSee('Bagus!');
        $response->assertDontSee('Pending User');
    }

    // ── Admin Review Management Tests ──

    public function test_admin_can_approve_review(): void
    {
        $review = Review::create([
            'contractor_id' => $this->contractor->id,
            'reviewer_name' => 'Test',
            'rating' => 5,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.reviews.approve', $review));

        $response->assertRedirect();
        $this->assertEquals('approved', $review->fresh()->status);
    }

    public function test_admin_can_reject_review(): void
    {
        $review = Review::create([
            'contractor_id' => $this->contractor->id,
            'reviewer_name' => 'Test',
            'rating' => 1,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.reviews.reject', $review));

        $response->assertRedirect();
        $this->assertEquals('rejected', $review->fresh()->status);
    }

    public function test_guest_cannot_approve_review(): void
    {
        $review = Review::create([
            'contractor_id' => $this->contractor->id,
            'reviewer_name' => 'Test',
            'rating' => 5,
            'status' => 'pending',
        ]);

        $response = $this->patch(route('admin.reviews.approve', $review));
        $response->assertRedirect(route('admin.login'));
    }

    // ── Language Tests ──

    public function test_default_locale_is_ms(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $this->assertEquals('ms', app()->getLocale());
    }

    public function test_locale_can_be_switched_to_en(): void
    {
        $response = $this->get('/?lang=en');
        $response->assertStatus(200);
    }

    public function test_invalid_locale_is_ignored(): void
    {
        $response = $this->get('/?lang=fr');
        $response->assertStatus(200);
        // Should remain 'ms' (default)
    }

    // ── SEO Tests ──

    public function test_sitemap_returns_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/xml');
        $response->assertSee('<urlset', false);
        $response->assertSee(route('home'), false);
    }

    public function test_sitemap_contains_house_types(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertSee('banglo-setingkat');
    }

    public function test_sitemap_contains_approved_contractors(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertSee(route('contractors.show', $this->contractor));
    }

    public function test_homepage_has_meta_tags(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('og:title', false);
        $response->assertSee('og:description', false);
        $response->assertSee('application/ld+json', false);
    }

    public function test_robots_txt_exists(): void
    {
        $path = public_path('robots.txt');
        $this->assertFileExists($path);
        $content = file_get_contents($path);
        $this->assertStringContainsString('Disallow: /admin/', $content);
        $this->assertStringContainsString('Sitemap:', $content);
    }
}
