#!/usr/bin/env bash
# Re-fetch portable github-mcp-server into tools/ (git/gh assumed already in tools/bin).
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
export PATH="$ROOT/tools/bin:$PATH"
ARCH="$(uname -m)"
case "$ARCH" in
  arm64|aarch64) ASSET=github-mcp-server_Darwin_arm64.tar.gz ;;
  x86_64) ASSET=github-mcp-server_Darwin_x86_64.tar.gz ;;
  *) echo "unsupported arch: $ARCH" >&2; exit 1 ;;
esac
VER="${GITHUB_MCP_VERSION:-v2.3.0}"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
cd "$TMP"
gh release download "$VER" --repo github/github-mcp-server -p "$ASSET"
tar xzf "$ASSET"
BIN="$(find . -type f -name github-mcp-server | head -1)"
mkdir -p "$ROOT/tools/cellar/github-mcp-server" "$ROOT/tools/bin"
install -m 755 "$BIN" "$ROOT/tools/cellar/github-mcp-server/github-mcp-server"
ln -sfn ../cellar/github-mcp-server/github-mcp-server "$ROOT/tools/bin/github-mcp-server"
echo "Installed: $ROOT/tools/bin/github-mcp-server ($VER)"
