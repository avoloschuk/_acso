#!/usr/bin/env bash
# Preview WordPress on the STAGING docroot only (never public_html / prod).
#
#   ./scripts/deploy-staging-wp.sh                 theme (installs WP on first run)
#   ./scripts/deploy-staging-wp.sh --theme-only    theme and nothing else (used by CI)
#   ./scripts/deploy-staging-wp.sh --with-content  also OVERWRITES the staging test DB
#                                                  with the local dev DB and 2026 uploads
#
# Temporary setup: the account runs PHP 7.3 (prod depends on it). Only the staging
# folder is switched to alt-php84 through .htaccess. That PHP has no gd/mbstring/dom
# on the web side, so upload images already resized. /ui/ stays public.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
THEME_ONLY=0; WITH_CONTENT=0
case "${1:-}" in
  "") ;;
  --theme-only) THEME_ONLY=1 ;;   # CI: swap the theme, touch nothing else
  --with-content) WITH_CONTENT=1 ;;
  *) echo "Unknown option: $1" >&2; exit 1 ;;
esac

# Local runs read secrets/acso.env; CI passes the variables in the environment.
if [[ -f "$ROOT/secrets/acso.env" ]]; then set -a; source "$ROOT/secrets/acso.env"; set +a; fi
TMP_KEY=""
if [[ -n "${SSH_PRIVATE_KEY:-}" && -z "${SSH_KEY_PATH:-}" ]]; then
  TMP_KEY="$(mktemp)"; SSH_KEY_PATH="$TMP_KEY"
  printf '%s\n' "$SSH_PRIVATE_KEY" | tr -d '\r' > "$TMP_KEY"; chmod 600 "$TMP_KEY"
  trap 'rm -f "$TMP_KEY"' EXIT
fi

D="${STAGING_DOCROOT#/}"; D="${D%/}"
URL="${STAGING_WP_URL%/}"
case "$D" in *public_html*|"") echo "Refusing docroot: $D" >&2; exit 1;; *staging*) ;; *) echo "Docroot is not a staging one: $D" >&2; exit 1;; esac
case "$URL" in https://staging.*) ;; *) echo "Refusing URL: $URL" >&2; exit 1;; esac

SSH=(ssh -i "$SSH_KEY_PATH" -p "${SSH_PORT:-22}" -o BatchMode=yes -o LogLevel=ERROR -o StrictHostKeyChecking=accept-new "$SSH_USER@$SSH_HOST")
remote() { "${SSH[@]}" "$@"; }
# Remote wp-cli on PHP 8.4 with the extensions the CLI is able to load.
WP="env PHP_INI_SCAN_DIR=/opt/alt/php84/link/conf:/etc/cl.php.d/alt-php84 /opt/alt/php84/usr/bin/php -d memory_limit=512M /usr/local/bin/wp --path=\$HOME/$D"
CNF='.acso-my.cnf'

if [[ $THEME_ONLY == 0 ]]; then
[[ -n "${STAGING_DB_NAME:-}" && -n "${STAGING_DB_USER:-}" && -n "${STAGING_DB_PASSWORD:-}" ]] || { echo "STAGING_DB_* missing" >&2; exit 1; }
trap 'remote "rm -f ~/$CNF" >/dev/null 2>&1 || true; rm -f "$TMP_KEY"' EXIT
printf '[client]\nuser=%s\npassword="%s"\n' "$STAGING_DB_USER" "$STAGING_DB_PASSWORD" | remote "umask 077; cat > ~/$CNF"

# Basic auth credentials live in secrets/acso.env and are never printed.
if [[ -z "${STAGING_BASIC_PASSWORD:-}" ]]; then
  STAGING_BASIC_USER=acso
  STAGING_BASIC_PASSWORD="$(openssl rand -hex 9)"
  printf '\nSTAGING_BASIC_USER=%s\nSTAGING_BASIC_PASSWORD=%s\n' "$STAGING_BASIC_USER" "$STAGING_BASIC_PASSWORD" >> "$ROOT/secrets/acso.env"
fi
printf '%s\n' "$STAGING_BASIC_PASSWORD" | remote "umask 077; read -r p; printf '%s:%s\n' '$STAGING_BASIC_USER' \"\$(printf '%s' \"\$p\" | openssl passwd -apr1 -stdin)\" > ~/.acso-staging-htpasswd; chmod 644 ~/.acso-staging-htpasswd"

echo "== .htaccess (PHP 8.4, password, noindex)"
remote "bash -s" <<REMOTE
set -euo pipefail
cd ~/$D
mkdir -p ~/.acso-backup
[[ -f ~/.acso-backup/htaccess.orig ]] || cp .htaccess ~/.acso-backup/htaccess.orig
panel="\$(sed -n '/BEGIN cPanel-generated/,/END cPanel-generated/p' .htaccess)"
cat > .htaccess <<HT
AddHandler application/x-httpd-alt-php84___lsphp .php
Header set X-Robots-Tag "noindex, nofollow"

AuthType Basic
AuthName "ACSO staging"
AuthUserFile \$HOME/.acso-staging-htpasswd
SetEnvIf Request_URI "^/ui(/|\\\$)" ACSO_OPEN
<RequireAny>
  Require env ACSO_OPEN
  Require valid-user
</RequireAny>

<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /
# Files not copied to staging are shown from the live site (read only).
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^wp-content/uploads/(.*)\\\$ https://samoorg.com.ua/wp-content/uploads/\\\$1 [R=302,L]
RewriteRule ^index\.php\\\$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>

\$panel
HT
REMOTE

if ! remote "test -f ~/$D/wp-config.php"; then
  echo "== WordPress 7.2"
  remote "$WP core download --version=7.2 --skip-content"
  printf '%s\n' "$STAGING_DB_PASSWORD" | remote "$WP config create --dbname='$STAGING_DB_NAME' --dbuser='$STAGING_DB_USER' --dbhost=localhost --skip-check --prompt=dbpass >/dev/null"
  remote "$WP config set WP_ENVIRONMENT_TYPE staging && $WP config set DISALLOW_FILE_EDIT true --raw && chmod 600 ~/$D/wp-config.php"
fi
fi

if [[ $THEME_ONLY == 1 ]] && ! remote "test -f ~/$D/wp-config.php"; then
  echo "No WordPress on staging yet: run this script locally without --theme-only" >&2; exit 1
fi

echo "== theme"
"$ROOT/scripts/sync-theme-assets.sh"
COPYFILE_DISABLE=1 tar -C "$ROOT/wp-content/themes" -czf - acso \
  | remote "mkdir -p ~/$D/wp-content/themes && cd ~/$D/wp-content/themes && rm -rf .acso-new && mkdir .acso-new && tar -xzf - -C .acso-new && rm -rf acso && mv .acso-new/acso acso && rmdir .acso-new"

if [[ $WITH_CONTENT == 1 ]]; then
  echo "== database (staging test DB only)"
  Q="mariadb --defaults-extra-file=\$HOME/$CNF -N $STAGING_DB_NAME"
  tables="$(remote "$Q -e 'show tables' | wc -l" | tr -d ' ')"
  if [[ "$tables" != "0" ]]; then
    current="$(remote "$Q -e \"select option_value from wp_options where option_name='siteurl'\"")"
    [[ "$current" == "$URL" ]] || { echo "DB $STAGING_DB_NAME is not this staging site, aborting" >&2; exit 1; }
  fi
  docker exec acso-local-db-1 sh -c 'exec mariadb-dump -uroot -p"$MARIADB_ROOT_PASSWORD$MYSQL_ROOT_PASSWORD" --single-transaction --default-character-set=utf8mb4 acso_dev' \
    | gzip | remote "gunzip | mariadb --defaults-extra-file=\$HOME/$CNF $STAGING_DB_NAME"
  remote "$WP search-replace 'http://localhost:8081' '$URL' --all-tables --skip-columns=guid --report-changed-only && $WP option update blog_public 0 && $WP language core install uk"

  echo "== uploads 2026"
  docker exec acso-local-wp-dev-1 tar -C /var/www/html/wp-content -czf - uploads/2026 \
    | remote "tar -xzf - -C ~/$D/wp-content"
fi
echo "Done: $URL"
