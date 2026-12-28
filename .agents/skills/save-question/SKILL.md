---
name: save-question
description: >-
  Save a question for the client (ВГО АСН) into _docs/client-questions.md.
  Use for /save-question, «спросить у клиента», «запиши вопрос клиенту», «питання до замовника».
---

# Save question

File: `_docs/client-questions.md`.

1. Read the file. If the question is already there, extend that entry instead of adding a duplicate.
2. Otherwise append `## Q<next number>. <short title>` with `Статус: відкрите`, `Додано: <today>`, the questions as bullets, and one `Контекст:` line if useful.
3. Write in Ukrainian (the client reads it). Keep the user's meaning; do not add questions they did not ask.
4. When the client's answer arrives, set `Статус: закрите` and add a `Відповідь:` line. Never delete entries.
5. Confirm in one line with the question number.
