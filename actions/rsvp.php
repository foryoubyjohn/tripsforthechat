<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /trip');
    exit;
}

$user = require_login();
csrf_verify();

$tripId = (int) ($_POST['trip_id'] ?? 0);
$status = (string) ($_POST['status'] ?? '');
$adults = (int) ($_POST['adults'] ?? 1);
$kids = (int) ($_POST['kids'] ?? 0);
$notes = trim((string) ($_POST['notes'] ?? ''));

$trip = db_one('SELECT slug FROM trips WHERE id = ?', [$tripId]);
if ($trip === null || !in_array($status, ['going', 'maybe', 'not_going'], true)) {
    flash_set('err', 'Could not save that RSVP.');
    header('Location: /trip');
    exit;
}

$adults = max(1, min(20, $adults));
$kids = max(0, min(20, $kids));
if (strlen($notes) > 400) {
    $notes = substr($notes, 0, 400);
}

db_query(
    'INSERT INTO rsvps (trip_id, user_id, status, adults, kids, notes)
     VALUES (?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE status = VALUES(status), adults = VALUES(adults), kids = VALUES(kids), notes = VALUES(notes)',
    [$tripId, $user['id'], $status, $adults, $kids, $notes === '' ? null : $notes]
);

flash_set('ok', 'RSVP saved.');
header('Location: /trip/' . rawurlencode((string) $trip['slug']));
exit;
