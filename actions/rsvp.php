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
$travelMode = (string) ($_POST['travel_mode'] ?? 'undecided');
$travelFrom = trim((string) ($_POST['travel_from'] ?? ''));
$travelDetail = trim((string) ($_POST['travel_detail'] ?? ''));
$travelSeats = (int) ($_POST['travel_seats'] ?? 0);

$trip = db_one('SELECT slug FROM trips WHERE id = ?', [$tripId]);
$modes = tftc_travel_modes();
if ($trip === null || !in_array($status, ['going', 'maybe', 'not_going'], true) || !isset($modes[$travelMode])) {
    flash_set('err', 'Could not save that RSVP.');
    header('Location: /trip');
    exit;
}

$adults = max(1, min(20, $adults));
$kids = max(0, min(20, $kids));
$travelSeats = $travelMode === 'driving' ? max(0, min(20, $travelSeats)) : 0;
if ($travelMode === 'undecided') {
    $travelFrom = '';
    $travelDetail = '';
    $travelSeats = 0;
}
if (strlen($notes) > 400) {
    $notes = substr($notes, 0, 400);
}
if (strlen($travelFrom) > 120) {
    $travelFrom = substr($travelFrom, 0, 120);
}
if (strlen($travelDetail) > 240) {
    $travelDetail = substr($travelDetail, 0, 240);
}

db_query(
    'INSERT INTO rsvps (trip_id, user_id, status, adults, kids, notes, travel_mode, travel_from, travel_seats, travel_detail)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
        status = VALUES(status),
        adults = VALUES(adults),
        kids = VALUES(kids),
        notes = VALUES(notes),
        travel_mode = VALUES(travel_mode),
        travel_from = VALUES(travel_from),
        travel_seats = VALUES(travel_seats),
        travel_detail = VALUES(travel_detail)',
    [
        $tripId,
        $user['id'],
        $status,
        $adults,
        $kids,
        $notes === '' ? null : $notes,
        $travelMode,
        $travelFrom === '' ? null : $travelFrom,
        $travelSeats,
        $travelDetail === '' ? null : $travelDetail,
    ]
);

flash_set('ok', 'RSVP saved.');
header('Location: /trip/' . rawurlencode((string) $trip['slug']));
exit;
