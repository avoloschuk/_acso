# ACSO — новий сайт ВГО «АСН»

Міграція **samoorg.com.ua** на новий WordPress. Production — **лише читання** до cutover.

## Архітектура (рішення 2026-12-27)

- Власна класична тема **`acso`** без батьківської (`wp-content/themes/acso/`).
- **Блочний редактор** (Gutenberg), без Elementor та Hello Elementor.
- Верстка з `prototype/`, контент — у WordPress (CPT, меню, медіатека).
- ТЗ вимагає погоджувати із замовником редактор, відмінний від Elementor: **замовника треба повідомити**.

## Де що

| Що | Де |
|----|----|
| Локальний стенд (старий сайт :8080, новий :8081) | [`docker/README.md`](docker/README.md) |
| Прототип | `prototype/` |
| Техархітектура | [`_docs/implementation_plan.md`](_docs/implementation_plan.md) |
| Інструкції для агентів | [`CLAUDE.md`](CLAUDE.md), [`AGENTS.md`](AGENTS.md) |
| Деплой і версії | [`scripts/CI-CD.md`](scripts/CI-CD.md) |
