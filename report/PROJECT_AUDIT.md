# PROJECT AUDIT — Bariatric Istanbul UK

**Site:** bariatricistanbul.co.uk · **Market:** United Kingdom · **Language:** English (UK)
**Repo root:** `/Applications/XAMPP/xamppfiles/htdocs/bariatricistanbul.co.uk`
**Audit date:** 2026-07-04 · **Audit type:** Read-only, whole-repository
**Audience:** Senior engineer taking over the project

> This document was produced by a static read of the codebase. No files other than this one were modified. Secret values are redacted throughout.
> Metrics at time of audit: **128 tracked files**, **~5,257 PHP LOC** (app code), 15 pages, 10 include modules, single 4,258-line CSS file, 3 JS files. The bulk of the repo (~94k lines in the initial commit) is vendored FontAwesome/AOS/intl-tel-input assets, not application code.

---

## ⚠️ Read This First — Two Committed Live Secrets

Before anything else, two real credentials are committed to git (present in `HEAD`, not just the working tree). Treat as an incident:

1. **Meta Conversions API access token** — `includes/config.php:44`, `define('META_CAPI_TOKEN', 'EAAP1…')`. A live, long-lived Graph API token (~210 chars). Anyone with repo access can send server-side events as this account. It is also passed in the URL query string (`?access_token=…`) to `graph.facebook.com`, so it can leak into proxy/server access logs.
2. **FTP deploy password** — `.claude/settings.local.json:34`, inside an allowed Bash command `FTP_PASS='…'` (user `coukbi`). Grants write access to the production host.

**Immediate actions:** rotate both credentials at source (Meta Events Manager + hosting control panel), move them to server env / untracked config, and purge them from git history (`git filter-repo` or BFG). Details in [§17 Potential Risks](#17-potential-risks).

`DB_USER` / `DB_PASS` in `config.php` are placeholders only (`'db_username'` / `'db_password'`) — no active DB, low risk. `META_PIXEL_ID` is public-by-nature.

---

## 1. Technology Stack

| Layer | Choice | Notes |
|---|---|---|
| **Language** | PHP 8.x, `declare(strict_types=1)` | CLAUDE.md targets **8.1+**; `.idea/php.xml` sets `php_language_level=8.0` — reconcile. |
| **Runtime model** | Pure PHP page controllers, no framework | Each page is a self-contained script that `require_once`s shared includes and renders HTML directly. |
| **Templating** | Raw PHP + HTML (no engine) | `includes/header.php` / `footer.php` wrap every page; escaping via `e()` helper. |
| **Database** | **None active** | PDO helper `db()` fully written but commented out in `config.php`; all dynamic data comes from an external CRM or static PHP arrays. |
| **Frontend CSS** | Hand-authored CSS3, custom-property design tokens, mobile-first | One monolithic `cdn/assets/css/main.css` (30 numbered sections), minified by a bespoke `minify-css.php`. |
| **Frontend JS** | Vanilla ES (IIFE, `'use strict'`), no framework/bundler | `main.js` + `components/analytics.js` + `components/cert-slider.js`. |
| **Vendored libs** | FontAwesome Pro (self-hosted), AOS (scroll animation), intl-tel-input (phone) | Hand-copied into `cdn/assets/vendor/` + `cdn/webfont/`; **no package manager** for them. |
| **Fonts** | Inter (loaded externally via Google Fonts `<link>` in header), FontAwesome (self-hosted) | ⚠️ Inter is **not** in `cdn/webfont/` — type system depends on an external load. |
| **Web server** | Apache + `mod_rewrite`, `mod_headers`, `mod_expires`, `mod_deflate` | Behavior is `.htaccess`-driven; not portable to nginx without translation. |
| **Hosting** | Described as cPanel/`public_html/`; actual deploy is **FTP/FTPS to a bare IP** (`143.110.164.128:21`, DigitalOcean-range) via IDE auto-upload. | See [§17](#17-potential-risks). |
| **External services** | Parent-brand CRM (`crm.bariatricistanbul.com`), Meta Graph/CAPI, Google Fonts, Google Maps embed, Trustpilot (link only) | |
| **Build/CI** | None | No CI, no test runner, no dependency manifest at repo root. IDE (PhpStorm) configured with PHPStan/Psalm/PHPCS run manually. |

---

## 2. Project Architecture

**Shape:** a classic "flat PHP site" — no MVC, no router class, no autoloader. Apache rewrites clean URLs onto per-page PHP scripts; each script is both controller and view.

**Request lifecycle (typical page, e.g. `/gastric-sleeve`):**
1. Apache `.htaccess` enforces HTTPS + `www`, then the catch-all rule rewrites `/(slug)` → `pages/(slug).php`.
2. The page script `require_once`s `includes/config.php` (constants, session, CSRF seed), `includes/functions.php` (helpers), and any data module it needs (`packages.php`, `doctors.php`).
3. It sets page-scoped SEO variables (`$page_title`, `$page_description`, `$page_canonical`, optional `$page_breadcrumbs`, `$page_og_image`, `$page_robots`, `$page_preload_image`).
4. `require`s `includes/header.php` → emits `<head>` (meta, canonical, hreflang, OG/Twitter, JSON-LD schema, CSS/font loads) + navigation.
5. Emits its own body markup (hero, sections, CTAs).
6. `require`s `includes/footer.php` → mobile action band, floating WhatsApp, footer, cookie-consent banner, deferred JS (incl. consent-gated analytics).

**Form/lead lifecycle:** `/submit-form` → `includes/form-handler.php` → rate-limit → CSRF → honeypot → validate → `crm_add_lead()` (CRM push) → `mail()` notification → append `logs/leads-YYYY-MM.jsonl` (durable safety net) → Meta CAPI `Lead` event (consent-gated) → PRG redirect or JSON response.

**Pricing lifecycle:** pages call `package_cheapest_for_surgery($id)` → `includes/packages.php` fetches live GBP pricing from the CRM, caches to `cache/packages-gbp.json` (1h TTL) with stale-cache fallback.

**Design principle observed throughout:** graceful degradation — if the CRM is unreachable, pricing sections simply don't render (or serve stale cache); if `mail()` fails, the lead is still captured in JSONL; analytics only loads after consent.

---

## 3. Directory Structure

```
/  (repo root — served directly; NOT public_html/ despite CLAUDE.md)
├── index.php                 Homepage controller + full markup + #consultation form
├── 404.php                   Themed 404 (real 404 status), canonical → home
├── .htaccess                 Routing, security headers, HTTPS/www, caching, gzip
├── robots.txt                Allow /, disallow /submit-form /team/ /includes/ /cache/ /logs/
├── sitemap.xml               13 URLs, hreflang en-gb, lastmod hardcoded 2026-05-13
├── favicon.ico, icon.svg
├── CLAUDE.md                 Project charter (partly stale — see §16)
├── README.md                 One-line stub
├── .gitignore
│
├── includes/                 Backend PHP (10 modules)
│   ├── config.php            Constants, ENV flag, session, CSRF seed, Meta config, (commented) PDO db()
│   ├── functions.php         e(), verify_csrf(), redirect(), is_active(), slugify()
│   ├── header.php            <head> + SEO + JSON-LD + nav
│   ├── footer.php            Footer + WhatsApp + cookie banner + deferred JS
│   ├── form-handler.php      /submit-form endpoint (lead pipeline)
│   ├── crm.php               CRM lead push (addLeads)
│   ├── meta-capi.php         Meta Conversions API (server-side Lead)
│   ├── packages.php          Live GBP pricing fetch + cache + helpers
│   └── doctors.php           Static doctor profiles (private /team pages)
│
├── pages/                    15 page controllers
│   ├── gastric-sleeve.php  gastric-bypass.php  metabolic-surgery.php  stomach-balloon.php
│   ├── packages.php  before-after.php  reviews.php  about.php  contact.php  doctor.php
│   ├── cookie-policy.php  privacy-policy.php  terms.php
│   └── blog/index.php        ("coming soon"; NO post.php — see §15)
│
├── cdn/                      Served from cdn.bariatricistanbul.co.uk (URLs omit /cdn/)
│   ├── .htaccess             Static-only (PHP exec disabled), CORS *, 1yr immutable cache
│   ├── assets/
│   │   ├── css/main.css      4,258-line monolith (+ main.min.css, minify-css.php)
│   │   ├── js/main.js        + components/analytics.js + components/cert-slider.js
│   │   ├── img/              WebP (team, surgeries, before-after 1–12, about, logo) + og-image.jpg
│   │   └── vendor/           aos/, intl-tel-input/
│   └── webfont/fontawesome/  FA Pro (6 families × 5 formats) — Inter NOT here
│
├── cache/                    packages-gbp.json (1h TTL, git-ignored) + .htaccess (deny all)
├── logs/                     leads-*.jsonl / contact-*.log at runtime + .htaccess (deny all)
├── report/                   images-missing.md, images-generation-brief.md, THIS FILE
├── .claude/                  settings.local.json (⚠ FTP pass), skills/frontend.md
└── .idea/                    PhpStorm config (deployment, php.xml, webServers — FTP target)
```

> **Structure drift:** CLAUDE.md documents a `public_html/` root and a `cdn/assets/css/components/` directory. Neither exists — files are served from repo root and all CSS is one file. New engineers following the docs will look in the wrong place.

---

## 4. Routing Structure

Routing is entirely Apache `.htaccess` (root + `cdn/`). There is no PHP router.

**Root `.htaccess`, in order:**
1. `Options -Indexes -MultiViews` — no listings, no content negotiation.
2. `ErrorDocument 404 /404.php`.
3. **HTTPS enforcement** — 301 to `https://`, *excluded* for `localhost`/`127.0.0.1`/`*.local`/`*.test` (dev-friendly).
4. **www enforcement** — only when host is exactly `bariatricistanbul.co.uk` → 301 to `www.` (subdomains like `cdn.` untouched).
5. **Logs lockdown** — `^logs(/|$)` → `403` (placed *before* passthrough because log files are real files that would otherwise be served — PII/GDPR).
6. **Form endpoint** — `^submit-form/?$ → includes/form-handler.php [L]`.
7. **Blog** — `^blog/?$ → pages/blog/index.php`; `^blog/(slug)/?$ → pages/blog/post.php?slug=$1` ⚠️ **`post.php` does not exist** (see §15).
8. **Doctor profiles** — `^team/(slug)/?$ → pages/doctor.php?slug=$1` (hidden/link-less/noindex).
9. **File/dir passthrough** — if `REQUEST_FILENAME` is `-f` or `-d`, stop rewriting (comment notes a prior bug where `!-d` alone let `/submit-form` fall through).
10. **Clean-URL catch-all** — `^(slug)/?$ → pages/$1.php [L]`.
11. **Security headers** (`mod_headers`): `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `X-XSS-Protection`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: geolocation=() microphone=() camera=()`, **HSTS** `max-age=31536000; includeSubDomains` (no `preload`). `.php`/`.html` → `Cache-Control: no-store` (keeps CSRF fresh).
12. **Include protection** — `FilesMatch ^(config|functions|header|footer)\.php$` → deny. ⚠️ `crm.php`, `packages.php`, `doctors.php`, `meta-capi.php` are **not** in this list (see §17).
13. **Caching** — images 1 month, CSS/JS 1 week (HTML omitted). **Gzip** on html/css/js/plain.

**`cdn/.htaccess`:** `Options -Indexes -MultiViews`; **PHP execution killed** (defense-in-depth); HTTPS force; CORS `Access-Control-Allow-Origin: *` + `Timing-Allow-Origin: *` on asset types; `Expires: access plus 1 year` + `immutable`; Gzip + Brotli.

**URL map:**

| URL | Resolves to | Notes |
|---|---|---|
| `/` | `index.php` | Homepage; holds `#consultation` form |
| `/gastric-sleeve` `/gastric-bypass` `/metabolic-surgery` `/stomach-balloon` | `pages/{slug}.php` | Treatment pages |
| `/packages` `/before-after` `/reviews` `/about` `/contact` | `pages/{slug}.php` | |
| `/cookie-policy` `/privacy-policy` `/terms` | `pages/{slug}.php` | Legal |
| `/submit-form` | `includes/form-handler.php` | POST only |
| `/team/{slug}` | `pages/doctor.php?slug=` | Private, noindex, link-less |
| `/blog` | `pages/blog/index.php` | "Coming soon" |
| `/blog/{slug}` | `pages/blog/post.php` | ⚠️ **broken — file missing** |
| (any miss) | `404.php` | Real 404 status |

---

## 5. Components

There is no component framework; "components" are (a) repeated HTML/CSS patterns and (b) numbered CSS sections. Reusable UI patterns:

- **Header / navigation** (`header.php`): logo, lean 4-item nav — Treatments (mega-dropdown), Packages (direct), About (mega-dropdown: About / Before&After / Reviews), Contact — plus desktop phone + "Free Consultation" CTA, mobile burger + drawer. `is_active()` adds `aria-current`. Skip-link for a11y. **Blog is NOT in nav** (only footer + sitemap).
- **Footer** (`footer.php`): 4-column grid, legal bar (© + company no.), legal links, global medical disclaimer, **cookie-consent banner** (`#cookie-banner`, Accept All / Reject Non-Essential).
- **WhatsApp float** — fixed bottom-right button, sitewide via footer. Plus **mobile sticky bottom band** (Instagram / WhatsApp / Consultation).
- **Hero variants** — `.treatment-hero` (2-col with price + stats), `.hero--page` (centered), `.error-page`.
- **CTA band** — `.cta-band` (label / h2 / p + primary + WhatsApp), repeated near-identically on almost every page.
- **FAQ accordion** — native `<details class="faq-item">` (sleeve/bypass/metabolic/balloon).
- **Card families** — `overview-highlight`, `benefit-card`, `candidacy-card`, `pricing-band__card`, `package-card`, `review-card`, `reviews-summary__card`, `cert-card`.
- **Breadcrumb** — `<nav class="breadcrumb">` mirrored by `$page_breadcrumbs` JSON-LD.
- **Timeline / steps** — `ol.timeline`, `ol.steps-list`.
- **Trust widgets** — hardcoded Trustpilot `★★★★★` "4.9 / 5" (no live widget/API).
- **Medical disclaimer block** — `.medical-disclaimer`, reused on treatment/before-after/doctor pages + global footer.
- **Buttons** — `btn btn--primary/--secondary/--whatsapp/--lg/--sm/--block`.
- **Certificate slider** — `cert-slider.js`, dependency-free carousel on doctor pages.
- **AOS scroll reveal** — `data-aos` attributes auto-injected by `main.js`.

CSS is organised as **30 numbered sections** in `main.css` (nav, hero, service card, form, trust bar, WhatsApp float, cookie banner, footer, reviews, CTA band, stat odometer, before/after, packages, treatment page, legal, about, 404, doctor/cert-slider…) rather than separate component files.

---

## 6. Shared Libraries

**`includes/functions.php`** (helper library, no side effects):
| Function | Signature | Purpose |
|---|---|---|
| `e` | `e(string): string` | XSS escape — `htmlspecialchars(ENT_QUOTES\|ENT_SUBSTITUTE,'UTF-8')`. Strict `string` typehint (throws on null). |
| `verify_csrf` | `(): bool` | Timing-safe `hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])`. |
| `redirect` | `(string,int=302): never` | `header('Location')` + exit. **No URL validation** (open-redirect risk if ever fed user input; currently only static callers). |
| `is_active` | `(string): string` | Emits `aria-current="page"` for the current path. |
| `slugify` | `(string): string` | Lowercase, strip, dash-collapse. (Intended for blog; not yet referenced.) |

**`includes/config.php`** — central bootstrap: `ENV` flag (manual `production`/`development` toggle), all site constants (SITE_URL, CDN_URL, PHONE, WHATSAPP_URL, EMAIL, company details, social URLs, Trustpilot), Meta tracking config, HTTPS-aware session cookie params (`httponly`, `samesite=Lax`, `secure` conditional, proxy-aware via `X-Forwarded-Proto`), CSRF seed (`random_bytes(32)`), and a commented-out PDO `db()` helper (ERRMODE_EXCEPTION, EMULATE_PREPARES=false — ready to activate).

**`includes/header.php` / `footer.php`** — the shared layout shell (see §5, §12, §13).

**Data modules:** `packages.php` (pricing, §10), `crm.php` (leads, §10), `meta-capi.php` (§13), `doctors.php` (static profiles).

---

## 7. State Management

**Server-side:**
- **PHP session** (`PHPSESSID`) — holds `csrf_token` (seeded in config, rotated single-use after each successful form submit) and `contact_flash` (PRG flash message for the form).
- **File-based state** — rate-limit window in `cache/rate-limit.json` (flock-guarded), pricing cache in `cache/packages-gbp.json`, lead records in `logs/leads-*.jsonl`.
- No database, no server session store beyond default files.

**Client-side:**
- **localStorage** — `bi_cookie_consent_v1 = {level:'all'|'essential', ts}` is the single persisted client state, read by both `main.js` and `analytics.js`.
- **CustomEvent bus** — a `cookieconsent` event decouples consent capture from tag loading (analytics.js listens; main.js re-fires on load for return visits).
- **DOM data-attributes** — `data-count` (counters), `data-aos*`, `data-cert-slider`, `data-iti`, plus ARIA state (`aria-expanded`, `aria-current`, `aria-invalid`).
- **Module-scope closures** — `savedScrollY`, `loaded`, `ticking`; no global app-state object. Globals only: `window.biTrackLead`, `dataLayer`, `gtag`, `fbq`, `AOS`, `intlTelInput`.
- **No first-party cookies set by JS** — consent lives in localStorage; cookies appear only from GA4/Pixel after consent.
- **CSRF sync** — the AJAX form reads the rotated token from the JSON response and writes it back into the hidden input + `<meta name="csrf-token">`.

---

## 8. API Endpoints

**Inbound (this app exposes):**
| Endpoint | Method | Handler | Purpose |
|---|---|---|---|
| `/submit-form` | POST | `includes/form-handler.php` | Lead capture. Dual-mode: JSON for XHR (`Accept: application/json` / `X-Requested-With`), else PRG 303 redirect with session flash. Returns 405/429/419/502 on method/rate/CSRF/mail failure. |

**Outbound (this app calls):**
| Target | Method | Client | Auth |
|---|---|---|---|
| `crm.bariatricistanbul.com/action/addLeads` | POST (urlencoded) | cURL, fallback `file_get_contents` | **None** (trusts `affiliateID='website'` + origin) |
| `crm.bariatricistanbul.com/ai_assistant/get_package?currency=GBP` | GET | `file_get_contents` | **None** |
| `graph.facebook.com/v21.0/{pixel}/events?access_token=…` | POST (JSON) | cURL only | Access token in query string |
| Google Fonts, `googletagmanager.com/gtag/js`, `connect.facebook.net/…/fbevents.js`, Google Maps embed | GET (client) | Browser `<link>`/`<script>`/iframe | n/a |

The two CRM endpoints have **no authentication** — anyone who discovers them can inject leads or scrape pricing (rate-limited only CRM-side).

---

## 9. Authentication

- **No end-user authentication.** There is no login, no user accounts, no admin panel (`admin/` from CLAUDE.md does not exist). The site is a public marketing/lead-gen brochure.
- **CSRF protection** is the only "auth-like" mechanism: strong `random_bytes(32)` token, timing-safe `hash_equals` verification, exposed to JS via `<meta name="csrf-token">`, rotated single-use after each successful submit. Present on the contact form (hidden input) and homepage consultation form.
- **Bot defence** — honeypot field `website` (silent-success deception) + IP rate limit (5 posts / 900s).
- **Outbound service auth** — Meta CAPI uses the committed access token; the CRM endpoints use `affiliateID='website'` with no key. No secrets manager / OAuth flow anywhere.

---

## 10. CRM Architecture

Two independent integrations against the **parent-brand CRM** (`crm.bariatricistanbul.com`):

**A) Lead push — `includes/crm.php`**
- Endpoint `POST …/action/addLeads` (urlencoded), `CRM_TIMEOUT=8s`, cURL with `file_get_contents` fallback. **No API key** — trust is `affiliateID='website'` + server-side IP geolocation.
- Fields sent: `name, email, phone, full_phone (E.164), gender (int), language='en', ip, affiliateID='website', surgery_id`. For `affiliateID='website'` the CRM geolocates the IP and forces `service=1` (Bariatric); country/city/age/weight are derived CRM-side and deliberately not sent.
- **Slug → surgery_id map** (`CRM_SURGERY_MAP`): `gastric-sleeve → 3`, `gastric-bypass → 32`, everything else → `0`. Partial: Mini Bypass (`4`) is unreachable from the form.
- **Response:** JSON; `status===1` → ok (+ optional `lead_id`); duplicate phone returns `status:2` ("already on system") surfaced as `ok:false` but explicitly not a real error (dedup is CRM-side, keyed on `full_phone`). Never throws — returns a struct; failures logged and non-fatal.

**B) Package pricing — `includes/packages.php` + `cache/packages-gbp.json`**
- Endpoint `GET …/ai_assistant/get_package?currency=GBP`, `file_get_contents`, 5s timeout, no auth.
- **3-tier fetch:** fresh cache (<1h AND response-ok) → network fetch + validate + write cache → **stale-cache fallback (any age)** on network failure → `null` if no cache and network down.
- **Legacy key map** (`PACKAGE_LEGACY_KEY_MAP`): CRM `surgery_id` → price-matrix column — `3 (Sleeve) → "1"`, `4 (Mini Bypass) → "2"`, `32 (Roux-en-Y) → "3"`.
- **Cache shape:** `{ok, data[], error, request_id, trace_id, bridge_source:"legacy_bridge"}`. `data` = 3 packages (id 12 "Safe Progress", 13 "Safe Start", 19 "Safe Complete"), each with `price/discount_price/deposit` matrices keyed `{1,2,3}`, plus EUR mirror, `rate: 0.8624`, and an HTML `content` feature list (sanitised via `package_safe_content()` strip_tags allowlist).
- **Helpers:** `package_list`, `package_discount_price/regular_price/deposit`, `package_from_price`, `package_cheapest_for_surgery`, `package_format` (`2500 → "£2,500"`), `package_safe_content`.

**Consumers:** homepage (`3/4/32`), sleeve (`3`), bypass (`32`), metabolic (`32`, "from" price only), packages page (full `3/4/32` matrix + `Product`/`Offer` schema).

**Map-drift risk:** three maps must stay in sync — `CRM_SURGERY_MAP` (crm.php), `PACKAGE_LEGACY_KEY_MAP` and `PACKAGE_SURGERY_LABELS` (packages.php) — with no shared constant.

---

## 11. WhatsApp Integration

WhatsApp is the primary conversion channel (per the CRO requirements), surfaced in multiple places, all pointing at **`+90 549 147 0247`** (`WHATSAPP_URL = https://wa.me/905491470247`):

- **Floating button** — fixed bottom-right (`.whatsapp-float`), sitewide via footer, `target="_blank" rel="noopener noreferrer"`, `aria-label`, pre-filled text ("…enquire about weight loss surgery").
- **Mobile sticky band** — bottom bar with a WhatsApp item (pre-filled message), alongside Instagram + Consultation.
- **Per-page CTAs** — treatment/packages/404/about pages include WhatsApp buttons in hero and CTA bands (`.btn--whatsapp`).
- **Footer contact column** — WhatsApp button + phone + email + address.
- **Styling** — uses the official WhatsApp green `#25D366` / `#1EB858` (a deliberate, commented exception to the brand palette) and an inline SVG icon token (`--icon-whatsapp`).

There is **no WhatsApp Business API / webhook** integration — these are `wa.me` deep links only. Note the displayed "phone" (`+90549…`) is the Turkish/WhatsApp number, not a UK `+44` line (CLAUDE.md lists a `+44` number — divergence).

---

## 12. SEO Implementation

**Strengths (consistent across pages):**
- Per-page unique `<title>` and `<meta name="description">`; single `<h1>` per page; `lang="en-GB"`.
- `<link rel="canonical">` self-referencing on every page; `hreflang="en-gb"` alternate (auto-derived from canonical).
- Open Graph (`website`, url/title/description/image, `og:locale=en_GB`) + Twitter `summary_large_image`.
- **Schema.org JSON-LD:** sitewide `MedicalClinic` (name, address N1 3FY GB, telephone, `medicalSpecialty`, `sameAs` socials) + conditional `BreadcrumbList`; per-page `MedicalProcedure` (treatment pages), `Product`+`Offer[]` (packages), `Organization`+`AggregateRating`+`Review[]` (reviews), `ContactPage` (contact), `Organization` with Companies House identifier (about).
- Real `404` status (not soft-200); per-page `robots` override hook; treatment images have descriptive `alt`.
- `robots.txt` + `sitemap.xml` (13 URLs, hreflang alternates on primary/treatment/conversion pages).

**Gaps / issues:**
- **`terms.php` title double-encodes** — `$page_title` pre-encodes `&amp;amp;`, then the header runs `htmlspecialchars` again → renders literal `Terms &amp;amp; Conditions`.
- **`MedicalClinic` JSON-LD is built by raw string interpolation** (not `json_encode`) — fragile; a constant containing `"` would emit invalid JSON. The `BreadcrumbList` block correctly uses `json_encode` — that pattern should be applied to all.
- **Reviews schema is self-serving** — first-party `AggregateRating`/`Review` on `Organization` (Google typically ignores/penalises this), and `ratingCount = count($reviews) = 8` contradicts the "hundreds / 4.9★" marketing copy.
- **404 sets canonical → home but no `noindex`** — technically indexable via header default.
- **Single global `og:image`** for all pages (no per-page social preview).
- **Sitemap `lastmod` hardcoded `2026-05-13`** everywhere (stale even though prices update live); legal pages listed without hreflang alternates.
- **Before/After alt text identical** across all 12 images.
- No `x-default` hreflang; blog "coming soon" thin page is indexable at priority 0.6.
- **Metabolic vs bypass** share the same `MedicalProcedure` basis (minor cannibalisation risk).

---

## 13. Analytics Implementation

**Consent-gated, client-side + server-side:**

- **Consent gate** — cookie banner (footer) writes `bi_cookie_consent_v1` to localStorage (`all` or `essential`) and fires a `cookieconsent` CustomEvent.
- **`components/analytics.js`** — hardcoded `GA4_ID='G-H8L4ZTRWF7'` and `PIXEL_ID='4148989822085327'`. Loads **GA4 gtag.js + Meta Pixel only after consent level `all`** (guarded by a `loaded` flag; re-checks on return visits). Exposes `window.biTrackLead(service, eventId)` → GA4 `generate_lead` + Meta Pixel `Lead` with matching `eventID`. No PII fires without consent.
- **Server-side Meta CAPI** — `includes/meta-capi.php` sends a single `Lead` event to `graph.facebook.com/v21.0/{pixel}/events` (`action_source: website`, 6s timeout, cURL-only). PII (email, first/last name, phone) SHA-256 hashed per Meta spec; `client_ip_address`, `client_user_agent`, `fbp`, `fbc` sent unhashed; `external_id` = hashed `lead_id ?? email`. Fires **only when `$consentLevel === 'all'`**, non-fatal, logged on failure.
- **Pixel ↔ CAPI dedup** — shared `event_id`: client generates `crypto.randomUUID()`, sends it with the form; server validates `/^[A-Za-z0-9._-]{8,64}$/` (regenerates if invalid) and reuses it for CAPI. Enables browser/server deduplication.
- No GTM; no inline analytics in the PHP (all deferred to `analytics.js`).

**⚠️ Compliance mismatch:** the **Cookie Policy page explicitly states the site uses no Facebook pixels / Google Ads / analytics cookies** — but GA4 + Meta Pixel + CAPI are all present (post-consent). This policy-vs-code contradiction is a UK GDPR/PECR risk (see §17). The Google Maps iframe on `/contact` also loads third-party Google content with no consent gating.

---

## 14. Performance Observations

**Good:**
- CDN subdomain (`cdn.bariatricistanbul.co.uk`) with **1-year immutable cache**, Gzip + Brotli, CORS, PHP execution disabled.
- Non-critical CSS (FontAwesome, AOS, intl-tel-input) loaded via `media="print" onload="this.media='all'"` with `<noscript>` fallback (CWV-friendly).
- Main CSS/JS cache-busted with `?v=filemtime()`; optional LCP hero preload (`$page_preload_image`, `fetchpriority="high"`).
- All photographic assets are **WebP** (with jpg fallbacks for OG/social); SVG logos.
- `prefers-reduced-motion` fully respected (global CSS kill-switch + JS guards in counters/AOS).
- IntersectionObserver for stat counters; rAF-throttled scroll handlers; passive listeners.
- CSS minified (`main.min.css`, ~22% reduction; relies on Brotli for the rest).

**Weaknesses / opportunities:**
- **JS is not minified or bundled** — `main.js` (19 KB), `analytics.js`, `cert-slider.js` shipped as source; multiple separate CSS/JS requests. No build step for JS.
- **Inter loaded externally** (Google Fonts) rather than self-hosted — a render/coupling dependency; if the external load fails the whole type system silently falls back to Segoe UI.
- **FontAwesome Pro full install** — all 6 families (brands/duotone/light/regular/solid + shims) × 5 formats present; site likely uses a small subset. Candidate for subsetting (each unused family is ~100 KB+ across formats).
- **1-year immutable cache with unhashed filenames** (`main.min.css`, `main.js`) — stale-asset risk on deploy; relies on the `?v=filemtime` query-string busting in the PHP includes.
- Homepage **pricing inconsistency:** meta description "from £2,499", hero copy hardcoded "from £2,000", and the pricing section's live CRM value can all disagree — a trust/accuracy risk on a medical commerce page.

---

## 15. Technical Debt

| # | Item | Where | Severity |
|---|---|---|---|
| 1 | **Broken blog post route** — `.htaccess` maps `/blog/{slug}` → `pages/blog/post.php`, but `post.php` does not exist. With `ENV=production` (errors suppressed) this yields a blank page, not the themed 404. | `.htaccess`, `pages/blog/` | 🟠 |
| 2 | **Homepage price inconsistency** — £2,499 (meta) vs £2,000 (hero, hardcoded) vs live CRM value. | `index.php` | 🟠 |
| 3 | **`terms.php` title double-encoding** — renders literal `&amp;amp;`. | `pages/terms.php` | 🟡 |
| 4 | **`MedicalClinic` JSON-LD via string interpolation** instead of `json_encode`. | `includes/header.php` | 🟡 |
| 5 | **Surgery-id map drift** — three maps (`CRM_SURGERY_MAP`, `PACKAGE_LEGACY_KEY_MAP`, `PACKAGE_SURGERY_LABELS`) hand-synced; Mini Bypass (4) unreachable from the form. | `crm.php`, `packages.php` | 🟡 |
| 6 | **`package_response_ok` vs stale-fallback mismatch** — fresh/network paths validate status+data, but stale fallback only checks non-empty `data` (a cached error-with-data could be served). No upper age bound on stale pricing. | `packages.php` | 🟡 |
| 7 | **Packages `usort` brittleness** — sorts by hardcoded title order `['Safe Start','Safe Progress','Safe Complete']`; unknown titles → undefined order. Featured = string-equality on `'Safe Progress'`. | `packages.php` | 🟡 |
| 8 | **Hardcoded trust metrics** — "4.9★", "5,000+", "12,000+" duplicated across pages, no live source. | multiple pages | 🟡 |
| 9 | **CSS monolith** — 4,258-line single file; promised `css/components/` never created. | `main.css` | 🟡 |
| 10 | **Redundant token** — `--brand-gray` (#A0A0A0) duplicates `--brand-gray-300`; code uses the latter, so the CLAUDE.md-canonical name is barely referenced. | `main.css` | 🟢 |
| 11 | **Alpha colours hand-copied as ~40 rgba literals** + brand hex inside SVG data-URIs — a token change won't propagate (violates "every colour traces to a brand token"). One true raw `#fff` literal at `.cert-card__icon`. | `main.css` | 🟢 |
| 12 | **Dead code** — `.hero__bg { display:none }` (legacy layer), disabled blog teaser (`index.php:577`). | css/index | 🟢 |
| 13 | **`redirect()` has no URL validation**, `e()` requires non-null `string` (brittle vs unset values). | `functions.php` | 🟢 |
| 14 | **Mixed HTTP clients** — crm.php has a cURL-less fallback; meta-capi.php (cURL-only) and packages.php (`file_get_contents`/`allow_url_fopen`) do not. Inconsistent environment assumptions. | includes | 🟢 |
| 15 | **`ENV` is a manual pre-deploy toggle** in tracked code (footgun). Turkish inline comments throughout. | `config.php` | 🟢 |
| 16 | **JS unminified / unbundled; Inter external; FA Pro unsubsetted.** | cdn | 🟢 (perf) |

---

## 16. Missing Documentation

- **`README.md` is a one-line stub** — no setup, deploy, or architecture notes. Onboarding relies entirely on CLAUDE.md.
- **CLAUDE.md is partly stale / drifted from reality:**
  - Documents a `public_html/` root — actual files are at repo root.
  - Documents `cdn/assets/css/components/` — never created (CSS is one file).
  - Config example lists `PHONE '+44 7491 068686'`, `WHATSAPP '+905491470247'`, `EMAIL info@bariatricistanbul.co.uk` — actual config uses a `+90` phone, `905491470247` WhatsApp, and `help@bariatricistanbul.com` (`.com`, not `.co.uk`).
  - Describes cPanel hosting — actual deploy is FTP/FTPS to a bare IP with IDE auto-upload.
  - Targets PHP 8.1+ while `.idea/php.xml` sets 8.0.
  - Does not mention `packages.php`, `meta-capi.php`, `META_*` constants, `CDN_URL`, `doctors.php`, or the `/team` and `/submit-form` routes.
- **No deploy runbook, no secrets-management doc, no changelog.**
- **Undocumented external dependency** — `.idea/php.xml` include paths reference `crm/vendor/composer` + `crm/vendor/izniburak/pdox` (a separate PDO-based `crm/` subproject) that is not in the tracked tree.
- **No dependency manifest** — FontAwesome/AOS/intl-tel-input are hand-vendored; no `composer.json` / `package.json` / lockfile at root.
- **No tests, no CI** — quality tooling (PHPStan/Psalm/PHPCS) is IDE-only, run manually.
- Good existing docs: `CLAUDE.md` (charter), `report/images-missing.md` + `images-generation-brief.md` (image status), `.claude/skills/frontend.md`.

---

## 17. Potential Risks

**🔴 Critical**
1. **Live Meta CAPI token committed** (`config.php:44`, in `HEAD`) — rotate in Meta Events Manager, move to server env, purge from history. Token is also in the URL query string → leaks into access logs.
2. **FTP deploy password committed** (`.claude/settings.local.json:34`) — rotate the hosting password, purge from history.
3. **`autoUpload="Always"` deploy** (`.idea/deployment.xml`) — every save auto-uploads to production over FTP with no review gate; would happily push a file containing a secret. Turn off; deploy via a reviewed step.

**🟠 High**
4. **Cookie Policy contradicts actual tracking** — policy denies pixels/ad cookies while GA4 + Meta Pixel + CAPI run post-consent. UK GDPR/PECR exposure; align the policy with reality (or remove the tracking).
5. **Include files not all HTTP-protected** — `.htaccess` denies only `config|functions|header|footer`; `crm.php`, `packages.php`, `doctors.php`, `meta-capi.php` are directly requestable (`/includes/…`). They only define functions (no auto-exec) and `robots.txt` disallows the path, but it's a defense-in-depth gap — widen the `FilesMatch` deny list.
6. **Unauthenticated CRM endpoints** — lead-injection and price-scraping possible by anyone who discovers `/action/addLeads` and `/ai_assistant/get_package`. Relies on obscurity.
7. **PII log gap** — `.gitignore` covers `*.log` but not `logs/*.jsonl`; the leads safety-net writes `.jsonl` with name/email/phone/IP. Add `logs/*.jsonl` (and a `cache/*.json` review) **before** any real leads file lands. Log dirs are `.htaccess`-protected — but that is Apache-only (inert on nginx).

**🟡 Medium**
8. **Rate limit trusts `REMOTE_ADDR`** — behind Cloudflare/proxy all users may share one IP (over-block) or an attacker could spoof forwarded headers if later trusted (under-block). No `X-Forwarded-For` handling.
9. **`mail()` is the only real-time lead notification** in production — fragile deliverability (SPF/DKIM); the code's own comment flags SMTP as the intended upgrade. A mail failure returns a user-facing 502 even though the lead is already saved (misleading UX, but the lead is safe in JSONL).
10. **No monitoring/alerting** — CRM/CAPI/mail failures go to `error_log` and JSONL flags only; nothing watches them.
11. **Stale-pricing exposure** — unbounded stale-cache fallback can serve weeks-old prices silently on a paid medical service.
12. **Doctor-page privacy relies solely on `noindex` + no inbound links** — pages are reachable by guessing the slug and carry a real self-canonical.
13. **PHP 8.0 vs 8.1 target mismatch** — align IDE, CLAUDE.md, and the deploy runtime to avoid version-specific surprises.

---

## 18. Opportunities

**Security / operations (do first)**
- Rotate both secrets, externalise all config to server env, make `config.php` read from `getenv()`, and scrub git history.
- Replace FTP auto-upload with a reviewed deploy (rsync/CI over SSH), disable `autoUpload=Always`.
- Add `logs/*.jsonl` to `.gitignore`; widen `.htaccess` include protection; add server-side monitoring on the JSONL `crm_ok`/`mail_ok` flags.

**Reliability**
- Introduce a single shared surgery-id map (constant/module) consumed by both `crm.php` and `packages.php` to end drift.
- Bound stale-cache age and surface a staleness indicator; harmonise `package_response_ok` across fresh and stale paths.
- Migrate lead notifications from `mail()` to authenticated SMTP; consider a lightweight queue/retry for CRM/CAPI failures.

**Correctness / trust**
- Fix the blog post route (add `post.php` or remove the rule + sitemap/nav entry).
- Make the homepage "from" price single-sourced from the CRM (kill the hardcoded £2,000/£2,499).
- Fix `terms.php` double-encoding; move all JSON-LD to `json_encode`; reconsider self-serving review schema.

**Performance**
- Add a JS build step (minify + bundle); self-host Inter beside FontAwesome; subset FontAwesome to used families; adopt hashed asset filenames for the 1-year immutable cache.

**Docs / DX**
- Rewrite `README.md` with setup/deploy/architecture; reconcile CLAUDE.md with reality (root path, CSS structure, contact details, hosting, PHP version); document or commit the `crm/` Composer dependency; add a dependency manifest and a minimal test/CI harness.

**Product (per CLAUDE.md roadmap)**
- Ship the blog (`slugify()` and routing are already scaffolded).
- Move reviews and trust metrics to a live source (Trustpilot widget/API) instead of hardcoded figures.
- Reach the Mini Bypass (surgery_id 4) tier from the lead form so it isn't a pricing-only orphan.

---

## Appendix — Key File Reference

| Concern | File(s) |
|---|---|
| Bootstrap / config / secrets | `includes/config.php` |
| Helpers (escape, CSRF, redirect) | `includes/functions.php` |
| Layout shell | `includes/header.php`, `includes/footer.php` |
| Lead pipeline | `includes/form-handler.php` → `includes/crm.php` + `includes/meta-capi.php` |
| Pricing | `includes/packages.php`, `cache/packages-gbp.json` |
| Doctor data | `includes/doctors.php` |
| Routing / security headers | `.htaccess`, `cdn/.htaccess` |
| Frontend | `cdn/assets/css/main.css`, `cdn/assets/js/main.js`, `.../components/analytics.js`, `.../components/cert-slider.js` |
| Deploy / IDE | `.idea/deployment.xml`, `.idea/webServers.xml`, `.idea/php.xml`, `.claude/settings.local.json` |
| Docs | `CLAUDE.md`, `README.md`, `report/*.md`, `.claude/skills/frontend.md` |
```
