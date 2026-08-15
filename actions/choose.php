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
    flash_set('err', 'Only an admin can mark the pick.');
    header('Location: /trip');
    exit;
}

$optionId = (int) ($_POST['option_id'] ?? 0);
$option = db_one(
    'SELECT o.id, o.trip_id, o.category, o.is_chosen, t.slug
     FROM options o JOIN trips t ON t.id = o.trip_id
     WHERE o.id = ?',
    [$optionId]
);
if ($option === null) {
    flash_set('err', 'That option is gone.');
    header('Location: /trip');
    exit;
}

if ((int) $option['is_chosen'] === 1) {
    db_query('UPDATE options SET is_chosen = 0 WHERE id = ?', [$optionId]);
    flash_set('ok', 'Pick unmarked.');
} else {
    db_query(
        'UPDATE options SET is_chosen = 0 WHERE trip_id = ? AND category = ?',
        [$option['trip_id'], $option['category']]
    );
    db_query('UPDATE options SET is_chosen = 1 WHERE id = ?', [$optionId]);
    flash_set('ok', 'Marked as the pick for that category.');
}

header('Location: /trip/' . rawurlencode((string) $option['slug']) . '#' . rawurlencode((string) $option['category']));
exit;
