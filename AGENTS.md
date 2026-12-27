# AGENTS.md: working protocol

Rules for any AI agent in this repository, alone or in parallel with others. Same standard as Mirage Station, without what this project does not need.

## 0. Read first

1. This file.
2. `docs/AI_HANDOFF.md`: product, code map, commands and code rules.
3. The card of your item in `odd/tasks/`.

## 1. Where things live

- **Status of every task**: the properties of its card in `odd/tasks/`, one card per task. Nowhere else.
- **Decisions, root causes, gotchas**: Engram, project `whatbookis`. Search before starting, save before finishing.
- **The direction**: `factory/Mapa.canvas`, the owner's one-page view of problems, steps and pending decisions. Update it when a step closes or the plan changes.
- **What is true for every task**: `docs/AI_HANDOFF.md`.

Chats are not shared. A decision that is not in a card, the handoff or a commit does not exist.

## 2. Roles

- **Owner**: decides the product, authorizes pushes and anything irreversible.
- **Coordinator**: claims cards on `main`, briefs workers, verifies and integrates.
- **Worker**: one card, in its own worktree and branch. Reports through commits. Never changes a card's status, merges or pushes.

## 3. Cards

File name: the ID in lower case. Template: `factory/templates/task.md`.

| Status | Meaning |
|---|---|
| `backlog` | Noted; the owner has not asked for it yet |
| `ready` | Specified; an agent can start |
| `in-progress` | Claimed on `main`, with its `branch` |
| `verifying` | Code finished; checks or the verifier are running |
| `blocked` | Waits for a decision or something external; the card says what |
| `done` | Closed |

- `depende_de: ["[[card-file]]"]` lists what must be done first. The name is Spanish because the owner's brief tool reads that key.
- Keep each property on one line.
- After changing a card, run `node tools/factory-check.mjs`.

## 4. One item, start to end

1. **Look for unmerged work**: `git worktree list`, `git branch --no-merged main`.
2. **Claim on `main`**: `status: in-progress`, `owner`, `branch` and `hotspots`, in one commit.
3. **Worktree**: `git worktree add ../whatbookis-worktrees/<item> -b <item>`. Changes you did not make are never reverted or reformatted.
4. **Work** inside the card's scope. Failing test first, then the fix.
5. **Verify** with the commands in the handoff. Never claim a pass you did not see.
6. **Commit**: Conventional Commits, with `Item:`, `Checks:` and `Open:` in the body. No AI attribution.
7. **Integrate**: the coordinator merges into `main` after someone who did not write the change has verified it, then closes the card with the hash.

Two items run in parallel only when they touch different files. Each hot spot in the handoff has one owner at a time.

## 5. Never without the owner's yes

- **Push.** The repository is public and Render is expected to deploy `main` on push, so a push is a release.
- Migrations or data commands on the real database, deleting data, and paid or quota-limited APIs (DeepL, Groq).

## 6. When blocked

Stop. Write in the card what blocks you, what you tried and the exact decision you need. Do not guess product decisions.

## 7. Corrections become checks

When the owner corrects the same thing twice, make the mistake impossible: a type, a test or a rule in `factory-check`. Prose last.
