<?php
// Receives the website's enquiry / review forms and emails them.
// Replaces Netlify Forms. Works on Hostinger shared hosting (PHP mail()).

// ---- Settings -------------------------------------------------------------
$TO_EMAIL   = 'Niteshyadav2311@gmail.com';            // where enquiries are sent
$FROM_EMAIL = 'noreply@bhutantravelmentors.com';      // should be an address on your own domain
// ---------------------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

// Spam honeypot: real visitors never fill this hidden field.
if (!empty($_POST['bot-field'])) {
    http_response_code(200);
    exit;
}

$forms = [
    'bhutan-quote-enquiry' => 'New Quote Request',
    'bhutan-chat-enquiry'  => 'New Live Chat Enquiry',
    'bhutan-guest-review'  => 'New Guest Review',
];
$formName = isset($_POST['form-name']) ? (string)$_POST['form-name'] : '';
if (!isset($forms[$formName])) {
    http_response_code(400);
    exit('Unknown form');
}

function clean_line($v) {
    $v = trim((string)$v);
    $v = str_replace(["\r", "\n"], ' ', $v);   // no header injection
    return mb_substr($v, 0, 200);
}

$lines = [];
$replyTo = '';
$visitorName = '';
foreach ($_POST as $key => $value) {
    if (in_array($key, ['form-name', 'bot-field', 'country_code'], true) || is_array($value)) continue;
    $value = mb_substr(trim((string)$value), 0, 5000);
    if ($value === '') continue;
    $label = ucwords(str_replace('_', ' ', $key));
    $lines[] = $label . ': ' . $value;
    if (in_array($key, ['email', 'visitor_email'], true) && filter_var($value, FILTER_VALIDATE_EMAIL)) $replyTo = $value;
    if (in_array($key, ['full_name', 'visitor_name', 'reviewer_name'], true)) $visitorName = clean_line($value);
}

$subject = $forms[$formName] . ($visitorName ? ' from ' . $visitorName : '') . ' - bhutantravelmentors.com';
$body  = $forms[$formName] . "\n\n" . implode("\n", $lines) . "\n\n";
$body .= 'Page: ' . clean_line($_SERVER['HTTP_REFERER'] ?? '-') . "\n";
$body .= 'Time: ' . date('Y-m-d H:i:s T') . "\n";

$headers  = 'From: Bhutan Travel Mentors Website <' . $FROM_EMAIL . ">\r\n";
if ($replyTo) $headers .= 'Reply-To: ' . clean_line($replyTo) . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = mail($TO_EMAIL, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers, '-f' . $FROM_EMAIL);

// The quote and chat forms post in the background (fetch) and show their own message.
// The review form is a normal submit, so send the visitor back with a thank-you.
$isAjax = isset($_SERVER['HTTP_SEC_FETCH_MODE']) && $_SERVER['HTTP_SEC_FETCH_MODE'] === 'cors';
if ($formName === 'bhutan-guest-review' && !$isAjax) {
    header('Location: /about?review=thanks');
    exit;
}

http_response_code($sent ? 200 : 500);
header('Content-Type: application/json');
echo json_encode(['ok' => (bool)$sent]);
