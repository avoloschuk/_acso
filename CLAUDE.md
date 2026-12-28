# ACSO (ВГО АСН) — Claude Code

Міграція **samoorg.com.ua** → новий WordPress (бренд ACSO, власна тема `acso`, блочний редактор). **Production лише read-only** до cutover.

Цей файл + `.claude/rules/` — інструкції для **Claude Code**. Ті самі політики живуть у:

| IDE / агент | Rules | Skills | MCP |
|-------------|-------|--------|-----|
| Cursor | `.cursor/rules/*.mdc` | `.cursor/skills/` | `.cursor/mcp.json` |
| Antigravity | `.agents/rules/*.md` | `.agents/skills/` | `.agents/mcp_config.json` |
| Claude Code | `.claude/rules/*.md` + цей `CLAUDE.md` | `.claude/skills/` | `.mcp.json` (корінь) |

**Джерело правди для текстів правил/скілів:** `.agents/` → синк: `scripts/sync-agent-parity.sh`

## Швидкі посилання

| Що | Де |
|----|-----|
| Техархітектура | `_docs/implementation_plan.md` |
| Прототип | `prototype/index.html`, `prototype/style.css` |
| Секрети | `secrets/acso.env` — **не комітити, не логувати** |
| Локальний WP | `./scripts/local-wp-up.sh` → http://localhost:8080 |
| Staging | `https://staging.samoorg.com.ua/` (`STAGING_*` у env) |
| Деплой UI | `/deploy-local` (SSH з машини) · `/deploy-git` (PR → `main` → Actions) |
| CI/CD + semver | `scripts/CI-CD.md`, `prototype/VERSION` |
| GitHub MCP | `scripts/GITHUB-MCP.md` |

## Найвищий пріоритет

`@.claude/rules/00-prod-readonly-never-deploy.md` — prod **read-only**, писати лише staging.

## MCP

Проєктний `.mcp.json` → сервер `github` через `scripts/mcp-github-wrapper.sh` (токен з `gh auth` або `GITHUB_PERSONAL_ACCESS_TOKEN` у `secrets/acso.env`). Після клону Claude Code запитає approve project MCP.

## CLI

`git` — системний, з Apple Command Line Tools (`/usr/bin/git`). `gh` — спільний для всієї машини, `~/.local/bin/gh`. У `tools/bin/` лише `github-mcp-server`. Другі копії git/gh не ставити.

## Мова

Документація клієнта — українською; з розробником — RU/EN. Сайт — UA + EN.
