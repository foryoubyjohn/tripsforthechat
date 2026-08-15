# Deployment — tripsforthechat.com

## Paths

| Path | Purpose |
|------|---------|
| `~/repos/tripsforthechat.git` | Bare Git repo (push target) |
| `~/tripsforthechat.com/` | cPanel document root |
| `~/tripsforthechat.com/includes/config.local.php` | DB password (gitignored) |
| `~/git-deploy-tripsforthechat.log` | Post-receive log |

SSH:

```bash
ssh -p 2222 agmsxxte@50.6.160.176
```

## Database

cPanel names:

- Database: `agmsxxte_tftc`
- User: `agmsxxte_tftc`

`config.local.php` is not in git and is not overwritten by the deploy hook.

After the first code deploy, run once:

```bash
cd ~/tripsforthechat.com
php sql/install.php
```

That creates tables, the Orlando 2027 trip, and an invite code. The first person to join with that code is admin. The code also shows on the trip page for admins.

## Ongoing deploys

```bash
git push origin main
git push hostgator main
```
