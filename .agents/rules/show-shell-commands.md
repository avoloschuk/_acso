---
trigger: always_on
description: "Show shell commands + short result in chat (learning / transparency)"
---

# Show commands + output

When running terminal / git / deploy / SSH / gh commands:

1. **Before or with the run**, show the exact command(s) in a fenced `bash` (or `shell`) code block.
2. Add a **very short** note (a few words) on why — not a lecture.
3. **After the run**, show a short **result snippet** (exit code if non-zero; truncate huge logs; never hide failures).
4. Prefer:

````markdown
```bash
./scripts/deploy-staging-ui.sh
```

Deploy → staging `/ui`

```text
Open: https://staging.samoorg.com.ua/ui/
```
````

5. Do not rely only on the IDE’s hidden tool UI — the chat itself must contain the command and outcome.
6. Never print secrets (tokens, passwords, private keys); redact those lines.
