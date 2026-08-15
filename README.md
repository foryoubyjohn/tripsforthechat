# Trips for the Chat

Editorial travel site for [tripsforthechat.com](https://tripsforthechat.com): short itineraries written to be used, then sent.

Runs on HostGator shared hosting as PHP + static assets. No build step, no Composer, no database.

## Local

```bash
cd ~/projects/tripsforthechat
php -S localhost:8080
```

Open `http://localhost:8080`.

## Pages

- `/` — home
- `/trips` — all itineraries
- `/trips/{slug}` — a single guide
- `/about`
- `/contact` — pitch form (stored under `data/submissions/`, emailed when `mail()` works)

Trip copy lives in `includes/trips-data.php`.

## Deploy

Push `main` to both remotes:

```bash
git push origin main
git push hostgator main
```

The HostGator post-receive hook checks out into `~/tripsforthechat.com`. See [DEPLOYMENT.md](DEPLOYMENT.md).
