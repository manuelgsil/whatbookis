---
type: task
id: IYC-05
title: "Tests for the game and factories for its data"
status: ready
priority: high
area: game
owner: unassigned
branch: ""
hotspots: []
depende_de: ["[[test-01]]"]
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# IYC-05: Tests for the game and factories for its data

Objective: be able to change the game without breaking it.

## Specs

- S1. Factories for `Libro`, `Autor`, `MovimientoLiterario`, `Tema`, `Pista` and `PreguntaReflexion`.
- S2. Tests for title matching (accents, articles, typos, wrong titles), lives, victory, defeat, giving up, filters and books not repeated.
- S3. Tests for `roman()` and for the catalogue filters.
- S4. If a test finds a bug, note it in a card; do not fix it here.

## Verification

- Checks: `php artisan test`.

## Log

- L1 (2026-12-27) September card IYC-05 plus canvas card IYC-01.
