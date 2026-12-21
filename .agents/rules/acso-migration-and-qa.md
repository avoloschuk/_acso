---
trigger: always_on
description: "ACSO migration ETL, new hosting, redirects, Playwright QA"
---

# Міграція, новий хостинг, QA

Оновлено **2026-12-21**. Старий сайт лишається read-only. Новий WordPress — **лише на другому акаунті** (PHP 8.x). Прототип `/ui/` на `staging.samoorg.com.ua` — прев’ю верстки, не CMS.

## Два хостинги

| Середовище | Де | PHP | Що робимо |
|---|---|---|---|
| Legacy prod `samoorg.com.ua` | акаунт `samoorg`, plskm36 | ~7.3 | **read-only**. Не міняти PHP. Не ставити новий WP. Не писати в БД. |
| Prototype preview | `staging.samoorg.com.ua/ui/` на тому ж старому акаунті | 7.3 (весь акаунт) | Статичний HTML. CI `/deploy-git`. **Не** ставити сюди WordPress 6.x |
| **New stack** (staging = майбутній prod) | **окремий** cheap account (Hostpro Cloud Site тощо) | **8.2/8.3** | Чистий WP, тема, плагіни, ETL load. Temporary URL до cutover |

**Чому не staging-WP на старому cPanel:** одна PHP на весь акаунт. Підняти PHP до 8.x зламає live 7.3. Subdomain це не обходить.

**БД:** одна MySQL на один WP. Нова порожня БД **на новому акаунті**. Ніколи не ділити БД зі старим сайтом. Порожня `STAGING_DB_*` на старому акаунті — не ціль для нового WP.

Env: коли з’явиться другий акаунт — блок `NEW_HOST_*` (SSH, URL, docroot, DB). Не плутати з `SSH_*` / `STAGING_*` старого акаунта.

## Перед ETL (обов’язково)

1. Full backup prod **з** старого акаунта **на** local (`_backups/`) — dump БД + uploads. Назад на prod не заливати.
2. Prod не змінювати до cutover.

## Legacy prod
- Старий WP (~5.3), PHP ~7.3, Soledad/WPBakery/Elementor-шорткоди, сміття в БД.
- **Не** копіювати всю БД «як є» на новий сайт і **не** імпортувати prod dump у нову БД.

## ETL (Extract → Transform → Load)

Міграція «бази» = **контент + медіа**, не клон `samoorg_new2020`.

1. **Extract (read-only):** posts/pages/types, terms, users за потреби; WXR або SELECT з dump; **rsync/tar over SSH** `wp-content/uploads/` з prod (rsync 3.x + `--iconv` на Mac).
2. **Transform:** скрипт — прибрати `[elementor…]` / WPBakery / мертві shortcodes; зберегти `<img>`, `<a>`, таблиці; map legacy types → нові CPT; чистий HTML у post content.
3. **Load:** імпорт **у новий WP на новому хостингу** (порожня БД уже з таблицею після install WP). Search-replace URL на temporary/new URL. Медіа → `uploads/` нового сайту.

## Пріоритети якості контенту
| Пріоритет | Обсяг | Якість |
|-----------|--------|--------|
| Критичний | останні 6 міс. | ідеально |
| Важливий | останній рік | мінімальні відхилення OK |
| Бажаний | старше 1 року | as-is, візуальні баги допустимі |

Ціль: **~10 років** публікацій + медіа (gif, pdf, images).

## SEO при переносі
- Зберегти зрозумілі URL де можливо; інакше **301** (Redirection + таблиця old→new).
- Titles, meta базово; hreflang для UA/EN.

## Автотести
- **Playwright:** visual regression — top ~100 posts (6 міс.) old vs new screenshots.
- **Link crawl:** усі URL нового сайту, звіт 404.

## Cutover
- Final content sync → backup prod → DNS `samoorg.com.ua` на **новий IP** → SSL → 301 → smoke → старий акаунт тримати rollback → 30 днів warranty.

## Доступи
- `secrets/acso.env`: старий SSH/cPanel (read-only writes лише на prototype `/ui/`); після замовлення — `NEW_HOST_*`.
- Shell-only sourcing; never log credentials.

## Зараз (черга)
1. Замовити **другий хостинг** PHP 8.2/8.3 + SSH.
2. Порожня БД + чистий WP + Hello + acso-child + мінімум плагінів; noindex / basic auth.
3. Backup prod → Extract → Transform → Load на новий WP.
4. Playwright + 301 table → cutover пізніше.

## Залишок backlog
SVG логотип; ETL scripts; новий WP; theme from prototype; plugins; migration run; Playwright; CI/CD theme deploy; DNS cutover + redirects.
