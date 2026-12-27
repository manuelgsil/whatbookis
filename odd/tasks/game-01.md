---
type: task
id: GAME-01
title: "A set of books that students can really guess"
status: backlog
priority: high
area: game
owner: unassigned
branch: ""
hotspots: [app/Livewire/Juego.php]
depende_de: ["[[iyc-05]]"]
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# GAME-01: A set of books that students can really guess

Objective: the default match uses books a student may know.

## Specs

- S1. Free mode picks from all 1,277 active books; most are little-known works in English.
- S2. 379 books are canon and readable in Spanish; 220 of them have difficulty 1 to 3 (measured on the committed SQLite).
- S3. Decision for the owner: use those 220 by default and leave the rest as an expert mode.

## Verification

- Checks: component test; ten matches played by the owner.

## Log

- L1 (2026-12-27) Found in the audit the owner asked for: "lo que quiero es auditar y ver si a lo emjor lo rehacemos en rust o yo que se xk esta muy verderon todo".
- L2 (2026-12-27) The owner decided the audience: 3rd and 4th year of ESO, and Bachillerato.
