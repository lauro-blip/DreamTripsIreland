# Dream Trips Ireland — website

A server-rendered rebuild of **dreamtripsireland.com** in Laravel 12. It reproduces the existing site's layout and design and adds a custom admin panel, a single enquiry pipeline (consent evidence, reCAPTCHA, attribution, GoHighLevel CRM sync) and SEO/performance fundamentals.

| | |
|---|---|
| Stack | Laravel 12 · PHP 8.2+ · MySQL/MariaDB (utf8mb4) · Blade · Tailwind CSS v4 · Vite · Alpine.js |
| Public site | `/`, landing and travel-style pages, `/package/<slug>/`, info pages, blog (`/<post-slug>/`) |
| Admin | `/admin` (separate `admin_users` table, Admin/Editor/Sales roles, login throttling, `noindex`). Includes a page builder with live preview and history, menus, design, quiz builder, trust & tracking, a Google Sheet log and a GoHighLevel screen |
| Forms | One shared component + `EnquiryService`; every lead lands in `enquiries` before anything else |
| CRM | GoHighLevel API v2 (queued, retried, never blocks a submission) |

## Quick start (local)

```bash
composer install
npm install
cp .env.example .env          # then edit DB_*, ADMIN_SEED_EMAIL, ADMIN_SEED_PASSWORD (12+ chars)
php artisan key:generate
php artisan migrate --seed
npm run build                 # or: npm run dev
php artisan serve             # http://localhost:8000  — admin at /admin
```

Windows/XAMPP step-by-step: [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md).

## Tests

```bash
php artisan test              # 59 feature tests, uses the MySQL database `dreamtrips_test` (see phpunit.xml)
```

Covers enquiry validation and consent evidence, reCAPTCHA fail-closed behaviour, honeypot, CSRF, rate limiting, GoHighLevel sync, admin authentication and throttling, every admin screen, CRUD, uploads, settings, all core public pages, SEO tags, sitemap, robots, GTM and attribution cookies.

## Documentation

| File | For |
|---|---|
| [CLAUDE.md](CLAUDE.md) | Developers / AI assistants: architecture, conventions, where things live |
| [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md) | Running locally on Windows with XAMPP |
| [docs/reference/DEPLOYMENT.md](docs/reference/DEPLOYMENT.md) | Going live on cPanel shared hosting or a VPS |
| [docs/reference/ADMIN_GUIDE.md](docs/reference/ADMIN_GUIDE.md) | Day-to-day use of `/admin` (non-technical) |
| [docs/reference/FORMS_AND_TRACKING.md](docs/reference/FORMS_AND_TRACKING.md) | Forms, consent, reCAPTCHA, attribution, GTM / dataLayer |
| [docs/reference/GHL_INTEGRATION.md](docs/reference/GHL_INTEGRATION.md) | GoHighLevel setup, fields, retries, troubleshooting |
| [docs/reference/SEO_CHECKLIST.md](docs/reference/SEO_CHECKLIST.md) | SEO implementation and launch checklist |
| [docs/reference/DESIGN_SYSTEM.md](docs/reference/DESIGN_SYSTEM.md) | Tokens, fonts, components, page templates |
| [docs/reference/CONTENT_TO_CONFIRM.md](docs/reference/CONTENT_TO_CONFIRM.md) | Business facts and copy the owner must confirm before launch |
| [docs/reference/IMAGE_CREDITS.md](docs/reference/IMAGE_CREDITS.md) | Where images and icons come from, licences |
| [docs/reference/DESIGN_AUDIT.md](docs/reference/DESIGN_AUDIT.md) | Original audit of the live site |

## Before going live

Read [CONTENT_TO_CONFIRM.md](docs/reference/CONTENT_TO_CONFIRM.md). At minimum, set:
- real reCAPTCHA v2 keys (with Google's test keys, production rejects every submission);
- the GoHighLevel token and location ID;
- the legal company name, GTM ID and notification email.
