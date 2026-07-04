<?php
declare(strict_types=1);
// $page_title, $page_description, $page_canonical değişkenleri sayfa dosyasında tanımlanmalı

$page_title       ??= SITE_NAME . ' | Expert Weight Loss Surgery in Istanbul';
$page_description ??= 'Bariatric Istanbul UK offers expert gastric sleeve, gastric bypass and metabolic surgery in Istanbul. UK-registered company, 30+ years experience, all-inclusive packages.';
$page_canonical   ??= SITE_URL . '/';
$page_og_image    ??= CDN_URL . '/assets/img/og-image.jpg';
// Per-page robots directive. Leave '' for the default (indexable). Set to e.g.
// 'noindex, nofollow' for private, link-less pages such as doctor profiles.
$page_robots      ??= '';
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($page_canonical, ENT_QUOTES, 'UTF-8') ?>">
<?php if ($page_robots !== ''): ?>
    <meta name="robots" content="<?= htmlspecialchars($page_robots, ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>

    <!-- hreflang -->
    <link rel="alternate" hreflang="en-gb" href="<?= htmlspecialchars($page_canonical, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="<?= htmlspecialchars($page_canonical, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title"       content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image"       content="<?= htmlspecialchars($page_og_image, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:locale"      content="en_GB">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image"       content="<?= htmlspecialchars($page_og_image, ENT_QUOTES, 'UTF-8') ?>">

    <!-- CSRF -->
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

<?php if (!empty($page_preload_image)): ?>
    <!-- Preload the LCP hero image so it isn't blocked behind CSS -->
    <link rel="preload" as="image" href="<?= htmlspecialchars($page_preload_image, ENT_QUOTES, 'UTF-8') ?>" fetchpriority="high">
<?php endif; ?>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Non-critical CSS — loaded without blocking first paint (FA icons, AOS,
         intl-tel-input). media="print" flips to "all" on load; noscript fallback. -->
    <link rel="stylesheet" href="<?= CDN_URL ?>/webfont/fontawesome/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="<?= CDN_URL ?>/assets/vendor/aos/aos.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="<?= CDN_URL ?>/assets/vendor/intl-tel-input/css/intlTelInput.min.css" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="<?= CDN_URL ?>/webfont/fontawesome/css/all.min.css">
        <link rel="stylesheet" href="<?= CDN_URL ?>/assets/vendor/aos/aos.css">
        <link rel="stylesheet" href="<?= CDN_URL ?>/assets/vendor/intl-tel-input/css/intlTelInput.min.css">
    </noscript>

    <!-- Site CSS -->
    <link rel="stylesheet" href="<?= CDN_URL ?>/assets/css/main.min.css?v=<?= @filemtime(__DIR__ . '/../cdn/assets/css/main.min.css') ?: '1' ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="icon.svg">
    <link rel="icon" type="image/png"     href="favicon.ico">

    <!-- Schema.org: MedicalClinic -->
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "MedicalClinic",
          "name": "<?= SITE_NAME ?>",
    "url": "<?= SITE_URL ?>",
    "logo": "<?= CDN_URL ?>/assets/img/logo.webp",
    "image": "<?= CDN_URL ?>/assets/img/og-image.jpg",
    "telephone": "<?= PHONE ?>",
    "email": "<?= EMAIL ?>",
    "priceRange": "££",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Unit 501 Leroy House, 434-436 Essex Road",
      "addressLocality": "London",
      "postalCode": "N1 3FY",
      "addressCountry": "GB"
    },
    "medicalSpecialty": "Bariatric Surgery",
    "sameAs": [
      "<?= INSTAGRAM_URL ?>",
      "<?= FACEBOOK_URL ?>",
      "<?= TRUSTPILOT_URL ?>"
    ]
  }
    </script>
<?php
// BreadcrumbList — pages set $page_breadcrumbs = [['name'=>'Home','url'=>'/'], ['name'=>'Current']]
// (omit 'url' on the final/current item). Built as an array + json_encode for safety.
if (!empty($page_breadcrumbs) && is_array($page_breadcrumbs)):
    $bcItems = [];
    foreach ($page_breadcrumbs as $bcI => $bc) {
        $item = ['@type' => 'ListItem', 'position' => $bcI + 1, 'name' => $bc['name']];
        if (!empty($bc['url'])) { $item['item'] = SITE_URL . $bc['url']; }
        $bcItems[] = $item;
    }
    $bcJson = json_encode(
        ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $bcItems],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );
?>
    <!-- Schema.org: BreadcrumbList -->
    <script type="application/ld+json"><?= $bcJson ?></script>
<?php endif; ?>
</head>
<body>

<!-- Skip to content (accessibility) -->
<a href="#main-content" class="skip-link">Skip to main content</a>

<!-- Navigation -->
<header class="nav" id="nav">
    <div class="container nav__inner">

        <a href="/" class="nav__logo" aria-label="<?= SITE_NAME ?> — Home">
            <img src="<?= CDN_URL ?>/assets/img/logo.webp"
                 alt="<?= SITE_NAME ?>"
                 height="75" width="265">
        </a>

        <nav class="nav__menu" id="nav-menu" aria-label="Main navigation">
            <ul class="nav__list" role="list">

                <!-- 1. Treatments mega dropdown -->
                <li class="nav__item nav__item--dropdown">
                    <button class="nav__link nav__dropdown-toggle" aria-haspopup="true" aria-expanded="false">
                        Treatments
                        <svg class="nav__chevron" width="12" height="8" viewBox="0 0 12 8" fill="none" aria-hidden="true">
                            <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul class="nav__dropdown nav__dropdown--mega" role="list">
                        <li>
                            <a href="/gastric-sleeve">
                                <span class="nav__dropdown-icon" aria-hidden="true">
                                    <i class="fal fa-stomach"></i>
                                </span>
                                <span class="nav__dropdown-body">
                                    <span class="nav__dropdown-title">Gastric Sleeve</span>
                                    <span class="nav__dropdown-desc">Most popular · 70–80% weight loss</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="/gastric-bypass">
                                <span class="nav__dropdown-icon" aria-hidden="true">
                                    <i class="fal fa-exchange"></i>
                                </span>
                                <span class="nav__dropdown-body">
                                    <span class="nav__dropdown-title">Gastric Bypass</span>
                                    <span class="nav__dropdown-desc">Powerful · ideal for higher BMI</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="/metabolic-surgery">
                                <span class="nav__dropdown-icon" aria-hidden="true">
                                    <i class="fal fa-heart-rate"></i>
                                </span>
                                <span class="nav__dropdown-body">
                                    <span class="nav__dropdown-title">Metabolic Surgery</span>
                                    <span class="nav__dropdown-desc">Type 2 diabetes remission</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="/stomach-balloon">
                                <span class="nav__dropdown-icon" aria-hidden="true">
                                    <i class="fal fa-circle"></i>
                                </span>
                                <span class="nav__dropdown-body">
                                    <span class="nav__dropdown-title">Stomach Balloon</span>
                                    <span class="nav__dropdown-desc">Non-surgical · same-day discharge</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 2. Packages (direct link) -->
                <li class="nav__item"><a href="/packages" class="nav__link"<?= is_active('/packages') ?>>Packages</a></li>

                <!-- 3. About mega dropdown — consolidates About / Before&After / Reviews / Blog -->
                <li class="nav__item nav__item--dropdown">
                    <button class="nav__link nav__dropdown-toggle" aria-haspopup="true" aria-expanded="false">
                        About
                        <svg class="nav__chevron" width="12" height="8" viewBox="0 0 12 8" fill="none" aria-hidden="true">
                            <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul class="nav__dropdown nav__dropdown--mega" role="list">
                        <li>
                            <a href="/about">
                                <span class="nav__dropdown-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.5 9.5 8 11 4.5-1.5 8-6 8-11V5l-8-3z"/></svg>
                                </span>
                                <span class="nav__dropdown-body">
                                    <span class="nav__dropdown-title">About Us</span>
                                    <span class="nav__dropdown-desc">Our story · UK-registered company</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="/before-after">
                                <span class="nav__dropdown-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="8" height="14" rx="1"/><rect x="13" y="5" width="8" height="14" rx="1"/></svg>
                                </span>
                                <span class="nav__dropdown-body">
                                    <span class="nav__dropdown-title">Before &amp; After</span>
                                    <span class="nav__dropdown-desc">Real UK patient results</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="/reviews">
                                <span class="nav__dropdown-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26"/></svg>
                                </span>
                                <span class="nav__dropdown-body">
                                    <span class="nav__dropdown-title">Patient Reviews</span>
                                    <span class="nav__dropdown-desc">4.9 ★ on Trustpilot</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 4. Contact -->
                <li class="nav__item"><a href="/contact" class="nav__link"<?= is_active('/contact') ?>>Contact</a></li>

            </ul>

            <!-- Mobile drawer CTA — sadece is-open iken görünür -->
            <div class="nav__mobile-cta">
                <a href="<?= PHONE_LINK ?>" class="nav__mobile-phone">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <?= e(PHONE) ?>
                </a>
                <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp" target="_blank" rel="noopener">WhatsApp Us</a>
                <a href="/contact" class="btn btn--primary">Free Consultation</a>
            </div>
        </nav>

        <div class="nav__cta">
            <a href="<?= PHONE_LINK ?>" class="nav__phone" aria-label="Call us: <?= e(PHONE) ?>"><?= e(PHONE) ?></a>
            <a href="/contact" class="btn btn--primary btn--sm">Free Consultation</a>
        </div>

        <button class="nav__burger" id="nav-burger" aria-label="Open navigation menu" aria-expanded="false" aria-controls="nav-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>
</header>