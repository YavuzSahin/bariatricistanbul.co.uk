<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

http_response_code(404);

$page_title       = 'Page not found (404) | ' . SITE_NAME;
$page_description = 'The page you were looking for could not be found. Return to the homepage or contact our UK patient team.';
$page_canonical   = SITE_URL . '/';

require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">

    <section class="hero hero--page error-page">
        <div class="container">
            <div class="error-page__content" data-aos="fade-up">
                <span class="error-page__code" aria-hidden="true">404</span>
                <h1 class="heading-xl">We can't find that page</h1>
                <p class="hero__lead">
                    The link may be broken or the page may have moved. While you're here, our UK patient team is one tap away — or jump straight back to where most visitors start.
                </p>

                <div class="error-page__cta">
                    <a href="/" class="btn btn--primary btn--lg">Back to home</a>
                    <a href="<?= WHATSAPP_URL ?>?text=Hello%2C%20I%27d%20like%20to%20enquire%20about%20weight%20loss%20surgery."
                       class="btn btn--whatsapp btn--lg"
                       target="_blank" rel="noopener">WhatsApp Us</a>
                </div>

                <div class="error-page__links">
                    <h2 class="heading-md">Popular pages</h2>
                    <ul role="list">
                        <li><a href="/gastric-sleeve">Gastric Sleeve</a></li>
                        <li><a href="/gastric-bypass">Gastric Bypass</a></li>
                        <li><a href="/metabolic-surgery">Metabolic Surgery</a></li>
                        <li><a href="/stomach-balloon">Stomach Balloon</a></li>
                        <li><a href="/packages">Packages &amp; Pricing</a></li>
                        <li><a href="/before-after">Before &amp; After</a></li>
                        <li><a href="/contact">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
