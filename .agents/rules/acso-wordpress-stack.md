---
trigger: always_on
description: "ACSO WordPress stack — own theme acso, block editor, plugins, Git scope"
---

# WordPress — технічний стек ACSO

## Платформа
- Остання стабільна **WordPress**, shared/VPS хостинг (HostSila / cPanel).
- **Без** Bedrock, Sage, headless, custom React theme.
- Оновлення ядра/плагінів через адмінку; кастомізація лише через **child theme** (`functions.php`, хуки), не правки файлів плагінів.

## Тема та редактор
- Власна класична тема **`acso`** без батьківської (`wp-content/themes/acso/`). Hello Elementor та `acso-child` **не використовуємо** (рішення 2026-12-27).
- Редактор — **блочний (Gutenberg)** з ядра WP, **без Elementor**. Landing-секції — block patterns і власні динамічні блоки теми; `theme.json` + editor styles, щоб редактор виглядав як сайт.
- **Header/footer, CPT single/archive** — PHP-шаблони теми (CSS/HTML з `prototype/`), вибірки через `WP_Query`.
- **Потоковий контент** (новини, аналітика, бібліотека, партнери): шаблони теми + звичайний post content.
- Додаткові плагіни для полів/блоків (напр. Secure Custom Fields) — лише за потреби й після погодження.

## Контент не в коді
Тексти, блоки landing, меню, футер, хайлайти головної — редаговані з адмінки (блочний редактор/меню/опції). У темі — структура, стилі, CPT, шаблони, не hardcoded copy.

## CPT (реєстрація в `functions.php`, без CPT UI якщо типи фіксовані)
- `analytics` — аналітика
- `library` — бібліотека (підменю аналітики)
- `asn_news` — новини Асоціації (назва slug узгодити)
- `partner_post` — блог партнерів / матеріали РЦ
- Єдина таксономія **тематичних напрямів** для всіх CPT; **без** фільтрів за роком/типом/форматом (лише тематика + дата на картці).
- Стандартні **posts (blog)** не використовувати, якщо на legacy блог вимкнено.

## Плагіни — мінімум, переважно free
| Призначення | Рекомендація |
|-------------|--------------|
| Редактор | Gutenberg (ядро), без page builder |
| SEO | Yoast або Rank Math (free) |
| i18n | Polylang (free) — WPML лише якщо замовник оплатить і погодить |
| Форми | Contact Form 7 + antispam |
| 301 | Redirection |
| Ролі РЦ | Members (free) або custom capabilities у темі |

**Не** тягнути legacy-плагіни з prod (старий cache, дублікатори, зайві slider/builder). **Платні** плагіни — тільки з письмовим погодженням (вартість, ліцензія замовнику) згідно ТЗ.

## Git — що комітити
- `wp-content/themes/acso/`
- `prototype/` (референс)
- `_docs/`, скрипти ETL/Playwright, `.cursor/rules/`, `.agents/rules/`
- **Не** комітити: `secrets/acso.env`, `wp-config.php`, `uploads/`, ядро WP, vendor з сервера

## CI/CD (ціль)
- `develop` → staging, `main` → production (деплой **теми**, SFTP/rsync/GitHub Actions).
- Плагіни/БД на сервері — окремо від Git.

## Backward compatibility
Кастомний код живе в темі `acso`; правки плагінів і ядра не робимо, тож оновлення їх не затирають.
