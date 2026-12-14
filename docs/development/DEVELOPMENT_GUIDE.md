# SwasthoLink — Master Development Guide

**Revision:** 2026-12-14 | **Scope:** Full product architecture and Connected & Interoperable Healthcare Hackathon MVP v2.1 | **Status:** Recommended engineering handbook, not a certification of implementation.

## 1. How to use this handbook

This is the implementation companion to [PROJECT_IDEA.md](../product/PROJECT_IDEA.md), [PROJECT_ALL_ROUTES.md](../api/PROJECT_ALL_ROUTES.md), [MVP_SCOPE.md](../product/MVP_SCOPE.md) and [MVP_ROUTES.md](../api/MVP_ROUTES.md). Read the idea, scope and route documents first. Use the MVP registry for the hackathon and the full registry as a future roadmap. Do not implement the entire future registry merely because a route is listed.

Sources inspected for this guide: the four Markdown documents above, plus root package manifest, workspace catalogue, Web manifest, Laravel Composer manifest, AI pyproject, environment templates and Compose configuration inside `swastholink-mvp-complete-structure.zip`. The archive is the working structural baseline for this guide, not a proven deployable release. No source changes, dependency installation, builds or runtime tests were performed. Version ranges below are archive declarations, not current package availability or verified compatible resolutions.

Use these implementation statuses consistently: **proposed**, **scaffolded**, **implemented**, **tested**, **demo-verified**, **deferred**. Never use file counts, syntax checks or successful ZIP extraction as evidence of working workflows.

## 2. Product and scope principles

SwasthoLink connects public healthcare discovery, a single identity, personal and family health, professional and institutional workspaces, consent-aware record exchange and assistive AI. Its full portfolio is Health, Professional, Structure, Provider, Care, Response, Access, Finance, Supply, Connect, Intelligence and Network. Response, Finance and Supply are deferred from the hackathon. No live emergency dispatch, payment, real prescribing, live hospital integration or autonomous diagnosis is promised.

The central demo is: discover → authenticate → connect → deny unauthorized access → grant limited consent → record an encounter → import a synthetic diagnostic bundle → view longitudinal projections → explain report → revoke access → inspect audit. Use synthetic data only. A connection is not a permission; a permission is not consent; a workspace role is not authority to read every patient record.

The MVP registry records 190 frontend page paths (179 original + 11 R01–R10 additions), 190 proposed Laravel operations and nine proposed AI operations. The consolidated full registry records 465 page paths, 726 proposed Laravel operations and 18 proposed AI operations. These are planning inventories from the companion documents, not runtime counts. P0 requires a working vertical slice, not every page or endpoint.

## 3. Architectural decisions

- Polyglot monorepo: five Next.js apps, five functional shared packages and two nested engineering config packages, Laravel modular monolith, private FastAPI service.
- Contract-first per use case, followed by implementation and contract verification. Do not generate imaginary clients for unregistered endpoints.
- Feature-based frontend organization inspired by modular React; App Router owns URLs/layouts, not business logic.
- Domain-oriented Laravel modules with progressive layering; avoid mandatory repositories, interfaces, DTOs and events for trivial operations.
- Vertical slices rather than building all 47 modules before any UI. Integrate and test each workflow before expanding.
- PostgreSQL is the authoritative relational store; database-backed shared state is preferred, Redis conditional where existing functionality requires it, never the authority for consent.
- Laravel owns identity, authorization, clinical records, audit and interoperability. AI is private and assistive; no browser-to-AI or browser-to-database calls.
- Default-deny protected routes; explicit public projection for discovery; no client-side security decisions as enforcement.
- No developer app, n8n, locale routes or i18n package. Framework-internal locale settings are not equivalent to a product localization feature; retain required defaults. Root infrastructure/ and scripts/ are excluded from the target; migrate references before deleting existing folders.

## 4. Repository topology

```text
swastholink/
├── apps/{web,account,portal,provider,admin}/
├── packages/
│   ├── ui/
│   ├── api-client/
│   ├── auth/
│   ├── permissions/
│   ├── contracts/
│   └── config/{typescript-config,eslint-config}/
├── services/{api,ai}/
├── docs/
├── tests/
├── .github/
├── compose.yaml
├── package.json
├── pnpm-workspace.yaml
├── pnpm-lock.yaml
├── turbo.json
└── README.md
```

Six top-level package directories, seven actual workspace packages; config is grouping only. Supporting Postgres, Redis, queue worker, scheduler and migration jobs are not additional product services. Keep service Dockerfiles with owners and shared Compose at root. No cross-app imports. Preserve unrelated implemented source and route history; remove obsolete code only after consumers and tests have been reconciled.

## 5. Technology stack and version policy

| Area                  | Recommended stack                                                  | Existing declaration / decision                                                           |
| --------------------- | ------------------------------------------------------------------ | ----------------------------------------------------------------------------------------- |
| JavaScript runtime    | Node.js                                                            | root >=24 <27; choose a supported version satisfying resolved dependencies                |
| Workspace             | pnpm, Turborepo                                                    | pnpm 10.12.1; Turbo ^2.11.14                                                              |
| Frontend              | Next.js App Router, React, TypeScript                              | Next ^16.4.0, React ^19, TS ^5.8.0 in catalogue                                           |
| UI                    | Tailwind CSS, accessible React primitives, Lucide                  | Tailwind ^4; inspect actual UI manifest before adding libraries                           |
| HTTP                  | native fetch, typed wrappers                                       | no Axios required                                                                         |
| Server state          | Server Components / TanStack Query when needed                     | TanStack Query optional proposal; add only with actual use                                |
| Forms                 | native forms or React Hook Form + Zod                              | optional recommendations; verify existing dependencies                                    |
| Client state          | local React state; scoped store only for genuinely shared UI state | no global store for clinical data                                                         |
| Backend               | Laravel, PHP, Composer, Eloquent                                   | framework ^13.17, PHP ^8.3 declared; resolve actual minimum across lockfile and dev tools |
| Data                  | PostgreSQL 16, Redis 7                                             | Compose images postgres:16, redis:7-alpine                                                |
| AI                    | Python, FastAPI, Uvicorn, Pydantic 2, HTTPX                        | Python >=3.14,<3.15, FastAPI >=0.115,<1; inspect wheel compatibility                      |
| AI package management | uv                                                                 | pyproject exists; verify/generate uv.lock before reproducible release                     |
| Interoperability      | limited FHIR R4 mapping                                            | Patient, Observation, DiagnosticReport, Bundle                                            |
| Frontend tests        | Vitest, Testing Library, MSW                                       | catalogue contains these; Playwright proposed for E2E                                     |
| Backend tests         | PHPUnit via Laravel tests, Pint                                    | Composer declares PHPUnit ^12.5.12 and Pint ^1.27                                         |
| AI tests              | pytest, Ruff, mypy                                                 | pyproject dev extras                                                                      |
| Deployment            | Docker Compose for local/demo; CI via GitHub Actions               | present, runtime unverified                                                               |
| Documentation         | Markdown, OpenAPI, ADRs                                            | contracts aligned to actual routes                                                        |

Do not blindly upgrade to latest. Verify registry availability, runtime compatibility, platform wheels and locked versions using package managers; resolve inconsistencies (including PHP minimum vs framework/test dependencies) before coding. Pin resolved lockfiles and CI images; do not bypass platform checks. Choose native PostgreSQL for integration tests; SQLite is not proof of PostgreSQL behavior. Existing Supabase-related environment variables do not establish an approved or functioning authentication integration. Choose one authoritative authentication mechanism before implementing sessions; approved MVP direction is centralized Laravel opaque sessions on the canonical single origin, with physical storage and existing handoff compatibility gated by ADR-011. Avoid adding a second identity provider unless explicitly selected.

## 6. Development order and gates

| Phase                         | Work                                                                                   | Exit gate                                                         |
| ----------------------------- | -------------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| 00 Baseline                   | inventory archive, manifests, routes, duplicate configs, disabled modules; record ADRs | clean reproducible dependency resolution and baseline report      |
| 01 Foundation                 | workspace links, exports, shared UI tokens, API transport, contracts, env, DB and CI   | all apps compile or blockers recorded; health checks work         |
| 02 Identity & trust           | users, participants, memberships, workspaces, sessions, authorization, audit           | login/logout and wrong-role/wrong-workspace denial tested         |
| 03 Discovery                  | public catalogue, search filters, sort, pagination, profile links                      | six categories and public-only responses, no protected leakage    |
| 04 Connections & consent      | requests, acceptance, revocation, scoped grants                                        | accepted connection still denied until consent; revoke denies     |
| 05 Clinical & personal health | encounter, observation, notes, authorized projections                                  | same persisted data appears in Profile, Timeline, Graph, Passport |
| 06 Interoperability           | synthetic system, mapping, validation, exchange, deduplication                         | valid import, invalid/duplicate handling and provenance tested    |
| 07 AI                         | report explanation, internal auth, source attribution, safety                          | model/demo status visible, unauthorized context never forwarded   |
| 08 Admin & UX                 | verification, audit, responsive UI, errors, loading, navigation                        | complete demo across five apps, negative paths included           |
| 09 Stabilize                  | integration/E2E, fresh seed, build, smoke, secret scan, rehearsal                      | P0 acceptance checklist passed or exceptions documented           |
| 10 Extend                     | P1 appointments, family, orders; P2 full portfolio                                     | approved scope/route/contract changes; no regression              |

Work on one vertical slice at a time. Within each: acceptance criteria → route/contract → migration → policy/query/service → controller/resource → tests → shared client → feature UI → browser E2E → docs/status. A failing security or data-integrity gate blocks feature promotion. Suggested team lanes: backend/data, frontend/design, AI/interoperability, integration/testing; assign owners for every contract and migration. Merge small reviewable changes, not competing full-repo rewrites.

## 7. Frontend architecture

```text
apps/<app>/src/
├── app/                 # routes, layouts, loading/error/not-found
├── features/<feature>/
│   ├── api/             # query options, mutation integration; optional
│   ├── components/
│   ├── hooks/
│   ├── schemas/         # form-specific validation
│   ├── types/           # local view types only
│   ├── utils/           # pure transforms
│   ├── services/        # optional multi-step orchestration
│   ├── stores/          # optional client UI state
│   ├── constants.ts
│   └── index.ts         # selective public exports
├── components/          # app-wide shells
├── hooks/
├── lib/
├── config/
├── providers/
├── types/
├── styles/
└── proxy.ts             # only if compatible/needed for routing checks
```

Do not create empty layers by default. Prefer server rendering for public profiles and authorized server reads; client components only for interaction. Avoid passing sensitive credentials to client props or public env. Keep sensitive pages and API responses out of shared caches; use explicit no-store behavior where needed. Route-level guards improve UX but never replace Laravel policies. Use route groups for layouts without changing URLs. Keep canonical route paths from the registries; no locale prefixes. Do not introduce Next.js API route handlers duplicating Laravel; use narrowly scoped server adapters/BFF only where needed for secure session handling.

| App      | Feature priorities                                                                                           | Ownership                                         |
| -------- | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------- |
| Web      | home, discovery, six catalogue categories, profiles                                                          | public-only data; login handoff                   |
| Account  | authentication, registration, identity, onboarding, participation, security                                  | single identity and session UI                    |
| Portal   | health profile/timeline/graph/passport, connections, consent, sharing, documents, intelligence               | patient and delegated access                      |
| Provider | workspace, patient connections, encounters, notes, observations, diagnostics, interoperability, intelligence | scoped clinical workflow                          |
| Admin    | verification, governance, users, organizations, audit, integration monitoring                                | platform authority; no default blanket PHI access |

Use the 90 proposed frontend feature boundaries from MVP_SCOPE, but implement only what the P0 flows require. Page-specific components stay local; reusable UI primitives go to UI package. Keep approved homepage Premium B visual direction (deep forest #073C37, teal #087E70, mint #B7EBD2); other concepts remain pending approval. For each visual design provide inline preview plus editable SVG and high-resolution PNG; obtain approval before advancing. Ensure keyboard access, focus indication, readable contrast, labels, screen-reader status, responsive layout, touch targets, meaningful empty/error states. Aim for WCAG 2.2 AA; do not claim compliance without audit. No fake ratings, provider availability, verification or counts in live screens. Label synthetic content.

## 8. Shared package architecture

| Package           | Owns                                                 | Must not own                                     |
| ----------------- | ---------------------------------------------------- | ------------------------------------------------ |
| ui                | primitives, tokens, styles, generic layouts          | app-specific clinical features, network requests |
| contracts         | wire schemas, types, OpenAPI                         | runtime transport, database models               |
| api-client        | transport, endpoint wrappers, errors, serialization  | React state, authorization decisions             |
| auth              | session helpers, redirects, server/client boundaries | independent identity authority                   |
| permissions       | capability checks and UI gates                       | record access enforcement                        |
| typescript-config | base, Next.js and library tsconfigs                  | runtime settings                                 |
| eslint-config     | shared flat lint configs                             | business code                                    |

Dependency direction: apps → functional packages; auth → api-client/contracts; api-client → contracts; permissions → contracts; contracts independent at runtime. UI may consume engineering config at development time. No cycles or app imports. Source-consumed packages need explicit exports, compatible TypeScript/Next transpilation and separate server-only entry points; verify builds. Export only stable public APIs, no wildcard private imports. Use `workspace:*` for local dependencies and workspace catalogue for shared external versions. Root workspace globs: `apps/*`, `packages/*`, `packages/config/*`.

```text
packages/api-client/src/
├── client.ts
├── config.ts
├── transport/{fetch,headers,response}.ts
├── endpoints/<domain>/<module>.ts
├── utils/query-params.ts
├── errors/api-error.ts
├── browser/index.ts
├── server/index.ts
└── index.ts
```

Add helpers for filters/sorting/pagination only when shared serialization needs them. Endpoint wrappers use validated contract types; feature API integrates query keys/cache invalidation and app-specific transformations. Do not duplicate HTTP calls in both. Validate base origin, request path and credentials; use request-scoped server credentials, abort/timeouts, safe content type and normalized errors. Never forward cookies/tokens to arbitrary origins. Retry only appropriate safe operations with bounded backoff; writes need explicit idempotency. Redact response bodies in errors. Avoid automatic refresh loops. Separate browser and server imports to prevent bundling secrets. Contracts should have one canonical wire schema per shape, generated types or inferred runtime types without redundant manual definitions. Validate untrusted input and responses at boundaries; schema mismatch is a typed failure, not a cast.

## 9. Laravel modular monolith

```text
services/api/app/Modules/<Domain>/<Module>/
├── Controllers/
├── Requests/
├── Resources/
├── Policies/
├── Services/
├── Models/       # only module-owned models
├── Queries/      # scoped retrieval, filters/sorts
└── Actions/, DTOs/, Jobs/, Events/, Enums/  # only when justified
```

Controller: resolve authenticated context, authorize, call service/query, return resource. Request: validate allowlisted input; policy: authorize actor/tenant/object/purpose/consent. Service: transaction and domain invariants. Query: scope before filter/sort/paginate. Resource: explicit output allowlist, never serialize whole clinical models. Jobs: idempotent processing, recheck authorization when acting for a user, bounded retries and failed-job visibility. Events: after-commit side effects; do not dispatch before persistence. Cross-module operations use explicit service interfaces or narrow public methods where needed, not circular dependencies. Keep migrations in canonical Laravel database/migrations unless explicitly configured otherwise. No extra backend microservices for individual domains.

### MVP module inventory (47 boundaries)

| Domain               | Modules                                                                                                                                                |
| -------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Platform             | Identity, Authentication, Authorization, Organizations, Memberships, Workspaces, Verification, Audit                                                   |
| HealthcareNetwork    | Patients, PatientRelationships, PatientConnections, Professionals, ProfessionalCredentials, HealthcareOrganizations, HealthcareFacilities, Specialties |
| PersonalHealth       | HealthProfiles, HealthTimeline, HealthGraph, HealthPassport, FamilyHealth                                                                              |
| Clinical             | PatientRecords, Encounters, ClinicalNotes, Diagnoses, Allergies, Observations                                                                          |
| CareDelivery         | Appointments, Scheduling, Consultations                                                                                                                |
| Diagnostics          | TestCatalog, DiagnosticOrders, DiagnosticResults                                                                                                       |
| MedicationManagement | Prescriptions                                                                                                                                          |
| HealthcareAccess     | ServiceCatalog, HealthcarePackages, Discovery                                                                                                          |
| Interoperability     | ExternalSystems, ConnectionManagement, DataExchange, DataTransformation, Synchronization                                                               |
| Intelligence         | Assistance                                                                                                                                             |
| Privacy              | ConsentManagement, RecordSharing                                                                                                                       |
| Analytics            | Dashboards                                                                                                                                             |
| SharedServices       | DocumentManagement                                                                                                                                     |

Full-project extensions add HealthcareOperations, MedicalResponse, Finance, SupplyChain, Governance and ContentManagement (19 domains total). Implement only after approved product scope, migration, contracts and policies. Do not force a public endpoint for every internal module.

## 10. API design, routes and filtering

Use `/api/v1` for business APIs per route registry; existing health endpoints may differ. Confirm actual `php artisan route:list` output and classify source-declared vs registered vs tested. Use GET for read, POST for create or explicit transitions, PATCH for partial updates; PUT/DELETE only with approved semantics. Clinical records should have auditable amendments or archive lifecycle rather than unrestricted destructive deletion. Return 201 for created resources, 202 for accepted async work, 204 only without a body, 400 malformed request, 401 unauthenticated, 403 denied, 404 missing or concealed scoped object, 409 conflict, 422 validation, 429 rate limit, 503 unavailable dependency. Choose and document consistent error envelope with safe code/message, field errors and correlation ID; never echo stack traces or PHI. Keep framework error behavior consistent with contracts.

Illustrative proposed discovery request (not a claim of a registered endpoint): `GET /api/v1/discovery?category=professionals&specialty=cardiology&sort=name&page=1`. Validate allowed category, search length, filter keys, sort keys, direction and page size server-side; cap page size (proposed 50) and use stable tie-breaker ID. Use parameterized queries, not user-controlled SQL identifiers. Apply authorization and public visibility first, then filters/sort/pagination. For cursor pagination require stable ordering and opaque cursor; choose one model per endpoint. Return pagination metadata consistently. Local filters apply only to already authorized loaded data, not all database records. Keep query state in URL where appropriate for public discovery, never expose sensitive clinical query contents in shareable URLs or analytics. Debounce client search and cancel stale requests; avoid fetching all records for a single page. Feature services are optional orchestration, not required for filters/sorting. API-client uses endpoints and utils, Laravel uses Queries and optional Filters.

For mutations: validate lifecycle transition, lock or use optimistic version checks where concurrency matters, commit audit and state atomically as appropriate, use unique idempotency key scoped to caller and operation for retries. Replayed key with different payload must conflict. Webhooks require signature/service identity, replay protection, payload limits and durable event deduplication. Do not invent routes beyond approved registry changes.

## 11. Data model, database and migrations

Minimum entities: users/identities, patients, professionals, organizations, facilities, memberships, workspaces, role/capability grants, connections, consent grants, encounters, clinical notes, observations, diagnostic results, external systems, system connections, exchanges, source mappings, sharing tokens, documents, audit events. These are proposed logical entities, not verified table names. Use stable opaque identifiers, foreign keys, unique constraints, UTC timestamps and explicit lifecycle states. Preserve event time, recorded time, source and provenance separately. Store clinical units and codes explicitly; do not infer unit conversions without known semantics. Distinguish platform organization identity from healthcare profile via linked identifiers. Health projections derive from authorized source records, not competing copies of truth.

Migration order: identity → organization/workspace → membership/participants → catalogue → connections/consent → encounters/observations/results → exchange/provenance → sharing/audit → optional features. Add indexes for scoped patient/workspace reads, foreign keys, chronology, unique source keys and search patterns. Review query plans with representative synthetic data; avoid N+1 by eager-loading explicit relationships. Use transactions and constraints for invariant enforcement. Do not rely on client uniqueness checks. Seed deterministic fictional IDs and demo accounts, explicit roles, consent states and external system fixtures. Protect seed/reset commands against production execution. Prefer forward-compatible migrations; test clean install and upgrade, backup/restore before destructive migrations. Never run migrate:fresh against real or shared data.

## 12. Identity, sessions, authorization and consent

ADR-011 selects centralized Laravel authority, Account login and host-only secure session on app.swastholink.workers.dev; reconcile actual session storage and preserve existing handoff behavior before implementation. If using redirect handoff, allowlist exact destination origins, use short-lived single-use state-bound exchange codes, never bearer tokens in URLs. Rotate session on login and privilege change, expire and revoke on logout, use HttpOnly/Secure production cookies, appropriate SameSite and CSRF protection for cookie-authenticated mutations. Explicit CORS allowlist; no wildcard credentialed origins. Rate-limit login and recovery; avoid account enumeration. Verify actual framework middleware/config and tests. Do not invent a working Supabase or Sanctum integration without configuring it and verifying package compatibility.

Access evaluation: authenticate → resolve active participation/workspace → check membership and capability → scope object → check applicable consent/purpose/resource/time → authorize → audit. Deny missing/expired/revoked grants and cross-workspace access. Admin is not blanket clinical access. Consent records carry grantor, subject, recipient, scope, purpose, status, validity, revocation and source. Family/delegated authority must be explicit. Connection acceptance does not create consent. Revocation denies subsequent access, including share links and queued reads; previously exported copies cannot be recalled automatically. Share tokens random, hashed at rest, expiring and scoped; avoid logging them, prevent leakage through referrers and caching. Recheck access when issuing and consuming links. Audit allowed and denied sensitive operations with actor, action, target ID, time, outcome and correlation ID, without clinical payloads or secrets.

## 13. Interoperability implementation

P0 is a constrained synthetic FHIR R4 exchange, not full conformance. Use a registered simulated external system with narrowly scoped credential; no arbitrary user-supplied URL fetches or real hospital secrets. Accept bounded JSON Bundle; check resourceType, supported types, required fields and references for the selected profile; reject ambiguous patient mapping and unsupported semantics. Map Patient, Observation, DiagnosticReport and Bundle into canonical records using deterministic rules. Retain source system ID, resource identifier/version, exchange ID, mapping version, event time and import time. Define duplicate identity and conflict behavior; never overwrite clinician records silently. Use transaction for import, explicit failed state and sanitized error outcome. Test malformed input, unsupported resource, unknown patient, duplicate, conflicting data, revoked connection and unauthorized system. Show import outcome in Provider/Admin and new authorized result in Portal. Document supported field subset; no claim of certified interoperability, terminology validation, HL7 v2 or DICOM support. Future integrations use vetted adapters and isolated credentials with egress restrictions and tenant scoping.

## 14. FastAPI AI development

```text
services/ai/app/
├── api/
├── core/
├── features/{assistant,clinical_intelligence,documents,extraction,summarization,retrieval,safety,evaluation}/
├── integrations/
├── llm/
├── schemas/
├── shared/
└── main.py
```

Feature files: router.py, schemas.py, service.py, prompts.py and **init**.py where needed. Keep provider adapters separate from feature logic. Laravel selects authorized minimal context and calls private service using internal authentication. AI validates caller, schema, limits and correlation ID; never grants clinical access. Use timeouts, bounded concurrency, structured output validation, safe failure and explicit model/demo status. Do not send real patient data to model services in hackathon. Treat retrieved documents and prompts as untrusted content; no instruction override, secret disclosure or tool execution based on record text. Source references must correspond to authorized input; missing evidence is uncertainty, not invention. Clinical review required; no autonomous diagnosis/prescribing. Use deterministic labelled synthetic response if model unavailable. Evaluate source grounding, omissions, misleading claims, injection resistance, unavailable provider and unauthorized request rejection. Keep evaluation fixtures fictional. No direct AI clinical writes. Full-project AI expands only after approved evaluation and privacy requirements; follow the 17-feature target registry, not a promise of deployment.

## 15. Local development and environment setup

Commands below are proposed runbook using actual root scripts and Compose service names; they have not been executed in this guide. Use a clean working copy, inspect lockfiles, Dockerfiles and templates first. Choose compatible Node/PHP/Python versions from resolved dependencies. On Windows use WSL2 or compatible shell/Docker Desktop; do not mix host localhost and container service DNS. Use separate development/test databases.

```bash
# Root: inspect versions and validate config before launching
node --version
pnpm --version
php --version
composer --version
python --version
uv --version
docker compose version
pnpm install --frozen-lockfile
composer --working-dir=services/api install
uv sync --project services/ai --extra dev --locked
```

If lockfile missing/out-of-sync, intentionally resolve and review changes in a dedicated branch, then commit new locks. Do not silently drop --frozen-lockfile/--locked in CI. Copy environment templates locally (do not overwrite existing secrets). Root Compose requires POSTGRES_PASSWORD and APP_KEY; generate a fresh Laravel key with `php artisan key:generate --show` from services/api after dependencies are installed. Set explicit AI service token if AI enabled, and probe token if the implementation requires it. Inspect health endpoints and service auth before exposing ports. Example names from archive: API_INTERNAL_URL, NEXT_PUBLIC_API_URL, NEXT_PUBLIC_WEB_URL, NEXT_PUBLIC_ACCOUNT_URL, NEXT_PUBLIC_PORTAL_URL, NEXT_PUBLIC_PROVIDER_URL, NEXT_PUBLIC_ADMIN_URL, NEXT_PUBLIC_APP_URL, APP_ENV, APP_DEBUG, DB_CONNECTION, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD, REDIS_HOST, AI_SERVICE_URL, AI_SERVICE_TOKEN, AI_ENABLED, AI_HEALTH_PROBE_TOKEN, ALLOW_ISOLATED_TESTS, CORS_ALLOWED_ORIGINS. Never put secrets in NEXT_PUBLIC variables. Next public env may be embedded at build time; verify Docker build args and runtime behavior.

| Surface    |               Host local port | Container service |
| ---------- | ----------------------------: | ----------------- |
| Web        |                          3000 | web               |
| Account    |                          3001 | account           |
| Portal     |                          3002 | portal            |
| Provider   |                          3003 | provider          |
| Admin      |                          3004 | admin             |
| Laravel    |                          8000 | api               |
| FastAPI    |                 8001 internal | ai                |
| PostgreSQL | not published in base Compose | postgres:5432     |
| Redis      | not published in base Compose | redis:6379        |

```bash
# Compose route: configure root .env first
# Output of config may contain secrets; don't paste or commit it.
docker compose config --quiet
docker compose build
docker compose up -d
docker compose ps
docker compose exec api php artisan route:list --path=api
docker compose exec api php artisan migrate:status
curl --fail http://localhost:8000/api/health
```

Compose includes migrate job before API and internal AI health probe `/v1/health`. Check logs for failed migration/build; do not assume all containers ready just because compose up returned. For host-native development, configure an accessible dedicated Postgres/Redis (base Compose doesn't publish them), configure each app's local env, run Laravel `composer dev` inside services/api, and AI `uv run --project services/ai uvicorn app.main:app --app-dir services/ai --host 127.0.0.1 --port 8001` from root if entrypoint matches. Run `pnpm dev` from root for frontend apps. Use `ALLOW_ISOLATED_TESTS=true` only in a disposable local test stack. Dedicated demo discovery is removed; the approved discovery contract remains unimplemented. Do not expose debug or test features publicly. Verify real authentication and use explicit isolated fixtures; normal seeding creates roles, not example users.

## 16. Testing strategy and acceptance matrix

| Layer            | Minimum tests                                                                           |
| ---------------- | --------------------------------------------------------------------------------------- |
| Contracts        | malformed payload, missing required fields, invalid enum, normalized errors             |
| API client       | URL/query encoding, timeout, abort, HTTP errors, invalid response, credential isolation |
| Auth/permissions | expired session, wrong workspace, missing capability, unsafe redirect                   |
| Laravel          | request validation, object access, consent, transactions, dedup, audit, scoped queries  |
| AI               | internal auth, schema, grounded output, failure, injection resistance                   |
| UI               | accessible form, filters, pending/error/empty, correct route and visibility             |
| E2E              | complete synthetic multi-role journey, denied then granted then revoked access          |
| Deployment       | clean migration, lockfile install, all apps build, health, restore/reset rehearsal      |

Use MSW for isolated frontend tests, not proof of integration. Integration tests use real Laravel/DB and synthetic fixtures; AI model calls mocked or deterministic for CI with separate explicitly labelled live integration test if enabled. Use Playwright or equivalent for real browser journey; record browser/version and avoid screenshots/logs containing credentials. Test concurrency on grants and duplicate imports. Verify filtering does not leak hidden counts or fields. Test unauthenticated, other patient, wrong tenant, expired consent, revoked link, invalid payload and service timeout. Include accessible keyboard and mobile layout checks.

```bash
# Root scripts observed in archive; verify task coverage per package
pnpm lint
pnpm typecheck
pnpm test
pnpm contracts:check
pnpm test:api
pnpm test:ai
pnpm build
# optional additional checks once configured
uv run --project services/ai --extra dev ruff check services/ai
composer --working-dir=services/api validate
```

Turbo may skip packages with missing scripts; explicitly check all five Next builds and each functional package. Run backend tests against isolated test DB; never use production credentials. Add CI coverage for actual route registration vs OpenAPI method/path, client/schema compatibility and cross-app imports. Record commands, environment, date, result and blocker. No test pass claims without logs.

## 17. Coding standards and developer workflow

TypeScript strict; avoid any, unsafe casts and non-null assertions at trust boundaries. Use kebab-case files, PascalCase React components, camelCase functions; PHP PSR-4/PascalCase class filenames and Pint; Python snake_case modules and Ruff. Keep functions focused, meaningful errors, explicit async cancellation. Prefer pure helpers; do not generalize before real duplication. No TODO-only code advertised as implemented. No dead exports, duplicate clients, mock credentials, hardcoded production URLs, hidden fallback auth or swallowed errors. Keep DTO/wire schemas separate from database entities and UI view types. Use comments for invariants and non-obvious decisions, not repeating code. Commit small coherent slices, use conventional commit style if team agrees, branch by feature/fix, review migration and security implications. Do not commit node_modules, vendor, .venv, build artifacts, secrets or actual health records.

PR template: scope/decision ID; changed routes and contracts; data/migration impact; access/consent impact; screenshots for UI; commands/results; known limitations; rollback; docs/status changes. Require peer review for security-sensitive changes. AI-assisted coding: read scope and owning files; plan minimally; preserve existing source; edit only requested slice; inspect diff; test; report exact limitations. Never overwrite entire repo to fix one module. Do not treat generated metadata as a working endpoint.

## 18. CI, release, observability and security

CI stages: frozen dependency install → lint/typecheck → contract checks → backend/AI tests → build five apps → integration/E2E → archive artifact and manifest. Cache by lockfile; keep secrets out of fork PRs. Pin reviewed CI actions and container images for release. Use separate env for local/test/demo/production. Deploy migrations in controlled job, verify backward compatibility and health, roll back application images if needed; database rollback requires tested restore/forward migration strategy. Public TLS and exact origin configuration required for external demo; keep AI and DB private. Restrict exposed ports; no real data on demo hosting. For production, add formal threat model, legal/privacy review, retention and incident procedures, independent security assessment and clinical safety validation. No compliance or certification claim in this handbook.

Use structured logs with request/correlation ID, service, latency, status and sanitized error code. Never log auth headers, cookies, share tokens, prompt text containing health data or clinical payloads. Metrics: availability, latency, error rate, queue depth, failed exchange count, AI timeout and denied-access aggregate. Health checks separate liveness from dependency readiness where implemented. Apply rate limits, request/body/file limits, file content inspection, private storage and signed authorized downloads. Store secrets in environment/secret manager, rotate and restrict access. Use least privilege database/service accounts, backups and restore drills. Review dependency vulnerabilities and container scanning. Protect outbound connectors against SSRF with allowed endpoints, DNS/IP checks and egress policy. No arbitrary remote URLs. Treat patient-generated documents as untrusted.

## 19. Hackathon demo and Definition of Done

Prepare synthetic patient, provider and admin accounts, catalogue examples for all six categories, one connection request, known consent scope, one encounter and a deterministic external diagnostic bundle. Rehearse clean seed and reset, then demo: public search → Account login → Portal request → Provider accept → denied record read → patient grant → authorized encounter → synthetic FHIR import → Profile/Timeline/Graph/Passport → AI explanation → revoke → deny → Admin audit. Show failure behavior as evidence of trust model. Do not present placeholder screens, seeded output or simulated exchange as live external integration.

Release gate checklist:

- [ ] Reconciled dependency versions, lockfiles and workspace exports.
- [ ] Five frontend apps build; Laravel and private AI start; supporting services healthy.
- [ ] Clean migration and deterministic synthetic seed documented.
- [ ] P0 routes registered, contract-validated and consumed by UI; deferred routes labelled.
- [ ] Sessions, workspace boundaries, object policies and consent tested including denial/revocation.
- [ ] Discovery six categories, allowlisted filtering/sorting/pagination tested.
- [ ] Clinical record projections and provenance consistent.
- [ ] Synthetic FHIR import, duplicate and malformed input tests pass.
- [ ] AI outputs grounded, labelled, private and safe on failure.
- [ ] No secrets/real health data; sanitized logs; demo reset rehearsed.
- [ ] Full demo and negative cases pass end-to-end; evidence stored.

Do not label the MVP complete before these gates are satisfied. If time is limited, cut P1/P2 scope rather than weakening authorization or presenting unimplemented endpoints as working.

## 20. Full-project expansion order

After MVP verification, expand identity and institutional governance, clinical/diagnostic workflows, appointments and family access, advanced interoperability, operations, intelligence evaluation, analytics, then independently approved Response/Finance/Supply capabilities. Each domain requires its own product acceptance criteria, role/resource matrix, contract revision, migrations, integration tests and privacy/safety assessment. Preserve all full-project route inventory as planning input; do not register hundreds of generic CRUD endpoints indiscriminately. New services require an ADR proving independent scaling, operational or isolation need. Maintain existing five apps and package boundaries unless a deliberate topology change is approved.

## 21. Documentation and evidence maintenance

Place this guide with the four companion Markdown files in docs/. Maintain ADRs for physical session compatibility, API envelope, data identifiers, consent, FHIR subset, exact AI model and deployment evidence. Keep a route/operation status inventory (owner, priority, source path, method, contract, policy, test, evidence), migration log, seed instructions, test report, demo limitations and change history. For design approvals keep concept ID/version, preview SVG/PNG and explicit approval state. Resolve disagreements between old scaffold and newer documentation explicitly; do not silently reintroduce excluded apps/folders. For implementation changes update scope, route registry, contracts and tests together.

## 22. Reference starting points (not independently browsed for this guide)

Official documentation to consult during implementation: https://nextjs.org/docs ; https://react.dev/ ; https://pnpm.io/workspaces ; https://turborepo.com/docs ; https://laravel.com/docs ; https://fastapi.tiangolo.com/ ; https://docs.astral.sh/uv/ ; https://www.postgresql.org/docs/ ; https://hl7.org/fhir/R4/ ; https://spec.openapis.org/ ; https://owasp.org/www-project-application-security-verification-standard/ ; https://www.w3.org/TR/WCAG22/ . Check version-specific requirements before installing or implementing. These are reference destinations, not claims of current version verification.

## 23. Known blockers and decisions requiring verification

Current archive has a structural foundation and selected rewritten packages; prior documents report disabled/reserved business routes, fail-closed authentication, synthetic discovery and unverified live clinical/FHIR/AI integration. Full dependency installation, actual route registration, production builds and runtime tests are not verified here. Existing Compose infrastructure and framework locale defaults may differ from target cleanup policy; reconcile references first. Versions in section 5 may be unavailable or incompatible, and AI lockfile status needs inspection. Authentication transport, wire error envelope, exact database schema, model provider, deployment environment and production compliance are recommendations or unresolved decisions, not established implementation. No code or ZIP was changed by this guide.

## Approved D01–D20 implementation baseline (2026-12-14)

The [decision register](../architecture/ARCHITECTURE_DECISIONS.md) indexes all twenty approved engineering categories. Earlier archive declarations in section 5 are historical inputs, not verified dependency versions. Retain Node LTS/pnpm/Turbo, Next App Router/React/TS/Tailwind, existing shadcn/Radix/Lucide, optional RHF/Zod/TanStack Query as needed, native fetch, Laravel/Eloquent/FormRequest, FastAPI/Pydantic/HTTPX/uv, PostgreSQL, conditional Redis, Docker Compose, GitHub Actions. Verify and lock exact versions; no unnecessary upgrades. Existing five apps and six package directories (seven workspace packages) remain; no cross-app imports, cycles, secret-bearing browser exports, developer/n8n/i18n/locale additions. Existing module and file trees are preserved. Progressive native layers only; no mandatory repositories or empty scaffolds.

Frontend: preserve canonical routes; app mount compatibility is an acceptance gate, not authorization to rename routes. Server-validated protected pages and explicit no-store, request-bound workspace context, UI permission hints only. Backend: Policies and scoped queries before filters, Resources allowlist fields, independent consent; Laravel owns persistence, identity and business invariants. Preserve existing REST methods, paths, request/response fields and API envelopes; candidate standardized errors/pagination/idempotency apply only where compatible. Do not invent OpenAPI operations. See [System architecture](../architecture/SYSTEM_ARCHITECTURE.md), [Authentication](../security/AUTHENTICATION.md), [Configuration](CONFIGURATION.md), [Deployment](DEPLOYMENT_GUIDE.md), [Testing](TESTING_STRATEGY.md).

Storage: private Supabase object storage via Laravel; local private adapter; validated PDF/JPEG/PNG, candidate 10 MiB and signed access 60s only if existing contract permits. Opaque keys, no public bucket; immediate revocation requires mediated access. Interoperability: existing limited FHIR R4, validated mapping, provenance and duplicate prevention, synthetic data only. AI: protected FastAPI, Gemini candidate and labelled deterministic fallback; no autonomous writes. Preserve all current feature scope. Design: existing light/dark and Homepage Premium B, Search A still pending, responsive/accessibility WCAG 2.2 AA target. No actual implementation or compliance certification.

## v1.1 F06/F07/F08 — source reconciliation procedure

Historical technology ranges above are retained as archive evidence, not recommended upgrades or resolved versions. Inspect actual root/app manifests, pnpm lock, Composer manifest/lock, Python pyproject/uv lock, Docker images and CI runtime declarations. For each runtime record declared constraint, resolved version, actual executable version, compatibility finding and install/build output; use frozen/locked installs and do not bypass platform checks. Missing locks or incompatible requirements block release until intentionally reconciled. No new exact versions are established in this edition.

Map every environment variable from actual consumers and templates to owner, build/runtime phase, public/private visibility, environment, requiredness and validation. Do not create or rename env keys purely to match prose. Compare SDK endpoints and payloads with existing API_CONTRACTS, MVP_ROUTES, actual route registration, validation, Policies, Resources and frontend consumers. Record operation ID/method/path, input/output/error contract, scope, implementation evidence and discrepancy. Preserve all contract rows; proposed placeholders remain unverified, not permission to invent routes or payloads. Obtain approval for any protected contract change. See the README F01–F12 gate register.
