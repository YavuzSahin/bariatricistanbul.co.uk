<?php
declare(strict_types=1);
/**
 * minify-css.php — safe CSS minifier for main.css → main.min.css
 *
 * Run after editing main.css, before deploy:
 *   php cdn/assets/css/minify-css.php
 *
 * SAFE transforms only (calc()/shorthand spacing preserved):
 *   1. strip /* *​/ comments
 *   2. collapse whitespace runs → single space (keeps required single spaces)
 *   3. drop spaces around { } ; and around , and before }
 * It deliberately does NOT strip spaces around ':' (selector pseudo safety)
 * or around +/-/* (calc safety) — brotli handles the rest.
 */
$src = __DIR__ . '/main.css';
$out = __DIR__ . '/main.min.css';

$css = file_get_contents($src);
if ($css === false) { fwrite(STDERR, "cannot read main.css\n"); exit(1); }
$before = strlen($css);

// 1. strip comments
$css = preg_replace('!/\*.*?\*/!s', '', $css);
// 2. collapse all whitespace runs to a single space
$css = preg_replace('/\s+/', ' ', $css);
// 3. tidy around structural tokens (safe — these never need adjacent spaces)
$css = preg_replace('/\s*([{};,])\s*/', '$1', $css);
$css = str_replace(';}', '}', $css);   // drop last semicolon in a block
$css = trim($css);

file_put_contents($out, $css);
$after = strlen($css);

// sanity: braces must stay balanced
$open = substr_count($css, '{'); $close = substr_count($css, '}');
printf("main.css %d B → main.min.css %d B (-%d%%) | braces %d/%d %s\n",
    $before, $after, (int)round(($before - $after) / $before * 100),
    $open, $close, $open === $close ? 'OK' : 'MISMATCH!');
