# Antigravity — конфіг проєкту ACSO

Канонічна папка правил і skills для **усіх** агентів у цьому репо. Cursor і Claude Code отримують копії через `scripts/sync-agent-parity.sh`.

| Cursor | Antigravity | Claude Code |
|--------|-------------|-------------|
| `.cursor/rules/*.mdc` | `.agents/rules/*.md` (+ YAML `trigger`) | `.claude/rules/*.md` + `CLAUDE.md` |
| `.cursor/skills/` | `.agents/skills/` | `.claude/skills/` |
| `.cursor/mcp.json` | `.agents/mcp_config.json` | `.mcp.json` |
| — | `AGENTS.md` | `CLAUDE.md` |

Key rules: `00-prod-readonly…`, `acso-development-workflow`, `show-shell-commands`.

## Синхронізація

1. Редагуй **спочатку** `.agents/rules/` і `.agents/skills/`.
2. Запусти:

```bash
./scripts/sync-agent-parity.sh
```

3. Закоміть усі три дерева разом.

## Секрети

Лише `secrets/acso.env`, не в MCP env без крайньої потреби.

## MCP

- **GitHub** (увімкнено в репо): `scripts/mcp-github-wrapper.sh` — див. `scripts/GITHUB-MCP.md`.
- **cPanel** (опційно): приклад у `mcp_config.example.json` — див. `scripts/MCP-CPANEL.md`.

## Документація

- Antigravity rules: https://antigravity.google/docs/ide/rules/
- Claude Code: https://code.claude.com/docs/en/claude-directory
