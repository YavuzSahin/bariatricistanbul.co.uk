# IMPLEMENTATION PLAN — Bariatric Istanbul UK

**Source inputs:** `report/PROJECT_AUDIT.md` (engineering) + `report/PRODUCT_AUDIT.md` (conversion).
**Status:** Planning only — **no code is to be written from this document.** This is the roadmap that authorises the work, not the work.
**Date:** 2026-07-04 · **Owner:** incoming senior engineer + growth owner.

---

## Guiding Principles (in strict priority order)

These break every prioritisation tie in this plan:

1. **Revenue before engineering** — if a change captures leads you are already paying for, it outranks any purely technical improvement.
2. **Conversion before aesthetics** — form placement, proof and price clarity beat visual polish.
3. **Trust before features** — for a £2,000+ surgery-abroad purchase, credibility *is* the product. Removing a trust landmine outranks adding a capability.
4. **Maintainability before complexity** — prefer one reusable include over five copy-pasted blocks; prefer a config value over a hard-coded string. No new build tooling until it earns its keep.

> **Consequence of these rules:** two items that are technically "engineering" (rotating the committed secrets; fixing the false before/after claim) sit in **Sprint 1** because they are live *business/legal* risks, not because they are code. Pure performance and refactor work is deferred to the last sprint even though some of it is "easy," because it moves no revenue.

---

## Priority Legend

| Level | Meaning |
|---|---|
| **P0** | Do first. Actively losing revenue, leaking a secret, or creating legal/ASA/GDPR exposure right now. |
| **P1** | High value. Materially lifts conversion or trust, or unblocks paid traffic. |
| **P2** | Worthwhile. Compounding SEO, performance, maintainability — no immediate revenue cliff. |

**Effort scale:** S = ≤0.5 day · M = 1–2 days · L = 3–5 days · XL = >1 week.
**Rollback risk:** how dangerous the change is to ship / how hard to revert.

---

## Sprint Summary

| Sprint | Theme | Tasks | Headline outcome |
|---|---|---|---|
| **1** | Revenue Recovery | REV-01 … REV-07 | Paid traffic can convert in place; trust landmines defused; secrets rotated |
| **2** | Google Ads Ready | ADS-01 … ADS-07 | Message match, working tracking, no dead landing pages |
| **3** | Authority & Trust | TRUST-01 … TRUST-06 | Named surgeons, real/consistent proof, accreditation, objection handling |
| **4** | SEO & Content | SEO-01 … SEO-07 | Clean structured data, blog authority, indexation hygiene |
| **5** | Performance & Scale | PERF-01 … PERF-09 | Faster assets, hardened config, maintainable data layer, monitoring |

**Cross-sprint dependency spine:** `REV-01 (lead-form component)` is the backbone — ADS-03, TRUST-05 and several others reuse it. Build it once, well, first.

---

# Sprint 1 — Revenue Recovery

**Goal:** stop losing the traffic you already pay for, and defuse the claims that will get the business into trouble. Every task here is P0. Nothing in later sprints should start until Sprint 1 ships.

---

### REV-01 — Reusable on-page lead-form component
- **ID:** REV-01
- **Priority:** P0
- **Effort:** M (build the include + wire the first page; ~1.5 days)
- **Expected business impact:** **Highest single win on the site.** Treatment and packages pages currently have *no form* — every CTA bounces to `/#consultation` (a different page) or WhatsApp. Each hop typically halves conversion. An in-place form on the four treatment pages + packages recovers the bulk of paid-click drop-off.
- **Dependencies:** none. (Blocks REV-02, ADS-03, ADS-05, TRUST-05.)
- **Acceptance criteria:**
  - A single reusable partial (`includes/lead-form.php`) renders the enquiry form, parameterised by a pre-selected treatment (e.g. sleeve page pre-selects "Gastric Sleeve").
  - Posts to the existing `/submit-form` handler with CSRF token, honeypot, and consent checkbox intact — no change to `form-handler.php` behaviour required.
  - Included on all four treatment pages and the packages page, anchored so existing CTAs can scroll to it in-page (no cross-page jump).
  - Existing homepage/contact forms continue to work unchanged (ideally refactored to use the same partial — *maintainability before complexity*).
  - Mobile and desktop both render the form without layout break.
- **Files affected:** new `includes/lead-form.php`; `pages/gastric-sleeve.php`, `pages/gastric-bypass.php`, `pages/metabolic-surgery.php`, `pages/stomach-balloon.php`, `pages/packages.php`; optionally refactor `index.php` + `pages/contact.php` to consume the partial; `cdn/assets/css/main.css` (form section already exists — reuse).
- **Rollback risk:** **Low.** Purely additive; if the partial misbehaves, remove the `require` from the page. No handler or data changes. Refactoring the two existing forms is the only medium-risk part — do that as a separate commit so it can be reverted independently.

---

### REV-02 — Kill the before/after dishonesty landmine
- **ID:** REV-02
- **Priority:** P0
- **Effort:** S
- **Expected business impact:** Removes a direct ASA/CAP + trust risk: the page states "every photo below is a real Bariatric Istanbul patient — shared with explicit consent" over admitted placeholder tiles that can render empty. A researcher who spots this distrusts the whole site. Fixing it protects credibility across the funnel.
- **Dependencies:** none. (TRUST-04 later replaces the interim state with real photos.)
- **Acceptance criteria:**
  - The "every photo is a real patient / real consented photos" copy is removed or rewritten to be true *while placeholders are live*.
  - The gallery no longer silently renders empty: either an honest interim state ("Real patient results are shared privately during your consultation and on @bariatricistanbul") or a clearly-labelled illustrative state.
  - Meta description claim ("real before-and-after photos… verified, named where possible") reconciled with what's actually shown.
- **Files affected:** `pages/before-after.php`.
- **Rollback risk:** **Low.** Copy/markup only; revert restores previous text.

---

### REV-03 — Single source of truth for price
- **ID:** REV-03
- **Priority:** P0
- **Effort:** S–M
- **Expected business impact:** Removes the biggest clarity leak — homepage shows £2,000 (hero) / £2,499 (meta) / a third live-CRM figure. Contradictory prices make a cautious buyer disengage or fixate on the discrepancy. One consistent "from" anchor sitewide restores price confidence and message-match for ads.
- **Dependencies:** none (uses existing `package_cheapest_for_surgery()` / `package_from_price()`).
- **Acceptance criteria:**
  - Hero, meta/title, and the pricing teaser on the homepage derive their "from" figure from **one** source (the live CRM helper), with a single documented fallback constant.
  - No hard-coded price string (`£2,000`, `£2,499`) remains where a dynamic value is available; if the CRM/cache is unavailable, all surfaces show the *same* fallback.
  - Treatment page heroes and titles use the same single source per procedure.
- **Files affected:** `index.php`, `pages/gastric-sleeve.php`, `pages/gastric-bypass.php`, `includes/packages.php` (only if a shared fallback constant is added).
- **Rollback risk:** **Low.** Presentational; the CRM/cache layer is untouched.

---

### REV-04 — Balloon page: show a price
- **ID:** REV-04
- **Priority:** P0
- **Effort:** S
- **Expected business impact:** The balloon page shows **"Ask us"** and carries no price in meta — a "gastric balloon Turkey price" ad click gets no number and almost certainly bounces. Adding a "from £X" recovers that intent segment and improves ad message-match/Quality Score.
- **Dependencies:** requires a balloon price to exist in the CRM package feed (confirm with the CRM owner); if none exists, use an agreed static "from" figure.
- **Acceptance criteria:**
  - The balloon hero shows a real "from £X" (live if the CRM exposes a balloon package; otherwise an approved static value in `config.php`).
  - The page loads pricing data (or the static constant) and includes the figure in the meta description/title.
  - Medical-disclaimer block added (currently missing on this page).
- **Files affected:** `pages/stomach-balloon.php`; possibly `includes/packages.php` / `includes/config.php` (fallback constant).
- **Rollback risk:** **Low.** Additive copy; revert removes the price line.

---

### REV-05 — One response-time promise, sitewide
- **ID:** REV-05
- **Priority:** P0
- **Effort:** S
- **Expected business impact:** "Reply within 5 minutes" (homepage) vs "under 10 min" (WhatsApp) vs "one working day" (contact) is another trust crack. A single, defensible promise removes cumulative doubt.
- **Dependencies:** business decision on the actual SLA to advertise.
- **Acceptance criteria:**
  - One agreed response-time statement (optionally channel-specific but consistent everywhere: e.g. "WhatsApp: under 10 min in office hours · Form/email: same working day").
  - No conflicting time promises remain across homepage, contact, packages empty-state, and form asides.
- **Files affected:** `index.php`, `pages/contact.php`, `pages/packages.php`, `includes/footer.php` (if applicable).
- **Rollback risk:** **Low.** Copy only.

---

### REV-06 — Rotate & externalise committed secrets *(business/legal risk, not just engineering)*
- **ID:** REV-06
- **Priority:** P0
- **Effort:** M
- **Expected business impact:** Two live credentials are committed to git: the **Meta CAPI access token** (`config.php:44`) and the **FTP deploy password** (`.claude/settings.local.json`). These are an active security incident — a leaked CAPI token can be abused on your ad account; a leaked FTP password is production write access. Not revenue-generating, but a revenue-*protecting* P0 that belongs in Sprint 1.
- **Dependencies:** access to Meta Events Manager + hosting control panel.
- **Acceptance criteria:**
  - Meta CAPI token rotated in Meta Events Manager; FTP password rotated at the host.
  - New secrets read from server environment / an untracked config file — **not** committed. `config.php` no longer contains the literal token.
  - CAPI token no longer passed in the URL query string where avoidable (moved to header/body per Graph API support) — or explicitly accepted as a follow-up if the API requires the query param.
  - Secrets purged from git history (`git filter-repo` / BFG) or the exposure is formally accepted and documented.
  - `logs/*.jsonl` added to `.gitignore` so future PII lead files can't be committed.
- **Files affected:** `includes/config.php`, `.claude/settings.local.json`, `.gitignore`; new untracked env/config; git history.
- **Rollback risk:** **Medium.** Rotating a live token briefly interrupts CAPI event delivery until the new value is deployed — coordinate the swap; deploy the new secret before/at the same moment as the rotation. History rewrite requires a force-push and team coordination.

---

### REV-07 — Demote Instagram in the mobile sticky conversion band
- **ID:** REV-07
- **Priority:** P0
- **Effort:** S
- **Expected business impact:** The first tap-target in the primary mobile conversion bar currently sends users to Instagram — a live leak on every page for the largest traffic segment. Reordering so the enquiry/WhatsApp leads keeps mobile intent on-funnel.
- **Dependencies:** none.
- **Acceptance criteria:**
  - Mobile sticky band leads with the conversion action (WhatsApp and/or "Get a quote"); Instagram is demoted or removed from the primary band.
  - No regression to the floating WhatsApp button or desktop header CTAs.
- **Files affected:** `includes/footer.php`, `cdn/assets/css/main.css` (band section).
- **Rollback risk:** **Low.** Ordering/markup only.

**Sprint 1 exit criteria:** every treatment + packages page can capture a lead without leaving the page; no on-page claim is knowingly false; one price and one response-time promise sitewide; both secrets rotated and out of source.

---

# Sprint 2 — Google Ads Ready

**Goal:** make every paid landing page match its ad, measurable, and free of dead ends. Depends on Sprint 1 (forms + price consistency).

---

### ADS-01 — Fix the broken `/blog/{slug}` route
- **ID:** ADS-01
- **Priority:** P0
- **Effort:** S
- **Expected business impact:** `.htaccess` maps `/blog/{slug}` → `pages/blog/post.php`, which **does not exist** → blank page under `ENV=production`. Any ad, backlink, or crawler hitting a slug URL wastes spend and harms crawl trust. Either make it 404 cleanly or ship the template.
- **Dependencies:** none (SEO-05 later fills blog content).
- **Acceptance criteria:**
  - `/blog/{anything}` returns either a proper themed 404 or a working post template — never a blank 200/500.
  - If deferring the blog, the rewrite is removed or points to the themed 404, and no sitemap/nav entry references non-existent posts.
- **Files affected:** `.htaccess`; possibly new `pages/blog/post.php`; `sitemap.xml`.
- **Rollback risk:** **Low.** Routing rule; revert restores prior behaviour.

---

### ADS-02 — Conversion tracking that survives consent + WhatsApp
- **ID:** ADS-02
- **Priority:** P0
- **Effort:** M
- **Expected business impact:** GA4 + Pixel + CAPI fire **only after "Accept All"**, and the funnel terminates in **WhatsApp** (largely untracked). Smart Bidding is optimising on a truncated, biased conversion set and can't see WhatsApp leads — you may be scaling blind. Fixing measurement is prerequisite to spending confidently.
- **Dependencies:** REV-06 (CAPI token rotated) so server events keep flowing; legal sign-off on any consent-mode changes.
- **Acceptance criteria:**
  - Click-to-WhatsApp conversions are tracked (GA4 event + Ads import) so WhatsApp enquiries are attributable to campaigns.
  - Consent Mode behaviour is documented: what is measured pre-consent (modelled/none) vs post-consent, and the bidding implications are understood by the Ads owner.
  - Server-side CAPI `Lead` events verified arriving in Events Manager with correct `event_id` dedup against the Pixel.
  - No PII sent without consent; no double-counting.
- **Files affected:** `cdn/assets/js/components/analytics.js`, `cdn/assets/js/main.js` (WhatsApp click handlers), `includes/footer.php`, `includes/meta-capi.php` (verify only).
- **Rollback risk:** **Medium.** Tag/measurement changes can double-count or drop conversions if mis-wired — validate in GA4 DebugView + Meta Test Events before go-live. Reversible by restoring prior `analytics.js`.

---

### ADS-03 — Bring metabolic + balloon pages to message-match depth
- **ID:** ADS-03
- **Priority:** P1
- **Effort:** L
- **Expected business impact:** Metabolic and balloon are thin (no pricing grid, no timeline, no how-it-works). Ad clicks for these terms get a weak payoff and poor Quality Score. Bringing them to sleeve/bypass depth lifts conversion and lowers CPCs on those campaigns.
- **Dependencies:** REV-01 (form), REV-04 (balloon price), existing sleeve/bypass templates as the pattern.
- **Acceptance criteria:**
  - Metabolic page gains: pricing grid (or a clear "from" + what's included), recovery timeline, and a how-it-works section.
  - Balloon page gains: benefits, a simple how-it-works, and (from REV-04) a price + disclaimer.
  - Both reuse existing section components/CSS — no bespoke one-off styles (*maintainability*).
  - Each page has an on-page form (from REV-01) and a mid-page CTA.
- **Files affected:** `pages/metabolic-surgery.php`, `pages/stomach-balloon.php`; `cdn/assets/css/main.css` (reuse only).
- **Rollback risk:** **Low.** Additive content on isolated pages.

---

### ADS-04 — Add mid-page CTAs to long treatment pages
- **ID:** ADS-04
- **Priority:** P1
- **Effort:** S
- **Expected business impact:** Sleeve/bypass are long pages with CTAs only at top and bottom. Users who warm up mid-scroll have nothing to click. A mid-page CTA (or the anchored form from REV-01) re-engages them.
- **Dependencies:** REV-01.
- **Acceptance criteria:** each long treatment page has at least one CTA/form anchor between the fold and the footer; no layout regression.
- **Files affected:** `pages/gastric-sleeve.php`, `pages/gastric-bypass.php`.
- **Rollback risk:** **Low.**

---

### ADS-05 — "Why Turkey — and is it safe?" + complication data on every treatment page
- **ID:** ADS-05
- **Priority:** P1
- **Effort:** M
- **Expected business impact:** Only the sleeve page quantifies safety ("<1% complication rate"); the single biggest UK objection ("is Turkey safe / why so cheap?") is unanswered on the higher-risk bypass, metabolic and balloon pages. Addressing it directly reduces the top reason serious buyers defer.
- **Dependencies:** medically-approved copy + a citable safety source (clinical owner sign-off — YMYL content must be accurate).
- **Acceptance criteria:**
  - Each treatment page has a "Why Turkey / is it safe" section and a stated, sourced complication/safety figure appropriate to that procedure.
  - Copy is medically reviewed and carries the standard disclaimer.
- **Files affected:** four treatment pages; possibly a shared include for the "why Turkey" block (*maintainability*).
- **Rollback risk:** **Low** technically; **content accuracy is the real risk** — must be clinically signed off before publish.

---

### ADS-06 — Financing / pay-monthly messaging
- **ID:** ADS-06
- **Priority:** P1
- **Effort:** S (messaging) / M (if a finance partner integration is needed)
- **Expected business impact:** A £2,000+ elective with no instalment option leaves the affordability objection unhandled in a market that expects "from £X/month." Even a "spread the cost — ask us" line captures budget-constrained-but-serious buyers.
- **Dependencies:** business decision on whether a finance provider exists; do **not** advertise regulated finance terms without the proper permissions.
- **Acceptance criteria:**
  - Packages + treatment heroes carry an affordability message consistent with what's actually offered.
  - If no finance product exists yet, the message is a compliant soft framing ("ask about spreading the cost"), not a specific APR.
- **Files affected:** `pages/packages.php`, treatment pages, `includes/config.php` (if a reusable string).
- **Rollback risk:** **Low** technically; **compliance risk** if regulated finance claims are made without authorisation — legal review required.

---

### ADS-07 — Disambiguate CTAs
- **ID:** ADS-07
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** The same label "Book Free Consultation" resolves to WhatsApp on package cards and to a form anchor in bands. Consistent label→action mapping reduces hesitation and improves click-through.
- **Dependencies:** REV-01 (so "consultation" reliably means the on-page form).
- **Acceptance criteria:** each CTA label maps to one predictable action sitewide (e.g. "Message on WhatsApp" vs "Get my free quote"); no identical label with divergent behaviour.
- **Files affected:** `pages/packages.php`, treatment pages, `includes/footer.php`.
- **Rollback risk:** **Low.**

**Sprint 2 exit criteria:** no dead landing pages; WhatsApp + form conversions are tracked and attributable; every treatment page matches its ad intent (price + safety + form).

---

# Sprint 3 — Authority & Trust

**Goal:** replace *asserted* trust with *proven* trust. This is where the highest-anxiety buyers are won or lost.

---

### TRUST-01 — Surface the surgeons (public "Meet your surgical team")
- **ID:** TRUST-01
- **Priority:** P0
- **Effort:** M
- **Expected business impact:** **Highest-ROI hidden fix on the site.** Four credentialed surgeons (publications, IFSO membership, 30 yrs) exist but are `noindex`, link-less and surname-suppressed — reachable by nobody. The surgeon is the #1 researched trust factor for surgery-abroad. Making them visible directly de-risks the purchase for the segment most likely to pay.
- **Dependencies:** business/legal decision on how much surgeon detail can be public (the current hiding is deliberate — confirm the constraint before overriding it). This task may be reduced to "as much as legally/commercially allowed."
- **Acceptance criteria:**
  - A public, indexable team page (or section) lists surgeons with photo, credentials, experience, memberships — at the maximum detail the business approves.
  - Linked from nav, About, and treatment pages.
  - `robots.txt` / `noindex` updated for the public version; genuinely private profiles (if any remain) stay excluded intentionally and that decision is documented.
- **Files affected:** `pages/doctor.php`, `includes/doctors.php`, `includes/header.php` (nav), `pages/about.php`, `robots.txt`, `sitemap.xml`, `.htaccess`.
- **Rollback risk:** **Medium.** This reverses a deliberate privacy decision — get explicit sign-off. Technically reversible (re-add `noindex` + remove links), but reputational once names are public and indexed.

---

### TRUST-02 — Live Trustpilot + reconcile review claims + schema
- **ID:** TRUST-02
- **Priority:** P1
- **Effort:** M
- **Expected business impact:** The reviews page claims "hundreds / 5,000+ / 12,000+" but shows **9** hardcoded 5★ reviews with schema `ratingCount=9`; the 4.9★ is static text, not a live widget; nine 5★ reviews can't average 4.9. The dedicated proof page currently *reduces* credibility and risks a rich-result penalty. Fixing it turns the proof page back into an asset.
- **Dependencies:** Trustpilot account/API access.
- **Acceptance criteria:**
  - A live Trustpilot TrustBox widget renders the real rating + count.
  - Marketing volume claims match reality (or are removed).
  - Schema `ratingValue`/`ratingCount` align with what's displayed and are internally consistent; consider dropping self-serving first-party review schema per Google guidance.
  - Homepage stat counters reconciled (5,000 surgeries vs 12,000 patients) or clearly defined.
- **Files affected:** `pages/reviews.php`, `index.php`, `includes/header.php` (schema block).
- **Rollback risk:** **Low.** Widget + copy + schema; revert restores prior static version.

---

### TRUST-03 — Accreditation evidence
- **ID:** TRUST-03
- **Priority:** P1
- **Effort:** S–M
- **Expected business impact:** "JCI-accredited 5-star hospital" is prose only — hospital unnamed, no JCI/IFSO/ISO/BOMSS badges. Naming the hospital and showing verifiable badges converts a claim into proof.
- **Dependencies:** permission to name the partner hospital and display accreditation marks.
- **Acceptance criteria:** named hospital + verifiable accreditation logos/links appear on About and/or treatment pages; claims are substantiated.
- **Files affected:** `pages/about.php`, treatment pages, `cdn/assets/img/` (badge assets).
- **Rollback risk:** **Low.**

---

### TRUST-04 — Real before/after gallery
- **ID:** TRUST-04
- **Priority:** P1
- **Effort:** M (engineering) + external (photo collection/consent)
- **Expected business impact:** Replaces the REV-02 interim state with the site's most persuasive asset — real transformations — the decisive proof at the decision moment.
- **Dependencies:** REV-02 (interim state live); consented patient photos (ASA/CAP-compliant, written consent) — a content/legal task, not just code.
- **Acceptance criteria:**
  - Real consented photos replace placeholders; per-image alt text is descriptive (procedure + result), not generic.
  - Consent records exist for every image; disclaimer retained.
  - Gallery count restored toward the fuller target as photos land.
- **Files affected:** `pages/before-after.php`, `cdn/assets/img/before-after/`.
- **Rollback risk:** **Low** technically; **high compliance sensitivity** — no image goes live without documented consent.

---

### TRUST-05 — Inject proof into `/contact`
- **ID:** TRUST-05
- **Priority:** P1
- **Effort:** S
- **Expected business impact:** `/contact` is a likely ad-landing page but is proof-thin (no stats, no reviews, no image, no price). Adding proof lifts its conversion.
- **Dependencies:** REV-01 (form already good here), TRUST-02 (live rating).
- **Acceptance criteria:** contact page gains a compact proof block (rating, a couple of reviews, a before/after strip or trust badges, a price link) above or beside the form.
- **Files affected:** `pages/contact.php`.
- **Rollback risk:** **Low.**

---

### TRUST-06 — Soften/substantiate uncited claims
- **ID:** TRUST-06
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** "4,200 Lives saved" and similar uncited claims read as hype and undercut medical authority for a sophisticated audience. Substantiating or softening them protects trust.
- **Dependencies:** TRUST-02 (numbers reconciled).
- **Acceptance criteria:** each headline statistic is either sourced or reworded to a defensible claim; no internally inconsistent figures remain.
- **Files affected:** `index.php`, `pages/reviews.php`, `pages/about.php`.
- **Rollback risk:** **Low.**

**Sprint 3 exit criteria:** a prospective patient can see who will operate, verify the rating, see real results, and find substantiated numbers — before enquiring.

---

# Sprint 4 — SEO & Content

**Goal:** compounding organic value and indexation hygiene. No revenue cliff, so it follows the conversion/trust work.

---

### SEO-01 — Fix cookie-policy-vs-tracking contradiction *(compliance)*
- **ID:** SEO-01
- **Priority:** P0 *(compliance-driven, executed here with the content pass)*
- **Effort:** S
- **Expected business impact:** The cookie policy states the site uses **no** Facebook/Google tracking pixels, yet GA4 + Meta Pixel + CAPI run post-consent. A compliance-aware patient or regulator who reads both distrusts everything — and it's a UK GDPR/PECR exposure.
- **Dependencies:** ADS-02 (final tracking behaviour decided) so the policy describes reality.
- **Acceptance criteria:** the cookie policy accurately lists GA4 + Meta Pixel/CAPI and the consent gating; the cookie table matches what actually loads; legal sign-off recorded.
- **Files affected:** `pages/cookie-policy.php` (and `pages/privacy-policy.php` if affected).
- **Rollback risk:** **Low.** Content; but do not revert to the false version.

---

### SEO-02 — `terms.php` title double-encoding
- **ID:** SEO-02
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** The terms `<title>` renders literal `&amp;amp;` (pre-encoded then re-escaped). Cosmetic SEO/quality bug; cheap to fix.
- **Dependencies:** none.
- **Acceptance criteria:** the title renders `Terms & Conditions` correctly; no double-encoding remains on any page title.
- **Files affected:** `pages/terms.php`.
- **Rollback risk:** **Low.**

---

### SEO-03 — Robust JSON-LD (json_encode, not string interpolation)
- **ID:** SEO-03
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** The `MedicalClinic` schema is built by raw string interpolation — fragile (a `"` in any constant emits invalid JSON). Moving to `json_encode` (as the breadcrumb block already does) prevents silent rich-result breakage.
- **Dependencies:** none.
- **Acceptance criteria:** all JSON-LD blocks are produced via `json_encode` with proper flags; validated in Google's Rich Results Test.
- **Files affected:** `includes/header.php`.
- **Rollback risk:** **Low.**

---

### SEO-04 — Indexation hygiene (404 noindex, sitemap lastmod, hreflang, OG images)
- **ID:** SEO-04
- **Priority:** P2
- **Effort:** M
- **Expected business impact:** Several small indexation issues: 404 lacks `noindex`, `sitemap.xml lastmod` is hard-coded `2026-05-13`, no `x-default` hreflang, single global OG image. Individually minor, collectively a hygiene win.
- **Dependencies:** none.
- **Acceptance criteria:** 404 is `noindex`; sitemap `lastmod` reflects real change dates; `x-default` hreflang added; per-page (or per-template) OG images where they matter most (treatments, packages).
- **Files affected:** `404.php`, `sitemap.xml` (or a generator), `includes/header.php`, `cdn/assets/img/`.
- **Rollback risk:** **Low.**

---

### SEO-05 — Blog authority content
- **ID:** SEO-05
- **Priority:** P2
- **Effort:** L (ongoing)
- **Expected business impact:** The blog is "coming soon" — zero E-E-A-T content, no patient stories despite the promise. Real articles build authority, capture long-tail search, and provide proof. Compounding, not immediate.
- **Dependencies:** ADS-01 (working blog route), content resource.
- **Acceptance criteria:** a working post template + an initial set of medically-reviewed articles and patient stories; blog linked in nav/footer; "coming soon" replaced.
- **Files affected:** `pages/blog/index.php`, new `pages/blog/post.php`, `.htaccess`, `sitemap.xml`, `includes/header.php` (nav).
- **Rollback risk:** **Low.**

---

### SEO-06 — Widen include-file HTTP protection
- **ID:** SEO-06
- **Priority:** P2 *(security hardening, low urgency)*
- **Effort:** S
- **Expected business impact:** `.htaccess` denies only `config|functions|header|footer`; `crm.php`, `packages.php`, `doctors.php`, `meta-capi.php` are directly requestable. They only define functions (no auto-exec) and are `robots`-disallowed, but it's a defense-in-depth gap.
- **Dependencies:** none.
- **Acceptance criteria:** all non-entry includes are denied over HTTP; `/submit-form` still works; no page breaks.
- **Files affected:** `.htaccess`.
- **Rollback risk:** **Low.** Verify `/submit-form` after change.

---

### SEO-07 — Reconcile documentation with reality
- **ID:** SEO-07
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** `CLAUDE.md` documents a `public_html/` root, a `css/components/` dir, a `+44` phone and cPanel hosting — none match reality; `README.md` is a one-line stub. Drift slows every future engineer (a maintainability cost).
- **Dependencies:** none.
- **Acceptance criteria:** `CLAUDE.md` reflects the real structure, contact details, hosting and PHP version; `README.md` has real setup/deploy/architecture notes.
- **Files affected:** `CLAUDE.md`, `README.md`.
- **Rollback risk:** **Low.**

**Sprint 4 exit criteria:** structured data valid, indexation clean, cookie policy truthful, blog live, docs trustworthy.

---

# Sprint 5 — Performance & Scale

**Goal:** speed, hardening, and a maintainable data layer. Deferred last by design — it moves no revenue directly, but it lowers cost and risk long-term. *Maintainability before complexity* governs every choice here.

---

### PERF-01 — Unify the surgery-ID map
- **ID:** PERF-01
- **Priority:** P1 *(within this sprint — it's a live correctness risk)*
- **Effort:** M
- **Expected business impact:** Three maps must stay hand-synced (`CRM_SURGERY_MAP`, `PACKAGE_LEGACY_KEY_MAP`, `PACKAGE_SURGERY_LABELS`); Mini Bypass (id 4) is already unreachable from the form. Drift here silently mis-prices or mis-routes leads — a revenue-correctness bug waiting to happen.
- **Dependencies:** none.
- **Acceptance criteria:** one shared source of truth for surgery-id ↔ slug ↔ price-key ↔ label; all three consumers read from it; existing pricing output unchanged (regression-checked against the current cache).
- **Files affected:** `includes/crm.php`, `includes/packages.php`, possibly a new `includes/surgeries.php`.
- **Rollback risk:** **Medium.** Touches pricing/lead routing — verify every price and every form submission maps identically before/after.

---

### PERF-02 — Bound the stale-price cache + harden fallback
- **ID:** PERF-02
- **Priority:** P1
- **Effort:** S–M
- **Expected business impact:** The stale-cache fallback has no upper age bound — if the CRM is down for weeks the site serves arbitrarily old prices silently. On a paid medical service that's a pricing-accuracy risk. Also, the stale path validates less strictly than the fresh path (a cached error-with-data could be served).
- **Dependencies:** none.
- **Acceptance criteria:** stale cache is served only within a defined max age; beyond it, the graceful "get a personalised quote" state shows instead of a stale number; stale and fresh paths use the same validation.
- **Files affected:** `includes/packages.php`.
- **Rollback risk:** **Low–Medium.** Behavioural change to pricing display under failure — test the CRM-down path explicitly.

---

### PERF-03 — Move lead notifications off PHP `mail()` to authenticated SMTP
- **ID:** PERF-03
- **Priority:** P1
- **Effort:** M
- **Expected business impact:** `mail()` is the only real-time lead notification in production; deliverability (SPF/DKIM) is fragile and a missed email is a lost lead. Authenticated SMTP protects lead delivery. (Leads are still safety-netted in JSONL, but notifications drive speed-to-lead.)
- **Dependencies:** SMTP credentials (store per REV-06 pattern — env, not committed).
- **Acceptance criteria:** notifications sent via authenticated SMTP with SPF/DKIM aligned; delivery verified; failure logged and monitored (see PERF-08).
- **Files affected:** `includes/form-handler.php` (mail step); config/env.
- **Rollback risk:** **Medium.** Email is lead-critical — validate delivery thoroughly; keep the JSONL safety net as backstop during rollout.

---

### PERF-04 — Rate-limit correctness behind proxy/CDN
- **ID:** PERF-04
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** The rate limiter keys on `REMOTE_ADDR`; behind Cloudflare/proxy all users can share one IP (over-blocking real leads) or an attacker could spoof forwarded headers if later trusted (under-blocking). Correct client-IP handling protects both leads and the endpoint.
- **Dependencies:** knowledge of the production proxy setup.
- **Acceptance criteria:** client IP derived correctly for the actual infra; legitimate users aren't collectively throttled; spoofing not trivially possible.
- **Files affected:** `includes/form-handler.php`.
- **Rollback risk:** **Medium.** Mis-config can block real submissions — test with production-like headers.

---

### PERF-05 — Self-host Inter
- **ID:** PERF-05
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** The entire type system depends on an external Google Fonts load not present in the CDN; if it's blocked/slow the site falls back to Segoe UI and shifts layout. Self-hosting (beside FontAwesome) improves CWV and resilience.
- **Dependencies:** none.
- **Acceptance criteria:** Inter served from `cdn/webfont/` via `@font-face`; external Google Fonts link removed; no FOUT/layout regression.
- **Files affected:** `cdn/webfont/`, `cdn/assets/css/main.css`, `includes/header.php`.
- **Rollback risk:** **Low.**

---

### PERF-06 — JS build step (minify + bundle) + asset versioning
- **ID:** PERF-06
- **Priority:** P2
- **Effort:** M
- **Expected business impact:** JS ships unminified/unbundled; assets have 1-year immutable cache with **unhashed filenames** (stale-asset risk on deploy, mitigated only by `?v=filemtime`). A minimal build + content-hashed names improves load and deploy safety. *Note: only introduce tooling that pays for itself — keep it simple (a small script, not a heavy pipeline) per the maintainability principle.*
- **Dependencies:** none.
- **Acceptance criteria:** JS minified + bundled; production assets content-hashed or reliably cache-busted; no behavioural change; build documented in README.
- **Files affected:** `cdn/assets/js/*`, build script, `includes/header.php`/`footer.php` (asset refs).
- **Rollback risk:** **Low–Medium.** A bad bundle breaks interactivity — verify forms, nav, counters, consent after build.

---

### PERF-07 — Subset FontAwesome
- **ID:** PERF-07
- **Priority:** P2
- **Effort:** S
- **Expected business impact:** Full FA Pro (6 families × 5 formats) ships when the site uses a small subset — dead webfont weight. Subsetting to used icons cuts payload.
- **Dependencies:** icon-usage audit.
- **Acceptance criteria:** only used icon families/glyphs shipped; no missing icons across pages.
- **Files affected:** `cdn/webfont/fontawesome/`, `cdn/assets/css/main.css`.
- **Rollback risk:** **Low.** Visual check for missing glyphs.

---

### PERF-08 — Monitoring & alerting on lead pipeline
- **ID:** PERF-08
- **Priority:** P1 *(within this sprint)*
- **Effort:** M
- **Expected business impact:** CRM/CAPI/mail failures currently go only to `error_log` + JSONL flags, and nothing watches them — a silent lead-loss risk. Basic alerting turns silent failures into fixable incidents, directly protecting revenue.
- **Dependencies:** PERF-03 (SMTP) ideally; an alert channel (email/Slack/uptime tool).
- **Acceptance criteria:** an alert fires when CRM push, CAPI, or mail fails beyond a threshold; the JSONL `crm_ok`/`mail_ok` flags are surfaced somewhere a human sees them.
- **Files affected:** `includes/form-handler.php`, `includes/crm.php`, `includes/meta-capi.php`, monitoring config.
- **Rollback risk:** **Low.** Additive.

---

### PERF-09 — Externalise remaining config to env + kill auto-upload deploy
- **ID:** PERF-09
- **Priority:** P2
- **Effort:** M
- **Expected business impact:** `ENV` is a manual pre-deploy toggle and IDE `autoUpload=Always` pushes every save to production over FTP with no review gate — an operational hazard (it would happily upload a secret). Externalising config and gating deploys reduces the chance of a costly mistake.
- **Dependencies:** REV-06 (secrets externalised).
- **Acceptance criteria:** environment determined by server env (not a committed constant); `autoUpload=Always` disabled in favour of a reviewed deploy step; deploy runbook in README.
- **Files affected:** `includes/config.php`, `.idea/deployment.xml`, `README.md`.
- **Rollback risk:** **Medium.** Changing deploy flow needs team coordination; test a deploy end-to-end before relying on it.

**Sprint 5 exit criteria:** pricing/lead data has one source of truth, lead delivery is reliable and monitored, assets are fast and cache-safe, and deploys/secrets are gated.

---

## Appendix A — Task Index by Priority

**P0 (do first):** REV-01, REV-02, REV-03, REV-04, REV-05, REV-06, REV-07, ADS-01, ADS-02, TRUST-01, SEO-01.
**P1:** ADS-03, ADS-04, ADS-05, ADS-06, TRUST-02, TRUST-03, TRUST-04, TRUST-05, PERF-01, PERF-02, PERF-03, PERF-08.
**P2:** ADS-07, TRUST-06, SEO-02, SEO-03, SEO-04, SEO-05, SEO-06, SEO-07, PERF-04, PERF-05, PERF-06, PERF-07, PERF-09.

## Appendix B — Critical Dependency Chain

```
REV-01 (lead-form component)  ─┬─► ADS-03, ADS-04, ADS-07, TRUST-05
                               └─► (refactor homepage/contact forms)
REV-06 (rotate secrets) ──────────► ADS-02 (CAPI keeps flowing) ──► SEO-01 (policy matches tracking)
                               └──► PERF-09 (config externalised)
ADS-01 (blog route) ──────────────► SEO-05 (blog content)
TRUST-02 (live rating) ───────────► TRUST-05, TRUST-06
PERF-03 (SMTP) ───────────────────► PERF-08 (monitoring)
```

## Appendix C — Notes on the Priority Rules Applied

- **Revenue before engineering:** the lead-form (REV-01) and price/proof fixes lead the plan; the JS build step and font subsetting are last.
- **Conversion before aesthetics:** no task in this plan is a pure visual redesign — every Sprint 1–3 item changes whether a user *converts*, not how the page *looks*.
- **Trust before features:** TRUST-01 (surface surgeons) is P0 and precedes SEO/perf; the false before/after claim (REV-02) is defused in Sprint 1, ahead of any new capability.
- **Maintainability before complexity:** REV-01 builds one shared form partial rather than five copies; PERF-01 unifies the surgery-id maps; PERF-06 explicitly warns against heavy tooling. New complexity (a build pipeline, a finance integration) is only introduced where it pays for itself.

---

*End of plan. No code has been written. Implementation of any task above requires its own change, review, and the acceptance criteria met before it is considered done.*
