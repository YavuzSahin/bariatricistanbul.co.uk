<?php
declare(strict_types=1);

/**
 * CRM integration — pushes website leads into the central CRM.
 *
 * Endpoint: https://crm.bariatricistanbul.com/action/addLeads (POST, form-encoded)
 *
 * For affiliateID='website' the CRM geolocates the IP itself and forces
 * service=1 (Bariatric); country/city/zip/age/weight/height are derived
 * server-side, so we do NOT send them. surgery_id is always read from POST.
 * Fields this form does not collect (gender) are sent as 0 as the CRM expects.
 *
 * The CRM dedupes on full_phone — send a stable E.164 value.
 */

const CRM_ADD_LEAD_URL = 'https://crm.bariatricistanbul.com/action/addLeads';
const CRM_TIMEOUT      = 8; // seconds

/**
 * Our form's service slug → CRM surgery_id (only meaningful for service=1).
 * Mirrors includes/packages.php PACKAGE_SURGERY_LABELS.
 * Unmapped treatments (balloon, metabolic, not-sure, other) → 0.
 */
const CRM_SURGERY_MAP = [
    'gastric-sleeve' => 3,
    'gastric-bypass' => 32,
];

/** Map a form service slug to the CRM surgery_id (0 when not a mapped surgery). */
function crm_surgery_id(string $serviceSlug): int {
    return CRM_SURGERY_MAP[$serviceSlug] ?? 0;
}

/**
 * POST a lead to the CRM.
 *
 * Never throws — CRM failure is non-fatal for the visitor (the email is the
 * backup notification). Returns:
 *   ['ok' => bool, 'lead_id' => ?int, 'error' => ?string]
 *
 * Note: the CRM returns status:2 with "already on system" for a duplicate
 * phone — that is reported as ok:false but is not a real error.
 */
function crm_add_lead(array $fields): array {
    $post = http_build_query($fields);

    if (function_exists('curl_init')) {
        $ch = curl_init(CRM_ADD_LEAD_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $post,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => CRM_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_USERAGENT      => 'bariatricistanbul.co.uk/1.0',
        ]);
        $body  = curl_exec($ch);
        $errno = curl_errno($ch);
        $err   = curl_error($ch);
        curl_close($ch);
        if ($errno !== 0) {
            return ['ok' => false, 'lead_id' => null, 'error' => "curl: {$err}"];
        }
    } else {
        // Fallback when cURL is unavailable.
        $ctx = stream_context_create([
            'http' => [
                'method'        => 'POST',
                'header'        => "Content-Type: application/x-www-form-urlencoded\r\nAccept: application/json\r\n",
                'content'       => $post,
                'timeout'       => CRM_TIMEOUT,
                'ignore_errors' => true,
            ],
        ]);
        $body = @file_get_contents(CRM_ADD_LEAD_URL, false, $ctx);
        if ($body === false) {
            return ['ok' => false, 'lead_id' => null, 'error' => 'http request failed'];
        }
    }

    $data = json_decode((string)$body, true);
    if (is_array($data) && (int)($data['status'] ?? 0) === 1) {
        return [
            'ok'      => true,
            'lead_id' => isset($data['lead_id']) ? (int)$data['lead_id'] : null,
            'error'   => null,
        ];
    }

    $msg = is_array($data)
        ? strip_tags((string)($data['message'] ?? 'rejected'))
        : 'bad response';
    return ['ok' => false, 'lead_id' => null, 'error' => $msg];
}
