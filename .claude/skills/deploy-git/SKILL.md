---
name: deploy-git
description: >-
  Deploy prototype/ to staging /ui/ via gitflow: PR → squash merge staging → GitHub Actions.
  Use for /deploy-git, «деплой из git», CI pipeline, merge-to-staging deploy.
disable-model-invocation: true
---

# Deploy from Git → staging `/ui/`

Деплой **только после попадания в `staging`** (GitHub Actions). Локальный SSH без мержа → **`/deploy-local`**.

```
feature/… → commit/push → PR → squash merge staging → Action → /ui/
```

1. From updated `staging`: `git checkout -b feature/…`
2. Change `prototype/` (and scripts if needed)
3. Commit + `git push -u origin HEAD`
4. `gh pr create --base staging` — **show PR URL; do not merge unless user explicitly asks**
5. User (or explicit «смержи») **Squash and merge** with conventional title (`feat:` / `fix:` / `chore:` …)
6. Action bumps `prototype/VERSION` + tag `vX.Y.Z` (feat/fix/breaking only), then runs `scripts/deploy-staging-ui.sh`
7. Check Action: https://github.com/avoloschuk/_acso/actions/workflows/deploy-staging-ui.yml
8. Verify: `https://staging.samoorg.com.ua/ui/` and `…/ui/VERSION`

Semver: `scripts/CI-CD.md`, `scripts/bump-version.sh`.  
CI **preserves** server content imgs (not in Git). Refresh media → **`/deploy-local`**.

## CI secrets (one-time)

```bash
./scripts/gh-set-deploy-secrets.sh
```

Needs `gh` with `repo` + `workflow`. Docs: `scripts/CI-CD.md`.

## Rules

- **Prod read-only** until cutover
- Never echo secrets
- Show shell commands + short results in chat
- «Делаем PR» ≠ merge; merge only on explicit request
