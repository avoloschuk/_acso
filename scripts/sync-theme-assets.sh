#!/usr/bin/env bash
# Copy prototype/ assets into theme acso. prototype/ is the source of truth;
# the copies are generated (gitignored). Run after UI changes and before deploy.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SRC="$ROOT/prototype"
OUT="$ROOT/wp-content/themes/acso/assets"
mkdir -p "$OUT/"{css,js,fonts,img}

# CSS moves to assets/css/, so relative URLs are rewritten.
sed -e "s|url('fonts/|url('../fonts/|g" -e "s|url('hero_bg.png')|url('../img/hero_bg.png')|g" \
  "$SRC/style.css" > "$OUT/css/main.css"
cp "$SRC/js/util.js" "$SRC/js/ui-chrome.js" "$SRC/js/main.js" "$OUT/js/"
cp "$SRC/fonts/"*.woff2 "$SRC/fonts/"*.otf "$OUT/fonts/"
cp "$SRC/logo_mark.png" "$SRC/logo_mark_white.png" "$SRC/hero_bg.png" "$OUT/img/"
cp "$SRC/img/"head-*.jpg "$OUT/img/"
echo "Synced prototype → wp-content/themes/acso/assets"
