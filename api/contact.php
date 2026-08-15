<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');

function tftc_json(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    tftc_json(405, ['ok' => false, 'message' => 'Method not allowed.']);
}

$raw = file_get_contents('php://input');
if ($raw === false || strlen($raw) > 20000) {
    tftc_json(413, ['ok' => false, 'message' => 'Request is too large.']);
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    tftc_json(400, ['ok' => false, 'message' => 'Invalid request.']);
}

if (trim((string) ($data['website'] ?? '')) !== '') {
    tftc_json(200, ['ok' => true, 'message' => 'Thanks — we got it.']);
}

$root = dirname(__DIR__);
$rateDir = $root . '/data/rate';
$subDir = $root . '/data/submissions';
foreach ([$rateDir, $subDir] as $dir) {
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        tftc_json(500, ['ok' => false, 'message' => 'Could not store the note.']);
    }
}

$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$rateFile = $rateDir . '/' . hash('sha256', $ip) . '.json';
$now = time();
$hits = [];
if (is_file($rateFile)) {
    $existing = json_decode((string) file_get_contents($rateFile), true);
    if (is_array($existing)) {
        $hits = array_values(array_filter($existing, static fn($t) => is_int($t) && $t > $now - 3600));
    }
}
if (count($hits) >= 6) {
    tftc_json(429, ['ok' => false, 'message' => 'Too many notes from this network. Try later.']);
}
$hits[] = $now;
file_put_contents($rateFile, json_encode($hits), LOCK_EX);

$name = trim((string) ($data['name'] ?? ''));
$email = trim((string) ($data['email'] ?? ''));
$topic = trim((string) ($data['topic'] ?? ''));
$message = trim((string) ($data['message'] ?? ''));
$allowedTopics = ['pitch', 'correction', 'hello'];

if (strlen($name) < 2 || strlen($name) > 80) {
    tftc_json(400, ['ok' => false, 'message' => 'Please add your name.']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    tftc_json(400, ['ok' => false, 'message' => 'Please use a real email address.']);
}
if (!in_array($topic, $allowedTopics, true)) {
    tftc_json(400, ['ok' => false, 'message' => 'Please choose a topic.']);
}
if (strlen($message) < 20 || strlen($message) > 4000) {
    tftc_json(400, ['ok' => false, 'message' => 'Give the note a little more detail.']);
}

$record = [
    'at' => gmdate('c'),
    'name' => $name,
    'email' => $email,
    'topic' => $topic,
    'message' => $message,
];
$filename = $subDir . '/' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.json';
file_put_contents($filename, json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
chmod($filename, 0600);

$subject = 'Trips for the Chat: ' . $topic;
$body = "Name: {$name}\nEmail: {$email}\nTopic: {$topic}\n\n{$message}\n";
$headers = [
    'From: ' . CONTACT_FROM,
    'Reply-To: ' . $name . ' <' . $email . '>',
    'Content-Type: text/plain; charset=UTF-8',
];
@mail(CONTACT_EMAIL, $subject, $body, implode("\r\n", $headers));

tftc_json(200, ['ok' => true, 'message' => 'Thanks — we got it.']);
