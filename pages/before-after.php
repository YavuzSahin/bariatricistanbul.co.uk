<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'Before & After Gallery | UK Patient Results — ' . SITE_NAME;
$page_description = 'See the weight loss transformations from Bariatric Istanbul patients. Real results shared with consent. Book a free consultation for a personalized assessment and more patient stories.';
$page_canonical   = SITE_URL . '/before-after';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => 'Before & After'],
];

// 12 temporary "photo coming soon" placeholder tiles are live (before-after/1–12.webp).
// Raise this back toward 48/63 as real consented patient photos are added; any slot
// without a file is hidden gracefully via the <img> onerror handler below.
$totalImages = 12;

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <!-- ===================== HERO ===================== -->
        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">Before &amp; After</li>
                    </ol>
                </nav>
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">Real Patients · Real Results</span>
                    <h1 class="heading-xl">Before &amp; After <em>Gallery</em></h1>
                    <p class="lead">
                        Real patient transformations are at the heart of what we do. While we are currently updating our online gallery with new consented photos from our UK patients, you can see hundreds of verified results on our social media or during your private consultation.
                    </p>
                    <div class="ba-section__stars" aria-label="5 out of 5 stars" style="margin-top:var(--sp-3);">★★★★★</div>
                </div>
            </div>
        </section>

        <!-- ===================== GALLERY ===================== -->
        <section class="section ba-section" aria-label="Before and after photos">
            <div class="container">

                <div class="ba-grid">
                    <?php for ($i = 1; $i <= $totalImages; $i++): ?>
                        <figure class="ba-grid__item" data-aos="zoom-in" data-aos-delay="<?= min(($i - 1) * 30, 300) ?>">
                            <img src="<?= CDN_URL ?>/assets/img/before-after/<?= $i ?>.webp"
                                 alt="Bariatric Istanbul UK patient — before and after weight loss"
                                 width="600" height="800"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.closest('figure').style.display='none'">
                        </figure>
                    <?php endfor; ?>
                </div>

                <div class="ba-section__cta" data-aos="fade-up">
                    <a href="<?= INSTAGRAM_URL ?>" class="ba-section__link" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        Follow @bariatricistanbul
                    </a>
                    <a href="https://www.youtube.com/@bariatricistanbul" class="ba-section__link ba-section__link--yt" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        Patient stories on YouTube
                    </a>
                    <a href="<?= TRUSTPILOT_URL ?>" class="ba-section__link" target="_blank" rel="noopener">
                        <i class="fas fa-star" aria-hidden="true" style="color: var(--brand-red);"></i>
                        4.9 ★ on Trustpilot
                    </a>
                </div>

                <div class="medical-disclaimer" data-aos="fade-up">
                    <p><strong>Note.</strong> Individual results vary depending on starting BMI, age, comorbidities, surgical procedure, and post-operative adherence to dietary and lifestyle changes. Real patient photos are shared with explicit written consent; some patients are identifiable by request. This gallery is for illustrative purposes while we transition to our new verified UK patient showcase. This content does not constitute medical advice.</p>
                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Ready to start your journey?</span>
                    <h2 class="heading-lg" id="cta-heading">Could the next photo be yours?</h2>
                    <p>Free, no-obligation consultation with our UK patient team. We will give you an honest assessment.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="/#consultation" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
                </div>
            </div>
        </section>

    </main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
