# CLAUDE.md — working on this codebase

Laravel 12 rebuild of dreamtripsireland.com. **The live site is the design spec**: don't redesign, reorder or add sections, and don't invent business facts, statistics or reviews. If something on the live site looks wrong, reproduce the layout, keep the fact configurable, and add it to `docs/reference/CONTENT_TO_CONFIRM.md`.

## Stack and constraints
- PHP 8.2+, Laravel 12, MySQL/MariaDB utf8mb4, Blade, Tailwind v4 (`@tailwindcss/vite`), Vite, Alpine.js 3 (collapse, focus, intersect).
- **Not allowed:** WordPress, Elementor, Filament, Livewire, React, Vue, Next.
- Server-rendered. JavaScript only enhances the page; every form also works as a plain POST.
- Never commit `.env`. Credentials live only in `.env` or the admin settings (reCAPTCHA keys, GTM). Never hard-code admin credentials: they are seeded from `ADMIN_SEED_EMAIL` / `ADMIN_SEED_PASSWORD`.

## Where things live
| Concern | Location |
|---|---|
| Routes | `routes/web.php` (public; catch-all `/{slug}/` last) and `routes/admin.php` |
| WordPress-style URLs | `App\Http\Middleware\TrailingSlash` (slashless GET → 301); build links with `u('/path')` |
| Page content | `pages` table, `content` JSON blocks; seeded from `database/seeders/content/*.json\|php` |
| Page templates | `resources/views/pages/{home,landing,style,info,text}.blade.php`, blocks in `resources/views/blocks/**` and `resources/views/home/*` |
| Packages | `packages` table plus categories, destinations, itinerary days, images and FAQs (`App\Models\Package`) |
| Settings | `settings` table via `setting('key')`; defaults in `config/site.php` |
| Forms | `<x-enquiry-form form="key">`, config in `config/forms.php`, request `App\Http\Requests\EnquiryRequest`, service `App\Services\EnquiryService` |
| Consent text | `config/site.php` → `consent_template` + `consent_version`; rendered by `App\Support\Consent` |
| Attribution | `App\Http\Middleware\CaptureAttribution` (cookies `dti_ft` / `dti_lt`, 30 days) |
| CRM | `App\Services\GoHighLevel`, job `App\Jobs\SyncEnquiryToGhl`, commands `ghl:setup`, `ghl:test` |
| Images | `public/images/wp/...` (original assets, WebP plus `-480w/-960w/-1600w`), uploads in `public/images/uploads/Y/m`; helpers `img_url()`, `bg_url()`, `bg_vars()`, `preload_bg()`, `<x-img>` |
| Admin | `App\Http\Controllers\Admin\*`, generic CRUD definitions in `config/admin.php`, views in `resources/views/admin`, components `x-admin.{button,field,icon}` |
| Admin roles | `App\Support\Roles` (admin / editor / sales by route-name prefix), middleware `AdminRole` |
| Page builder | `App\Support\PageSchema` infers each block type's fields from existing content across a template family; JS `resources/js/admin/page-builder.js`; revisions in `page_revisions` |
| Menus / Design / Quiz | `App\Support\Menus` (setting `menu_nav`), `App\Support\Design` (CSS-variable overrides), `QuizStep` / `QuizOption` models |
| Google Sheet | `App\Services\GoogleSheet`, job `SyncEnquiryToSheet`, command `sheets:sync` |
| CSS | `resources/css/app.css` (tokens in `@theme`) plus `resources/css/site/*.css`; admin uses `resources/css/admin.css` |
| QA tools | `docs/reference/tools/` (visual-compare, section-heights, content converters) |

## Conventions
- **Adding a section to a page** means adding a block type: a partial in the matching `blocks/` folder, content in the page JSON. The page builder in `/admin/pages` infers the fields from the example content, so the block needs no form code. Blocks with `hidden: true` are skipped on render. When the builder previews a template, it passes `$editing`, and each block is wrapped in `data-blk`.
- Block flags: `hide_mobile: true` hides a style-page block on phones (the reference does this per page).
- Modal forms render only while open (`<template x-if>` in `partials/modals.blade.php`); forms read their package context from `$store.modal` on init.
- `<main>` is an Alpine root, so `@click="$store.modal.open('quote', {id, name})"` works in any block.
- Prices come from the `packages` table. A page block may override the image, price or description for one card only when the reference page shows different values; flag it.
- Only `Testimonial::visible()` (requires `is_verified`) may be rendered.
- Keep measurements from the reference in CSS comments ("measured on live at 1440").

## Commands
```bash
php artisan test                         # feature tests (MySQL dreamtrips_test)
php artisan migrate:fresh --seed         # rebuild local data
php artisan db:seed --class=PageSeeder   # re-import page content JSON
php artisan ghl:setup | ghl:test         # CRM custom fields / connectivity
npm run dev | npm run build
```

## QA workflow
Compare against the live site at 1440, 1280, 768, 390 and 360, using `docs/reference/tools/visual-compare.js` and the height/heading comparison scripts. Fix real differences in the shared component rather than per page where possible. Record deliberate deviations in `CONTENT_TO_CONFIRM.md`.
