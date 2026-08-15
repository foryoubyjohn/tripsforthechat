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
$homeBase = (string) ($_POST['home_base'] ?? 'undecided');
$travelMode = (string) ($_POST['travel_mode'] ?? 'undecided');
$travelFrom = trim((string) ($_POST['travel_from'] ?? ''));
$travelDetail = trim((string) ($_POST['travel_detail'] ?? ''));
$travelSeats = (int) ($_POST['travel_seats'] ?? 0);
$needsPickup = isset($_POST['needs_pickup']) ? 1 : 0;
$advancedParty = isset($_POST['advanced_party']) ? 1 : 0;
$arriveLabel = trim((string) ($_POST['arrive_label'] ?? ''));
$roleInput = $_POST['advanced_roles'] ?? [];
$allowedRoles = array_keys(tftc_advanced_roles());
$roles = [];
if (is_array($roleInput)) {
    foreach ($roleInput as $role) {
        if (in_array((string) $role, $allowedRoles, true)) {
            $roles[] = (string) $role;
        }
    }
}

$trip = db_one('SELECT slug FROM trips WHERE id = ?', [$tripId]);
$modes = tftc_travel_modes();
$bases = tftc_home_bases();
if ($trip === null || !in_array($status, ['going', 'maybe', 'not_going'], true) || !isset($modes[$travelMode]) || !isset($bases[$homeBase])) {
    flash_set('err', 'Could not save that RSVP.');
    header('Location: /trip');
    exit;
}

$adults = max(1, min(20, $adults));
$kids = max(0, min(20, $kids));
$travelSeats = $travelMode === 'driving' ? max(0, min(20, $travelSeats)) : 0;
if (in_array($travelMode, ['undecided', 'local'], true)) {
    $travelFrom = '';
    $travelDetail = '';
    $travelSeats = 0;
}
if ($travelMode === 'local') {
    $needsPickup = 0;
}
if ($advancedParty !== 1) {
    $roles = [];
    $arriveLabel = '';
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
if (strlen($arriveLabel) > 120) {
    $arriveLabel = substr($arriveLabel, 0, 120);
}

db_query(
    'INSERT INTO rsvps (
        trip_id, user_id, status, adults, kids, notes,
        travel_mode, travel_from, travel_seats, travel_detail,
        home_base, needs_pickup, advanced_party, advanced_roles, arrive_label
     ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
        status = VALUES(status),
        adults = VALUES(adults),
        kids = VALUES(kids),
        notes = VALUES(notes),
        travel_mode = VALUES(travel_mode),
        travel_from = VALUES(travel_from),
        travel_seats = VALUES(travel_seats),
        travel_detail = VALUES(travel_detail),
        home_base = VALUES(home_base),
        needs_pickup = VALUES(needs_pickup),
        advanced_party = VALUES(advanced_party),
        advanced_roles = VALUES(advanced_roles),
        arrive_label = VALUES(arrive_label)',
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
        $homeBase,
        $needsPickup,
        $advancedParty,
        $roles === [] ? null : implode(',', $roles),
        $arriveLabel === '' ? null : $arriveLabel,
    ]
);

flash_set('ok', 'RSVP saved.');
header('Location: /trip/' . rawurlencode((string) $trip['slug']));
exit;
