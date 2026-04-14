# Development Plan — Phase 4: Polish & Enhancements

## Builder Cost Calculator — Pantai Timur

**Phase:** 4 of 4
**Goal:** PDF export, map view, reviews & ratings, multi-language, SEO, performance optimisation
**Duration:** 2–3 weeks
**Depends on:** Phase 1, 2, & 3 complete
**Reference:** [PRD.md](PRD.md) · [SSD.md](SSD.md)

---

## Sprint 13 — PDF Export & Cost Comparison (Week 12)

### 13.1 PDF Generation Setup

**Package:** `barryvdh/laravel-dompdf`

```bash
composer require barryvdh/laravel-dompdf
```

### 13.2 GenerateEstimatePdf Action

```php
class GenerateEstimatePdf
{
    public function execute(BuildingInput $input, CostBreakdown $cost, Collection $materials, HouseType $houseType): \Barryvdh\DomPdf\PDF
    {
        // 1. Prepare data array
        // 2. Render PDF view
        // 3. Return PDF instance (download or stream)
    }
}
```

### 13.3 PDF Template

**File:** `resources/views/pdf/estimate.blade.php`

**Layout (A4 portrait):**

```
┌──────────────────────────────────────┐
│  LOGO          BUILDER COST CALCULATOR│
│            Anggaran Kos Pembinaan     │
├──────────────────────────────────────┤
│  Butiran Projek                       │
│  ┌────────────────┬─────────────────┐│
│  │ Jenis Rumah    │ Rumah Banglo    ││
│  │ Keluasan       │ 1,500 kps      ││
│  │ Tingkat        │ 1              ││
│  │ Negeri         │ Kelantan       ││
│  │ Tarikh         │ 13 April 2026  ││
│  └────────────────┴─────────────────┘│
├──────────────────────────────────────┤
│  Pecahan Kos                          │
│  ┌──────────────────┬───────────────┐│
│  │ Kategori         │ Kos (RM)      ││
│  │ Kerja Tanah      │ 15,000.00     ││
│  │ Struktur         │ 82,500.00     ││
│  │ ...              │ ...           ││
│  │ Jumlah           │ 250,000.00    ││
│  │ Overhead (10%)   │ 25,000.00     ││
│  │ JUMLAH BESAR     │ 275,000.00    ││
│  └──────────────────┴───────────────┘│
├──────────────────────────────────────┤
│  Anggaran Bahan                       │
│  ┌────────┬─────┬──────┬────────────┐│
│  │ Bahan  │ Qty │ Unit │ Kos (RM)   ││
│  │ Simen  │ 525 │ beg  │ 11,550.00  ││
│  │ ...    │ ... │ ...  │ ...        ││
│  └────────┴─────┴──────┴────────────┘│
├──────────────────────────────────────┤
│  ⚠️ PENAFIAN                          │
│  Anggaran ini adalah untuk rujukan    │
│  sahaja. Harga sebenar mungkin        │
│  berbeza. Harga dikemas kini:         │
│  1 April 2026.                        │
├──────────────────────────────────────┤
│  Dijana oleh Builder Cost Calculator  │
│  https://bina.my                      │
└──────────────────────────────────────┘
```

**Styling:** Inline CSS (DomPDF requirement). Clean, professional layout using shadcn zinc/slate colour tokens.

### 13.4 PDF Route & Controller

```php
// EstimateController
public function pdf(HouseType $houseType, Request $request)
{
    // Validate params, recalculate, generate PDF
    $pdf = app(GenerateEstimatePdf::class)->execute($input, $cost, $materials, $houseType);
    
    $filename = "anggaran-{$houseType->slug}-{$input->builtUpSqft}kps.pdf";
    return $pdf->download($filename);
}
```

### 13.5 Enable PDF Button

In `CostEstimationPanel` Livewire component, enable the "Muat Turun PDF" button:
- Link to `/estimate/{slug}/pdf?sqft=X&floors=Y&state=Z`
- Opens in new tab / triggers download
- Loading indicator while PDF generates

### 13.6 Cost Comparison (Side-by-Side)

**Route:** `GET /estimate/compare?types[]=banglo&types[]=teres&sqft=1500&floors=1&state=1`

**UI:**
- User selects 2–3 house types from estimate page
- Side-by-side columns showing:
  - House type name + thumbnail
  - Total cost
  - Category breakdown bars (visual comparison)
  - Material totals
- Highlight cheapest option

**Deliverable:** Working PDF download and optional cost comparison.

---

## Sprint 14 — Map View & Reviews (Week 13)

### 14.1 Leaflet Map Integration

**CDN (no npm required):**
```html
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
```

#### Contractor Map View

Add map above contractor list in `ContractorFinder`:

```javascript
// Initialize map centred on search location
const map = L.map('contractor-map').setView([lat, lng], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Add markers for each contractor
contractors.forEach(c => {
    L.marker([c.lat, c.lng])
     .addTo(map)
     .bindPopup(`<b>${c.company}</b><br>${c.district}<br>${c.distance} km`);
});

// Add user location marker (blue)
L.marker([userLat, userLng], { icon: blueIcon }).addTo(map);
```

**Behavior:**
- Map shown when GPS coordinates available
- Clicking marker shows contractor popup with WhatsApp link
- Map hidden if only postcode search (no precise coordinates)

### 14.2 Reviews & Ratings

#### Activation

Reviews table already created in Phase 2. Now build the UI.

#### Review Submission

**Route:** `POST /contractors/{contractor}/reviews`

**ReviewRequest:**

| Field | Rules |
|-------|-------|
| user_name | required, string, max:100 |
| rating | required, integer, min:1, max:5 |
| comment | nullable, string, max:500 |

No authentication required (guest reviews). Rate limited: `throttle:3,60` (3 reviews per hour per IP).

#### Review Display

On contractor profile page:
- Average rating (stars + number)
- Total review count
- Individual reviews: name, stars, comment, date
- Sort: newest first
- Admin approval required before display (`is_approved = true`)

#### Admin Review Management

Add to contractor edit page:
- List of reviews with approve/reject toggle
- Bulk approve for legitimate reviews

**Deliverable:** Map view for contractors and functional review system.

---

## Sprint 15 — Multi-Language, SEO & Performance (Week 14)

### 15.1 Multi-Language (BM / EN)

#### Structure

```
lang/
├── ms/               # Bahasa Melayu (default)
│   ├── app.php
│   ├── estimate.php
│   ├── contractor.php
│   ├── admin.php
│   └── validation.php
└── en/               # English
    ├── app.php
    ├── estimate.php
    ├── contractor.php
    ├── admin.php
    └── validation.php
```

#### Language Keys (sample)

```php
// lang/ms/estimate.php
return [
    'title' => 'Kalkulator Kos Pembinaan',
    'enter_size' => 'Masukkan Saiz Bangunan',
    'lot_width' => 'Lebar Lot',
    'lot_depth' => 'Kedalaman Lot',
    'built_up' => 'Keluasan Binaan',
    'sqft' => 'kaki persegi',
    'sqm' => 'meter persegi',
    'floors' => 'Bilangan Tingkat',
    'single_storey' => 'Setingkat',
    'double_storey' => 'Dua Tingkat',
    'select_state' => 'Pilih Negeri',
    'view_types' => 'Lihat Jenis Rumah',
    'cost_breakdown' => 'Pecahan Kos',
    'material_breakdown' => 'Anggaran Bahan',
    'grand_total' => 'Anggaran Keseluruhan',
    'download_pdf' => 'Muat Turun PDF',
    'find_contractor' => 'Cari Kontraktor',
    'disclaimer' => 'Anggaran ini adalah untuk rujukan sahaja. Harga sebenar mungkin berbeza bergantung kepada lokasi, reka bentuk, dan keadaan tapak.',
    'price_updated' => 'Harga dikemas kini pada :date',
];
```

#### Language Switcher

- Toggle in header: `BM | EN`
- Store preference in session (or cookie)
- Middleware to set `App::setLocale()` from session
- Default: `ms`

#### Implementation

- Replace all hardcoded BM strings in Blade views with `{{ __('estimate.title') }}`
- Livewire components use `__()` helper
- Validation messages use lang files

### 15.2 SEO Optimisation

#### Meta Tags

```php
// layouts/app.blade.php
<title>@yield('title', __('app.site_title'))</title>
<meta name="description" content="@yield('description', __('app.site_description'))">
<meta name="keywords" content="kos bina rumah, kalkulator pembinaan, kontraktor pantai timur, harga bahan binaan">

<!-- Open Graph -->
<meta property="og:title" content="@yield('og_title', __('app.site_title'))">
<meta property="og:description" content="@yield('og_description', __('app.site_description'))">
<meta property="og:image" content="@yield('og_image', asset('images/og-cover.jpg'))">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
```

#### Sitemap

```php
// routes/web.php
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
```

Generate sitemap with:
- Home page
- All active house type estimate pages
- Contractor directory
- Approved contractor profiles

#### Structured Data (JSON-LD)

```json
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Builder Cost Calculator",
  "description": "Kalkulator kos pembinaan rumah di Pantai Timur Malaysia",
  "url": "https://bina.my",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "Web"
}
```

#### robots.txt

```
User-agent: *
Allow: /
Disallow: /admin/
Sitemap: https://bina.my/sitemap.xml
```

### 15.3 Performance Optimisation

| Area | Action |
|------|--------|
| **Query caching** | Cache cost rates & material prices for 1 hour: `Cache::remember('cost_rates:'.$stateId, 3600, fn() => ...)` |
| **Eager loading** | All controllers use `with()` to prevent N+1 |
| **Asset bundling** | Vite production build with minification |
| **Image optimisation** | Compress floor plan images on upload (intervention/image or spatie/laravel-image-optimizer) |
| **Livewire lazy** | Lazy load HouseTypeSelector until scroll into view |
| **Database indexing** | Verify all lookup indexes from SSD are applied |
| **Route caching** | `php artisan route:cache` in production |
| **Config caching** | `php artisan config:cache` in production |
| **View caching** | `php artisan view:cache` in production |
| **HTTP caching** | Set `Cache-Control` headers on static pages (5 min) |

### 15.4 Progressive Enhancement

- Service worker for offline floor plan viewing (optional)
- `loading="lazy"` on all floor plan images
- Skeleton loaders for Livewire components
- Intersection Observer for scroll animations

**Deliverable:** Dual-language support, SEO-ready, performance-optimised.

---

## Sprint 16 — Final Testing, QA & Deployment (Week 14–15)

### 16.1 End-to-End Testing (Laravel Dusk)

| Test Scenario | Steps |
|---------------|-------|
| Full estimate flow | Home → enter size → select house → view cost → download PDF |
| Contractor flow | Estimate → find contractor → WhatsApp click |
| Registration | Contractor registers → admin approves → visible in search |
| Admin pricing | Admin updates cost rate → estimate reflects new price |
| Language switch | Toggle BM→EN → all text changes correctly |
| Mobile flow | Same as estimate flow on 375px viewport |

### 16.2 Cross-Browser Testing

| Browser | Viewport |
|---------|----------|
| Chrome (Android) | 375×667, 412×915 |
| Safari (iOS) | 375×812, 390×844 |
| Chrome (Desktop) | 1280×720, 1920×1080 |
| Firefox (Desktop) | 1280×720 |

### 16.3 Accessibility Audit

- Run Lighthouse accessibility scan → target score > 90
- Keyboard navigation works for all interactive elements
- Screen reader labels on form inputs
- Colour contrast meets WCAG AA
- Focus indicators visible

### 16.4 Security Audit Checklist

- [ ] All admin routes behind auth + admin middleware
- [ ] CSRF tokens on all forms
- [ ] File uploads validated (type, size)
- [ ] SQL injection: all queries parameterized
- [ ] XSS: no `{!! !!}` without sanitization
- [ ] Rate limiting on public submit routes
- [ ] Sensitive data not in logs
- [ ] `.env` not accessible via web
- [ ] Debug mode off in production

### 16.5 Production Deployment

#### Server Requirements

| Requirement | Spec |
|-------------|------|
| PHP | 8.4+ with required extensions |
| MySQL | 8.0+ (XAMPP for local dev) |
| Web server | Nginx or Apache |
| Storage | 5GB minimum |
| SSL | Let's Encrypt (free) |

#### Deployment Steps

```bash
# 1. Clone repo
git clone <repo> /var/www/builder-cost

# 2. Install dependencies
composer install --optimize-autoloader --no-dev
npm ci && npm run build

# 3. Environment
cp .env.example .env
php artisan key:generate
# Edit .env with production values

# 4. Database
php artisan migrate --force
php artisan db:seed --force

# 5. Optimise
php artisan optimize
php artisan view:cache
php artisan event:cache

# 6. Permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# 7. Scheduler (cron)
# * * * * * cd /var/www/builder-cost && php artisan schedule:run >> /dev/null 2>&1

# 8. Queue worker (if needed later)
# supervisord config for queue:work
```

#### Post-Deployment

- Verify all pages load correctly
- Run smoke test: create one estimate, check PDF
- Monitor error logs for first 24 hours
- Set up uptime monitoring (UptimeRobot — free)

### 16.6 Documentation

| Document | Content |
|----------|---------|
| README.md | Setup instructions, env config, seeder guide |
| CONTRIBUTING.md | Code standards, branch naming, PR process |
| Admin guide | PDF/page: how to update prices, manage contractors |

**Deliverable:** Production-deployed, tested, secure application.

---

## Phase 4 Acceptance Criteria

- [ ] PDF export generates correct, professional report in BM.
- [ ] Cost comparison works for 2–3 house types side-by-side.
- [ ] Leaflet map displays contractor locations from search results.
- [ ] Users can submit reviews for contractors (guest, rate-limited).
- [ ] Admin can approve/reject reviews.
- [ ] Language switcher toggles all UI text between BM and EN.
- [ ] SEO: sitemap.xml, meta tags, Open Graph, structured data present.
- [ ] Lighthouse performance score > 80, accessibility > 90.
- [ ] All Dusk end-to-end tests pass.
- [ ] Security audit checklist fully passed.
- [ ] Application deployed to production server.

---

## Files Created in Phase 4

```
Actions:        1 file (GenerateEstimatePdf)
Controllers:    2 files (SitemapController, ReviewController)
FormRequests:   1 file (ReviewRequest)
Livewire:       1 component update (CostEstimationPanel — PDF button)
Blade Views:    6 files (pdf template, compare page, review form, sitemap)
Lang files:     8 files (ms + en × 4 domains)
JS:             1 file (contractor-map.js)
Middleware:     1 file (SetLocale)
Tests:          ~10 test files (Dusk + feature)
Config:         2 files (robots.txt, deploy script)
```

**Estimated total:** ~33 files

---

## Project Summary — All Phases

| Phase | Focus | Files | Duration |
|-------|-------|-------|----------|
| 1 — MVP | Size → house type → floor plan → cost | ~60 | 4–6 weeks |
| 2 — Contractors | Directory, search, WhatsApp | ~26 | 2–3 weeks |
| 3 — Admin | Full admin panel, pricing, audit | ~52 | 2–3 weeks |
| 4 — Polish | PDF, map, reviews, i18n, SEO, deploy | ~33 | 2–3 weeks |
| **Total** | | **~171** | **10–15 weeks** |

---

*End of Phase 4 Development Plan*
