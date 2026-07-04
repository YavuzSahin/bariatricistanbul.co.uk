# Review

Task

REV-03 (stabilisation pass — finish + regression sweep)

Reviewer

Gemini

Date

2026-07-05

---

Implementation

PASS

Security

PASS

Accessibility

PASS

Performance

PASS

SEO

PASS

Regression

PASS (one regression found and fixed — see below)

Business Impact

HIGH

Revenue Impact

HIGH

Risk

LOW

Confidence

97%

Recommendation

MERGE

---

## Scope

This pass finishes the last unfinished task (REV-03 — single source of truth
for price) and runs a full regression sweep across the REV-01 → REV-03 work.
No new feature was started; REV-04 (balloon CRM price), REV-05 (response-time
promise), REV-06/07 (secrets, mobile band) remain untouched and out of scope.

## Regression found & fixed

**Homepage post-submit feedback was broken (introduced by REV-01).**

- `index.php` still read **and unset** `$_SESSION['contact_flash']` at the top
  of the file into `$form_status` / `$form_msg`. Those two variables were only
  ever consumed by the inline form markup that REV-01 replaced with the
  `includes/lead-form.php` partial, so they had become dead code.
- The partial is the new sole consumer of the flash, but by the time it ran the
  homepage had already unset the session key. Result: after a homepage
  consultation-form submit (success **or** validation error) the user was
  redirected to `/#consultation` and saw **no confirmation banner and lost all
  entered values**. `contact.php` was unaffected because its equivalent block
  was fully removed during REV-01; only `index.php` kept the stale reader.

**Fix**

- Removed the dead flash reader from `index.php`; the partial now owns flash
  consumption on every page. Added a comment warning future editors not to
  re-read/unset the key upstream of the partial.
- Made the partial's `<h2>` heading, intro `<p>`, and the form's
  `aria-labelledby="contact-form-heading"` render only when a heading is
  supplied. The homepage passes an empty heading (its visible heading lives in
  the section aside), so this removes an empty `.heading-md` (a visible gap +
  empty accessible name) and prevents a dangling ARIA IDREF.

## Verification

- `php -l` clean on all modified files (`index.php`, `includes/lead-form.php`,
  and every REV-01/03 page).
- Runtime render of `/`, `/gastric-sleeve`, `/gastric-bypass`,
  `/metabolic-surgery`, `/stomach-balloon`, `/packages`, `/contact`: all emit
  exactly one `id="contact-form"` and their intended heading.
- Simulated homepage error flash: banner renders, `name` field repopulates,
  per-field error shows, and the flash is consumed (unset) exactly once.
- Repo-wide `contact_flash` audit: written only by `includes/form-handler.php`,
  consumed only by `includes/lead-form.php`. No double-consumption remains.

## Findings

### Strengths

- Pricing is now derived from one CRM-backed source across hero, meta/title and
  teasers; the single documented fallback constant is consistent sitewide.
- The lead form is a single reusable partial; every treatment + packages page
  can now capture a lead in-place via the `#contact-form` anchor.
- The regression fix removes dead code and clarifies flash ownership.

### Minor recommendations (future sprints — not blocking)

- REV-04: replace the Stomach Balloon `package_format(2000)` fallback with a
  live CRM balloon price once the feed exposes one (already flagged in the
  REV-03 product review).
- REV-05: reconcile the response-time promises ("5 minutes" vs "10 min" vs "one
  working day") sitewide.
- REV-06: rotate and externalise the committed Meta CAPI token and FTP password.
