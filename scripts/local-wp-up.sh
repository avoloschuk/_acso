#!/usr/bin/env bash
# Bring up local WordPress 7.2 in Docker. Staging/prod are not touched.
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
MYSQL_DATABASE=acso
MYSQL_USER=acso
MYSQL_PASSWORD="${mysql_pw}"
MYSQL_ROOT_PASSWORD="${root_pw}"
WP_URL="http://localhost:8080"
WP_TITLE="ACSO Local"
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

mkdir -p "$ROOT/wp-content/themes/acso-child"

"${COMPOSE[@]}" pull
"${COMPOSE[@]}" up -d db wordpress

echo "Waiting for WordPress HTTP..."
for i in $(seq 1 60); do
  if curl -fsS -o /dev/null "http://127.0.0.1:${WP_PORT}/wp-admin/install.php" \
    || curl -fsS -o /dev/null "http://127.0.0.1:${WP_PORT}/"; then
    break
  fi
  if [[ "$i" -eq 60 ]]; then
    echo "WordPress did not become ready on port ${WP_PORT}" >&2
    "${COMPOSE[@]}" logs --tail=80 wordpress db >&2 || true
    exit 1
  fi
  sleep 2
done

wp() {
  "${COMPOSE[@]}" --profile cli run --rm --no-deps wpcli "$@"
}

if wp core is-installed >/dev/null 2>&1; then
  echo "WordPress already installed."
else
  wp core install \
    --url="$WP_URL" \
    --title="$WP_TITLE" \
    --admin_user="$WP_ADMIN_USER" \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" \
    --skip-email
  wp language core install uk --activate || true
  wp rewrite structure '/%postname%/' --hard
  wp option update blogdescription 'Локальний стенд міграції ACSO'
  wp option update timezone_string 'Europe/Kyiv'
fi

echo "----"
wp core version
wp eval 'echo "PHP " . PHP_VERSION . PHP_EOL;'
echo "Site:  ${WP_URL}/"
echo "Admin: ${WP_URL}/wp-admin/"
echo "Login credentials are in docker/.env (not printed)."
