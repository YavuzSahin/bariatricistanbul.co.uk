# Missing Images Report

**Generated:** 2026-06-26
**Project:** bariatricistanbul.co.uk
**Image root:** `cdn/assets/img/` → served as `<?= CDN_URL ?>/assets/img/...`

This report lists every image **referenced in code but missing on disk**. References were
collected from all `*.php`, `*.html`, `*.js`, `*.css` files and checked against the actual
files under `cdn/assets/img/` and `cdn/assets/vendor/`.

---

## Summary

| Category | Missing files | Priority |
|---|---|---|
| ~~Site-wide social/share image (`og-image.jpg`)~~ | ~~1~~ → ✅ created (temp cover) | 🔴 High |
| ~~Treatment hero images~~ | ~~4~~ → ✅ created (temp covers) | 🔴 High |
| ~~About section images~~ | ~~2~~ → ✅ created (temp covers) | 🟠 Medium |
| ~~Before & After gallery~~ | ~~up to 48~~ → ✅ 12 "coming soon" placeholders | 🟡 Low |
| **Total individual files** | **7 fixed + up to 48 gallery** | |

> **Update 2026-06-26:** the 4 treatment + 2 about images have been created as on-brand
> temporary cover graphics (correct paths & dimensions) — see
> [images-generation-brief.md](images-generation-brief.md) for status and AI prompts to
> replace them with real imagery. A temporary on-brand `og-image.jpg` (1200×630) has also been
> created. Only the before/after gallery remains outstanding.

**Missing directories** (none exist yet — must be created):
`cdn/assets/img/about/`, `cdn/assets/img/treatments/`, `cdn/assets/img/before-after/`

---

## 1. 🔴 `og-image.jpg` — affects EVERY page

Used as the Open Graph / Twitter share image **and** in the Schema.org JSON-LD `image`
field, so it is missing on the entire site.

- **Expected path:** `cdn/assets/img/og-image.jpg`
- **Referenced in:**
  - `includes/header.php:8` — `$page_og_image ??= CDN_URL . '/assets/img/og-image.jpg';`
  - `includes/header.php:81` — `"image": "<?= CDN_URL ?>/assets/img/og-image.jpg",`
- **Impact:** Broken/blank previews when the site is shared on Facebook, LinkedIn,
  WhatsApp, X, etc. Invalid Schema.org image. Recommended size: **1200 × 630 px**.

---

## 2. 🔴 Treatment hero images (4 missing)

| Expected file | Referenced in |
|---|---|
| `cdn/assets/img/treatments/gastric-sleeve.webp` | `pages/gastric-sleeve.php:70` |
| `cdn/assets/img/treatments/gastric-bypass.webp` | `pages/gastric-bypass.php:70` |
| `cdn/assets/img/treatments/metabolic-surgery.webp` | `pages/metabolic-surgery.php:69` |
| `cdn/assets/img/treatments/stomach-balloon.webp` | `pages/stomach-balloon.php:63` |

**Impact:** Broken hero image on each of the 4 main (⭐⭐⭐ / ⭐⭐) treatment landing pages.

---

## 3. 🟠 About section images (2 missing)

| Expected file | Referenced in |
|---|---|
| `cdn/assets/img/about/about-1.webp` | `index.php:200`, `pages/about.php:62` |
| `cdn/assets/img/about/about-2.webp` | `index.php:205`, `pages/about.php:67` |

**Impact:** Broken images in the About block on both the homepage and the About page.

---

## 4. 🟡 Before & After gallery (up to 48 missing)

- **Expected paths:** `cdn/assets/img/before-after/1.webp` … `cdn/assets/img/before-after/48.webp`
- **Referenced in:** `pages/before-after.php:51` (a `for` loop, `$i = 1 … 48`)
- **Status:** The `before-after/` directory **does not exist** — currently all 48 slots 404.
- **Note:** The page is intentionally tolerant. The source comment
  (`pages/before-after.php:14-17`) states *"We have 12 placeholder images locally; the
  parent has 63. We render up to 48 and gracefully skip slots without a file"* — but
  **none** of those 12 placeholders are actually present on disk. The lazy-loaded `<img>`
  tags simply 404 with no layout break, so this is low priority but the gallery is empty.

---

## Verified present (NOT missing)

For completeness, these referenced assets were checked and **do exist**:

- `logo.webp`, `logo-w.webp`, `logo.svg`, `logo-w.svg`
- `slider-img.webp`, `slider-img.jpg`
- `team/dr-atilla.webp`, `team/dr-hakan.webp`, `team/dr-ulvi.webp`, `team/dr-yunus.webp`
  (all 4 doctors in `includes/doctors.php` have their photo)
- `icon.svg`, `favicon.ico`
- `cdn/assets/vendor/intl-tel-input/img/flags.png` + `flags@2x.png`
  (the `url(../img/flags.png)` reference in `intlTelInput.min.css` resolves correctly)

### False positive ignored
- `team/slug-here.webp` — appears only inside a documentation comment in
  `includes/doctors.php:50` (a template example, `'photo' => null`). Not a real reference.

---

## Recommended actions

1. Create the three missing directories:
   `cdn/assets/img/about/`, `cdn/assets/img/treatments/`, `cdn/assets/img/before-after/`
2. Add `og-image.jpg` (1200×630) first — it has the widest impact (all pages + SEO/social).
3. Supply the 4 treatment `.webp` heroes and 2 about `.webp` images.
4. Populate the before-after gallery (`1.webp`…), or lower `$totalImages` in
   `pages/before-after.php:17` to the number of images you actually have.
