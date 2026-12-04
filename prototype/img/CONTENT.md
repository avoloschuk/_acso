# Content images (not in Git)

Folders `team/`, `board/`, `directions/`, `news/` hold **mock content** for the static prototype.

- **Versioned in Git:** page chrome, CSS/JS, HTML structure (paths that *reference* these files). Code must stay compatible with later WordPress theming (Media Library / featured / term meta — theme prints URLs from the DB, does not ship binaries).
- **Not versioned:** the image binaries themselves — stay on local disk and ride along with `scripts/deploy-staging-ui.sh` to staging `/ui/`.
- **Do not** `git add` these folders; they are listed in `.gitignore`.
