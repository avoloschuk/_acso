# Git + gh + GitHub MCP (ACSO)

## CLI (portable, no Homebrew)

`git` comes from Apple Command Line Tools (`/usr/bin/git`). `gh` is machine-wide in `~/.local/bin/` (on PATH via fish/zsh config); `github-mcp-server` is in `tools/bin/`:

| Binary | Role |
|--------|------|
| `git` | commits, push, branches (system) |
| `gh` | PRs, Actions, secrets, auth |
| `github-mcp-server` | official MCP server (stdio) |

```bash
export PATH="$HOME/.local/bin:$PATH"
git --version
gh --version
gh auth status
```

Login (need `repo` + `workflow` for Actions + pushing workflow files):

```bash
gh auth login -h github.com -p https -w
gh auth refresh -h github.com -s repo,workflow,read:org
gh auth setup-git
```

## MCP in Cursor / Antigravity / Claude Code

Project configs (committed, **no token inside**):

- `.cursor/mcp.json` → server `github` (Cursor)
- `.agents/mcp_config.json` → same (Antigravity)
- `.mcp.json` → same (Claude Code, project scope)

Wrapper: `scripts/mcp-github-wrapper.sh`  
→ reads `GITHUB_PERSONAL_ACCESS_TOKEN` from `secrets/acso.env`, or falls back to `gh auth token`.

Keep the three files aligned via `./scripts/sync-agent-parity.sh`.

After changing MCP config: reload MCP / restart the IDE. Claude Code may ask to **approve** project `.mcp.json` once.

## Token in secrets (optional but good for CI-like MCP)

Add to `secrets/acso.env` (never commit):

```env
GITHUB_PERSONAL_ACCESS_TOKEN=ghp_...   # or gho_ from gh auth
```

Fine-grained or classic PAT with at least: repo, pull requests, Actions read/write as needed.

## Related

- Staging deploy CI: `scripts/CI-CD.md`
- Local deploy slash: `/deploy-local` · git/CI: `/deploy-git`
