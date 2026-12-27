---
type: task
id: UCY-02
title: "Movement page: key works and authors"
status: backlog
priority: medium
area: catalogue
owner: unassigned
branch: ""
hotspots: []
depende_de: ["[[test-01]]"]
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# UCY-02: Movement page: key works and authors

Objective: show data that all 34 movements already have.

## Specs

- S1. `MovimientoLiterario` declares both JSON columns as arrays, and `ExpandMovimientos` stops encoding them by hand.
- S2. The page shows `obras_clave` and `autores_clave`, but only after someone reviews them: the AI listed "Cien años de soledad" under Ilustración.

## Verification

- Checks: component test and a look at the page.

## Log

- L1 (2026-12-27) From the retired canvas, card UCY-02: an agent proposal that the owner never approved. Includes the September card IYC-09.
