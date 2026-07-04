<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

$page_title       = 'Blog — Coming Soon | ' . SITE_NAME;
$page_description = 'Our blog launches soon — patient stories, surgeon Q&As, recovery timelines and UK-specific guidance. Follow us on Instagram in the meantime.';
$page_canonical   = SITE_URL . '/blog';

require_once __DIR__ . '/../../includes/header.php';
?>

    <main id="main-content">

        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">Blog</li>
                    </ol>
                </nav>
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">Coming Soon</span>
                    <h1 class="heading-xl">Articles &amp; Patient Stories <em>Launching Soon</em></h1>
                    <p class="lead">
                        Our blog will cover everything UK patients ask us about — recovery week-by-week, dietitian meal plans, before-and-after journeys, surgeon Q&amp;As, and honest comparisons of every procedure we offer.
                    </p>
                </div>
            </div>
        </section>

        <section class="section" aria-labelledby="follow-heading">
            <div class="container" style="max-width: 760px; text-align: center;">
                <div data-aos="fade-up">
                    <h2 class="heading-lg" id="follow-heading">In the meantime, follow our patients live</h2>
                    <p style="color: var(--brand-dark-soft); margin-bottom: var(--sp-8);">
                        We post daily patient stories, recovery updates and Q&amp;As across our social channels — and your UK coordinator is one WhatsApp away for any question.
                    </p>
                </div>

                <div class="ba-section__cta" data-aos="fade-up" data-aos-delay="80">
                    <a href="<?= INSTAGRAM_URL ?>" class="ba-section__link" target="_blank" rel="noopener">
                        <i class="fab fa-instagram" style="color: #E1306C;"></i>
                        Follow @bariatricistanbul
                    </a>
                    <a href="https://www.youtube.com/@bariatricistanbul" class="ba-section__link ba-section__link--yt" target="_blank" rel="noopener">
                        <i class="fab fa-youtube" style="color: #FF0000;"></i>
                        Patient stories on YouTube
                    </a>
                    <a href="<?= WHATSAPP_URL ?>" class="ba-section__link" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp" style="color: #25D366;"></i>
                        Chat with us on WhatsApp
                    </a>
                </div>
            </div>
        </section>

        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Have a specific question?</span>
                    <h2 class="heading-lg" id="cta-heading">Ask us directly</h2>
                    <p>Faster than a blog post — our UK patient coordinator will answer in detail within a working day.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="/#consultation" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
                </div>
            </div>
        </section>

    </main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
