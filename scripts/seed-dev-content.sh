#!/usr/bin/env bash
# Seed wp-dev (:8081) with prototype directions, menus and footer texts. Dev only.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
COMPOSE=(docker compose --project-directory "$ROOT/docker" -f "$ROOT/docker/docker-compose.yml")
C=acso-local-wp-dev-1

docker exec "$C" sh -c 'rm -rf /var/www/html/wp-content/acso-seed && mkdir -p /var/www/html/wp-content/acso-seed'
docker cp "$ROOT/prototype/data/directions.json" "$C:/var/www/html/wp-content/acso-seed/"
# Direction photos are content: they live on disk only, not in Git.
if [[ -d "$ROOT/prototype/img/directions" ]]; then
  docker cp "$ROOT/prototype/img/directions/." "$C:/var/www/html/wp-content/acso-seed/"
fi
sed 's#/tmp/acso-seed#/var/www/html/wp-content/acso-seed#g' "$ROOT/scripts/seed-dev-content.php" \
  | docker exec -i "$C" sh -c 'cat > /var/www/html/wp-content/acso-seed/seed.php && chown -R www-data:www-data /var/www/html/wp-content/acso-seed'
"${COMPOSE[@]}" --profile cli run --rm --no-deps wpcli-dev eval-file wp-content/acso-seed/seed.php
docker exec "$C" rm -rf /var/www/html/wp-content/acso-seed
