# Local WordPress (Docker)

Локальний стенд **WordPress 7.2** (PHP 8.4) на цій машині: три контейнери, один сервер MariaDB з двома базами.  
Прод `samoorg.com.ua` і старий акаунт не чіпає.

| Сервіс | Адреса | База | Що це |
|--------|--------|------|-------|
| `wp-legacy` | http://localhost:8080 | `acso` | копія старого сайту: еталон для порівняння та джерело ETL |
| `wp-dev` | http://localhost:8081 | `acso_dev` | новий сайт, тема з репозиторію |
| `db` | лише всередині мережі | обидві | MariaDB 11.4 |

## Старт

Потрібен Docker Desktop.

```bash
./scripts/local-wp-up.sh
```

Скрипт:

1. Якщо немає `docker/.env` — створює його з випадковими паролями (файл у `.gitignore`).
2. Піднімає три контейнери, створює `acso_dev` (`docker/initdb/`).
3. Ставить WordPress у `wp-dev`, якщо ще не встановлений (мова `uk`, permalinks `/%postname%/`).

Повторний запуск безпечний: встановлені сайти не переставляє. Базу `acso` скрипт не наповнює — дамп лежить у `_backups/`.

Стилі, скрипти, шрифти й картинки теми `acso` копіюються з `prototype/` скриптом `scripts/sync-theme-assets.sh` (запускається з `local-wp-up.sh`). Після змін у `prototype/` запустіть його знову; так само перед деплоєм теми, бо копії не в Git.

## Контент для dev

`scripts/migrate-legacy-content.sql` копіює з `acso` в `acso_dev` опубліковані записи й сторінки, вкладення, категорії та теги. Шорткоди вирізає. **Повторний запуск стирає контент `acso_dev`.**

```bash
docker compose --project-directory docker -f docker/docker-compose.yml exec -T db sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD"' < scripts/migrate-legacy-content.sql
```

Після SQL:

```bash
docker compose --project-directory docker -f docker/docker-compose.yml --profile cli run --rm --no-deps wpcli-dev search-replace 'http://localhost:8080' 'http://localhost:8081' --all-tables-with-prefix
```

```bash
docker exec acso-local-wp-legacy-1 tar -C /var/www/html/wp-content -cf - uploads | docker exec -i acso-local-wp-dev-1 tar -C /var/www/html/wp-content -xf -
```

```bash
docker exec acso-local-wp-dev-1 chown -R www-data:www-data /var/www/html/wp-content/uploads
```

## Доступ

Логін / пароль: `WP_ADMIN_USER` / `WP_ADMIN_PASSWORD` у `docker/.env` (шаблон — `docker/.env.example`). Пароль після першої установки живе в БД; `.env` лише для зручності.

## Зупинка

```bash
docker compose --project-directory docker -f docker/docker-compose.yml down
```

Дані лишаються в volumes `acso-local_acso_db`, `acso-local_acso_wp`, `acso-local_acso_dev_wp`.

## Не комітити

- `docker/.env` — локальні паролі
- томи Docker / ядро WP / `wp-config.php`

## Головна на :8081

Після клону або зміни `prototype/`:

```bash
./scripts/sync-theme-assets.sh
./scripts/seed-dev-content.sh   # напрями, меню, тексти футера (повторний запуск перестворює меню)
```
