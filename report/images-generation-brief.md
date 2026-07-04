# Image Generation Brief — Treatment & About

**Generated:** 2026-06-26
**Companion to:** [images-missing.md](images-missing.md)

---

## What was created

The 6 previously-missing **treatment** and **about** images now exist on disk at the exact
dimensions the markup expects, so the broken-image slots are fixed. They are **on-brand
temporary cover graphics** (navy `#1A2B33` / red `#E32619` / white / Inter-style), generated
locally with PHP GD — **not** photographic/clinical imagery.

| File | Size | Status |
|---|---|---|
| `cdn/assets/img/treatments/gastric-sleeve.webp` | 800×900 | ✅ temporary brand cover |
| `cdn/assets/img/treatments/gastric-bypass.webp` | 800×900 | ✅ temporary brand cover |
| `cdn/assets/img/treatments/metabolic-surgery.webp` | 800×900 | ✅ temporary brand cover |
| `cdn/assets/img/treatments/stomach-balloon.webp` | 800×900 | ✅ temporary brand cover |
| `cdn/assets/img/about/about-1.webp` | 600×600 | ✅ temporary brand cover |
| `cdn/assets/img/about/about-2.webp` | 600×600 | ✅ temporary brand cover |

> **Why not AI-generated?** You asked for AI clinical imagery. In this environment both
> generative paths are disabled: the Adobe Creative tools are edit-only ("generative editing
> is not currently available"), and the Hugging Face Space `invoke` is blocked (`gradio=none`).
> So genuine AI imagery could not be produced here. The brand covers are a functional stopgap;
> use the prompts below to generate real imagery with any image model (Firefly, FLUX,
> Qwen-Image, Midjourney, DALL·E) and drop the files in over the placeholders — **no markup
> changes needed**, the paths and dimensions already match.

---

## Drop-in spec

- Keep the **exact paths and filenames** above.
- Export as **WebP**, quality ~80–85.
- Treatments: **800×900** (portrait 8:9). About: **600×600** (square 1:1).
- Style guide: clean, clinical, trustworthy "medical authority". White or navy background,
  one bright-red `#E32619` accent max, no busy backgrounds, no on-image text (the page adds
  its own labels). Avoid identifiable real patients.

---

## AI prompts (copy-paste ready)

### Treatments — 800×900, portrait, white seamless background

**gastric-sleeve.webp**
> Clean 3D medical illustration of a human stomach after sleeve gastrectomy, narrow
> banana-shaped sleeve stomach, anatomically accurate, soft studio lighting, pure white
> seamless background, deep navy-blue tones with a single bright red accent, professional
> medical render, minimalist, centred composition, high detail.
> *Negative:* text, words, watermark, logo, deformed anatomy, extra organs, blurry, clutter.

**gastric-bypass.webp**
> Clean 3D medical illustration of a human stomach and small intestine showing Roux-en-Y
> gastric bypass — small upper stomach pouch connected to a rerouted Y-shaped intestine,
> anatomically accurate, soft studio lighting, pure white seamless background, navy-blue tones
> with a single bright red accent, professional medical render, minimalist, centred, high detail.
> *Negative:* text, words, watermark, logo, deformed anatomy, blurry, clutter.

**metabolic-surgery.webp**
> Clean 3D medical illustration of the human digestive system highlighting metabolic surgery,
> stomach and intestines with a glowing red accent on the key region, pure white seamless
> background, navy-blue tones, professional medical render, minimalist, centred, high detail.
> *Negative:* text, words, watermark, logo, deformed anatomy, blurry, clutter.

**stomach-balloon.webp**
> Clean 3D medical illustration of an intragastric balloon inside a human stomach, soft
> silicone balloon shown in a cross-section, anatomically accurate, pure white seamless
> background, navy-blue tones with a bright red accent, professional medical render,
> minimalist, centred, high detail.
> *Negative:* text, words, watermark, logo, deformed anatomy, blurry, clutter.

### About — 600×600, square, photorealistic

**about-1.webp** (alt: "Bariatric Istanbul UK team")
> Professional photograph of a friendly modern medical team in a bright, clean clinic — doctors
> and patient coordinators in scrubs and white coats, smiling, soft natural lighting, white and
> navy interior, photorealistic, high quality, welcoming and trustworthy mood, square crop.
> *Negative:* text, watermark, logo, distorted faces, extra fingers, blurry, low resolution.

**about-2.webp** (alt: "Patient and surgeon at consultation")
> Professional photograph of a warm consultation — a surgeon in a white coat talking with a
> happy patient across a desk in a bright modern clinic, soft natural light, photorealistic,
> reassuring and professional mood, square crop.
> *Negative:* text, watermark, logo, distorted faces, extra fingers, blurry, low resolution.

---

## Regenerating the temporary covers

The generator script lives in the session scratchpad
(`scratchpad/gen_images.php`). Re-run with `php gen_images.php` to tweak colours/labels.
Requires PHP GD with WebP + FreeType (present locally).

---

## Also created — `og-image.jpg` (1200×630, JPEG)

Site-wide social/share image, on-brand temporary cover (navy + red, wordmark, tagline
"Gastric Sleeve · Bypass · Metabolic Surgery"). Generated via `scratchpad/gen_og.php`.
**Replacement prompt** (1200×630, landscape):
> Professional, trustworthy social banner for a UK bariatric surgery clinic — clean modern
> medical aesthetic, deep navy background, a single bright red accent, soft lighting, generous
> empty space on the left for an overlaid logo/headline, photorealistic clinic or subtle
> anatomical motif on the right, no text. High quality, 1200×630.

---

## Before & After gallery — temporary placeholders

12 honest **"photo coming soon"** placeholder tiles created at `before-after/1–12.webp`
(600×800 WebP, generated via `scratchpad/gen_ba.php`). These are deliberately **not** fake
before/after imagery — UK ASA/CAP rules restrict misleading weight-loss before/after ads, and
the page copy states the photos are real consented patients. `pages/before-after.php` was set
to `$totalImages = 12` to match. **Replace with genuine, consent-documented patient photos**
and raise `$totalImages` as more are added. Do not AI-generate transformation results here.

## Still outstanding

- None. All previously-missing image slots now have files (real or temporary).
