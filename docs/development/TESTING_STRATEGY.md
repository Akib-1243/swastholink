# SwasthoLink — Testing Strategy

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Testing layers

| Layer         | Tools proposed           | Cases                                                                                  |
| ------------- | ------------------------ | -------------------------------------------------------------------------------------- |
| Contracts/SDK | Vitest                   | Schema errors, timeout, malformed JSON, query encoding, no credentials leak            |
| UI            | Testing Library/Vitest   | Form validation, empty/error/loading, accessibility                                    |
| Laravel       | PHPUnit, real PostgreSQL | Transactions, FK, unique constraints, policies, idempotency                            |
| AI            | pytest                   | Schemas, source validation, injection, model failure                                   |
| E2E           | Playwright proposed      | Public search -> login -> connection -> consent -> encounter -> import -> AI -> revoke |
| Build         | pnpm/Turbo, Composer, uv | Frozen dependencies, typecheck, lint, production builds                                |

Use synthetic fixtures, separate database, deterministic clocks, isolated tests. No real patient data. Test actual PostgreSQL behavior, not SQLite substitution. Contract tests verify registered routes and DTOs. Negative cases: wrong patient/workspace, inactive membership, expired session, revoked grant, share token replay/expiry, wrong FHIR mapping, duplicate import, unsupported resource, unsafe upload, unauthorized AI context, disabled demo in release. Concurrency tests for slot booking and token consumption. Audit events redacted. Record exact command, version, date, result and blocker; no claiming pass from static inspection. Release requires evidence for P0 and failures clearly documented.

## Application of this guideline

Separate documentation checks (link resolution, file inventory and protected content comparison) from application tests. Mark unexecuted tests as not run, never passed.

## D17/D18 — CI, observability and recovery

CI: lockfile validation, frozen installs, lint/typecheck, existing contract verification, frontend/Laravel/FastAPI tests, five frontend builds and two service builds, integration/E2E, secret/dependency/image scans, release exact tested revision and smoke tests. No secrets in fork PRs. Use real PostgreSQL for transactions/concurrency. Test two-app session handoff/logout, gateway route/asset compatibility, direct origin denial, CSRF, wrong tenant/patient, consent revocation, two API replicas where scale-ready claimed, AI fallback and restore. Keep existing acceptance and demo scope intact.

Structured redacted logs with request ID across gateway, frontend, Laravel and FastAPI; platform logs initially, no raw PHI, tokens, prompts, credentials or evidence files. Audit designated critical mutations atomically. Candidate targets (not measured/SLA): 10 concurrent synthetic users, warm API p95 <=1.5s, unexpected errors <1%, Laravel AI deadline 25s, RPO <=24h, RTO <=60m. Measure cold starts separately. Test encrypted database export/restore plus required private objects; do not assume free hosting includes usable backups. Local Compose demo fallback required; never merge divergent demo data automatically. No Prometheus/Grafana or external APM required initially.

## F11 — acceptance traceability and recovery evidence

Retain AC-01–AC-11 and existing P1/P2 priority rules. For each applicable gate record exact existing operation/page, fixture IDs, expected status and negative case, revision, environment, command, actual output, artifact, reviewer and status. Documentation checks are not runtime tests. Verify gateway mounts and protected origin rejection, session/CSRF, cross-app logout, PostgreSQL constraints and concurrency, scope-before-filter, consent revocation, private evidence access, FHIR duplicate handling and AI fallback. Exercise backup of PostgreSQL plus required private objects and restore into an isolated environment; compare integrity and record elapsed recovery and data loss against existing candidate RPO/RTO. Measure warm/cold performance separately. Do not claim release readiness without evidence; local fallback does not prove cloud readiness.
