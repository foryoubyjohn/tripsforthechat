# Deployment — tripsforthechat.com

## Paths

| Path | Purpose |
|------|---------|
| `~/repos/tripsforthechat.git` | Bare Git repo (push target) |
| `~/tripsforthechat.com/` | cPanel document root |
| `~/git-deploy-tripsforthechat.log` | Post-receive log |

SSH:

```bash
ssh -p 2222 agmsxxte@50.6.160.176
```

## One-time server setup

Already done for the first launch. If you ever rebuild the bare repo:

```bash
ssh -p 2222 agmsxxte@50.6.160.176
git init --bare ~/repos/tripsforthechat.git
# copy scripts/post-receive to ~/repos/tripsforthechat.git/hooks/post-receive
chmod +x ~/repos/tripsforthechat.git/hooks/post-receive
```

Optional: override the inbound mail address without committing it:

```bash
cat > ~/tripsforthechat.com/includes/config.local.php <<'EOF'
<?php
define('CONTACT_EMAIL', 'you@example.com');
EOF
chmod 600 ~/tripsforthechat.com/includes/config.local.php
```

`config.local.php` is gitignored. The hook will not overwrite it.

## Ongoing deploys

From the laptop:

```bash
git push origin main
git push hostgator main
```

The hook checks out `main` into the addon-domain docroot and leaves `.well-known/` and `cgi-bin/` alone (those stay untracked).

## GitHub Actions

`.github/workflows/deploy.yml` also pushes `main` to HostGator. The repo needs the `HOSTGATOR_DEPLOY_KEY` secret (same private key used by the other HostGator sites).
