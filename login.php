<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    header('Location: /trip');
    exit;
}

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_verify();
    if (login_user((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''))) {
        flash_set('ok', 'Welcome back.');
        header('Location: /trip');
        exit;
    }
    $error = 'Email or password is off. Try again.';
}

$pageTitle = 'Log in — Trips for the Chat';
$pageDescription = 'Log in to the group trip desk.';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow">Log in</p>
        <h1>Back to the trip.</h1>
    </div>
</section>

<section class="section">
    <div class="wrap narrow">
        <form class="contact-form" method="post" action="/login">
            <?= csrf_field() ?>
            <?php if ($error !== ''): ?>
                <p class="form-status is-err"><?= e($error) ?></p>
            <?php endif; ?>
            <label>
                <span>Email</span>
                <input type="email" name="email" autocomplete="email" required value="<?= e((string) ($_POST['email'] ?? '')) ?>">
            </label>
            <label>
                <span>Password</span>
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <button class="btn btn-primary" type="submit">Log in</button>
            <p class="meta">Need an account? <a href="/join">Join with the invite code</a>.</p>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
