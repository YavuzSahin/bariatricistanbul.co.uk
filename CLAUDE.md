# CLAUDE.md — Bariatric Istanbul UK

Bu dosya Claude Code'un bu projeyi anlaması için yazılmıştır.
Her yeni oturumda bu dosyayı oku. Frontend işleri için `.claude/skills/frontend.md` dosyasını da oku.

---

## Proje Hakkında

**Site:** bariatricistanbul.co.uk  
**Hedef pazar:** Birleşik Krallık (UK)  
**Hizmet:** Türkiye'de bariatrik cerrahi (gastrik sleeve, gastrik bypass, metabolik cerrahi, mide balonu vb.)  
**Dil:** İngilizce (UK İngilizcesi — "colour", "centre", "analyse" gibi yazımlar)  
**Stack:** Pure PHP 8.1+, HTML5, CSS3, Vanilla JavaScript  
**Hosting:** cPanel, dosyalar `public_html/` içinde doğrudan çalışır  
**Şirket:** Bariatric Istanbul UK Ltd, Unit 501 Leroy House, 434-436 Essex Road, London N1 3FY, Company No: 15016678

---

## Klasör Yapısı (public_html içinde)

```
public_html/
├── index.php                  ← Ana sayfa
├── .htaccess                  ← URL yönlendirme (mod_rewrite)
├── CLAUDE.md                  ← Bu dosya
├── .claude/
│   └── skills/
│       └── frontend.md        ← Frontend SKILL.md
│
├── cdn/
│   └── assets/
│       ├── css/
│       │   ├── main.css           ← Global stiller + CSS variables
│       │   └── components/        ← Komponent bazlı CSS
│       ├── js/
│       │   ├── main.js            ← Global JS yardımcıları
│       │   └── components/        ← Komponent bazlı JS
│       └── img/
│           ├── logo.webp           ← Dark logo (light bg)
│           ├── logo-w.webp         ← White logo (dark bg)
│           ├── surgeries/
│           ├── team/
│           └── before-after/
│
├── includes/
│   ├── config.php             ← Site ayarları, DB bağlantısı
│   ├── functions.php          ← Yardımcı fonksiyonlar
│   ├── header.php             ← <head> + nav
│   ├── footer.php             ← Footer + scripts
│   └── form-handler.php       ← İletişim formu işleme
│
├── pages/
│   ├── gastric-sleeve.php
│   ├── gastric-bypass.php
│   ├── metabolic-surgery.php
│   ├── stomach-balloon.php
│   ├── about.php
│   ├── contact.php
│   ├── packages.php
│   ├── before-after.php
│   └── blog/
│       ├── index.php
│       └── [slug].php
│
└── admin/                     ← Sadece yetkili erişim
    └── (ihtiyaç olursa)
```

---

## PHP Kuralları

- Her PHP dosyası `<?php declare(strict_types=1);` ile başlar
- Çıktılarda daima `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')` kullan (XSS önlemi)
- Formlar için CSRF token kullan (`$_SESSION['csrf_token']`)
- Veritabanı işlemlerinde PDO + prepared statements kullan
- `error_reporting` sadece geliştirme ortamında açık olsun
- `include` yerine `require_once` tercih et

### Temel config.php yapısı
```php
<?php declare(strict_types=1);

define('SITE_NAME', 'Bariatric Istanbul UK');
define('SITE_URL', 'https://www.bariatricistanbul.co.uk');
define('PHONE', '+44 7491 068686');
define('WHATSAPP', '+905491470247');
define('EMAIL', 'info@bariatricistanbul.co.uk');

// Ortam (geliştirme / canlı)
define('ENV', 'production'); // 'development' | 'production'

if (ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

session_start();
```

---

## URL Yapısı (.htaccess)

```apache
RewriteEngine On
RewriteBase /

# HTTPS zorunlu
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# www zorunlu
RewriteCond %{HTTP_HOST} !^www\.
RewriteRule ^(.*)$ https://www.%{HTTP_HOST}/$1 [L,R=301]

# Temiz URL'ler
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^([a-z0-9-]+)/?$ pages/$1.php [L]
RewriteRule ^blog/([a-z0-9-]+)/?$ pages/blog/$1.php [L]
```

---

## Sitedeki Sayfalar

| Sayfa               | URL                          | Öncelik |
|---------------------|------------------------------|---------|
| Ana Sayfa           | /                            | ⭐⭐⭐   |
| Gastrik Sleeve      | /gastric-sleeve              | ⭐⭐⭐   |
| Gastrik Bypass      | /gastric-bypass              | ⭐⭐⭐   |
| Metabolik Cerrahi   | /metabolic-surgery           | ⭐⭐    |
| Mide Balonu         | /stomach-balloon             | ⭐⭐    |
| Paketler & Fiyatlar | /packages                    | ⭐⭐⭐   |
| Önce & Sonra        | /before-after                | ⭐⭐    |
| Hakkımızda          | /about                       | ⭐⭐    |
| Blog                | /blog                        | ⭐⭐    |
| İletişim            | /contact                     | ⭐⭐⭐   |

---

## Tasarım Yönü

Hedef kitle: UK'den bariatrik cerrahi düşünen, 30-60 yaş arası, araştırmacı ve temkinli bireyler.

- **Ton:** Güven verici, profesyonel, temiz, hijyen — "medikal otorite"
- **Renk paleti (60-30-10):**
  - `--brand-white` **#FFFFFF** — zemin (60%)
  - `--brand-dark`  **#1A2B33** — header/footer/tipografi (30%)
  - `--brand-red`   **#E32619** — CTA + vurgu (10%)
  - `--brand-gray`  **#A0A0A0** — border / pasif metin
- **Tipografi:** Inter (tek aile; başlık 700/800, metin 400/500). Tüm `--font-*` token'ları Inter'e işaret eder.
- **Buton standardı:** 8px radius (`--r-md`), kırmızı zemin, beyaz yazı, hover'da `--brand-red-dark` (#B81E14).
- **Fotoğraf stili:** Gerçek hasta görselleri, temiz klinik fotoğrafları
- **Güven unsurları:** Trustpilot yıldızları, hasta yorumları, şirket kayıt numarası, UK ofis adresi

---

## Dönüşüm Öncelikleri (CRO)

Her sayfada şunlar bulunmalı:
1. **WhatsApp butonu** (sabit, sağ alt köşe) — `+905491470247`
2. **İletişim formu** (ad, e-posta, telefon, hizmet seçimi)
3. **Trustpilot widget veya yıldız gösterimi**
4. **Paketler / Fiyat CTA**
5. **Ücretsiz danışmanlık CTA**

---

## SEO Kuralları

- Her sayfada benzersiz `<title>` ve `<meta name="description">` olmalı
- H1 her sayfada bir kez kullanılmalı
- Görsellerde `alt` attribute zorunlu
- `<link rel="canonical">` her sayfada olmalı
- Schema.org markup ekle (MedicalClinic, MedicalProcedure)
- UK için `hreflang="en-gb"` tag'ı ekle

---

## Geliştirme Ortamı

```bash
# Yerel test
php -S localhost:8000

# cPanel'e deploy
# FTP veya cPanel File Manager ile public_html/ içine yükle
# .htaccess dosyasını unutma!
```

---

## Önemli Notlar

- Eski dosyalara **dokunma** — yeni yapı tamamen ayrı
- İngilizce metinlerde UK İngilizcesi kullan
- Tıbbi içeriklerin altına yasal uyarı ekle: *"This content is for informational purposes only and does not constitute medical advice."*
- GDPR uyumluluğu için cookie consent banner gerekli (UK GDPR)
- Bütün formlar `action=""` değil, `form-handler.php`'ye POST etmeli