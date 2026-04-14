# Development Plan — Phase 1: MVP

## Builder Cost Calculator — Pantai Timur

**Phase:** 1 of 4
**Goal:** Size input → House type selection → Floor plan view → Cost & material estimation
**Duration:** 4–6 weeks
**Reference:** [PRD.md](PRD.md) · [SSD.md](SSD.md)

---

## Sprint 1 — Project Setup & Database Foundation (Week 1)

### 1.1 Laravel Project Scaffolding

| Task | Detail | Est. |
|------|--------|------|
| Install Laravel 13 | `laravel new builder-cost-calculator` | 0.5h |
| Install Livewire 3 | `composer require livewire/livewire` | 0.5h |
| Install Laravel Breeze | Blade stack for auth scaffolding | 0.5h |
| Install Tailwind CSS 4 | Via Vite config | 0.5h |
| Install shadcn/ui | `npx shadcn-ui@latest init` — zinc theme, CSS variables mode | 0.5h |
| Configure `.env` | XAMPP MySQL: `build-cost` / `root` / no password, app URL, custom keys | 0.5h |
| Setup Git repo | Initial commit, `.gitignore`, branch strategy | 0.5h |

### 1.2 Database Migrations

Create migrations in this order:

```
1. create_states_table
2. add_role_to_users_table
3. create_house_types_table
4. create_floor_plans_table
5. create_cost_categories_table
6. create_cost_rates_table
7. create_materials_table
8. create_material_prices_table
9. create_material_formulas_table
10. create_estimates_table
```

**Deliverable:** `php artisan migrate` runs clean.

### 1.3 Seeders

| Seeder | Data |
|--------|------|
| `StateSeeder` | Kelantan, Terengganu, Pahang |
| `CostCategorySeeder` | 9 categories (kerja-tanah → lain-lain) |
| `MaterialSeeder` | 11 materials (simen → wayar-elektrik) |
| `HouseTypeSeeder` | 7 house types with min/max sqft, rooms, floors |
| `CostRateSeeder` | Default rates per state × category (from PRD §9.3) |
| `MaterialPriceSeeder` | Default prices per state × material |
| `MaterialFormulaSeeder` | Default quantity_per_sqft per material × house type |
| `AdminUserSeeder` | Default admin account |

**Deliverable:** `php artisan db:seed` populates all reference data.

### 1.4 Eloquent Models

Create all 10 models with:
- `$fillable` arrays
- `$casts` for dates, JSON, decimals, enums
- Relationships (belongsTo, hasMany)
- Query scopes: `HouseType::scopeActive()`, `CostRate::scopeLatest()`, `MaterialPrice::scopeLatest()`

**Deliverable:** Models with relationships, tests for each relationship.

---

## Sprint 2 — Core Business Logic (Week 2)

### 2.1 DTOs

| Class | Properties |
|-------|-----------|
| `BuildingInput` | builtUpSqft, floors, stateId, houseTypeId, lotWidth?, lotDepth? |
| `CostBreakdown` | categories[], subtotal, overheadPercent, overheadAmount, grandTotal, priceDate |
| `MaterialEstimate` | materialName, unit, quantity, pricePerUnit, totalCost |

### 2.2 Actions

#### `CalculateCostEstimate`

```
Input:  BuildingInput
Output: CostBreakdown

Logic:
1. Get latest cost_rates WHERE state_id AND (house_type_id = input OR null)
   ORDER BY effective_date DESC, house_type_id DESC (specific overrides generic)
2. For each cost_category:
   - base_cost = rate_per_sqft × built_up_sqft
   - if floors == 2: apply storey_factor per category
     (structure ×1.6, finishing ×1.9, roofing ×1.0, others ×1.3)
3. subtotal = Σ category costs
4. overhead = subtotal × overhead_percent / 100
5. grand_total = subtotal + overhead
6. Return CostBreakdown DTO
```

**Storey factor table:**

| Category | Factor (2-storey) |
|----------|------------------|
| Kerja Tanah | 1.0 |
| Struktur | 1.6 |
| Dinding & Plaster | 1.7 |
| Bumbung | 1.0 |
| Tingkap & Pintu | 1.5 |
| Elektrik | 1.6 |
| Paip & Sanitari | 1.4 |
| Kemasan | 1.9 |
| Lain-lain | 1.3 |

#### `CalculateMaterialQuantity`

```
Input:  BuildingInput
Output: Collection<MaterialEstimate>

Logic:
1. Get material_formulas WHERE house_type_id = input OR null
2. For each formula:
   - base_qty = quantity_per_sqft × built_up_sqft
   - if floors == 2: apply material_storey_factor
3. Get latest material_prices for state_id
4. total_cost = quantity × price_per_unit
5. Return collection of MaterialEstimate DTOs
```

### 2.3 EstimationService

Orchestrates both actions, logs result to `estimates` table, returns combined result.

### 2.4 Unit Tests

| Test File | Cases |
|-----------|-------|
| `CalculateCostEstimateTest` | Known rates → exact total; 1-storey vs 2-storey; missing house-type fallback |
| `CalculateMaterialQuantityTest` | Known formulas → exact quantities; storey multiplier; state-specific prices |
| `EstimationServiceTest` | Integration: input → full breakdown + log |

**Deliverable:** All actions implemented, 90%+ unit test coverage on calculation logic.

---

## Sprint 3 — Frontend: Size Input & House Type Selection (Week 3)

### 3.1 Layout

- `layouts/app.blade.php` — Header (logo, nav), main content area, footer
- Mobile-first responsive design
- shadcn/ui design system with Tailwind CSS 4
- shadcn zinc/slate colour palette with CSS variables (`--background`, `--foreground`, `--primary`, `--muted`, etc.)
- Core shadcn components used: Button, Card, Input, Label, Select, Badge, Table, Tabs, Alert, Separator, Skeleton

### 3.2 BuildingSizeForm (Livewire)

**UI Elements:**
- State dropdown — shadcn Select component (Kelantan, Terengganu, Pahang)
- Lot width & depth inputs — shadcn Input + Label (optional, numeric)
- Built-up area: shadcn Input OR clickable preset chips using shadcn Badge variant (800–2500 sqft)
- Unit toggle: shadcn Tabs (kaki persegi / meter persegi)
- Floors: shadcn radio group (Setingkat / Dua Tingkat)
- "Lihat Jenis Rumah" — shadcn Button (primary variant)

**Behavior:**
- Real-time validation (Livewire `#[Validate]`)
- On submit: dispatches `estimate-started` event
- Smooth scroll to house type gallery

### 3.3 HouseTypeSelector (Livewire)

**UI Elements:**
- Responsive card grid (2 cols mobile, 3 cols tablet, 4 cols desktop)
- Each card: thumbnail, name, description, room/bathroom count, sqft range
- Greyed-out cards for incompatible sizes (with tooltip "Saiz tidak sesuai")
- Click → navigate to `/estimate/{slug}?sqft=X&floors=Y&state=Z`

**Deliverable:** Landing page with functional size form → house type gallery.

---

## Sprint 4 — Floor Plan & Cost Estimation Page (Week 4)

### 4.1 EstimateController

```php
public function show(HouseType $houseType, Request $request)
{
    // Validate query params (sqft, floors, state)
    // Load floor plans for house type
    // Calculate cost & materials via EstimationService
    // Log estimate
    // Return view with all data
}
```

### 4.2 FloorPlanViewer (Livewire)

**UI Elements:**
- Floor plan image display (responsive, max-width container)
- Variant tabs if multiple plans exist ("3 Bilik" / "4 Bilik")
- Room labels overlay (from JSON data)
- Pinch-to-zoom on mobile (CSS `overflow: auto` + `touch-action: manipulation`)

### 4.3 CostEstimationPanel (Livewire)

**UI Elements:**

**Cost Breakdown Table:**
| Kategori | Kadar/kps | Kos (RM) |
|----------|-----------|----------|
| Kerja Tanah | RM 10.00 | RM 15,000.00 |
| ... | ... | ... |
| **Jumlah** | | **RM 250,000.00** |
| Overhead (10%) | | RM 25,000.00 |
| **Anggaran Keseluruhan** | | **RM 275,000.00** |

**Material Breakdown Table:**
| Bahan | Kuantiti | Unit | Harga/Unit | Jumlah (RM) |
|-------|----------|------|-----------|-------------|
| Simen | 500 | beg | RM 22.00 | RM 11,000.00 |
| ... | ... | ... | ... | ... |

- Price last-updated date displayed
- Disclaimer text
- "Cari Kontraktor" CTA button
- "Muat Turun PDF" button (disabled in Phase 1, enabled in Phase 4)

### 4.4 Recalculation

- Livewire reactive: changing sqft or floors recalculates live
- Debounce 500ms on text input changes

### 4.5 Feature Tests

| Test | Assertion |
|------|-----------|
| GET `/` returns 200 | Landing page loads |
| POST `/estimate/start` with valid data | Redirects / returns house types |
| GET `/estimate/rumah-banglo?sqft=1500&floors=1&state=1` | Shows floor plan + cost |
| Invalid sqft (< 400) | Validation error |
| Non-existent house type slug | 404 |

**Deliverable:** Complete MVP flow: enter size → pick house → see plan + cost.

---

## Sprint 5 — Polish & Testing (Week 5)

### 5.1 UI Refinements

- Loading states (Livewire `wire:loading`)
- Error states (validation messages in BM)
- Empty states (no matching house types)
- Number formatting (RM with thousand separators)
- Responsive testing on iPhone SE, iPhone 14, Samsung Galaxy, iPad

### 5.2 Seeder Data Validation

- Cross-check cost rates with real Pantai Timur quotes
- Validate material formulas produce sensible quantities
- Test edge cases: minimum sqft, maximum sqft, all house types

### 5.3 Performance

- Eager load relationships (prevent N+1)
- Cache cost rates and material prices (1 hour TTL)
- Optimize Livewire: lazy loading for house type images

### 5.4 Deployment Prep

- Production `.env` template
- `php artisan optimize` config
- Database backup script
- Basic CI: `php artisan test` on push

**Deliverable:** Production-ready Phase 1 MVP.

---

## Phase 1 Acceptance Criteria

- [ ] User can enter building size (sqft or preset) and select state + floors.
- [ ] System displays compatible house types as cards.
- [ ] Clicking a house type shows its floor plan.
- [ ] Cost breakdown by 9 categories is displayed with correct calculations.
- [ ] Material breakdown by 11 materials is displayed with quantities and costs.
- [ ] Double-storey calculations apply correct multipliers.
- [ ] All three states (KN, TG, PH) use their own rates.
- [ ] Page loads under 2 seconds.
- [ ] Mobile responsive layout works on common devices.
- [ ] All unit and feature tests pass.

---

## Files Created in Phase 1

```
Migrations:     10 files
Seeders:        8 files
Models:         10 files
DTOs:           3 files
Actions:        2 files
Services:       1 file
Controllers:    1 file
FormRequests:   2 files
Livewire:       4 components + 4 views
Blade Views:    5 files (layout, home, estimate/show, components)
Tests:          ~15 test files
```

**Estimated total:** ~60 files

---

*End of Phase 1 Development Plan*
