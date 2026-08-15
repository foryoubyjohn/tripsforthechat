<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /trip');
    exit;
}

$user = require_login();
csrf_verify();

if (!is_admin($user)) {
    flash_set('err', 'Only an admin can finalize the trip.');
    header('Location: /trip');
    exit;
}

$tripId = (int) ($_POST['trip_id'] ?? 0);
$trip = db_one('SELECT id, slug, status FROM trips WHERE id = ?', [$tripId]);
if ($trip === null) {
    flash_set('err', 'That trip is gone.');
    header('Location: /trip');
    exit;
}

$next = ($trip['status'] ?? '') === 'booked' ? 'planning' : 'booked';
db_query('UPDATE trips SET status = ? WHERE id = ?', [$next, $tripId]);
flash_set('ok', $next === 'booked' ? 'Trip finalized. House and van splits are locked.' : 'Trip reopened. Splits are estimates again.');
header('Location: /trip/' . rawurlencode((string) $trip['slug']));
exit;
