<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================================================
// CENTRAL SITE CONFIGURATION (Change phone number here to update site)
// =====================================================================
define('SITE_NAME', 'TrueNorth Plumbing & Comfort');
define('SITE_SHORT_NAME', 'TrueNorth');
define('SITE_TAGLINE', '24/7 Licensed Plumbing, Drains & Heating — Vancouver & Lower Mainland');
define('SITE_PHONE_DISPLAY', '70xxxxx');
define('SITE_PHONE_TEL', '70xxxxx');
define('SITE_EMAIL', 'dispatch@truenorthplumbing.ca');
define('SITE_REGION', 'Vancouver & Lower Mainland, BC');
define('SITE_ADDRESS', '2150 Boundary Rd, Burnaby, BC V5M 3Z3');
define('SITE_HOURS', '24/7 Emergency Dispatch • Same-Day Appointments');

// =====================================================================
// DISPATCH ADMIN CREDENTIALS (Change before live client deployment!)
// Default Demo Login -> Username: admin | Password: TrueNorth2027!
// Tip: You can also replace SITE_ADMIN_PASSWORD_HASH with PHP's:
//      password_hash('YourNewStrongPassword', PASSWORD_DEFAULT)
// =====================================================================
define('SITE_ADMIN_USER', 'admin');
define('SITE_ADMIN_PASSWORD_HASH', 'pbkdf2_sha256$100000$743924072ea2021ba17732b079eb6e14$20c801ba165ac4c8c82e6fb7c97a5b99514e6e0e7b4918ddce189bf5b324ac23');
define('SITE_ADMIN_SESSION_KEY', 'tn_admin_authenticated');

define('DISPATCH_STATUS_OPTIONS', [
    'New',
    'Dispatched',
    'Quote Sent',
    'Completed',
    'Archived',
]);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function verify_admin_password(string $input, string $stored): bool {
    if (strpos($stored, '$') === 0) {
        return password_verify($input, $stored);
    }
    $parts = explode('$', $stored);
    if (count($parts) === 4 && $parts[0] === 'pbkdf2_sha256') {
        $derived = hash_pbkdf2('sha256', $input, $parts[2], (int)$parts[1]);
        return hash_equals($parts[3], $derived);
    }
    return false;
}

function get_requests_file_path(): string {
    $data_dir = __DIR__ . '/data';
    if (!is_dir($data_dir)) {
        @mkdir($data_dir, 0755, true);
    }
    return $data_dir . '/service_requests.json';
}

function load_service_requests(): array {
    $file_path = get_requests_file_path();
    if (!is_file($file_path)) {
        return [];
    }
    $decoded = json_decode((string)file_get_contents($file_path), true);
    return is_array($decoded) ? $decoded : [];
}

function save_service_requests(array $records): bool {
    $file_path = get_requests_file_path();
    $json = json_encode(array_values($records), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return @file_put_contents($file_path, $json . "\n", LOCK_EX) !== false;
}

function csv_safe_cell(string $value): string {
    if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $value;
    }
    return $value;
}

function handle_service_request(): array {
    $result = [
        'submitted' => false,
        'success'   => false,
        'errors'    => [],
        'ref_id'    => '',
        'old'       => [
            'full_name' => '',
            'phone'     => '',
            'email'     => '',
            'city'      => '',
            'service'   => '',
            'urgency'   => 'Same-Day Service',
            'details'   => '',
        ],
    ];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['service_request_form'])) {
        return $result;
    }

    $result['submitted'] = true;

    if (!empty($_POST['company_fax'])) {
        $result['errors'][] = 'Unable to process request. Please call us directly.';
        return $result;
    }

    $posted_token = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'], $posted_token)) {
        $result['errors'][] = 'Security session expired. Please refresh and submit again.';
        return $result;
    }

    $full_name = trim((string)($_POST['full_name'] ?? ''));
    $phone     = trim((string)($_POST['phone'] ?? ''));
    $email     = trim((string)($_POST['email'] ?? ''));
    $city      = trim((string)($_POST['city'] ?? ''));
    $service   = trim((string)($_POST['service'] ?? ''));
    $urgency   = trim((string)($_POST['urgency'] ?? 'Same-Day Service'));
    $details   = trim((string)($_POST['details'] ?? ''));

    $result['old'] = compact('full_name', 'phone', 'email', 'city', 'service', 'urgency', 'details');

    if (mb_strlen($full_name) < 2) {
        $result['errors'][] = 'Please enter your name.';
    }
    if (mb_strlen($phone) < 5) {
        $result['errors'][] = 'Please enter a phone number where our technician can reach you.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result['errors'][] = 'Please provide a valid email address.';
    }
    if ($service === '') {
        $result['errors'][] = 'Please select the repair or installation service you need.';
    }

    if (!empty($result['errors'])) {
        return $result;
    }

    $ref_id = 'TN-' . date('Y') . '-' . random_int(1000, 9999);
    $record = [
        'ref_id'       => $ref_id,
        'submitted_at' => date('Y-m-d H:i:s'),
        'full_name'    => $full_name,
        'phone'        => $phone,
        'email'        => $email,
        'city'         => $city !== '' ? $city : 'Lower Mainland',
        'service'      => $service,
        'urgency'      => $urgency,
        'details'      => $details,
        'status'       => 'New',
    ];

    $existing = load_service_requests();
    $existing[] = $record;
    save_service_requests($existing);

    $result['success'] = true;
    $result['ref_id']  = $ref_id;
    $result['old']     = array_fill_keys(array_keys($result['old']), '');
    $result['old']['urgency'] = 'Same-Day Service';

    return $result;
}
