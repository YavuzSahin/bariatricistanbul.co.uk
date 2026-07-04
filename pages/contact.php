<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'Contact Us | Free Bariatric Surgery Consultation — ' . SITE_NAME;
$page_description = 'Speak to the UK patient team at Bariatric Istanbul. Free, no-obligation consultation by phone, WhatsApp, email or form. We reply within one working day.';
$page_canonical   = SITE_URL . '/contact';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => 'Contact'],
];

// Flash mesajı (form-handler tarafından set edildi)
$flash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

$old    = $flash['old']    ?? [];
$errors = $flash['errors'] ?? [];

$form_status  = $flash['status']  ?? null;     // 'success' | 'error' | null
$form_message = $flash['message'] ?? '';

/** Eski değer veya boş string */
$old_val = static fn(string $k): string => (string)($old[$k] ?? '');

/** Alanın hata mesajını döndür veya boş */
$err_msg = static fn(string $k): string => (string)($errors[$k] ?? '');

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <!-- ===================== HERO ===================== -->
        <section class="hero hero--page">
            <div class="container">
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">Get In Touch</span>
                    <h1 class="heading-xl">Free Consultation, No Obligation</h1>
                    <p class="lead">
                        Speak with our UK patient coordinator about gastric sleeve, bypass, metabolic surgery or the stomach balloon. We reply within one working day — no pressure, no sales calls, just honest answers.
                    </p>
                </div>
            </div>
        </section>

        <!-- ===================== CONTACT GRID ===================== -->
        <section class="section contact-section" aria-labelledby="contact-form-heading">
            <div class="container">

                <div class="contact-grid">

                    <!-- ============ INFO COLUMN ============ -->
                    <aside class="contact-info" aria-label="Direct contact channels" data-aos="fade-right">

                        <h2 class="heading-md">Prefer a direct chat?</h2>
                        <p class="contact-info__intro">
                            Reach our UK patient team using any channel below. WhatsApp is usually fastest — average reply under 10 minutes during UK office hours.
                        </p>

                        <ul class="contact-info__list" role="list">

                            <li class="contact-info__item">
                                <span class="contact-info__icon" aria-hidden="true"><i class="fal fa-phone-alt"></i></span>
                                <div class="contact-info__body">
                                    <span class="contact-info__label">Call us</span>
                                    <a class="contact-info__value" href="<?= PHONE_LINK ?>"><?= e(PHONE) ?></a>
                                    <span class="contact-info__hint">UK office hours · Mon–Sat 09:00–19:00</span>
                                </div>
                            </li>

                            <li class="contact-info__item">
                                <span class="contact-info__icon contact-info__icon--whatsapp" aria-hidden="true"><i class="fab fa-whatsapp"></i></span>
                                <div class="contact-info__body">
                                    <span class="contact-info__label">WhatsApp</span>
                                    <a class="contact-info__value" href="<?= WHATSAPP_URL ?>?text=Hello%2C%20I%27d%20like%20a%20free%20consultation%20about%20weight%20loss%20surgery." target="_blank" rel="noopener">Message us on WhatsApp</a>
                                    <span class="contact-info__hint">Fastest channel — avg. reply under 10 min</span>
                                </div>
                            </li>

                            <li class="contact-info__item">
                                <span class="contact-info__icon" aria-hidden="true"><i class="fal fa-envelope"></i></span>
                                <div class="contact-info__body">
                                    <span class="contact-info__label">Email</span>
                                    <a class="contact-info__value" href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a>
                                    <span class="contact-info__hint">Reply within one working day</span>
                                </div>
                            </li>

                            <li class="contact-info__item">
                                <span class="contact-info__icon" aria-hidden="true"><i class="fal fa-map-marker-alt"></i></span>
                                <div class="contact-info__body">
                                    <span class="contact-info__label">UK Office</span>
                                    <address class="contact-info__value contact-info__value--address">
                                        <?= e(COMPANY_NAME) ?><br>
                                        <?= e(COMPANY_ADDR) ?>
                                    </address>
                                    <span class="contact-info__hint">Company No. <?= e(COMPANY_NUMBER) ?></span>
                                </div>
                            </li>

                        </ul>

                        <div class="contact-info__trust">
                            <a href="<?= TRUSTPILOT_URL ?>" target="_blank" rel="noopener" class="contact-info__trustpilot">
                                <span class="contact-info__stars" aria-hidden="true">★★★★★</span>
                                <span>Rated <strong>4.9 / 5</strong> on Trustpilot</span>
                            </a>
                        </div>

                    </aside>

                    <!-- ============ FORM COLUMN ============ -->
                    <div class="contact-form-wrap" data-aos="fade-left" data-aos-delay="100">

                        <?php if ($form_status === 'success'): ?>
                            <div class="form-status form-status--success" role="status" aria-live="polite">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 12 15 16 10"/></svg>
                                <div>
                                    <strong>Message sent</strong>
                                    <p><?= e($form_message) ?></p>
                                </div>
                            </div>
                        <?php elseif ($form_status === 'error'): ?>
                            <div class="form-status form-status--error" role="alert" aria-live="assertive">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                <div>
                                    <strong>Something went wrong</strong>
                                    <p><?= e($form_message ?: 'Please review the form below and try again.') ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form class="contact-form"
                              id="contact-form"
                              action="/submit-form"
                              method="POST"
                              novalidate
                              aria-labelledby="contact-form-heading">

                            <h2 class="heading-md" id="contact-form-heading">Request your free consultation</h2>
                            <p class="contact-form__intro">
                                Fill in the form and a UK patient coordinator will get back to you with personalised advice and pricing.
                            </p>

                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="_back" value="/contact">

                            <!-- Honeypot — botlar burayı doldurur -->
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
                                           value="<?= e($old_val('name')) ?>"
                                           autocomplete="name"
                                           required
                                           minlength="2"
                                           maxlength="80"
                                           <?= $err_msg('name') !== '' ? 'aria-invalid="true" aria-describedby="cf-name-err"' : '' ?>>
                                    <?php if ($err_msg('name')): ?>
                                        <span class="form__error" id="cf-name-err"><?= e($err_msg('name')) ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="form__group">
                                    <label class="form__label" for="cf-email">Email <span aria-hidden="true">*</span></label>
                                    <input type="email"
                                           id="cf-email"
                                           name="email"
                                           class="form__input"
                                           value="<?= e($old_val('email')) ?>"
                                           autocomplete="email"
                                           required
                                           <?= $err_msg('email') !== '' ? 'aria-invalid="true" aria-describedby="cf-email-err"' : '' ?>>
                                    <?php if ($err_msg('email')): ?>
                                        <span class="form__error" id="cf-email-err"><?= e($err_msg('email')) ?></span>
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
                                           value="<?= e($old_val('phone')) ?>"
                                           autocomplete="tel"
                                           required
                                           <?= $err_msg('phone') !== '' ? 'aria-invalid="true" aria-describedby="cf-phone-err"' : '' ?>>
                                    <input type="hidden" name="full_phone" value="<?= e($old_val('full_phone')) ?>">
                                    <?php if ($err_msg('phone')): ?>
                                        <span class="form__error" id="cf-phone-err"><?= e($err_msg('phone')) ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="form__group">
                                    <label class="form__label" for="cf-service">Treatment of interest <span aria-hidden="true">*</span></label>
                                    <?php
                                    $services = [
                                        ''                  => 'Please choose…',
                                        'gastric-sleeve'    => 'Gastric Sleeve',
                                        'gastric-bypass'    => 'Gastric Bypass',
                                        'metabolic-surgery' => 'Metabolic Surgery',
                                        'stomach-balloon'   => 'Stomach Balloon',
                                        'not-sure'          => 'Not sure yet',
                                        'other'             => 'Other / General enquiry',
                                    ];
                                    $selected_service = $old_val('service');
                                    ?>
                                    <select id="cf-service"
                                            name="service"
                                            class="form__input form__select"
                                            required
                                            <?= $err_msg('service') !== '' ? 'aria-invalid="true" aria-describedby="cf-service-err"' : '' ?>>
                                        <?php foreach ($services as $val => $label): ?>
                                            <option value="<?= e($val) ?>" <?= $selected_service === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if ($err_msg('service')): ?>
                                        <span class="form__error" id="cf-service-err"><?= e($err_msg('service')) ?></span>
                                    <?php endif; ?>
                                </div>

                            </div>

                            <div class="form__group">
                                <label class="form__label" for="cf-gender">Gender <span class="form__label-optional">(optional)</span></label>
                                <?php
                                // Keys are cast to int by PHP, so reference them as strings below.
                                $genders = [
                                    '0' => 'Prefer not to say',
                                    '1' => 'Male',
                                    '2' => 'Female',
                                ];
                                $selected_gender = (string) $old_val('gender');
                                if ($selected_gender === '') { $selected_gender = '0'; }
                                ?>
                                <select id="cf-gender"
                                        name="gender"
                                        class="form__input form__select">
                                    <?php foreach ($genders as $val => $label): $val = (string) $val; ?>
                                        <option value="<?= e($val) ?>" <?= $selected_gender === $val ? 'selected' : '' ?>><?= e($label) ?></option>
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
                                          <?= $err_msg('message') !== '' ? 'aria-invalid="true" aria-describedby="cf-message-err"' : '' ?>><?= e($old_val('message')) ?></textarea>
                                <?php if ($err_msg('message')): ?>
                                    <span class="form__error" id="cf-message-err"><?= e($err_msg('message')) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form__group form__group--checkbox">
                                <input type="checkbox"
                                       id="cf-consent"
                                       name="consent"
                                       value="1"
                                       required
                                       <?= !empty($old['consent']) ? 'checked' : '' ?>
                                       <?= $err_msg('consent') !== '' ? 'aria-invalid="true" aria-describedby="cf-consent-err"' : '' ?>>
                                <label for="cf-consent">
                                    I agree to be contacted by <?= e(SITE_NAME) ?> about my enquiry and have read the
                                    <a href="/privacy-policy">privacy policy</a>.
                                </label>
                                <?php if ($err_msg('consent')): ?>
                                    <span class="form__error" id="cf-consent-err"><?= e($err_msg('consent')) ?></span>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn--primary btn--lg btn--block">
                                Send My Enquiry
                            </button>

                            <p class="contact-form__footnote">
                                We respect your privacy. Your details are used only to respond to your enquiry — never shared, never sold.
                            </p>

                        </form>
                    </div>

                </div><!-- /.contact-grid -->

            </div>
        </section>

        <!-- ===================== MAP / OFFICE ===================== -->
        <section class="section section--off-white" aria-labelledby="office-heading">
            <div class="container">
                <div class="section-header section-header--center">
                    <span class="section-label">Find Us</span>
                    <h2 class="heading-lg" id="office-heading">Our UK Office</h2>
                    <p class="section-intro">
                        We are a UK-registered limited company. Postal correspondence can be sent to the address below.
                    </p>
                </div>

                <div class="office-card">
                    <div class="office-card__map" aria-hidden="true">
                        <iframe
                            src="https://www.google.com/maps?q=Unit+501+Leroy+House+434-436+Essex+Road+London+N1+3FY&output=embed"
                            width="100%"
                            height="360"
                            style="border:0;display:block;"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Bariatric Istanbul UK office map"></iframe>
                    </div>
                    <div class="office-card__body">
                        <h3 class="heading-md"><?= e(COMPANY_NAME) ?></h3>
                        <address>
                            <?= e(COMPANY_ADDR) ?><br>
                            United Kingdom
                        </address>
                        <p><strong>Company No.</strong> <?= e(COMPANY_NUMBER) ?></p>
                        <p><strong>Phone:</strong> <a href="<?= PHONE_LINK ?>"><?= e(PHONE) ?></a></p>
                        <p><strong>Email:</strong> <a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></p>

                        <h4 class="contact-hours-heading">Office Hours (UK)</h4>
                        <ul class="contact-hours">
                            <li><span>Monday – Friday</span><span>09:00 – 19:00</span></li>
                            <li><span>Saturday</span><span>10:00 – 16:00</span></li>
                            <li><span>Sunday</span><span>Closed (WhatsApp only)</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ContactPage",
      "name": "Contact <?= e(SITE_NAME) ?>",
      "url": "<?= e($page_canonical) ?>",
      "mainEntity": {
        "@type": "Organization",
        "name": "<?= e(COMPANY_NAME) ?>",
        "telephone": "<?= e(PHONE) ?>",
        "email": "<?= e(EMAIL) ?>",
        "url": "<?= e(SITE_URL) ?>",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Unit 501 Leroy House, 434-436 Essex Road",
          "addressLocality": "London",
          "postalCode": "N1 3FY",
          "addressCountry": "GB"
        }
      }
    }
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
