# SwasthoLink — Master Documentation

**Current target:** Vercel native routing, Render services, external Neon PostgreSQL + pgvector, private R2 and native local development. See [current deployment and release gates](development/DEPLOYMENT_GUIDE.md). Earlier Worker, Supabase and Compose descriptions below are legacy/rollback or historical specifications, not active implementation instructions. Production cutover remains blocked.

37 core Markdown documents plus this navigation README and the JSON manifest. This edition is a documentation-only revision of the supplied archive. Existing scope and inventories are preserved. D01–D20 engineering direction approved 2026-12-14; conditional choices remain gated, not verified implementation.

## Source authority and scope lock

- [Product scope](product/MVP_SCOPE.md) defines MVP features and priorities; [project idea](product/PROJECT_IDEA.md) describes the broader vision.
- [MVP routes](api/MVP_ROUTES.md) and [full routes](api/PROJECT_ALL_ROUTES.md) are the respective route inventories. Neither is a runtime route list.
- [MVP schema](database/MVP_SCHEMA.md) and [full schema](database/PROJECT_FULL_SCHEMA.md) define the respective proposed persistence inventories.
- Application specifications, contracts, structure trees and guidelines elaborate those baselines; they do not authorize additional routes, features, tables or modules. Preserve differences between MVP and full-project scope.
- If documents disagree, record the exact passages and block the affected implementation decision until reconciled. Do not silently choose a new architecture or import decisions from another archive.

## Reading order

Product -> MVP scope -> architecture -> routes -> schemas -> contracts -> security -> workflows -> application specifications -> engineering -> acceptance.

## Inventory

### Product

- [PROJECT_IDEA.md](product/PROJECT_IDEA.md) — source baseline
- [MVP_SCOPE.md](product/MVP_SCOPE.md) — source baseline
- [BUSINESS_RULES.md](product/BUSINESS_RULES.md) — proposed specification
- [USER_WORKFLOWS.md](product/USER_WORKFLOWS.md) — proposed specification

### Architecture

- [SYSTEM_ARCHITECTURE.md](architecture/SYSTEM_ARCHITECTURE.md) — proposed specification
- [PROJECT_STRUCTURE.md](architecture/PROJECT_STRUCTURE.md) — proposed specification
- [MVP_STRUCTURE.md](architecture/MVP_STRUCTURE.md) — proposed specification
- [PACKAGE_SPECIFICATION.md](architecture/PACKAGE_SPECIFICATION.md) — proposed specification
- [INTEGRATION_MAP.md](architecture/INTEGRATION_MAP.md) — proposed specification
- [ARCHITECTURE_DECISIONS.md](architecture/ARCHITECTURE_DECISIONS.md) — proposed specification

### API

- [PROJECT_ALL_ROUTES.md](api/PROJECT_ALL_ROUTES.md) — source baseline
- [MVP_ROUTES.md](api/MVP_ROUTES.md) — source baseline
- [API_CONTRACTS.md](api/API_CONTRACTS.md) — proposed specification

### Database

- [PROJECT_FULL_SCHEMA.md](database/PROJECT_FULL_SCHEMA.md) — source baseline
- [MVP_SCHEMA.md](database/MVP_SCHEMA.md) — source baseline

### Applications

- [WEB_SPECIFICATION.md](applications/WEB_SPECIFICATION.md) — proposed specification
- [ACCOUNT_SPECIFICATION.md](applications/ACCOUNT_SPECIFICATION.md) — proposed specification
- [PORTAL_SPECIFICATION.md](applications/PORTAL_SPECIFICATION.md) — proposed specification
- [PROVIDER_SPECIFICATION.md](applications/PROVIDER_SPECIFICATION.md) — proposed specification
- [ADMIN_SPECIFICATION.md](applications/ADMIN_SPECIFICATION.md) — proposed specification

### Design

- [DESIGN_SYSTEM.md](design/DESIGN_SYSTEM.md) — proposed specification
- [UI_UX_GUIDELINES.md](design/UI_UX_GUIDELINES.md) — proposed specification

### Security

- [AUTHENTICATION.md](security/AUTHENTICATION.md) — proposed specification
- [AUTHORIZATION.md](security/AUTHORIZATION.md) — proposed specification
- [SECURITY_PRIVACY.md](security/SECURITY_PRIVACY.md) — proposed specification

### Integrations

- [INTEROPERABILITY.md](integrations/INTEROPERABILITY.md) — proposed specification
- [AI_ARCHITECTURE.md](integrations/AI_ARCHITECTURE.md) — proposed specification

### Development

- [DEVELOPMENT_GUIDE.md](development/DEVELOPMENT_GUIDE.md) — source baseline
- [CODING_STANDARDS.md](development/CODING_STANDARDS.md) — proposed specification
- [CONFIGURATION.md](development/CONFIGURATION.md) — proposed specification
- [DEVELOPMENT_ROADMAP.md](development/DEVELOPMENT_ROADMAP.md) — proposed specification
- [TESTING_STRATEGY.md](development/TESTING_STRATEGY.md) — proposed specification
- [DEPLOYMENT_GUIDE.md](development/DEPLOYMENT_GUIDE.md) — proposed specification

### MVP

- [MVP_ACCEPTANCE_CRITERIA.md](mvp/MVP_ACCEPTANCE_CRITERIA.md) — proposed specification
- [MVP_DEMO_GUIDE.md](mvp/MVP_DEMO_GUIDE.md) — proposed specification
- [IMPLEMENTATION_STATUS.md](mvp/IMPLEMENTATION_STATUS.md) — proposed specification

- [AGENTS.md](AGENTS.md) — coding agent instructions

## Documentation revision and verification

This revision applies the approved [D01–D20 engineering baseline](architecture/ARCHITECTURE_DECISIONS.md) and reconciles guidelines without changing route paths, methods, features, schema definitions, module ownership or implementation scope. Historical evidence is not a current runtime result. The manifest records the input and output hashes and edited paths. No source archive, deployment or database was tested.

### Open reconciliation items (not changes)

| Topic               | Existing documentation issue                                                                                                                        | Handling                                                                                                                                                           |
| ------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Session persistence | MVP schema describes framework sessions and target alternatives; architecture and authentication guides describe proposed handoff/session strategy. | Centralized single-origin direction approved; preserve user_sessions/account_tokens and handoff contracts; physical mechanism blocked until source reconciliation. |
| Redis               | System Architecture describes cache/queue support; MVP Schema calls Redis optional.                                                                 | Database-first shared state approved where compatible; preserve Redis where required, inspect runtime dependencies.                                                |
| API contracts       | Operation rows contain candidate payloads and generic response placeholders.                                                                        | Reconcile exact operation contracts before implementation; do not infer additional CRUD.                                                                           |
| Runtime evidence    | Implementation Status references earlier archive checks.                                                                                            | Treat as historical reported evidence, not checks performed on this edition.                                                                                       |

## Reconciliation notes

- Protected route, scope, schema, application, contract and structure registries remain byte-for-byte unchanged. Development Guide now includes approved engineering refinements; prior link repairs retained.
- All new route contracts and page specifications are candidates; per-operation payload and page field approval remains required.
- Historical full archive is reference only; infrastructure removal is target, not an executed change.
- No dependency installation, runtime validation, legal/compliance review or source code change performed.

## Historical deployment summary — superseded

Canonical target origin `https://swastholink.vercel.app`: Web `/`, Account `/account`, Portal `/portal`, Provider `/provider`, Admin `/admin`, Laravel `/api/*` (including `/api/v1`); FastAPI is not browser-routed. Five Vercel projects, two Render services, external Neon PostgreSQL + pgvector, private R2. Native local development only in this archive. Production migration is blocked pending the origin security gate.

| Outstanding gate | Evidence required                                                                                                  |
| ---------------- | ------------------------------------------------------------------------------------------------------------------ |
| Mounted routes   | Existing page manifests and asset/redirect tests; no duplicated prefixes                                           |
| Sessions         | Actual user_sessions/framework compatibility and retained account_tokens/handoff contracts; cross-app login/logout |
| Origin security  | Direct-origin rejection, CSRF, cookie forwarding, fixed upstreams                                                  |
| Redis/queues     | Actual driver dependencies and jobs execute; no silent removal                                                     |
| Dependencies     | Resolved lockfiles and compatible runtimes; historical ranges not verified                                         |
| Hosting          | Account eligibility, free quotas, cold starts, database TLS/pool and storage access                                |
| AI               | Exact Gemini model/SDK/terms, labelled fallback and timeout tests                                                  |
| Release          | PostgreSQL, integration/E2E, recovery and performance evidence                                                     |

No new files, routes, features, modules, tables, migrations or deployment performed. $0 hosting is a conditional target, not a guarantee. This is planning approval only; if a gate requires changing a protected registry, obtain explicit approval first.

## v1.1 — approved F01–F12 final refinement

Approval: 2026-12-14. This edition refines engineering instructions only. The D01–D20 direction and canonical origin remain unchanged. The register below is the single tracking location for remaining implementation gates; references elsewhere are subordinate to it. Suggested responsible roles are not assigned personnel. Documentation refinement is complete; technical closure is not asserted. Protected registries stay unchanged; the original acceptance criteria and demo walkthrough are retained verbatim with supplementary verification guidance.

| ID  | Area                    | Suggested responsible role | Required evidence / closure condition                                                                                            | Status            |
| --- | ----------------------- | -------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | ----------------- |
| F01 | Authentication          | Backend / Account          | Compare session migrations, middleware, token digest and handoff consumers; prove one session authority and cross-app revoke.    | Open — not tested |
| F02 | Gateway mounts          | Frontend / gateway         | Compare registered page paths, build manifests, asset paths, redirects, API prefix and mount boundary tests.                     | Open — not tested |
| F03 | Origin security         | Gateway / backend          | Prove direct-origin denial, spoofed headers rejected, server-side caller authentication and independent resource authorization.  | Open — not tested |
| F04 | Database                | Backend / deployment       | Record actual PostgreSQL major, TLS verification, pool mode, connection budget, migration role and restore test.                 | Open — not tested |
| F05 | Shared runtime state    | Backend / deployment       | Inventory sessions/cache/locks/rate limits/jobs/scheduler; verify driver compatibility and job execution.                        | Open — not tested |
| F06 | Dependencies            | All service owners         | Record resolved manifests/locks, supported runtime and reproducible installs/builds.                                             | Open — not tested |
| F07 | Configuration           | All service owners         | Map every consumed variable to owner, phase, visibility and environment; test missing configuration and secret boundaries.       | Open — not tested |
| F08 | Contracts               | Backend / frontend         | Compare existing operation contracts to registered routes, requests, resources and SDK; test positive and negative cases.        | Open — not tested |
| F09 | AI                      | AI / backend               | Verify provider model ID, terms, SDK, limits, structured outputs and labelled fallback; test revocation.                         | Open — not tested |
| F10 | Hosting                 | Deployment                 | Verify actual account eligibility, quotas, cold starts, provider connectivity and local fallback.                                | Open — not tested |
| F11 | Acceptance/demo         | QA / demo                  | Trace existing AC IDs to routes, fixtures, commands, outcomes and hosted/local evidence; test restore.                           | Open — not tested |
| F12 | Documentation authority | Maintainer                 | Resolve exact conflicting passages through recorded approval; verify protected inventory and links; no runtime status promotion. | Open — not tested |

Closure requires source revision, exact affected path/operation, environment, actual command or observation, expected and actual result, evidence reference, reviewer and outcome. Use Open, Blocked, Not run, Failed or Passed only with appropriate evidence. A protected schema/route/feature conflict requires separate approval, not a workaround. No current runtime, provider or dependency verification was performed in v1.1.

## Approved MVP refinement (2026-12-14)

The protected business inventory is exactly 190 frontend page files (179 original + 11 approved R01–R10 additions), original 13 Laravel domains / 47 modules, 8 FastAPI features, 62 business-table definitions and 190 Laravel + 9 FastAPI business-operation baseline. Backend supporting operations may be retained when necessary; see [MVP routes](api/MVP_ROUTES.md). Dedicated demo endpoints, pages, Compose overlay and default demo accounts are excluded. Historical full-project inventories are reference only. This approved change supersedes conflicting earlier demo or blanket no-removal instructions for the explicitly reconciled files. Consult [actual verification](development/VERIFICATION_REPORT.md) for evidence; planned or scaffolded functionality is not complete.
