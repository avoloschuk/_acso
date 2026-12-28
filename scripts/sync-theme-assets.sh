#!/usr/bin/env bash
# Copy prototype/ assets into theme acso. prototype/ is the source of truth;
# the copies are generated (gitignored). Run after UI changes and before deploy.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SRC="$ROOT/prototype"
OUT="$ROOT/wp-content/themes/acso/assets"
mkdir -p "$OUT/"{css,js,fonts,img,html}

# CSS moves to assets/css/, so relative URLs are rewritten.
sed -e "s|url('fonts/|url('../fonts/|g" -e "s|url('hero_bg.png')|url('../img/hero_bg.png')|g" \
  "$SRC/style.css" > "$OUT/css/main.css"
cp "$SRC/js/util.js" "$SRC/js/news-mosaic.js" "$SRC/js/home-hero.js" "$SRC/js/dir-slider.js" \
  "$SRC/js/ui-chrome.js" "$SRC/js/main.js" "$SRC/js/news-archive.js" \
  "$SRC/js/network-map.js" "$OUT/js/"
cp "$SRC/fonts/"*.woff2 "$SRC/fonts/"*.otf "$OUT/fonts/"
cp "$SRC/logo_mark.png" "$SRC/logo_mark_white.png" "$SRC/hero_bg.png" "$OUT/img/"
cp "$SRC/img/"head-*.jpg "$SRC/img/hero-home.jpg" "$OUT/img/"
# Team and board photos for the about page (content, on disk only).
mkdir -p "$OUT/img/team" "$OUT/img/board"
cp "$SRC/img/team/"*.jpg "$OUT/img/team/" 2>/dev/null || true
cp "$SRC/img/board/"*.jpg "$OUT/img/board/" 2>/dev/null || true
mkdir -p "$OUT/img/partners"
cp "$SRC/img/partners/"*.svg "$OUT/img/partners/" 2>/dev/null || true

# UA map (SVG + centre markers) as it is in the prototype home page.
awk '/<div class="ua-map">/{f=1} f{print} f&&/ua-map__legend/{getline; print; exit}' "$SRC/index.html" > "$OUT/html/ua-map.html"
# RC network map (markers differ from the home one): the whole div block, matched by nesting depth.
awk '/<div class="ua-map">/{f=1} f{print; d+=gsub(/<div[ >]/,"&")-gsub(/<\/div>/,"&"); if(d<=0) exit}' "$SRC/network.html" > "$OUT/html/ua-map-network.html"
echo "Synced prototype → wp-content/themes/acso/assets"
