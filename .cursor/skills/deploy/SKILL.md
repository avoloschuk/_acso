---
name: deploy
description: >-
  Deploy ACSO static prototype/ to staging …/ui/ via SSH
  (scripts/deploy-staging-ui.sh). Never production. Use when the user
  invokes /deploy, says «деплой», «deploy staging», or asks to upload
  the prototype to staging.samoorg.com.ua/ui/.
disable-model-invocation: true
---

# Deploy staging UI

## Do this

1. Confirm target is **staging only** — never `public_html` / prod.
2. From repo root run:

```bash
./scripts/deploy-staging-ui.sh
```

3. Script loads `secrets/acso.env` (SSH + `STAGING_*`). Needs network + permission to use local secrets/SSH key.
4. On success, report the URL printed by the script (normally `https://staging.samoorg.com.ua/ui/`).
5. If HTTP 403 after deploy: dirs must be `755`, files `644` — the script already `chmod`s; re-run or fix over SSH if an old deploy left bad modes.

## CI vs local

- **Local `/deploy`:** now; also syncs gitignored content imgs from disk.
- **CI:** merge to `main` → `.github/workflows/deploy-staging-ui.yml` → same script; see `scripts/CI-CD.md`.

## Rules

- **Prod is read-only** — refuse any deploy to production docroot/DNS.
- Do not echo secrets, private keys, or passwords.
- Preserve gitignored content on server: `img/team|board|directions|news`, `content/` (script handles this).
- Local content dirs under `prototype/` are synced when present on disk.

## SSH smoke (optional)

```bash
ssh -i secrets/ssh/acso_deploy_ed25519 -p 22 samoorg@plskm36.hostsila.org 'echo OK'
```

(Key path / host come from `secrets/acso.env` if different.)
