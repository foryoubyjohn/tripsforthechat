<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /trip');
    exit;
}

$user = require_login();
csrf_verify();

$optionId = (int) ($_POST['option_id'] ?? 0);
$option = db_one(
    'SELECT o.id, o.category, t.slug FROM options o JOIN trips t ON t.id = o.trip_id WHERE o.id = ?',
    [$optionId]
);
if ($option === null) {
    flash_set('err', 'That option is gone.');
    header('Location: /trip');
    exit;
}

$existing = db_one('SELECT option_id FROM votes WHERE option_id = ? AND user_id = ?', [$optionId, $user['id']]);
if ($existing) {
    db_query('DELETE FROM votes WHERE option_id = ? AND user_id = ?', [$optionId, $user['id']]);
    flash_set('ok', 'Vote removed.');
} else {
    db_query('INSERT INTO votes (option_id, user_id) VALUES (?, ?)', [$optionId, $user['id']]);
    flash_set('ok', 'Vote in.');
}

header('Location: /trip/' . rawurlencode((string) $option['slug']) . '#' . rawurlencode((string) $option['category']));
exit;
