<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'Privacy Policy | ' . SITE_NAME;
$page_description = 'How Bariatric Istanbul UK Ltd collects, uses, stores and protects your personal data under UK GDPR.';
$page_canonical   = SITE_URL . '/privacy-policy';

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">Privacy Policy</li>
                    </ol>
                </nav>
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">Legal</span>
                    <h1 class="heading-xl">Privacy Policy</h1>
                    <p class="lead">How we collect, use and protect your personal data under UK GDPR.</p>
                    <p class="legal-meta">Last updated: <?= e(date('j F Y')) ?></p>
                </div>
            </div>
        </section>

        <section class="section legal-page">
            <div class="container">
                <article class="legal-content" data-aos="fade-up">

                    <h2>1. Who we are</h2>
                    <p><?= e(COMPANY_NAME) ?> ("we", "our", "us") is a company registered in England &amp; Wales, company number <strong><?= e(COMPANY_NUMBER) ?></strong>, with its registered office at <?= e(COMPANY_ADDR) ?>. We act as the data controller for personal information collected through this website (<?= e(SITE_URL) ?>) and our patient-coordinator service.</p>

                    <h2>2. What data we collect</h2>
                    <p>We collect only what we need to respond to your enquiry, arrange your treatment, and provide aftercare:</p>
                    <ul>
                        <li><strong>Contact details:</strong> name, email address, telephone number, country.</li>
                        <li><strong>Health-related information you choose to share</strong> (BMI, comorbidities, surgical history) — used solely to assess suitability and prepare a personalised quote. Provision of health data is voluntary.</li>
                        <li><strong>Communication content:</strong> messages you send via the website form, WhatsApp, email or phone.</li>
                        <li><strong>Technical data:</strong> IP address, browser type, timestamps and pages viewed (via standard server logs and analytics).</li>
                    </ul>

                    <h2>3. Why we use your data (lawful bases)</h2>
                    <ul>
                        <li><strong>To respond to your enquiry</strong> — lawful basis: <em>your consent</em> when you submit the contact form.</li>
                        <li><strong>To prepare and deliver your treatment</strong> — lawful basis: <em>performance of a contract</em>.</li>
                        <li><strong>To send you aftercare reminders</strong> — lawful basis: <em>legitimate interests</em> and <em>consent</em>.</li>
                        <li><strong>To meet legal and accounting obligations</strong> — lawful basis: <em>legal obligation</em>.</li>
                        <li><strong>Special category (health) data</strong> — additional condition: <em>your explicit consent</em>, and processing necessary for the provision of healthcare.</li>
                    </ul>

                    <h2>4. Who we share data with</h2>
                    <p>We only share data with parties strictly required to deliver your care:</p>
                    <ul>
                        <li>Our partner surgical clinic and hospital in Istanbul, Turkey, who perform your treatment.</li>
                        <li>IT service providers hosting our website and CRM (data processors under UK GDPR).</li>
                        <li>Third-party communication tools (WhatsApp by Meta, our email provider).</li>
                        <li>UK government bodies if required by law (HMRC, ICO, courts).</li>
                    </ul>
                    <p>We <strong>never</strong> sell your data, share it with marketers, or use it for advertising profiling.</p>

                    <h2>5. International transfers</h2>
                    <p>Because your treatment takes place in Turkey, some of your personal data is necessarily transferred to our clinical partner there. Turkey is not currently recognised as having an "adequate" level of data protection by the UK ICO; we rely on the UK International Data Transfer Addendum (UK IDTA / Standard Contractual Clauses) for this transfer, and supplementary technical measures (encryption in transit and at rest) where appropriate.</p>

                    <h2>6. How long we keep your data</h2>
                    <ul>
                        <li><strong>Enquiry-only data</strong> (you contacted us but did not proceed): 24 months, then deleted.</li>
                        <li><strong>Patient medical records</strong>: minimum 8 years from date of last contact, in line with UK NHS retention standards.</li>
                        <li><strong>Financial records</strong>: 6 years (HMRC requirement).</li>
                        <li><strong>Cookies / analytics</strong>: see our <a href="/cookie-policy">Cookie Policy</a>.</li>
                    </ul>

                    <h2>7. Your rights under UK GDPR</h2>
                    <p>You have the right to:</p>
                    <ul>
                        <li>Access the personal data we hold about you (a Subject Access Request)</li>
                        <li>Have inaccurate data corrected</li>
                        <li>Request erasure of your data ("right to be forgotten") — subject to medical record retention rules above</li>
                        <li>Restrict or object to processing</li>
                        <li>Withdraw consent at any time</li>
                        <li>Receive your data in a portable format</li>
                        <li>Lodge a complaint with the UK Information Commissioner's Office (ICO) at <a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a></li>
                    </ul>
                    <p>To exercise any of these rights, email <a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a> with the subject line "Data Request". We respond within 30 days.</p>

                    <h2>8. Security</h2>
                    <p>We use HTTPS encryption, restricted access, password policies, and regular software updates to protect your data. No system is 100% secure, but we treat your medical and personal information with the seriousness it deserves.</p>

                    <h2>9. Changes to this policy</h2>
                    <p>We may update this policy from time to time. The "last updated" date at the top of this page reflects the current version.</p>

                    <h2>10. Contact</h2>
                    <p>For privacy questions or to exercise your rights:</p>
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
