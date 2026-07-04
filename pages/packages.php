<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/packages.php';

$packages = package_list();

$fromPrices = array_filter(array_map('package_from_price', $packages));
$cheapestAll = $fromPrices ? min($fromPrices) : 2000;

$page_title       = 'All-Inclusive Packages & Prices | ' . SITE_NAME;
$page_description = 'Transparent, all-inclusive bariatric surgery packages from ' . package_format((int)$cheapestAll) . '. Hospital stay, surgery, transfers, translator and aftercare — all included. Live UK pricing.';
$page_canonical   = SITE_URL . '/packages';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => 'Packages'],
];

// Order: Safe Start (cheapest), Safe Progress (mid), Safe Complete (premium)
$desiredOrder = ['Safe Start', 'Safe Progress', 'Safe Complete'];
usort($packages, function($a, $b) use ($desiredOrder) {
    return array_search($a['title'], $desiredOrder, true) <=> array_search($b['title'], $desiredOrder, true);
});

// Mark the middle one (Safe Progress) as featured
$featuredTitle = 'Safe Progress';

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <!-- ===================== HERO ===================== -->
        <section class="hero hero--page">
            <div class="container">
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">Packages &amp; Prices</span>
                    <h1 class="heading-xl">All-Inclusive Bariatric Surgery <em>from <?= e(package_format((int)$cheapestAll)) ?></em></h1>
                    <p class="lead">
                        Three transparent packages, no hidden extras. Each price covers your surgery, hospital stay, pre-op tests, transfers, translator and aftercare — and is updated live from our CRM in GBP.
                    </p>
                    <ul class="page-hero__perks" role="list">
                        <li>Live UK pricing in GBP</li>
                        <li>UK-registered company · No. <?= e(COMPANY_NUMBER) ?></li>
                        <li>Refundable deposit secures your date</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- ===================== PACKAGES GRID ===================== -->
        <section class="section packages-section" aria-labelledby="packages-heading">
            <div class="container">

                <h2 class="sr-only" id="packages-heading">Package options</h2>

                <?php if (empty($packages)): ?>
                    <div class="form-status form-status--error" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <div>
                            <strong>Pricing temporarily unavailable</strong>
                            <p>Please <a href="<?= WHATSAPP_URL ?>" target="_blank" rel="noopener">WhatsApp us</a> for a personalised quote — we reply within 10 minutes during UK office hours.</p>
                        </div>
                    </div>
                <?php else: ?>

                <div class="packages-grid">

                    <?php foreach ($packages as $idx => $pkg):
                        $isFeatured = ($pkg['title'] === $featuredTitle);
                        $fromPrice  = package_from_price($pkg);
                        $sleeveReg  = package_regular_price($pkg, 3);
                        $sleeveDisc = package_discount_price($pkg, 3);
                        $depositMin = min(array_filter([
                            package_deposit($pkg, 3),
                            package_deposit($pkg, 4),
                            package_deposit($pkg, 32),
                        ], fn($v) => $v !== null));

                        // Tier labels
                        $tier = match($pkg['title']) {
                            'Safe Start'    => 'Basic',
                            'Safe Progress' => 'Standard',
                            'Safe Complete' => 'Premium',
                            default         => '',
                        };
                    ?>
                    <article class="package-card <?= $isFeatured ? 'package-card--featured' : '' ?>"
                             data-aos="fade-up"
                             data-aos-delay="<?= $idx * 100 ?>">

                        <?php if ($isFeatured): ?>
                            <span class="package-card__ribbon">Most chosen</span>
                        <?php endif; ?>

                        <header class="package-card__header">
                            <?php if ($tier !== ''): ?>
                                <span class="package-card__tier"><?= e($tier) ?></span>
                            <?php endif; ?>
                            <h3 class="package-card__title"><?= e($pkg['title']) ?></h3>
                        </header>

                        <div class="package-card__price">
                            <?php if ($fromPrice !== null): ?>
                                <span class="package-card__price-from">from</span>
                                <span class="package-card__price-amount"><?= e(package_format($fromPrice)) ?></span>
                                <?php if ($sleeveReg !== null && $sleeveReg > $fromPrice): ?>
                                    <span class="package-card__price-was">was <?= e(package_format($sleeveReg)) ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Surgery price matrix — sleeve / mini bypass / bypass -->
                        <table class="package-card__matrix" aria-label="Pricing by procedure">
                            <caption class="package-card__matrix-caption">Pricing by procedure</caption>
                            <tbody>
                                <?php
                                $rows = [
                                    3  => 'Gastric Sleeve',
                                    4  => 'Mini Bypass',
                                    32 => 'Gastric Bypass',
                                ];
                                foreach ($rows as $sid => $label):
                                    $disc = package_discount_price($pkg, $sid);
                                    $reg  = package_regular_price($pkg, $sid);
                                    if ($disc === null) continue;
                                ?>
                                <tr>
                                    <th scope="row"><?= e($label) ?></th>
                                    <td>
                                        <?php if ($reg !== null && $reg > $disc): ?>
                                            <s><?= e(package_format($reg)) ?></s>
                                        <?php endif; ?>
                                        <strong><?= e(package_format($disc)) ?></strong>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <?php if ($depositMin !== false && $depositMin !== null): ?>
                            <p class="package-card__deposit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/></svg>
                                Secure your date with a refundable deposit from <strong><?= e(package_format($depositMin)) ?></strong>
                            </p>
                        <?php endif; ?>

                        <div class="package-card__features">
                            <h4>What's included</h4>
                            <div class="package-card__features-list">
                                <?= package_safe_content($pkg) ?>
                            </div>
                        </div>

                        <a href="<?= WHATSAPP_URL ?>?text=<?= rawurlencode("Hello, I'd like to enquire about the " . $pkg['title'] . " package.") ?>"
                           class="btn btn--primary btn--block package-card__cta"
                           target="_blank" rel="noopener">
                            Book Free Consultation
                        </a>

                    </article>
                    <?php endforeach; ?>

                </div>

                <p class="packages-note">
                    Prices shown in GBP and converted from EUR at today's rate. Final quote confirmed during your free consultation. Asterisked items (*) within package contents may carry conditions — your patient coordinator will explain in writing.
                </p>

                <?php endif; ?>

            </div>
        </section>

        <!-- ===================== FAQ-LITE ===================== -->
        <section class="section section--off-white" aria-labelledby="pkg-faq-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Common Questions</span>
                    <h2 class="heading-lg" id="pkg-faq-heading">What's actually included?</h2>
                </div>
                <div class="grid grid--3 packages-faq" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <h3 class="heading-md">Are flights included?</h3>
                        <p>Only the <strong>Safe Complete</strong> package includes round-trip flights from Europe. For the other two tiers, you book and pay for your own flights — we send a recommended airline list and pickup-friendly times.</p>
                    </div>
                    <div>
                        <h3 class="heading-md">How is the deposit handled?</h3>
                        <p>The deposit secures your surgery date. It is <strong>refundable</strong> up to a window before your travel date (your coordinator will confirm in writing) and is deducted from the package balance.</p>
                    </div>
                    <div>
                        <h3 class="heading-md">What if my BMI is high?</h3>
                        <p>Pricing does not change based on BMI. Surgery selection (sleeve vs bypass vs metabolic) might — your free consultation includes BMI assessment with our surgeon team.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== ENQUIRY FORM (REV-01) ===================== -->
        <section class="section contact-section" aria-labelledby="contact-form-heading">
            <div class="container">
                <div class="contact-form-wrap" data-aos="fade-up">
                    <?php
                    $lead_form_back      = '/packages';
                    $lead_form_preselect = '';
                    $lead_form_heading   = 'Get your all-inclusive quote';
                    $lead_form_intro     = 'Send your details and a UK patient coordinator will match the right package to your goals and reply with a personalised quote — no pressure, no sales calls.';
                    require __DIR__ . '/../includes/lead-form.php';
                    ?>
                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="pkg-cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Not sure which package?</span>
                    <h2 class="heading-lg" id="pkg-cta-heading">Talk to our UK patient team</h2>
                    <p>10-minute call, no obligation. We'll match the right package and surgery to your goals.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="/#consultation" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us Now</a>
                </div>
            </div>
        </section>

    </main>

    <script type="application/ld+json">
    <?php
        $offers = [];
        foreach ($packages as $pkg) {
            $from = package_from_price($pkg);
            if ($from === null) continue;
            $offers[] = [
                '@type' => 'Offer',
                'name'  => $pkg['title'],
                'price' => $from,
                'priceCurrency' => 'GBP',
                'priceValidUntil' => date('Y-12-31'),
                'availability'    => 'https://schema.org/InStock',
                'url' => SITE_URL . '/packages',
            ];
        }
        echo json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'Product',
            'name'     => 'Bariatric Surgery Packages',
            'brand'    => ['@type' => 'Brand', 'name' => SITE_NAME],
            'description' => $page_description,
            'offers'   => $offers,
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    ?>
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
