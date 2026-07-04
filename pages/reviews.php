<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'Patient Reviews | 4.9 ★ on Trustpilot — ' . SITE_NAME;
$page_description = 'Real reviews from UK patients of Bariatric Istanbul. Trustpilot 4.9 ★, hundreds of verified testimonials about gastric sleeve, bypass, metabolic and balloon procedures.';
$page_canonical   = SITE_URL . '/reviews';
$page_breadcrumbs = [
    ["name" => "Home", "url" => "/"],
    ["name" => 'Patient Reviews'],
];

// Static testimonials — can be moved into the CRM later
$reviews = [
    ['name'=>'Sarah M.',    'city'=>'London',      'rating'=>5, 'text'=>'From the moment I arrived, I knew I was in good hands. Bariatric Istanbul provided outstanding service, with a warm and supportive team that genuinely cared about my well-being. The hospital was hotel-quality and the surgeon explained everything clearly.', 'surgery'=>'Gastric Sleeve', 'months'=>14],
    ['name'=>'Emma T.',     'city'=>'Manchester',  'rating'=>5, 'text'=>'Choosing Bariatric Istanbul will be the best decision you make — not only for the results but for your health. You truly feel like a VIP in a 5-star hotel. The translator was wonderful and I never felt alone.', 'surgery'=>'Gastric Sleeve', 'months'=>10],
    ['name'=>'Joana F.',    'city'=>'Birmingham',  'rating'=>5, 'text'=>'I truly recommend Bariatric Istanbul — they are very professional, clean, and have a lot of different translators so you don\'t feel lost. The aftercare on WhatsApp has been incredible. My UK coordinator still checks in.', 'surgery'=>'Gastric Bypass', 'months'=>8],
    ['name'=>'David P.',    'city'=>'Glasgow',     'rating'=>5, 'text'=>'I was nervous about going abroad for surgery, but the UK office team made everything seamless. From the airport transfer to the hospital room to the follow-up calls back home — every single detail was anticipated.', 'surgery'=>'Gastric Bypass', 'months'=>6],
    ['name'=>'Rebecca H.',  'city'=>'Leeds',       'rating'=>5, 'text'=>'My type 2 diabetes was completely out of control. After metabolic surgery I left hospital off all my medication. My GP couldn\'t believe my HbA1c. Life-changing.', 'surgery'=>'Metabolic Surgery', 'months'=>12],
    ['name'=>'Michael C.',  'city'=>'Bristol',     'rating'=>5, 'text'=>'Lost 38kg in 11 months and the support from the dietitian team has been amazing. They actually reply on WhatsApp. The package included everything we were promised — no surprise costs.', 'surgery'=>'Gastric Sleeve', 'months'=>11],
    ['name'=>'Aisha R.',    'city'=>'Cardiff',     'rating'=>5, 'text'=>'My patient coordinator Maria was incredible — she answered every question, even the silly ones, and made me feel like a friend rather than a number. The surgeon was clearly very experienced.', 'surgery'=>'Gastric Sleeve', 'months'=>7],
    ['name'=>'James W.',    'city'=>'Liverpool',   'rating'=>5, 'text'=>'NHS told me three years on a waiting list. Bariatric Istanbul did my bypass within six weeks of my first WhatsApp. The hospital was spotless and the surgical team highly experienced.', 'surgery'=>'Gastric Bypass', 'months'=>9],
    ['name'=>'Sophia L.',   'city'=>'Newcastle',   'rating'=>5, 'text'=>'I dropped from a size 22 to a size 12 in 14 months. Still going. Beyond the weight loss — my joints don\'t hurt, my sleep apnoea is gone, my confidence is back. Best decision of my life.', 'surgery'=>'Gastric Sleeve', 'months'=>14],
];

require_once __DIR__ . '/../includes/header.php';
?>

    <main id="main-content">

        <!-- ===================== HERO ===================== -->
        <section class="hero hero--page">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">Patient Reviews</li>
                    </ol>
                </nav>
                <div class="page-hero__content" data-aos="fade-up">
                    <span class="section-label">What Our Patients Say</span>
                    <h1 class="heading-xl">Real reviews · <em>4.9 ★ on Trustpilot</em></h1>
                    <p class="lead">
                        Hundreds of verified UK patient reviews. Below is a curated selection — read the full set on our Trustpilot page where every review is independently verified.
                    </p>
                    <a href="<?= TRUSTPILOT_URL ?>" class="btn btn--primary" target="_blank" rel="noopener" style="margin-top:var(--sp-4);">
                        Read all reviews on Trustpilot →
                    </a>
                </div>
            </div>
        </section>

        <!-- ===================== TRUST SUMMARY ===================== -->
        <section class="section section--off-white reviews-summary" aria-labelledby="summary-heading">
            <div class="container">
                <div class="reviews-summary__grid">
                    <div class="reviews-summary__card" data-aos="fade-up">
                        <div class="reviews-summary__big">4.9 <i class="fas fa-star"></i></div>
                        <div class="reviews-summary__label">Average Trustpilot rating</div>
                    </div>
                    <div class="reviews-summary__card" data-aos="fade-up" data-aos-delay="80">
                        <div class="reviews-summary__big">5,000<sup>+</sup></div>
                        <div class="reviews-summary__label">Successful surgeries</div>
                    </div>
                    <div class="reviews-summary__card" data-aos="fade-up" data-aos-delay="160">
                        <div class="reviews-summary__big">12,000<sup>+</sup></div>
                        <div class="reviews-summary__label">Happy patients · 60+ countries</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== REVIEWS GRID ===================== -->
        <section class="section" aria-labelledby="reviews-heading">
            <div class="container">
                <div class="section-header section-header--center" data-aos="fade-up">
                    <span class="section-label">Patient Stories</span>
                    <h2 class="heading-lg" id="reviews-heading">In their own words</h2>
                </div>

                <div class="grid grid--3 reviews-grid">
                    <?php foreach ($reviews as $i => $r): ?>
                    <blockquote class="review-card" data-aos="fade-up" data-aos-delay="<?= min($i * 80, 240) ?>">
                        <div class="review-card__stars" aria-label="<?= e((string)$r['rating']) ?> out of 5 stars"><?= str_repeat('★', (int)$r['rating']) ?></div>
                        <p class="review-card__text">"<?= e($r['text']) ?>"</p>
                        <footer class="review-card__author">
                            <strong><?= e($r['name']) ?></strong> — <?= e($r['city']) ?>
                            <span class="review-card__meta"><?= e($r['surgery']) ?> · <?= e((string)$r['months']) ?> months post-op</span>
                        </footer>
                    </blockquote>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ===================== CTA BAND ===================== -->
        <section class="section section--red-pale cta-band" aria-labelledby="cta-heading">
            <div class="container cta-band__inner" data-aos="zoom-in">
                <div>
                    <span class="section-label">Ready to write your own?</span>
                    <h2 class="heading-lg" id="cta-heading">Start with a free consultation</h2>
                    <p>Speak to a UK patient coordinator who's walked this path themselves.</p>
                </div>
                <div class="cta-band__actions">
                    <a href="/#consultation" class="btn btn--primary btn--lg">Book Free Consultation</a>
                    <a href="<?= WHATSAPP_URL ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
                </div>
            </div>
        </section>

    </main>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?= e(SITE_NAME) ?>",
      "url": "<?= e(SITE_URL) ?>",
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.9",
        "bestRating": "5",
        "ratingCount": <?= count($reviews) ?>
      },
      "review": [
        <?php foreach ($reviews as $i => $r): ?>
        {
          "@type": "Review",
          "reviewRating": {"@type":"Rating","ratingValue":<?= (int)$r['rating'] ?>,"bestRating":5},
          "author": {"@type":"Person","name":"<?= e($r['name']) ?>"},
          "reviewBody": "<?= e($r['text']) ?>"
        }<?= $i < count($reviews) - 1 ? ',' : '' ?>
        <?php endforeach; ?>
      ]
    }
    </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
