<?php
declare(strict_types=1);

/**
 * XSS korumalı çıktı
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * CSRF token doğrulama
 */
function verify_csrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirect
 */
function redirect(string $url, int $code = 302): never {
    header("Location: $url", true, $code);
    exit;
}

/**
 * Aktif nav linkini vurgula
 */
function is_active(string $path): string {
    $req = $_SERVER['REQUEST_URI'] ?? '';
    if ($req === '') return '';
    $current = parse_url($req, PHP_URL_PATH);
    return $current === $path ? ' aria-current="page"' : '';
}

/**
 * Slug oluştur
 */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}