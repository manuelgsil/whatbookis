---
type: task
id: ENV-01
title: "The project runs locally from its new folder"
status: backlog
priority: medium
area: platform
owner: unassigned
branch: ""
hotspots: []
depende_de: []
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# ENV-01: The project runs locally from its new folder

Objective: open the site on this PC with images.

## Specs

- S1. `public/storage` points to the old Desktop folder, which no longer exists: local covers are broken. Recreate it with `php artisan storage:link --force`.
- S2. Local uses MySQL and production SQLite. Decide whether local should use a copy of the SQLite file, which removes that difference.
- S3. Delete the stray file `C:UsersmanueDesktop...bookRefactorLaravel.env` in the root once the owner confirms that its Google Books key is not needed. Git ignores it.

## Verification

- Checks: home, catalogue and game opened locally.

## Log

- L1 (2026-12-27) Found by the coordinator.
