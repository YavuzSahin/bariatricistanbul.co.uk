<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/packages.php';

// Live pricing teaser — cheapest discounted price per surgery across all packages
$priceSleeve  = package_cheapest_for_surgery(3);    // Gastric Sleeve
$priceMini    = package_cheapest_for_surgery(4);    // Mini Bypass
$priceBypass  = package_cheapest_for_surgery(32);   // Roux-en-Y Bypass
$priceFromAll = array_filter([$priceSleeve, $priceMini, $priceBypass]);
$priceFromAll = $priceFromAll ? min($priceFromAll) : null;

$page_title       = 'Bariatric Istanbul UK | Gastric Sleeve & Bypass Surgery in Istanbul';
$page_description = 'Expert bariatric surgery in Istanbul from £2,499. Gastric sleeve, gastric bypass & metabolic surgery. UK-registered company, 30+ years experience, all-inclusive packages.';
$page_canonical   = SITE_URL . '/';

// Inline consultation form — read flash if user just submitted
$flash       = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);
$form_status = $flash['status']  ?? null;
$form_msg    = $flash['message'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

    <main id="main-content">

        <!-- ===================== HERO ===================== -->
        <section class="hero hero--home">
            <div class="container hero__inner">
                <div class="hero__content" data-aos="fade-right" data-aos-duration="800">
                    <span class="section-label">UK-Trusted Bariatric Surgery</span>
                    <h1 class="heading-xl">
                        Transform Your Life
                        <em>in Istanbul</em>
                    </h1>
                    <p class="hero__lead">
                        Expert gastric sleeve, bypass and metabolic surgery — carried out by surgeons with 30+ years of experience, in a 5-star Istanbul hospital. All-inclusive packages from <strong>£2,000</strong>.
                    </p>
                    <div class="hero__cta">
                        <a href="#consultation" class="btn btn--primary btn--lg">Get Free Consultation</a>
                        <a href="<?= WHATSAPP_URL ?>?text=Hello%2C%20I%27d%20like%20to%20enquire%20about%20weight%20loss%20surgery."
                           class="btn btn--whatsapp btn--lg"
                           target="_blank"
                           rel="noopener">
                            WhatsApp Us
                        </a>
                    </div>
                    <p class="hero__note">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        Free consultation &nbsp;&nbsp;
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        No obligation &nbsp;&nbsp;
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        UK patient support
                    </p>
                </div>
                <div class="hero__image" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                    <img src="<?= CDN_URL ?>/assets/img/slider-img.webp"
                         alt="Bariatric Istanbul UK — surgeons in operating theatre"
                         width="1200" height="900"
                         fetchpriority="high"
                         decoding="async">
                    <div class="hero__image-badge" aria-hidden="true">
                        <strong>4.9 ★</strong>
                        <span>Trustpilot</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== INLINE CONSULTATION ===================== -->
        <section class="consultation" id="consultation" aria-labelledby="consultation-heading">
            <div class="container">
                <div class="consultation__grid">

                    <aside class="consultation__copy" data-aos="fade-right">
                        <span class="section-label">Free Consultation</span>
                        <h2 class="heading-lg" id="consultation-heading">Talk to our UK patient team</h2>
                        <p>No pressure, no sales calls — just honest answers about gastric sleeve, bypass and metabolic surgery, your eligibility, and an all-inclusive quote.</p>
                        <a href="<?= WHATSAPP_URL ?>" class="consultation__whatsapp" target="_blank" rel="noopener">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span><?= e(PHONE) ?></span>
                        </a>
                        <ul class="consultation__perks" role="list">
                            <li>Reply within 5 minutes</li>
                            <li>UK-registered company · No. <?= e(COMPANY_NUMBER) ?></li>
                            <li>30+ years of surgeon experience</li>
                        </ul>
                    </aside>

                    <div class="consultation__form-wrap" data-aos="fade-left" data-aos-delay="150">

                        <?php if ($form_status === 'success'): ?>
                            <div class="form-status form-status--success" role="status" aria-live="polite">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 12 15 16 10"/></svg>
                                <div>
                                    <strong>Message sent</strong>
                                    <p><?= e($form_msg) ?></p>
                                </div>
                            </div>
                        <?php elseif ($form_status === 'error'): ?>
                            <div class="form-status form-status--error" role="alert" aria-live="assertive">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                <div>
                                    <strong>Something went wrong</strong>
                                    <p><?= e($form_msg ?: 'Please review the form and try again.') ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form class="consultation__form contact-form" action="/submit-form" method="POST" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="_back" value="/">

                            <div class="form__honeypot" aria-hidden="true">
                                <label for="hp-website">Leave empty</label>
                                <input type="text" id="hp-website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form__row form__row--2">
                                <div class="form__group">
                                    <label class="form__label" for="h-name">Full name <span aria-hidden="true">*</span></label>
                                    <input type="text" id="h-name" name="name" class="form__input" autocomplete="name" required minlength="2" maxlength="80">
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="h-email">Email <span aria-hidden="true">*</span></label>
                                    <input type="email" id="h-email" name="email" class="form__input" autocomplete="email" required>
                                </div>
                            </div>

                            <div class="form__row form__row--2">
                                <div class="form__group">
                                    <label class="form__label" for="h-phone">Phone <span aria-hidden="true">*</span></label>
                                    <input type="tel" id="h-phone" name="phone" class="form__input form__tel" autocomplete="tel" required>
                                    <input type="hidden" name="full_phone" value="">
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="h-service">Treatment <span aria-hidden="true">*</span></label>
                                    <select id="h-service" name="service" class="form__input form__select" required>
                                        <option value="">Please choose…</option>
                                        <option value="gastric-sleeve">Gastric Sleeve</option>
                                        <option value="gastric-bypass">Gastric Bypass</option>
                                        <option value="metabolic-surgery">Metabolic Surgery</option>
                                        <option value="stomach-balloon">Stomach Balloon</option>
                                        <option value="not-sure">Not sure yet</option>
                                        <option value="other">Other / General enquiry</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="h-gender">Gender <span class="form__label-optional">(optional)</span></label>
                                <select id="h-gender" name="gender" class="form__input form__select">
                                    <option value="0">Prefer not to say</option>
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                </select>
                            </div>

                            <div class="form__group form__group--checkbox">
                                <input type="checkbox" id="h-consent" name="consent" value="1" required>
                                <label for="h-consent">
                                    I agree to be contacted about my enquiry and have read the <a href="/privacy-policy">privacy policy</a>.
                                </label>
                            </div>

                            <button type="submit" class="btn btn--primary btn--lg btn--block">Send My Enquiry</button>
                            <p class="contact-form__footnote">We respect your privacy. Your details are used only to respond — never shared.</p>
                        </form>
                    </div>

                </div>
            </div>
        </section>

        <!-- ===================== WHO WE ARE ===================== -->
        <section class="whoweare" aria-labelledby="whoweare-heading">
            <div class="container">
                <div class="whoweare__grid">
                    <div class="whoweare__copy" data-aos="fade-right">
                        <span class="section-label">Who We Are</span>
                        <h2 class="heading-lg" id="whoweare-heading">A UK Limited Company — Surgery in Istanbul</h2>
                        <p class="lead">
                            Bariatric Istanbul UK was founded to bring expert weight-loss surgery within reach of UK patients, with the safety net of a UK-registered company, a dedicated UK patient coordinator, and a Turkish surgical team trusted by thousands.
                        </p>
                        <p>
                            From your first WhatsApp to your 12-month follow-up call, you are looked after by people who know the journey — many of our team are former patients themselves.
                        </p>
                        <ul class="whoweare__list" role="list">
                            <li>5,000+ successful bariatric operations</li>
                            <li>JCI-accredited, 5-star Istanbul hospital</li>
                            <li>UK office · UK contracts · UK patient angels</li>
                            <li>Lifetime dietitian and post-op support</li>
                        </ul>
                        <a href="/about" class="btn btn--secondary">Learn more about us →</a>
                    </div>
                    <div class="whoweare__images" data-aos="fade-left" data-aos-delay="150">
                        <img src="<?= CDN_URL ?>/assets/img/about/about-1.webp"
                             alt="Bariatric Istanbul UK team"
                             width="600" height="600"
                             loading="lazy"
                             class="whoweare__img whoweare__img--primary">
                        <img src="<?= CDN_URL ?>/assets/img/about/about-2.webp"
                             alt="Patient with surgeon at consultation"
                             width="600" height="600"
                             loading="lazy"
                             class="whoweare__img whoweare__img--secondary">
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== STATS (6-COUNTER ODOMETER) ===================== -->
        <section class="numberofbi" aria-label="By the numbers">
            <div class="container">
                <div class="numberofbi__header" data-aos="fade-up">
                    <span class="section-label section-label--white">Bariatric Istanbul in Numbers</span>
                    <h2 class="heading-lg heading--white">Thousands of lives transformed.</h2>
                    <p>Real outcomes from real UK and international patients across a decade of weight-loss surgery in Istanbul.</p>
                </div>
                <div class="numberofbi__grid">

                    <div class="stat">
                        <div class="stat__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 5h12l1 16H5z"/><path d="M9 5a3 3 0 0 1 6 0"/></svg>
                        </div>
                        <div class="stat__value">
                            <span class="stat-counter" data-count="125000">0</span><sup>+</sup>
                        </div>
                        <div class="stat__label">Kg of weight lost</div>
                    </div>

                    <div class="stat">
                        <div class="stat__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/><path d="M12 12v4"/><path d="M10 14h4"/></svg>
                        </div>
                        <div class="stat__value">
                            <span class="stat-counter" data-count="5000">0</span><sup>+</sup>
                        </div>
                        <div class="stat__label">Surgeries performed</div>
                    </div>

                    <div class="stat">
                        <div class="stat__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div class="stat__value">
                            <span class="stat-counter" data-count="12000">0</span><sup>+</sup>
                        </div>
                        <div class="stat__label">Happy patients</div>
                    </div>

                    <div class="stat stat--savedlives">
                        <div class="stat__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        </div>
                        <div class="stat__value">
                            <span class="stat-counter" data-count="4200">0</span><sup class="stat__heart" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </sup>
                        </div>
                        <div class="stat__label">Lives saved</div>
                    </div>

                    <div class="stat">
                        <div class="stat__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="3" y1="12" x2="21" y2="12"/><path d="M12 3a13.5 13.5 0 0 1 0 18 13.5 13.5 0 0 1 0-18z"/></svg>
                        </div>
                        <div class="stat__value">
                            <span class="stat-counter" data-count="60">0</span><sup>+</sup>
                        </div>
                        <div class="stat__label">Countries served</div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ===================== BEFORE / AFTER GRID ===================== -->
        <section class="ba-section" aria-labelledby="ba-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Real Results · Real Patients</span>
                    <h2 class="heading-lg" id="ba-heading">Before &amp; After</h2>
                    <div class="ba-section__stars" aria-label="5 out of 5 stars">★★★★★</div>
                    <p class="section-intro">
                        Thousands of UK patients have transformed their lives with us. Follow our journeys on Instagram or YouTube — you'll see the same people we cared for.
                    </p>
                </div>

                <div class="ba-grid">
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <figure class="ba-grid__item">
                            <img src="<?= CDN_URL ?>/assets/img/before-after/<?= $i ?>.webp"
                                 alt="Bariatric Istanbul patient before and after"
                                 width="600" height="800"
                                 loading="lazy"
                                 decoding="async">
                        </figure>
                    <?php endfor; ?>
                </div>

                <div class="ba-section__cta">
                    <a href="<?= INSTAGRAM_URL ?>" class="ba-section__link" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        Follow @bariatrica.istanbul
                    </a>
                    <a href="https://www.youtube.com/@bariatricistanbul" class="ba-section__link ba-section__link--yt" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        Watch patient stories on YouTube
                    </a>
                </div>
            </div>
        </section>

        <!-- ===================== TREATMENTS ===================== -->
        <section class="section section--transparent treatments-section" aria-labelledby="treatments-heading">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-label">Our Treatments</span>
                    <h2 class="heading-lg" id="treatments-heading">Find the Right Surgery for You</h2>
                    <p class="section-intro">Every patient is different. Our expert team will help you choose the most suitable procedure based on your BMI, health history, and goals.</p>
                </div>

                <div class="grid grid--4 services-grid">

                    <article class="service-card">
                        <span class="service-card__badge">Most popular</span>
                        <div class="service-card__icon" aria-hidden="true">
                            <i class="fal fa-stomach"></i>
                        </div>
                        <h3 class="service-card__title">Gastric Sleeve</h3>
                        <p class="service-card__desc">Removes 80% of the stomach, reducing hunger and portion size. The most popular bariatric procedure worldwide.</p>
                        <ul class="service-card__stats">
                            <li><strong>70–80%</strong> excess weight loss</li>
                            <li><strong>45–60 min</strong> operation</li>
                            <li><strong>3–4 nights</strong> hospital stay</li>
                        </ul>
                        <a href="/gastric-sleeve" class="service-card__link" aria-label="Learn more about Gastric Sleeve">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-card__icon" aria-hidden="true">
                            <i class="fal fa-exchange"></i>
                        </div>
                        <h3 class="service-card__title">Gastric Bypass</h3>
                        <p class="service-card__desc">Reroutes the digestive system for powerful, long-term weight loss. Ideal for higher BMI or type 2 diabetes.</p>
                        <ul class="service-card__stats">
                            <li><strong>80–90%</strong> excess weight loss</li>
                            <li><strong>2–3 hours</strong> operation</li>
                            <li><strong>4–5 nights</strong> hospital stay</li>
                        </ul>
                        <a href="/gastric-bypass" class="service-card__link" aria-label="Learn more about Gastric Bypass">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-card__icon" aria-hidden="true">
                            <i class="fal fa-heart-rate"></i>
                        </div>
                        <h3 class="service-card__title">Metabolic Surgery</h3>
                        <p class="service-card__desc">Designed to treat type 2 diabetes and metabolic syndrome alongside weight loss.</p>
                        <ul class="service-card__stats">
                            <li><strong>90%+</strong> diabetes remission</li>
                            <li><strong>2–3 hours</strong> operation</li>
                            <li><strong>4–5 nights</strong> hospital stay</li>
                        </ul>
                        <a href="/metabolic-surgery" class="service-card__link" aria-label="Learn more about Metabolic Surgery">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-card__icon" aria-hidden="true">
                            <i class="fal fa-circle"></i>
                        </div>
                        <h3 class="service-card__title">Stomach Balloon</h3>
                        <p class="service-card__desc">A non-surgical, temporary option for those not yet ready or eligible for surgery.</p>
                        <ul class="service-card__stats">
                            <li><strong>10–15%</strong> body weight loss</li>
                            <li><strong>20 min</strong> procedure</li>
                            <li><strong>Same day</strong> discharge</li>
                        </ul>
                        <a href="/stomach-balloon" class="service-card__link" aria-label="Learn more about Stomach Balloon">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </article>

                </div>
            </div>
        </section>

        <!-- ===================== PRICING TEASER (live CRM) ===================== -->
        <?php if ($priceFromAll !== null): ?>
        <section class="pricing-teaser" aria-labelledby="pricing-teaser-heading">
            <div class="container">

                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">All-Inclusive Packages</span>
                    <h2 class="heading-lg" id="pricing-teaser-heading">
                        From <em><?= e(package_format($priceFromAll)) ?></em> · Everything Included
                    </h2>
                    <p class="section-intro">
                        Surgery, hospital stay, transfers, translator and aftercare — priced upfront in GBP and updated live from our CRM.
                    </p>
                </div>

                <div class="pricing-teaser__grid">

                    <?php if ($priceSleeve !== null): ?>
                    <a class="price-tile" href="/packages" data-aos="fade-up">
                        <span class="price-tile__icon" aria-hidden="true"><i class="fal fa-stomach"></i></span>
                        <span class="price-tile__name">Gastric Sleeve</span>
                        <span class="price-tile__price">
                            <span class="price-tile__from">from</span>
                            <strong><?= e(package_format($priceSleeve)) ?></strong>
                        </span>
                        <span class="price-tile__meta">All-inclusive · UK-registered</span>
                        <span class="price-tile__cta">See what's included
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </span>
                    </a>
                    <?php endif; ?>

                    <?php if ($priceMini !== null): ?>
                    <a class="price-tile" href="/packages" data-aos="fade-up" data-aos-delay="100">
                        <span class="price-tile__icon" aria-hidden="true"><i class="fal fa-exchange"></i></span>
                        <span class="price-tile__name">Mini Gastric Bypass</span>
                        <span class="price-tile__price">
                            <span class="price-tile__from">from</span>
                            <strong><?= e(package_format($priceMini)) ?></strong>
                        </span>
                        <span class="price-tile__meta">All-inclusive · UK-registered</span>
                        <span class="price-tile__cta">See what's included
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </span>
                    </a>
                    <?php endif; ?>

                    <?php if ($priceBypass !== null): ?>
                    <a class="price-tile" href="/packages" data-aos="fade-up" data-aos-delay="200">
                        <span class="price-tile__icon" aria-hidden="true"><i class="fal fa-heart-rate"></i></span>
                        <span class="price-tile__name">Gastric Bypass</span>
                        <span class="price-tile__price">
                            <span class="price-tile__from">from</span>
                            <strong><?= e(package_format($priceBypass)) ?></strong>
                        </span>
                        <span class="price-tile__meta">All-inclusive · UK-registered</span>
                        <span class="price-tile__cta">See what's included
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </span>
                    </a>
                    <?php endif; ?>

                </div>

                <div class="pricing-teaser__cta">
                    <a href="/packages" class="btn btn--secondary">Compare all 3 packages →</a>
                    <span class="pricing-teaser__note">Prices in GBP · refundable deposit secures your date</span>
                </div>

            </div>
        </section>
        <?php endif; ?>

        <!-- ===================== OTHER TREATMENTS ===================== -->
        <section class="other-treatments" aria-labelledby="other-treatments-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <h3 class="heading-md" id="other-treatments-heading">Other Procedures We Offer</h3>
                </div>
                <ul class="other-treatments__grid" role="list">
                    <li><a href="/contact">
                        <i class="fal fa-times-circle other-treatments__icon" aria-hidden="true"></i>
                        <span>Stomach Balloon Removal <small>Non-surgical follow-up</small></span>
                        <i class="fal fa-arrow-right other-treatments__chev" aria-hidden="true"></i>
                    </a></li>
                    <li><a href="/contact">
                        <i class="fal fa-band-aid other-treatments__icon" aria-hidden="true"></i>
                        <span>Cholecystectomy <small>Gallbladder removal</small></span>
                        <i class="fal fa-arrow-right other-treatments__chev" aria-hidden="true"></i>
                    </a></li>
                    <li><a href="/contact">
                        <i class="fal fa-user-injured other-treatments__icon" aria-hidden="true"></i>
                        <span>Hernia Removal <small>Hiatal &amp; abdominal</small></span>
                        <i class="fal fa-arrow-right other-treatments__chev" aria-hidden="true"></i>
                    </a></li>
                    <li><a href="/contact">
                        <i class="fal fa-redo-alt other-treatments__icon" aria-hidden="true"></i>
                        <span>Revision Surgery <small>For previous bariatric patients</small></span>
                        <i class="fal fa-arrow-right other-treatments__chev" aria-hidden="true"></i>
                    </a></li>
                    <li><a href="/contact">
                        <i class="fal fa-ring other-treatments__icon" aria-hidden="true"></i>
                        <span>Gastric Ring Removal <small>From previous lap-band</small></span>
                        <i class="fal fa-arrow-right other-treatments__chev" aria-hidden="true"></i>
                    </a></li>
                    <li><a href="/contact">
                        <i class="fal fa-pills other-treatments__icon" aria-hidden="true"></i>
                        <span>Allurion Balloon <small>Swallowable, no surgery</small></span>
                        <i class="fal fa-arrow-right other-treatments__chev" aria-hidden="true"></i>
                    </a></li>
                </ul>
            </div>
        </section>

        <!-- ===================== WHY US ===================== -->
        <section class="section section--navy" aria-labelledby="why-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Why Choose Us</span>
                    <h2 class="heading-lg heading--white" id="why-heading">Why Patients Choose Bariatric Istanbul</h2>
                </div>
                <div class="grid grid--3 why-grid">

                    <div class="why-item">
                        <div class="why-item__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V9l9-6 9 6v12"/><path d="M2 21h20"/><path d="M12 10v6"/><path d="M9 13h6"/><path d="M6 21v-3h2v3"/><path d="M16 21v-3h2v3"/></svg>
                        </div>
                        <h3 class="why-item__title">5-Star Hospital</h3>
                        <p>JCI-accredited hospital with hotel-quality rooms, private en-suites, and 24/7 nursing care.</p>
                    </div>

                    <div class="why-item">
                        <div class="why-item__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10V8a5 5 0 0 1 10 0v2"/><path d="M5 10h14l-1 2H6z"/><path d="M7 12v3a5 5 0 0 0 10 0v-3"/><path d="M11 5h2"/><path d="M12 4v2"/><path d="M9 15h6"/></svg>
                        </div>
                        <h3 class="why-item__title">Expert Surgeons</h3>
                        <p>Bariatric and metabolic surgeons with over 30 years of combined experience, each specialised exclusively in weight loss surgery.</p>
                    </div>

                    <div class="why-item">
                        <div class="why-item__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.5 9.5 8 11 4.5-1.5 8-6 8-11V5l-8-3z"/><polyline points="8.5 12 11 14.5 15.5 10"/></svg>
                        </div>
                        <h3 class="why-item__title">UK-Registered Company</h3>
                        <p>We are a registered UK limited company (No. 15016678), with a dedicated UK patient coordinator for your peace of mind.</p>
                    </div>

                    <div class="why-item">
                        <div class="why-item__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/><path d="M12 11v6"/><path d="M9 14h6"/></svg>
                        </div>
                        <h3 class="why-item__title">All-Inclusive Packages</h3>
                        <p>Airport transfers, accommodation, pre-op tests, surgery, aftercare, and translation — everything included.</p>
                    </div>

                    <div class="why-item">
                        <div class="why-item__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="3" y1="12" x2="21" y2="12"/><path d="M12 3a13.5 13.5 0 0 1 0 18 13.5 13.5 0 0 1 0-18z"/></svg>
                        </div>
                        <h3 class="why-item__title">Multilingual Support</h3>
                        <p>Dedicated translators and patient angels available before, during, and after your procedure.</p>
                    </div>

                    <div class="why-item">
                        <div class="why-item__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="16" y1="3" x2="16" y2="7"/><polyline points="9 15 11 17 15 13"/></svg>
                        </div>
                        <h3 class="why-item__title">Long-Term Follow-Up</h3>
                        <p>Dietitian consultations and patient support continue for 12+ months after your surgery, wherever you are in the UK.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Blog teaser temporarily disabled — section will return once /blog routes are built. -->

        <!-- ===================== TESTIMONIALS ===================== -->
        <section class="section" aria-labelledby="reviews-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Patient Reviews</span>
                    <h2 class="heading-lg" id="reviews-heading">What Our Patients Say</h2>
                    <p class="section-intro">
                        <a href="<?= TRUSTPILOT_URL ?>" target="_blank" rel="noopener">
                            ★★★★★ Rated 4.9 on Trustpilot
                        </a>
                    </p>
                </div>
                <div class="grid grid--3 reviews-grid">

                    <blockquote class="review-card">
                        <div class="review-card__stars" aria-label="5 out of 5 stars">★★★★★</div>
                        <p class="review-card__text">"From the moment I arrived, I knew I was in good hands. Bariatric Istanbul provided outstanding service, with a warm and supportive team that genuinely cared about my well-being."</p>
                        <footer class="review-card__author">
                            <strong>Sarah M.</strong> — London
                        </footer>
                    </blockquote>

                    <blockquote class="review-card">
                        <div class="review-card__stars" aria-label="5 out of 5 stars">★★★★★</div>
                        <p class="review-card__text">"Choosing Bariatric Istanbul will be the best decision you make — not only for the results but for your health. You truly feel like a VIP in a 5-star hotel."</p>
                        <footer class="review-card__author">
                            <strong>Emma T.</strong> — Manchester
                        </footer>
                    </blockquote>

                    <blockquote class="review-card">
                        <div class="review-card__stars" aria-label="5 out of 5 stars">★★★★★</div>
                        <p class="review-card__text">"I truly recommend Bariatric Istanbul — they are very professional, clean, and have a lot of different translators so you don't feel lost. You will receive all the support from the team."</p>
                        <footer class="review-card__author">
                            <strong>Joana F.</strong> — Birmingham
                        </footer>
                    </blockquote>

                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Ready to Start?</span>
                    <h2 class="heading-lg" id="cta-heading">Get Your Free Consultation Today</h2>
                    <p>Speak to our UK patient team — no obligation, no pressure. Just honest answers to your questions.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="#consultation" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us Now</a>
                </div>
            </div>
        </section>

    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
