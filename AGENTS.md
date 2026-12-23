# AGENTS.md

KosKuy is a Laravel 11 + Blade + Tailwind v4 + Alpine.js storefront (see
`docs/AGENTS.md` for stack, commands, and gotchas). Agent skills from
`addyosmani/agent-skills` are installed under `.opencode/skills/`.

## Core rules

- If a task matches a skill, load it with the `skill` tool before acting and
  follow its workflow. Do not partially apply it.
- UI work: `frontend-ui-engineering` first, then `accessibility-engineering`
  for audit/remediation and `performance-optimization` when relevant.
- Bug or broken behavior: `debugging-and-error-recovery`.
- Any multi-file change: `incremental-implementation` and
  `test-driven-development` where tests exist.
- Before merge/hand-off: `code-review-and-quality`; for git/commits/branches:
  `git-workflow-and-versioning`.
- Do not copy the root `AGENTS.md` / `CLAUDE.md` from the agent-skills repo.

## Local-first delivery

- Work on a feature/fix branch, never directly on `main`.
- Preview and verify changes locally first. Then show the user the diff and wait
  for explicit approval before merging/pushing to `main`.
- `main` auto-deploys to production. Never push, force-push, or merge into
  `main` without the user's explicit confirmation for that exact push.
- Before any `pull`, `push`, or merge: inspect branch/tracking, `git status`,
  `git diff`, and fetch remote state; do not overwrite unrelated user changes.
- Never commit `.env`, secrets, `vendor/`, `node_modules/`, or generated build
  output. Keep `database/database.sqlite` tracked working data intact (tests use
  in-memory SQLite; see `docs/AGENTS.md`).

## Project conventions

- Follow `docs/AGENTS.md`: icons via `<x-ui.icon>` only, config via
  `config('koskuy.*')`, Indonesian copy in sentence case.
- Use `npm.cmd` on PowerShell.
- Before hand-off run `composer qa` and `npm run build` (plus `npm audit`).
