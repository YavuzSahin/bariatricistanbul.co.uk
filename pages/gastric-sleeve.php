<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/packages.php';

$sleeveFrom   = package_cheapest_for_surgery(3);

$page_title       = 'Gastric Sleeve in Istanbul from ' . package_format((int)($sleeveFrom ?: 2000)) . ' | ' . SITE_NAME;
$page_description = 'Expert gastric sleeve (sleeve gastrectomy) surgery in Istanbul. UK-registered company, 30+ years experience, 5-star hospital. All-inclusive packages from ' . package_format((int)($sleeveFrom ?: 2000)) . '.';
$page_canonical   = SITE_URL . '/gastric-sleeve';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => "Treatments", "url" => "/#treatments-heading"],
    ["name" => 'Gastric Sleeve'],
];

// Live pricing for this specific surgery
$packages     = package_list();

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
                        <li aria-current="page">Gastric Sleeve</li>
                    </ol>
                </nav>

                <div class="treatment-hero__grid">

                    <div class="treatment-hero__copy" data-aos="fade-right">
                        <span class="section-label">Sleeve Gastrectomy · Most Popular</span>
                        <h1 class="heading-xl">Gastric Sleeve <em>Surgery in Istanbul</em></h1>
                        <p class="lead">
                            Lose 70–80% of your excess weight with the world's most popular bariatric procedure. Performed laparoscopically in our JCI-accredited Istanbul hospital by surgeons with 30+ years of experience — all-inclusive, with full UK aftercare.
                        </p>

                        <?php if ($sleeveFrom !== null): ?>
                        <div class="treatment-hero__price">
                            <span class="treatment-hero__price-from">All-inclusive package from</span>
                            <strong><?= e(package_format($sleeveFrom)) ?></strong>
                            <span class="treatment-hero__price-meta">surgery · hospital · transfers · aftercare</span>
                        </div>
                        <?php endif; ?>

                        <div class="hero__cta">
                            <a href="#contact-form" class="btn btn--primary btn--lg">Get Free Consultation</a>
                            <a href="<?= WHATSAPP_URL ?>?text=Hello%2C%20I%27m%20interested%20in%20gastric%20sleeve%20surgery."
                               class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">
                                WhatsApp Us
                            </a>
                        </div>

                        <ul class="treatment-hero__stats" role="list">
                            <li><strong>70–80%</strong><span>Excess weight loss</span></li>
                            <li><strong>45–60 min</strong><span>Operation time</span></li>
                            <li><strong>3–4 nights</strong><span>Hospital stay</span></li>
                            <li><strong>4–6 weeks</strong><span>Full recovery</span></li>
                        </ul>
                    </div>

                    <div class="treatment-hero__image" data-aos="fade-left" data-aos-delay="100">
                        <img src="<?= CDN_URL ?>/assets/img/treatments/gastric-sleeve.webp"
                             alt="Gastric sleeve surgery — stomach silhouette with sleeve cut"
                             width="800" height="900"
                             fetchpriority="high"
                             decoding="async">
                        <div class="treatment-hero__badge" aria-hidden="true">
                            <i class="fal fa-stomach"></i>
                            <span>Sleeve Gastrectomy</span>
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
                        <h2 class="heading-lg" id="overview-heading">A smaller stomach, a slimmer you</h2>
                        <p class="lead">
                            Gastric sleeve surgery — clinically known as <em>sleeve gastrectomy</em> — permanently removes about <strong>80% of the stomach</strong>, leaving a banana-shaped "sleeve" that holds far less food. Crucially, it also removes the part of the stomach that produces <em>ghrelin</em>, the hunger hormone.
                        </p>
                        <p>
                            Result: you feel full faster, stay full longer, and lose weight steadily over 12–18 months — typically <strong>30–35% of your total body weight</strong>. It is the most performed bariatric procedure worldwide and the most studied for long-term safety.
                        </p>
                    </div>
                    <div class="overview-grid__highlights" data-aos="fade-up" data-aos-delay="100">
                        <div class="overview-highlight">
                            <i class="fal fa-clock"></i>
                            <h3>Permanent &amp; non-reversible</h3>
                            <p>Unlike a balloon or band, the sleeve is a permanent change with proven 10-year outcomes.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-shield-check"></i>
                            <h3>Laparoscopic / keyhole</h3>
                            <p>Performed via 4–5 small incisions, not open surgery. Same-day mobilisation; no large scar.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-microscope"></i>
                            <h3>Hormonally effective</h3>
                            <p>By removing the ghrelin-producing tissue, hunger drops within days — not just stomach capacity.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== HOW IT WORKS — STEPS ===================== -->
        <section class="section section--off-white steps-section" aria-labelledby="steps-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">How It Works</span>
                    <h2 class="heading-lg" id="steps-heading">The procedure, step by step</h2>
                    <p class="section-intro">A keyhole operation that takes under an hour. Here's exactly what happens.</p>
                </div>

                <ol class="steps-list">
                    <li class="step-item" data-aos="fade-up">
                        <span class="step-item__num">01</span>
                        <div class="step-item__body">
                            <h3>General anaesthesia &amp; keyhole entry</h3>
                            <p>Under general anaesthetic, the surgeon makes 4–5 small (5–10 mm) incisions in the upper abdomen and inserts a laparoscope (camera) plus surgical instruments.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="80">
                        <span class="step-item__num">02</span>
                        <div class="step-item__body">
                            <h3>Stomach is freed &amp; measured</h3>
                            <p>The greater curvature of the stomach is detached from supporting tissues. A bougie tube is placed inside the stomach to ensure the new sleeve is the correct calibre.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="160">
                        <span class="step-item__num">03</span>
                        <div class="step-item__body">
                            <h3>~80% of stomach removed &amp; stapled</h3>
                            <p>Using a surgical stapler, the surgeon vertically divides the stomach along the bougie, removing the larger, baggier portion. The remaining narrow sleeve is sealed with a triple staple line.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="240">
                        <span class="step-item__num">04</span>
                        <div class="step-item__body">
                            <h3>Leak test &amp; closure</h3>
                            <p>A pressure leak test confirms the new sleeve is sealed. Incisions are closed with dissolvable sutures. Total operating time: <strong>45–60 minutes</strong>.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="320">
                        <span class="step-item__num">05</span>
                        <div class="step-item__body">
                            <h3>Recovery &amp; discharge</h3>
                            <p>You wake in recovery within an hour and walk the same day. Three nights of hospital observation follow with dietitian, psychologist and nurse support before discharge.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ===================== CANDIDACY ===================== -->
        <section class="section candidacy-section" aria-labelledby="candidacy-heading">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-label">Is It Right For You?</span>
                    <h2 class="heading-lg" id="candidacy-heading">Who is a good candidate?</h2>
                    <p class="section-intro">A gastric sleeve is suitable for adults who have struggled to lose weight through diet and exercise alone. Your free consultation will assess your BMI, health history and goals.</p>
                </div>

                <div class="candidacy-grid">
                    <div class="candidacy-card candidacy-card--good" data-aos="fade-up">
                        <h3><i class="fal fa-check-circle"></i> Best suited for</h3>
                        <ul>
                            <li>BMI of <strong>30 or above</strong> (with comorbidities) or 35+</li>
                            <li>Failed long-term weight loss through diet and exercise</li>
                            <li>Patients with type 2 diabetes, hypertension or sleep apnoea</li>
                            <li>Aged 18–65 in general good health</li>
                            <li>Committed to lifelong dietary and lifestyle changes</li>
                        </ul>
                    </div>
                    <div class="candidacy-card candidacy-card--avoid" data-aos="fade-up" data-aos-delay="100">
                        <h3><i class="fal fa-exclamation-circle"></i> Not suitable if</h3>
                        <ul>
                            <li>Severe gastro-oesophageal reflux (GERD) — bypass may be better</li>
                            <li>Pregnant, breastfeeding or planning pregnancy within 18 months</li>
                            <li>Untreated severe mental health conditions or active substance abuse</li>
                            <li>Significant cardiac, pulmonary or hepatic disease</li>
                            <li>Unwilling to commit to long-term follow-up &amp; supplements</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== BENEFITS ===================== -->
        <section class="section section--navy benefits-section" aria-labelledby="benefits-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label section-label--white">Benefits</span>
                    <h2 class="heading-lg heading--white" id="benefits-heading">More than just weight loss</h2>
                </div>

                <div class="grid grid--3 benefits-grid">
                    <div class="benefit-card" data-aos="fade-up">
                        <i class="fal fa-weight-hanging"></i>
                        <h3>70–80% excess weight loss</h3>
                        <p>Steady, sustained loss over 12–18 months. Most patients reach their target weight within a year.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="80">
                        <i class="fal fa-heart-rate"></i>
                        <h3>Type 2 diabetes remission</h3>
                        <p>Around 60% of patients see complete remission of T2D within 12 months post-op.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="160">
                        <i class="fal fa-bed"></i>
                        <h3>Sleep apnoea resolved</h3>
                        <p>80%+ of patients with obstructive sleep apnoea no longer need CPAP after target weight is reached.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="240">
                        <i class="fal fa-tachometer-alt-fast"></i>
                        <h3>Blood pressure normalised</h3>
                        <p>Two-thirds of hypertensive patients reduce or stop their BP medication entirely.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="320">
                        <i class="fal fa-running"></i>
                        <h3>Joint &amp; mobility relief</h3>
                        <p>Knee, hip and back pain typically reduce dramatically as load drops. Many patients return to running and active sports.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="400">
                        <i class="fal fa-brain"></i>
                        <h3>Mental health uplift</h3>
                        <p>Self-confidence, sociability and depression scores improve markedly through year one and beyond.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== RECOVERY TIMELINE ===================== -->
        <section class="section timeline-section" aria-labelledby="timeline-heading">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-label">Recovery Timeline</span>
                    <h2 class="heading-lg" id="timeline-heading">From Istanbul to your new life — week by week</h2>
                </div>

                <ol class="timeline">
                    <li class="timeline__item" data-aos="fade-up">
                        <span class="timeline__marker">Day 0</span>
                        <div class="timeline__body">
                            <h3>Surgery day</h3>
                            <p>Operation under general anaesthesia. You wake in recovery within an hour and walk that same evening with nurse support.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="60">
                        <span class="timeline__marker">Day 1–3</span>
                        <div class="timeline__body">
                            <h3>Hospital observation</h3>
                            <p>Pain management, leak tests, walking, sipping water and clear liquids. Dietitian and psychologist visits begin.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="120">
                        <span class="timeline__marker">Day 4–7</span>
                        <div class="timeline__body">
                            <h3>Discharge &amp; fly home</h3>
                            <p>Hotel rest then your VIP transfer to the airport. You travel home on a strict liquid diet — your UK coordinator is on WhatsApp throughout.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="180">
                        <span class="timeline__marker">Week 2–4</span>
                        <div class="timeline__body">
                            <h3>Puréed foods</h3>
                            <p>Move from clear liquids to puréed foods (yogurt, blended soup, scrambled egg). Return to office-based work around week 2. No heavy lifting.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="240">
                        <span class="timeline__marker">Week 5–6</span>
                        <div class="timeline__body">
                            <h3>Soft foods &amp; exercise</h3>
                            <p>Soft, well-chewed foods (fish, tender chicken, soft veg). Gentle walking and swimming. Energy returns; weight loss is rapid.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="300">
                        <span class="timeline__marker">Month 2+</span>
                        <div class="timeline__body">
                            <h3>Normal solid foods &amp; full activity</h3>
                            <p>Solid, low-portion meals (75–150g). Resume full exercise. Continue dietitian check-ins every 3 months for the first year, then yearly for life.</p>
                        </div>
                    </li>
                </ol>

                <div class="medical-disclaimer">
                    <p><strong>Note.</strong> Recovery timelines vary. Your UK patient coordinator and surgical team will give you a personalised post-op plan. This content is for informational purposes only and does not constitute medical advice.</p>
                </div>
            </div>
        </section>

        <!-- ===================== PRICING (LIVE) ===================== -->
        <?php if ($packages): ?>
        <section class="section section--off-white pricing-band" aria-labelledby="pricing-band-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Transparent Pricing</span>
                    <h2 class="heading-lg" id="pricing-band-heading">All-inclusive gastric sleeve packages</h2>
                    <p class="section-intro">Three tiers, no hidden extras. Live GBP pricing — updated from our CRM.</p>
                </div>

                <div class="pricing-band__grid">
                    <?php
                    // Re-order: Safe Start → Safe Progress → Safe Complete
                    $desired = ['Safe Start', 'Safe Progress', 'Safe Complete'];
                    usort($packages, fn($a, $b) => array_search($a['title'], $desired, true) <=> array_search($b['title'], $desired, true));
                    foreach ($packages as $i => $pkg):
                        $disc    = package_discount_price($pkg, 3);
                        $reg     = package_regular_price($pkg, 3);
                        $deposit = package_deposit($pkg, 3);
                        if ($disc === null) continue;
                        $isFeat  = ($pkg['title'] === 'Safe Progress');
                    ?>
                    <article class="pricing-band__card <?= $isFeat ? 'is-featured' : '' ?>" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                        <?php if ($isFeat): ?><span class="pricing-band__ribbon">Most chosen</span><?php endif; ?>
                        <h3><?= e($pkg['title']) ?></h3>
                        <div class="pricing-band__price">
                            <?php if ($reg !== null && $reg > $disc): ?>
                                <s><?= e(package_format($reg)) ?></s>
                            <?php endif; ?>
                            <strong><?= e(package_format($disc)) ?></strong>
                        </div>
                        <?php if ($deposit !== null): ?>
                            <p class="pricing-band__deposit">Refundable deposit from <strong><?= e(package_format($deposit)) ?></strong></p>
                        <?php endif; ?>
                        <a href="/packages" class="btn btn--secondary btn--block">See what's included</a>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- ===================== FAQ ===================== -->
        <section class="section faq-section" aria-labelledby="faq-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">FAQs</span>
                    <h2 class="heading-lg" id="faq-heading">Gastric Sleeve — Frequently Asked Questions</h2>
                </div>

                <div class="faq-list">
                    <details class="faq-item" data-aos="fade-up">
                        <summary>How much weight will I lose?</summary>
                        <div class="faq-item__body">
                            <p>On average, gastric sleeve patients lose <strong>70–80% of their excess body weight</strong> in 12–18 months, equivalent to 30–35% of total body weight. A patient at 130 kg with a target of 75 kg would typically reach 80 kg by month 12 and stabilise around 75 kg by month 18.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="60">
                        <summary>Is the surgery safe?</summary>
                        <div class="faq-item__body">
                            <p>Gastric sleeve surgery has a serious-complication rate <strong>under 1%</strong> in high-volume centres — comparable to gallbladder removal. We perform 500+ sleeves annually in a JCI-accredited hospital with full ICU backup. Every patient sees a cardiologist, anaesthesiologist and endocrinologist before surgery.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="120">
                        <summary>How long is the hospital stay?</summary>
                        <div class="faq-item__body">
                            <p>Three nights, four days. You arrive Monday, have your pre-op tests and consultations on day 1, surgery on day 2, then two nights of monitoring before discharge to your hotel on day 4. UK patients typically fly home on day 5 or 6.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="180">
                        <summary>Can the surgery be reversed?</summary>
                        <div class="faq-item__body">
                            <p>No — the gastric sleeve is <strong>permanent and non-reversible</strong>. The portion of stomach that is removed cannot be replaced. If long-term complications arise (rare), it can be converted to a gastric bypass, but it cannot be undone.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="240">
                        <summary>What happens if I regain weight?</summary>
                        <div class="faq-item__body">
                            <p>Some weight regain (5–10 kg) is normal between years 2–5 as the stomach stretches slightly. With our 12-month dietitian follow-up and lifelong WhatsApp support, the vast majority of patients maintain at least 50% excess weight loss long-term. Persistent regain can be addressed with conversion to bypass.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="300">
                        <summary>Is it covered by the NHS?</summary>
                        <div class="faq-item__body">
                            <p>The NHS funds bariatric surgery in some cases for patients with BMI 35+ and serious comorbidities, but waiting lists routinely exceed 2–3 years. Choosing Istanbul means surgery within weeks, full attention from a senior surgical team, and a fraction of UK private pricing — with the safety net of a UK-registered company.</p>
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
                    $lead_form_back      = '/gastric-sleeve';
                    $lead_form_preselect = 'gastric-sleeve';
                    $lead_form_heading   = 'Book your free gastric sleeve consultation';
                    $lead_form_intro     = 'Send your details and a UK patient coordinator will reply with honest advice and an all-inclusive quote — no pressure, no sales calls.';
                    require __DIR__ . '/../includes/lead-form.php';
                    ?>
                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Ready to Take the Next Step?</span>
                    <h2 class="heading-lg" id="cta-heading">Book your free consultation today</h2>
                    <p>10-minute call with our UK patient coordinator. We'll assess your BMI, answer your questions, and send a personalised quote — no pressure.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="#contact-form" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
                </div>
            </div>
        </section>

    </main>

    <!-- ===================== Schema.org ===================== -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "MedicalProcedure",
      "name": "Gastric Sleeve Surgery (Sleeve Gastrectomy)",
      "alternateName": "Vertical Sleeve Gastrectomy",
      "procedureType": "https://schema.org/SurgicalProcedure",
      "bodyLocation": "Stomach",
      "preparation": "Pre-operative blood tests, ultrasound, endoscopy and consultations with cardiologist, anaesthesiologist, endocrinologist and psychologist.",
      "howPerformed": "Laparoscopic (keyhole) surgery under general anaesthesia. ~80% of the stomach is removed and the remaining narrow sleeve sealed with surgical staples.",
      "followup": "Three nights in hospital, then liquid diet 2 weeks, puréed 2 weeks, soft 2 weeks, normal solids from month 2. Dietitian follow-up at 3, 6, 12 months and yearly thereafter.",
      "url": "<?= e($page_canonical) ?>",
      "provider": {
        "@type": "MedicalClinic",
        "name": "<?= e(SITE_NAME) ?>",
        "url": "<?= e(SITE_URL) ?>"
      }
    }
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
