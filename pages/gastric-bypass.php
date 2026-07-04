<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/packages.php';

$bypassFrom = package_cheapest_for_surgery(32);

$page_title       = 'Gastric Bypass in Istanbul from ' . package_format((int)($bypassFrom ?: 2600)) . ' | ' . SITE_NAME;
$page_description = 'Roux-en-Y gastric bypass in Istanbul — powerful, long-term weight loss for higher BMI or type 2 diabetes. UK-registered, all-inclusive packages from ' . package_format((int)($bypassFrom ?: 2600)) . '.';
$page_canonical   = SITE_URL . '/gastric-bypass';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => "Treatments", "url" => "/#treatments-heading"],
    ["name" => 'Gastric Bypass'],
];

$packages = package_list();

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
                        <li aria-current="page">Gastric Bypass</li>
                    </ol>
                </nav>

                <div class="treatment-hero__grid">

                    <div class="treatment-hero__copy" data-aos="fade-right">
                        <span class="section-label">Roux-en-Y Gastric Bypass</span>
                        <h1 class="heading-xl">Gastric Bypass <em>Surgery in Istanbul</em></h1>
                        <p class="lead">
                            The gold standard for higher BMI patients and those with type 2 diabetes. Powerful, durable weight loss of <strong>80–90% of excess weight</strong> — performed laparoscopically by surgeons with 30+ years of experience.
                        </p>

                        <?php if ($bypassFrom !== null): ?>
                        <div class="treatment-hero__price">
                            <span class="treatment-hero__price-from">All-inclusive package from</span>
                            <strong><?= e(package_format($bypassFrom)) ?></strong>
                            <span class="treatment-hero__price-meta">surgery · hospital · transfers · aftercare</span>
                        </div>
                        <?php endif; ?>

                        <div class="hero__cta">
                            <a href="#contact-form" class="btn btn--primary btn--lg">Get Free Consultation</a>
                            <a href="<?= WHATSAPP_URL ?>?text=Hello%2C%20I%27m%20interested%20in%20gastric%20bypass%20surgery."
                               class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">
                                WhatsApp Us
                            </a>
                        </div>

                        <ul class="treatment-hero__stats" role="list">
                            <li><strong>80–90%</strong><span>Excess weight loss</span></li>
                            <li><strong>2–3 hours</strong><span>Operation time</span></li>
                            <li><strong>4–5 nights</strong><span>Hospital stay</span></li>
                            <li><strong>6–8 weeks</strong><span>Full recovery</span></li>
                        </ul>
                    </div>

                    <div class="treatment-hero__image" data-aos="fade-left" data-aos-delay="100">
                        <img src="<?= CDN_URL ?>/assets/img/treatments/gastric-bypass.webp"
                             alt="Gastric bypass — small pouch with intestinal reroute"
                             width="800" height="900"
                             fetchpriority="high"
                             decoding="async">
                        <div class="treatment-hero__badge" aria-hidden="true">
                            <i class="fal fa-exchange"></i>
                            <span>Roux-en-Y Bypass</span>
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
                        <h2 class="heading-lg" id="overview-heading">A smaller stomach <em>and</em> a shorter intestine</h2>
                        <p class="lead">
                            Gastric bypass — formally <em>Roux-en-Y gastric bypass</em> — does two things at once: it creates a small upper-stomach pouch (about an egg's size), and reroutes the small intestine so food bypasses a portion of it. Less food eaten, fewer calories absorbed.
                        </p>
                        <p>
                            The combination produces the deepest, most reliable long-term weight loss of any standard bariatric procedure — and is the procedure of choice when type 2 diabetes is the priority concern, with <strong>80–90% diabetes remission</strong> at 12 months.
                        </p>
                    </div>
                    <div class="overview-grid__highlights" data-aos="fade-up" data-aos-delay="100">
                        <div class="overview-highlight">
                            <i class="fal fa-route"></i>
                            <h3>Restrictive + malabsorptive</h3>
                            <p>Smaller pouch limits intake; rerouted intestine reduces calorie absorption.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-vials"></i>
                            <h3>Hormonal &amp; metabolic effect</h3>
                            <p>Powerful effect on appetite hormones and insulin sensitivity — often resolves T2D before significant weight loss.</p>
                        </div>
                        <div class="overview-highlight">
                            <i class="fal fa-undo"></i>
                            <h3>Technically reversible</h3>
                            <p>Unlike the sleeve, the bypass can be undone or revised in rare cases — though almost never required.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== HOW IT WORKS ===================== -->
        <section class="section section--off-white steps-section" aria-labelledby="steps-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">How It Works</span>
                    <h2 class="heading-lg" id="steps-heading">The procedure, step by step</h2>
                    <p class="section-intro">Keyhole surgery, two to three hours. Here's what happens.</p>
                </div>

                <ol class="steps-list">
                    <li class="step-item" data-aos="fade-up">
                        <span class="step-item__num">01</span>
                        <div class="step-item__body">
                            <h3>General anaesthesia &amp; keyhole entry</h3>
                            <p>Under full general anaesthetic, 5–6 small (5–12 mm) incisions are made and the laparoscope and instruments inserted.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="80">
                        <span class="step-item__num">02</span>
                        <div class="step-item__body">
                            <h3>Small stomach pouch created</h3>
                            <p>The top of the stomach is divided to create a small pouch of ~30 ml. The rest of the stomach stays in place but is bypassed.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="160">
                        <span class="step-item__num">03</span>
                        <div class="step-item__body">
                            <h3>Small intestine divided &amp; rerouted</h3>
                            <p>The jejunum is divided ~50 cm below the duodenum. The lower (Roux) limb is brought up and connected directly to the new pouch.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="240">
                        <span class="step-item__num">04</span>
                        <div class="step-item__body">
                            <h3>Second connection (Y junction)</h3>
                            <p>The bypassed limb is reconnected to the Roux limb further down, forming a "Y" — restoring digestive-juice flow while keeping food bypassing the upper intestine.</p>
                        </div>
                    </li>
                    <li class="step-item" data-aos="fade-up" data-aos-delay="320">
                        <span class="step-item__num">05</span>
                        <div class="step-item__body">
                            <h3>Leak tests, closure &amp; recovery</h3>
                            <p>Both anastomoses are pressure-tested. Incisions closed. Total operating time <strong>2–3 hours</strong>. Four to five nights in hospital follow.</p>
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
                    <p class="section-intro">Bypass is usually preferred over sleeve in three specific scenarios — your free consultation confirms which procedure fits.</p>
                </div>

                <div class="candidacy-grid">
                    <div class="candidacy-card candidacy-card--good" data-aos="fade-up">
                        <h3><i class="fal fa-check-circle"></i> Best suited for</h3>
                        <ul>
                            <li>BMI of <strong>40 or above</strong>, especially with comorbidities</li>
                            <li>Type 2 diabetes — bypass has higher remission rates than sleeve</li>
                            <li>Severe gastro-oesophageal reflux (GERD) — bypass relieves it; sleeve can worsen it</li>
                            <li>Patients who have regained weight after sleeve (revision)</li>
                            <li>Patients aged 18–65, committed to lifelong supplements and follow-up</li>
                        </ul>
                    </div>
                    <div class="candidacy-card candidacy-card--avoid" data-aos="fade-up" data-aos-delay="100">
                        <h3><i class="fal fa-exclamation-circle"></i> Not suitable if</h3>
                        <ul>
                            <li>Crohn's disease or other inflammatory bowel disease</li>
                            <li>Unable to commit to daily multivitamins and B12 supplementation for life</li>
                            <li>Severe iron deficiency or chronic anaemia that can't be managed</li>
                            <li>Pregnant or planning pregnancy within 18 months of surgery</li>
                            <li>Active substance abuse or untreated severe mental health conditions</li>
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
                    <h2 class="heading-lg heading--white" id="benefits-heading">Why patients choose bypass</h2>
                </div>

                <div class="grid grid--3 benefits-grid">
                    <div class="benefit-card" data-aos="fade-up">
                        <i class="fal fa-weight-hanging"></i>
                        <h3>80–90% excess weight loss</h3>
                        <p>Deepest, most durable loss of any standard bariatric procedure. Plateaus typically not seen until year 2.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="80">
                        <i class="fal fa-syringe"></i>
                        <h3>90% T2D remission</h3>
                        <p>Most patients off diabetes medication within weeks — well before significant weight loss.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="160">
                        <i class="fal fa-fire"></i>
                        <h3>GERD eliminated</h3>
                        <p>Reflux symptoms resolve in 90%+ of patients. The procedure of choice for patients with severe heartburn.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="240">
                        <i class="fal fa-heart"></i>
                        <h3>Hypertension &amp; cholesterol</h3>
                        <p>Two-thirds of patients normalise BP without medication; LDL cholesterol typically drops 30–40%.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="320">
                        <i class="fal fa-bed"></i>
                        <h3>Sleep apnoea resolved</h3>
                        <p>Vast majority of patients no longer need CPAP within 12 months.</p>
                    </div>
                    <div class="benefit-card" data-aos="fade-up" data-aos-delay="400">
                        <i class="fal fa-brain"></i>
                        <h3>Quality of life</h3>
                        <p>Mobility, sleep, mental health and sociability scores all rise sharply in the first year.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== RECOVERY TIMELINE ===================== -->
        <section class="section timeline-section" aria-labelledby="timeline-heading">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-label">Recovery Timeline</span>
                    <h2 class="heading-lg" id="timeline-heading">Week by week, from Istanbul to your new life</h2>
                </div>

                <ol class="timeline">
                    <li class="timeline__item" data-aos="fade-up">
                        <span class="timeline__marker">Day 0</span>
                        <div class="timeline__body">
                            <h3>Surgery day</h3>
                            <p>Operation under general anaesthesia (2–3 hours). You wake in recovery within an hour and stand up the same evening with nurse support.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="60">
                        <span class="timeline__marker">Day 1–4</span>
                        <div class="timeline__body">
                            <h3>Hospital observation</h3>
                            <p>Four nights of monitoring. Leak tests, pain management, walking, sipping water then clear liquids. Daily dietitian and nurse visits.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="120">
                        <span class="timeline__marker">Day 5–8</span>
                        <div class="timeline__body">
                            <h3>Discharge &amp; fly home</h3>
                            <p>Hotel rest then VIP transfer to the airport. You fly home on a strict liquid diet — UK coordinator on WhatsApp throughout.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="180">
                        <span class="timeline__marker">Week 3–4</span>
                        <div class="timeline__body">
                            <h3>Puréed foods</h3>
                            <p>Clear liquids → full liquids → puréed foods. Office-based work usually possible from week 3. No heavy lifting until week 6.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="240">
                        <span class="timeline__marker">Week 5–6</span>
                        <div class="timeline__body">
                            <h3>Soft foods &amp; gentle activity</h3>
                            <p>Soft, well-chewed protein-rich foods. Walking and swimming. Daily multivitamins, B12 and iron from week 4 onwards.</p>
                        </div>
                    </li>
                    <li class="timeline__item" data-aos="fade-up" data-aos-delay="300">
                        <span class="timeline__marker">Month 2+</span>
                        <div class="timeline__body">
                            <h3>Solid foods &amp; full activity</h3>
                            <p>Small (75–150g) solid meals. Resume full exercise. Dietitian check-ins at 3, 6 and 12 months — and lifelong B12 supplementation.</p>
                        </div>
                    </li>
                </ol>

                <div class="medical-disclaimer">
                    <p><strong>Note.</strong> Bypass requires <strong>lifelong supplementation</strong> of B12, iron, calcium and a daily multivitamin. Your UK patient coordinator and dietitian will provide a personalised plan. This content is for informational purposes only and does not constitute medical advice.</p>
                </div>
            </div>
        </section>

        <!-- ===================== PRICING ===================== -->
        <?php if ($packages): ?>
        <section class="section section--off-white pricing-band" aria-labelledby="pricing-band-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Transparent Pricing</span>
                    <h2 class="heading-lg" id="pricing-band-heading">All-inclusive gastric bypass packages</h2>
                    <p class="section-intro">Three tiers, no hidden extras. Live GBP pricing — updated from our CRM.</p>
                </div>

                <div class="pricing-band__grid">
                    <?php
                    $desired = ['Safe Start', 'Safe Progress', 'Safe Complete'];
                    usort($packages, fn($a, $b) => array_search($a['title'], $desired, true) <=> array_search($b['title'], $desired, true));
                    foreach ($packages as $i => $pkg):
                        $disc    = package_discount_price($pkg, 32);
                        $reg     = package_regular_price($pkg, 32);
                        $deposit = package_deposit($pkg, 32);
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
                    <h2 class="heading-lg" id="faq-heading">Gastric Bypass — Frequently Asked Questions</h2>
                </div>

                <div class="faq-list">
                    <details class="faq-item" data-aos="fade-up">
                        <summary>Sleeve or bypass — which is better?</summary>
                        <div class="faq-item__body">
                            <p>For most patients with BMI 30–40 and no major comorbidities, gastric sleeve is enough and slightly safer. Bypass is preferred when BMI is 40+, when type 2 diabetes is the priority, or when severe reflux makes the sleeve inadvisable. Your free consultation includes a personalised recommendation.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="60">
                        <summary>What's the long-term success rate?</summary>
                        <div class="faq-item__body">
                            <p>At 10 years, gastric bypass patients typically maintain <strong>60–70%</strong> of their initial excess weight loss — the best long-term durability of any bariatric procedure. Strict adherence to supplements and follow-up is the single biggest predictor of success.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="120">
                        <summary>Do I have to take vitamins forever?</summary>
                        <div class="faq-item__body">
                            <p>Yes. Bypass reduces absorption of iron, calcium, vitamin D and especially B12. You'll need a daily multivitamin, B12 injection or sublingual tablet, calcium with vitamin D, and (for women) iron. Skipping these long-term causes anaemia and bone loss.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="180">
                        <summary>What is "dumping syndrome"?</summary>
                        <div class="faq-item__body">
                            <p>Eating refined sugar or fatty food after a bypass can cause rapid emptying into the small intestine, leading to nausea, sweating, palpitations and diarrhoea. It's an unpleasant but useful behavioural deterrent and resolves once you adjust your diet.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="240">
                        <summary>Can it be reversed?</summary>
                        <div class="faq-item__body">
                            <p>Technically yes — though reversal is performed in fewer than 1% of cases. The pouch and bypass can be undone surgically if medically necessary. In practice, almost no patient requests reversal once the benefits are felt.</p>
                        </div>
                    </details>
                    <details class="faq-item" data-aos="fade-up" data-aos-delay="300">
                        <summary>How does it compare to NHS bypass?</summary>
                        <div class="faq-item__body">
                            <p>The surgery itself is identical — same Roux-en-Y technique, same evidence base. Differences are in waiting time (NHS routinely 2–3+ years for eligible patients vs weeks in Istanbul), surgeon volume (our team performs 1000+ bariatric ops per year), and total cost.</p>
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
                    $lead_form_back      = '/gastric-bypass';
                    $lead_form_preselect = 'gastric-bypass';
                    $lead_form_heading   = 'Book your free gastric bypass consultation';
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
                    <h2 class="heading-lg" id="cta-heading">Book your free consultation</h2>
                    <p>Honest, surgeon-led advice on whether bypass is right for you. No obligation, no sales calls.</p>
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
      "name": "Roux-en-Y Gastric Bypass",
      "alternateName": "RYGB",
      "procedureType": "https://schema.org/SurgicalProcedure",
      "bodyLocation": "Stomach and small intestine",
      "preparation": "Pre-operative blood tests, ultrasound, endoscopy and consultations with cardiologist, anaesthesiologist, endocrinologist and psychologist.",
      "howPerformed": "Laparoscopic (keyhole) surgery under general anaesthesia. A small ~30ml stomach pouch is created and the jejunum rerouted to bypass part of the upper intestine, forming a Roux-en-Y configuration.",
      "followup": "4–5 nights in hospital, liquid 2 weeks, puréed 2 weeks, soft 2 weeks, normal solids from month 2. Lifelong B12, iron, calcium and multivitamin supplementation. Dietitian follow-up at 3, 6, 12 months and yearly thereafter.",
      "url": "<?= e($page_canonical) ?>",
      "provider": {
        "@type": "MedicalClinic",
        "name": "<?= e(SITE_NAME) ?>",
        "url": "<?= e(SITE_URL) ?>"
      }
    }
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
