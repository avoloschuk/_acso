---
name: wp-compat
description: >-
  Audit prototype/ for WordPress theme fit (acso-child + Elementor).
  Use for /wp-compat, «WP ready», «как ляжет в тему», folder mapping check.
disable-model-invocation: true
---

# WP compat check (`/wp-compat`)

Проверка: текущий `prototype/` можно натянуть на **Hello Elementor + `acso-child`** без «дикого HTML в контенте» — chrome/CSS/JS в теме, тексты/медиа в WP.

Канон правил: `.agents/rules/acso-theme-and-prototype.md` (+ `.cursor` / `.claude` копии).

## Когда запускать

- После крупного UI (hero, mosaic, archives, chrome)
- Перед началом PHP-шаблонов / Elementor kit
- По просьбе «проверь WP» / `/wp-compat`

## Целевая раскладка темы

```
wp-content/themes/acso-child/
  style.css              # child header only
  functions.php          # enqueue, CPT, hooks
  header.php / footer.php
  assets/
    css/main.css         ← prototype/style.css (via sync-theme-assets.sh)
    js/*.js              ← prototype/js/*  (НЕ i18n-demo.js в enqueue)
    data/*.json          ← prototype/data/* (контракт → потом WP_Query)
    fonts/  img/
  template-parts/        # карточки, mosaic shell, page-head
  archive-*.php / single-*.php
```

Синк ассетов: `./scripts/sync-theme-assets.sh`

| Prototype | WordPress |
|-----------|-----------|
| `header` / `footer` copy | `header.php` / `footer.php` + menus |
| `.page-head`, `.home-hero`, `.news-mosaic`, `.dir-focus` | theme parts / Elementor sections **с теми же классами** |
| `[data-home-hero]`, `[data-news-mosaic]`, `[data-dir-focus]` | PHP markup + enqueue JS mount |
| `data/*.json` mock | CPT / REST / `WP_Query` |
| `img/{team,board,directions,news}/` | Media Library (не файлы темы) |
| Landing copy | options / Elementor / page content |
| CPT archives | theme templates, **не** Elementor на каждый пост |

## Чеклист (пройти и отчитаться)

### Структура / классы
- [ ] Секции с BEM/стабильными классами (не utility-only хаос)
- [ ] `body.page.page--*` согласован с `acso_child_body_class`
- [ ] Нет огромного inline CSS в HTML
- [ ] Chrome (nav/lang/search) одинаковый паттерн на страницах

### JS
- [ ] Логика в `prototype/js/<module>.js`, boot через `main.js`
- [ ] Mount по `data-*`, без знания текстов постов
- [ ] Публичный API / `mount()` где виджет (пример: news-mosaic)
- [ ] `script.js` — только deprecated stub
- [ ] `i18n-demo.js` **не** в `wp_enqueue_script` (Polylang позже)

### Данные vs chrome
- [ ] Пулы карточек/mosaic — JSON или явный fallback с путём к `WP_Query`
- [ ] Нет второй «правды» (HTML список + JSON + hardcoded JS) без пометки, что выживет в WP
- [ ] Контентные `<br>` / `nowrap` на продакшен-копи — риск: редактор WP их не повторит; предпочитать CSS `max-width` / clamp

### Ассеты
- [ ] Стили в `style.css` + CSS variables бренда
- [ ] Шрифты e-Ukraine путём, совместимым с `assets/css` → `../fonts/`
- [ ] Бинарный контент не закоммичен как theme files
- [ ] После UI-правок: sync в child **когда** начинаете WP-этап

### Тема scaffold
- [ ] `functions.php` enqueue список ≈ `main.js` deps
- [ ] CPT stubs: `analytics`, `library`, `asn_news`, `partner_post` + taxonomy `topic`
- [ ] VERSION темы vs `prototype/VERSION` — не обязателен 1:1, но не врать в доках

## Как отвечать пользователю

1. Короткий вердикт: **OK / OK with gaps / blocked**.
2. Таблица gaps: что → куда в WP → срочность (сейчас / на theme stage).
3. Не предлагать переписывать прототип в PHP, пока не начат theme stage — только держать прототип **WP-shaped**.

## Быстрые команды (показать в чате)

```bash
./scripts/sync-theme-assets.sh
rg -n "data-(home-hero|news-mosaic|dir-focus)" prototype/
rg -n "wp_enqueue_script|i18n-demo" wp-content/themes/acso-child/functions.php
```

Show shell commands + short output (learning preference).
