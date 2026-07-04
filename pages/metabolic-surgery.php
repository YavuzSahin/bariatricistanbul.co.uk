<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/packages.php';

// Metabolic surgery typically uses the bypass package
$priceFrom = package_cheapest_for_surgery(32);

$page_title       = 'Metabolic Surgery for Type 2 Diabetes | Istanbul — ' . SITE_NAME;
$page_description = 'Metabolic surgery in Istanbul — Roux-en-Y bypass or sleeve, performed to put type 2 diabetes into remission. UK-registered company. All-inclusive packages from ' . package_format((int)($priceFrom ?: 2600)) . '.';
$page_canonical   = SITE_URL . '/metabolic-surgery';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => "Treatments", "url" => "/#treatments-heading"],
    ["name" => 'Metabolic Surgery'],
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
                        <li aria-current="page">Metabolic Surgery</li>
                    </ol>
                </nav>

                <div class="treatment-hero__grid">

                    <div class="treatment-hero__copy" data-aos="fade-right">
                        <span class="section-label">For Type 2 Diabetes &amp; Metabolic Syndrome</span>
                        <h1 class="heading-xl">Metabolic <em>Surgery in Istanbul</em></h1>
                        <p class="lead">
                            More than just weight loss — bariatric surgery performed primarily to put <strong>type 2 diabetes into remission</strong>, lower blood pressure, normalise cholesterol and reverse fatty liver. The deepest, most durable non-pharmacological treatment for T2D in adults.
                        </p>

                        <?php if ($priceFrom !== null): ?>
                        <div class="treatment-hero__price">
                            <span class="treatment-hero__price-from">All-inclusive package from</span>
                            <strong><?= e(package_format($priceFrom)) ?></strong>
                            <span class="treatment-hero__price-meta">based on bypass · personalised quote</span>
                        </div>
                        <?php endif; ?>

                        <div class="hero__cta">
                            <a href="#contact-form" class="btn btn--primary btn--lg">Get Free Consultation</a>
                            <a href="<?= WHATSAPP_URL ?>?text=Hello%2C%20I%27m%20interested%20in%20metabolic%20surgery%20for%20diabetes."
                               class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">
                                WhatsApp Us
                            </a>
                        </div>

                        <ul class="treatment-hero__stats" role="list">
                            <li><strong>80–90%</strong><span>T2D remission</span></li>
                            <li><strong>~2 hours</strong><span>Operation time</span></li>
                            <li><strong>4–5 nights</strong><span>Hospital stay</span></li>
                            <li><strong>10+ years</strong><span>Durable outcomes</span></li>
                        </ul>
                    </div>

                    <div class="treatment-hero__image" data-aos="fade-left" data-aos-delay="100">
                        <img src="<?= CDN_URL ?>/assets/img/treatments/metabolic-surgery.webp"
                             alt="Metabolic surgery — glucose monitoring and surgical icons"
                             width="800" height="900"
                             fetchpriority="high"
                             decoding="async">
                        <div class="treatment-hero__badge" aria-hidden="true">
                            <i class="fal fa-heart-rate"></i>
                            <span>Diabetes Remission</span>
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
                        <h2 class="heading-lg" id="overview-heading">Surgery as treatment for diabetes</h2>
                        <p class="lead">
                            "Metabolic surgery" is a clinical term, not a separate procedure. It is gastric bypass (most commonly) or sleeve gastrectomy <strong>performed with the primary goal of treating type 2 diabetes and metabolic syndrome</strong>, rather than weight loss alone.
                        </p>
                        <p>
                            Major medical bodies — the ADA, IFSO, NICE — now endorse it for patients with T2D, even at lower BMIs (≥30) where standard bariatric criteria are not met. Most patients leave hospital off insulin and oral diabetes medication within days.
                        </p>
                    </div>
                    <div class="overview-grid__highlights" data-aos="fade-up" data-aos-delay="100">
                        <div class="overview-highlight">
                            <i class="fal fa-tint"></i>
                            <h3>Pre-weight-loss effect</h3>
                            <p>Blood sugar normalises within days of surgery, long before significant weight loss — a hormonal, not just mechanical, effect.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-flask"></i>
                            <h3>Hormonal rebalancing</h3>
                            <p>Bypassing the upper intestine alters incretin hormones (GLP-1, PYY) — the same family that drugs like Ozempic mimic, but durably.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-shield-check"></i>
                            <h3>Lower BMI threshold</h3>
                            <p>Eligible for adults with BMI ≥30 if T2D is uncontrolled — even when bariatric surgery wouldn't normally be offered.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== BENEFITS ===================== -->
        <section class="section section--navy benefits-section" aria-labelledby="benefits-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label section-label--white">Outcomes</span>
                    <h2 class="heading-lg heading--white" id="benefits-heading">What metabolic surgery delivers</h2>
                </div>

                <div class="grid grid--3 benefits-grid">
                    <div class="benefit-card" data-aos="fade-up">
                        <i class="fal fa-syringe"></i>
                        <h3>80–90% T2D remission</h3>
                        <p>Most patients off all diabetes medication within weeks. HbA1c normalises within 3 months.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="80">
                        <i class="fal fa-heart"></i>
                        <h3>Cardiovascular protection</h3>
                        <p>40% reduction in major cardiac events at 10 years vs medical therapy alone (STAMPEDE trial).</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="160">
                        <i class="fal fa-tachometer-alt-fast"></i>
                        <h3>Blood pressure normalised</h3>
                        <p>Two-thirds of hypertensive patients reduce or stop BP medication entirely within 6 months.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="240">
                        <i class="fal fa-liver"></i>
                        <h3>Fatty liver reversed</h3>
                        <p>NAFLD/NASH typically reverses within 12 months; liver inflammation markers normalise.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="320">
                        <i class="fal fa-pulse"></i>
                        <h3>Cholesterol &amp; triglycerides</h3>
                        <p>LDL drops 30–40%, triglycerides 50%+. Many patients off statins by year one.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="400">
                        <i class="fal fa-stopwatch"></i>
                        <h3>Long-term mortality cut</h3>
                        <p>Multiple studies show 30–40% reduction in 10-year all-cause mortality vs medical management.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== CANDIDACY ===================== -->
        <section class="section candidacy-section" aria-labelledby="candidacy-heading">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-label">Is It Right For You?</span>
                    <h2 class="heading-lg" id="candidacy-heading">Who is a good candidate?</h2>
                    <p class="section-intro">Metabolic surgery candidacy is broader than standard bariatric surgery — driven by diabetes control, not just BMI.</p>
                </div>

                <div class="candidacy-grid">
                    <div class="candidacy-card candidacy-card--good" data-aos="fade-up">
                        <h3><i class="fal fa-check-circle"></i> Best suited for</h3>
                        <ul>
                            <li>Type 2 diabetes <strong>uncontrolled by medication and lifestyle</strong></li>
                            <li>BMI ≥ 30 with T2D (lower than standard bariatric threshold)</li>
                            <li>HbA1c persistently &gt;7.5% despite max medical therapy</li>
                            <li>Multiple cardiovascular risk factors alongside T2D</li>
                            <li>Aged 18–65 in general good health</li>
                        </ul>
                    </div>
                    <div class="candidacy-card candidacy-card--avoid" data-aos="fade-up" data-aos-delay="100">
                        <h3><i class="fal fa-exclamation-circle"></i> Not suitable if</h3>
                        <ul>
                            <li>Type 1 diabetes — surgery does not address autoimmune insulin deficiency</li>
                            <li>Long-standing T2D with no remaining insulin production (C-peptide near zero)</li>
                            <li>Severe diabetic complications making surgery higher risk</li>
                            <li>Untreated severe mental health conditions or active substance abuse</li>
                            <li>Unable to commit to lifelong follow-up and supplements</li>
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
                    <h2 class="heading-lg" id="faq-heading">Metabolic Surgery — Frequently Asked Questions</h2>
                </div>

                <div class="faq-list">
                    <details class="faq-item" data-aos="fade-up">
                        <summary>Is this different from gastric bypass?</summary>
                        <div class="faq-item__body">
                            <p>The operation is the same — almost always Roux-en-Y bypass. The difference is in the <em>indication</em>: when surgery is performed primarily to treat type 2 diabetes (not just for weight loss), it is called "metabolic surgery". Same surgery, different clinical goal.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="60">
                        <summary>Will my diabetes really go away?</summary>
                        <div class="faq-item__body">
                            <p>For most patients with T2D of less than 10 years and remaining insulin production, surgery puts diabetes into <strong>complete remission</strong> — meaning normal HbA1c without medication. The shorter your diabetes history and the higher your C-peptide, the better the odds.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="120">
                        <summary>What if I'm on insulin?</summary>
                        <div class="faq-item__body">
                            <p>Insulin use is not a contraindication. Many of our patients arrive on insulin and leave hospital off it entirely within a week. The key question is whether your pancreas still produces some insulin (measured by C-peptide) — your pre-op tests confirm this.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="180">
                        <summary>How does it compare to Ozempic / GLP-1 drugs?</summary>
                        <div class="faq-item__body">
                            <p>GLP-1 drugs (semaglutide, tirzepatide) mimic the same hormones that metabolic surgery elevates naturally. Surgery's effect is deeper and durable for life; drugs work only while taken (and cost £200–£300/month indefinitely). Many patients combine the two during preparation.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="240">
                        <summary>Will I still need to monitor my blood sugar?</summary>
                        <div class="faq-item__body">
                            <p>Yes, especially for the first 6–12 months. Many patients can stop testing daily once HbA1c stabilises in the normal range. Your UK coordinator and our endocrinologist will give a personalised monitoring plan.</p>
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
                    $lead_form_back      = '/metabolic-surgery';
                    $lead_form_preselect = 'metabolic-surgery';
                    $lead_form_heading   = 'Book your free metabolic consultation';
                    $lead_form_intro     = 'Send your details and a UK patient coordinator will review your diabetes history and reply with honest advice — no pressure, no sales calls.';
                    require __DIR__ . '/../includes/lead-form.php';
                    ?>
                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Take Control of Your Diabetes</span>
                    <h2 class="heading-lg" id="cta-heading">Book a free metabolic consultation</h2>
                    <p>10-minute call. We'll review your HbA1c history, current medication, and whether metabolic surgery is the right step.</p>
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
      "name": "Metabolic Surgery for Type 2 Diabetes",
      "alternateName": "Diabetes Surgery",
      "procedureType": "https://schema.org/SurgicalProcedure",
      "bodyLocation": "Stomach and small intestine",
      "preparation": "Pre-operative blood tests, endoscopy and consultations with the surgical, endocrinology and anaesthetic team to assess metabolic and diabetic status.",
      "howPerformed": "Laparoscopic (keyhole) surgery under general anaesthesia that alters the stomach and small intestine to improve hormonal control of blood sugar and support long-term type 2 diabetes remission.",
      "followup": "Hospital stay followed by a staged diet, with dietitian follow-up at 3, 6 and 12 months and yearly thereafter, monitoring blood sugar and metabolic markers.",
      "url": "<?= e($page_canonical) ?>",
      "provider": {
        "@type": "MedicalClinic",
        "name": "<?= e(SITE_NAME) ?>",
        "url": "<?= e(SITE_URL) ?>"
      }
    }
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
