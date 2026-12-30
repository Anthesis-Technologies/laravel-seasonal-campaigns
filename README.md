# Laravel Seasonal Campaigns

[![Latest Version on Packagist](https://img.shields.io/packagist/v/anthesis/laravel-seasonal-campaigns.svg?style=flat-square)](https://packagist.org/packages/anthesis/laravel-seasonal-campaigns)
[![Total Downloads](https://img.shields.io/packagist/dt/anthesis/laravel-seasonal-campaigns.svg?style=flat-square)](https://packagist.org/packages/anthesis/laravel-seasonal-campaigns)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-10%20%7C%2011%20%7C%2012%20%7C%2013-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)
[![GitHub Stars](https://img.shields.io/github/stars/Anthesis-Technologies/laravel-seasonal-campaigns?style=social)](https://github.com/Anthesis-Technologies/laravel-seasonal-campaigns)

A reusable, Composer-installable Laravel package to manage **animated seasonal themes, holiday overlays, scheduled promo modals, and impression/click tracking** directly from your Admin Panel—with **zero code edits** per campaign.

> **Like this package?** Give it a **⭐ Star** at the top-right of this GitHub page to support the project and bookmark it!

---

## Key Features

- **Full Admin CRUD Panel (`/admin/seasonal-campaigns`):** Create, edit, schedule (`starts_at` / `ends_at`), prioritize, duplicate, toggle Active/Paused, and delete campaigns.
- **6 Built-In Theme Presets:** `christmas`, `valentines`, `mothers_day`, `easter`, `new_year`, and `custom`—with one-click preset defaults and optional custom image uploads.
- **Rich Visual Effects (Independently Toggleable):**
  - HTML5 `<canvas>` falling particles (`snow_crystals`, `snow_soft`, `hearts`, `petals`, `sparkles`, `confetti`)
  - Header/logo festive badges and swaying corner lights
  - Smooth Catmull-Rom 3D flyover + physics-based gift box drop + tossed items + confetti burst
  - Customizable promo modal with up to **6 offer cards**, click-to-copy **coupon code**, and separate Guest vs. Logged-in CTAs & notices
- **Smart Targeting & Frequency Capping:** Target route names (`home`), wildcard paths (`/products*`), or `*` (all pages), and control frequency (`once_per_session`, `once_per_day`, or `always`).
- **Accessibility & Performance:** Respects `prefers-reduced-motion: reduce`, caches active campaigns automatically (invalidated on save/delete), and uses vanilla JS/CSS with zero frontend dependencies.
- **Admin Live Preview & Analytics:** Preview unpublished campaigns with `?preview_campaign={id}` and track `impressions_count` & `clicks_count`.

---

## Requirements

- PHP `^8.2`
- Laravel `10.x`, `11.x`, `12.x`, or `13.x`
- Bootstrap 5-compatible admin layout (for the default admin views, or publish views to customize)

---

## Installation

### Option 1: From Packagist (Recommended)

```bash
composer require anthesis/laravel-seasonal-campaigns
```

### Option 2: Directly from GitHub (VCS Repository)

If you prefer installing directly from GitHub, add the repository to your `composer.json`:

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/Anthesis-Technologies/laravel-seasonal-campaigns.git"
    }
]
```

Then run:

```bash
composer require anthesis/laravel-seasonal-campaigns:^1.0
```

---

## Setup Guide

### Quick Install (Recommended)

```bash
php artisan seasonal-campaigns:install --seed
```

This publishes the config and assets, runs migrations, and optionally seeds the default Christmas campaign.

### Manual Setup

### 1. Run Database Migrations

```bash
php artisan migrate
```

This creates the `seasonal_campaigns` table.

### 2. Publish Assets, Config & Link Storage

```bash
php artisan vendor:publish --tag=seasonal-campaigns-assets
php artisan vendor:publish --tag=seasonal-campaigns-config
php artisan storage:link
```

- `seasonal-campaigns-assets` copies built-in seasonal artwork to `public/vendor/seasonal-campaigns/`.
- `seasonal-campaigns-config` creates `config/seasonal-campaigns.php`.
- `storage:link` ensures custom artwork uploaded in the Admin Panel is publicly accessible.

*(Optional)* To customize the admin or frontend Blade templates:

```bash
php artisan vendor:publish --tag=seasonal-campaigns-views
```

### 3. Widget Integration (Auto-Injected by Default)

By default, `auto_inject` is enabled in `config/seasonal-campaigns.php`, so the widget is automatically injected before `</body>` on frontend HTML responses.

If you prefer manual placement (or set `'auto_inject' => false`), add `@seasonalCampaign` once right before `</body>` in your main frontend layout:

```blade
    @seasonalCampaign
</body>
```

*(You can also use the Blade component syntax: `<x-seasonal-campaign />`.)*

### 4. Add the Link to Your Admin Sidebar

```blade
<a href="{{ route('admin.seasonal-campaigns.index') }}">
    Seasonal Campaigns
</a>
```

### 5. (Optional) Seed the Sample Christmas Campaign

```bash
php artisan db:seed --class="Anthesis\SeasonalCampaigns\Database\Seeders\ChristmasCampaignSeeder"
```

---

## Configuration (`config/seasonal-campaigns.php`)

Adjust these options to match your host Laravel application:

| Key | Default | Description |
| --- | --- | --- |
| `admin_prefix` | `'admin'` | URL prefix for admin campaign routes |
| `admin_dashboard_url` | `'/admin/dashboard'` | Breadcrumb Dashboard link in admin views |
| `admin_route_name_prefix` | `'admin.seasonal-campaigns.'` | Route name prefix for admin routes |
| `admin_middleware` | `['web', 'auth', 'admin']` | Middleware guarding admin CRUD routes (change `'admin'` to match your app's admin middleware) |
| `admin_layout` | `'layouts.app'` | Admin Blade layout extended by package views |
| `admin_content_section` | `'content'` | `@yield(...)` section name inside `admin_layout` |
| `public_prefix` | `'seasonal-campaigns'` | Prefix for the impression/click tracking endpoint |
| `cache_ttl_seconds` | `300` | Cache duration for active campaigns (auto-cleared on save/delete) |
| `default_header_selector` | `'#header'` | CSS selector where header corner decor attaches |
| `default_logo_selector` | `'#header .logo-header a'` | CSS selector where logo badge/Santa hat attaches |

---

## Usage & Targeting Guide

### Route & URL Targeting
In **Admin → Seasonal Campaigns → Create/Edit**, set **Target Routes or Paths** as a comma-separated list:
- `home, frontend.home` — runs only on the home route
- `/products*` — runs on `/products` and any subpath
- `*` — runs across the entire website

### Theme Presets
Selecting a preset and clicking **Apply Defaults** pre-fills matching colors, particle animations, and modal headings:
- `christmas` (`snow_crystals`)
- `valentines` (`hearts`)
- `mothers_day` (`petals`)
- `easter` (`petals`)
- `new_year` (`sparkles`)
- `custom` (`confetti`)

### Admin Live Preview
Click **Preview Animation** in the Admin Panel—or append `?preview_campaign={id}` to any storefront URL while logged in as an admin (`$user->isAdmin()` or `$user->role === 'admin'`). Preview mode bypasses frequency limits so you can test animations repeatedly.

---

## Support & Feedback

- **Issues / Feature Requests:** [Open an issue](https://github.com/Anthesis-Technologies/laravel-seasonal-campaigns/issues)
- **Like the package?** Click **⭐ Star** on [GitHub](https://github.com/Anthesis-Technologies/laravel-seasonal-campaigns) and use **👍** reactions on releases or issues!

## License

MIT — see [LICENSE](LICENSE).
