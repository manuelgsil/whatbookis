---
type: task
id: TEST-01
title: "The test suite runs again"
status: ready
priority: critical
area: platform
owner: unassigned
branch: ""
hotspots: [database/migrations/]
depende_de: []
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# TEST-01: The test suite runs again

Objective: have a safety net before touching the game. Today 25 of 26 tests fail.

## Specs

- S1. `2026_03_22_210000_clean_temas_table.php` runs MySQL-only SQL (`SET FOREIGN_KEY_CHECKS`, `MODIFY COLUMN`) and breaks every test on SQLite. It must work on both.
- S2. The two data migrations (`seed_libro_tema_from_clasificacion`, `apply_classification_to_libros`) read JSON files that git ignores. A clean clone must migrate without them.
- S3. A database that already ran these migrations is not affected.

## Verification

- Checks: `php artisan test` passes, also in a clean clone without `storage/app/clasificacion*`.

## Log

- L1 (2026-12-27) Found by the coordinator by running the suite. Includes the September card IYC-10.
