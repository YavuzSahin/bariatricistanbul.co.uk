<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'Cookie Policy | ' . SITE_NAME;
$page_description = 'What cookies the Bariatric Istanbul UK website uses, why, and how you can control them under UK GDPR and PECR.';
$page_canonical   = SITE_URL . '/cookie-policy';

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">Cookie Policy</li>
                    </ol>
                </nav>
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">Legal</span>
                    <h1 class="heading-xl">Cookie Policy</h1>
                    <p class="lead">What cookies we use, why we use them, and how you control them.</p>
                    <p class="legal-meta">Last updated: <?= e(date('j F Y')) ?></p>
                </div>
            </div>
        </section>

        <section class="section legal-page">
            <div class="container">
                <article class="legal-content" data-aos="fade-up">

                    <h2>1. What are cookies?</h2>
                    <p>Cookies are small text files that websites place on your device to remember information between visits. Similar technologies (local storage, pixel tags) are covered by the same policy.</p>

                    <h2>2. Cookies we use</h2>
                    <p>We keep things simple. Our website uses the following:</p>

                    <div class="cookie-table-wrap">
                        <table class="cookie-table">
                            <thead>
                                <tr>
                                    <th scope="col">Cookie / storage</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Purpose</th>
                                    <th scope="col">Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>PHPSESSID</code></td>
                                    <td>Strictly necessary</td>
                                    <td>Keeps you logged in for the duration of a single browser session. Also stores the CSRF token used to protect the contact form.</td>
                                    <td>Session (deleted when you close the browser)</td>
                                </tr>
                                <tr>
                                    <td><code>bi_cookie_consent_v1</code> (localStorage)</td>
                                    <td>Strictly necessary</td>
                                    <td>Remembers your cookie consent choice so we don't ask you again on every page.</td>
                                    <td>Up to 12 months</td>
                                </tr>
                                <tr>
                                    <td>Server access logs</td>
                                    <td>Strictly necessary</td>
                                    <td>Standard web-server logs (IP, timestamp, page) for security and abuse prevention.</td>
                                    <td>30 days</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p><strong>We do not use</strong> third-party advertising cookies, Google Ads remarketing pixels, Facebook tracking pixels, or social-media trackers on this site.</p>

                    <h2>3. Your choices</h2>
                    <p>When you first visit our site you see a cookie banner with two options:</p>
                    <ul>
                        <li><strong>Accept All</strong> — allows all cookies described above.</li>
                        <li><strong>Reject Non-Essential</strong> — only strictly necessary cookies are set. Currently all our cookies fall into this category, so the practical effect is the same.</li>
                    </ul>
                    <p>You can also control cookies through your browser settings:</p>
                    <ul>
                        <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Chrome</a></li>
                        <li><a href="https://support.mozilla.org/kb/cookies-information-websites-store-on-your-computer" target="_blank" rel="noopener">Firefox</a></li>
                        <li><a href="https://support.apple.com/safari" target="_blank" rel="noopener">Safari</a></li>
                        <li><a href="https://support.microsoft.com/microsoft-edge" target="_blank" rel="noopener">Edge</a></li>
                    </ul>

                    <h2>4. Withdrawing consent</h2>
                    <p>To withdraw your consent at any time, clear your browser's cookies and local storage for this site, or open your browser's privacy settings and block cookies from <?= e(SITE_URL) ?>. The banner will then re-appear on your next visit.</p>

                    <h2>5. Changes to this policy</h2>
                    <p>If we add new cookies or change how we use existing ones, we will update this page and (where required) re-prompt for consent. The "last updated" date reflects the current version.</p>

                    <h2>6. Contact</h2>
                    <p>Questions about cookies or wider privacy:</p>
                    <ul class="contact-list">
                        <li><strong>Email:</strong> <a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></li>
                        <li><strong>Phone:</strong> <a href="<?= PHONE_LINK ?>"><?= e(PHONE) ?></a></li>
                        <li><strong>Post:</strong> <?= e(COMPANY_NAME) ?>, <?= e(COMPANY_ADDR) ?></li>
                    </ul>
                    <p>You also have the right to complain to the UK Information Commissioner's Office: <a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a>.</p>

                </article>
            </div>
        </section>

    </main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
