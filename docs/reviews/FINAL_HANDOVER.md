# Final Handover — Bariatric Istanbul UK

**From:** Principal Software Architect (final production hardening pass)
**To:** Junie (incoming developer)
**Date:** 2026-07-05
**Sprint:** 1 — Revenue Recovery
**Scope of this pass:** hardening + verification only. No new functionality, no
redesign, no future tasks started.

---

## Final recommendation

**READY.**

The repository is in a stable, verified production state. Sprint 1's shipped
work (REV-01 → REV-03) is live and correct. One regression was found and fixed
during this pass; nothing else blocking was found.

---

## Repository status

| Item | State |
|---|---|
| Branch | `main` |
| Last app commit | `eeef6b5` — Sprint 1 (REV-01→03) + homepage flash fix |
| PHP syntax | `php -l` clean on every touched file |
| Page renders | `/`, `/gastric-sleeve`, `/gastric-bypass`, `/metabolic-surgery`, `/stomach-balloon`, `/packages`, `/before-after`, `/contact` all render with no fatals |
| Duplicate HTML ids | none (checked on every rendered page) |
| Broken in-page anchors | none (`#contact-form` / `#consultation` resolve on every page) |
| SEO metadata | each page has exactly one `<title>`, one meta description, one canonical, one `<h1>` |
| Lead form | single partial `includes/lead-form.php`, consumed by all 7 form pages |
| Duplicate form logic | none — `action="/submit-form"` exists only in the partial |
| Dead vars/code | removed (`$form_status` / `$form_msg` / `$old_val` / `$err_msg`) |
| Debug/placeholder code | none (the two `@error_log` calls in `form-handler.php` are intentional operational logging) |
| CSRF / honeypot / consent | intact in the partial |
| Pricing | CRM-derived (`£1,950` from cache) across hero, title, meta; single documented fallback; no stray hard-coded `£2,000`/`£2,499` |
| Production deploy | 9 changed app files uploaded via FTPS; live site verified (HTTP 200, new form + pricing present) |

### What this pass changed

- **Fixed regression (REV-01 fallout):** the homepage consultation form had lost
  its post-submit success/error banner and field repopulation, because
  `index.php` read and unset `$_SESSION['contact_flash']` before the lead-form
  partial (the new sole consumer) could. Removed the dead reader from
  `index.php`; the partial owns flash consumption everywhere. Made the partial's
  heading / intro / `aria-labelledby` render only when a heading is supplied, so
  the homepage form no longer emits an empty `.heading-md` gap or a dangling
  ARIA IDREF. Documented in `docs/reviews/REV-04.md`.
- No other code changes were required — the hardening pass confirmed the rest of
  the REV-01→03 work is clean.

---

## Remaining technical debt

Carried over from `report/PROJECT_AUDIT.md` and `report/IMPLEMENTATION_PLAN.md`.
None of these were introduced this sprint; they are the pre-existing backlog.

1. **Committed secrets (security, P0).** The Meta CAPI access token
   (`includes/config.php`) and the FTP deploy password (`.claude/settings.local.json`)
   are committed to git. These must be rotated and moved to server env / an
   untracked config. This is task **REV-06** and is the highest-risk debt.
2. **Deploy mechanism.** Production deploy is FTPS. This pass used a local-only,
   credential-via-env helper (`deploy.sh`, gitignored — not committed, not
   served). The IDE's `autoUpload="Always"` (`.idea/deployment.xml`) still pushes
   every save to production with no review gate — hazardous; see PERF-09.
3. **Stomach Balloon price is a fallback.** The hero shows `package_format(2000)`
   (£2,000) because the CRM feed exposes no balloon package yet. Acknowledged in
   the REV-03 product review; this is task **REV-04**.
4. **Surgery-ID maps are hand-synced** across `CRM_SURGERY_MAP`,
   `PACKAGE_LEGACY_KEY_MAP`, `PACKAGE_SURGERY_LABELS` (Mini Bypass / id 4 already
   unreachable from the form). Drift risk — see PERF-01.
5. **Stale-price cache has no upper age bound** — see PERF-02.
6. **Conflicting response-time promises** ("5 minutes" / "10 min" / "one working
   day") remain sitewide — task **REV-05**.
7. **Broken `/blog/{slug}` route** (`.htaccess` → non-existent template) — ADS-01.

---

## Known limitations

- **Balloon pricing is illustrative** (£2,000 fallback), not live CRM — must be
  reconciled before running paid "gastric balloon Turkey price" ads.
- **Conversion still terminates in WhatsApp**, which is largely untracked
  (ADS-02) — measurement is incomplete for Smart Bidding.
- **Blog is "coming soon"** with a dead post route (ADS-01 / SEO-05).
- **before/after gallery** is an honest interim state (placeholders explained),
  not real photos yet (TRUST-04).
- Pricing correctness depends on the CRM cache (`cache/packages-gbp.json`); if
  the CRM is unavailable long-term the fallback constant is served.

---

## Production readiness

**Ready for continued paid traffic to the four treatment pages + packages.**
Every treatment and packages page can now capture a lead in-place (no cross-page
hop), pricing is consistent and CRM-backed, the false before/after claim is
removed, and the live site is verified serving the new form and prices.

Not yet ready for: a balloon-price ad campaign (fallback price), or bidding that
relies on complete WhatsApp conversion tracking.

---

## Recommended first task for Junie

**REV-06 — Rotate & externalise the committed secrets** (P0, security).

Rationale: it is the only *actively-exposed* risk in the repository (a live CAPI
token and a live FTP password are in git history), it blocks the safe
externalisation of config (PERF-09), and it is prerequisite to trusting the
deploy pipeline. It moves no revenue but it *protects* it. Do this before any
new feature work.

If the founder would rather keep momentum on revenue, the next-best pick is
**REV-04 — Balloon live price**, which is small and unblocks a balloon ad
campaign — but REV-06 should not wait long.

Per WORKFLOW.md, Junie selects the highest-priority READY task, implements only
that task, updates `TASKS.md` + `PROJECT_STATE.md`, and stops for Gemini review.

---

## Risk assessment

| Risk | Likelihood | Impact | Notes |
|---|---|---|---|
| Committed secrets abused | Medium | High | REV-06; rotate ASAP |
| `autoUpload=Always` ships an untested/secret file to prod | Medium | High | PERF-09; use a gated deploy |
| Balloon fallback price misquotes a lead | Low | Medium | REV-04; £2,000 is a safe "from" anchor for now |
| CRM cache goes stale unbounded | Low | Medium | PERF-02 |
| Regression from this pass | Very low | — | Change was a dead-code removal; verified live |

Overall residual risk for the **shipped Sprint 1 work**: **LOW.** The elevated
risks above are pre-existing backlog items, not products of this pass.

---

## Verification evidence (this pass)

- `php -l` clean: `index.php`, `includes/lead-form.php`, `includes/form-handler.php`,
  and all six treatment/packages/before-after/contact pages.
- Isolated per-page render check: 0 duplicate ids, 0 broken anchors, 1×
  title/description/canonical/h1 per page.
- Simulated homepage error flash: banner renders, fields repopulate, per-field
  error shows, flash consumed exactly once.
- Repo-wide `contact_flash` audit: written only by `form-handler.php`, read only
  by `lead-form.php`.
- Live production check post-deploy: `https://www.bariatricistanbul.co.uk/` and
  `/gastric-sleeve` return HTTP 200 with the `#contact-form` present and
  `£1,950` pricing.

**Final recommendation: READY.**
