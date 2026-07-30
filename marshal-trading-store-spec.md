# Marshal Trading Corporation — E-Commerce Store
## Development Specification (for AI-assisted build)

**Version:** 1.0
**Stack:** Laravel 11 + Blade (server-rendered), MySQL, Redis
**Target market:** Pakistan (primary), lab/scientific B2B + B2C buyers
**Author intent:** This document is the single source of truth for an AI coding agent to build the system. Build in the phase order given in §14. Do not skip the security checklist (§11) or the SEO structural work (§9) — they are requirements, not optional polish.

---

## 1. Business Context

Marshal Trading Corporation is a scientific supplies company operating for ~40 years in Lahore, Pakistan. It sells **laboratory equipment** and **laboratory chemicals** to institutional buyers (universities, hospitals, research labs, QC labs, schools) and trade customers.

Two facts drive the whole design:

1. **Longevity = authority.** A 40-year track record is a genuine trust and E-E-A-T signal. Surface it everywhere (about page, footer, structured data `foundingDate`, product-page trust badges). This is your single biggest organic-ranking advantage over newer competitors and it costs nothing to use.
2. **Chemicals are not normal products.** They carry hazard, regulatory, and shipping constraints that ordinary e-commerce ignores. This is handled explicitly in §6.6 and must not be treated as an afterthought.

---

## 2. Goals & Honest Success Criteria

| Goal | What we can actually promise | What we cannot |
|---|---|---|
| Rank #1 on Google for our products in Pakistan | Build a technically flawless, fast, crawlable, richly-structured site that gives us the best possible *chance* — and beats most local scientific-supply competitors, who tend to have weak sites | A literal guarantee of position #1. Ranking depends on competition, backlinks, domain age/authority, and Google's algorithm — none of which a codebase alone controls |
| Be surfaced when people use AI search (ChatGPT, Gemini, Google AI Overviews, Perplexity) | Implement structured data, clean semantic HTML, `llms.txt`, and factual product content so AI engines can parse and cite us (this is "GEO" — Generative Engine Optimization) | Control over whether a given AI cites us on a given day |
| Fast site | Sub-1s server response, LCP < 2.5s, Lighthouse 90+ | — |
| Hack-proof | Follow OWASP Top 10 mitigations; Laravel's built-in protections; the §11 checklist | The word "unhackable" is never accurate for any system. The honest target is *hardened to industry standard so casual and automated attacks fail.* |

**Read the SEO reality in §9.0 before setting expectations with the business owner.**

---

## 3. Technology Stack

- **Framework:** Laravel 11 (LTS-track), PHP 8.3+
- **Templating:** Blade (server-side rendered — this is deliberate; SSR is best for SEO)
- **Interactivity:** Alpine.js + a little vanilla JS for cart/quantity widgets. **Avoid a heavy SPA** — it hurts SEO and speed for a catalog site. Optionally Livewire for the admin panel only.
- **CSS:** Tailwind CSS (purged/JIT for tiny output)
- **Database:** MySQL 8
- **Cache / queue / sessions:** Redis
- **Search:** MySQL FULLTEXT for launch; upgrade path to Meilisearch/Typesense (via Laravel Scout) when catalog grows
- **Images:** WebP/AVIF, responsive `srcset`, lazy-loaded; store originals, generate sizes on upload (Intervention Image)
- **Queue worker:** for emails, order notifications, sitemap regen
- **Admin auth:** Laravel Fortify or Breeze; role/permission via `spatie/laravel-permission`
- **Web server:** Nginx + PHP-FPM; HTTP/2 or HTTP/3; OpCache + JIT enabled

---

## 4. High-Level Architecture

```
                    ┌─────────────────────────────┐
   Customer ───────▶│  Public Storefront (Blade)  │
                    │  home / catalog / product   │
                    │  cart / checkout / search   │
                    └──────────────┬──────────────┘
                                   │
   Admin ──────────▶┌──────────────▼──────────────┐
                    │   Laravel Application Layer  │
                    │  Controllers · Services ·    │
                    │  Form Requests · Policies    │
                    └───┬──────────┬──────────┬────┘
                        │          │          │
                 ┌──────▼──┐  ┌────▼───┐  ┌───▼─────────┐
                 │ MySQL 8 │  │ Redis  │  │ Payment     │
                 │         │  │ cache/ │  │ Gateway     │
                 │         │  │ queue  │  │ (driver)    │
                 └─────────┘  └────────┘  └─────────────┘
```

Layering rules for the AI builder:
- Controllers stay thin. Business logic lives in **Service classes** (`app/Services`).
- All input validation goes through **Form Request** classes — never validate ad hoc in controllers.
- All DB access through **Eloquent models / query builder** with bindings — never string-concatenated SQL (see §11).
- Authorization through **Policies**, checked on every admin and account action.

---

## 5. Database Schema

Core tables (Laravel migration conventions; add `timestamps` and `softDeletes` where noted). This is the minimum — extend as needed.

### 5.1 Catalog

**categories**
- `id`, `parent_id` (nullable, self-ref for subcategories), `name`, `slug` (unique, indexed), `description` (text, for SEO), `meta_title`, `meta_description`, `image`, `is_active`, `sort_order`, timestamps
- Supports a tree: e.g. *Chemicals → Solvents → HPLC-grade*

**products**  *(softDeletes)*
- `id`, `category_id` (FK), `brand_id` (FK, nullable)
- `name`, `slug` (unique, indexed), `sku` (unique, indexed)
- `short_description`, `description` (long text / HTML)
- `price` (decimal 12,2), `sale_price` (nullable), `currency` default `PKR`
- `stock_quantity` (int), `stock_status` (enum: in_stock, out_of_stock, on_backorder, made_to_order)
- `manage_stock` (bool), `unit` (e.g. "500 mL", "each", "pack of 100")
- **Chemical/lab fields (nullable, see §6.6):** `cas_number`, `chemical_formula`, `purity_grade`, `hazard_class`, `is_restricted` (bool), `requires_end_use_declaration` (bool), `msds_file` (path)
- `weight_grams`, `length/width/height_mm` (for shipping calc)
- **SEO fields:** `meta_title`, `meta_description`, `canonical_url` (nullable)
- `is_active`, `is_featured`, `views_count`
- timestamps
- **FULLTEXT index** on (`name`, `short_description`, `description`, `sku`, `cas_number`)

**product_images**
- `id`, `product_id` (FK), `path`, `alt_text` (**required — SEO + accessibility**), `sort_order`, `is_primary`

**brands**
- `id`, `name`, `slug`, `logo`, `description`

**product_attributes** / **product_attribute_values** (optional EAV for specs like "Voltage", "Capacity") — or a simple JSON `specifications` column on `products` for launch simplicity.

### 5.2 Customers & Orders

**users** (Laravel default + `phone`, `company_name`, `institution_type`, `role`)

**addresses**
- `id`, `user_id` (nullable — guests allowed), `type` (billing/shipping), `line1`, `line2`, `city`, `province`, `postal_code`, `country` default `PK`, `phone`

**orders**  *(softDeletes)*
- `id`, `order_number` (unique, human-friendly e.g. `MTC-2026-00042`), `user_id` (nullable for guest)
- `status` (enum: pending, awaiting_payment, paid, processing, shipped, completed, cancelled, refunded, on_hold)
- `subtotal`, `shipping_cost`, `tax`, `discount`, `total` (all decimal)
- `currency`, `payment_method`, `payment_status` (enum: unpaid, paid, failed, refunded, cod_pending)
- `billing_address` (JSON snapshot), `shipping_address` (JSON snapshot)
- `customer_note`, `admin_note`, `placed_at`
- **`requires_compliance_review`** (bool — auto-set true if any line item `is_restricted`)

**order_items**
- `id`, `order_id` (FK), `product_id` (FK, nullable if product later deleted), `product_name` (snapshot), `sku` (snapshot), `unit_price`, `quantity`, `line_total`

**payments**
- `id`, `order_id` (FK), `gateway` (e.g. rapidgateway/paypro/manual), `gateway_txn_id`, `amount`, `status`, `raw_response` (JSON, for reconciliation/audit), `paid_at`

### 5.3 Support tables
- **coupons** (code, type percent/fixed, value, min_order, usage_limit, expires_at)
- **carts** / **cart_items** (for persistent carts; or session-based for guests)
- **settings** (key/value — store name, contact, shipping rules, tax rate)
- **audit_log** (admin actions — who changed what, when; important for security & the chemical-compliance trail)

---

## 6. Frontend — Public Storefront

All pages: server-rendered Blade, semantic HTML5 (`<header> <nav> <main> <article> <footer>`), one `<h1>` per page, mobile-first responsive, WCAG-AA accessible.

### 6.1 Home page (`/`)
- Hero: brand promise + "Serving Pakistan's labs since [year]" (the 40-year story — build trust immediately)
- Featured / bestseller product grid
- Category tiles (Equipment, Chemicals, Glassware, Consumables, etc.)
- Trust strip: years in business, brands carried, institutional clients served, "Genuine products / MSDS provided / Nationwide delivery"
- Brief "Why Marshal Trading" copy (real, factual — feeds both SEO and AI-search)
- Prominent search bar
- Footer: full contact (NAP — Name/Address/Phone, consistent everywhere for local SEO), category links, policies

### 6.2 Category / product listing (`/category/{slug}`, `/shop`)
- Breadcrumbs (with `BreadcrumbList` structured data)
- Filters: price range, brand, availability, purity grade (chemicals), hazard class; **server-side filtering** (query params, crawlable & shareable)
- Sort: relevance, price, newest, name
- Pagination: real `<a href>` links (`?page=2`) with `rel="next"/"prev"` — **not infinite scroll** (SEO)
- Product cards: image, name, price, unit, stock badge, quick "Add to cart"
- Category intro text block (150–300 words, keyword-rich, genuinely useful) at top or bottom — this is major SEO real estate

### 6.3 Product detail page (`/product/{slug}`)  ← **most important SEO page**
- `<h1>` = product name
- Image gallery (zoomable, WebP, descriptive `alt`)
- Price, unit, SKU, brand, availability
- **Chemicals also show:** CAS number, formula, purity/grade, hazard pictograms, "MSDS available on request / download" link, restricted-item notice if applicable
- Rich long description (unique, not copied from manufacturer — duplicate content kills rankings)
- Specifications table
- Quantity selector + Add to cart
- "Request a quote" option (B2B labs often buy this way)
- Related / same-category products
- Trust signals: authenticity, delivery info, return policy
- **`Product` + `Offer` structured data** (§9.3) — this is what wins rich results and AI citations

### 6.4 Search (`/search?q=`)
- FULLTEXT query across name, SKU, CAS number, description
- Handle typos gracefully; show "no results" with suggestions
- Search results page is `noindex` (thin content) but internal search must be excellent — lab buyers search by CAS number and exact SKU

### 6.5 Cart (`/cart`) & Checkout (`/checkout`)
- **Cart:** line items, quantity edit, remove, subtotal, coupon field, shipping estimate, "proceed to checkout"
- **Checkout (single page, minimal friction):**
  1. Contact (email/phone) — guest checkout allowed (do NOT force registration; it kills conversion)
  2. Shipping address (Pakistan cities/provinces)
  3. Shipping method + cost
  4. Payment method selection (§10)
  5. Order review + place order
- **Restricted-item gate:** if cart contains a `is_restricted` chemical, require an end-use / institutional declaration checkbox + capture institution details before allowing checkout, and flag the order `requires_compliance_review` (order goes `on_hold`, not auto-fulfilled).
- Order confirmation page + email (queued).
- CSRF token on every form (Laravel does this — never disable it).

### 6.6 Chemical & Lab-Specific Compliance (do not skip)
Selling chemicals online in Pakistan carries real responsibility. Build these in:
- **Restricted flag** per product; restricted items can't be silently bought — they trigger the declaration gate above and manual review.
- **MSDS/SDS** storage and download per chemical where available.
- **Hazard classification** display (GHS pictograms) for hazardous chemicals.
- **Quantity/shipping rules:** some chemicals can't ship by air/certain couriers; model this in shipping logic.
- **Audit trail** of who ordered restricted items (the `audit_log` + order flags) — protects the business.
- Add clear policy pages: Terms, Chemical Sale Policy, Shipping & Hazmat, Returns.

> Note to builder: this is compliance *scaffolding*, not legal advice. The business owner should confirm current SBP/customs/controlled-substance rules with a Pakistani legal/regulatory advisor. Build the flags and gates so the business *can* comply; don't hardcode assumptions about which chemicals are restricted — make it admin-configurable.

---

## 7. Admin Portal (`/admin`)

Separate authenticated area, role-gated (admin, manager, staff). Livewire optional here.

- **Dashboard:** today's orders, revenue, low-stock alerts, orders awaiting compliance review, pending COD confirmations
- **Products:** full CRUD, bulk import (CSV/Excel), image upload, stock management, the chemical fields, MSDS upload, SEO fields per product, activate/deactivate
- **Categories & brands:** CRUD, tree management, SEO fields
- **Orders:** list/filter/search, view detail, update status, print invoice/packing slip, refund, add admin notes, **compliance-review queue** for restricted items
- **Customers:** list, view order history, B2B/institution tagging
- **Coupons/discounts:** CRUD
- **Content/SEO:** edit meta for pages, manage homepage featured items, edit static pages
- **Settings:** store info, shipping rules, tax, payment gateway keys (encrypted at rest), contact/NAP
- **Reports:** sales, top products, stock, revenue by period (exportable)
- **Audit log viewer**

Admin security: 2FA for admin accounts, rate-limited login, session timeout, all actions logged, IP allowlist option.

---

## 8. Shipping

- Nationwide Pakistan couriers (TCS, Leopards, etc. — integrate later; start with flat/weight-based zones)
- Weight- and zone-based rates from product dimensions/weight
- COD availability per zone
- Hazmat/chemical shipping restrictions (some items courier-restricted — model per product)
- Free-shipping threshold (configurable)

---

## 9. SEO Strategy (a core requirement)

### 9.0 The honest framing — read this first
A perfect codebase is **necessary but not sufficient** to rank #1. Google ranking = (technical health) × (content quality) × (backlinks/authority) × (time). This spec nails the first two completely and gives the third a foundation. Being #1 in Pakistan for scientific supplies is very achievable over 3–9 months *if* the business also does the off-site work in §9.6. Promise the business owner "best-in-class SEO foundation + a real path to top rankings," not "guaranteed #1 on launch day." Under-promise here.

### 9.1 Technical SEO (build into the framework)
- **SSR Blade** — every page fully rendered in HTML (already the plan)
- **Clean URLs:** `/product/digital-ph-meter-hanna-hi2211`, `/category/analytical-balances` — slugs, no IDs, no query-string junk for main pages
- **XML sitemap** auto-generated & auto-updated (`spatie/laravel-sitemap`), submitted to Google Search Console; split product/category/page sitemaps
- **robots.txt** — allow crawl of catalog, disallow `/admin`, `/cart`, `/checkout`, `/search`
- **Canonical tags** on every page (self-referencing; handle filter/pagination canonicals correctly)
- **301 redirects** manager (for changed slugs — never 404 a product; redirect to category or replacement)
- **Pagination** with real links + `rel=next/prev`
- **HTTPS** everywhere, HSTS
- **Core Web Vitals green** (see §10 performance)
- **Mobile-first** (Google indexes mobile)
- **hreflang** if you add Urdu — `en-PK` / `ur-PK`
- **404 page** that's helpful (search + popular categories)

### 9.2 On-page SEO
- Unique `<title>` (≤60 chars) and `meta description` (≤155 chars) per page — editable in admin, sensible auto-defaults
- One `<h1>`, logical `<h2>/<h3>` hierarchy
- Descriptive image `alt` text (**required field** on upload)
- Internal linking: related products, category cross-links, breadcrumbs
- **Unique product descriptions** — never paste manufacturer copy verbatim (duplicate content is penalized). This is a content-team task; the CMS must make it easy.
- Category description blocks (150–300 words) targeting real search terms
- Target long-tail + local: "buy [product] in Pakistan", "[product] price in Lahore", CAS-number searches, "[brand] distributor Pakistan"

### 9.3 Structured Data (JSON-LD) — critical for both Google rich results AND AI search
Implement these schema.org types:
- **Organization / LocalBusiness** (sitewide): name, `foundingDate`, address, phone, `geo`, opening hours, logo, sameAs (social) — the 40-year `foundingDate` is a trust signal
- **Product** on every product page: name, image, description, sku, brand, **Offer** (price, priceCurrency PKR, availability, url), aggregateRating if you have reviews
- **BreadcrumbList** on category/product pages
- **WebSite** + **SearchAction** (sitelinks search box)
- **FAQPage** on pages with FAQs
Validate everything with Google's Rich Results Test.

### 9.4 AI / Generative-Engine Optimization (GEO) — the "AI searching for it" requirement
AI engines (ChatGPT, Gemini, Perplexity, Google AI Overviews) favor content that is **structured, factual, well-organized, and machine-parseable**:
- The JSON-LD above is the #1 lever — AI parsers read structured data.
- Clean semantic HTML (no content hidden behind JS).
- **`/llms.txt`** at the domain root — a markdown file describing the business, key categories, and pointers to important pages (an emerging convention AI crawlers use). Auto-generate and keep updated.
- Factual, self-contained product/category copy (AI extracts and cites clear facts — "Marshal Trading Corporation, a Lahore-based scientific supplier operating since [year], stocks X, Y, Z").
- A genuinely useful **FAQ / knowledge content** section (what is HPLC-grade solvent, how to choose an analytical balance, etc.) — this is exactly what AI answers pull from and cite.
- Don't block AI crawlers in robots.txt if visibility in AI search is the goal (decision for the owner — some sites block GPTBot; here you explicitly want AI visibility, so allow them).
- Keep NAP + business facts consistent across the site and any external listings so AI models converge on correct facts about you.

### 9.5 Local SEO
- Google Business Profile (owner task) with consistent NAP
- LocalBusiness schema
- Location keywords (Lahore, Pakistan) naturally in content
- Embed a map on Contact page

### 9.6 Off-site (owner/marketing tasks — flag these, they decide #1)
Tell the owner plainly: **the code gets you to the starting line; these get you to #1.**
- Quality backlinks (industry directories, supplier listings, university/institution links, PR)
- Google Business Profile + reviews
- Content marketing / blog (guides that earn links)
- Consistent citations across Pakistani business directories
- Patience — new/updated sites take months to mature in Google's eyes

---

## 10. Performance & Speed (a core requirement)

Targets: TTFB < 300ms, LCP < 2.5s, Lighthouse Performance ≥ 90, fully rendered catalog page < 1s on 4G.

- **Caching:** Redis for sessions/cache/queues; cache rendered category pages & product pages (with tag-based invalidation on product/price/stock change); cache the config/routes/views (`php artisan optimize`)
- **Database:** proper indexes (slug, sku, category_id, FULLTEXT); eager-load relations (kill N+1 with `with()`); paginate; avoid `SELECT *` on hot paths
- **OpCache + JIT** enabled in PHP-FPM
- **Images:** WebP/AVIF, responsive `srcset`, lazy-load, correct dimensions, CDN
- **Assets:** Tailwind purged, CSS/JS minified & bundled (Vite), critical CSS inline, defer non-critical JS, minimal JS overall (no SPA)
- **HTTP/2 or 3**, gzip/brotli compression, long cache headers on static assets
- **CDN** (Cloudflare) in front — caching, compression, DDoS protection, PK edge
- **Queue** heavy work (emails, sitemap regen, image processing) — never block the request
- **Database connection pooling** / persistent connections where appropriate

---

## 11. Security Hardening (a core requirement) — OWASP-aligned checklist

> "Unhackable" isn't a real state for any system. The realistic, correct goal: **hardened to industry standard so automated scanners and common attacks fail, and a determined attacker finds no easy win.** Ship every item below.

### SQL Injection — **fully preventable, non-negotiable**
- Use **Eloquent / query builder with parameter binding** for 100% of queries. Never concatenate user input into SQL.
- If a raw query is ever unavoidable, use **bound parameters** (`DB::select('... WHERE x = ?', [$x])`) — never string interpolation.
- Validate & type-cast all input (Form Requests).

### XSS
- Blade `{{ }}` auto-escapes — use it. Only use `{!! !!}` on content you've sanitized (e.g. HTML Purifier for admin-entered product descriptions).
- Set a **Content-Security-Policy** header.
- Sanitize rich-text/product descriptions server-side.

### CSRF
- Laravel CSRF tokens on **every** state-changing form/request. Never exclude routes unless it's a verified webhook (and verify those by signature — §10).

### Authentication & sessions
- Strong password hashing (bcrypt/argon2 — Laravel default)
- **Rate-limit login** + throttling; lockout on repeated failures
- **2FA for admin** accounts
- Secure, `HttpOnly`, `SameSite` session cookies; session regeneration on login; sensible timeout
- Never store plaintext secrets; gateway keys **encrypted at rest**

### Authorization
- **Policies** on every admin and account action (prevent IDOR — a user must never load another user's order by guessing an ID)
- Role/permission checks server-side (never trust the frontend)

### Transport & headers
- HTTPS only, HSTS, TLS 1.2+
- Security headers: `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, CSP, `Permissions-Policy`

### Input, files, uploads
- Validate everything (type, size, range) via Form Requests
- File uploads (MSDS, images): whitelist extensions & MIME, cap size, store outside webroot or on object storage, randomize filenames, never execute uploaded files
- Server-side validation always (client-side is UX only)

### Payments
- **Never store card data** — redirect/tokenize via the gateway (they're PCI-DSS; you shouldn't be in PCI scope)
- **Verify every payment webhook by signature/HMAC** before trusting it — the classic attack is a forged "payment success" callback. Confirm amount + order match server-side before marking paid.

### Infrastructure & ops
- Keep Laravel, PHP, packages patched (Dependabot/`composer audit`)
- `APP_DEBUG=false` in production (never leak stack traces)
- WAF + rate limiting at the edge (Cloudflare)
- DB user with least privilege; DB not exposed to public internet
- Regular automated backups (DB + uploads), tested restores
- Audit logging of admin actions (`audit_log`)
- Secrets in `.env` / secret manager, never in git; rotate keys
- Error monitoring (Sentry) + uptime monitoring

### Rate limiting / abuse
- Throttle API/search/checkout endpoints
- Bot protection on forms (honeypot + optional CAPTCHA on register/checkout)

---

## 12. Payment Integration

### 12.1 The reality (from current Pakistani market research)
You asked for: **card/Visa, JazzCash, NayaPay, EasyPaisa, SadaPay, and COD.**

No single provider gives all of these through one native API cleanly. The professional approach is **one aggregator/PSP that already bundles cards + wallets + EMIs behind a single integration**, plus you handle **COD** yourself. Integrating five separate SDKs individually would be slow, fragile, and hard to maintain.

Aggregators that (as of 2026) cover the full list you want — cards (Visa/Mastercard), JazzCash, EasyPaisa, **and** SadaPay + NayaPay — include **Rapid Gateway** and **PayPro**; **Safepay** and **PayFast** are also strong, well-documented options (card + major wallets). Note: **NayaPay and SadaPay are EMIs** — they're consumer wallet apps, not standard checkout-API providers, so they're best accepted *through an aggregator* that routes to them, rather than integrated directly. Confirm each provider's current supported methods, fees (MDR ~1.5–3.5%), and onboarding at integration time — these change.

> Merchant accounts: the business must apply for a merchant account with the chosen gateway (needs business/merchant bank account). Flag this to the owner early — it's a lead-time item, not a code item.

### 12.2 Build a payment-driver abstraction (do this — don't hardcode one gateway)
Define one interface; implement a driver per provider. Swapping/adding gateways then costs one class, not a rewrite.

```php
interface PaymentGateway
{
    // Create a payment session; return redirect URL or client token
    public function initiate(Order $order): PaymentInitiationResult;

    // Verify a gateway callback/webhook — MUST validate signature server-side
    public function verifyCallback(Request $request): PaymentVerificationResult;

    // Optional: refund
    public function refund(Payment $payment, float $amount): RefundResult;
}
```

Drivers to implement at launch:
- `AggregatorGateway` (one of Rapid Gateway / PayPro / Safepay / PayFast) — covers card + JazzCash + EasyPaisa + SadaPay + NayaPay via their hosted checkout
- `CashOnDeliveryGateway` — no external call; marks order `cod_pending`, confirms on delivery, respects per-zone COD availability and blocks COD for restricted chemicals if policy requires

Config: store gateway keys **encrypted** in settings/`.env`; select active gateway(s) in admin.

### 12.3 Payment flow (secure)
1. Customer picks method at checkout.
2. Server creates `order` (status `awaiting_payment`) + `payment` record.
3. For online: `initiate()` → redirect to gateway's hosted/tokenized checkout (**no card data touches your server**).
4. Gateway calls your webhook → `verifyCallback()` **verifies signature/HMAC**, confirms amount + order id match, then marks `paid`. Never trust an unverified callback.
5. For COD: order → `cod_pending` / `on_hold`; confirm on fulfillment.
6. Send confirmation email (queued). Reduce stock only on confirmed payment (or reservation logic to prevent oversell).

Idempotency: handle duplicate webhooks (a gateway may call twice) — use `gateway_txn_id` uniqueness so you never double-mark or double-ship.

---

## 13. Analytics & Monitoring
- Google Analytics 4 + Google Search Console (verify + submit sitemap)
- Google Tag Manager (flexible tagging)
- Server-side error monitoring (Sentry)
- Uptime monitoring
- Core Web Vitals tracking
- E-commerce event tracking (view_item, add_to_cart, begin_checkout, purchase)

---

## 14. Build Phases (recommended order)

**Phase 1 — Foundation**
Laravel setup, DB schema/migrations, auth (customer + admin roles), base Blade layout + Tailwind, security config (headers, CSRF, HTTPS), env/secrets.

**Phase 2 — Catalog**
Categories/brands/products CRUD in admin, product/category/home storefront pages, images, search (FULLTEXT), the chemical/lab fields + MSDS. **Bake in SEO structure (§9.1–9.3) from the start — retrofitting SEO is painful.**

**Phase 3 — Cart & Checkout**
Cart, guest checkout, addresses, shipping calc, restricted-item declaration gate, order creation, confirmation emails.

**Phase 4 — Payments**
Payment-driver abstraction, one aggregator + COD, webhook verification, order status flow, admin order management + compliance queue.

**Phase 5 — SEO/GEO + Performance**
Sitemap, structured data, llms.txt, meta management, redirects, caching, image optimization, CDN, Lighthouse pass, Search Console.

**Phase 6 — Hardening & Launch**
Full §11 checklist, 2FA, rate limiting, backups, monitoring, load test, security scan (OWASP ZAP), UAT, go live.

**Phase 7 — Post-launch**
Reviews/ratings, blog/knowledge content (for SEO+GEO), courier API integration, richer analytics, Meilisearch upgrade if catalog grows.

---

## 15. Key Reminders for the AI Builder
1. **Server-render everything** (Blade). No SPA for the storefront — it's the wrong tool for SEO here.
2. **SEO structure is a Phase-2 requirement, not a Phase-5 nice-to-have.**
3. **Every query uses bindings. Every form has CSRF. Every webhook is signature-verified.** No exceptions.
4. **Chemicals get the compliance gate** (§6.6). Restricted items never auto-fulfill.
5. **Never store card data.** Tokenize/redirect via the gateway.
6. **Be honest with the owner about SEO** (§9.0) and about "unhackable" (§11 intro). Set real expectations.
7. **40 years of history is the marketing and E-E-A-T centerpiece** — surface it everywhere.
