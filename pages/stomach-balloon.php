<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/packages.php';

$page_title       = 'Stomach Balloon — Non-Surgical Weight Loss in Istanbul | ' . SITE_NAME;
$page_description = 'Endoscopic gastric balloon — non-surgical, same-day weight loss procedure for BMI 27–35. UK-registered, all-inclusive packages from ' . package_format(2000) . ' with full UK aftercare.';
$page_canonical   = SITE_URL . '/stomach-balloon';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => "Treatments", "url" => "/#treatments-heading"],
    ["name" => 'Stomach Balloon'],
];

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <!-- ===================== HERO ===================== -->
        <section class="treatment-hero">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li><a href="/#treatments-heading">Treatments</a></li>
                        <li aria-current="page">Stomach Balloon</li>
                    </ol>
                </nav>

                <div class="treatment-hero__grid">

                    <div class="treatment-hero__copy" data-aos="fade-right">
                        <span class="section-label">Non-Surgical · Same-Day Discharge</span>
                        <h1 class="heading-xl">Stomach Balloon <em>in Istanbul</em></h1>
                        <p class="lead">
                            A soft silicone balloon placed in the stomach endoscopically — <strong>no incisions, no general anaesthesia, no overnight hospital stay</strong>. A 6-month appetite reset for patients who aren't ready for surgery, with 10–15% body-weight loss on average.
                        </p>

                        <div class="treatment-hero__price">
                            <span class="treatment-hero__price-from">All-inclusive package from</span>
                            <strong><?= e(package_format(2000)) ?></strong>
                            <span class="treatment-hero__price-meta">balloon · endoscopy · dietitian · aftercare</span>
                        </div>

                        <div class="hero__cta">
                            <a href="#contact-form" class="btn btn--primary btn--lg">Get Free Consultation</a>
                            <a href="<?= WHATSAPP_URL ?>?text=Hello%2C%20I%27d%20like%20to%20enquire%20about%20the%20stomach%20balloon."
                               class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">
                                WhatsApp Us
                            </a>
                        </div>

                        <ul class="treatment-hero__stats" role="list">
                            <li><strong>10–15%</strong><span>Body-weight loss</span></li>
                            <li><strong>20 min</strong><span>Placement</span></li>
                            <li><strong>Same day</strong><span>Discharge</span></li>
                            <li><strong>6 months</strong><span>In place</span></li>
                        </ul>
                    </div>

                    <div class="treatment-hero__image" data-aos="fade-left" data-aos-delay="100">
                        <img src="<?= CDN_URL ?>/assets/img/treatments/stomach-balloon.webp"
                             alt="Endoscopic gastric balloon — placement illustration"
                             width="800" height="900"
                             fetchpriority="high"
                             decoding="async">
                        <div class="treatment-hero__badge" aria-hidden="true">
                            <i class="fal fa-circle"></i>
                            <span>Gastric Balloon</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ===================== OVERVIEW ===================== -->
        <section class="section overview-section" aria-labelledby="overview-heading">
            <div class="container">
                <div class="overview-grid">
                    <div class="overview-grid__copy" data-aos="fade-up">
                        <span class="section-label">What is it?</span>
                        <h2 class="heading-lg" id="overview-heading">A 6-month appetite reset, without surgery</h2>
                        <p class="lead">
                            A soft silicone balloon is placed in the stomach via an <em>endoscope</em> (a thin tube through the mouth), inflated with saline, then left in place for <strong>6 months</strong>. It occupies space, slows gastric emptying, and resets your hunger signals.
                        </p>
                        <p>
                            Combined with our dietitian plan, the average patient loses 10–15% of total body weight during the 6-month window — a strong head start for people not yet ready for permanent surgery. After 6 months, the balloon is removed by a second short endoscopy.
                        </p>
                    </div>
                    <div class="overview-grid__highlights" data-aos="fade-up" data-aos-delay="100">
                        <div class="overview-highlight">
                            <i class="fal fa-cut"></i>
                            <h3>No incisions</h3>
                            <p>Placed via the mouth — no scars, no laparoscopic surgery, no general anaesthetic in most cases.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-clock"></i>
                            <h3>20-minute procedure</h3>
                            <p>Light sedation, balloon placed and inflated in under half an hour. Same-day discharge from clinic.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-undo"></i>
                            <h3>Fully reversible</h3>
                            <p>Removed after 6 months. No permanent anatomical change. A natural "trial" of bariatric outcomes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== CANDIDACY ===================== -->
        <section class="section section--off-white candidacy-section" aria-labelledby="candidacy-heading">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-label">Is It Right For You?</span>
                    <h2 class="heading-lg" id="candidacy-heading">Who is a good candidate?</h2>
                    <p class="section-intro">The balloon suits patients in a specific BMI range, or those wanting a non-permanent trial before considering surgery.</p>
                </div>

                <div class="candidacy-grid">
                    <div class="candidacy-card candidacy-card--good" data-aos="fade-up">
                        <h3><i class="fal fa-check-circle"></i> Best suited for</h3>
                        <ul>
                            <li>BMI of <strong>27–35</strong> — too low for bariatric surgery but struggling with diet alone</li>
                            <li>Patients not ready (or eligible) for permanent surgery</li>
                            <li>Those wanting a non-surgical kick-start to weight loss</li>
                            <li>Pre-bariatric weight loss to make subsequent surgery safer</li>
                            <li>Committed to dietitian follow-up during the 6-month window</li>
                        </ul>
                    </div>
                    <div class="candidacy-card candidacy-card--avoid" data-aos="fade-up" data-aos-delay="100">
                        <h3><i class="fal fa-exclamation-circle"></i> Not suitable if</h3>
                        <ul>
                            <li>Previous bariatric or stomach surgery</li>
                            <li>Large hiatus hernia or severe reflux disease</li>
                            <li>Pregnant or planning pregnancy during the 6-month period</li>
                            <li>Active stomach ulcer, gastritis or use of anticoagulants</li>
                            <li>Looking for permanent weight loss — surgery is more durable</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== FAQ ===================== -->
        <section class="section faq-section" aria-labelledby="faq-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">FAQs</span>
                    <h2 class="heading-lg" id="faq-heading">Stomach Balloon — Frequently Asked Questions</h2>
                </div>

                <div class="faq-list">
                    <details class="faq-item" data-aos="fade-up">
                        <summary>How much weight will I lose?</summary>
                        <div class="faq-item__body">
                            <p>Most patients lose <strong>10–15% of total body weight</strong> during the 6 months. A 100kg patient typically reaches 85–90kg by the time the balloon is removed. Long-term maintenance after removal depends on diet and exercise habits — the balloon is a kick-start, not a permanent solution.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="60">
                        <summary>Will it hurt?</summary>
                        <div class="faq-item__body">
                            <p>The procedure itself is painless under sedation. The first <strong>3–5 days</strong> after placement are uncomfortable — nausea, cramping, sometimes vomiting — as your stomach adjusts. We provide anti-emetics and antacids. After the first week most patients feel completely normal.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="120">
                        <summary>How is it removed?</summary>
                        <div class="faq-item__body">
                            <p>By a second short endoscopy at the 6-month mark. The balloon is deflated and removed via the mouth — typically a 15-minute procedure under light sedation. Some patients combine balloon removal with their next visit, others have it done in the UK by a local endoscopist.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="180">
                        <summary>Is the swallowable Allurion balloon different?</summary>
                        <div class="faq-item__body">
                            <p>Yes — the Allurion balloon is swallowed as a capsule (no endoscopy), inflates inside the stomach, and is naturally passed after ~16 weeks. It's a separate product line; we offer it for patients who want to avoid even light sedation. Ask your patient coordinator for a comparison.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="240">
                        <summary>What happens if I regain weight after removal?</summary>
                        <div class="faq-item__body">
                            <p>Some weight regain is common — typically 30–50% of what was lost — unless dietary changes are sustained. Many patients use the balloon as a stepping stone to bariatric surgery once they've demonstrated they can lose and maintain weight. Our dietitian follow-up continues for 12 months post-removal.</p>
                        </div>
                    </details>
                </div>
            </div>
        </section>

        <!-- ===================== ENQUIRY FORM (REV-01) ===================== -->
        <section class="section contact-section" aria-labelledby="contact-form-heading">
            <div class="container">
                <div class="contact-form-wrap" data-aos="fade-up">
                    <?php
                    $lead_form_back      = '/stomach-balloon';
                    $lead_form_preselect = 'stomach-balloon';
                    $lead_form_heading   = 'Book your free stomach balloon consultation';
                    $lead_form_intro     = 'Send your details and a UK patient coordinator will reply with honest advice and a personalised quote — no pressure, no sales calls.';
                    require __DIR__ . '/../includes/lead-form.php';
                    ?>
                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Curious if the balloon is right for you?</span>
                    <h2 class="heading-lg" id="cta-heading">Book your free consultation</h2>
                    <p>10-minute call, no obligation. We'll review your BMI, goals and history — and recommend balloon, surgery, or neither honestly.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="#contact-form" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
                </div>
            </div>
        </section>

    </main>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "MedicalProcedure",
      "name": "Gastric Balloon (Intragastric Balloon)",
      "alternateName": "Stomach Balloon",
      "procedureType": "https://schema.org/TherapeuticProcedure",
      "bodyLocation": "Stomach",
      "preparation": "Consultation and a basic health assessment; no surgical pre-operation is required for this non-surgical procedure.",
      "howPerformed": "A soft silicone balloon is placed endoscopically (through the mouth) and filled to partially occupy the stomach — no incisions, no surgery, and same-day discharge.",
      "followup": "The balloon stays in place for 6–12 months depending on the type, then is deflated and removed endoscopically, with dietitian support provided throughout.",
      "url": "<?= e($page_canonical) ?>",
      "provider": {
        "@type": "MedicalClinic",
        "name": "<?= e(SITE_NAME) ?>",
        "url": "<?= e(SITE_URL) ?>"
      }
    }
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
