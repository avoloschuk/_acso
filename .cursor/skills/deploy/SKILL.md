---
name: deploy
description: >-
  Deploy ACSO static prototype/ to staging …/ui/ via SSH or via gitflow CI.
  Use for /deploy, «деплой», pipeline test, or merge-to-main deploy.
disable-model-invocation: true
---

# Deploy staging UI

## Gitflow pipeline (default for features)

```
feedback → branch feature/… → commit/push → PR → merge main → Actions deploy → /ui/
```

1. From updated `main`: `git checkout -b feature/…`
2. Change `prototype/` (and scripts if needed)
3. Commit + `git push -u origin HEAD`
4. `gh pr create --base main` (or open PR in UI)
5. Merge PR → **push to `main`** triggers `.github/workflows/deploy-staging-ui.yml`
6. Check Action: https://github.com/avoloschuk/_acso/actions/workflows/deploy-staging-ui.yml
7. Verify: https://staging.samoorg.com.ua/ui/ (+ any test marker file)

Show every shell command and its result snippet in chat (see rule `show-shell-commands`).

## Local `/deploy` (adhoc, no merge)

```bash
./scripts/deploy-staging-ui.sh
```

- Staging **only** — never `public_html` / prod
- Loads `secrets/acso.env`; needs network + SSH key permission
- Syncs gitignored content imgs when present on disk
- Script `chmod` 755/644 after upload (avoids Hostpro 403)
- Report URL: `https://staging.samoorg.com.ua/ui/`

## CI secrets (one-time)

```bash
./scripts/gh-set-deploy-secrets.sh
```

Needs `gh` with `repo` + `workflow`. Docs: `scripts/CI-CD.md`.

## Rules

- **Prod read-only** until cutover
- Never echo secrets / private keys / passwords
- Preserve server content dirs: `img/team|board|directions|news`, `content/`
