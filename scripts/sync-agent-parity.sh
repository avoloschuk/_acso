#!/usr/bin/env bash
# Sync agent rules/skills across Cursor, Antigravity, Claude Code.
# Source of truth: .agents/rules/*.md and .agents/skills/*/SKILL.md
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

AGENTS_RULES=".agents/rules"
CURSOR_RULES=".cursor/rules"
CLAUDE_RULES=".claude/rules"
AGENTS_SKILLS=".agents/skills"
CURSOR_SKILLS=".cursor/skills"
CLAUDE_SKILLS=".claude/skills"

mkdir -p "$CURSOR_RULES" "$CLAUDE_RULES" "$CURSOR_SKILLS" "$CLAUDE_SKILLS"

strip_frontmatter() {
  # stdin → body after first YAML frontmatter block (or whole file)
  awk '
    BEGIN { fm=0; done=0 }
    done { print; next }
    /^---[[:space:]]*$/ {
      if (fm==0) { fm=1; next }
      if (fm==1) { fm=2; done=1; next }
    }
    fm==1 { next }
    { print }
  '
}

extract_description() {
  local f="$1"
  awk '
    BEGIN { in_fm=0 }
    /^---[[:space:]]*$/ {
      if (in_fm==0) { in_fm=1; next }
      if (in_fm==1) { exit }
    }
    in_fm==1 && /^description:[[:space:]]*/ {
      sub(/^description:[[:space:]]*/, "")
      gsub(/^"/, ""); gsub(/"$/, "")
      print
      exit
    }
  ' "$f"
}

is_always_on() {
  local f="$1"
  grep -qE '^trigger:[[:space:]]*always_on' "$f" 2>/dev/null
}

echo "== rules: .agents → .cursor + .claude =="
shopt -s nullglob
for src in "$AGENTS_RULES"/*.md; do
  base="$(basename "$src" .md)"
  desc="$(extract_description "$src")"
  [[ -n "$desc" ]] || desc="$base"

  # Cursor (.mdc)
  {
    echo "---"
    echo "description: \"$desc\""
    if is_always_on "$src"; then
      echo "alwaysApply: true"
    fi
    echo "---"
    echo
    strip_frontmatter < "$src"
  } > "$CURSOR_RULES/${base}.mdc"

  # Claude Code (.md) — only paths: is special; always-on = no paths frontmatter
  {
    echo "---"
    echo "description: \"$desc\""
    echo "---"
    echo
    strip_frontmatter < "$src"
  } > "$CLAUDE_RULES/${base}.md"

  echo "  $base"
done

echo "== skills: .agents → .cursor + .claude =="
for skill_dir in "$AGENTS_SKILLS"/*/ ; do
  [[ -f "${skill_dir}SKILL.md" ]] || continue
  name="$(basename "$skill_dir")"
  [[ "$name" == .* ]] && continue
  mkdir -p "$CURSOR_SKILLS/$name" "$CLAUDE_SKILLS/$name"
  cp "${skill_dir}SKILL.md" "$CURSOR_SKILLS/$name/SKILL.md"
  cp "${skill_dir}SKILL.md" "$CLAUDE_SKILLS/$name/SKILL.md"
  echo "  $name"
done

echo "== MCP: github wrapper → three configs =="
# Keep committed configs in sync (github only; cpanel stays in example)
MCP_JSON='{
  "mcpServers": {
    "github": {
      "command": "bash",
      "args": ["./scripts/mcp-github-wrapper.sh"]
    }
  }
}'
printf '%s\n' "$MCP_JSON" > .cursor/mcp.json
printf '%s\n' "$MCP_JSON" > .agents/mcp_config.json
printf '%s\n' "$MCP_JSON" > .mcp.json

echo "Done. Review git diff before commit."
