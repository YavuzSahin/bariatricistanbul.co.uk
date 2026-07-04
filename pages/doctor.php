<?php
declare(strict_types=1);

/**
 * Private doctor profile — reached only via /team/<slug> (link-less, noindex).
 * There is intentionally no /team index and nothing links here.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/doctors.php';

$slug   = (string)($_GET['slug'] ?? '');
$doctor = $slug !== '' ? doctor_get($slug) : null;

// Whole /team space is private — never index, never follow, regardless of match.
$page_robots = 'noindex, nofollow';

// ---------------------------------------------------------------------------
// Not found → 404, rendered inline (no link back into /team).
// ---------------------------------------------------------------------------
if ($doctor === null) {
    http_response_code(404);
    $page_title       = 'Profile not found | ' . SITE_NAME;
    $page_description = 'This profile is not available.';
    $page_canonical   = SITE_URL . '/';
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <main id="main-content">
        <section class="section">
            <div class="container" style="text-align:center;padding-block:var(--sp-10)">
                <h1 class="heading-lg">Profile not found</h1>
                <p class="lead">This profile is not available. If you were given a link, please check it and try again.</p>
                <a href="/contact" class="btn btn--primary">Contact our UK team</a>
            </div>
        </section>
    </main>
    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// ---------------------------------------------------------------------------
// Profile
// ---------------------------------------------------------------------------
// Raw strings — header.php escapes $page_title/$page_description itself.
$page_title       = $doctor['name'] . ' — ' . $doctor['title'] . ' | ' . SITE_NAME;
$page_description = 'Profile of ' . $doctor['name'] . ', ' . $doctor['title'] . ' at ' . SITE_NAME . '.';
$page_canonical   = SITE_URL . '/team/' . rawurlencode($doctor['slug']);

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page"><?= e($doctor['name']) ?></li>
                    </ol>
                </nav>
            </div>
        </section>

        <section class="section doctor" aria-labelledby="doctor-name">
            <div class="container">
                <div class="doctor__grid">

                    <!-- Sidebar: avatar + quick facts -->
                    <aside class="doctor__aside" data-aos="fade-right">
                        <div class="doctor__avatar">
                            <?php if (!empty($doctor['photo'])): ?>
                                <img src="<?= e($doctor['photo']) ?>" alt="<?= e($doctor['name']) ?>" width="220" height="220" loading="lazy">
                            <?php else: ?>
                                <span class="doctor__initials" aria-hidden="true"><?= e($doctor['initials'] ?? '') ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($doctor['experience'])): ?>
                            <p class="doctor__exp"><strong><?= (int)$doctor['experience'] ?>+</strong> years' experience</p>
                        <?php endif; ?>

                        <?php if (!empty($doctor['languages'])): ?>
                            <p class="doctor__meta-label">Languages</p>
                            <p class="doctor__meta-val"><?= e(implode(' · ', $doctor['languages'])) ?></p>
                        <?php endif; ?>

                        <a href="/contact" class="btn btn--primary btn--block">Book a free consultation</a>
                        <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--block" target="_blank" rel="noopener">WhatsApp us</a>
                    </aside>

                    <!-- Main: identity + bio -->
                    <div class="doctor__main" data-aos="fade-up">
                        <span class="section-label">Medical Team</span>
                        <h1 class="heading-xl" id="doctor-name"><?= e($doctor['name']) ?></h1>
                        <p class="lead doctor__title"><?= e($doctor['title']) ?></p>

                        <?php if (!empty($doctor['specialties'])): ?>
                            <ul class="doctor__chips" role="list">
                                <?php foreach ($doctor['specialties'] as $sp): ?>
                                    <li class="doctor__chip"><?= e($sp) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <?php foreach (($doctor['bio'] ?? []) as $para): ?>
                            <p><?= e($para) ?></p>
                        <?php endforeach; ?>

                        <?php if (!empty($doctor['publications'])): ?>
                            <h2 class="heading-md">Selected publications</h2>
                            <ul class="doctor__pubs" role="list">
                                <?php foreach ($doctor['publications'] as $pub): ?>
                                    <?php
                                    $pubTitle = (string)($pub['title'] ?? '');
                                    $pubMeta  = trim((string)($pub['source'] ?? '') . (!empty($pub['year']) ? ' · ' . $pub['year'] : ''));
                                    ?>
                                    <li>
                                        <span class="doctor__pub-title"><?= e($pubTitle) ?></span>
                                        <?php if ($pubMeta !== ''): ?>
                                            <span class="doctor__pub-meta"><?= e($pubMeta) ?></span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <p class="doctor__disclaimer">
                            This content is for informational purposes only and does not constitute medical advice.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <?php
        $certs = $doctor['certificates'] ?? [];
        $creds = $doctor['credentials'] ?? [];
        ?>
        <?php if (!empty($certs) || !empty($creds)): ?>
        <!-- ===================== CERTIFICATES & ACCREDITATIONS ===================== -->
        <section class="section section--off-white" aria-labelledby="cert-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Verified Credentials</span>
                    <h2 class="heading-lg" id="cert-heading">Certificates &amp; Accreditations</h2>
                </div>

                <?php if (!empty($certs)): ?>
                <div class="cert-slider" data-cert-slider data-aos="fade-up" data-aos-delay="100">
                    <button class="cert-slider__arrow cert-slider__arrow--prev" type="button" aria-label="Previous certificates">
                        <svg width="14" height="14" viewBox="0 0 12 8" fill="none" aria-hidden="true" style="transform:rotate(90deg)"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>

                    <?php
                    // Each slide gets a distinct accent + icon. Both rotate by position
                    // unless overridden per certificate. Accents map to --brand-* tokens.
                    $certAccents = ['red', 'green', 'amber', 'dark', 'gray'];
                    $certIcons   = ['fa-award', 'fa-certificate', 'fa-graduation-cap', 'fa-shield-check', 'fa-medal'];
                    ?>
                    <ul class="cert-slider__viewport" role="list">
                        <?php foreach ($certs as $i => $cert): ?>
                            <?php
                            $cTitle  = (string)($cert['title'] ?? ('Certificate ' . ($i + 1)));
                            $cAccent = (string)($cert['accent'] ?? $certAccents[$i % count($certAccents)]);
                            $cIcon   = (string)($cert['icon']   ?? $certIcons[$i % count($certIcons)]);
                            ?>
                            <li class="cert-slider__slide">
                                <div class="cert-card cert-card--<?= e($cAccent) ?>">
                                    <span class="cert-card__icon" aria-hidden="true"><i class="fal <?= e($cIcon) ?>"></i></span>
                                    <span class="cert-card__title"><?= e($cTitle) ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <button class="cert-slider__arrow cert-slider__arrow--next" type="button" aria-label="Next certificates">
                        <svg width="14" height="14" viewBox="0 0 12 8" fill="none" aria-hidden="true" style="transform:rotate(-90deg)"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>

                    <div class="cert-slider__dots" role="tablist" aria-label="Certificate slides"></div>
                </div>
                <?php endif; ?>

                <?php if (!empty($creds)): ?>
                <div class="doctor__quals" data-aos="fade-up" data-aos-delay="150">
                    <h3 class="heading-md">Qualifications &amp; memberships</h3>
                    <ul class="doctor__creds" role="list">
                        <?php foreach ($creds as $cr): ?>
                            <li><?= e($cr) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php if (!empty($certs)): ?>
        <script src="<?= CDN_URL ?>/assets/js/components/cert-slider.js" defer></script>
        <?php endif; ?>
        <?php endif; ?>

    </main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
