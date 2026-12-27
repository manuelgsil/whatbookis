---
type: task
id: FIX-02
title: "The century filter finds nothing in production"
status: done
priority: critical
area: game
owner: claude-chief
branch: ""
hotspots: [app/Livewire/Juego.php]
depende_de: []
tests_status: pass
verifier: pass
updated: 2026-12-27
---
# FIX-02: The century filter finds nothing in production

Objective: playing by period works.

## Specs

- S1. `Juego` and `Catalogo` compare `FLOOR(anio_publicacion/100)+1` with a text value. MySQL converts it; SQLite does not, so production returns 0 books. With a number, century XIX returns 447.
- S2. In the game, "Por época" starts a match with no book. A match without a book must never start: show a message instead.
- S3. The query also works where SQLite has no `FLOOR` (PHP on this PC).
- S4. The year 1900 belongs to century XIX; the current formula says XX.

## Verification

- Checks: tests for both components on SQLite; the filter tried on the site after the release.

## Log

- L1 (2026-12-27) Found in the audit the owner asked for: "lo que quiero es auditar y ver si a lo emjor lo rehacemos en rust o yo que se xk esta muy verderon todo". Reproduced on the live site.
- L2 (2026-12-27) Moved to step 1: tests can run on a copy of the committed catalogue, so it no longer waits for TEST-01.
- L3 (2026-12-27) Merged in bba4270. The verifier found that the empty-selection message never cleared: fixed with a test. Not released: it needs a push.
