<?php
declare(strict_types=1);

/**
 * Meta Conversions API (CAPI) — server-side Lead event.
 *
 * Sends a server-to-server `Lead` to Meta, deduplicated against the client
 * Pixel via a shared event_id. Recovers conversions lost to iOS/ITP/ad-blockers
 * (~30-40%). Consent-gated and non-fatal: a failure never blocks the lead.
 *
 * PII is SHA-256 hashed (lowercased+trimmed email; E.164-digits phone; name
 * parts) before sending — never plain. Endpoint: Graph API /{pixel}/events.
 */

const META_CAPI_API_VERSION = 'v21.0';
const META_CAPI_TIMEOUT      = 6; // seconds

/** SHA-256 of a normalised string, or null when empty. */
function meta_hash(string $value): ?string {
    $v = strtolower(trim($value));
    return $v === '' ? null : hash('sha256', $v);
}

/** Phone → digits only (with country code), then SHA-256. */
function meta_hash_phone(string $phone): ?string {
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    return $digits === '' ? null : hash('sha256', $digits);
}

/**
 * Fire a Lead event. $lead keys: event_id, email, phone, name, service,
 * client_ip, user_agent, fbp, fbc, external_id, event_source_url.
 *
 * @return array{ok:bool, error:?string, events_received:?int}
 */
function meta_capi_send_lead(array $lead): array {
    if (!defined('META_CAPI_TOKEN') || META_CAPI_TOKEN === '' || META_PIXEL_ID === '') {
        return ['ok' => false, 'error' => 'capi disabled (no token)', 'events_received' => null];
    }

    // Advanced matching — only include non-empty hashed fields.
    $userData = [];
    if ($h = meta_hash((string)($lead['email'] ?? '')))       { $userData['em'] = [$h]; }
    if ($h = meta_hash_phone((string)($lead['phone'] ?? '')))  { $userData['ph'] = [$h]; }

    $name = trim((string)($lead['name'] ?? ''));
    if ($name !== '') {
        $parts = preg_split('/\s+/', $name);
        if ($fn = meta_hash((string)$parts[0]))            { $userData['fn'] = [$fn]; }
        if (count($parts) > 1 && ($ln = meta_hash((string)end($parts)))) { $userData['ln'] = [$ln]; }
    }
    if (!empty($lead['external_id'])) { $userData['external_id'] = [hash('sha256', (string)$lead['external_id'])]; }
    if (!empty($lead['client_ip']))   { $userData['client_ip_address'] = (string)$lead['client_ip']; }
    if (!empty($lead['user_agent']))  { $userData['client_user_agent'] = (string)$lead['user_agent']; }
    if (!empty($lead['fbp']))         { $userData['fbp'] = (string)$lead['fbp']; }
    if (!empty($lead['fbc']))         { $userData['fbc'] = (string)$lead['fbc']; }

    $event = [
        'event_name'    => 'Lead',
        'event_time'    => time(),
        'action_source' => 'website',
        'user_data'     => $userData,
    ];
    if (!empty($lead['event_id']))         { $event['event_id']         = (string)$lead['event_id']; }
    if (!empty($lead['event_source_url'])) { $event['event_source_url'] = (string)$lead['event_source_url']; }
    if (!empty($lead['service'])) {
        $event['custom_data'] = ['content_name' => (string)$lead['service'], 'content_category' => 'bariatric-surgery'];
    }

    $payload = ['data' => [$event]];
    if (defined('META_CAPI_TEST_CODE') && META_CAPI_TEST_CODE !== '') {
        $payload['test_event_code'] = META_CAPI_TEST_CODE;
    }

    $url  = 'https://graph.facebook.com/' . META_CAPI_API_VERSION . '/' . META_PIXEL_ID
          . '/events?access_token=' . urlencode(META_CAPI_TOKEN);
    $json = json_encode($payload, JSON_UNESCAPED_SLASHES);

    if (!function_exists('curl_init')) {
        return ['ok' => false, 'error' => 'curl unavailable', 'events_received' => null];
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $json,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => META_CAPI_TIMEOUT,
        CURLOPT_CONNECTTIMEOUT => 4,
    ]);
    $res   = curl_exec($ch);
    $errno = curl_errno($ch);
    $err   = curl_error($ch);
    $code  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno !== 0) {
        return ['ok' => false, 'error' => "curl: {$err}", 'events_received' => null];
    }
    $data = json_decode((string)$res, true);
    if ($code === 200 && is_array($data) && isset($data['events_received'])) {
        return ['ok' => true, 'error' => null, 'events_received' => (int)$data['events_received']];
    }
    $msg = is_array($data) && isset($data['error']['message']) ? $data['error']['message'] : "http {$code}";
    return ['ok' => false, 'error' => $msg, 'events_received' => null];
}
