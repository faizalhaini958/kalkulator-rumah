# Product Requirements Document (PRD)

## Builder Cost Calculator — Pantai Timur, Malaysia

**Version:** 1.1
**Date:** 13 April 2026
**Stack:** Laravel 13 / PHP 8.4+ / MySQL (XAMPP) / shadcn/ui + Tailwind CSS

---

## 1. Overview

A web-based building cost calculator tailored for residential construction in the **Pantai Timur** region (Kelantan, Terengganu, Pahang). Users input their land/building size, select a house type, view floor plans, and receive a detailed cost & material estimation. The system also helps users find the nearest licensed contractor.

---

## 2. Problem Statement

Homeowners in Pantai Timur lack a simple, localised tool to:

- Estimate realistic construction costs based on current material prices in the region.
- Visualise floor plans before committing to a build.
- Find trusted, nearby contractors with transparent pricing.

---

## 3. Target Users

| Persona | Description |
|---------|-------------|
| **Homeowner** | First-time or repeat home builder in Pantai Timur wanting quick cost estimates. |
| **Contractor** | Local contractor who registers on the platform to receive leads. |
| **Admin** | Platform administrator who manages house types, material prices, and contractor approvals. |

---

## 4. User Flow

```
1. Enter Land/Building Size
        │
        ▼
2. Select Building Type (house category)
        │
        ▼
3. View Floor Plan (interactive preview)
        │
        ▼
4. View Cost & Material Estimation
        │
        ▼
5. Find Nearest Contractor
        │
        ▼
6. Contact / Request Quotation
```

---

## 5. Features & Requirements

### 5.1 Land/Building Size Input

| # | Requirement | Priority |
|---|------------|----------|
| F1.1 | User enters lot width (kaki/meter) and lot depth (kaki/meter). | Must |
| F1.2 | User enters desired built-up area (sq ft) or selects from preset sizes (800, 1000, 1200, 1500, 1800, 2200, 2500 sq ft). | Must |
| F1.3 | Unit toggle: square feet ↔ square meters. | Should |
| F1.4 | Number of floors selection (1 or 2 tingkat). | Must |
| F1.5 | Validate minimum/maximum sizing constraints per house type. | Must |

### 5.2 Building Type Selection

| # | Requirement | Priority |
|---|------------|----------|
| F2.1 | Display a gallery of house types with thumbnail, name, and brief description. | Must |
| F2.2 | House types (initial set): | Must |
| | — Rumah Banglo (Bungalow) | |
| | — Rumah Banglo Setingkat | |
| | — Rumah Banglo Dua Tingkat | |
| | — Rumah Teres (Terrace) | |
| | — Rumah Berkembar (Semi-D) | |
| | — Rumah Kampung Moden | |
| | — Rumah Kontena (Container Home) | |

| F2.3 | Each type has min/max built-up area, default room count, and description. | Must |
| F2.4 | Filter/sort house types by budget range or size compatibility. | Should |
| F2.5 | Admin can CRUD house types from the back office. | Must |

### 5.3 Floor Plan Viewer

| # | Requirement | Priority |
|---|------------|----------|
| F3.1 | Display 2D floor plan image/SVG for selected house type + size. | Must |
| F3.2 | Floor plan shows room labels: bilik tidur, dapur, ruang tamu, bilik air, etc. | Must |
| F3.3 | Responsive zoom & pan on mobile. | Should |
| F3.4 | Multiple floor plan variants per house type (e.g., 3-bilik vs 4-bilik layout). | Should |
| F3.5 | Admin can upload/manage floor plan images per house type. | Must |

### 5.4 Cost & Material Estimation

| # | Requirement | Priority |
|---|------------|----------|
| F4.1 | Calculate total estimated cost based on: built-up area × rate per sq ft. | Must |
| F4.2 | Cost rates are region-specific (Kelantan, Terengganu, Pahang) and admin-configurable. | Must |
| F4.3 | Breakdown by cost category: | Must |
| | — Kerja Tanah (earthwork) | |
| | — Struktur (structure: foundation, columns, beams, slab) | |
| | — Dinding & Plaster (walls) | |
| | — Bumbung (roofing) | |
| | — Tingkap & Pintu (windows & doors) | |
| | — Elektrik (electrical) | |
| | — Paip & Sanitari (plumbing) | |
| | — Kemasan (finishing: tiles, paint, ceiling) | |
| | — Lain-lain (others: permit, plan, consultant) | |
| F4.4 | Material quantity estimation: | Must |
| | — Simen (cement – bags) | |
| | — Pasir (sand – lorry loads) | |
| | — Batu (aggregate – lorry loads) | |
| | — Besi (steel bars – tonnes) | |
| | — Bata/Blok (bricks/blocks – units) | |
| | — Atap (roofing sheets – units) | |
| | — Jubin (tiles – sq ft / boxes) | |
| | — Cat (paint – tins) | |
| | — Kayu (timber – pieces) | |
| | — Paip PVC (PVC pipes – length) | |
| | — Wayar elektrik (electrical wire – meters) | |
| F4.5 | Material prices sourced from local Pantai Timur supplier rates (admin-managed). | Must |
| F4.6 | Display summary: total material cost, total labour cost, total overhead, grand total. | Must |
| F4.7 | PDF export of cost estimation report. | Should |
| F4.8 | Cost comparison between house types (side-by-side). | Could |
| F4.9 | Include PST (Cukai Jualan) if applicable. | Should |
| F4.10 | Show price last-updated date for transparency. | Must |

### 5.5 Find Nearest Contractor

| # | Requirement | Priority |
|---|------------|----------|
| F5.1 | User enters location (postcode, bandar, or GPS). | Must |
| F5.2 | Display list of contractors sorted by distance. | Must |
| F5.3 | Contractor profile: name, company, phone, WhatsApp link, area coverage (daerah), rating. | Must |
| F5.4 | "Hubungi via WhatsApp" button with pre-filled message including estimate summary. | Must |
| F5.5 | Contractor registration & self-service profile management. | Should |
| F5.6 | Admin approval workflow for new contractors. | Should |
| F5.7 | Show contractor on a map (Leaflet / OpenStreetMap — no Google Maps cost). | Could |
| F5.8 | User can rate/review a contractor after project completion. | Could |

### 5.6 Admin Panel

| # | Requirement | Priority |
|---|------------|----------|
| F6.1 | Authentication (Laravel Breeze or Fortify). | Must |
| F6.2 | Manage house types (CRUD). | Must |
| F6.3 | Manage floor plans (upload images per house type). | Must |
| F6.4 | Manage material prices (per region, per material). | Must |
| F6.5 | Manage cost rates (per region, RM/sq ft per category). | Must |
| F6.6 | Manage contractors (approve, suspend, edit). | Must |
| F6.7 | Dashboard: total estimates generated, popular house types, contractor leads. | Should |
| F6.8 | Audit log for price changes. | Could |

---

## 6. Data Model (High-Level)

### Core Entities

```
states
├── id, name, code (e.g., Kelantan, Terengganu, Pahang)

house_types
├── id, name, slug, description, thumbnail
├── min_sqft, max_sqft, default_rooms, default_bathrooms
├── floors (1 or 2)

floor_plans
├── id, house_type_id, variant_name, image_path
├── rooms (JSON: label, sqft)

cost_categories
├── id, name, slug
├── description

cost_rates
├── id, state_id, cost_category_id, house_type_id
├── rate_per_sqft (RM)
├── effective_date

materials
├── id, name, unit (bag, tonne, lorry, unit, meter, etc.)
├── description

material_prices
├── id, material_id, state_id
├── price_per_unit (RM)
├── effective_date

material_formulas
├── id, material_id, house_type_id
├── quantity_per_sqft (e.g., 0.5 bags cement per sqft)

contractors
├── id, user_id, company_name, phone, whatsapp
├── state_id, district, postcode, latitude, longitude
├── status (pending, approved, suspended)
├── bio, logo

estimates (logged for analytics)
├── id, session_id, house_type_id, state_id
├── built_up_sqft, floors, total_cost
├── breakdown (JSON), materials (JSON)
├── created_at

users
├── Standard Laravel users table
├── role (admin, contractor, guest)

reviews
├── id, contractor_id, user_name, rating (1-5), comment
```

---

## 7. Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 13 (PHP 8.4+) |
| Frontend | Blade + Livewire 3 (reactive UI without SPA complexity) |
| UI Components | shadcn/ui (via shadcn-blade) — consistent design system for public & admin |
| Styling | Tailwind CSS 4 + shadcn/ui CSS variables (zinc neutral, slate accents) |
| Database | MySQL 8 via XAMPP (local dev) |
| Auth | Laravel Breeze (Blade stack) |
| PDF Export | barryvdh/laravel-dompdf |
| Maps | Leaflet.js + OpenStreetMap (free) |
| File Storage | Laravel Storage (local / S3-compatible) |
| Local Dev | XAMPP (Apache + MySQL + PHP) |
| Hosting | Shared hosting or VPS (production) |

---

## 8. API Endpoints (Internal)

| Method | URI | Purpose |
|--------|-----|---------|
| GET | `/` | Landing page with size input |
| POST | `/estimate/start` | Submit size, get matching house types |
| GET | `/estimate/{houseType}` | View floor plan + cost breakdown |
| POST | `/estimate/{houseType}/calculate` | Recalculate with custom params |
| GET | `/estimate/{houseType}/pdf` | Download PDF report |
| GET | `/contractors` | Find nearest contractors |
| GET | `/contractors/{contractor}` | Contractor profile |
| POST | `/contractors/register` | Contractor self-registration |
| — | `/admin/*` | Admin CRUD routes (resource controllers) |

---

## 9. Calculation Logic

### 9.1 Cost Estimation Formula

```
Total Cost = Σ (rate_per_sqft[category] × built_up_sqft) for each cost_category
           + overhead_percentage (admin-configurable, default 10%)
```

### 9.2 Material Quantity Formula

```
Material Qty = quantity_per_sqft[material][house_type] × built_up_sqft
Material Cost = Material Qty × price_per_unit[material][state]
```

### 9.3 Regional Rate Defaults (RM per sq ft — illustrative)

| Category | Kelantan | Terengganu | Pahang |
|----------|----------|------------|--------|
| Kerja Tanah | 8 – 12 | 8 – 12 | 10 – 15 |
| Struktur | 45 – 65 | 45 – 65 | 50 – 70 |
| Dinding & Plaster | 15 – 22 | 15 – 22 | 16 – 24 |
| Bumbung | 18 – 28 | 18 – 28 | 20 – 30 |
| Tingkap & Pintu | 8 – 12 | 8 – 12 | 8 – 14 |
| Elektrik | 8 – 12 | 8 – 12 | 8 – 12 |
| Paip & Sanitari | 6 – 10 | 6 – 10 | 6 – 10 |
| Kemasan | 20 – 35 | 20 – 35 | 22 – 38 |
| Lain-lain | 10 – 15 | 10 – 15 | 10 – 15 |
| **Total Range** | **~138 – 211** | **~138 – 211** | **~150 – 228** |

---

## 10. Non-Functional Requirements

| Requirement | Target |
|-------------|--------|
| Page load time | < 2 seconds |
| Mobile responsive | Yes (mobile-first) |
| Language | Bahasa Melayu (primary), English (secondary) |
| Browser support | Chrome, Safari, Firefox (latest 2 versions) |
| Accessibility | WCAG 2.1 AA |
| SEO | Meta tags, OG tags, sitemap |
| Uptime | 99.5% |

---

## 11. Milestones

| Phase | Scope | Duration |
|-------|-------|----------|
| **Phase 1 — MVP** | Size input → house types → floor plan → cost estimation | 4–6 weeks |
| **Phase 2 — Contractors** | Contractor directory, registration, WhatsApp integration | 2–3 weeks |
| **Phase 3 — Admin** | Full admin panel, price management, analytics dashboard | 2–3 weeks |
| **Phase 4 — Polish** | PDF export, map view, reviews, multi-language, SEO | 2–3 weeks |

---

## 12. Risks & Mitigations

| Risk | Impact | Mitigation |
|------|--------|-----------|
| Inaccurate cost data | Users lose trust | Source rates from local quantity surveyors; show "last updated" date; allow admin to update frequently. |
| Low contractor sign-up | Feature underused | Offer free listing; partner with local contractor associations (CIDB). |
| Complex floor plan management | Admin burden | Provide simple image upload; defer interactive floor plan editor to future phase. |
| Material price volatility | Estimates become stale | Schedule quarterly price reviews; display disclaimer. |

---

## 13. Success Metrics

- **Monthly active users** > 500 within 3 months of launch.
- **Estimates generated** > 1,000/month.
- **Contractor leads sent** > 100/month.
- **Average session duration** > 3 minutes.
- **User satisfaction** > 4.0/5.0 via feedback form.

---

## 14. Out of Scope (v1)

- Online payment / booking.
- 3D house visualisation.
- Loan/financing calculator (possible future add-on).
- Multi-storey commercial buildings.
- Auto-generated architectural drawings.

---

*This PRD serves as the source of truth for the Builder Cost Calculator project. All implementation decisions should reference this document.*
