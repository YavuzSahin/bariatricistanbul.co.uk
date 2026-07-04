<?php
declare(strict_types=1);

/**
 * Form handler — /submit-form üzerinden POST kabul eder.
 * .htaccess: RewriteRule ^submit-form/?$ includes/form-handler.php [L]
 *
 * Akış:
 *   1. POST + CSRF doğrula
 *   2. Honeypot (bot kontrolü)
 *   3. Alanları sanitize + validate
 *   4. PHP mail() ile yönlendir (production'da SMTP'ye geçirilmeli)
 *   5. /contact?status=success|error&... ile geri yönlendir (PRG pattern)
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/crm.php';
require_once __DIR__ . '/meta-capi.php';

// -- 0. Helpers ---------------------------------------------------------------

/** True when the request is XHR / fetch (we respond JSON instead of redirect). */
function is_ajax_request(): bool {
    $xrw   = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
    $acc   = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
    return $xrw === 'xmlhttprequest' || str_contains($acc, 'application/json');
}

/** Send a JSON response and exit. */
function json_response(array $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Store the flash payload and PRG-redirect back to the originating page.
 * If the request came from the homepage form (_back="/"), jump to the
 * #consultation anchor; otherwise to #contact-form.
 */
function flash_redirect(string $status, array $payload = []): never {
    $_SESSION['contact_flash'] = array_merge(['status' => $status], $payload);
    $back = $_POST['_back'] ?? '/contact';
    if (!preg_match('#^/[a-z0-9\-/]*$#i', $back)) {
        $back = '/contact';
    }
    $anchor = ($back === '/') ? '#consultation' : '#contact-form';
    redirect($back . $anchor, 303);
}

$isAjax = is_ajax_request();

// -- 1. POST only -------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    if ($isAjax) json_response(['status' => 'error', 'message' => 'Method not allowed'], 405);
    redirect('/contact', 303);
}

// -- 1b. Rate limit -----------------------------------------------------------
// File-based sliding-window throttle: 5 POSTs per 15 min per IP.
// Honeypot blocks obvious bots; this caps the rest (CSRF-replay, brute
// validation probing, accidental double-clicks). Runs before CSRF so bots
// that scrape a token still get capped.
$rateLimitIp     = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$rateLimitMax    = 5;
$rateLimitWindow = 900; // seconds
$rateLimitFile   = __DIR__ . '/../cache/rate-limit.json';
$rateLimitDir    = dirname($rateLimitFile);

if (!is_dir($rateLimitDir)) {
    @mkdir($rateLimitDir, 0775, true);
}

$rateLimited = false;
$fp = @fopen($rateLimitFile, 'c+');
if ($fp && flock($fp, LOCK_EX)) {
    $size  = (int) (fstat($fp)['size'] ?? 0);
    $raw   = $size > 0 ? (string) fread($fp, $size) : '';
    $data  = json_decode($raw, true);
    if (!is_array($data)) $data = [];

    $now    = time();
    $cutoff = $now - $rateLimitWindow;

    $entries = array_values(array_filter(
        $data[$rateLimitIp] ?? [],
        static fn($ts) => is_int($ts) && $ts >= $cutoff
    ));

    if (count($entries) >= $rateLimitMax) {
        $rateLimited = true;
    } else {
        $entries[]            = $now;
        $data[$rateLimitIp]   = $entries;

        // Opportunistic cleanup so the file doesn't grow forever.
        foreach ($data as $ipKey => $list) {
            $kept = array_values(array_filter(
                $list,
                static fn($ts) => is_int($ts) && $ts >= $cutoff
            ));
            if ($kept === []) {
                unset($data[$ipKey]);
            } else {
                $data[$ipKey] = $kept;
            }
        }

        rewind($fp);
        ftruncate($fp, 0);
        fwrite($fp, json_encode($data, JSON_UNESCAPED_SLASHES) ?: '{}');
    }
    flock($fp, LOCK_UN);
    fclose($fp);
}

if ($rateLimited) {
    if ($isAjax) {
        json_response([
            'status'  => 'error',
            'message' => 'Too many submissions. Please try again in a few minutes, or WhatsApp us instead.',
        ], 429);
    }
    flash_redirect('error', [
        'message' => 'Too many submissions. Please try again in a few minutes, or WhatsApp us instead.',
    ]);
}

// -- 2. CSRF ------------------------------------------------------------------
if (!verify_csrf()) {
    if ($isAjax) json_response(['status' => 'error', 'message' => 'Session expired. Please refresh and try again.'], 419);
    flash_redirect('error', ['message' => 'Session expired. Please refresh and try again.']);
}

// -- 3. Honeypot (hidden field: 'website') ------------------------------------
if (!empty($_POST['website'])) {
    // Bot — silently respond as if successful
    if ($isAjax) json_response(['status' => 'success', 'message' => 'Thank you. We will be in touch shortly.']);
    flash_redirect('success', ['message' => 'Thank you. We will be in touch shortly.']);
}

// -- 4. Alanları al + sanitize ------------------------------------------------
$name      = trim((string)($_POST['name']       ?? ''));
$email     = trim((string)($_POST['email']      ?? ''));
$phone     = trim((string)($_POST['phone']      ?? ''));
$fullPhone = trim((string)($_POST['full_phone'] ?? ''));     // E.164 from intl-tel-input
$service   = trim((string)($_POST['service']    ?? ''));
$message   = trim((string)($_POST['message']    ?? ''));
$consent   = !empty($_POST['consent']);
// Gender — optional. CRM mapping: 0=unspecified, 1=Male, 2=Female.
$gender    = (string)($_POST['gender'] ?? '0');
if (!in_array($gender, ['0', '1', '2'], true)) { $gender = '0'; }
// Meta CAPI: shared event_id (client Pixel sends the same one → dedup) and the
// cookie-consent level the client recorded ('all' = marketing tracking allowed).
$eventId       = (string)($_POST['event_id'] ?? '');
if (!preg_match('/^[A-Za-z0-9._-]{8,64}$/', $eventId)) { $eventId = bin2hex(random_bytes(16)); }
$consentLevel  = (string)($_POST['_consent'] ?? '');

// İzin verilen hizmet seçenekleri
$allowed_services = [
    'gastric-sleeve'    => 'Gastric Sleeve',
    'gastric-bypass'    => 'Gastric Bypass',
    'metabolic-surgery' => 'Metabolic Surgery',
    'stomach-balloon'   => 'Stomach Balloon',
    'not-sure'          => 'Not sure yet',
    'other'             => 'Other / General enquiry',
];

// -- 5. Validate --------------------------------------------------------------
$errors = [];

if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 80) {
    $errors['name'] = 'Please enter your full name.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
// Phone — accept either a valid E.164 in full_phone OR a sane raw input in phone.
// E.164 example: +447491068686 (8–15 digits after the leading "+").
$hasValidFull = $fullPhone !== '' && (bool) preg_match('/^\+\d{8,15}$/', $fullPhone);
$hasValidRaw  = $phone     !== '' && (bool) preg_match('/^[\d\s+\-().]{7,20}$/', $phone);
if (!$hasValidFull && !$hasValidRaw) {
    $errors['phone'] = 'Please enter a valid phone number.';
}
if ($service === '' || !array_key_exists($service, $allowed_services)) {
    $errors['service'] = 'Please choose a treatment.';
}
if ($message !== '' && mb_strlen($message) > 2000) {
    $errors['message'] = 'Message is too long (max 2000 characters).';
}
if (!$consent) {
    $errors['consent'] = 'Please confirm you have read our privacy policy.';
}

if ($errors) {
    if ($isAjax) {
        json_response([
            'status'  => 'error',
            'message' => 'Please correct the highlighted fields and try again.',
            'errors'  => $errors,
        ], 422);
    }
    flash_redirect('error', [
        'message' => 'Please correct the highlighted fields and try again.',
        'errors'  => $errors,
        'old'     => [
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'full_phone' => $fullPhone,
            'service'    => $service,
            'gender'     => $gender,
            'message'    => $message,
            'consent'    => $consent,
        ],
    ]);
}

// -- 5b. CRM'e lead gönder (non-fatal) ---------------------------------------
// affiliateID='website' → CRM geolocates the IP and forces service=1; we only
// send the fields it reads from POST. Failure here must not block the visitor,
// so we log it and fall through to the email notification below.
$crm = crm_add_lead([
    'name'        => $name,
    'email'       => $email,
    'phone'       => $phone,
    'full_phone'  => $fullPhone !== '' ? $fullPhone : $phone,
    'gender'      => (int)$gender, // 0=unspecified, 1=Male, 2=Female
    'language'    => 'en',         // UK site — CRM maps 'en' → 1
    'ip'          => $_SERVER['REMOTE_ADDR'] ?? '',
    'affiliateID' => 'website',
    'surgery_id'  => crm_surgery_id($service),
]);
if (!$crm['ok']) {
    @error_log('[CRM addLeads] ' . ($crm['error'] ?? 'unknown') . ' — ' . $email);
}

// -- 6. E-posta gönder --------------------------------------------------------
$service_label = $allowed_services[$service];
$ip            = $_SERVER['REMOTE_ADDR']     ?? 'unknown';
$ua            = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$now           = date('Y-m-d H:i:s');

$subject = sprintf('[%s] New enquiry — %s', SITE_NAME, $service_label);

$phoneDisplay = $fullPhone !== '' ? $fullPhone : $phone;

$body  = "New enquiry received from " . SITE_URL . "\n";
$body .= "-------------------------------------------\n";
$body .= "Name:     {$name}\n";
$body .= "Email:    {$email}\n";
$body .= "Phone:    {$phoneDisplay}\n";
if ($fullPhone !== '' && $fullPhone !== $phone) {
    $body .= "Raw:      {$phone}\n";
}
$body .= "Service:  {$service_label}\n";
$body .= "Date:     {$now} (server time)\n";
$body .= "-------------------------------------------\n";
$body .= "Message:\n";
$body .= ($message !== '' ? $message : '(none provided)') . "\n";
$body .= "-------------------------------------------\n";
$body .= "IP:       {$ip}\n";
$body .= "Agent:    {$ua}\n";

// Reply-To = ziyaretçinin e-postası, From = site adresi
// CRLF/header injection'a karşı başlıkları temizle
$safe_name = preg_replace('/[\r\n]+/', ' ', $name) ?? '';
$safe_mail = preg_replace('/[\r\n]+/', '',  $email) ?? '';

$headers   = [];
$headers[] = 'From: ' . SITE_NAME . ' <no-reply@bariatricistanbul.co.uk>';
$headers[] = 'Reply-To: ' . $safe_name . ' <' . $safe_mail . '>';
$headers[] = 'X-Mailer: PHP/' . phpversion();
$headers[] = 'Content-Type: text/plain; charset=UTF-8';

$mail_ok = false;

if (ENV === 'production') {
    $mail_ok = @mail(EMAIL, $subject, $body, implode("\r\n", $headers));
} else {
    // Geliştirme: maili logla, başarılı kabul et
    $log_dir = __DIR__ . '/../logs';
    if (!is_dir($log_dir)) {
        @mkdir($log_dir, 0775, true);
    }
    $log_file = $log_dir . '/contact-' . date('Y-m') . '.log';
    @file_put_contents(
        $log_file,
        "==== {$now} ====\nTo: " . EMAIL . "\nSubject: {$subject}\n\n{$body}\n\n",
        FILE_APPEND | LOCK_EX
    );
    $mail_ok = true;
}

// -- 6b. Durable lead log (safety net) ----------------------------------------
// Persist EVERY lead to disk regardless of CRM/email outcome, so a lead is never
// lost even if both downstreams fail. This is PII — the logs/ directory is
// blocked from HTTP access via logs/.htaccess (Require all denied).
$leadLogDir = __DIR__ . '/../logs';
if (!is_dir($leadLogDir)) {
    @mkdir($leadLogDir, 0775, true);
}
$leadRecord = [
    'ts'          => $now,
    'name'        => $name,
    'email'       => $email,
    'phone'       => $phone,
    'full_phone'  => $fullPhone,
    'service'     => $service,
    'gender'      => (int) $gender,
    'message'     => $message,
    'ip'          => $ip,
    'crm_ok'      => (bool) ($crm['ok'] ?? false),
    'crm_lead_id' => $crm['lead_id'] ?? null,
    'crm_error'   => $crm['error'] ?? null,
    'mail_ok'     => (bool) $mail_ok,
];
@file_put_contents(
    $leadLogDir . '/leads-' . date('Y-m') . '.jsonl',
    json_encode($leadRecord, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
    FILE_APPEND | LOCK_EX
);

// -- 6c. Meta CAPI server-side Lead (consent-gated, non-fatal) -----------------
// Only fires when the visitor accepted all cookies ('all') — matching the
// client Pixel. Shares $eventId with the Pixel for deduplication.
if ($consentLevel === 'all') {
    $capi = meta_capi_send_lead([
        'event_id'         => $eventId,
        'email'            => $email,
        'phone'            => $fullPhone !== '' ? $fullPhone : $phone,
        'name'             => $name,
        'service'          => $service_label,
        'client_ip'        => $ip,
        'user_agent'       => $ua,
        'fbp'              => $_COOKIE['_fbp'] ?? '',
        'fbc'              => $_COOKIE['_fbc'] ?? '',
        'external_id'      => $crm['lead_id'] ?? $email,
        'event_source_url' => $_SERVER['HTTP_REFERER'] ?? SITE_URL,
    ]);
    if (!$capi['ok']) {
        @error_log('[Meta CAPI] ' . ($capi['error'] ?? 'unknown') . ' — ' . $email);
    }
}

if (!$mail_ok) {
    if ($isAjax) {
        json_response([
            'status'  => 'error',
            'message' => 'Sorry, we could not send your message. Please WhatsApp us instead.',
        ], 502);
    }
    flash_redirect('error', [
        'message' => 'Sorry, we could not send your message. Please WhatsApp us instead.',
        'old' => [
            'name'    => $name,
            'email'   => $email,
            'phone'   => $phone,
            'service' => $service,
            'message' => $message,
        ],
    ]);
}

// -- 7. Success ---------------------------------------------------------------
// Rotate the CSRF token (single-use) so a follow-up submit has to refresh.
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$successMessage = 'Thank you, ' . $name . '. Our UK patient team will contact you within one working day.';

if ($isAjax) {
    json_response([
        'status'     => 'success',
        'message'    => $successMessage,
        'csrf_token' => $_SESSION['csrf_token'],  // client can refresh the hidden input
    ]);
}

flash_redirect('success', ['message' => $successMessage]);