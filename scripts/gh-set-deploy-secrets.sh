#!/usr/bin/env bash
# Push deploy secrets from local secrets/acso.env + SSH private key → GitHub Actions.
# Requires: gh auth login (scopes: repo, workflow). Never prints secret values.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

if [[ ! -f secrets/acso.env ]]; then
  echo "Missing secrets/acso.env" >&2
  exit 1
fi

set -a
# shellcheck source=/dev/null
source secrets/acso.env
set +a

KEY_FILE="${SSH_KEY_PATH:-}"
if [[ -z "$KEY_FILE" || ! -f "$KEY_FILE" ]]; then
  echo "SSH_KEY_PATH missing or file not found" >&2
  exit 1
fi

: "${SSH_HOST:?}"
: "${SSH_USER:?}"
: "${STAGING_DOCROOT:?}"
: "${STAGING_WP_URL:?}"

command -v gh >/dev/null || { echo "gh CLI required" >&2; exit 1; }

echo "Setting GitHub Actions secrets on origin (values not printed)…"
gh secret set SSH_HOST --body "$SSH_HOST"
gh secret set SSH_USER --body "$SSH_USER"
gh secret set SSH_PORT --body "${SSH_PORT:-22}"
gh secret set STAGING_DOCROOT --body "$STAGING_DOCROOT"
gh secret set STAGING_WP_URL --body "$STAGING_WP_URL"
gh secret set SSH_PRIVATE_KEY < "$KEY_FILE"

echo "Done. Workflow: .github/workflows/deploy-staging-ui.yml"
echo "Runs on every push/merge to main."
