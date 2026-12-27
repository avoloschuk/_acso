#!/usr/bin/env bash
# Bring up the local Docker stack (3 containers, one MariaDB server, two databases):
#   db        MariaDB 11.4   databases: acso (legacy copy), acso_dev (new site)
#   wp-legacy old prod copy  http://localhost:8080   (existing data, not reinstalled here)
#   wp-dev    clean WP + theme acso  http://localhost:8081   (development)
# Staging/prod are not touched.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
COMPOSE=(docker compose --project-directory "$ROOT/docker" -f "$ROOT/docker/docker-compose.yml")
ENV_FILE="$ROOT/docker/.env"

if ! command -v docker >/dev/null 2>&1; then
  echo "docker not found in PATH" >&2
  exit 1
fi

if [[ ! -f "$ENV_FILE" ]]; then
  umask 077
  mysql_pw="$(openssl rand -hex 16)"
  root_pw="$(openssl rand -hex 16)"
  admin_pw="$(openssl rand -hex 12)"
  cat > "$ENV_FILE" <<EOF
WP_PORT=8080
WP_DEV_PORT=8081
MYSQL_DATABASE=acso
MYSQL_DEV_DATABASE=acso_dev
MYSQL_USER=acso
MYSQL_PASSWORD="${mysql_pw}"
MYSQL_ROOT_PASSWORD="${root_pw}"
WP_URL="http://localhost:8080"
WP_DEV_URL="http://localhost:8081"
WP_TITLE="ACSO Local"
WP_DEV_TITLE="ACSO Dev"
WP_ADMIN_USER=acso
WP_ADMIN_PASSWORD="${admin_pw}"
WP_ADMIN_EMAIL="asco@fairwaydev.com"
EOF
  echo "Wrote $ENV_FILE (local credentials, gitignored)."
fi

# Quoted values in docker/.env so titles with spaces stay valid when sourced.
# shellcheck disable=SC1090
set -a
source "$ENV_FILE"
set +a
WP_DEV_URL="${WP_DEV_URL:-http://localhost:${WP_DEV_PORT:-8081}}"
WP_DEV_TITLE="${WP_DEV_TITLE:-ACSO Dev}"

mkdir -p "$ROOT/wp-content/themes/acso"
"$ROOT/scripts/sync-theme-assets.sh"

"${COMPOSE[@]}" pull db wp-legacy wp-dev
"${COMPOSE[@]}" up -d --remove-orphans db wp-legacy wp-dev

# Init SQL only runs on an empty volume; apply it on an existing one too (idempotent).
for f in "$ROOT"/docker/initdb/*.sql; do
  "${COMPOSE[@]}" exec -T db sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD"' < "$f"
done

wait_http() {
  local port="$1" name="$2"
  echo "Waiting for ${name} on port ${port}..."
  for i in $(seq 1 60); do
    if curl -fsS -o /dev/null "http://127.0.0.1:${port}/wp-admin/install.php" \
      || curl -fsS -o /dev/null "http://127.0.0.1:${port}/"; then
      return 0
    fi
    if [[ "$i" -eq 60 ]]; then
      echo "${name} did not become ready on port ${port}" >&2
      "${COMPOSE[@]}" logs --tail=80 "$name" db >&2 || true
      exit 1
    fi
    sleep 2
  done
}
wait_http "${WP_PORT}" wp-legacy
wait_http "${WP_DEV_PORT:-8081}" wp-dev

wp_legacy() { "${COMPOSE[@]}" --profile cli run --rm --no-deps wpcli-legacy "$@"; }
wp_dev()    { "${COMPOSE[@]}" --profile cli run --rm --no-deps wpcli-dev "$@"; }

echo "---- legacy (${WP_URL})"
if wp_legacy core is-installed >/dev/null 2>&1; then
  echo "Legacy copy present, left as is."
else
  echo "Legacy DB empty: not installed here. Restore the dump first (see _backups/)."
fi

echo "---- dev (${WP_DEV_URL})"
if wp_dev core is-installed >/dev/null 2>&1; then
  echo "Dev WordPress already installed."
else
  wp_dev core install \
    --url="$WP_DEV_URL" \
    --title="$WP_DEV_TITLE" \
    --admin_user="$WP_ADMIN_USER" \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" \
    --skip-email
  wp_dev language core install uk --activate || true
  wp_dev rewrite structure '/%postname%/' --hard
  wp_dev theme activate acso
  wp_dev option update blogdescription 'Dev-стенд ACSO (нова версія)'
  wp_dev option update timezone_string 'Europe/Kyiv'
fi

echo "----"
wp_dev core version
wp_dev eval 'echo "PHP " . PHP_VERSION . PHP_EOL;'
echo "Legacy: ${WP_URL}/"
echo "Dev:    ${WP_DEV_URL}/   admin: ${WP_DEV_URL}/wp-admin/"
echo "Login credentials are in docker/.env (not printed)."
