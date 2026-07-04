<?php
declare(strict_types=1);

/**
 * Reusable enquiry / lead-capture form  (REV-01)
 * -----------------------------------------------------------------------------
 * Single source of markup for the site's full enquiry form. It POSTs to the
 * existing /submit-form handler and REUSES its CSRF, honeypot, rate-limit and
 * server-side validation unchanged. The client-side intl-tel-input + AJAX in
 * cdn/assets/js/main.js bind by the `.form__tel` class and the
 * `form[action="/submit-form"]` selector, so any page that includes this file
 * is progressively enhanced automatically — no JS changes required.
 *
 * The <form> keeps id="contact-form" on purpose: form-handler.php's
 * flash_redirect() sends every non-homepage submission back to the
 * "#contact-form" anchor after a validation error. There is one lead form per
 * page, so the fixed id/anchor is safe and correct.
 *
 * Optional variables — set BEFORE including this file. The defaults reproduce
 * the original contact-page form exactly, so that page's output is unchanged:
 *   $lead_form_back      string  hidden _back value        (default '/contact')
 *   $lead_form_preselect string  service slug preselected  (default '')
 *   $lead_form_heading   string  heading inside the form   (default 'Request your free consultation')
 *   $lead_form_intro     string  intro paragraph           (default contact-page intro)
 *
 * Requires config.php + functions.php already loaded (session started, e()).
 */

$lead_form_back      = $lead_form_back      ?? '/contact';
$lead_form_preselect = $lead_form_preselect ?? '';
$lead_form_heading   = $lead_form_heading   ?? 'Request your free consultation';
$lead_form_intro     = $lead_form_intro     ?? 'Fill in the form and a UK patient coordinator will get back to you with personalised advice and pricing.';

// Consume the PRG flash set by form-handler.php (status / message / errors / old).
$__lf_flash   = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

$__lf_status  = $__lf_flash['status']  ?? null;     // 'success' | 'error' | null
$__lf_message = $__lf_flash['message'] ?? '';
$__lf_old     = $__lf_flash['old']     ?? [];
$__lf_errors  = $__lf_flash['errors']  ?? [];

/** Old (repopulated) value for a field, or empty string. */
$__lf_old_val = static fn(string $k): string => (string)($__lf_old[$k] ?? '');
/** Validation error message for a field, or empty string. */
$__lf_err     = static fn(string $k): string => (string)($__lf_errors[$k] ?? '');

// Treatment options — mirror form-handler.php's allow-list.
$__lf_services = [
    ''                  => 'Please choose…',
    'gastric-sleeve'    => 'Gastric Sleeve',
    'gastric-bypass'    => 'Gastric Bypass',
    'metabolic-surgery' => 'Metabolic Surgery',
    'stomach-balloon'   => 'Stomach Balloon',
    'not-sure'          => 'Not sure yet',
    'other'             => 'Other / General enquiry',
];
// After a validation error the repopulated value wins; otherwise the page's preselect.
$__lf_service = $__lf_old_val('service') !== '' ? $__lf_old_val('service') : $lead_form_preselect;

$__lf_genders = ['0' => 'Prefer not to say', '1' => 'Male', '2' => 'Female'];
$__lf_gender  = $__lf_old_val('gender');
if ($__lf_gender === '') { $__lf_gender = '0'; }
?>
<?php if ($__lf_status === 'success'): ?>
    <div class="form-status form-status--success" role="status" aria-live="polite">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 12 15 16 10"/></svg>
        <div>
            <strong>Message sent</strong>
            <p><?= e($__lf_message) ?></p>
        </div>
    </div>
<?php elseif ($__lf_status === 'error'): ?>
    <div class="form-status form-status--error" role="alert" aria-live="assertive">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>
            <strong>Something went wrong</strong>
            <p><?= e($__lf_message ?: 'Please review the form below and try again.') ?></p>
        </div>
    </div>
<?php endif; ?>

<form class="contact-form"
      id="contact-form"
      action="/submit-form"
      method="POST"
      novalidate
      <?= $lead_form_heading !== '' ? 'aria-labelledby="contact-form-heading"' : '' ?>>

    <?php if ($lead_form_heading !== ''): ?>
        <h2 class="heading-md" id="contact-form-heading"><?= e($lead_form_heading) ?></h2>
    <?php endif; ?>
    <?php if ($lead_form_intro !== ''): ?>
        <p class="contact-form__intro"><?= e($lead_form_intro) ?></p>
    <?php endif; ?>

    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
    <input type="hidden" name="_back" value="<?= e($lead_form_back) ?>">

    <!-- Honeypot — bots fill this; humans never see it -->
    <div class="form__honeypot" aria-hidden="true">
        <label for="website">Leave this field empty</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="form__row form__row--2">

        <div class="form__group">
            <label class="form__label" for="cf-name">Full name <span aria-hidden="true">*</span></label>
            <input type="text"
                   id="cf-name"
                   name="name"
                   class="form__input"
                   value="<?= e($__lf_old_val('name')) ?>"
                   autocomplete="name"
                   required
                   minlength="2"
                   maxlength="80"
                   <?= $__lf_err('name') !== '' ? 'aria-invalid="true" aria-describedby="cf-name-err"' : '' ?>>
            <?php if ($__lf_err('name')): ?>
                <span class="form__error" id="cf-name-err"><?= e($__lf_err('name')) ?></span>
            <?php endif; ?>
        </div>

        <div class="form__group">
            <label class="form__label" for="cf-email">Email <span aria-hidden="true">*</span></label>
            <input type="email"
                   id="cf-email"
                   name="email"
                   class="form__input"
                   value="<?= e($__lf_old_val('email')) ?>"
                   autocomplete="email"
                   required
                   <?= $__lf_err('email') !== '' ? 'aria-invalid="true" aria-describedby="cf-email-err"' : '' ?>>
            <?php if ($__lf_err('email')): ?>
                <span class="form__error" id="cf-email-err"><?= e($__lf_err('email')) ?></span>
            <?php endif; ?>
        </div>

    </div>

    <div class="form__row form__row--2">

        <div class="form__group">
            <label class="form__label" for="cf-phone">Phone <span aria-hidden="true">*</span></label>
            <input type="tel"
                   id="cf-phone"
                   name="phone"
                   class="form__input form__tel"
                   value="<?= e($__lf_old_val('phone')) ?>"
                   autocomplete="tel"
                   required
                   <?= $__lf_err('phone') !== '' ? 'aria-invalid="true" aria-describedby="cf-phone-err"' : '' ?>>
            <input type="hidden" name="full_phone" value="<?= e($__lf_old_val('full_phone')) ?>">
            <?php if ($__lf_err('phone')): ?>
                <span class="form__error" id="cf-phone-err"><?= e($__lf_err('phone')) ?></span>
            <?php endif; ?>
        </div>

        <div class="form__group">
            <label class="form__label" for="cf-service">Treatment of interest <span aria-hidden="true">*</span></label>
            <select id="cf-service"
                    name="service"
                    class="form__input form__select"
                    required
                    <?= $__lf_err('service') !== '' ? 'aria-invalid="true" aria-describedby="cf-service-err"' : '' ?>>
                <?php foreach ($__lf_services as $val => $label): ?>
                    <option value="<?= e($val) ?>" <?= $__lf_service === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if ($__lf_err('service')): ?>
                <span class="form__error" id="cf-service-err"><?= e($__lf_err('service')) ?></span>
            <?php endif; ?>
        </div>

    </div>

    <div class="form__group">
        <label class="form__label" for="cf-gender">Gender <span class="form__label-optional">(optional)</span></label>
        <select id="cf-gender"
                name="gender"
                class="form__input form__select">
            <?php foreach ($__lf_genders as $val => $label): $val = (string) $val; ?>
                <option value="<?= e($val) ?>" <?= $__lf_gender === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form__group">
        <label class="form__label" for="cf-message">Your message <span class="form__label-optional">(optional)</span></label>
        <textarea id="cf-message"
                  name="message"
                  class="form__input form__textarea"
                  rows="5"
                  maxlength="2000"
                  placeholder="Tell us about your health goals, current BMI or any questions you have…"
                  <?= $__lf_err('message') !== '' ? 'aria-invalid="true" aria-describedby="cf-message-err"' : '' ?>><?= e($__lf_old_val('message')) ?></textarea>
        <?php if ($__lf_err('message')): ?>
            <span class="form__error" id="cf-message-err"><?= e($__lf_err('message')) ?></span>
        <?php endif; ?>
    </div>

    <div class="form__group form__group--checkbox">
        <input type="checkbox"
               id="cf-consent"
               name="consent"
               value="1"
               required
               <?= !empty($__lf_old['consent']) ? 'checked' : '' ?>
               <?= $__lf_err('consent') !== '' ? 'aria-invalid="true" aria-describedby="cf-consent-err"' : '' ?>>
        <label for="cf-consent">
            I agree to be contacted by <?= e(SITE_NAME) ?> about my enquiry and have read the
            <a href="/privacy-policy">privacy policy</a>.
        </label>
        <?php if ($__lf_err('consent')): ?>
            <span class="form__error" id="cf-consent-err"><?= e($__lf_err('consent')) ?></span>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn--primary btn--lg btn--block">
        Send My Enquiry
    </button>

    <p class="contact-form__footnote">
        We respect your privacy. Your details are used only to respond to your enquiry — never shared, never sold.
    </p>

</form>
