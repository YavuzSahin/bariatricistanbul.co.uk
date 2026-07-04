# PROJECT STATE

**Date:** 2026-07-05
**Sprint:** 1 — Revenue Recovery
**Status:** Stable & DEPLOYED — REV-01 → REV-03 hardened and live in production (2026-07-05); handed to Junie. See `docs/reviews/FINAL_HANDOVER.md` (READY).

## Accomplishments
- **REV-01 (COMPLETED):** Integrated the reusable lead-form component across all core marketing pages.
- **REV-02 (COMPLETED):** Defused the false before/after claims by rewriting copy in `pages/before-after.php`.
- **REV-03 (COMPLETED):** Eliminated inconsistent pricing by centralizing all price display logic through the CRM-backed `includes/packages.php` source.
- **Stabilisation pass (2026-07-05):** Finished REV-03 closeout and ran a full regression sweep. Fixed one regression introduced by REV-01 (homepage form lost post-submit feedback — flash was consumed by `index.php` before the partial). Documented in `docs/reviews/REV-04.md`.

## Next Steps
- Founder approval + merge of the REV-01 → REV-03 work to `main`.
- Then start **REV-04 — Balloon page live CRM price** (currently a documented `£2,000` fallback), and the remaining Sprint 1 items (REV-05 response-time promise, REV-06 rotate secrets, REV-07 mobile band).
- Handed back to **Junie** to pick up the next READY task per the workflow.

## Technical Notes
- `includes/lead-form.php` is the single source of truth for the lead form **and** the sole consumer of the `contact_flash` PRG flash. Do not read/unset `$_SESSION['contact_flash']` in a page before including the partial.
- Meta CAPI event ID and consent level are correctly passed through all forms.
- Form validation and flash messaging are handled consistently via `includes/form-handler.php`.
- Pricing everywhere derives from the CRM-backed helpers in `includes/packages.php` with a single documented fallback; no hard-coded `£2,000`/`£2,499` strings remain where a dynamic value exists.

## Stability Check (2026-07-05)
- `php -l` clean on all modified files.
- Runtime render OK: `/`, `/gastric-sleeve`, `/gastric-bypass`, `/metabolic-surgery`, `/stomach-balloon`, `/packages`, `/contact`.
- Homepage flash banner + field repopulation verified after simulated submit.
