#!/usr/bin/env bash
# stdio wrapper for official github-mcp-server — token from secrets or `gh auth token`.
# Never echo the token.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
export PATH="$ROOT/tools/bin:$HOME/.local/bin:$PATH"

if [[ -f "$ROOT/secrets/acso.env" ]]; then
  set -a
  # shellcheck source=/dev/null
  source "$ROOT/secrets/acso.env"
  set +a
fi

TOKEN="${GITHUB_PERSONAL_ACCESS_TOKEN:-${GITHUB_TOKEN:-${GH_TOKEN:-}}}"
if [[ -z "$TOKEN" ]] && command -v gh >/dev/null; then
  TOKEN="$(gh auth token 2>/dev/null || true)"
fi
if [[ -z "$TOKEN" ]]; then
  echo "github MCP: set GITHUB_PERSONAL_ACCESS_TOKEN in secrets/acso.env or run: gh auth login" >&2
  exit 1
fi

export GITHUB_PERSONAL_ACCESS_TOKEN="$TOKEN"
exec "$ROOT/tools/bin/github-mcp-server" stdio "$@"
