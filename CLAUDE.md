# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

Marshal Trading Corporation e-commerce store — a Laravel 11 + Blade, server-rendered catalog/checkout site for a 40-year-old Lahore, Pakistan scientific supplies company (lab equipment + lab chemicals, B2B/B2C). Full spec: `@marshal-trading-store-spec.md` — read it before making architectural decisions. Build in the phase order given in its §14; do not skip the security checklist (§11) or SEO structural work (§9).

## Stack (non-negotiable — see spec §3)

- Laravel 11, PHP 8.3+, Blade templates — **server-rendered, no SPA**. This is deliberate for SEO/speed; don't introduce a JS framework for the storefront.
- Alpine.js + vanilla JS only for cart/quantity widgets. Livewire is allowed for the admin panel only.
- Tailwind CSS (JIT/purged), Vite for asset bundling.
- MySQL 8, Redis (cache/queue/sessions).
- MySQL FULLTEXT search at launch (name, short_description, description, sku, cas_number) — Meilisearch/Scout is a later upgrade, not launch scope.
- Auth: Laravel Fortify or Breeze; roles/permissions via `spatie/laravel-permission`.

## Architecture rules (spec §4)

- Controllers stay thin — business logic lives in `app/Services`.
- All input validation goes through Form Request classes, never ad hoc in controllers.
- All DB access through Eloquent/query builder with bindings — never string-concatenated SQL.
- Authorization through Policies, checked on every admin and account action (prevents IDOR).

## Non-negotiables (spec §15 — no exceptions)

1. Every query uses parameter bindings.
2. Every state-changing form has CSRF protection (Laravel's default — never disable it).
3. Every payment webhook is verified by signature/HMAC before being trusted; confirm amount + order id match before marking paid.
4. Chemical products flagged `is_restricted` must go through the checkout declaration gate (spec §6.6) and get `requires_compliance_review` on the order — restricted items never auto-fulfill.
5. Never store card data — redirect/tokenize via the payment gateway.
6. SEO structure (clean slugs, structured data, meta fields) is built in Phase 2 alongside the catalog, not retrofitted later.
7. Payments go through the `PaymentGateway` driver interface (spec §12.2) — never hardcode a single gateway.

## SEO/GEO expectations

Be honest, not promotional: the codebase can deliver technical SEO + structured data + GEO (llms.txt, JSON-LD) that gives a real ranking chance, but cannot guarantee #1 rankings — that also depends on backlinks/authority/time (spec §9.0, §9.6). Don't overstate what a code change accomplishes in this area.

## Build phase order (spec §14)

1. **Foundation — done.** Laravel 11 scaffold, MySQL/Redis wired, full schema migrated, Breeze (customer auth) + spatie/laravel-permission (admin/manager/staff roles) installed, role-gated `/admin` route group, storefront (`x-storefront-layout`) and admin (`x-admin-layout`) base layouts, `SecurityHeaders` middleware (CSP/HSTS/etc.), HTTPS forced in production.
2. **Catalog — done.** Category/Brand/Product/ProductImage models + admin CRUD (chemical/lab fields, MSDS upload, required image alt text, spec key/value editor). Storefront: home, `/shop` + `/category/{slug}` (server-side filters/sort/pagination), `/product/{slug}`, `/search` (FULLTEXT + SKU/CAS fallback, noindex). SEO baked in: BreadcrumbList + Product/Offer JSON-LD, sitewide LocalBusiness/WebSite JSON-LD, per-page canonical/meta, `robots.txt` updated. Seeded with a realistic 10-product catalog.
3. Cart & Checkout — cart, guest checkout, shipping calc, restricted-item gate, order creation
4. Payments — driver abstraction, one aggregator + COD, webhook verification, compliance queue
5. SEO/GEO + Performance — sitemap, structured data, llms.txt, caching, CDN, Lighthouse pass
6. Hardening & Launch — full §11 security checklist, 2FA, rate limiting, backups, monitoring
7. Post-launch — reviews, blog/knowledge content, courier API, Meilisearch upgrade

## Commands

- `php artisan serve` — local dev server
- `php artisan migrate` / `migrate:fresh --seed` — run migrations / rebuild + seed roles + admin user + catalog
- `php artisan test` — PHPUnit. **Tests run against the separate `mtces_test` MySQL database** (see phpunit.xml) — do not repoint `DB_DATABASE`/comment that out, `RefreshDatabase` will wipe whatever database it points at (this already happened once to the dev `mtces` db before the isolation was added)
- `./vendor/bin/pint` — code style, run before committing
- `npm run dev` / `npm run build` — Vite asset dev/build. **Rebuild (`npm run build`) after adding new Tailwind classes to any Blade file** — Tailwind's JIT purges unused classes at build time, so classes added after the last build silently render unstyled
- DB: MySQL database `mtces`, app user `mtces_app` (not root) — credentials in local `.env` only
- Roles: `admin`, `manager`, `staff` (spatie/laravel-permission); gate routes with `role:admin|manager|staff` middleware, and controller actions with Policies (`$this->authorize(...)`), not ad hoc checks
- Seeded local admin: `admin@marshaltrading.test` / `password` (see `DatabaseSeeder`) — local dev only
- Product/Category/Brand slugs auto-generate from name if left blank (model `booted()` hooks) — don't duplicate that logic in controllers
- Placeholder footer/JSON-LD contact details (`+924200000000`, `info@marshaltrading.test`) are fake — swap for real NAP before this matters for local SEO
