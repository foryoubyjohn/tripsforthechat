<?php
declare(strict_types=1);

define('SITE_NAME', 'Trips for the Chat');
define('SITE_URL', 'https://tripsforthechat.com');
define('CONTACT_EMAIL', 'hello@tripsforthechat.com');
define('CONTACT_FROM', 'Trips for the Chat <noreply@tripsforthechat.com>');

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    require $local;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = is_string($uri) ? rtrim($uri, '/') : '';
    return $path === '' ? '/' : $path;
}

function nav_active(string $prefix): string
{
    $path = current_path();
    if ($prefix === '/' && $path === '/') {
        return ' is-active';
    }
    if ($prefix !== '/' && str_starts_with($path, $prefix)) {
        return ' is-active';
    }
    return '';
}
