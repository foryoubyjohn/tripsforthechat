<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? 'The group chat trip desk — vote on houses, flights, rides, and days.';
$canonical = SITE_URL . (current_path() === '/' ? '/' : current_path());
$user = current_user();
$flash = flash_take();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#1c1914">
    <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,640;1,9..144,500&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="wrap header-inner">
            <a class="wordmark" href="<?= $user ? '/trip' : '/' ?>">
                <span class="wordmark-trips">Trips</span>
                <span class="wordmark-rest">for the chat</span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
                <span class="nav-toggle-bar"></span>
                <span class="sr-only">Menu</span>
            </button>
            <nav id="site-nav" class="site-nav">
                <?php if ($user): ?>
                    <a class="nav-link<?= nav_active('/trip') ?>" href="/trip">The trip</a>
                    <a class="nav-link<?= nav_active('/about') ?>" href="/about">How this works</a>
                    <span class="nav-user"><?= e($user['name']) ?></span>
                    <a class="nav-link" href="/logout">Log out</a>
                <?php else: ?>
                    <a class="nav-link<?= nav_active('/') ?>" href="/">Home</a>
                    <a class="nav-link<?= nav_active('/about') ?>" href="/about">How this works</a>
                    <a class="nav-link<?= nav_active('/join') ?>" href="/join">Join</a>
                    <a class="nav-link<?= nav_active('/login') ?>" href="/login">Log in</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main id="main">
        <?php if ($flash): ?>
            <div class="wrap">
                <p class="flash flash-<?= e((string) $flash['type']) ?>"><?= e((string) $flash['message']) ?></p>
            </div>
        <?php endif; ?>
