# Workspace skills

Канон: `.agents/skills/<name>/SKILL.md`  
Копії: `.cursor/skills/` і `.claude/skills/` (`./scripts/sync-agent-parity.sh`).

| Slash | What |
|-------|------|
| `/deploy-local` | staging `/ui/` з цієї машини (`deploy-staging-ui.sh`) |
| `/deploy-git` | staging `/ui/` через PR → `main` → GitHub Actions |
| `/wp-compat` | audit prototype → acso-child / Elementor fit |

Не змішувати local і git deploy в одному skill.

Cursor-only skills у `~/.cursor/skills-cursor/` сюди не копіюються.
