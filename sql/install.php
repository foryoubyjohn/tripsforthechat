<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This installer is CLI only.\n");
}

require_once dirname(__DIR__) . '/includes/db.php';

$pdo = tftc_pdo();
$sql = file_get_contents(__DIR__ . '/schema.sql');
if ($sql === false) {
    fwrite(STDERR, "Could not read schema.sql\n");
    exit(1);
}

$pdo->exec($sql);

$alters = [
    'options' => [
        'travel_mode' => 'travel_mode VARCHAR(20) NULL',
        'meta' => 'meta TEXT NULL',
    ],
    'rsvps' => [
        'travel_mode' => "travel_mode VARCHAR(20) NOT NULL DEFAULT 'undecided'",
        'travel_from' => 'travel_from VARCHAR(120) NULL',
        'travel_seats' => 'travel_seats TINYINT UNSIGNED NOT NULL DEFAULT 0',
        'travel_detail' => 'travel_detail VARCHAR(240) NULL',
    ],
];
foreach ($alters as $table => $columns) {
    foreach ($columns as $name => $definition) {
        $safeName = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $name);
        $exists = $pdo->query("SHOW COLUMNS FROM `{$table}` LIKE '{$safeName}'")->fetch();
        if ($exists === false) {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN {$definition}");
        }
    }
}

$invite = setting('invite_code');
if ($invite === null || $invite === '') {
    $invite = 'CHAT-' . strtoupper(bin2hex(random_bytes(3)));
    db_query('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', ['invite_code', $invite]);
}

$trip = db_one('SELECT id FROM trips WHERE slug = ?', ['orlando-2027']);
if ($trip === null) {
    db_insert(
        'INSERT INTO trips (slug, title, destination, when_label, summary, status) VALUES (?, ?, ?, ?, ?, ?)',
        [
            'orlando-2027',
            'Orlando again — bigger crew',
            'Orlando, Florida',
            'Next year',
            'Three of us and our families just did SeaWorld and Universal. Next year we want more of the group chat, their families, and maybe a few people who are not in the chat. Looking at one large Airbnb (8–9 bedrooms) or a few houses in the same neighborhood so everyone stays close.',
            'planning',
        ]
    );
}

echo "Install complete.\n";
echo "Invite code: {$invite}\n";
echo "First person to join with that code becomes admin.\n";
