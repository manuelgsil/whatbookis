---
type: task
id: IYC-06
title: "Indexes and unique rules in the database"
status: backlog
priority: medium
area: data
owner: unassigned
branch: ""
hotspots: [database/migrations/, database/database.sqlite]
depende_de: ["[[test-01]]"]
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# IYC-06: Indexes and unique rules in the database

Objective: the database rejects duplicates and filters fast.

## Specs

- S1. Indexes for `libros.activo`, `fuente` and `dificultad`.
- S2. `fuente_id` is unique together with `fuente`, not alone.
- S3. `autores.nombre` is unique and normalized on import. There are no exact duplicates today.
- S4. The committed SQLite file has none of the rules or foreign keys of the migrations. Rebuild it from them without losing data.

## Verification

- Checks: tests for both importers; row counts identical before and after.

## Log

- L1 (2026-12-27) September cards IYC-06, IYC-07 and IYC-08.
