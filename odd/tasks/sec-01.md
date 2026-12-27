---
type: task
id: SEC-01
title: "Update dependencies with security alerts"
status: ready
priority: high
area: platform
owner: unassigned
branch: ""
hotspots: [composer.lock, package-lock.json]
depende_de: ["[[test-01]]"]
tests_status: unknown
verifier: none
updated: 2026-12-27
---
# SEC-01: Update dependencies with security alerts

Objective: close the known alerts in a site that is public.

## Specs

- S1. `composer audit` reports alerts in Laravel (one critical), Livewire, Guzzle, Symfony, CommonMark and others. Update within the current major versions.
- S2. `npm audit` reports 13 (3 critical, 7 high). `axios` matters most: it is bundled into the page.
- S3. Remove `@tailwindcss/vite` and `concurrently` only if nothing uses them (`composer.json` calls `concurrently` in `dev`).

## Verification

- Checks: both audits, `php artisan test`, `npm run build`, and the main pages opened in a browser.

## Log

- L1 (2026-12-27) Found by the coordinator with both audit commands.
