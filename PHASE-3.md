# Development Plan — Phase 3: Admin Panel

## Builder Cost Calculator — Pantai Timur

**Phase:** 3 of 4
**Goal:** Full admin panel — manage house types, floor plans, cost rates, material prices, contractors, dashboard
**Duration:** 2–3 weeks
**Depends on:** Phase 1 & 2 complete
**Reference:** [PRD.md](PRD.md) · [SSD.md](SSD.md)

---

## Sprint 9 — Admin Auth & Layout (Week 9)

### 9.1 Admin Authentication

Laravel Breeze already installed in Phase 1. Add admin guard:

#### EnsureAdmin Middleware

```php
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== UserRole::Admin) {
            abort(403, 'Akses ditolak.');
        }
        return $next($request);
    }
}
```

Register in `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['admin' => EnsureAdmin::class]);
})
```

### 9.2 Admin Layout

**File:** `resources/views/layouts/admin.blade.php`

**Structure:**
- Sidebar navigation (collapsible on mobile)
- Top bar with admin name + logout
- Main content area with breadcrumbs

**Sidebar Items:**
| Icon | Label | Route |
|------|-------|-------|
| 📊 | Dashboard | admin.dashboard |
| 🏠 | Jenis Rumah | admin.house-types.index |
| 📐 | Pelan Lantai | (nested under house types) |
| 💰 | Kadar Kos | admin.cost-rates.index |
| 🧱 | Harga Bahan | admin.material-prices.index |
| 👷 | Kontraktor | admin.contractors.index |

**UI Kit:** shadcn/ui Blade components (shared with public frontend):
- `<x-ui.table>` — shadcn Table with sortable headers
- `<x-ui.input>` + `<x-ui.label>` — form fields with error states
- `<x-ui.dialog>` — delete confirmation modals
- `<x-ui.badge>` — coloured status pills (default, secondary, destructive)
- `<x-ui.alert>` — success/error flash messages
- `<x-ui.card>` — dashboard stat widgets
- `<x-ui.button>` — primary, outline, ghost, destructive variants
- `<x-ui.sheet>` — mobile sidebar navigation
- `<x-ui.dropdown-menu>` — action menus on table rows
- `<x-ui.separator>` — section dividers
- `<x-ui.tabs>` — admin section tabs (e.g., house type details / floor plans / formulas)

### 9.3 Admin Dashboard

**Route:** `GET /admin`

**Content:**

| Widget | Data |
|--------|------|
| Total Anggaran Dijana | Count of estimates (today / this month / all time) |
| Jenis Rumah Popular | Top 5 house types by estimate count |
| Negeri Tertinggi | State with most estimates |
| Kontraktor Berdaftar | Total / pending / approved counts |
| Anggaran Terkini | Last 10 estimates (time, type, sqft, cost) |

**Query optimisation:** Use `Estimate::query()->selectRaw(...)` with group-by aggregations. Cache dashboard data for 5 minutes.

**Deliverable:** Working admin login, layout with sidebar, and dashboard.

---

## Sprint 10 — House Type & Floor Plan CRUD (Week 10)

### 10.1 House Type Management

**Controller:** `Admin\HouseTypeController` (resource)

#### Index Page
- Table: name, floors, sqft range, rooms, status (active/inactive), actions
- Toggle active status inline (Livewire)
- Sort by drag-and-drop (sort_order) or simple up/down arrows

#### Create / Edit Form

| Field | Input Type | Rules |
|-------|-----------|-------|
| name | text | required, string, max:255 |
| slug | text (auto-generated) | required, unique:house_types |
| description | textarea | nullable, string, max:2000 |
| thumbnail | file upload | nullable, image, mimes:jpeg,png,webp, max:2048 |
| min_sqft | number | required, integer, min:200 |
| max_sqft | number | required, integer, gt:min_sqft, max:20000 |
| default_rooms | number | required, integer, min:1, max:10 |
| default_bathrooms | number | required, integer, min:1, max:10 |
| floors | select | required, in:1,2 |
| is_active | checkbox | boolean |

#### Store/Update Logic
- Auto-generate slug from name (Str::slug)
- Handle thumbnail upload → store in `house-types/` disk folder
- Delete old thumbnail on update if replaced

#### Delete
- Soft-check: warn if house type has linked cost_rates, material_formulas, or estimates
- Confirm via modal: "Adakah anda pasti mahu padam {name}?"

### 10.2 Floor Plan Management

**Controller:** `Admin\FloorPlanController` (nested resource under house types)

**Routes:**
```
GET    /admin/house-types/{houseType}/floor-plans           → index
GET    /admin/house-types/{houseType}/floor-plans/create     → create
POST   /admin/house-types/{houseType}/floor-plans            → store
GET    /admin/floor-plans/{floorPlan}/edit                   → edit (shallow)
PUT    /admin/floor-plans/{floorPlan}                        → update (shallow)
DELETE /admin/floor-plans/{floorPlan}                        → destroy (shallow)
```

#### Create / Edit Form

| Field | Input Type | Rules |
|-------|-----------|-------|
| variant_name | text | required, string, max:255 |
| image | file upload | required (create) / nullable (edit), image, mimes:jpeg,png,svg,webp, max:5120 |
| sqft_min | number | nullable, integer |
| sqft_max | number | nullable, integer, gte:sqft_min |
| is_default | checkbox | boolean |
| rooms | JSON editor | nullable, json |

**Rooms JSON Editor (Livewire):**
- Dynamic rows: add/remove room entries
- Each row: label (text) + sqft (number)
- Serialized to JSON on save

**Deliverable:** Full CRUD for house types with nested floor plan management.

---

## Sprint 11 — Pricing Management & Contractor Admin (Week 10–11)

### 11.1 Cost Rate Management

**Controller:** `Admin\CostRateController` (resource)

#### Index Page
- Filterable by: state, cost category, house type
- Table: state, category, house type (or "Semua"), rate/sqft, effective date
- Inline edit (Livewire) for quick rate updates

#### Livewire: CostRateEditor

**Approach:** Matrix editor — rows = cost categories, columns = states, cells = RM/sqft input.

```
                    | Kelantan | Terengganu | Pahang |
Kerja Tanah         | [10.00]  | [10.00]    | [12.00]|
Struktur            | [55.00]  | [55.00]    | [60.00]|
...                 | ...      | ...        | ...    |
```

- House type selector at top (or "Semua jenis" for default rates)
- Effective date picker
- "Simpan Semua" button → batch upsert
- Validation: all cells required, numeric, min:0

#### StoreMultipleCostRates Logic

```php
// Upsert: for each category × state combination
// Use updateOrCreate with composite key
CostRate::updateOrCreate(
    ['state_id' => $stateId, 'cost_category_id' => $catId, 'house_type_id' => $htId, 'effective_date' => $date],
    ['rate_per_sqft' => $rate]
);
```

### 11.2 Material Price Management

**Controller:** `Admin\MaterialPriceController` (resource)

#### Livewire: MaterialPriceEditor

Similar matrix approach:

```
                | Kelantan | Terengganu | Pahang |
Simen (beg)     | [22.00]  | [23.00]    | [24.00]|
Pasir (lori)    | [250.00] | [260.00]   | [280.00]|
...             | ...      | ...        | ...    |
```

- Effective date picker
- Batch save
- Show unit next to material name

### 11.3 Material Formula Management

Accessible from house type edit page → "Formula Bahan" tab.

Matrix: materials as rows, quantity_per_sqft as input.

```
              | Kuantiti per kps |
Simen (beg)   | [0.35]          |
Pasir (lori)  | [0.0012]        |
Besi (tan)    | [0.004]         |
...           | ...             |
```

### 11.4 Contractor Management

**Controller:** `Admin\ContractorController`

#### Index Page
- Filterable by: state, status (pending/approved/suspended)
- Table: company name, state, district, status, registered date, actions
- Bulk approve button for pending contractors

#### Actions
- **Approve:** `POST /admin/contractors/{id}/approve` → set status = approved
- **Suspend:** `POST /admin/contractors/{id}/suspend` → set status = suspended
- **Edit:** modify any contractor field
- **Delete:** with confirmation

#### Approval Flow
1. Admin sees pending contractors highlighted in yellow
2. Clicks "Luluskan" → status changes to approved
3. (Future: send WhatsApp/email notification to contractor)

### 11.5 Audit Log

#### CostRateObserver

```php
class CostRateObserver
{
    public function updated(CostRate $rate): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'auditable_type' => CostRate::class,
            'auditable_id' => $rate->id,
            'old_values' => $rate->getOriginal(),
            'new_values' => $rate->getAttributes(),
        ]);
    }
}
```

Apply same observer to `MaterialPrice` model.

**Admin can view audit log:** `GET /admin/audit-log` — table of recent changes with user, action, old/new values.

**Deliverable:** Complete pricing management with matrix editors and contractor admin.

---

## Sprint 12 — Integration Testing & Hardening (Week 11)

### 12.1 Admin Feature Tests

| Test | Assertion |
|------|-----------|
| Non-admin user → /admin | 403 Forbidden |
| Admin CRUD house types | Create, read, update, delete works |
| Admin upload floor plan | Image stored, linked to house type |
| Admin update cost rates | Matrix save persists correct rates |
| Admin update material prices | Batch save works |
| Admin approve contractor | Status changes to approved |
| Admin suspend contractor | Status changes, contractor hidden from search |
| Audit log records price changes | Old/new values logged |
| Dashboard loads with correct counts | Aggregates match raw data |

### 12.2 Seeder Reset & Verification

- `php artisan migrate:fresh --seed` produces working system
- All cost rates, material prices, and formulas yield sensible estimates
- Admin account can log in and access all pages

### 12.3 Security Hardening

- Verify all admin routes require auth + admin middleware
- File upload validation: check actual MIME type, not just extension
- CSRF protection on all forms
- Rate limiting on admin login (throttle:5,1)
- Sanitize all text inputs stored in DB

**Deliverable:** Battle-tested admin panel ready for use.

---

## Phase 3 Acceptance Criteria

- [ ] Admin can log in and see a dashboard with key stats.
- [ ] Admin can CRUD house types with thumbnail upload.
- [ ] Admin can manage floor plans per house type with image upload.
- [ ] Admin can edit cost rates in a matrix (state × category) with effective date.
- [ ] Admin can edit material prices in a matrix (state × material) with effective date.
- [ ] Admin can edit material formulas per house type.
- [ ] Admin can view, approve, suspend, and edit contractors.
- [ ] Price changes are logged in audit trail.
- [ ] Non-admin users cannot access /admin routes.
- [ ] All admin feature tests pass.

---

## Files Created in Phase 3

```
Migrations:     1 file (audit_logs)
Models:         1 file (AuditLog)
Middleware:     1 file (EnsureAdmin)
Controllers:    5 files (Dashboard, HouseType, FloorPlan, CostRate, MaterialPrice, Contractor)
FormRequests:   5 files (StoreHouseType, UpdateHouseType, StoreCostRate, StoreMaterialPrice, StoreFloorPlan)
Livewire:       3 components (CostRateEditor, MaterialPriceEditor, MaterialFormulaEditor)
Observers:      1 file (CostRateObserver — shared for MaterialPrice)
Blade Views:    ~18 files (layout, dashboard, CRUD views × 4 entities)
Components:     5 files (table, form-group, modal, status-badge, flash)
Tests:          ~12 test files
```

**Estimated total:** ~52 files

---

*End of Phase 3 Development Plan*
