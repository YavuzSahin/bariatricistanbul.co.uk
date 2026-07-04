<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'About Us | UK-Registered Bariatric Surgery — ' . SITE_NAME;
$page_description = 'UK-registered company bringing expert weight-loss surgery in Istanbul to British patients. 30+ years\' experience, JCI-accredited hospital, dedicated UK aftercare.';
$page_canonical   = SITE_URL . '/about';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => 'About Us'],
];

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <!-- ===================== HERO ===================== -->
        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">About Us</li>
                    </ol>
                </nav>
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">About <?= e(SITE_NAME) ?></span>
                    <h1 class="heading-xl">A UK company. A Turkish surgical team. <em>Thousands of lives changed.</em></h1>
                    <p class="lead">
                        We are a UK-registered limited company (No. <?= e(COMPANY_NUMBER) ?>) bringing expert, all-inclusive bariatric surgery in Istanbul to UK patients — with the safety net of a London office, UK contracts, and a dedicated UK patient coordinator from your first WhatsApp to your one-year follow-up.
                    </p>
                </div>
            </div>
        </section>

        <!-- ===================== STORY ===================== -->
        <section class="section about-story" aria-labelledby="story-heading">
            <div class="container">
                <div class="whoweare__grid">
                    <div class="whoweare__copy" data-aos="fade-right">
                        <span class="section-label">Our Story</span>
                        <h2 class="heading-lg" id="story-heading">Built around UK patients, not the other way round</h2>
                        <p>
                            Bariatric Istanbul has been a global leader in weight-loss surgery for over a decade — with patients coming from more than 60 countries. As the number of UK enquiries grew, it became clear that British patients needed something more than discount-tourism medicine: a company they could call locally, contracts under UK law, follow-up that didn't disappear once they got home.
                        </p>
                        <p>
                            So we opened a UK office. Registered a UK limited company. Hired a UK patient coordinator — herself a former patient. And rebuilt the entire patient pathway around the questions UK patients actually ask: about flights, NHS records, GP letters, refundable deposits, what happens if I need to come back, what happens at month 6.
                        </p>
                        <p>
                            The surgical team in Istanbul is the same one our parent clinic has used for years — over 5,000 bariatric operations performed, 30+ years of combined experience, in a JCI-accredited 5-star hospital. The difference is everything around the surgery.
                        </p>
                        <ul class="whoweare__list" role="list">
                            <li>UK Ltd company · No. <?= e(COMPANY_NUMBER) ?></li>
                            <li>Registered office at <?= e(COMPANY_ADDR) ?></li>
                            <li>Contracts under English &amp; Welsh law</li>
                            <li>UK patient coordinator on WhatsApp 7 days a week</li>
                        </ul>
                    </div>
                    <div class="whoweare__images" data-aos="fade-left" data-aos-delay="150">
                        <img src="<?= CDN_URL ?>/assets/img/about/about-1.webp"
                             alt="Bariatric Istanbul UK team meeting a patient"
                             width="600" height="600"
                             loading="lazy"
                             class="whoweare__img whoweare__img--primary">
                        <img src="<?= CDN_URL ?>/assets/img/about/about-2.webp"
                             alt="Patient and surgeon at consultation"
                             width="600" height="600"
                             loading="lazy"
                             class="whoweare__img whoweare__img--secondary">
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== VALUES ===================== -->
        <section class="section section--off-white" aria-labelledby="values-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">What We Stand For</span>
                    <h2 class="heading-lg" id="values-heading">Five things we will never compromise on</h2>
                </div>

                <div class="grid grid--3 benefits-grid">
                    <div class="benefit-card" data-aos="fade-up" style="background:var(--brand-white); border-color:var(--brand-gray-100); color:var(--brand-dark);">
                        <i class="fal fa-shield-check" style="background:var(--brand-red-pale); color:var(--brand-red);"></i>
                        <h3 style="color:var(--brand-dark);">Surgeon volume &amp; experience</h3>
                        <p style="color:var(--brand-dark-soft);">Every operation is performed by a senior consultant who has done at least 1,000 bariatric cases. No trainees, no rotating registrars.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="80" style="background:var(--brand-white); border-color:var(--brand-gray-100); color:var(--brand-dark);">
                        <i class="fal fa-comments" style="background:var(--brand-red-pale); color:var(--brand-red);"></i>
                        <h3 style="color:var(--brand-dark);">Honesty about candidacy</h3>
                        <p style="color:var(--brand-dark-soft);">If surgery isn't right for you — too low a BMI, contraindications, unrealistic expectations — we tell you. Plainly.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="160" style="background:var(--brand-white); border-color:var(--brand-gray-100); color:var(--brand-dark);">
                        <i class="fal fa-pound-sign" style="background:var(--brand-red-pale); color:var(--brand-red);"></i>
                        <h3 style="color:var(--brand-dark);">Transparent pricing</h3>
                        <p style="color:var(--brand-dark-soft);">Live GBP pricing on the website, no hidden extras, no surprise add-ons during your stay. Refundable deposits.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="240" style="background:var(--brand-white); border-color:var(--brand-gray-100); color:var(--brand-dark);">
                        <i class="fal fa-headset" style="background:var(--brand-red-pale); color:var(--brand-red);"></i>
                        <h3 style="color:var(--brand-dark);">Aftercare that lasts</h3>
                        <p style="color:var(--brand-dark-soft);">Dietitian check-ins at 3, 6, 12 months. WhatsApp support indefinitely. We answer at 9pm on a Sunday.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="320" style="background:var(--brand-white); border-color:var(--brand-gray-100); color:var(--brand-dark);">
                        <i class="fal fa-passport" style="background:var(--brand-red-pale); color:var(--brand-red);"></i>
                        <h3 style="color:var(--brand-dark);">UK legal protection</h3>
                        <p style="color:var(--brand-dark-soft);">Contracts under UK law, ICO-registered for GDPR, a real London address you can write to.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="400" style="background:var(--brand-white); border-color:var(--brand-gray-100); color:var(--brand-dark);">
                        <i class="fal fa-heart" style="background:var(--brand-red-pale); color:var(--brand-red);"></i>
                        <h3 style="color:var(--brand-dark);">Patient-led design</h3>
                        <p style="color:var(--brand-dark-soft);">Many of our UK team are former patients themselves. The journey is built around what we wished we'd known.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== COMPANY DETAILS ===================== -->
        <section class="section" aria-labelledby="company-heading">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-label">Company Details</span>
                    <h2 class="heading-lg" id="company-heading">Bariatric Istanbul UK Ltd</h2>
                </div>

                <div class="company-grid">
                    <dl class="company-card" data-aos="fade-up">
                        <dt>Registered company name</dt>
                        <dd><?= e(COMPANY_NAME) ?></dd>
                        <dt>Company number</dt>
                        <dd><?= e(COMPANY_NUMBER) ?></dd>
                        <dt>Registered office</dt>
                        <dd><?= e(COMPANY_ADDR) ?></dd>
                        <dt>Jurisdiction</dt>
                        <dd>England &amp; Wales</dd>
                    </dl>
                    <dl class="company-card" data-aos="fade-up" data-aos-delay="100">
                        <dt>Phone (UK)</dt>
                        <dd><a href="<?= PHONE_LINK ?>"><?= e(PHONE) ?></a></dd>
                        <dt>WhatsApp</dt>
                        <dd><a href="<?= WHATSAPP_URL ?>" target="_blank" rel="noopener">Message us</a></dd>
                        <dt>Email</dt>
                        <dd><a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></dd>
                        <dt>Office hours</dt>
                        <dd>Mon–Fri 09:00–19:00 · Sat 10:00–16:00 (UK)</dd>
                    </dl>
                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Want to ask us anything?</span>
                    <h2 class="heading-lg" id="cta-heading">Talk to our UK patient team</h2>
                    <p>Free, no-obligation consultation by phone, WhatsApp or form. We reply within one working day.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="/#consultation" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
                </div>
            </div>
        </section>

    </main>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?= e(COMPANY_NAME) ?>",
      "url": "<?= e(SITE_URL) ?>",
      "logo": "<?= e(CDN_URL) ?>/assets/img/logo.webp",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Unit 501 Leroy House, 434-436 Essex Road",
        "addressLocality": "London",
        "postalCode": "N1 3FY",
        "addressCountry": "GB"
      },
      "telephone": "<?= e(PHONE) ?>",
      "email": "<?= e(EMAIL) ?>",
      "identifier": {
        "@type": "PropertyValue",
        "name": "UK Companies House",
        "value": "<?= e(COMPANY_NUMBER) ?>"
      }
    }
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
