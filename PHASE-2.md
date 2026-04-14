# Development Plan — Phase 2: Contractor Directory

## Builder Cost Calculator — Pantai Timur

**Phase:** 2 of 4
**Goal:** Contractor directory, registration, search by location, WhatsApp integration
**Duration:** 2–3 weeks
**Depends on:** Phase 1 complete
**Reference:** [PRD.md](PRD.md) · [SSD.md](SSD.md)

---

## Sprint 6 — Contractor Data & Registration (Week 6)

### 6.1 Database

#### Migration: `create_contractors_table`

Already defined in SSD §2.2. Create migration with all columns including:
- Geo fields (latitude, longitude)
- Status enum (pending, approved, suspended)
- Specializations JSON
- Registration number (CIDB/SSM)

#### Migration: `create_reviews_table`

For Phase 4; create the table now but leave the feature inactive.

#### Seeder: `ContractorSeeder`

Seed 15–20 sample contractors across all 3 states:
- 5–7 in Kelantan (Kota Bharu, Machang, Pasir Mas, Tanah Merah, Tumpat)
- 5–7 in Terengganu (Kuala Terengganu, Dungun, Kemaman, Marang)
- 5–7 in Pahang (Kuantan, Temerloh, Pekan, Bentong)

Include realistic postcodes and GPS coordinates for testing distance sort.

### 6.2 Contractor Model

```php
class Contractor extends Model
{
    // Fillable, casts (status → ContractorStatus enum, specializations → array)
    // Relationships: belongsTo(User), belongsTo(State), hasMany(Review)
    // Scopes: scopeApproved(), scopeInState(), scopeNearby()
    // Accessor: whatsappUrl() — generates wa.me link
}
```

### 6.3 ContractorStatus Enum

```php
enum ContractorStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Suspended = 'suspended';
}
```

### 6.4 Contractor Registration

#### Route
`GET /contractors/register` → registration form
`POST /contractors/register` → store contractor

#### ContractorRegisterRequest

| Field | Rules |
|-------|-------|
| company_name | required, string, max:255 |
| registration_no | nullable, string, max:100 |
| phone | required, string, regex:/^01\d{8,9}$/ |
| whatsapp | nullable, string, regex:/^01\d{8,9}$/ |
| email | nullable, email, max:255 |
| state_id | required, exists:states,id |
| district | required, string, max:255 |
| postcode | required, string, regex:/^\d{5}$/ |
| bio | nullable, string, max:1000 |
| logo | nullable, image, mimes:jpeg,png, max:2048 |
| specializations | nullable, array |
| specializations.* | in:banglo,teres,semi-d,rumah-kampung,kontena |

#### Registration Flow

1. Guest fills form (no account required for MVP; link to user account in future)
2. Validate via FormRequest
3. Store contractor with `status = pending`
4. Flash success: "Pendaftaran berjaya. Menunggu kelulusan admin."
5. (Future: email notification to admin)

#### Registration View

- Clean form with BM labels
- State → District cascading (hardcoded district list per state)
- Specialization checkboxes with house type icons
- Logo upload with preview
- Terms & conditions checkbox

**Deliverable:** Functional contractor registration with validation.

---

## Sprint 7 — Contractor Search & Directory (Week 7)

### 7.1 FindNearestContractors Action

```
Input:  ContractorSearch DTO { stateId, postcode?, latitude?, longitude?, radius? }
Output: Collection<Contractor> with distance_km attribute

Logic:
1. Base query: Contractor::approved()
2. If latitude + longitude provided:
   - Apply Haversine formula as DB::raw select
   - Filter within radius (default 50km)
   - Order by distance ASC
3. Else if postcode provided:
   - Match exact postcode first
   - Then same first-2-digits (same area)
   - Then same state
   - Order by: exact match → area match → state
4. Limit to 10 results
5. Eager load: state, reviews (for avg rating)
```

#### Haversine Scope

```php
public function scopeNearby(Builder $query, float $lat, float $lng, int $radiusKm = 50): Builder
{
    return $query
        ->select('*')
        ->selectRaw('(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance_km', [$lat, $lng, $lat])
        ->having('distance_km', '<=', $radiusKm)
        ->orderBy('distance_km');
}
```

### 7.2 GeoLocationService

```php
class GeoLocationService
{
    // Convert Malaysia postcode to approximate lat/lng
    // Uses a lookup table of Pantai Timur postcodes → coordinates
    // Fallback: state centroid coordinates
    
    public function postcodeToCoordinates(string $postcode): ?array;
    public function getStateCentroid(int $stateId): array;
}
```

**Postcode lookup table** (seeded from known Malaysia postal data):

| Prefix | Area | Lat | Lng |
|--------|------|-----|-----|
| 15xxx | Kota Bharu | 6.1254 | 102.2381 |
| 16xxx | Pasir Mas / Tumpat | 6.0500 | 102.1400 |
| 17xxx | Pasir Puteh / Machang | 5.8300 | 102.4100 |
| 18xxx | Tanah Merah / Jeli | 5.8100 | 102.1500 |
| 20xxx | Kuala Terengganu | 5.3117 | 103.1324 |
| 21xxx | Marang / Hulu Terengganu | 5.2100 | 103.2100 |
| 23xxx | Dungun | 4.7600 | 103.4200 |
| 24xxx | Kemaman | 4.2300 | 103.4200 |
| 25xxx | Kuantan | 3.8077 | 103.3260 |
| 26xxx | Pekan / Rompin | 3.4900 | 103.3800 |
| 27xxx | Jerantut / Temerloh | 3.9400 | 102.3900 |
| 28xxx | Bentong / Raub | 3.5200 | 101.9100 |

### 7.3 ContractorFinder (Livewire Component)

**UI Elements:**
- Search bar: postcode input OR "Gunakan lokasi saya" (browser geolocation)
- State filter dropdown
- Results: card list with:
  - Company name & logo
  - District, state
  - Distance (X km)
  - Specializations as tags
  - Phone number
  - "Hubungi WhatsApp" button (green, prominent)
- Empty state: "Tiada kontraktor berhampiran. Cuba carian lebih luas."

**Behavior:**
- On search → calls FindNearestContractors
- Livewire reactive: results update without page reload
- Browser geolocation (optional, with permission prompt)

### 7.4 WhatsApp Integration

#### Pre-filled Message Template

```
Assalamualaikum {contractor_name},

Saya berminat untuk membina rumah dan ingin mendapatkan sebut harga.

Butiran anggaran:
🏠 Jenis: {house_type}
📐 Keluasan: {sqft} kaki persegi
🏗️ Tingkat: {floors}
📍 Negeri: {state}
💰 Anggaran kos: RM {total_cost}

Boleh bincang lanjut?

(Dijana oleh Builder Cost Calculator)
```

#### WhatsApp Button Component

```php
// components/whatsapp-button.blade.php
<a href="https://wa.me/6{contractor.whatsapp}?text={urlencode(message)}"
   target="_blank" rel="noopener"
   class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
   Hubungi via WhatsApp
</a>
```

### 7.5 Contractor Profile Page

**Route:** `GET /contractors/{contractor}`

**Content:**
- Company name, logo, bio
- Registration number (if provided)
- State, district, postcode
- Specializations
- Contact: phone, WhatsApp, email
- (Phase 4: reviews & ratings)

### 7.6 Integration: Estimate → Contractor

On the estimate results page (from Phase 1):
- Add "Cari Kontraktor Berhampiran" CTA button
- Passes estimate data (house type, sqft, floors, state, total cost) via session/query
- ContractorFinder pre-filters by estimate's state
- WhatsApp message pre-filled with estimate summary

**Deliverable:** Full contractor search flow integrated with estimation.

---

## Sprint 8 — Testing & Polish (Week 8)

### 8.1 Tests

| Test File | Cases |
|-----------|-------|
| `FindNearestContractorsTest` | Haversine ordering; postcode fallback; state filter; radius limit |
| `GeoLocationServiceTest` | Postcode lookup; unknown postcode fallback; state centroid |
| `ContractorRegistrationTest` | Valid submission; validation errors; duplicate prevention |
| `ContractorProfileTest` | Approved contractor visible; pending/suspended returns 404 |
| `WhatsAppIntegrationTest` | URL generation with correct encoding |

### 8.2 Polish

- Phone number auto-formatting (01X-XXX XXXX display)
- Distance display: "< 1 km", "5 km", "23 km"
- Contractor card loading skeleton
- SEO meta for contractor pages
- Breadcrumb navigation

### 8.3 Validation Messages (BM)

```php
// lang/ms/validation.php additions
'phone' => 'Nombor telefon tidak sah.',
'postcode' => 'Poskod mestilah 5 digit.',
'company_name.required' => 'Nama syarikat diperlukan.',
```

---

## Phase 2 Acceptance Criteria

- [ ] Contractor can register with company details, location, and specializations.
- [ ] Registered contractor appears with "Menunggu kelulusan" status.
- [ ] User can search contractors by postcode or GPS location.
- [ ] Results sorted by distance with correct km display.
- [ ] State filter works correctly.
- [ ] WhatsApp button opens wa.me with pre-filled message containing estimate details.
- [ ] Contractor profile page displays all relevant information.
- [ ] Estimate page has working "Cari Kontraktor" CTA that carries estimate data.
- [ ] Only approved contractors appear in search results.
- [ ] All feature tests pass.

---

## Files Created in Phase 2

```
Migrations:     2 files (contractors, reviews)
Seeders:        1 file (ContractorSeeder)
Models:         2 files (Contractor, Review)
Enums:          1 file (ContractorStatus)
DTOs:           1 file (ContractorSearch)
Actions:        2 files (FindNearestContractors, RegisterContractor)
Services:       1 file (GeoLocationService)
Controllers:    1 file (ContractorController)
FormRequests:   2 files (ContractorRegisterRequest, ContractorSearchRequest)
Livewire:       1 component + 1 view (ContractorFinder)
Blade Views:    4 files (index, show, register, whatsapp-button component)
Tests:          ~8 test files
```

**Estimated total:** ~26 files

---

*End of Phase 2 Development Plan*
