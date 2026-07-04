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
                        <?php
                        // Reusable enquiry form (REV-01). Defaults reproduce this
                        // page's original form exactly; the partial consumes the
                        // PRG flash and renders the status banner + fields.
                        $lead_form_back      = '/contact';
                        $lead_form_preselect = '';
                        $lead_form_heading   = 'Request your free consultation';
                        $lead_form_intro     = 'Fill in the form and a UK patient coordinator will get back to you with personalised advice and pricing.';
                        require __DIR__ . '/../includes/lead-form.php';
                        ?>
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
