---
name: deploy-local
description: >-
  Deploy prototype/ to staging /ui/ from this machine via SSH (adhoc).
  Use for /deploy-local, «локальный деплой», refresh content imgs on staging.
disable-model-invocation: true
---

# Deploy local → staging `/ui/`

Adhoc заливка **с локального диска**. Не через GitHub Actions. Для CI/gitflow → skill **`/deploy-git`**.

```bash
./scripts/deploy-staging-ui.sh
```

- Staging **only** — never `public_html` / prod
- Loads `secrets/acso.env`; needs network + SSH key permission
- Syncs **gitignored** content imgs when present on disk (`img/team|board|directions|news`, `content/`)
- Script `chmod` 755/644 after upload (avoids Hostpro 403)
- Wipe target `/ui/` then upload (no stale CSS/JS)
- Report: `https://staging.samoorg.com.ua/ui/`

## Rules

- **Prod read-only** until cutover
- Never echo secrets / private keys / passwords
- Show command + short result in chat

## Not this skill

- PR → merge `staging` → Actions: use **`/deploy-git`**
- One-time CI secrets: `./scripts/gh-set-deploy-secrets.sh` (docs `scripts/CI-CD.md`)
