<?php
declare(strict_types=1);

// ============================================================
// ORTAM AYARI — cPanel'e yüklerken 'production' yap
// ============================================================
define('ENV', 'production'); // 'development' | 'production'

if (ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// ============================================================
// SİTE SABITLERI
// ============================================================
define('SITE_NAME',    'Bariatric Istanbul UK');
define('SITE_URL',     'https://www.bariatricistanbul.co.uk');
define('CDN_URL',     'https://cdn.bariatricistanbul.co.uk');
define('SITE_TAGLINE', 'Expert Weight Loss Surgery in Istanbul');

define('PHONE',        '+90549 147 0247');
define('PHONE_LINK',   'tel:+905491470247');
define('WHATSAPP_NUM', '905491470247');
define('WHATSAPP_URL', 'https://wa.me/905491470247');
define('EMAIL',        'help@bariatricistanbul.com');

define('COMPANY_NAME',   'Bariatric Istanbul UK Ltd');
define('COMPANY_NUMBER', '15016678');
define('COMPANY_ADDR',   'Unit 501 Leroy House, 434-436 Essex Road, London N1 3FY');

// ============================================================
// META CONVERSIONS API (server-side Lead tracking)
// Pixel is shared across sites. Generate the access token in
// Events Manager → Settings → Conversions API → Generate access token.
// Leave META_CAPI_TOKEN empty to disable server-side CAPI safely.
// Set META_CAPI_TEST_CODE to a TEST#### code while validating in
// Events Manager → Test Events, then clear it for production.
// ============================================================
define('META_PIXEL_ID',      '4148989822085327');
define('META_CAPI_TOKEN',    'EAAP1unmiKA0BR44zUspM0RWkZAGYS7pw7rGyXn6YJ9Rw8j6yJmqcYowNkGNneDDvwfKHzummY1aPnZBWd5Smw9yZB1epQiV88ibdiWi39G43E8EB2TXCJNVLEcYJtAg0VOoZCmJoZBBcrZAZCOe312Y7hRNHjU5fvNiONptqRwkHa2O9DcgWBTOZA0hxnHJj7bG1SAZDZD');
define('META_CAPI_TEST_CODE', ''); // ← set to a TEST##### code to route to Events Manager → Test Events

// Social
define('INSTAGRAM_URL', 'https://www.instagram.com/bariatrica.istanbul/');
define('FACEBOOK_URL',  'https://www.facebook.com/bariatrica.istanbul/');
define('TRUSTPILOT_URL','https://uk.trustpilot.com/review/bariatricistanbul.com');

// ============================================================
// SESSION
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    // Detect HTTPS — direct, behind proxy, or local dev (HTTP).
    $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        // secure:true over plain HTTP prevents the cookie from being set,
        // which kills sessions on local dev.
        'secure'   => $isHttps,
        'httponly' => true,
        // Lax is safer cross-environment than Strict for top-level POSTs.
        'samesite' => 'Lax',
    ]);
    session_start();
}

// CSRF token üret
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ============================================================
// VERİTABANI (gerektiğinde aktive et)
// ============================================================
/*
define('DB_HOST', 'localhost');
define('DB_NAME', 'bariatric_uk');
define('DB_USER', 'db_username');
define('DB_PASS', 'db_password');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}
*/