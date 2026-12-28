# CI/CD — staging and production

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
| 4 | Review | **Squash and merge** в `main` (заголовок PR = conventional commit) |
| 5 | CI | bump `prototype/VERSION` + tag `vX.Y.Z` (если feat/fix/…) |
| 6 | CI | `scripts/deploy-staging-ui.sh` → staging `/ui/` |
| 7 | CI | `scripts/deploy-staging-wp.sh --theme-only` → тема `acso` у preview-WordPress на staging |

CI оновлює **лише файли теми**. База, uploads, `.htaccess` і сам WordPress з CI не змінюються; вручну: `./scripts/deploy-staging-wp.sh` (`--with-content` перезаписує тестову БД).

Local slash **`/deploy-local`** = тот же скрипт сразу (без мержа; ещё и content-картинки с диска).  
Gitflow slash **`/deploy-git`** = PR → squash `main` → этот Action.

## Версии (semver)

Источник правды: **`prototype/VERSION`** (сейчас `0.2.0`). CI сам пишет файл и ставит git-tag.

| Squash title PR | Bump |
|-----------------|------|
| `feat: …` | minor |
| `fix:` / `perf:` | patch |
| `feat!:` / `fix!:` / `BREAKING CHANGE` | major |
| `chore:` / `docs:` / `ci:` / `test:` / `style:` | без бампа (деплой всё равно) |

Скрипт: `scripts/bump-version.sh` · шаблон PR: `.github/PULL_REQUEST_TEMPLATE.md`  
Рекомендация в GitHub repo **Settings → General → Pull Requests**: включить Squash merge, остальное по вкусу.

## Production

**Placeholder.** Гілка `main` запускає job `production` з текстом-заглушкою. Коли буде новий хостинг: прописати деплой у цей job, environment `production` з власними secrets (`NEW_HOST_*`) і окремими правилами (наприклад, required reviewers).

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

`prototype/img/{team,board,directions,news}/` are **not** in Git. CI preserves them on the server; it does not upload new ones. To refresh mock media → `/deploy-local` (or `./scripts/deploy-staging-ui.sh`).

## Actions URL

https://github.com/avoloschuk/_acso/actions/workflows/deploy-staging-ui.yml
