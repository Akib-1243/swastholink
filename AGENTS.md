# SwasthoLink — Agents

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Instructions for coding agents
Read [project idea](docs/product/PROJECT_IDEA.md), [MVP scope](docs/product/MVP_SCOPE.md), [MVP routes](docs/api/MVP_ROUTES.md), [MVP schema](docs/database/MVP_SCHEMA.md) and [development guide](docs/development/DEVELOPMENT_GUIDE.md); consult the targeted specification before changes. Full registries are future reference. Do not add, remove, rename or change routes, features, tables, modules, applications, packages, services or architecture under a documentation-only instruction. Five apps, five functional packages plus nested TS/ESLint config packages, two services. No locale, developer, n8n. Do not introduce new package/service without approval.

Work in one vertical slice: inspect actual files and imports, write acceptance criteria and approved contracts, implement database/policy/backend, tests, shared client, UI, E2E. Preserve unrelated files and historical evidence; remove obsolete infrastructure only after relocating needed config and explicit reconciliation. Do not create hundreds of empty files. Frontend feature api/ delegates to SDK endpoints; optional services/ only for real orchestration. Never invent registered routes or mark scaffolds working. Respect request-scoped auth, workspace/patient policy and explicit consent. No real patient data, no raw secrets, no direct browser AI, no autonomous clinical decisions.

## Documentation-only workflow

Use the supplied archive as the source of truth. Preserve all inventories, IDs, methods, paths, priorities, fields and decision statuses except explicitly approved engineering changes. Apply approved D01–D20 direction from the architecture decision register; reconcile unresolved physical implementation without inventing architecture or scope. Treat full-project inventory as reference, not MVP implementation authorization. Record contradictions with exact source references rather than silently resolving them. Verify file inventory, links and protected registry content before delivery. Do not execute migrations, deployments or code changes for a documentation task.

## Completion report
List changed paths, tests executed and results, unmet acceptance criteria, blockers, assumptions and decisions requiring approval. Verify archive integrity if delivering ZIP. No background promises. Preserve original documentation; update implementation status and ADR with evidence. If sources conflict, document and resolve before coding. Do not bypass dependency checks or security to make demo pass.

## Approved Hackathon baseline
Read [D01–D20 register](docs/architecture/ARCHITECTURE_DECISIONS.md), [deployment](docs/development/DEPLOYMENT_GUIDE.md) and [authentication](docs/security/AUTHENTICATION.md). One Worker at app.swastholink.workers.dev, five mounted apps, two services, single PostgreSQL, private storage; no initial sharding or extra services. Existing per-app handoff contracts must be preserved; centralized session compatibility is a gate. Never rename route paths or alter schemas to force mounts. Keep Redis if required. No actual deployment/migration or secrets for documentation-only work. Report exact conflicts and block affected work if resolution requires scope change.

## v1.1 F01–F12 execution guard
Read the [central gate register](docs/README.md) before work. Audit actual source before selecting session adapter, mount behavior, origin security, pool/driver, versions, env keys, contracts or AI model. Do not treat a documentation proposal as implemented. Preserve existing route/feature/module/schema/file inventories; do not import earlier phase plans or add/remove scope. Record exact conflicts, affected consumers, evidence and blockers; stop affected work if protected changes are necessary. No fabricated test results, versions, deployment or compliance claims. Use approved synthetic data only. Runtime verification requires actual commands and outputs.


## Approved MVP refinement (2026-12-14)

The latest approved scope is exactly 190 frontend page files (179 original + 11 approved R01–R10 additions), original 13 Laravel domains / 47 modules, 8 FastAPI features, 62 business-table definitions and 190 Laravel + 9 FastAPI business-operation baseline. Backend supporting operations may be retained when necessary; see root API_INVENTORY.md. Dedicated demo endpoints, pages, Compose overlay and default demo accounts are excluded. Historical full-project inventories are reference only. This approved change supersedes conflicting earlier demo or blanket no-removal instructions for the explicitly reconciled files. Consult FIXING_REPORT.md, ROUTE_INVENTORY.md and VERIFICATION_REPORT.md for actual evidence; planned or scaffolded functionality is not complete.
