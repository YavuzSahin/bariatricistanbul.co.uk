<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'Terms &amp; Conditions | ' . SITE_NAME;
$page_description = 'Terms and conditions for using the Bariatric Istanbul UK website and contracting for bariatric surgical services.';
$page_canonical   = SITE_URL . '/terms';

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">Terms &amp; Conditions</li>
                    </ol>
                </nav>
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">Legal</span>
                    <h1 class="heading-xl">Terms &amp; Conditions</h1>
                    <p class="lead">Please read these terms carefully before using our website or booking treatment.</p>
                    <p class="legal-meta">Last updated: <?= e(date('j F Y')) ?></p>
                </div>
            </div>
        </section>

        <section class="section legal-page">
            <div class="container">
                <article class="legal-content" data-aos="fade-up">

                    <h2>1. Who we are</h2>
                    <p>This website is operated by <?= e(COMPANY_NAME) ?>, a company registered in England &amp; Wales (No. <?= e(COMPANY_NUMBER) ?>) with its registered office at <?= e(COMPANY_ADDR) ?> ("we", "us"). These terms govern your use of the website at <?= e(SITE_URL) ?> ("the Site"), and any treatment contracted through us.</p>

                    <h2>2. Use of the Site</h2>
                    <p>By using this Site you accept these terms. The Site is provided for information only and does not constitute medical advice. Always consult a qualified healthcare professional before making decisions about your health.</p>
                    <p>You may not use the Site for any unlawful purpose, to transmit malicious code, or to harvest personal information of others.</p>

                    <h2>3. Information accuracy</h2>
                    <p>We make reasonable efforts to keep information on the Site (including prices, package contents, surgical descriptions) accurate. Prices are quoted in GBP and may be updated without notice. The final binding price is the one stated in your individual treatment quote.</p>

                    <h2>4. Treatment contracts</h2>
                    <p>A treatment contract is formed only when:</p>
                    <ul>
                        <li>You have undergone a free consultation with our UK patient team;</li>
                        <li>You have received and signed a written personalised quote;</li>
                        <li>You have paid the agreed deposit; and</li>
                        <li>We have confirmed your booking in writing.</li>
                    </ul>
                    <p>Until all four steps are complete, no enforceable contract exists.</p>

                    <h2>5. Deposits and payments</h2>
                    <p>Deposits secure your surgery date. The deposit amount is stated in your quote (typically 10–20% of the package price). Deposits are <strong>refundable</strong> up to the cancellation window stated in your quote (usually 28 days before your travel date). Inside the cancellation window, deposits may be retained to cover non-recoverable costs (flights paid on your behalf, hospital reservations etc.).</p>
                    <p>Remaining balance is payable on arrival or by bank transfer before travel, as agreed in your quote.</p>

                    <h2>6. Medical procedures and outcomes</h2>
                    <p>Bariatric surgery is a serious medical procedure with real risks, including but not limited to bleeding, infection, leaks, blood clots, nutritional deficiencies, and very rarely death. Outcomes vary depending on the patient. We do not, and cannot, guarantee any specific weight-loss outcome.</p>
                    <p>You will receive a full informed-consent document covering risks and benefits before any procedure. By signing it, you confirm that you understand and accept those risks.</p>

                    <h2>7. Aftercare</h2>
                    <p>We provide UK-based aftercare via WhatsApp, phone and email for at least 12 months after surgery. Dietitian consultations are scheduled at 3, 6 and 12 months. Continued aftercare beyond 12 months is available on request.</p>

                    <h2>8. Limitation of liability</h2>
                    <p>To the maximum extent permitted by English law, our total liability for any claim arising from your use of the Site or any treatment is limited to the amount you have paid us for that treatment. Nothing in these terms excludes liability for death or personal injury caused by our negligence, for fraud, or for any liability that cannot be excluded by law.</p>

                    <h2>9. Intellectual property</h2>
                    <p>All content on the Site (text, images, logos, video, code) is owned by or licensed to <?= e(COMPANY_NAME) ?> and protected by copyright and trade-mark law. You may not reproduce, redistribute or commercially exploit Site content without our written permission.</p>

                    <h2>10. Governing law</h2>
                    <p>These terms are governed by the laws of England &amp; Wales. Any dispute will be subject to the exclusive jurisdiction of the English courts, although as a UK consumer you retain the rights of your local jurisdiction.</p>

                    <h2>11. Changes to these terms</h2>
                    <p>We may update these terms from time to time. The "last updated" date at the top of this page reflects the current version. Your continued use of the Site after a change constitutes acceptance of the new terms.</p>

                    <h2>12. Contact</h2>
                    <ul class="contact-list">
                        <li><strong>Email:</strong> <a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></li>
                        <li><strong>Phone:</strong> <a href="<?= PHONE_LINK ?>"><?= e(PHONE) ?></a></li>
                        <li><strong>Post:</strong> <?= e(COMPANY_NAME) ?>, <?= e(COMPANY_ADDR) ?></li>
                    </ul>

                </article>
            </div>
        </section>

    </main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
