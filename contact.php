<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$token = (string) ($_POST['csrf_token'] ?? '');
if ($token === '' || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(419);
    echo json_encode(['ok' => false, 'message' => 'Your session expired. Reload the page and try again.']);
    exit;
}

if (!empty($_POST['website'])) {
    echo json_encode(['ok' => true, 'message' => 'Message sent.']);
    exit;
}

$lastSent = (int) ($_SESSION['contact_last_sent'] ?? 0);
if ($lastSent > 0 && time() - $lastSent < 30) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'message' => 'Please wait a moment before sending another message.']);
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$errors = [];
if ($name === '' || text_length($name) > 100) {
    $errors[] = 'Enter a valid name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || text_length($email) > 190) {
    $errors[] = 'Enter a valid email address.';
}
if ($message === '' || text_length($message) > 5000) {
    $errors[] = 'Enter a message between 1 and 5,000 characters.';
}
if (preg_match('/[\r\n]/', $email)) {
    $errors[] = 'Invalid email address.';
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$recipient = (string) config('contact_email');
$subject = 'Portfolio inquiry from ' . $name;
$body = "New portfolio inquiry\n\nName: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";
$host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
$host = preg_replace('/:\d+$/', '', $host) ?: 'localhost';
$host = preg_replace('/[^a-z0-9.-]/', '', $host) ?: 'localhost';

$headers = [
    'From: Portfolio Website <no-reply@' . $host . '>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . PHP_VERSION,
];

$sent = @mail($recipient, $subject, $body, implode("\r\n", $headers));
if (!$sent) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'The server mail service is not configured yet. Your email app will open as a fallback.',
        'fallback' => 'mailto:' . rawurlencode($recipient) . '?subject=' . rawurlencode($subject) . '&body=' . rawurlencode($body),
    ]);
    exit;
}

$_SESSION['contact_last_sent'] = time();
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
echo json_encode(['ok' => true, 'message' => 'Connection established. Your message was sent.']);
