#!/usr/bin/env bash
# Deploy prototype/ → staging …/ui/ ONLY (never public_html / prod).
#
# Local: sources secrets/acso.env; also uploads gitignored content imgs if present.
# CI:    expects env already set (GitHub Actions secrets); preserves remote content dirs.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"

if [[ -f "$ROOT/secrets/acso.env" ]]; then
  set -a
  # shellcheck source=/dev/null
  source "$ROOT/secrets/acso.env"
  set +a
fi

# Optional: SSH_PRIVATE_KEY body → temp key file (GitHub Actions)
if [[ -n "${SSH_PRIVATE_KEY:-}" && -z "${SSH_KEY_PATH:-}" ]]; then
  SSH_KEY_PATH="$(mktemp)"
  # Normalize possible CRLF / ensure trailing newline for OpenSSH
  printf '%s\n' "${SSH_PRIVATE_KEY}" | tr -d '\r' > "$SSH_KEY_PATH"
  chmod 600 "$SSH_KEY_PATH"
  trap 'rm -f "$SSH_KEY_PATH"' EXIT
fi

REMOTE_DIR="${STAGING_DOCROOT:-${NEW_STAGING_DOCROOT:-}}"
STAGING_URL="${STAGING_WP_URL:-${NEW_STAGING_URL:-}}"
SSH_HOST="${SSH_HOST:-${OLD_SSH_HOST:-}}"
SSH_USER="${SSH_USER:-${OLD_SSH_USER:-}}"
SSH_KEY_PATH="${SSH_KEY_PATH:-${OLD_SSH_KEY_PATH:-}}"
SSH_PORT="${SSH_PORT:-${OLD_SSH_PORT:-22}}"

# Content not in Git — keep on server when CI deploys code-only checkout
CONTENT_EXCLUDES=(
  --exclude 'img/team/'
  --exclude 'img/board/'
  --exclude 'img/directions/'
  --exclude 'img/news/'
  --exclude 'content/'
)

if [[ -z "$REMOTE_DIR" || -z "$STAGING_URL" || -z "$SSH_HOST" || -z "$SSH_USER" || -z "$SSH_KEY_PATH" ]]; then
  echo "Need SSH_HOST, SSH_USER, SSH_KEY_PATH (or SSH_PRIVATE_KEY), STAGING_DOCROOT, STAGING_WP_URL" >&2
  exit 1
fi
case "$REMOTE_DIR" in
  *public_html*) echo "Refusing prod path: $REMOTE_DIR" >&2; exit 1 ;;
esac

# cPanel: path relative to account home (not filesystem root)
TARGET="${REMOTE_DIR#/}"
TARGET="${TARGET%/}/ui"

SSH_BASE=(ssh -i "${SSH_KEY_PATH}" -p "${SSH_PORT}" -o StrictHostKeyChecking=accept-new -o BatchMode=yes)
RSYNC_SSH="ssh -i ${SSH_KEY_PATH} -p ${SSH_PORT} -o StrictHostKeyChecking=accept-new -o BatchMode=yes"

echo "Deploy prototype → ${SSH_USER}@${SSH_HOST}:~/${TARGET}"

REMOTE_HAS_RSYNC="$("${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" "command -v rsync" 2>/dev/null || true)"

if [[ -n "$REMOTE_HAS_RSYNC" ]]; then
  # Code + tracked assets; --delete but never touch gitignored content trees
  rsync -avz --delete -e "$RSYNC_SSH" \
    --exclude '.DS_Store' \
    --exclude '._*' \
    "${CONTENT_EXCLUDES[@]}" \
    "$ROOT/prototype/" "${SSH_USER}@${SSH_HOST}:${TARGET}/"

  # Local-only content dirs (if present on this machine) → push without deleting extras
  for rel in img/team img/board img/directions img/news content; do
    if [[ -d "$ROOT/prototype/$rel" ]]; then
      echo "Sync content: $rel"
      "${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" "mkdir -p ${TARGET}/${rel}"
      rsync -avz -e "$RSYNC_SSH" \
        --exclude '.DS_Store' --exclude '._*' \
        "$ROOT/prototype/${rel}/" "${SSH_USER}@${SSH_HOST}:${TARGET}/${rel}/"
    fi
  done
else
  echo "Note: rsync not on server (normal on shared hosting); using tar stream over SSH." >&2
  "${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" "mkdir -p ${TARGET}"

  # Wipe ui except preserved content dirs (CI-safe)
  "${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" bash -s -- "$TARGET" <<'REMOTE'
set -euo pipefail
TARGET="$1"
cd "$TARGET" || exit 1
shopt -s dotglob nullglob
for item in *; do
  case "$item" in
    img|content) ;;
    *) rm -rf -- "$item" ;;
  esac
done
if [[ -d img ]]; then
  cd img
  for item in *; do
    case "$item" in
      team|board|directions|news) ;;
      *) rm -rf -- "$item" ;;
    esac
  done
fi
REMOTE

  COPYFILE_DISABLE=1 tar czf - \
    --exclude '.DS_Store' --exclude '._*' \
    --exclude 'img/team' --exclude 'img/board' \
    --exclude 'img/directions' --exclude 'img/news' \
    --exclude 'content' \
    -C "$ROOT/prototype" . | \
    "${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" "cd ${TARGET} && tar xzf -"

  # Local content push (tar into place) when dirs exist on disk
  for rel in img/team img/board img/directions img/news content; do
    if [[ -d "$ROOT/prototype/$rel" ]]; then
      echo "Sync content: $rel"
      "${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" "mkdir -p ${TARGET}/${rel}"
      COPYFILE_DISABLE=1 tar czf - \
        --exclude '.DS_Store' --exclude '._*' \
        -C "$ROOT/prototype/$rel" . | \
        "${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" "cd ${TARGET}/${rel} && tar xzf -"
    fi
  done
fi

# Shared hosting: tar/rsync from mac often lands as 700/600 → Apache 403
"${SSH_BASE[@]}" "${SSH_USER}@${SSH_HOST}" \
  "find ${TARGET} -type d -exec chmod 755 {} +; find ${TARGET} -type f -exec chmod 644 {} +"

echo "Open: ${STAGING_URL%/}/ui/"
