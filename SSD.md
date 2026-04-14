# System Specification Document (SSD)

## Builder Cost Calculator — Pantai Timur, Malaysia

**Version:** 1.1
**Date:** 13 April 2026
**Reference:** [PRD.md](PRD.md)
**Stack:** Laravel 13 / PHP 8.4+ / Livewire 3 / MySQL 8 (XAMPP) / shadcn/ui + Tailwind CSS 4

---

## 1. System Architecture

### 1.1 Architecture Pattern

Modular monolith using **Service-Action** pattern:

```
app/
├── Actions/              # Single-purpose action classes
│   ├── Estimate/
│   │   ├── CalculateCostEstimate.php
│   │   ├── CalculateMaterialQuantity.php
│   │   └── GenerateEstimatePdf.php
│   ├── Contractor/
│   │   ├── FindNearestContractors.php
│   │   └── RegisterContractor.php
│   └── Admin/
│       ├── UpdateCostRates.php
│       └── ApproveContractor.php
│
├── DTOs/                 # Data Transfer Objects
│   ├── BuildingInput.php
│   ├── CostBreakdown.php
│   ├── MaterialEstimate.php
│   └── ContractorSearch.php
│
├── Services/             # Orchestration services
│   ├── EstimationService.php
│   ├── ContractorService.php
│   └── GeoLocationService.php
│
├── Models/               # Eloquent models
│   ├── State.php
│   ├── HouseType.php
│   ├── FloorPlan.php
│   ├── CostCategory.php
│   ├── CostRate.php
│   ├── Material.php
│   ├── MaterialPrice.php
│   ├── MaterialFormula.php
│   ├── Contractor.php
│   ├── Estimate.php
│   ├── Review.php
│   └── User.php
│
├── Http/
│   ├── Controllers/
│   │   ├── EstimateController.php
│   │   ├── ContractorController.php
│   │   └── Admin/
│   │       ├── HouseTypeController.php
│   │       ├── FloorPlanController.php
│   │       ├── MaterialPriceController.php
│   │       ├── CostRateController.php
│   │       ├── ContractorController.php
│   │       └── DashboardController.php
│   │
│   ├── Requests/         # Form Request validation
│   │   ├── EstimateStartRequest.php
│   │   ├── EstimateCalculateRequest.php
│   │   ├── ContractorRegisterRequest.php
│   │   ├── ContractorSearchRequest.php
│   │   └── Admin/
│   │       ├── StoreHouseTypeRequest.php
│   │       ├── UpdateHouseTypeRequest.php
│   │       ├── StoreCostRateRequest.php
│   │       ├── StoreMaterialPriceRequest.php
│   │       └── StoreFloorPlanRequest.php
│   │
│   └── Middleware/
│       └── EnsureAdmin.php
│
├── Livewire/             # Livewire components
│   ├── BuildingSizeForm.php
│   ├── HouseTypeSelector.php
│   ├── FloorPlanViewer.php
│   ├── CostEstimationPanel.php
│   ├── MaterialBreakdownTable.php
│   ├── ContractorFinder.php
│   └── Admin/
│       ├── MaterialPriceEditor.php
│       └── CostRateEditor.php
│
├── Enums/
│   ├── HouseFloor.php          # enum: SingleStorey, DoubleStorey
│   ├── ContractorStatus.php    # enum: Pending, Approved, Suspended
│   └── UserRole.php            # enum: Admin, Contractor, Guest
│
└── Observers/
    ├── CostRateObserver.php    # Audit log on price changes
    └── EstimateObserver.php    # Analytics tracking
```

### 1.2 Request Flow

```
Browser → Blade/Livewire → Controller → FormRequest (validate)
    → Action/Service (business logic) → Model (database)
    → DTO (shape response) → Blade view (render)
```

---

## 2. Database Schema

### 2.1 ERD Overview

```
states ─────────────┬── cost_rates ──── cost_categories
                    ├── material_prices ── materials ── material_formulas
                    └── contractors ── reviews
                                         │
house_types ─┬── floor_plans             │
             ├── cost_rates              │
             ├── material_formulas       │
             └── estimates ──────────────┘
                    │
                 users
```

### 2.2 Table Definitions

#### `states`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(100) | not null |
| code | varchar(10) | not null, unique |
| created_at | timestamp | |
| updated_at | timestamp | |

**Seed data:** Kelantan (KN), Terengganu (TG), Pahang (PH)

---

#### `house_types`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | not null |
| slug | varchar(255) | not null, unique |
| description | text | nullable |
| thumbnail | varchar(500) | nullable |
| min_sqft | int unsigned | not null, default 600 |
| max_sqft | int unsigned | not null, default 5000 |
| default_rooms | tinyint unsigned | not null, default 3 |
| default_bathrooms | tinyint unsigned | not null, default 2 |
| floors | tinyint unsigned | not null, default 1 |
| is_active | boolean | not null, default true |
| sort_order | int unsigned | not null, default 0 |
| created_at | timestamp | |
| updated_at | timestamp | |

**Index:** `idx_house_types_active_sort` on (is_active, sort_order)

---

#### `floor_plans`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| house_type_id | bigint unsigned | FK → house_types.id, cascade delete |
| variant_name | varchar(255) | not null (e.g., "3 Bilik", "4 Bilik") |
| image_path | varchar(500) | not null |
| rooms | json | nullable |
| sqft_min | int unsigned | nullable |
| sqft_max | int unsigned | nullable |
| is_default | boolean | not null, default false |
| created_at | timestamp | |
| updated_at | timestamp | |

**Index:** `idx_floor_plans_house_type` on (house_type_id)

`rooms` JSON structure:
```json
[
  { "label": "Bilik Tidur Utama", "sqft": 150 },
  { "label": "Bilik Tidur 2", "sqft": 120 },
  { "label": "Ruang Tamu", "sqft": 200 },
  { "label": "Dapur", "sqft": 100 },
  { "label": "Bilik Air 1", "sqft": 40 },
  { "label": "Bilik Air 2", "sqft": 35 }
]
```

---

#### `cost_categories`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | not null |
| slug | varchar(255) | not null, unique |
| description | text | nullable |
| sort_order | int unsigned | not null, default 0 |
| created_at | timestamp | |
| updated_at | timestamp | |

**Seed data:** kerja-tanah, struktur, dinding-plaster, bumbung, tingkap-pintu, elektrik, paip-sanitari, kemasan, lain-lain

---

#### `cost_rates`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| state_id | bigint unsigned | FK → states.id |
| cost_category_id | bigint unsigned | FK → cost_categories.id |
| house_type_id | bigint unsigned | FK → house_types.id, nullable |
| rate_per_sqft | decimal(10,2) | not null |
| effective_date | date | not null |
| created_at | timestamp | |
| updated_at | timestamp | |

**Index:** `idx_cost_rates_lookup` on (state_id, cost_category_id, house_type_id, effective_date)

**Unique:** (state_id, cost_category_id, house_type_id, effective_date)

---

#### `materials`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | not null |
| slug | varchar(255) | not null, unique |
| unit | varchar(50) | not null (e.g., "beg", "tan", "lori", "unit", "meter") |
| description | text | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

**Seed data:** simen, pasir, batu, besi, bata-blok, atap, jubin, cat, kayu, paip-pvc, wayar-elektrik

---

#### `material_prices`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| material_id | bigint unsigned | FK → materials.id |
| state_id | bigint unsigned | FK → states.id |
| price_per_unit | decimal(10,2) | not null |
| effective_date | date | not null |
| created_at | timestamp | |
| updated_at | timestamp | |

**Index:** `idx_material_prices_lookup` on (material_id, state_id, effective_date)

---

#### `material_formulas`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| material_id | bigint unsigned | FK → materials.id |
| house_type_id | bigint unsigned | FK → house_types.id, nullable |
| quantity_per_sqft | decimal(10,4) | not null |
| notes | varchar(500) | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

**Unique:** (material_id, house_type_id)

---

#### `contractors`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| user_id | bigint unsigned | FK → users.id, nullable, cascade delete |
| company_name | varchar(255) | not null |
| registration_no | varchar(100) | nullable (CIDB/SSM number) |
| phone | varchar(20) | not null |
| whatsapp | varchar(20) | nullable |
| email | varchar(255) | nullable |
| state_id | bigint unsigned | FK → states.id |
| district | varchar(255) | not null |
| postcode | varchar(10) | not null |
| latitude | decimal(10,7) | nullable |
| longitude | decimal(10,7) | nullable |
| status | varchar(20) | not null, default 'pending' |
| bio | text | nullable |
| logo | varchar(500) | nullable |
| specializations | json | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

**Index:** `idx_contractors_location` on (state_id, status, postcode)
**Index:** `idx_contractors_geo` on (latitude, longitude)

`specializations` JSON: `["banglo", "teres", "semi-d", "rumah-kampung"]`

---

#### `estimates`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| session_id | varchar(100) | not null |
| house_type_id | bigint unsigned | FK → house_types.id |
| state_id | bigint unsigned | FK → states.id |
| built_up_sqft | int unsigned | not null |
| floors | tinyint unsigned | not null, default 1 |
| lot_width | decimal(8,2) | nullable |
| lot_depth | decimal(8,2) | nullable |
| total_cost | decimal(12,2) | not null |
| cost_breakdown | json | not null |
| material_breakdown | json | not null |
| created_at | timestamp | |

**Index:** `idx_estimates_analytics` on (house_type_id, state_id, created_at)

---

#### `reviews`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| contractor_id | bigint unsigned | FK → contractors.id, cascade delete |
| user_name | varchar(255) | not null |
| rating | tinyint unsigned | not null, check 1–5 |
| comment | text | nullable |
| is_approved | boolean | not null, default false |
| created_at | timestamp | |
| updated_at | timestamp | |

---

#### `users` (extends Laravel default)
| Column | Type | Constraints |
|--------|------|-------------|
| ... | ... | Laravel defaults |
| role | varchar(20) | not null, default 'guest' |

---

#### `audit_logs`
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| user_id | bigint unsigned | FK → users.id, nullable |
| action | varchar(100) | not null |
| auditable_type | varchar(255) | not null |
| auditable_id | bigint unsigned | not null |
| old_values | json | nullable |
| new_values | json | nullable |
| created_at | timestamp | |

---

## 3. Core Business Logic

### 3.1 CalculateCostEstimate Action

```php
class CalculateCostEstimate
{
    public function execute(BuildingInput $input): CostBreakdown
    {
        // 1. Fetch cost rates for state + house type + latest effective_date
        // 2. For each cost_category:
        //    category_cost = rate_per_sqft × built_up_sqft
        //    If double-storey: apply multiplier (1.0 for ground, 0.7 for upper)
        // 3. Sum all category costs
        // 4. Apply overhead percentage (from settings, default 10%)
        // 5. Return CostBreakdown DTO
    }
}
```

### 3.2 CalculateMaterialQuantity Action

```php
class CalculateMaterialQuantity
{
    public function execute(BuildingInput $input): Collection
    {
        // 1. Fetch material_formulas for house_type (fallback to null house_type = generic)
        // 2. For each formula:
        //    quantity = quantity_per_sqft × built_up_sqft
        //    If double-storey: multiply structure materials by 1.6, finishing by 1.9
        // 3. Fetch material_prices for state + latest effective_date
        // 4. cost = quantity × price_per_unit
        // 5. Return Collection of MaterialEstimate DTOs
    }
}
```

### 3.3 FindNearestContractors Action

```php
class FindNearestContractors
{
    public function execute(ContractorSearch $search): Collection
    {
        // 1. If GPS coordinates provided, use Haversine formula
        // 2. If postcode provided, match exact → same district → same state
        // 3. Filter: status = approved, state matches
        // 4. Sort by distance (or postcode proximity)
        // 5. Limit to 10 results
        // 6. Return Collection of Contractor models with distance
    }
}
```

### 3.4 Haversine Distance Query (MySQL)

```sql
SELECT *,
    (6371 * acos(
        cos(radians(:lat)) * cos(radians(latitude)) *
        cos(radians(longitude) - radians(:lng)) +
        sin(radians(:lat)) * sin(radians(latitude))
    )) AS distance_km
FROM contractors
WHERE status = 'approved'
HAVING distance_km <= :radius
ORDER BY distance_km ASC
LIMIT 10;
```

---

## 4. DTOs

### 4.1 BuildingInput

```php
readonly class BuildingInput
{
    public function __construct(
        public int $builtUpSqft,
        public int $floors,
        public int $stateId,
        public int $houseTypeId,
        public ?float $lotWidth = null,
        public ?float $lotDepth = null,
    ) {}
}
```

### 4.2 CostBreakdown

```php
readonly class CostBreakdown
{
    public function __construct(
        public array $categories,       // [{name, slug, cost}]
        public float $subtotal,
        public float $overheadPercent,
        public float $overheadAmount,
        public float $grandTotal,
        public string $currency = 'RM',
        public string $priceDate,       // latest effective_date used
    ) {}
}
```

### 4.3 MaterialEstimate

```php
readonly class MaterialEstimate
{
    public function __construct(
        public string $materialName,
        public string $unit,
        public float $quantity,
        public float $pricePerUnit,
        public float $totalCost,
    ) {}
}
```

---

## 5. Route Definitions

### 5.1 Public Routes

```php
// web.php
Route::get('/', [EstimateController::class, 'index'])->name('home');

Route::prefix('estimate')->name('estimate.')->group(function () {
    Route::post('/start', [EstimateController::class, 'start'])->name('start');
    Route::get('/{houseType:slug}', [EstimateController::class, 'show'])->name('show');
    Route::post('/{houseType:slug}/calculate', [EstimateController::class, 'calculate'])->name('calculate');
    Route::get('/{houseType:slug}/pdf', [EstimateController::class, 'pdf'])->name('pdf');
});

Route::prefix('contractors')->name('contractors.')->group(function () {
    Route::get('/', [ContractorController::class, 'index'])->name('index');
    Route::get('/{contractor}', [ContractorController::class, 'show'])->name('show');
    Route::get('/register', [ContractorController::class, 'create'])->name('create');
    Route::post('/register', [ContractorController::class, 'store'])->name('store');
});
```

### 5.2 Admin Routes

```php
// web.php (continued)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('house-types', HouseTypeController::class);
    Route::resource('house-types.floor-plans', FloorPlanController::class)->shallow();
    Route::resource('cost-rates', CostRateController::class);
    Route::resource('material-prices', MaterialPriceController::class);
    Route::resource('contractors', Admin\ContractorController::class)->only(['index', 'edit', 'update', 'destroy']);

    Route::post('contractors/{contractor}/approve', [Admin\ContractorController::class, 'approve'])->name('contractors.approve');
    Route::post('contractors/{contractor}/suspend', [Admin\ContractorController::class, 'suspend'])->name('contractors.suspend');
});
```

---

## 6. Livewire Components Specification

### 6.1 BuildingSizeForm

**Location:** `app/Livewire/BuildingSizeForm.php`
**View:** `resources/views/livewire/building-size-form.blade.php`

| Property | Type | Validation |
|----------|------|-----------|
| lotWidth | ?float | nullable, numeric, min:10, max:500 |
| lotDepth | ?float | nullable, numeric, min:10, max:500 |
| builtUpSqft | int | required, integer, min:400, max:10000 |
| floors | int | required, in:1,2 |
| stateId | int | required, exists:states,id |
| unit | string | in:sqft,sqm |

**Actions:** `submit()` → validates → dispatches `estimate-started` event with BuildingInput DTO.

**Preset sizes:** 800, 1000, 1200, 1500, 1800, 2200, 2500 sq ft (clickable chips).

---

### 6.2 HouseTypeSelector

**Location:** `app/Livewire/HouseTypeSelector.php`

Listens for `estimate-started` event. Queries active house_types where min_sqft ≤ input ≤ max_sqft. Renders card gallery. On card click → navigates to `/estimate/{slug}?sqft=X&floors=Y&state=Z`.

---

### 6.3 CostEstimationPanel

**Location:** `app/Livewire/CostEstimationPanel.php`

Receives `houseTypeId`, `builtUpSqft`, `floors`, `stateId` as mount params. Calls `CalculateCostEstimate` and `CalculateMaterialQuantity`. Renders cost breakdown table + material table. Supports recalculation on param change.

---

## 7. View Templates

```
resources/views/
├── layouts/
│   ├── app.blade.php              # Main layout (shadcn/ui + Tailwind + Livewire scripts)
│   └── admin.blade.php            # Admin layout with shadcn sidebar
│
├── pages/
│   ├── home.blade.php             # Landing: BuildingSizeForm + HouseTypeSelector
│   ├── estimate/
│   │   └── show.blade.php         # FloorPlanViewer + CostEstimationPanel
│   ├── contractors/
│   │   ├── index.blade.php        # ContractorFinder
│   │   ├── show.blade.php         # Contractor profile
│   │   └── register.blade.php     # Registration form
│   └── pdf/
│       └── estimate.blade.php     # PDF template (DomPDF)
│
├── livewire/
│   ├── building-size-form.blade.php
│   ├── house-type-selector.blade.php
│   ├── floor-plan-viewer.blade.php
│   ├── cost-estimation-panel.blade.php
│   ├── material-breakdown-table.blade.php
│   └── contractor-finder.blade.php
│
├── admin/
│   ├── dashboard.blade.php
│   ├── house-types/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── floor-plans/
│   │   └── ... (CRUD views)
│   ├── cost-rates/
│   │   └── ... (CRUD views)
│   ├── material-prices/
│   │   └── ... (CRUD views)
│   └── contractors/
│       └── ... (list, edit views)
│
└── components/                          # shadcn/ui Blade components
    ├── ui/
    │   ├── button.blade.php             # shadcn Button (primary, secondary, outline, ghost, destructive)
    │   ├── card.blade.php               # shadcn Card (card, card-header, card-content, card-footer)
    │   ├── input.blade.php              # shadcn Input
    │   ├── label.blade.php              # shadcn Label
    │   ├── select.blade.php             # shadcn Select
    │   ├── table.blade.php              # shadcn Table (table, thead, tbody, tr, th, td)
    │   ├── badge.blade.php              # shadcn Badge (default, secondary, outline, destructive)
    │   ├── dialog.blade.php             # shadcn Dialog (confirm modals)
    │   ├── tabs.blade.php               # shadcn Tabs (floor plan variants, admin sections)
    │   ├── alert.blade.php              # shadcn Alert (flash messages)
    │   ├── separator.blade.php          # shadcn Separator
    │   ├── dropdown-menu.blade.php      # shadcn DropdownMenu
    │   ├── sheet.blade.php              # shadcn Sheet (mobile sidebar)
    │   ├── avatar.blade.php             # shadcn Avatar (contractor logos)
    │   └── skeleton.blade.php           # shadcn Skeleton (loading states)
    ├── preset-size-chip.blade.php
    ├── cost-category-row.blade.php
    ├── material-row.blade.php
    ├── contractor-card.blade.php
    └── whatsapp-button.blade.php
```

---

## 8. Security Specifications

| Concern | Implementation |
|---------|---------------|
| Authentication | Laravel Breeze (session-based, CSRF protected) |
| Authorization | `EnsureAdmin` middleware; Gate policies for contractor ownership |
| Mass Assignment | Explicit `$fillable` on all models |
| XSS | Blade `{{ }}` auto-escaping; sanitize admin HTML inputs |
| SQL Injection | Eloquent ORM / parameterized queries only |
| File Upload | Validate mime type (image/jpeg, image/png, image/svg+xml), max 2MB; store outside public root |
| Rate Limiting | `throttle:60,1` on public routes; `throttle:10,1` on estimate/calculate |
| CSRF | Laravel default CSRF token on all POST forms |
| Input Validation | FormRequest classes for every POST/PUT endpoint |

---

## 9. Configuration & Settings

### 9.1 Environment Variables

```env
APP_NAME="Builder Cost Calculator"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=build-cost
DB_USERNAME=root
DB_PASSWORD=

ESTIMATION_OVERHEAD_PERCENT=10
ESTIMATION_DEFAULT_STATE=KN
CONTRACTOR_SEARCH_RADIUS_KM=50
CONTRACTOR_AUTO_APPROVE=false

FILESYSTEM_DISK=local
```

### 9.2 Admin-Configurable Settings (via `settings` table or config)

| Key | Default | Description |
|-----|---------|-------------|
| overhead_percent | 10 | % added on top of cost subtotal |
| default_state | KN | Pre-selected state for new users |
| contractor_search_radius | 50 | Max distance (km) for contractor search |
| contractor_auto_approve | false | Skip admin approval for new contractors |
| price_disclaimer | "Anggaran sahaja..." | Disclaimer text shown on estimates |

---

## 10. Third-Party Dependencies

| Package | Version | Purpose |
|---------|---------|---------|
| laravel/framework | ^13.0 | Core framework |
| livewire/livewire | ^3.0 | Reactive UI components |
| laravel/breeze | ^2.0 | Auth scaffolding |
| barryvdh/laravel-dompdf | ^3.0 | PDF generation |
| tailwindcss | ^4.0 | CSS framework (base for shadcn/ui) |
| shadcn/ui (blade) | latest | UI component library (Button, Card, Table, Badge, Dialog, etc.) |
| leaflet | ^1.9 | Map display (CDN) |

---

## 11. Testing Strategy

| Layer | Tool | Coverage Target |
|-------|------|----------------|
| Unit | PHPUnit | Actions, DTOs, formula logic — 90% |
| Feature | PHPUnit | Controller routes, Livewire components — 80% |
| Browser | Laravel Dusk | Critical user flows (estimate → PDF) — key paths |
| Static Analysis | Larastan (level 6) | All app/ code |

### Key Test Cases

1. **Cost Estimation Accuracy** — given known rates, assert exact total.
2. **Material Quantity Accuracy** — given known formulas, assert exact quantities.
3. **Double-Storey Multiplier** — verify upper floor factor applied.
4. **Contractor Distance Sort** — verify Haversine ordering correctness.
5. **State-Specific Pricing** — different states yield different totals.
6. **Admin CRUD** — house types, cost rates, material prices round-trip.
7. **Validation Rejection** — invalid sqft, missing state, etc.
8. **PDF Generation** — estimate generates downloadable PDF without error.

---

*End of System Specification Document*
