#!/usr/bin/env bash
# Semver bump for prototype/VERSION from conventional commits since last v* tag.
# Usage:
#   ./scripts/bump-version.sh           # print CURRENT→NEW (or SAME)
#   ./scripts/bump-version.sh --write   # write prototype/VERSION if bumped
#   ./scripts/bump-version.sh --json    # {"current","new","bump","changed"}
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
VERSION_FILE="$ROOT/prototype/VERSION"
WRITE=0
JSON=0
for a in "$@"; do
  case "$a" in
    --write) WRITE=1 ;;
    --json) JSON=1 ;;
  esac
done

if [[ ! -f "$VERSION_FILE" ]]; then
  echo "0.0.0" > "$VERSION_FILE"
fi
CURRENT="$(tr -d '[:space:]' < "$VERSION_FILE")"
[[ "$CURRENT" =~ ^([0-9]+)\.([0-9]+)\.([0-9]+)$ ]] || {
  echo "Invalid VERSION '$CURRENT' (want MAJOR.MINOR.PATCH)" >&2
  exit 1
}
MAJOR="${BASH_REMATCH[1]}"
MINOR="${BASH_REMATCH[2]}"
PATCH="${BASH_REMATCH[3]}"

cd "$ROOT"
LAST_TAG="$(git describe --tags --abbrev=0 --match 'v[0-9]*' 2>/dev/null || true)"
if [[ -n "$LAST_TAG" ]]; then
  RANGE="${LAST_TAG}..HEAD"
else
  RANGE="HEAD"
fi

# Subjects since last tag (squash PR title counts as one commit on main)
LOG="$(git log --format='%s' "$RANGE" 2>/dev/null || true)"
if [[ -z "${LOG//[$'\t\r\n ']/}" ]]; then
  if [[ "$JSON" -eq 1 ]]; then
    printf '{"current":"%s","new":"%s","bump":"none","changed":false}\n' "$CURRENT" "$CURRENT"
  else
    echo "$CURRENT → $CURRENT (none)"
  fi
  exit 0
fi

BUMP=none
# major
while IFS= read -r s; do
  [[ "$s" =~ ^chore\(release\): ]] && continue
  if [[ "$s" =~ ^(feat|fix|perf|refactor)!: ]] || [[ "$s" == *"BREAKING CHANGE"* ]] || [[ "$s" == *"BREAKING-CHANGE"* ]]; then
    BUMP=major
    break
  fi
done <<< "$LOG"

if [[ "$BUMP" == none ]]; then
  while IFS= read -r s; do
    [[ "$s" =~ ^chore\(release\): ]] && continue
    if [[ "$s" =~ ^feat(\(.*\))?: ]]; then
      BUMP=minor
      break
    fi
  done <<< "$LOG"
fi

if [[ "$BUMP" == none ]]; then
  while IFS= read -r s; do
    [[ "$s" =~ ^chore\(release\): ]] && continue
    if [[ "$s" =~ ^(fix|perf)(\(.*\))?: ]]; then
      BUMP=patch
      break
    fi
  done <<< "$LOG"
fi

# chore / docs / ci / style / test alone → no release bump
NEW="$CURRENT"
case "$BUMP" in
  major) NEW="$((MAJOR + 1)).0.0" ;;
  minor) NEW="${MAJOR}.$((MINOR + 1)).0" ;;
  patch) NEW="${MAJOR}.${MINOR}.$((PATCH + 1))" ;;
esac

CHANGED=false
[[ "$NEW" != "$CURRENT" ]] && CHANGED=true

if [[ "$WRITE" -eq 1 && "$CHANGED" == true ]]; then
  printf '%s\n' "$NEW" > "$VERSION_FILE"
fi

if [[ "$JSON" -eq 1 ]]; then
  printf '{"current":"%s","new":"%s","bump":"%s","changed":%s}\n' \
    "$CURRENT" "$NEW" "$BUMP" "$CHANGED"
else
  echo "$CURRENT → $NEW ($BUMP)"
fi
