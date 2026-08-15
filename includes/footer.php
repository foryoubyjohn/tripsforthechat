    </main>
    <footer class="site-footer">
        <div class="wrap footer-inner">
            <div>
                <p class="footer-mark">Trips for the Chat</p>
                <p class="footer-note">The group chat’s trip desk. Invite only.</p>
            </div>
            <nav class="footer-nav" aria-label="Footer">
                <a href="/about">How this works</a>
                <?php if (current_user()): ?>
                    <a href="/trip">The trip</a>
                    <a href="/logout">Log out</a>
                <?php else: ?>
                    <a href="/join">Join</a>
                    <a href="/login">Log in</a>
                <?php endif; ?>
            </nav>
            <p class="footer-copy">&copy; <?= date('Y') ?> tripsforthechat.com</p>
        </div>
    </footer>
    <script src="/assets/js/main.js"></script>
</body>
</html>
