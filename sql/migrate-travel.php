<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only\n");
}

require_once dirname(__DIR__) . '/includes/db.php';

$pdo = tftc_pdo();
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
            echo "added {$table}.{$name}\n";
        } else {
            echo "exists {$table}.{$name}\n";
        }
    }
}
