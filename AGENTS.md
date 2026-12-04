# ACSO (ВГО АСН) — workspace для Antigravity

Міграція **samoorg.com.ua** → новий WordPress (бренд ACSO, Elementor free, child theme). **Production лише read-only** до cutover.

## Швидкі посилання

| Що | Де |
|----|-----|
| Техархітектура | `_docs/implementation_plan.md` |
| Прототип головної | `prototype/index.html`, `prototype/style.css` |
| Секрети (локально) | `secrets/acso.env` — **не комітити, не логувати** |
| Staging (writes OK) | `STAGING_*` у `secrets/acso.env`, URL `https://staging.samoorg.com.ua/` |
| Деплой статичного UI | `/deploy` → `scripts/deploy-staging-ui.sh`; **CI:** merge/`push` **main** → Actions (см. `scripts/CI-CD.md`) |
| CI/CD | `scripts/CI-CD.md` · workflow `deploy-staging-ui.yml` · secrets via `scripts/gh-set-deploy-secrets.sh` |
| QA staging↔local | `qa-automation/` (Playwright; artifacts не в Git) |
| Контент-медіа | На диску (`prototype/img/{team,…}/`), **не в Git**; у Git лише код під майбутній WP |

## Правила агента

Детальні обмеження — у **`.agents/rules/`** (паралель до `.cursor/rules/` для Cursor).

Найвищий пріоритет: `@.agents/rules/00-prod-readonly-never-deploy.md`

Workflow (Git, deploy, cutover): `.agents/rules/acso-development-workflow.md`

## MCP

- **GitHub:** сервер `github` у `.cursor/mcp.json` / `.agents/mcp_config.json` → `scripts/mcp-github-wrapper.sh` (+ `tools/bin/github-mcp-server`). Токен: `gh auth` або `GITHUB_PERSONAL_ACCESS_TOKEN` у `secrets/acso.env`. Див. `scripts/GITHUB-MCP.md`.
- **cPanel:** опційно `cpanel-acso` (на shared Hostpro часто `apitokens` off). Див. `scripts/MCP-CPANEL.md`.
- CLI: `tools/bin/{git,gh}` — у PATH (fish/zsh).

## Мова

Документація клієнта — українською; з розробником можна RU/EN. Публічний сайт — UA + EN.
