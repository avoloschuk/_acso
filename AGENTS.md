# ACSO (ВГО АСН) — workspace для агентів

Міграція **samoorg.com.ua** → новий WordPress (бренд ACSO, власна тема `acso`, блочний редактор). **Production лише read-only** до cutover.

Один проєкт — три IDE з **однаковими** правилами / skills / GitHub MCP:

| IDE | Rules | Skills | MCP |
|-----|-------|--------|-----|
| **Cursor** | `.cursor/rules/*.mdc` | `.cursor/skills/` | `.cursor/mcp.json` |
| **Antigravity** | `.agents/rules/*.md` (+ цей `AGENTS.md`) | `.agents/skills/` | `.agents/mcp_config.json` |
| **Claude Code** | `.claude/rules/*.md` + `CLAUDE.md` | `.claude/skills/` | `.mcp.json` |

**Канон текстів:** `.agents/rules/` і `.agents/skills/`. Після правок:

```bash
./scripts/sync-agent-parity.sh
```

## Швидкі посилання

| Що | Де |
|----|-----|
| Техархітектура | `_docs/implementation_plan.md` |
| Прототип головної | `prototype/index.html`, `prototype/style.css` |
| Секрети (локально) | `secrets/acso.env` — **не комітити, не логувати** |
| Локальний WordPress | `./scripts/local-wp-up.sh` → http://localhost:8080 (`docker/README.md`) |
| Staging (writes OK) | `STAGING_*` у `secrets/acso.env`, URL `https://staging.samoorg.com.ua/` |
| Деплой статичного UI | `/deploy-local` → `scripts/deploy-staging-ui.sh`; `/deploy-git` → PR → `main` → Actions (див. `scripts/CI-CD.md`) |
| CI/CD + semver | `scripts/CI-CD.md`, `prototype/VERSION` |
| QA staging↔local | `qa-automation/` (Playwright; artifacts не в Git) |
| Контент-медіа | На диску (`prototype/img/{team,…}/`), **не в Git** |

## Правила агента

Найвищий пріоритет: `00-prod-readonly-never-deploy` (у відповідній папці rules).

Workflow (Git, deploy, cutover): `acso-development-workflow`.

Показ команд у чаті: `show-shell-commands`.

## MCP

- **GitHub:** сервер `github` → `scripts/mcp-github-wrapper.sh` (+ `tools/bin/github-mcp-server`). Токен: `gh auth` або `GITHUB_PERSONAL_ACCESS_TOKEN` у `secrets/acso.env`. Див. `scripts/GITHUB-MCP.md`.
- **cPanel:** опційно в `.agents/mcp_config.example.json` (`cpanel-acso`). На shared Hostpro часто `apitokens` off. Див. `scripts/MCP-CPANEL.md`.
- CLI: `git` — системний (Apple Command Line Tools); `gh` — `~/.local/bin/gh` (спільний для всієї машини).

## Мова

Документація клієнта — українською; з розробником можна RU/EN. Публічний сайт — UA + EN.
