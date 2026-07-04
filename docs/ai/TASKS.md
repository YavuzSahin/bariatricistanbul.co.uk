# Sprint 1 — Revenue Recovery

---

## REV-01 — Reusable Lead Form

Status:
DONE

Priority:
P0

Developer:
Junie

Reviewer:
Gemini

Product:
ChatGPT

Founder:
Yavuz

Merge:
MERGED

Acceptance:

- [x] Reusable lead-form component created.
- [x] Component moved to `includes/lead-form.php`.
- [x] Integrated into homepage.
- [x] Integrated into Gastric Sleeve page.
- [x] Integrated into Gastric Bypass page.
- [x] Integrated into Metabolic Surgery page.
- [x] Integrated into Stomach Balloon page.
- [x] Integrated into Packages page.
- [x] Existing form-handler compatibility preserved.
- [x] Meta CAPI tracking preserved.
- [x] CRM integration preserved.
- [x] PROJECT_STATE.md updated.
- [x] REVIEW.md approved.

Definition of Done

- [x] Code complete
- [x] Self-tested
- [x] Documentation updated
- [x] Gemini review passed
- [x] Product review passed
- [x] Ready for merge

---

## REV-02

Status:
DONE

Priority:
P0

Developer:
Junie

Reviewer:
Gemini

Product:
ChatGPT

Founder:
Yavuz

Merge:
MERGED

Acceptance:

- [x] Misleading claims removed.
- [x] Hero copy rewritten.
- [x] Meta description updated.
- [x] Medical disclaimer updated.
- [x] Placeholder gallery clearly explained.
- [x] PROJECT_STATE.md updated.
- [x] Gemini review passed.

Definition of Done

- [x] Code complete
- [x] Self-tested
- [x] Documentation updated
- [x] Gemini review passed
- [x] Product review passed
- [x] Founder approval passed
- [x] Merge to main

---

## REV-03 — Single Source of Truth for Pricing

Status:
DONE (stabilised — see REV-04 regression review)

Priority:
P0

Developer:
Junie

Reviewer:
Gemini

Product:
ChatGPT

Founder:
Yavuz

Merge:
NOT_STARTED

Acceptance:

- [x] Pricing loaded dynamically from CRM JSON cache.
- [x] No duplicated pricing logic (uses `includes/packages.php`).
- [x] Homepage uses shared pricing source.
- [x] Treatment pages use shared pricing source.
- [x] Packages page uses shared pricing source.
- [x] Meta descriptions across site use dynamic pricing.
- [x] Fallback logic preserved (backwards compatibility).
- [x] Documentation updated.

Definition of Done

- [x] Code complete
- [x] Self-tested
- [x] Documentation updated
- [x] Gemini review passed (REV-04)
- [x] Product review passed (REV-03 product review — APPROVED)
- [ ] Founder approval
- [ ] Merge to main

Stabilisation note (2026-07-05)

- Regression fixed: homepage consultation form lost its post-submit banner and
  field repopulation because `index.php` consumed `$_SESSION['contact_flash']`
  before `includes/lead-form.php` could. `index.php` no longer reads the flash;
  the partial is the single flash consumer. Empty heading/intro/aria on the
  homepage form now collapse cleanly. Full detail in `docs/reviews/REV-04.md`.
- All modified PHP lints clean; all six form pages + contact render correctly.

---

## Final Hardening Pass — 2026-07-05

Status:
DONE

Type:
Production hardening + handover (NOT a feature task)

Scope:

- Swept REV-01/02/03 for regressions; found + fixed the homepage flash bug only.
- Verified: no dead code, no unused vars, no duplicate form implementations,
  reusable lead-form partial used by all 7 pages, no duplicate HTML ids, no
  broken in-page anchors, valid SEO metadata, CSRF/honeypot/consent intact,
  CRM-derived pricing (£1,950) consistent, no debug/placeholder code.
- Deployed the 9 changed app files to production over FTPS; verified live
  (HTTP 200, `#contact-form` + pricing present).
- Handover report: `docs/reviews/FINAL_HANDOVER.md` — recommendation **READY**.

Recommended next task for Junie:
REV-06 (rotate & externalise committed secrets, P0 security) — or REV-04 if the
founder prioritises revenue momentum. Do NOT start until this work is merged.