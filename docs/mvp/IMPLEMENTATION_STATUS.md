# SwasthoLink — Implementation Status

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Evidence baseline

The original documentation references source archive `swastholink-mvp-complete-structure.zip`. Its embedded structure-verification.json was reported to contain 2,789 files, five apps, seven workspace packages, 13 API domains, 47 module boundaries, eight AI features and 179 page files. The report indicates standalone TypeScript typecheck, Python syntax and JSON/YAML parsing passed in earlier work; full build not run. Those historical checks are not rerun here; the referenced source archive was not inspected in this documentation-only revision. The supplied route registry lists health and local opt-in synthetic discovery as source-declared; business routes largely disabled.

| Area             | Current evidence                                     | Next evidence                          |
| ---------------- | ---------------------------------------------------- | -------------------------------------- |
| Apps             | Source page paths, not verified functionality        | production builds and E2E              |
| Packages         | Refactored/scaffolded SDK/auth/contracts/permissions | installed workspace typecheck/test     |
| API              | health/demo source declarations                      | runtime route:list and business tests  |
| Database         | proposed 62/240 business tables                      | migrations against PostgreSQL          |
| Auth             | fail-closed; authority pending                       | real session and security tests        |
| AI               | feature boundaries and private health                | validated request and evaluation       |
| Interoperability | structural boundaries                                | synthetic import with provenance       |
| UI               | homepage B design approved, search pending           | approved page designs + implementation |
| Deployment       | configuration exists                                 | actual clean build/start               |

## Status vocabulary

Planned = specification only; scaffolded = files/boundaries; implemented = code exists; verified = reproducible tests; released = deployed with release evidence. Never equate count of folders with progress. Record per route/module: owner, status, commit, test command, result, blockers and date. Historical counts and statements preserved in original documents; conflicts require reconciliation.

## 2026-12-14 engineering approval (documentation only)

D01–D20 approved planning direction with single-origin app.swastholink.workers.dev. Account namespace shown configured; no Worker, hosting, application, session, schema or runtime checks performed in this revision. Prior reported implementation evidence remains historical. Exact dependency locks, physical sessions/handoff, Redis dependency, mount compatibility, hosting eligibility, model configuration and operational gates remain unverified. Do not promote any implementation status.

## v1.1 status

F01–F12 documentation refinement approved and applied. All corresponding implementation gates remain open/not tested; see [README](../../README.md). Historical archive findings above are not rerun or promoted. No source changes, migrations, builds, provider verification, runtime tests or deployments performed in this edition.

## Approved MVP refinement (2026-12-14)

The latest approved scope is exactly 190 frontend page files (179 original + 11 approved R01–R10 additions), original 13 Laravel domains / 47 modules, 8 FastAPI features, 62 business-table definitions and 190 Laravel + 9 FastAPI business-operation baseline. Backend supporting operations may be retained when necessary; see root API_INVENTORY.md. Dedicated demo endpoints, pages, Compose overlay and default demo accounts are excluded. Historical full-project inventories are reference only. This approved change supersedes conflicting earlier demo or blanket no-removal instructions for the explicitly reconciled files. Consult FIXING_REPORT.md, ROUTE_INVENTORY.md and VERIFICATION_REPORT.md for actual evidence; planned or scaffolded functionality is not complete.
