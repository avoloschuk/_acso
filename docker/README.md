# Local WordPress (Docker)

Локальний стенд **WordPress 7.2** на цій машині: `http://localhost:8080`.  
Прод `samoorg.com.ua` і старий акаунт не чіпає.

## Старт

Потрібен Docker Desktop.

```bash
./scripts/local-wp-up.sh
```

Скрипт:

1. Якщо немає `docker/.env` — створює його з випадковими паролями (файл у `.gitignore`).
2. Піднімає MariaDB 11.4 + WordPress 7.2 (PHP 8.4).
3. Якщо WP ще не встановлений — `wp core install`, мова `uk`, permalinks `/%postname%/`.

Повторний запуск безпечний: уже встановлений сайт не переставляє.

| Що | Де |
|----|-----|
| Сайт | http://localhost:8080/ |
| Адмінка | http://localhost:8080/wp-admin/ |
| Логін / пароль | `WP_ADMIN_USER` / `WP_ADMIN_PASSWORD` у `docker/.env` |
| Шаблон env | `docker/.env.example` |

Compose читає `docker/.env` (`--project-directory docker`). Пароль адміна WordPress після першої установки живе в БД; `.env` лише для зручності.

## Зупинка

```bash
docker compose --project-directory docker -f docker/docker-compose.yml down
```

Дані лишаються в volumes `acso-local_acso_db` і `acso-local_acso_wp`.

## Не комітити

- `docker/.env` — локальні паролі
- томи Docker / ядро WP / `wp-config.php`
