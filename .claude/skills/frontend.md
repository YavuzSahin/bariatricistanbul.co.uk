# Frontend SKILL.md — Bariatric Istanbul UK

Bu dosya Claude Code'a bu sitede frontend kodu yazarken tasarım sistemini, komponent yapısını ve kuralları öğretir.
Yeni bir UI unsuru eklemeden önce bu dosyayı oku.

---

## 1. Tasarım Kimliği

**Konsept:** "Medikal Lüks" — Türkiye'de dünya standartlarında sağlık hizmeti sunan, UK'e güven veren bir klinik.  
**Anahtar duygular:** Güven, sıcaklık, uzmanlık, umut.  
**Kaçınılacaklar:** Jenerik, soğuk, korkutucu, aşırı teknik.

---

## 2. Design Tokens (CSS Variables)

Dosya yerel olarak `cdn/assets/css/main.css` altında durur; ama HTML/PHP içinden **mutlaka** `CDN_URL` sabiti üzerinden referans verilir:

```php
<link rel="stylesheet" href="<?= CDN_URL ?>/assets/css/main.css">
<script src="<?= CDN_URL ?>/assets/js/main.js" defer></script>
<img src="<?= CDN_URL ?>/assets/img/logo.webp" alt="...">
```

`CDN_URL` `includes/config.php` içinde tanımlıdır (örn. `https://cdn.bariatricistanbul.co.uk`). Statik dosya yolu yazarken **asla** `/cdn/assets/...` veya `/assets/...` hardcode etme.

Sabit renk/boyut yazma, daima variable kullan.

**Marka kuralı (60-30-10):** %60 beyaz zemin · %30 antrasit (header/footer/tipografi) · %10 kırmızı (CTA + vurgu). Yeni adlandırma `--brand-*`; eski `--c-*` adları geriye dönük uyumluluk için yeniden eşlendi.

```css
:root {
  /* === Marka Renkleri === */
  --brand-red:       #E32619;   /* Primary — CTA */
  --brand-red-dark:  #B81E14;   /* Hover */
  --brand-red-pale:  #FFEEEC;

  --brand-dark:      #1A2B33;   /* Secondary — Antrasit */
  --brand-dark-mid:  #2A3D47;
  --brand-dark-soft: #4A5A63;   /* İkincil metin */

  --brand-white:     #FFFFFF;
  --brand-off-white: #F7F8F9;

  --brand-gray:      #A0A0A0;   /* Border / pasif metin */
  --brand-gray-50:   #F4F4F5;
  --brand-gray-100:  #E5E5E7;
  --brand-gray-200:  #D4D4D8;
  --brand-gray-500:  #71717A;

  /* Eski adlar (legacy) → yeni paletle çalışır */
  --c-navy:        var(--brand-dark);
  --c-gold:        var(--brand-red);
  --c-gold-pale:   var(--brand-red-pale);
  --c-white:       var(--brand-white);
  --c-text:        var(--brand-dark);
  --c-text-light:  var(--brand-dark-soft);

  /* === Tipografi — Inter === */
  --font-body:    'Inter', 'Segoe UI', system-ui, sans-serif;
  --font-ui:      'Inter', 'Segoe UI', system-ui, sans-serif;
  --font-display: 'Inter', 'Segoe UI', system-ui, sans-serif;

  --text-xs:   0.75rem;    /* 12px */
  --text-sm:   0.875rem;   /* 14px */
  --text-base: 1rem;       /* 16px */
  --text-lg:   1.125rem;   /* 18px */
  --text-xl:   1.25rem;    /* 20px */
  --text-2xl:  1.5rem;     /* 24px */
  --text-3xl:  1.875rem;   /* 30px */
  --text-4xl:  2.25rem;    /* 36px */
  --text-5xl:  3rem;       /* 48px */
  --text-6xl:  3.75rem;    /* 60px */

  --fw-regular: 400;
  --fw-medium:  500;
  --fw-semibold: 600;
  --fw-bold:    700;

  --leading-tight:  1.25;
  --leading-normal: 1.6;
  --leading-loose:  1.8;

  /* === Boşluklar === */
  --sp-1:  0.25rem;
  --sp-2:  0.5rem;
  --sp-3:  0.75rem;
  --sp-4:  1rem;
  --sp-5:  1.25rem;
  --sp-6:  1.5rem;
  --sp-8:  2rem;
  --sp-10: 2.5rem;
  --sp-12: 3rem;
  --sp-16: 4rem;
  --sp-20: 5rem;
  --sp-24: 6rem;

  /* === Kenar Yuvarlaklığı === */
  --r-sm:   4px;
  --r-md:   8px;
  --r-lg:   12px;
  --r-xl:   20px;
  --r-2xl:  32px;
  --r-full: 9999px;

  /* === Gölgeler === */
  --shadow-sm:  0 1px 3px rgba(11,31,75,0.08);
  --shadow-md:  0 4px 16px rgba(11,31,75,0.12);
  --shadow-lg:  0 8px 32px rgba(11,31,75,0.16);
  --shadow-xl:  0 16px 48px rgba(11,31,75,0.20);
  --shadow-gold: 0 4px 20px rgba(201,151,58,0.30);

  /* === Geçişler === */
  --tr-fast:   150ms ease;
  --tr-normal: 280ms ease;
  --tr-slow:   450ms cubic-bezier(0.4, 0, 0.2, 1);

  /* === Layout === */
  --container-max: 1200px;
  --container-pad: var(--sp-6);
  --nav-height:    80px;
}
```

---

## 3. Google Fonts Yükleme

`includes/header.php` içinde `<head>` içine ekle:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
```

---

## 4. Temel Layout Elemanları

### Container
```css
.container {
  width: 100%;
  max-width: var(--container-max);
  margin: 0 auto;
  padding: 0 var(--container-pad);
}
```

### Section
```css
.section {
  padding: var(--sp-20) 0;
}

.section--navy {
  background: var(--c-navy);
  color: var(--c-white);
}

.section--off-white {
  background: var(--c-off-white);
}

.section--gold-pale {
  background: var(--c-gold-pale);
}
```

### Grid
```css
/* Mobile-first grid */
.grid { display: grid; gap: var(--sp-6); }
.grid--2 { grid-template-columns: 1fr; }
.grid--3 { grid-template-columns: 1fr; }
.grid--4 { grid-template-columns: 1fr; }

@media (min-width: 640px) {
  .grid--2 { grid-template-columns: repeat(2, 1fr); }
  .grid--4 { grid-template-columns: repeat(2, 1fr); }
}

@media (min-width: 1024px) {
  .grid--3 { grid-template-columns: repeat(3, 1fr); }
  .grid--4 { grid-template-columns: repeat(4, 1fr); }
}
```

---

## 5. Tipografi Sistemi

```css
/* Başlık stilleri */
.heading-xl {
  font-family: var(--font-display);
  font-size: clamp(var(--text-3xl), 5vw, var(--text-6xl));
  font-weight: var(--fw-bold);
  line-height: var(--leading-tight);
  color: var(--c-navy);
}

.heading-lg {
  font-family: var(--font-display);
  font-size: clamp(var(--text-2xl), 3vw, var(--text-4xl));
  font-weight: var(--fw-semibold);
  line-height: var(--leading-tight);
  color: var(--c-navy);
}

.heading-md {
  font-family: var(--font-display);
  font-size: clamp(var(--text-xl), 2.5vw, var(--text-3xl));
  font-weight: var(--fw-semibold);
  line-height: var(--leading-tight);
}

/* Altın vurgulu başlık */
.heading--gold { color: var(--c-gold); }
.heading--white { color: var(--c-white); }

/* Section başlık etiketi */
.section-label {
  font-family: var(--font-ui);
  font-size: var(--text-sm);
  font-weight: var(--fw-semibold);
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--c-gold);
  display: block;
  margin-bottom: var(--sp-3);
}
```

---

## 6. Buton Sistemi

```html
<!-- Birincil (altın) -->
<a href="/contact" class="btn btn--primary">Get Free Consultation</a>

<!-- İkincil (şeffaf/outline) -->
<a href="/packages" class="btn btn--secondary">View Packages</a>

<!-- WhatsApp -->
<a href="https://wa.me/905491470247" class="btn btn--whatsapp" target="_blank" rel="noopener">
  <svg>...</svg> Chat on WhatsApp
</a>

<!-- Beyaz (koyu arka plan üzerinde) -->
<a href="/about" class="btn btn--white">Learn More</a>
```

```css
.btn {
  display: inline-flex;
  align-items: center;
  gap: var(--sp-2);
  padding: var(--sp-4) var(--sp-8);
  font-family: var(--font-ui);
  font-size: var(--text-base);
  font-weight: var(--fw-semibold);
  border-radius: var(--r-full);
  text-decoration: none;
  transition: all var(--tr-normal);
  cursor: pointer;
  border: 2px solid transparent;
  white-space: nowrap;
}

.btn--primary {
  background: var(--c-gold);
  color: var(--c-navy);
  box-shadow: var(--shadow-gold);
}
.btn--primary:hover {
  background: var(--c-gold-light);
  transform: translateY(-2px);
  box-shadow: 0 6px 28px rgba(201,151,58,0.40);
}

.btn--secondary {
  background: transparent;
  color: var(--c-navy);
  border-color: var(--c-navy);
}
.btn--secondary:hover {
  background: var(--c-navy);
  color: var(--c-white);
}

.btn--white {
  background: var(--c-white);
  color: var(--c-navy);
}
.btn--white:hover {
  background: var(--c-gold-pale);
}

.btn--whatsapp {
  background: #25D366;
  color: var(--c-white);
}
.btn--whatsapp:hover {
  background: #1EB858;
  transform: translateY(-2px);
}

/* Boyutlar */
.btn--sm { padding: var(--sp-2) var(--sp-5); font-size: var(--text-sm); }
.btn--lg { padding: var(--sp-5) var(--sp-10); font-size: var(--text-lg); }
```

---

## 7. Navigasyon

```html
<header class="nav" id="nav">
  <div class="container nav__inner">
    <a href="/" class="nav__logo">
      <img src="<?= CDN_URL ?>/assets/img/logo.webp" alt="Bariatric Istanbul UK" height="44">
    </a>

    <nav class="nav__menu" id="nav-menu" aria-label="Main navigation">
      <ul class="nav__list">
        <li class="nav__item nav__item--dropdown">
          <a href="#" class="nav__link">Treatments <span aria-hidden="true">▾</span></a>
          <ul class="nav__dropdown">
            <li><a href="/gastric-sleeve">Gastric Sleeve</a></li>
            <li><a href="/gastric-bypass">Gastric Bypass</a></li>
            <li><a href="/metabolic-surgery">Metabolic Surgery</a></li>
            <li><a href="/stomach-balloon">Stomach Balloon</a></li>
          </ul>
        </li>
        <li class="nav__item"><a href="/packages" class="nav__link">Packages</a></li>
        <li class="nav__item"><a href="/before-after" class="nav__link">Results</a></li>
        <li class="nav__item"><a href="/about" class="nav__link">About</a></li>
        <li class="nav__item"><a href="/blog" class="nav__link">Blog</a></li>
      </ul>
    </nav>

    <div class="nav__cta">
      <a href="tel:+447491068686" class="nav__phone">+44 7491 068686</a>
      <a href="/contact" class="btn btn--primary btn--sm">Free Consultation</a>
    </div>

    <button class="nav__burger" id="nav-burger" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
```

---

## 8. Servis Kartı Komponenti

```html
<div class="service-card">
  <div class="service-card__icon">
    <img src="<?= CDN_URL ?>/assets/img/icons/gastric-sleeve.svg" alt="" aria-hidden="true">
  </div>
  <h3 class="service-card__title">Gastric Sleeve</h3>
  <p class="service-card__desc">
    The most popular bariatric procedure, removing 80% of the stomach to reduce hunger and help you lose weight effectively.
  </p>
  <ul class="service-card__stats">
    <li><strong>70–80%</strong> excess weight loss</li>
    <li><strong>45–60 min</strong> operation</li>
    <li><strong>3–4 nights</strong> hospital stay</li>
  </ul>
  <a href="/gastric-sleeve" class="btn btn--secondary btn--sm">Learn More</a>
</div>
```

```css
.service-card {
  background: var(--c-white);
  border: 1px solid var(--c-gray-100);
  border-radius: var(--r-xl);
  padding: var(--sp-8);
  box-shadow: var(--shadow-sm);
  transition: all var(--tr-normal);
  position: relative;
  overflow: hidden;
}

.service-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
  background: linear-gradient(90deg, var(--c-navy), var(--c-gold));
  transform: scaleX(0);
  transform-origin: left;
  transition: transform var(--tr-normal);
}

.service-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-lg);
  border-color: var(--c-gold);
}

.service-card:hover::before { transform: scaleX(1); }

.service-card__icon {
  width: 64px; height: 64px;
  background: var(--c-gold-pale);
  border-radius: var(--r-lg);
  display: flex; align-items: center; justify-content: center;
  margin-bottom: var(--sp-5);
}

.service-card__title {
  font-family: var(--font-display);
  font-size: var(--text-xl);
  font-weight: var(--fw-semibold);
  color: var(--c-navy);
  margin: 0 0 var(--sp-3);
}

.service-card__stats {
  list-style: none;
  padding: 0;
  margin: var(--sp-4) 0 var(--sp-6);
  border-top: 1px solid var(--c-gray-100);
  padding-top: var(--sp-4);
}

.service-card__stats li {
  font-size: var(--text-sm);
  color: var(--c-text-light);
  padding: var(--sp-1) 0;
}

.service-card__stats strong { color: var(--c-navy); }
```

---

## 9. İletişim Formu

```html
<form class="contact-form" method="POST" action="/includes/form-handler.php">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

  <div class="form__row form__row--2">
    <div class="form__group">
      <label class="form__label" for="full-name">Full Name *</label>
      <input class="form__input" type="text" id="full-name" name="full_name" required autocomplete="name" placeholder="Jane Smith">
    </div>
    <div class="form__group">
      <label class="form__label" for="phone">Phone / WhatsApp *</label>
      <input class="form__input" type="tel" id="phone" name="phone" required autocomplete="tel" placeholder="+44 7700 900000">
    </div>
  </div>

  <div class="form__group">
    <label class="form__label" for="email">Email Address *</label>
    <input class="form__input" type="email" id="email" name="email" required autocomplete="email" placeholder="jane@example.com">
  </div>

  <div class="form__group">
    <label class="form__label" for="treatment">Treatment of Interest</label>
    <select class="form__input form__select" id="treatment" name="treatment">
      <option value="">Select a treatment...</option>
      <option value="gastric-sleeve">Gastric Sleeve</option>
      <option value="gastric-bypass">Gastric Bypass</option>
      <option value="metabolic-surgery">Metabolic Surgery</option>
      <option value="stomach-balloon">Stomach Balloon</option>
      <option value="other">Other / Not Sure</option>
    </select>
  </div>

  <div class="form__group">
    <label class="form__label" for="message">Your Message</label>
    <textarea class="form__input form__textarea" id="message" name="message" rows="4" placeholder="Tell us a bit about your situation..."></textarea>
  </div>

  <div class="form__group form__group--checkbox">
    <input type="checkbox" id="gdpr" name="gdpr" required>
    <label for="gdpr">I agree to the <a href="/privacy-policy">Privacy Policy</a> and consent to being contacted about my enquiry. *</label>
  </div>

  <button type="submit" class="btn btn--primary btn--lg">Send My Free Enquiry →</button>
</form>
```

---

## 10. Güven (Trust) Bölümü

```html
<section class="trust-bar">
  <div class="container">
    <div class="trust-bar__grid">
      <div class="trust-item">
        <span class="trust-item__number">30+</span>
        <span class="trust-item__label">Years of Experience</span>
      </div>
      <div class="trust-item">
        <span class="trust-item__number">5,000+</span>
        <span class="trust-item__label">Successful Operations</span>
      </div>
      <div class="trust-item">
        <span class="trust-item__number">4.9★</span>
        <span class="trust-item__label">Trustpilot Rating</span>
      </div>
      <div class="trust-item">
        <span class="trust-item__number">UK Ltd</span>
        <span class="trust-item__label">Registered Company</span>
      </div>
    </div>
  </div>
</section>
```

---

## 11. WhatsApp Sabit Butonu

Her sayfada `</body>` öncesinde:

```html
<a href="https://wa.me/905491470247?text=Hello%2C%20I%20would%20like%20to%20learn%20more%20about%20bariatric%20surgery."
   class="whatsapp-float"
   target="_blank"
   rel="noopener"
   aria-label="Chat with us on WhatsApp">
  <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
  </svg>
</a>
```

```css
.whatsapp-float {
  position: fixed;
  bottom: var(--sp-6);
  right: var(--sp-6);
  z-index: 1000;
  width: 60px; height: 60px;
  background: #25D366;
  color: white;
  border-radius: var(--r-full);
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 4px 20px rgba(37,211,102,0.4);
  transition: all var(--tr-normal);
}

.whatsapp-float:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 28px rgba(37,211,102,0.55);
}
```

---

## 12. Breakpoint Referans

| İsim       | min-width |
|------------|-----------|
| sm         | 640px     |
| md         | 768px     |
| lg         | 1024px    |
| xl         | 1280px    |

---

## 13. Yeni Sayfa Oluşturma Şablonu

```php
<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title       = 'Gastric Sleeve Turkey | Bariatric Istanbul UK';
$page_description = 'Expert gastric sleeve surgery in Istanbul from £2,499. 30+ years experience, 5-star hospital, UK patient coordinator. Free consultation available.';
$page_canonical   = SITE_URL . '/gastric-sleeve';

require_once __DIR__ . '/../includes/header.php';
?>

<main id="main-content">

  <!-- Hero -->
  <section class="hero hero--page">
    <div class="container">
      <span class="section-label">Weight Loss Surgery</span>
      <h1 class="heading-xl">Gastric Sleeve <br>in Istanbul</h1>
      <p class="hero__lead">...</p>
      <div class="hero__cta">
        <a href="/contact" class="btn btn--primary btn--lg">Get Free Consultation</a>
        <a href="https://wa.me/905491470247" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
      </div>
    </div>
  </section>

  <!-- İçerik bölümleri -->

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
```

---

## 14. Tıbbi Yasal Uyarı

Her cerrahi sayfa ve blog yazısının altına ekle:

```html
<aside class="medical-disclaimer">
  <p>
    <strong>Medical Disclaimer:</strong> The content on this page is intended for informational purposes only and does not constitute professional medical advice, diagnosis, or treatment. Always consult with a qualified healthcare professional before making any medical decisions. Individual results may vary.
  </p>
</aside>
```

---

## 15. Erişilebilirlik Kontrol Listesi

Yeni sayfa / komponent bitince kontrol et:

- [ ] `<main id="main-content">` ve skip-to-content linki var mı?
- [ ] Tüm görsellerde anlamlı `alt` text var mı?
- [ ] Form alanlarında `<label for="">` eşleşiyor mu?
- [ ] Renk kontrastı WCAG AA (4.5:1 metin, 3:1 UI) karşılıyor mu?
- [ ] Klavye ile gezilebiliyor mu?
- [ ] `<html lang="en-GB">` var mı?
- [ ] Her sayfada bir tane `<h1>` var mı?