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
    $result = register_user(
        (string) ($_POST['name'] ?? ''),
        (string) ($_POST['email'] ?? ''),
        (string) ($_POST['password'] ?? ''),
        (string) ($_POST['invite'] ?? '')
    );
    if ($result['ok']) {
        flash_set('ok', $result['message']);
        header('Location: /trip');
        exit;
    }
    $error = $result['message'];
}

$pageTitle = 'Join — Trips for the Chat';
$pageDescription = 'Join the group trip desk with the invite code from the chat.';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow">Join</p>
        <h1>Come in with the code from the chat.</h1>
        <p class="lede">Family and extras are welcome. Same code. First person in becomes the admin.</p>
    </div>
</section>

<section class="section">
    <div class="wrap narrow">
        <form class="contact-form" method="post" action="/join">
            <?= csrf_field() ?>
            <?php if ($error !== ''): ?>
                <p class="form-status is-err"><?= e($error) ?></p>
            <?php endif; ?>
            <label>
                <span>Name</span>
                <input type="text" name="name" autocomplete="name" required minlength="2" maxlength="80" value="<?= e((string) ($_POST['name'] ?? '')) ?>">
            </label>
            <label>
                <span>Email</span>
                <input type="email" name="email" autocomplete="email" required maxlength="120" value="<?= e((string) ($_POST['email'] ?? '')) ?>">
            </label>
            <label>
                <span>Password</span>
                <input type="password" name="password" autocomplete="new-password" required minlength="8">
            </label>
            <label>
                <span>Invite code</span>
                <input type="text" name="invite" autocomplete="one-time-code" required maxlength="40" value="<?= e((string) ($_POST['invite'] ?? '')) ?>">
            </label>
            <button class="btn btn-primary" type="submit">Join the trip desk</button>
            <p class="meta">Already in? <a href="/login">Log in</a>.</p>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
