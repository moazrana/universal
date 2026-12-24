# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

Universal Scientific Supply Company ("Laboratory & Clinical Supplies") e-commerce store — a Laravel 11 + Blade, server-rendered catalog/checkout site for a Lahore, Pakistan scientific supplies company (lab equipment + lab chemicals, B2B/B2C). This branch is a rebranded copy of the Marshal Trading Corporation (mtradeco.com) store, which lives on `main`; never merge this branch into `main`. Full spec: `@marshal-trading-store-spec.md` — read it before making architectural decisions. Build in the phase order given in its §14; do not skip the security checklist (§11) or SEO structural work (§9).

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
2. **Catalog — done.** Category/Brand/Product/ProductImage models + admin CRUD (chemical/lab fields, MSDS upload, required image alt text, spec key/value editor). Storefront: home, `/shop` + `/category/{slug}` (server-side filters/sort/pagination), `/product/{slug}`, `/search` (FULLTEXT + SKU/CAS fallback, noindex). SEO baked in: BreadcrumbList + Product/Offer JSON-LD, sitewide LocalBusiness/WebSite JSON-LD, per-page canonical/meta, `robots.txt` updated. Seeded with a realistic 10-product catalog. **Product variations — done** (added post-launch-plan): a product can define its own attributes (e.g. Size, Color) inline on its edit form — same key/value-row UX as the spec editor, not a shared cross-product attribute library — then generate a priced/stocked `ProductVariation` row (own SKU/price/sale price/stock) per attribute combination via `ProductVariationService::sync()`. Storefront product page renders an Alpine attribute picker that resolves the matching variation client-side (price/stock/SKU) and disables Add to Cart until a valid, in-stock combination is chosen; `Product::priceRange()` drives the "From PKR X" display on cards/listings for variable products. Cart lines and `order_items` carry `product_variation_id` + a `variation_label` snapshot (survives the variation later being edited/deleted) — `CartService`/`OrderService` check and decrement the *variation's* stock, not the base product's, whenever one is selected.
3. **Cart & Checkout — done.** Cart (Alpine quantity widgets), guest + customer checkout, address snapshot, weight/zone shipping calc (`config/shipping.php`), COD order creation, queued confirmation emails. Restricted-item declaration gate from spec §6.6 was **intentionally skipped on this build** — no restricted chemicals are listed in this catalog. `Order.requires_compliance_review` and the `is_restricted` product flag still exist in the schema if that changes later; the gate itself isn't wired up.
4. **Payments — done.** `PaymentGateway` driver interface (`app/Services/Payments`) with `CashOnDeliveryGateway` and `SafepayGateway` (official `getsafepay/safepay-php` SDK). Signed-webhook confirmation (HMAC-SHA512, amount+order match, idempotent) at `POST /webhooks/safepay`. Admin order management (`/admin/orders`) with status/payment updates, printable invoices, dashboard stats. Admin-only (`role:admin`) payment settings screen at `/admin/settings/payments` — DB-stored (`Setting` model, `value` cast `encrypted`) takes priority over `.env`, so gateway keys can be rotated without a deploy. Safepay's exact webhook payload field names (`order_id`/`amount`/`tracker`/`state`) are Safepay's documented convention but weren't confirmed against a live sandbox delivery — verify before go-live.
5. **SEO/GEO + Performance — done.** `/sitemap.xml` (+ product/category/page child sitemaps, `spatie/laravel-sitemap`, cached 1h), `/llms.txt` (dynamic, cached), `/faq` (genuine lab-supply Q&A with `FAQPage` JSON-LD), `LocalBusiness` JSON-LD now includes `geo`/`openingHoursSpecification`/`logo` (still placeholder NAP — see below), custom `errors/404.blade.php` (search + popular categories), admin-managed 301/302 redirects (`/admin/redirects`, `Redirect` model, wired via `Route::fallback` **and** `->missing()` on the `{product:slug}`/`{category:slug}` routes — implicit route-model-binding failures don't reach `Route::fallback`, they need `->missing()` or they 404 before the redirect check ever runs). `/shop` and `/category/{slug}` now pass an explicit `:canonical` that strips filter/sort params but keeps `page`. Redis-backed cache with tag invalidation (`Cache::tags(['products','categories'])`) on home/shop-facets/product-related queries, busted via `saved`/`deleted` hooks on `Product`/`Category`/`Brand`. Full WebP/AVIF image pipeline and CDN setup are **not done** — flagged as gaps, not silently skipped.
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
- Seeded local admin: `admin@universalscientific.test` / `password` (see `DatabaseSeeder`) — local dev only
- Orders and contact messages use a random ULID `public_id` in URLs (`App\Models\Concerns\HasPublicId`), not the numeric id; old numeric links still resolve. Products/categories/brands route by slug.
- Product/Category/Brand slugs auto-generate from name if left blank (model `booted()` hooks) — don't duplicate that logic in controllers
- Shop NAP (First Floor, Heera Centre, Abkari Road, Anarkali, Lahore; phone 042-37360606; WhatsApp 0331 4815098; public email sales@universalscienceco.com; order alerts still go to universalhr2@gmail.com), tagline and order-number prefix (`USS`) live in `config/business.php` and feed the header/footer, contact form, invoice, `Store` JSON-LD, product Offer seller data, policy pages and `/llms.txt` via `App\Support\StructuredData`. Founding year, opening hours and map pin/coordinates are unknown and default to empty, which hides them. An empty WhatsApp number hides every WhatsApp button. `BUSINESS_*` env vars override; empty values are omitted, never guessed. Logo: `public/images/logo-*.svg`, `<x-brand-icon>` (globe) and `<x-brand-mark>` (globe + UNIVERSAL), redrawn from the letterhead.
- `CACHE_STORE`/`SESSION_DRIVER`/`QUEUE_CONNECTION` must be `redis`, not `database` — cache-tag invalidation (`Cache::tags(...)->flush()` on Product/Category/Brand save) requires a taggable store, which the database driver doesn't support. `.env.example` and the working `.env` are both already set to `redis`; don't switch back to `database` without ripping out the tag-based caching too.
- Payment gateway config resolves DB (`Setting` model, set via `/admin/settings/payments`) over `.env`/`config()` — if Safepay checkout behaves unexpectedly, check the admin settings screen before assuming `.env` is wrong.
- `php artisan test` covers the full storefront + admin flow now (cart, checkout, webhooks, admin CRUD, SEO/sitemap/redirects/caching, product variations, bulk import) — 95 tests. Keep it green before committing.
- Bulk product import: `/admin/products/import` takes a JSON list of products (same fields as the product form, plus `category` by name, `specifications` as an object, optional `image_url`/`image_alt`). `ProductImportService` skips existing SKUs (never updates, except it attaches the row's `image_url` to an existing product that has no images — used to back-fill photos by re-importing), creates missing categories under "Laboratory Equipment", and downloads `image_url` server-side (https, public hosts only, each redirect re-checked, JPG/PNG/WebP ≤ 4 MB).
- Order emails (customer `OrderConfirmationMail` + shop-owner `NewOrderAdminMail` to `config('mail.order_notification_address')` / `ORDER_NOTIFICATION_EMAIL`) are sent **synchronously** after the order commits, not queued: prod is Hostinger shared hosting with no queue worker, so queued mail never left the `jobs` table. Mail failures are logged and never break checkout. Prod still needs real `MAIL_*` SMTP settings in its `.env` (default `MAIL_MAILER=log` sends nothing).
