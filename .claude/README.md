# Claude Code — конфіг проєкту ACSO

Паралель до `.cursor/` (Cursor) і `.agents/` (Antigravity).

| Що | Шлях |
|----|------|
| Короткий вступ | `CLAUDE.md` (корінь) |
| Rules | `.claude/rules/*.md` |
| Skills | `.claude/skills/*/SKILL.md` |
| MCP | `.mcp.json` (корінь репо) |

Синхронізація з Antigravity-каноном:

```bash
./scripts/sync-agent-parity.sh
```

Особисте (не комітити): `.claude/settings.local.json`, `CLAUDE.local.md`.
