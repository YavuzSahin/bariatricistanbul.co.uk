# PRODUCT AUDIT — Bariatric Istanbul UK

**Lens:** Conversion only. Code quality deliberately ignored.
**Reviewed as:** a UK patient · a Google Ads specialist · a CRO consultant · a UX researcher · a medical-marketing strategist.
**Site:** bariatricistanbul.co.uk · **Market:** UK · **Product:** bariatric surgery in Istanbul (£2,000+ elective, high-consideration, high-anxiety purchase)
**Audit date:** 2026-07-04 · **Method:** read-only review of the actual on-page copy, offers, proof and forms of all 15 public pages.

> **The one-sentence verdict:** This site has an unusually strong *corporate-trust* layer (real UK company, contracts, refunds, aftercare, honest legal copy) wrapped around a *conversion engine with three holes big enough to lose most of the traffic you pay for* — no lead form on any money page, no real proof (placeholder before/afters, hidden surgeons, unverifiable reviews), and contradictory pricing/claims that a cautious buyer will catch. Fixing those three things is worth more than anything else you could do.

---

## How to Read This Document

- **[§1 Scorecard](#1-conversion-scorecard)** — every page scored 0–100 with the single biggest reason for the score.
- **[§2 The Five Reviewers](#2-the-five-reviewers)** — the same site through five professional lenses.
- **[§3 Why Users Don't Convert](#3-why-users-dont-convert--ranked-by-lost-revenue)** — the drop-off reasons ranked by business impact.
- **[§4 Page-by-Page](#4-page-by-page-conversion-notes)** — detailed conversion notes per page.
- **[§5 Priority Roadmap](#5-priority-roadmap-business-impact-first)** — what to fix, in order, by ROI not by effort.

Scoring rubric (weighted for a high-anxiety medical purchase): **Offer clarity 15 · Proof/credibility 30 · CTA & path-to-convert 20 · Objection handling 15 · Price transparency 10 · Friction/leaks 10.** Proof is weighted heaviest because for surgery-abroad, trust *is* the conversion.

---

## 1. Conversion Scorecard

| # | Page | Score | Grade | Single biggest conversion problem |
|---|---|---|---|---|
| 1 | **Homepage** (`/`) | **62** | C+ | Strong proof density undermined by 3 contradictory prices + 3 contradictory response-time promises + no named surgeon |
| 2 | **Gastric Sleeve** (`/gastric-sleeve`) | **58** | C | Best content on the site, but **no form on the page** — every CTA bounces to `/#consultation` or WhatsApp; zero visual proof |
| 3 | **Gastric Bypass** (`/gastric-bypass`) | **55** | C | Same as sleeve, and safety/complication rate is never stated on the higher-risk procedure |
| 4 | **Packages** (`/packages`) | **52** | C− | Prices hedged as non-final ("converted at today's rate… final quote confirmed later") + **no financing** + no form |
| 5 | **Contact** (`/contact`) | **50** | C− | Likely ad landing page, but proof-thin: no stats, no reviews text, no image, no price |
| 6 | **About** (`/about`) | **60** | C+ | Excellent trust narrative, but numbers are soft/uncited and **the surgeons it references are invisible** |
| 7 | **Reviews** (`/reviews`) | **38** | E | Claims "hundreds / 5,000+ / 12,000+" but shows **9 reviews**, all 5★, with schema `ratingCount=9` and no live Trustpilot widget — self-contradicting |
| 8 | **Metabolic Surgery** (`/metabolic-surgery`) | **44** | D | Thin: no pricing grid, no timeline, no how-it-works; price shown only as "based on bypass" |
| 9 | **Stomach Balloon** (`/stomach-balloon`) | **33** | E | **No price anywhere** ("Ask us"), thinnest content, no benefits/timeline, no disclaimer |
| 10 | **Before & After** (`/before-after`) | **22** | F | **Placeholder-only gallery** while the copy swears "every photo is a real consented patient" — the site's most persuasive asset is non-functional *and* dishonest-by-omission |
| 11 | **Doctor/Team** (`/team/*`) | **n/a** | — | Well-built profiles that **no visitor can ever reach** (noindex, link-less, surnames hidden) — a trust asset deliberately switched off |
| 12–14 | **Legal** (privacy/cookie/terms) | **70** | B− | Genuinely reassuring; terms + privacy are a conversion *asset*. One landmine: cookie policy denies tracking the site actually runs |
| 15 | **Blog** (`/blog`) | **15** | F | "Coming soon" — zero authority content; reads as an early-stage operation |

**Weighted site conversion health: ~47 / 100.** The paid-traffic money pages (treatments, packages, contact) cluster in the 44–58 band — you are buying clicks that land on pages engineered to leak.

---

## 2. The Five Reviewers

### 👤 As a UK patient (52-year-old, BMI 38, researching for 3 months, terrified but serious)
"I like that they're a real London company with a number I can check — that's more than most Turkey clinics. But **who is actually going to cut me open?** I can't find a single surgeon's name or face anywhere. The before/after photos say 'real patients' but they look like placeholders. The reviews page says 'thousands of patients' then shows me nine, all five stars — that feels *too* clean. One page says £2,000, another £2,499, the balloon page won't tell me a price at all. It says 'reply in 5 minutes' here and 'one working day' there. I *want* to trust them, and half the site earns it — but every time I get close, something makes me think 'I'll just message them on WhatsApp later' and then I don't."

**Patient's blocking questions the site never answers on a public page:** Who is my surgeon (name, GMC/register, face)? Can I see *real* results? Why is it this cheap and still safe? What's the actual complication rate? Can I pay monthly?

### 📈 As a Google Ads specialist
- **You are paying for clicks that land on formless pages.** Every treatment page — the natural destination for `gastric sleeve turkey`, `gastric bypass cost` keywords — sends the visitor to `/#consultation` (a *different page*) or off to WhatsApp. That's a guaranteed conversion-rate and Quality-Score drag (poor landing-page experience + extra hop before the conversion action).
- **Message-match breaks on two money pages.** A "gastric balloon Turkey price" click lands on a page that says **"Ask us"** — no number. A "metabolic surgery cost" click gets a hedged "based on bypass." Both will show high bounce and low conversion; Google will raise your CPCs.
- **Conversion tracking is consent-gated and client-side** (GA4 + Pixel fire only after "Accept All"; server CAPI only when consent=all). Every user who rejects or ignores the cookie banner is **invisible to your bidding** — your Smart Bidding is optimising on a truncated, biased conversion set. Expect under-reported conversions and mis-attributed spend.
- **Price inconsistency (£2,000/£2,499/live) will surface in ad copy vs landing mismatch** — a policy and trust risk for a "Your money or your life" (YMYL) medical advertiser.
- **The whole funnel terminates in WhatsApp**, which is largely untracked as a conversion — you cannot tie ad spend to WhatsApp enquiries without click-to-WhatsApp conversion setup. You may be scaling blind.

### 🔬 As a CRO consultant
- **The single highest-leverage fix is structural, not cosmetic: put a lead form on every money page.** Right now the funnel is: paid click → long treatment page → *dead end* → hope the user scrolls to a CTA that jumps them to another page's form or to WhatsApp. Each hop halves conversion.
- **Proof is the weakest link and it's weighted heaviest for this purchase.** Placeholder before/afters, hidden surgeons, hardcoded (not embedded) Trustpilot stars, and self-contradicting review counts mean the site *asserts* trust everywhere and *proves* it almost nowhere.
- **The mobile sticky band leads with Instagram** — the first tap-target in your primary mobile conversion bar sends users to social media. That is a live leak on every page for your biggest traffic segment.
- **Multiple competing CTAs with the same label, different behaviour** ("Book Free Consultation" → WhatsApp on package cards, → form anchor in bands). Ambiguity depresses click-through.
- **No financing** on a £2k+ elective in a market that expects "from £X/month." That's a whole affordability objection left unhandled.

### 🎨 As a UX researcher
- **Cognitive dissonance is the recurring failure mode.** Users build trust, then hit a contradiction (price A vs B vs C; "5 min" vs "1 day"; "real photos" that are placeholders; "hundreds of reviews" → 9). Each contradiction forces re-evaluation and erodes the trust already banked. For an anxious user, one unresolved doubt is enough to defer.
- **The path to conversion is inconsistent.** Some CTAs open WhatsApp, some jump to an anchor on a *different* page, some scroll in-page. Users can't form a reliable mental model of "what happens when I click."
- **Long treatment pages have CTAs only at the very top and very bottom** — no re-engagement point across a 6-section scroll. Users who warm up in the middle have nothing to click.
- **`/contact` and `/blog` are dead-flat** (no image, no proof / "coming soon") — anticlimactic for anyone who navigated there expecting substance.
- **Positives worth keeping:** forms ask little (4 required fields, BMI requested softly and optionally), reassurance microcopy is good ("no sales calls", "never shared, never sold"), and failed submits repopulate fields.

### 🏥 As a medical-marketing strategist (YMYL / UK ASA-CAP aware)
- **The surgeon-hiding strategy is the biggest strategic error.** For surgery-abroad, the surgeon's identity, credentials and verifiability are the dominant purchase driver. Four well-credentialed surgeons exist in the system — with publications, IFSO membership, 30 years' experience — and they are `noindex`, link-less, and surname-suppressed. You have built your single best trust asset and then hidden it from the people it would convert. Whatever the reason (competitor/poaching/scrutiny concerns), it is costing enquiries.
- **Several claims create ASA/CAP and trust exposure:** "4,200 Lives saved", "12,000+ happy patients", "hundreds of verified reviews" — none cited, some internally inconsistent (9 five-star reviews can't average 4.9), and the before/after copy asserts real consented photos over admitted placeholders. For a YMYL medical advertiser these are both a regulatory risk and a credibility risk with sophisticated buyers.
- **Cookie policy vs reality:** the policy states the site uses no Facebook/Google tracking pixels, yet GA4 + Meta Pixel + CAPI run post-consent. A compliance-aware patient (or regulator) who reads both will distrust everything else.
- **The genuine strategic strengths to build on:** honest candidacy stance ("if surgery isn't right for you, we tell you"), transparent refundable deposits, English-law contracts, 12-month structured aftercare, and candid risk disclosure. This is a *better-than-average* ethical posture — it should be front-and-centre proof, not buried in About/Terms.

---

## 3. Why Users Don't Convert — Ranked by Lost Revenue

The reasons, ordered by estimated business impact (highest first). Each is a place where paid, high-intent traffic is actively lost.

### 🔴 Tier 1 — Losing the majority of qualified traffic

**1. No lead form on any treatment or pricing page.**
Every treatment page (sleeve, bypass, metabolic, balloon) and the packages page has *no form*. Primary CTAs bounce the user to `/#consultation` (homepage) or into WhatsApp. This is the biggest structural leak on the site: your paid landing pages cannot convert in place. *Impact: every treatment/packages click that would have converted must survive an extra hop first — typically a 30–50% loss at each transition.*

**2. No real proof of results — the before/after gallery is placeholder-only.**
The most persuasive asset for weight-loss surgery (real transformations) is non-functional: 12 "photo coming soon" placeholders, and the grid silently hides missing tiles (so it can render *empty*). Worse, the copy insists "every photo below is a real Bariatric Istanbul patient — shared with explicit consent." A researcher who notices the gap distrusts the whole site. *Impact: removes the decisive proof at the decision moment; converts curiosity into "I'll keep looking."*

**3. The surgeons are hidden.**
Four credentialed surgeons exist but are `noindex`, link-less, first-name-only, reachable from nowhere. A UK patient cannot learn who will operate on them before enquiring. For surgery-abroad this is the #1 trust factor, switched off. *Impact: the highest-anxiety segment — exactly the people who'd pay — cannot clear their biggest fear.*

### 🟠 Tier 2 — Eroding trust at the moment of decision

**4. Unverifiable, self-contradicting social proof.**
Reviews page: "hundreds of verified reviews" + "5,000+ surgeries" + "12,000+ patients" but **9 reviews shown, all 5★**, schema `ratingCount=9`, and the 4.9★ is hardcoded text, not a live Trustpilot widget. Nine 5-star reviews average 5.0, not 4.9. Sophisticated buyers read hardcoded stars as meaningless. *Impact: the dedicated proof page actively reduces credibility.*

**5. Price contradictions and hedging.**
Homepage shows £2,000 (hero) / £2,499 (meta) / a third live-CRM figure. Packages hedges the on-screen price as non-final ("converted at today's rate", "final quote confirmed during consultation", asterisked items "may carry conditions"). Balloon shows no price; metabolic shows "based on bypass." *Impact: a cautious buyer reads "the price on screen is not the price I'll pay" and disengages, or fixates on the discrepancy instead of enquiring.*

**6. Conflicting response-time promises.**
"Reply within 5 minutes" (homepage) vs "under 10 min" (WhatsApp) vs "within one working day" (contact). Small, but it's another crack in a trust-critical purchase. *Impact: minor individually, cumulative with the other contradictions.*

**7. No financing / pay-monthly.**
A £2,000+ elective purchase in the UK with no instalment option leaves the affordability objection completely unhandled. *Impact: prices out or defers budget-constrained-but-serious buyers who would convert on a "from £X/month" frame.*

### 🟡 Tier 3 — Friction and leaks that shave conversion

**8. Instagram leads the mobile sticky conversion band** — the first tap-target sends mobile users (your largest segment) to social media instead of converting.
**9. Thin/missing content on money pages** — balloon and metabolic lack pricing grids, timelines, benefits and how-it-works; they can't build enough desire or price confidence.
**10. Missing safety/complication data** — only the sleeve page quantifies safety ("<1% complication rate"); bypass, metabolic and balloon never do. No page directly answers "Is Turkey safe / why so cheap?" — the single biggest UK objection.
**11. No accreditation evidence** — "JCI-accredited 5-star hospital" is prose only; hospital unnamed, no JCI/IFSO/ISO badges, no named clinic partner.
**12. Ambiguous CTAs** — same label ("Book Free Consultation") resolves to different destinations.
**13. Proof-thin `/contact` and empty `/blog`** — likely ad-landing / research pages with little to persuade or establish authority.
**14. Aggressive uncited claims** ("4,200 Lives saved") — read as hype, undercutting medical authority.

---

## 4. Page-by-Page Conversion Notes

### Homepage — 62/100
**Above the fold:** H1 "Transform Your Life *in Istanbul*" (emotional but non-specific; the concrete value is in the subhead), price "from £2,000", hero theatre image with a static "4.9★ Trustpilot" badge, reassurance strip "Free consultation · No obligation · UK patient support." **Form (`#consultation`):** lean and good — 4 required fields (name, email, phone, treatment) + optional gender + required consent, no message field, submit "Send My Enquiry", strong reassurance aside ("Reply within 5 minutes", "No pressure, no sales calls", company number). **Proof:** animated stat bar (125,000+ kg lost, 5,000+ surgeries, 12,000+ patients, 4,200 lives saved, 60+ countries), 3 named-city testimonials, 12 before/after tiles, company reg number. **Kills conversion:** triple price (£2,000/£2,499/live); triple response-time promise; no named surgeon; "4,200 lives saved" hype; internally inconsistent counters (5,000 surgeries vs 12,000 patients); if the CRM price fails the whole pricing teaser silently vanishes; Instagram-first mobile band.

### Gastric Sleeve — 58/100 (strongest content page)
**Above the fold:** eyebrow "Sleeve Gastrectomy · Most Popular", H1 "Gastric Sleeve Surgery in Istanbul", benefit-led subhead (70–80% excess weight loss, JCI, 30+ yrs, UK aftercare), live "from £X", stat bar, breadcrumb. **Content:** the most complete on the site — what-it-is, 5-step how-it-works, candidacy (BMI split), 6 benefits, 6-stage recovery timeline, live 3-tier pricing, 6 FAQs (incl. a real safety answer "<1% complication rate… comparable to gallbladder removal", plus NHS-wait framing). **Kills conversion:** no on-page form (bounces to `/#consultation`/WhatsApp); zero visual proof (hero is a stomach *illustration*, no surgeon, no reviews, no before/after); CTAs only at top and bottom of a long page; tier differences hidden behind an off-page click; no "why so cheap/is Turkey safe" FAQ.

### Gastric Bypass — 55/100
Mirrors sleeve in quality and structure (differentiates well for BMI 40+/T2D/GERD; honest about lifelong supplementation; strong FAQs incl. "sleeve or bypass", "dumping syndrome", NHS comparison). **Kills conversion:** same no-form / no-proof / top-and-bottom-CTA issues **plus** — on the *higher-risk* procedure — it never states a complication rate or has a standalone "is it safe?" FAQ.

### Metabolic Surgery — 44/100
Strong clinical-authority copy (STAMPEDE trial, ADA/IFSO/NICE, 10-yr mortality data, smart GLP-1/Ozempic cost framing). **Kills conversion:** thin vs sleeve/bypass — **no pricing grid, no recovery timeline, no how-it-works**; price shown only as hero "based on bypass · personalised quote" and absent from the title; no form/proof. A diabetic price-shopper can't self-qualify on cost.

### Stomach Balloon — 33/100 (weakest treatment page)
Good procedure clarity (non-surgical, same-day, honest FAQs about discomfort and 30–50% regain). **Kills conversion:** **no price anywhere** — hero literally says "Ask us", page doesn't load pricing at all, no price in meta; thinnest content (no benefits, no timeline, no how-it-works); **no medical-disclaimer block**; no form/proof. A balloon price-shopper almost certainly bounces.

### Packages — 52/100
Well-structured: 3 tiers (Safe Start/Progress/Complete → Basic/Standard/Premium), "Most chosen" featured decoy on the middle tier, per-procedure price matrix, strikethrough anchoring, refundable-deposit line, graceful "Pricing temporarily unavailable → WhatsApp" empty state. **Kills conversion:** prices hedged as non-final ("converted at today's rate", "final quote confirmed during your free consultation", asterisked conditions) → reads as "not the real price"; "what's included" is entirely CRM-driven (uncontrolled/unverifiable); **no financing**; no on-page form (cards → WhatsApp); same label "Book Free Consultation" points to two destinations; refund window deliberately vague.

### Contact — 50/100
Good multi-channel choice (form + WhatsApp "avg reply under 10 min" + phone + email + London map + office hours + company number twice). Form is well-judged (4 required, optional message with BMI-prompt placeholder, "never shared, never sold", field repopulation). **Kills conversion:** proof-thin for a likely ad-landing page — no stats, no reviews text, no before/after, no price, no image above the fold, flat text hero; answers *no* medical objections (no safety/why-Turkey/FAQ); third response-time promise ("one working day").

### About — 60/100 (best trust narrative)
Directly answers "why us / why Turkey": UK Ltd + company number led, "safety net of a London office", positions against "discount-tourism medicine", 6 values incl. honest candidacy and transparent pricing, full company-details block + Organization schema. **Kills conversion:** numbers soft/uncited ("over 5,000", "thousands of lives changed"); **no named surgeons, no surgeon photos, no patient stories** on the page; "ICO-registered" claim with no registration number; generic imagery.

### Reviews — 38/100
**The proof page hurts more than it helps.** 9 hardcoded named-city testimonials (authentic-*reading*: "NHS told me three years… did my bypass within six weeks") but first-initial only, unlinked, unverifiable, all 5★. No live Trustpilot widget. **Kills conversion:** claim-vs-reality contradiction ("hundreds"/"5,000+"/"12,000+" vs 9 shown, schema `ratingCount=9`); 9× 5★ averages 5.0 not the claimed 4.9; 100% positive reads as curated to a cautious researcher.

### Before & After — 22/100 (lowest of the real pages)
**Placeholder-only gallery** (`$totalImages=12`, "photo coming soon" per the code comment) that silently self-hides missing tiles, under copy that swears "every photo is a real consented patient — shared with explicit consent." Good results disclaimer, but the asset itself is missing and the claim is contradicted. Proof is outsourced to Instagram/YouTube (off-site). *For a results-driven purchase, this is the most damaging single page.*

### Doctor / Team — not scored (invisible by design)
Four rich, credible profiles (photos, experience, specialties, publications, certificate slider) that are `noindex`, link-less, surname-suppressed and reachable from nowhere — no nav, footer, sitemap, homepage or About link points to them. A built trust asset, deliberately switched off. **This is the highest-ROI hidden fix on the site.**

### Legal (Privacy / Cookie / Terms) — ~70/100 (a conversion asset)
Genuinely reassuring and above typical Turkey-clinic standard: refundable deposit (10–20%, ~28-day window), English-law contracts, 12-month structured aftercare, candid risk/no-guarantee disclosure, health-data handled with explicit consent + UK IDTA transfer disclosure + ICO complaint route, "never sell your data." **One landmine:** the cookie policy states the site uses no Facebook/Google tracking pixels while GA4 + Meta Pixel + CAPI actually run post-consent — reconcile before a compliance-aware buyer or regulator notices.

### Blog — 15/100
"Coming Soon" placeholder. Zero authority content, no patient stories despite the promise. For a research-driven YMYL audience, an empty blog signals an early-stage operation and forfeits E-E-A-T.

---

## 5. Priority Roadmap (Business Impact First)

Ordered by expected revenue impact per unit of effort. Do the top three before anything else — they unblock the traffic you already pay for.

### Now — unblock the funnel (highest ROI)
1. **Put an inline lead form (or a slide-in / sticky "Get my free quote" bar) on every treatment and packages page.** Stop bouncing paid traffic to `/#consultation`. This is the single biggest conversion win and it's purely additive.
2. **Populate the before/after gallery with real consented photos** — or, until then, replace the placeholder grid with an honest interim state ("Real patient results shared privately on your consultation — see @bariatricistanbul") and **remove the "every photo is a real patient" copy** while it's untrue. Kill the dishonesty landmine today even before the photos land.
3. **Surface the surgeons.** Build a public, indexable "Meet your surgical team" page — names (as full as legal/commercial constraints allow), photos, credentials, IFSO membership, publications. Link it from nav, About and treatment pages. You already have the content; you're just hiding it.

### Next — stop eroding trust
4. **Reconcile every number and promise.** One price anchor sitewide (single-source from the CRM), one response-time promise, and fix the reviews page: embed a live Trustpilot TrustBox, make claimed volume match reality, and align schema `ratingCount`/`ratingValue` with what's shown. Drop or substantiate "4,200 lives saved."
5. **Fix the cookie-policy-vs-tracking contradiction** (compliance + trust).
6. **Add financing / pay-monthly messaging** ("from £X/month") across packages and treatment heroes.
7. **Add a "from £X" price to the balloon and a real pricing grid to balloon + metabolic**; add safety/complication data and a "Why Turkey — and is it safe?" section to every treatment page.

### Then — deepen and polish
8. **Demote Instagram in the mobile sticky band**; make the first tap-target the enquiry/WhatsApp, not social.
9. **Add a mid-page CTA** to the long sleeve/bypass pages.
10. **Give `/contact` proof** (stats, a couple of reviews, a before/after strip, a price link) — it's an ad-landing page.
11. **Add accreditation evidence** (name the hospital, show JCI/IFSO/ISO/BOMSS badges).
12. **Bring the blog to life** with a handful of authority articles and real patient stories (E-E-A-T + long-tail SEO + proof).
13. **Set up click-to-WhatsApp conversion tracking** and account for consent-gated analytics so Google Ads bidding isn't optimising on a truncated conversion set.

---

## Appendix — What's Already Working (Keep It)

Not everything is a leak. These are genuine conversion strengths to protect and amplify:
- **Real UK company, number shown repeatedly, London address + map** — rare for a Turkey provider; lead with it.
- **Honest, ethical posture** — candidacy honesty, refundable deposits, English-law contracts, candid risk disclosure, "never sold your data." This is differentiated trust; put it on the money pages, not just Terms/About.
- **Low-friction forms** — 4 required fields, BMI asked softly and optionally, strong reassurance microcopy, field repopulation on error.
- **Structured 12-month aftercare + UK patient coordinators** — a concrete answer to "what happens when I'm home."
- **Strong sleeve/bypass content depth** — good candidacy, timeline, and fear-addressing FAQs; use them as the template for the thin pages.
- **Multi-channel, WhatsApp-forward contact** — right instinct for a cautious buyer who wants to "just ask a question."
