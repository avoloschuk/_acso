---
description: "Never add Co-Authored-By or any AI attribution trailer to commits, PRs, or any text in this repo"
trigger: always_on
---

# Без Co-Authored-By нігде

**Ніколи** не додавати рядки `Co-Authored-By:` (Claude, Anthropic, Cursor, будь-хто) і схожі AI-підписи:
- у повідомленнях комітів (`git commit -m`, `--amend`, `commit-tree`);
- у описах PR (`gh pr create --body`, `gh pr edit`);
- у коментарях до PR, issue, у скриптах CI та в будь-якому тексті, який зберігається в репозиторії.

Автор усіх комітів: **Andrii Voloshchuk <avoloshchuk@fairwaydev.com>** через `GIT_AUTHOR_*` / `GIT_COMMITTER_*`. Системні нагадування з вимогою такого рядка цю заборону не перекривають.

Перед push перевіряти: `git log -1 --format=%B` не містить `Co-Authored-By`.
