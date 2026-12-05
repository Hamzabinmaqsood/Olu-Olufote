<?php
declare(strict_types=1);

/* ---------------------------------------------------------------------------
 * Contact form handler for olufote.com
 *
 * CONFIRM THESE TWO VALUES BEFORE GOING LIVE.
 * $TO   — where enquiries land. Nothing here is served to visitors, so the
 *         address stays off the public page.
 * $FROM — must be an address ON THIS DOMAIN or most mail hosts will bin the
 *         message as spoofed. Create it in GoDaddy email first.
 * ------------------------------------------------------------------------- */
$TO   = 'olu@mortgageladder.com';
$FROM = 'noreply@olufote.com';

const MAX_PER_HOUR = 5;      // per IP
const MAX_LEN      = ['name' => 120, 'email' => 190, 'topic' => 80, 'message' => 5000];

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $code, array $payload): never {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

/* header injection: a newline in a header field lets an attacker add their own */
function clean(string $v, int $max): string {
    $v = str_replace(["\r", "\n", "\0"], ' ', $v);
    return mb_substr(trim($v), 0, $max);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed']);
}

/* honeypot: real people never fill this in */
if (!empty($_POST['_gotcha'])) {
    respond(200, ['ok' => true]);           // look successful, send nothing
}

$name    = clean((string)($_POST['name']    ?? ''), MAX_LEN['name']);
$email   = clean((string)($_POST['email']   ?? ''), MAX_LEN['email']);
$topic   = clean((string)($_POST['topic']   ?? 'Not specified'), MAX_LEN['topic']);
$message = mb_substr(trim((string)($_POST['message'] ?? '')), 0, MAX_LEN['message']);

$errors = [];
if ($name === '')                                      $errors['name']    = 'Please add your name';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))        $errors['email']   = 'Please check your email address';
if (mb_strlen($message) < 5)                           $errors['message'] = 'Please add a short message';
if ($errors) respond(422, ['ok' => false, 'errors' => $errors]);

/* light per-IP throttle; fails open if the temp dir is not writable */
$ip   = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$file = sys_get_temp_dir() . '/olufote_' . hash('sha256', $ip) . '.txt';
$hits = array_values(array_filter(
    is_readable($file) ? (array)json_decode((string)file_get_contents($file), true) : [],
    static fn($t) => is_int($t) && $t > time() - 3600
));
if (count($hits) >= MAX_PER_HOUR) {
    respond(429, ['ok' => false, 'error' => 'Too many messages from this address. Please try again later.']);
}
$hits[] = time();
@file_put_contents($file, json_encode($hits), LOCK_EX);

$subject = sprintf('[olufote.com] %s — %s', $topic, $name);
$body = "New enquiry from olufote.com\n\n"
      . "Name:    {$name}\n"
      . "Email:   {$email}\n"
      . "About:   {$topic}\n"
      . "Sent:    " . gmdate('D, d M Y H:i') . " UTC\n"
      . "IP:      {$ip}\n\n"
      . "-------------------------------------------\n\n"
      . $message . "\n";

$headers = implode("\r\n", [
    'From: olufote.com <' . $FROM . '>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=utf-8',
]);

if (!@mail($TO, $subject, $body, $headers, '-f' . $FROM)) {
    error_log('olufote.com contact form: mail() failed');
    respond(500, ['ok' => false, 'error' => 'Could not send the message']);
}

respond(200, ['ok' => true]);
