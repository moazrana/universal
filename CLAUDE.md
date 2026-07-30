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
2. Catalog — categories/brands/products CRUD, storefront pages, search, chemical/lab fields, SEO structure
3. Cart & Checkout — cart, guest checkout, shipping calc, restricted-item gate, order creation
4. Payments — driver abstraction, one aggregator + COD, webhook verification, compliance queue
5. SEO/GEO + Performance — sitemap, structured data, llms.txt, caching, CDN, Lighthouse pass
6. Hardening & Launch — full §11 security checklist, 2FA, rate limiting, backups, monitoring
7. Post-launch — reviews, blog/knowledge content, courier API, Meilisearch upgrade

## Commands

- `php artisan serve` — local dev server
- `php artisan migrate` / `migrate:fresh --seed` — run migrations / rebuild + seed roles + admin user
- `php artisan test` — PHPUnit (Breeze auth/profile tests included; add feature tests per phase)
- `npm run dev` / `npm run build` — Vite asset dev/build
- DB: MySQL database `mtces`, app user `mtces_app` (not root) — credentials in local `.env` only
- Roles: `admin`, `manager`, `staff` (spatie/laravel-permission); gate routes with `role:admin|manager|staff` middleware, not ad hoc checks
- Seeded local admin: `admin@marshaltrading.test` (see `DatabaseSeeder`) — password set via `UserFactory` default (`password`), for local dev only
