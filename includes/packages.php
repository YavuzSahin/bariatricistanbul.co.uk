<?php
declare(strict_types=1);

/**
 * Packages — fetches live pricing from the CRM JSON endpoint and
 * exposes typed helpers for use in /pages/packages.php (and elsewhere).
 *
 * Endpoint: https://crm.bariatricistanbul.com/ai_assistant/get_package?currency=GBP
 *
 * Cached locally (1 hour) to keep page loads fast and survive CRM downtime.
 * On network failure we fall back to the last cached copy, but only if it's
 * under PACKAGE_CACHE_MAX_STALE old — past that we'd rather show "pricing
 * unavailable" than silently serve day-old-plus prices as current.
 */

const PACKAGE_API_URL   = 'https://crm.bariatricistanbul.com/ai_assistant/get_package?currency=GBP';
const PACKAGE_CACHE_TTL = 3600;                                                          // 1 hour
const PACKAGE_CACHE_MAX_STALE = 86400;                                                   // 24 hours
const PACKAGE_CACHE_FILE = __DIR__ . '/../cache/packages-gbp.json';

/**
 * CRM service_id → price-matrix key in the JSON response.
 * Provided by the brand:
 *   3  = Sleeve            → price["1"]
 *   4  = Mini Bypass       → price["2"]
 *   32 = Roux-en-Y Bypass  → price["3"]
 */
const PACKAGE_LEGACY_KEY_MAP = [
    3  => '1',
    4  => '2',
    32 => '3',
];

/**
 * Public-facing labels & internal slugs for each mapped surgery.
 */
const PACKAGE_SURGERY_LABELS = [
    3  => ['name' => 'Gastric Sleeve',  'slug' => 'gastric-sleeve'],
    4  => ['name' => 'Mini Bypass',     'slug' => 'gastric-bypass'],
    32 => ['name' => 'Gastric Bypass',  'slug' => 'gastric-bypass'],
];

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

/** CRM response is valid — supports both legacy {"status":"success"} and new {"ok":true} formats. */
function package_response_ok(array $data): bool {
    return (($data['status'] ?? '') === 'success' || ($data['ok'] ?? false) === true)
        && !empty($data['data']);
}

// ---------------------------------------------------------------------------
// Fetch + cache
// ---------------------------------------------------------------------------

/**
 * Returns the raw decoded API response (or a cached one), or null on hard
 * failure (no cache + network down).
 */
function package_fetch(): ?array {
    $cache = PACKAGE_CACHE_FILE;

    // 1. Fresh cache → return it
    if (is_file($cache) && (time() - (int)filemtime($cache)) < PACKAGE_CACHE_TTL) {
        $raw = @file_get_contents($cache);
        $data = $raw !== false ? json_decode($raw, true) : null;
        if (is_array($data) && package_response_ok($data)) return $data;
    }

    // 2. Try network
    $ctx = stream_context_create([
        'http'  => ['timeout' => 5, 'header' => "Accept: application/json\r\nUser-Agent: bariatricistanbul.co.uk/1.0\r\n"],
        'https' => ['timeout' => 5],
    ]);
    $body = @file_get_contents(PACKAGE_API_URL, false, $ctx);

    if ($body !== false) {
        $data = json_decode($body, true);
        if (is_array($data) && package_response_ok($data)) {
            // Cache it (mkdir if needed)
            $dir = dirname($cache);
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            @file_put_contents($cache, $body, LOCK_EX);
            return $data;
        }
    }

    // 3. Fall back to stale cache — but only up to PACKAGE_CACHE_MAX_STALE old.
    if (is_file($cache)) {
        $age = time() - (int)filemtime($cache);
        if ($age < PACKAGE_CACHE_MAX_STALE) {
            $raw = @file_get_contents($cache);
            $data = $raw !== false ? json_decode($raw, true) : null;
            if (is_array($data) && !empty($data['data'])) return $data;
        } else {
            // Too old to trust — clear it so the next request retries the
            // CRM cleanly instead of serving indefinitely stale prices.
            @unlink($cache);
        }
    }

    return null;
}

/**
 * Convenience: returns just the array of package records.
 * @return array<int, array<string, mixed>>
 */
function package_list(): array {
    $data = package_fetch();
    return is_array($data['data'] ?? null) ? $data['data'] : [];
}

// ---------------------------------------------------------------------------
// Per-package readers — all return null when the key is missing
// ---------------------------------------------------------------------------

/**
 * Discounted / sale price for a given surgery_id, or null if not mapped.
 */
function package_discount_price(array $pkg, int $surgery_id): ?int {
    $key = PACKAGE_LEGACY_KEY_MAP[$surgery_id] ?? null;
    if ($key === null) return null;
    return isset($pkg['discount_price'][$key]) ? (int)$pkg['discount_price'][$key] : null;
}

/**
 * Regular (pre-discount) price for a given surgery_id.
 */
function package_regular_price(array $pkg, int $surgery_id): ?int {
    $key = PACKAGE_LEGACY_KEY_MAP[$surgery_id] ?? null;
    if ($key === null) return null;
    return isset($pkg['price'][$key]) ? (int)$pkg['price'][$key] : null;
}

/**
 * Deposit amount for a given surgery_id.
 */
function package_deposit(array $pkg, int $surgery_id): ?int {
    $key = PACKAGE_LEGACY_KEY_MAP[$surgery_id] ?? null;
    if ($key === null) return null;
    return isset($pkg['deposit'][$key]) ? (int)$pkg['deposit'][$key] : null;
}

/**
 * Returns the lowest discounted price across all mapped surgeries for this
 * package — useful for "From £X" hero pricing.
 */
function package_from_price(array $pkg): ?int {
    $prices = [];
    foreach (array_keys(PACKAGE_LEGACY_KEY_MAP) as $sid) {
        $p = package_discount_price($pkg, $sid);
        if ($p !== null) $prices[] = $p;
    }
    return $prices ? min($prices) : null;
}

/**
 * Cheapest discounted price for a given surgery across ALL packages — used
 * by the homepage teaser ("Gastric Sleeve from £2,000").
 */
function package_cheapest_for_surgery(int $surgery_id): ?int {
    $prices = [];
    foreach (package_list() as $pkg) {
        $p = package_discount_price($pkg, $surgery_id);
        if ($p !== null) $prices[] = $p;
    }
    return $prices ? min($prices) : null;
}

/**
 * Format an integer GBP amount as a clean string: 2500 → "£2,500".
 */
function package_format(int $amount): string {
    return '£' . number_format($amount, 0, '.', ',');
}

/**
 * Returns the package content HTML, lightly sanitised — keep semantic tags
 * we expect (ul, li, strong, em, br, p, small, sup) and strip everything
 * else. The CRM is internal but content is HTML so we still guard against
 * unexpected tags drifting in.
 */
function package_safe_content(array $pkg): string {
    $html = (string)($pkg['content'] ?? '');
    if ($html === '') return '';
    $allowed = '<ul><ol><li><strong><b><em><i><br><p><small><sup><sub>';
    return strip_tags($html, $allowed);
}
