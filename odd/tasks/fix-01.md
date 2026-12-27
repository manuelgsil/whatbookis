---
type: task
id: FIX-01
title: "Recover the lost fixes of August and September"
status: done
priority: critical
area: platform
owner: claude-chief
branch: ""
hotspots: [resources/views/components/layouts/app.blade.php]
depende_de: []
tests_status: pass
verifier: pass
updated: 2026-12-27
---
# FIX-01: Recover the lost fixes of August and September

Objective: bring back work that was finished and checked but never committed, and that this repository does not have.

## Specs

- S1. The public layout has `@stack('head')`. Without it, the CSS that `inicio.blade.php` pushes is dropped and the landing page has no styles of its own. Confirmed in production on 2026-12-27.
- S2. A book with `activo = false` returns 404 at `/libros/{id}`.
- S3. In the admin, search respects the source and status filters: the `orWhere` is grouped.
- S4. In the admin, `sortBy` accepts only `titulo`, `fuente` and `anio_publicacion`.
- S5. The dead views go away: `inicio-opcionA`, `welcome` and `livewire/welcome/navigation`. The README describes the project instead of Laravel, with current numbers and without the canvas.
- S6. Keep what this repository added later: `forceScheme`, `trustProxies`, Docker and `render.yaml`.

## Verification

- Checks: a test for S2, S3 and S4 once TEST-01 is done; the landing page compared before and after in a browser.

## Log

- L1 (2026-12-27) Found by the coordinator. Source: `docs/archive/september-2026/uncommitted.patch` (local only), taken from the recycled folder `_archivo/whatbookis-2026-08`. Apply by hand: the patch base is another commit.
- L2 (2026-12-27) Merged in bba4270. The verifier found that the browser could set the admin sort directly: fixed with a test. Not released: it needs a push.
