# Trips for the Chat

Private trip desk for the group chat. Live at [tripsforthechat.com](https://tripsforthechat.com).

People join with an invite code, RSVP with family headcount, add options (Airbnbs, flights, rides, activities), and vote. Votes show names.

Runs on HostGator shared hosting: PHP + MySQL. No Composer, no build step.

## Local

Needs PHP and MySQL. Copy `includes/config.local.php` with local DB credentials, then:

```bash
php sql/install.php
php -S localhost:8080
```

The first person to join with the printed invite code becomes admin.

## Deploy

```bash
git push origin main
git push hostgator main
```

On a fresh server, create the MySQL database, write `includes/config.local.php` (gitignored), then:

```bash
ssh -p 2222 agmsxxte@50.6.160.176
cd ~/tripsforthechat.com
php sql/install.php
```

See [DEPLOYMENT.md](DEPLOYMENT.md).
