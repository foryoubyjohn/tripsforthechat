<?php
declare(strict_types=1);

$pageTitle = 'Contact — Trips for the Chat';
$pageDescription = 'Pitch a trip, ask a question, or tell us what the last itinerary missed.';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow">Contact</p>
        <h1>Pitch a trip. Or just write.</h1>
        <p class="lede">The best notes are specific: where you stayed, what you would skip, and the sentence you sent when you got home.</p>
    </div>
</section>

<section class="section">
    <div class="wrap narrow">
        <form id="contact-form" class="contact-form" method="post" action="/api/contact.php" novalidate>
            <label>
                <span>Name</span>
                <input type="text" name="name" autocomplete="name" required minlength="2" maxlength="80">
            </label>
            <label>
                <span>Email</span>
                <input type="email" name="email" autocomplete="email" required maxlength="120">
            </label>
            <label>
                <span>What is this about?</span>
                <select name="topic" required>
                    <option value="" selected disabled>Choose one</option>
                    <option value="pitch">Pitch a trip</option>
                    <option value="correction">Correction to a guide</option>
                    <option value="hello">Just saying hello</option>
                </select>
            </label>
            <label>
                <span>Message</span>
                <textarea name="message" rows="7" required minlength="20" maxlength="4000" placeholder="Where, how many days, and the line you would send the chat."></textarea>
            </label>
            <label class="hp" aria-hidden="true">
                <span>Website</span>
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </label>
            <p id="form-status" class="form-status" role="status" hidden></p>
            <button class="btn btn-primary" type="submit">Send</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
