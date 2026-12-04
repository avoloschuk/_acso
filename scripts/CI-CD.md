# CI/CD — staging UI

## Gitflow (feedback → staging)

```
feedback / задача
    → git checkout -b feature/FeedbackN   (или feature/короткое-имя)
    → пилим prototype/ + scripts
    → commit + push origin feature/…
    → Pull Request → main
    → Merge PR
         ↓
    GitHub Actions: Deploy staging UI
         ↓
    SSH → https://staging.samoorg.com.ua/ui/   (never production)
```

| Step | Who | What |
|------|-----|------|
| 1 | Dev | Branch `feature/…` from up-to-date `main` |
| 2 | Dev | Commit + push branch |
| 3 | Dev | Open PR → `main` |
| 4 | Review | Merge PR (squash or merge — любой push в `main`) |
| 5 | CI | `.github/workflows/deploy-staging-ui.yml` |
| 6 | CI | `scripts/deploy-staging-ui.sh` → staging `/ui/` |

Local slash **`/deploy`** = тот же скрипт сразу (без мержа; ещё и content-картинки с диска).

## Production

**Not wired.** Prod stays read-only until cutover. This Action only writes staging `/ui/`.

## GitHub repo secrets

Repo → **Settings → Secrets and variables → Actions** → New repository secret:

| Secret | Source (`secrets/acso.env` / key file) |
|--------|----------------------------------------|
| `SSH_HOST` | e.g. `plskm36.hostsila.org` |
| `SSH_USER` | e.g. `samoorg` |
| `SSH_PRIVATE_KEY` | **full body** of `secrets/ssh/acso_deploy_ed25519` (not a path) |
| `STAGING_DOCROOT` | e.g. `staging.samoorg.com.ua` (relative to home) |
| `STAGING_WP_URL` | e.g. `https://staging.samoorg.com.ua/` |
| `SSH_PORT` | optional, default `22` |

Pubkey for that private key must be **authorized** in cPanel SSH Access (already done for local deploy).

One-shot from a machine with `gh` logged in (`workflow` + `repo` scopes):

```bash
./scripts/gh-set-deploy-secrets.sh
```

## Content images (gitignored)

`prototype/img/{team,board,directions,news}/` are **not** in Git. CI preserves them on the server; it does not upload new ones. To refresh mock media → local `/deploy` (or `./scripts/deploy-staging-ui.sh`).

## Actions URL

https://github.com/avoloschuk/_acso/actions/workflows/deploy-staging-ui.yml
