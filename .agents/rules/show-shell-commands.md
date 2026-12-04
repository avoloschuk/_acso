---
description: Always show shell commands and their output in visible chat snippets
alwaysApply: true
---

# Show commands + output (like classic Cursor)

When running terminal / git / deploy / SSH / gh commands:

1. **Before or with the run**, show the exact command(s) in a fenced `bash` (or `shell`) code block so the user can see what will execute.
2. **After the run**, show a short **result snippet** in a fenced block (exit code if non-zero, and the relevant stdout/stderr — truncated if huge, but never hide failures).
3. Prefer the pattern:

````markdown
```bash
./scripts/deploy-staging-ui.sh
```

```text
Deploy prototype → …/ui
Open: https://staging.samoorg.com.ua/ui/
```
````

4. Do not rely only on the IDE’s hidden tool UI — the chat itself must contain the command and outcome.
5. Still avoid printing secrets (tokens, passwords, private keys); redact those lines in the snippet.
