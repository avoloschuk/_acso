---
trigger: always_on
description: "ACSO dev workflow — Git, deploy, hosting split, cutover, WP tooling"
---

# Development workflow (ACSO)

## Hosting strategy

- **Legacy prod** (`samoorg.com.ua`, account `samoorg`, shared «Потужний»): **PHP 7.3**, WP ~5.3 — **do not change PHP** on this account; **read-only** for automation until cutover.
- **New stack**: separate **cheap hosting account** (e.g. Hostpro Cloud Site) with **PHP 8.2/8.3**, clean WP, own DB and SSH — **all theme/plugin dev and staging writes** there.
- **One PHP per cPanel account** on classic shared — no MultiPHP on current plan (`multiphp` unavailable). Different PHP versions = **different accounts**, not subdomain tricks.
- Optional later: **Multiadmin / Reseller** if many sites under one billing — not required for two environments.

## Git — source of truth (local repo)

**Code only — must stay WP-ready** (classes / `data-*` / enqueueable JS; content not baked into theme files).

### Author identity (agents)

- Commits / amend / tags: **Andrii Voloshchuk \<avoloshchuk@fairwaydev.com\>** via `GIT_AUTHOR_*` / `GIT_COMMITTER_*` (do **not** change global `git config`).
- **Never** add `Co-authored-by: Cursor <cursoragent@cursor.com>` (or any Cursor co-author trailer).
- If the environment injects that trailer on `git commit`, rewrite the tip with `git commit-tree` + `git reset --hard` so the message has no Cursor co-author.
- PR bodies: no «Made with Cursor» footer unless the user asks.

**Commit:**

- `prototype/` **code**: HTML, CSS, JS, fonts, brand logos, `data/*.json` schema/mocks
- `_docs/`, `scripts/`, `.cursor/rules/`, `.agents/rules/`
- `wp-content/themes/acso/` — the site theme (versioned; `acso-child` is a gitignored legacy scaffold, do not extend)

**Do not commit (content / secrets stay on disk):**

- `prototype/img/{team,board,directions,news}/`, `prototype/content/` — mock media; deploy copies them to staging `/ui/`, Git does not own them
- `secrets/acso.env`, `wp-config.php`, WP core, `uploads/`, server vendor, `_backups/`

**Do not** use server as primary Git for application code; deploy **from repo → staging**, not edit-only-on-server.

## What we deploy to the server (SSH only, staging / new account)

| Artifact | Target | Tool |
|----------|--------|------|
| Static **prototype** (code + on-disk content imgs) | `…/ui/` on staging docroot (never prod) | `scripts/deploy-staging-ui.sh` — wipe + tar/rsync + chmod 755/644 |
| **acso** theme | `wp-content/themes/acso/` on **new/staging** WP | SSH rsync/tar when theme exists |
| WP core, plugins, DB | Installed on server (WP admin / Toolkit / host); **not** in Git |

**FTP** — human fallback only; **prefer SSH** for agent and scripts.

## CI/CD (GitHub Actions → staging only)

```
feature/* → commit → PR → merge to main → Action deploys prototype/ → staging /ui/ + theme acso → staging WP
```

- Workflow: `.github/workflows/deploy-staging-ui.yml` (every **push to `main`**, incl. PR merge).
- Script: `scripts/deploy-staging-ui.sh` (same binary as `/deploy-local`; trigger differs).
- Skills: `/deploy-git` (CI path) · `/deploy-local` (SSH from laptop).
- Docs + secret setup: `scripts/CI-CD.md`, helper `scripts/gh-set-deploy-secrets.sh`.
- Repo secrets: `SSH_HOST`, `SSH_USER`, `SSH_PRIVATE_KEY` (key **body**), `STAGING_DOCROOT`, `STAGING_WP_URL` (+ optional `SSH_PORT`).
- **No production deploy** from CI until cutover is explicitly planned.
- Gitignored content imgs: CI **preserves** server copies; refresh media with `/deploy-local`.

## Local machine

- **Local WordPress (Docker):** `docker/` + `./scripts/local-wp-up.sh` → http://localhost:8080 (WP 7.2, PHP 8.4, MariaDB 11.4). Секрети лише в `docker/.env` (gitignored). Деталі: `docker/README.md`.
- **UX / layout:** `prototype/` static HTML → deploy to `/ui/` for approval.
- ETL / перенос статей можна ганяти на локальному Docker WP до нового хостингу.
- Writes на хостинг як і раніше лише staging / новий акаунт; **prod read-only**.

## WordPress tooling (no host MCP)

- **cPanel MCP:** disabled on shared (`apitokens` off) — use **SSH + `uapi`** and cPanel UI.
- **WP admin:** humans for content, menus, plugins; **prod admin not for agent writes**.
- **Agent automation on staging:** **REST API** + **Application Password** (`STAGING_WP_*` in `secrets/acso.env`); optional local MCP wrapping REST — **not** host “AI agents”.
- **WP-CLI:** use `wp` when present (cPanel WP Toolkit on plskm36); else `wp-cli.phar` in `~/bin`. Not bundled with WP wizard — check `which wp`.

## Databases

- **One MySQL database per WordPress instance** — never share one DB between old and new site.
- Prod DB names stay on prod account; new site = **new empty DB** on new account.

## Cutover (blue-green)

1. Build **complete site** on **new account** (PHP 8.x, theme, content migration, 301 table prepared).
2. Test on **temporary URL** / second domain until sign-off.
3. Before switch: lower **DNS TTL**, **final content sync** if needed, **backup prod** (files + DB).
4. **Cutover:** point **DNS** `samoorg.com.ua` to **new hosting IP**; SSL; smoke test; enable **301** (Redirection).
5. **Old account:** keep **rollback** window (weeks) — do not delete immediately; may become **preprod/archive**, not twin prod.
6. **Do not** mutate legacy prod for experiments after cutover except agreed rollback.

## Env files

- `secrets/acso.env` — SSH, staging/new-host URLs, DB, `STAGING_WP_*`, cPanel; **never log or commit**.
- When second account exists: add clearly named vars (e.g. `NEW_HOST_*` or second `STAGING_*` block) — keep **prod vs new** unambiguous for every command.

## Backups

- Full file backup **before cutover** or risky prod work — not required **only** for PHP version reasoning on legacy (PHP does not delete files); **do** backup before DNS switch and before ETL loads.
- Mac: `_backups/` in project (gitignored); rsync needs **rsync 3.x** + `--iconv` for legacy Cyrillic upload names on Apple rsync 2.6.
