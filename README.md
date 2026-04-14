# Builder Cost Calculator — Pantai Timur, Malaysia

A web-based building cost calculator tailored for residential construction in the **Pantai Timur** region (Kelantan, Terengganu, Pahang). Users input their land/building size, select a house type, view floor plans, and receive a detailed cost & material estimation. The system also helps users find the nearest licensed contractor.

## Features

- **Building Size Input** — Enter lot dimensions or select from preset built-up areas (800–2,500 sq ft), with unit toggle (sq ft ↔ sq m) and 1–2 floor selection.
- **House Type Selection** — Browse a gallery of house types: Rumah Banglo, Rumah Teres, Rumah Berkembar, Rumah Kampung Moden, Rumah Kontena, and more.
- **Floor Plan Viewer** — View 2D floor plans with room labels (bilik tidur, dapur, ruang tamu, bilik air, etc.).
- **Cost & Material Estimation** — Detailed breakdown by category (kerja tanah, struktur, bumbung, elektrik, paip, kemasan, etc.) with region-specific rates.
- **Material Quantity Estimation** — Calculates quantities for cement, sand, aggregate, steel, bricks, roofing, tiles, paint, timber, PVC pipes, and electrical wire.
- **Find Nearest Contractor** — Search by postcode/location, sorted by distance, with WhatsApp contact integration.
- **PDF Export** — Download cost estimation reports as PDF.
- **Admin Panel** — Manage house types, floor plans, material prices, cost rates, and contractor approvals.
- **Bilingual Support** — English and Bahasa Melayu (ms).

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 13 (PHP 8.4+) |
| Frontend | Blade + Livewire 3 |
| UI Components | shadcn/ui (via shadcn-blade) + Tailwind CSS 4 |
| Database | MySQL 8 |
| Auth | Laravel Breeze |
| PDF Export | barryvdh/laravel-dompdf |
| Maps | Leaflet.js + OpenStreetMap |

## Prerequisites

- PHP 8.4+
- Composer
- Node.js & npm
- MySQL 8

## Installation

```bash
git clone <repo-url> builder-cost-calculator
cd builder-cost-calculator

composer install
npm install

cp .env.example .env
php artisan key:generate

# Configure database in .env, then:
php artisan migrate --seed

npm run build
php artisan serve
```

## User Roles

| Role | Description |
|------|-------------|
| **Homeowner** | Enter building specs, view estimates, find contractors |
| **Contractor** | Register profile, receive leads via WhatsApp |
| **Admin** | Manage house types, prices, rates, contractors, and view analytics |

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
