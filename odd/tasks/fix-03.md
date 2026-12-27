---
type: task
id: FIX-03
title: "Broken covers in the catalogue"
status: done
priority: high
area: catalogue
owner: claude-chief
branch: ""
hotspots: []
depende_de: []
tests_status: pass
verifier: pass
updated: 2026-12-27
---
# FIX-03: Broken covers in the catalogue

Objective: no empty boxes in the catalogue.

## Specs

- S1. 178 active Standard Ebooks covers point to standardebooks.org. A sample of 12 returned 404 for all.
- S2. 406 covers load from gutenberg.org. Some load in a browser; the scripted check could not connect, so their state is unknown.
- S3. A cover that fails shows a designed placeholder with title and author.

## Verification

- Checks: catalogue opened in a browser, with no broken images.

## Log

- L1 (2026-12-27) Found in the audit the owner asked for: "lo que quiero es auditar y ver si a lo emjor lo rehacemos en rust o yo que se xk esta muy verderon todo".
- L2 (2026-12-27) Merged in bba4270. Standard Ebooks blocks its images on other sites, so its 189 missing covers are now stored here. Sampled Gutenberg covers load (30 of 30 in a browser). Not released: it needs a push.
