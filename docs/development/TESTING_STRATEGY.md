# SwasthoLink — Testing Strategy

**Status:** Specification; implementation and release evidence are tracked separately.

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

CI: lockfile validation, frozen installs, lint/typecheck, existing contract verification, frontend/Laravel/FastAPI tests, five frontend builds and two service builds, integration/E2E, secret/dependency/image scans, release exact tested revision and smoke tests. No secrets in fork PRs. Use real PostgreSQL for transactions/concurrency. Test two-app session handoff/logout, native route/asset compatibility, unauthorized direct-origin denial, CSRF, wrong tenant/patient, consent revocation, two API replicas where scale-ready claimed, AI fallback and restore. Keep existing acceptance and demo scope intact.

Structured redacted logs with request ID across frontend, Laravel and FastAPI; platform logs initially, no raw PHI, tokens, prompts, credentials or evidence files. Audit designated critical mutations atomically. Candidate targets (not measured/SLA): 10 concurrent synthetic users, warm API p95 <=1.5s, unexpected errors <1%, Laravel AI deadline 25s, RPO <=24h, RTO <=60m. Measure cold starts separately. Test encrypted database export/restore plus required private objects; do not assume free hosting includes usable backups. Local Compose demo fallback required; never merge divergent demo data automatically. No Prometheus/Grafana or external APM required initially.

## F11 — acceptance traceability and recovery evidence

Retain AC-01–AC-11 and extend traceability to all full-product requirements. For each applicable gate record exact existing operation/page, fixture IDs, expected status and negative case, revision, environment, command, actual output, artifact, reviewer and status. Documentation checks are not runtime tests. Verify native mounts and unauthorized direct-origin rejection, session/CSRF, cross-app logout, PostgreSQL constraints and concurrency, scope-before-filter, consent revocation, private evidence access, FHIR duplicate handling and AI fallback. Exercise backup of PostgreSQL plus required private objects and restore into an isolated environment; compare integrity and record elapsed recovery and data loss against existing candidate RPO/RTO. Measure warm/cold performance separately. Do not claim release readiness without evidence; local fallback does not prove cloud readiness.

## Release gate register

All gates remain open for full release verification; see [verification evidence](../verification/SOURCE_EVIDENCE.md) for partial checks.

| ID  | Area                    | Suggested responsible role | Required evidence / closure condition                                                                                                                          | Status            |
| --- | ----------------------- | -------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------- |
| F01 | Authentication          | Backend / Account          | Compare session migrations, middleware, token digest and handoff consumers; prove one session authority and cross-app revoke.                                  | Open — not tested |
| F02 | Native mounts           | Frontend / routing         | Compare registered page paths, build manifests, asset paths, redirects, API prefix and mount boundary tests.                                                   | Open — not tested |
| F03 | Origin security         | Frontend / backend         | Prove unauthorized direct-origin denial, spoofed identity/IP headers cannot grant authority, independent AI service authentication and resource authorization. | Open — not tested |
| F04 | Database                | Backend / deployment       | Record actual PostgreSQL major, TLS verification, pool mode, connection budget, migration role and restore test.                                               | Open — not tested |
| F05 | Shared runtime state    | Backend / deployment       | Inventory sessions/cache/locks/rate limits/jobs/scheduler; verify driver compatibility and job execution.                                                      | Open — not tested |
| F06 | Dependencies            | All service owners         | Record resolved manifests/locks, supported runtime and reproducible installs/builds.                                                                           | Open — not tested |
| F07 | Configuration           | All service owners         | Map every consumed variable to owner, phase, visibility and environment; test missing configuration and secret boundaries.                                     | Open — not tested |
| F08 | Contracts               | Backend / frontend         | Compare existing operation contracts to registered routes, requests, resources and SDK; test positive and negative cases.                                      | Open — not tested |
| F09 | AI                      | AI / backend               | Verify provider model ID, terms, SDK, limits, structured outputs and labelled fallback; test revocation.                                                       | Open — not tested |
| F10 | Hosting                 | Deployment                 | Verify actual account eligibility, quotas, cold starts, provider connectivity and local fallback.                                                              | Open — not tested |
| F11 | Acceptance/release      | QA / release               | Trace existing AC IDs to routes, fixtures, commands, outcomes and hosted/local evidence; test restore.                                                         | Open — not tested |
| F12 | Documentation authority | Maintainer                 | Resolve exact conflicting passages through recorded approval; verify protected inventory and links; no runtime status promotion.                               | Open — not tested |

Closure requires source revision, exact affected path/operation, environment, actual command or observation, expected and actual result, evidence reference, reviewer and outcome. Use Open, Blocked, Not run, Failed or Passed only with appropriate evidence. A protected schema/route/feature conflict requires separate approval, not a workaround. See the verification report for source-level evidence and outstanding runtime checks.
