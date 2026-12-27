---
type: task
id: DEP-01
title: "Decide where production data lives"
status: blocked
priority: high
area: platform
owner: unassigned
branch: ""
hotspots: []
depende_de: []
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# DEP-01: Decide where production data lives

Objective: know whether the site can have accounts, saved games and classes.

## Specs

- S1. Today production uses a SQLite file inside the image, on the free plan with no disk: accounts and changes from the admin are lost on every restart or deploy.
- S2. Decision for the owner: (a) keep it read-only and hide login and registration until they are needed, or (b) add a persistent database.
- S3. Recommendation: (a) now, (b) when F2U-01 or F2U-03 starts.

## Verification

- Checks: none until the decision.

## Log

- L1 (2026-12-27) Found by the coordinator in `render.yaml` and `docker/start.sh`. Waits for the owner.
