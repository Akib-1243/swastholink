# SwasthoLink — Connected & Interoperable Healthcare Hackathon MVP

**Baseline:** Connected Healthcare MVP v2.1; consolidated scope revision 2026-12-13  
**Status:** Recommended implementation scope; structural foundation exists, full functionality is not verified.  
**Companion:** [PROJECT_IDEA.md](PROJECT_IDEA.md)

## 1. Objective

Build a convincing, synthetic-data demonstration of healthcare continuity: discover a provider, connect with that provider, grant limited record access, view longitudinal health information, import a diagnostic result from a simulated external system, and obtain a source-aware AI explanation or summary. Demonstrate the difference between a connection, permission and consent. Prioritize a working vertical slice over hundreds of placeholder pages.

## 2. Scope and priorities

P0 = required for the recommended demo; P1 = supporting capability if the P0 slice is stable; P2 = reserved/deferred for later implementation. Priorities are planning recommendations, not proof of delivery.

| Capability                             | Priority                 | Minimum demonstration                                                                  |
| -------------------------------------- | ------------------------ | -------------------------------------------------------------------------------------- |
| Identity and workspace access          | P0                       | Synthetic patient/provider/admin accounts, validated sessions and scoped access        |
| Public discovery                       | P0                       | Search, category, filter, sort, pagination and detail views using synthetic catalogue  |
| Professional and organization profiles | P0                       | View public profile and verification state; initiate connection                        |
| Health Profile                         | P0                       | Authorized summary of selected health records                                          |
| Health Timeline                        | P0                       | Chronological events with source and timestamps                                        |
| Health Graph                           | P0                       | Deterministic relationship visualization based on authorized records                   |
| Health Passport                        | P0                       | Selected summary with restricted, expiring, revocable sharing                          |
| Patient Connections                    | P0                       | Request, accept, list and disconnect; no implicit record access                        |
| Consent and record sharing             | P0                       | Grant, deny, revoke and enforce scope server-side                                      |
| Provider clinical workspace            | P0                       | Authorized patient review, one encounter and observations/notes                        |
| Diagnostic result exchange             | P0                       | Import synthetic FHIR payload, validate, map, persist and show provenance              |
| AI assistance                          | P0                       | Source-aware report explanation or record summary; explicit demo mode if no real model |
| Admin verification and audit           | P0 minimal / P1 expanded | Review synthetic participants and see key demo audit events                            |
| Appointments and scheduling            | P1                       | Minimal booking and status workflow                                                    |
| Family health                          | P1                       | Explicit delegated access; no assumed family authority                                 |
| Prescriptions and diagnostic orders    | P1                       | Basic records and selected provider workflows; no real prescribing                     |
| Advanced analytics                     | P2                       | Reserved boundaries; basic demo counts only if useful                                  |

## 3. Full vision vs MVP

Health, Professional, Structure, Provider, Care, Access, Connect, Intelligence and Network contribute selected capabilities to the MVP; this is not a commitment to implement every feature within those products. Response, Finance and Supply remain outside the core hackathon scope. No live emergency dispatch, payment/insurance processing, pharmacy procurement, national-scale health information exchange or autonomous clinical decision-making. No real patient information, real external credentials or unapproved live clinical integrations.

## 4. Fixed project topology

| Layer                            | Count | Components                                                        |
| -------------------------------- | ----: | ----------------------------------------------------------------- |
| Next.js apps                     |     5 | web, account, portal, provider, admin                             |
| Top-level package directories    |     6 | ui, api-client, auth, permissions, contracts, config              |
| Actual shared workspace packages |     7 | five functional packages plus typescript-config and eslint-config |
| Backend services                 |     2 | Laravel API, private FastAPI AI                                   |
| Laravel domain boundaries        |    13 | Listed below                                                      |
| Laravel module boundaries        |    47 | Listed below                                                      |
| AI feature boundaries            |     8 | Listed below                                                      |

```text
swastholink/
├── apps/
│   ├── web/
│   ├── account/
│   ├── portal/
│   ├── provider/
│   └── admin/
├── packages/
│   ├── ui/
│   ├── api-client/
│   ├── auth/
│   ├── permissions/
│   ├── contracts/
│   └── config/
│       ├── typescript-config/
│       └── eslint-config/
├── services/
│   ├── api/
│   └── ai/
├── docs/
├── tests/
├── .github/
├── package.json
├── pnpm-workspace.yaml
├── pnpm-lock.yaml
├── turbo.json
└── README.md
```

Target excludes developer app, n8n, locale/i18n packages and locale route prefixes. Root infrastructure/ and scripts/ are excluded from the recommended target per latest preference; existing runtime references must be migrated to owning apps/services, native development or test tooling before removal. The inspected archive documentation still retains infrastructure for compatibility. Do not claim removal has been executed. PostgreSQL, Redis and worker processes are supporting runtime components, not additional product services.

## 5. Frontend feature scope

The following are proposed feature boundaries, not a verified inventory or a requirement to implement every feature for the demo.

| App      | Proposed features                                                                                                                                                                                                                                                                               | Count |
| -------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----: |
| Web      | home, discovery, professionals, organizations, specialties, services, tests, packages, platform, partnerships, company, support, legal                                                                                                                                                          |    13 |
| Account  | authentication, registration, password-recovery, email-verification, onboarding, identity, profile, participation, organizations, memberships, verification, security                                                                                                                           |    12 |
| Portal   | dashboard, healthcare, appointments, consultations, health-profile, health-timeline, health-graph, health-passport, medical-records, medical-history, diagnoses, allergies, prescriptions, diagnostics, vitals, connections, family, documents, intelligence, consent, record-sharing, settings |    22 |
| Provider | onboarding, dashboard, workspaces, practice, credentials, patients, patient-connections, appointments, scheduling, consultations, encounters, clinical-notes, diagnoses, allergies, observations, prescriptions, diagnostics, interoperability, documents, intelligence, analytics, settings    |    22 |
| Admin    | dashboard, users, professionals, organizations, verification, governance, professions, organization-types, specialties, services, tests, packages, appointments, diagnostics, interoperability, monitoring, roles, permissions, audit-logs, analytics, settings                                 |    21 |

Total proposed frontend feature boundaries: 90. Previous planning used 100 prioritized pages; the original structural revision reported 179 page files; the approved v1.2 revision contains 190. Neither number is the P0 delivery requirement. Reconcile individual routes before implementation; do not delete existing pages merely to meet a count.

### P0 screen families (recommended)

| App      | Screens / workflows                                                                                                                        |
| -------- | ------------------------------------------------------------------------------------------------------------------------------------------ |
| Web      | Homepage, universal search, six discovery directories and detail patterns                                                                  |
| Account  | Login, registration/onboarding, active participation and identity                                                                          |
| Portal   | Dashboard, profile, timeline, graph, passport, records, diagnostic results, connections, consent/share, assistant                          |
| Provider | Workspace selection, dashboard, patient directory/detail, connection requests, encounter, diagnostics, system connections, exchange status |
| Admin    | Dashboard, participant verification, integration monitoring, audit view                                                                    |

Web homepage Premium Concept B was explicitly approved in conversation. Search concept is proposed, not approved. Public profile routes: professionals/[profession]/[slug], organizations/[organizationType]/[slug], specialties/[slug], services/[slug], tests/[slug], packages/[slug]. Directory and search routes should be reconciled with existing App Router pages. No locale prefixes.

### Feature convention

```text
src/
├── app/                  # routes, layouts, loading/error boundaries
├── features/<feature>/
│   ├── api/              # query/mutation integration using shared client
│   ├── components/
│   ├── hooks/
│   ├── schemas/          # local form validation only
│   ├── types/            # local view types only
│   ├── utils/
│   ├── services/         # optional genuine UI workflow orchestration
│   ├── stores/           # optional client state
│   ├── constants.ts
│   └── index.ts
├── components/
├── hooks/
├── lib/
├── config/
├── providers/
├── types/
└── styles/
```

Create folders only when useful. Shared transport and API DTOs must not be duplicated in feature code. Server-side data loading may call the shared client directly; not every page needs a React hook. Use kebab-case filenames and selective exports; preserve server/client boundaries.

## 6. Shared packages

| Package     | Ownership                                                                                                           |
| ----------- | ------------------------------------------------------------------------------------------------------------------- |
| ui          | Shared accessible primitives, forms, navigation, feedback, data display, styles and design tokens                   |
| api-client  | Typed endpoints, transport, request options, normalized errors, query serialization and server/browser entry points |
| contracts   | Shared request/response schemas, types and versioned OpenAPI artifacts aligned with real routes                     |
| auth        | Session integration, safe redirects, guards and request-scoped identity helpers                                     |
| permissions | Display-only capability checks and shared identifiers; not authoritative authorization                              |
| config      | Grouping only; nested TypeScript and ESLint workspaces                                                              |

```text
packages/api-client/src/
├── client.ts
├── config.ts
├── transport/            # fetch, headers, response
├── endpoints/            # domain-oriented methods; implement only exposed routes
├── utils/                # query parameters, filter/sort serialization, pagination
├── errors/
├── browser/index.ts
├── server/index.ts
└── index.ts
```

Use `api/` in frontend features and `endpoints/` in the shared client. `services/` is optional for genuine client orchestration, not simple HTTP wrappers. Filter and sort UI/state lives in features; serialization lives in the shared client; authoritative filtering, sorting and pagination happens in Laravel after authorization scoping. Local filtering only applies to already authorized data and must not be represented as filtering the entire server dataset.

Dependencies: contracts has no runtime workspace dependency; api-client depends on contracts; auth may depend on api-client and contracts; permissions depends on contracts. Engineering config is development-time. No circular dependencies, cross-app imports or direct browser access to AI/database. The `config/` group has no package.json of its own. Workspace globs include `apps/*`, `packages/*`, `packages/config/*`.

## 7. Laravel API — 13 domains / 47 modules

| Domain               | Modules                                                                                                                                                |  Count |
| -------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ | -----: |
| Platform             | Identity, Authentication, Authorization, Organizations, Memberships, Workspaces, Verification, Audit                                                   |      8 |
| HealthcareNetwork    | Patients, PatientRelationships, PatientConnections, Professionals, ProfessionalCredentials, HealthcareOrganizations, HealthcareFacilities, Specialties |      8 |
| PersonalHealth       | HealthProfiles, HealthTimeline, HealthGraph, HealthPassport, FamilyHealth                                                                              |      5 |
| Clinical             | PatientRecords, Encounters, ClinicalNotes, Diagnoses, Allergies, Observations                                                                          |      6 |
| CareDelivery         | Appointments, Scheduling, Consultations                                                                                                                |      3 |
| Diagnostics          | TestCatalog, DiagnosticOrders, DiagnosticResults                                                                                                       |      3 |
| MedicationManagement | Prescriptions                                                                                                                                          |      1 |
| HealthcareAccess     | ServiceCatalog, HealthcarePackages, Discovery                                                                                                          |      3 |
| Interoperability     | ExternalSystems, ConnectionManagement, DataExchange, DataTransformation, Synchronization                                                               |      5 |
| Intelligence         | Assistance                                                                                                                                             |      1 |
| Privacy              | ConsentManagement, RecordSharing                                                                                                                       |      2 |
| Analytics            | Dashboards                                                                                                                                             |      1 |
| SharedServices       | DocumentManagement                                                                                                                                     |      1 |
| **Total**            |                                                                                                                                                        | **47** |

```text
services/api/app/Modules/<Domain>/<Module>/
├── Controllers/
├── Requests/
├── Resources/
├── Policies/
├── Services/
├── Models/               # if owned by this module
├── Queries/              # filtering/sorting/pagination when needed
└── ...                   # Actions, DTOs, Events, Jobs, Enums as needed
```

Keep the modular monolith authoritative for data, business rules, authentication, authorization, consent, audit and exchange. Distinguish Platform Organizations (identity and membership context) from HealthcareOrganizations (healthcare catalogue/profile context); link through stable identifiers rather than duplicate authoritative records. Data transformation is normally an internal interoperability operation, not necessarily a public endpoint. A module boundary does not imply a route or controller is implemented.

## 8. Private FastAPI AI — eight features

`assistant`, `clinical_intelligence`, `documents`, `extraction`, `summarization`, `retrieval`, `safety`, `evaluation`.

Each feature may contain `__init__.py`, `router.py`, `schemas.py`, `service.py`, `prompts.py` and supporting files as needed. Shared model adapters and security belong to service-level integration/core layers. Laravel resolves patient access and forwards minimal context using service credentials; FastAPI cannot grant access, independently write clinical records or expose public patient endpoints. A deterministic synthetic response may be used in an explicitly labelled demo mode; do not present it as live model execution. P0 includes source-aware summary/explanation and safety tests; full extraction, vector retrieval and clinical intelligence breadth can be deferred.

## 9. Data and trust model (proposed minimum)

- Identity, patient, professional, organization, facility, membership and workspace identifiers.
- Connection requests and relationship state; explicit consent grants with subject, recipient, resource scope, purpose, status and validity.
- Encounters, notes, observations, diagnostic results, prescriptions and source references as needed for the vertical slice.
- External system registration, exchange transaction, mapping outcome, source identifier and synchronization state.
- Audit events with actor, target, action, outcome, time and correlation ID; avoid unnecessary PHI in logs.
- Health Profile, Timeline, Graph and Passport are authorized projections of records, not independent competing sources of truth.

Use synthetic seed data only. Database migrations, indexes, foreign keys and access checks require implementation and testing. A revoked grant denies subsequent reads, including previously issued sharing links; it cannot retrieve copies already legitimately exported.

## 10. Interoperability acceptance boundary

Proposed limited FHIR R4 demonstration: Patient, Observation, DiagnosticReport and Bundle, with explicit supported fields and profiles. Other resources are extended scope. HL7 v2, DICOM, full terminology validation, national identity matching and live hospital integration are deferred. A basic JSON mapping is not full FHIR validation or conformance.

Demo flow: authorize a simulated system connection; submit a synthetic bundle; validate declared resource types/fields and limits; resolve a known synthetic patient mapping; reject ambiguous or unauthorized payloads; persist supported records with provenance and duplicate handling; display transaction outcome and the new timeline entry. Audit accept/reject events. Use a limited, deterministic mapping with documented limitations. Avoid arbitrary URL fetching or unrestricted external credentials.

## 11. API and configuration acceptance

Design and implement endpoints from actual use cases, then synchronize OpenAPI, contracts, client exports and feature integrations. Public search supports allowlisted filters and sorts, bounded pagination and public-only fields. Private endpoints resolve identity server-side, scope queries before access, enforce object-level policies and consent, validate input, and return normalized safe errors. Mutations require appropriate transactional/idempotency behavior. Do not invent client endpoints merely to fill the 47-module tree.

Local proposed ports: web 3000, account 3001, portal 3002, provider 3003, admin 3004, API 8000, AI 8001 (private). Verify against native app scripts and environment templates before running. Keep secrets server-only, use explicit origins and safe session configuration, and configure authenticated responses to avoid shared caching. Use the root pnpm/Turbo workspace and nested TypeScript/ESLint package exports; reconcile lockfile and CI.

## 12. Hackathon demonstration script

| Step                                                 | Expected observable outcome                                 |
| ---------------------------------------------------- | ----------------------------------------------------------- |
| 1. Search synthetic catalogue                        | Six categories supported; public profile visible            |
| 2. Login as synthetic patient                        | Validated session and correct portal access                 |
| 3. Connect to synthetic provider                     | Pending then accepted relationship                          |
| 4. Provider tries to read record before grant        | Access denied despite accepted connection                   |
| 5. Patient grants limited access                     | Authorized provider can read selected data only             |
| 6. Provider creates an encounter/observation         | Patient timeline reflects persisted, sourced entry          |
| 7. Simulated external system sends diagnostic bundle | Valid import shown with provenance; invalid import rejected |
| 8. View profile, graph and passport                  | Consistent authorized record projections                    |
| 9. Ask assistant to explain the result               | Source-aware response with limitations and review guidance  |
| 10. Revoke grant and review audit                    | Subsequent provider read denied; audit records outcomes     |

## 13. Definition of done

- Install dependencies from pinned versions and a reconciled lockfile; build all five apps and start both services with their supporting runtime.
- Apply migrations and deterministic synthetic seed; run a repeatable demo from clean state.
- Verify actual API routes, schemas, client imports/exports and full workspace typecheck/lint.
- Run unit, integration and end-to-end tests for the P0 journey and negative access cases (wrong workspace, missing/expired/revoked consent, unauthorized object, malformed/duplicate exchange).
- Test AI output source grounding and unavailable-model behavior; no unsupported medical claims.
- Ensure no real patient data or secrets in seeds, logs or repository; document reset instructions and limitations.
- Label all P1/P2 and scaffolded routes honestly. A successful ZIP integrity or syntax test alone does not establish runtime readiness.

## 14. Current repository evidence and gaps

Inspected `swastholink-mvp-complete-structure.zip` documentation: README, architecture, decisions, structure-completion, interoperability and API contract. Older documentation describes only health endpoints, disabled business routes, no implemented FHIR processing and a single config package. Later refactor documentation describes two nested config workspaces, a synthetic discovery workflow, fail-closed auth and expanded boundaries. These are revision differences; runtime behavior was not executed for this document. Previous work reported 179 page files and 47 module boundaries. Actual authentication, clinical endpoints, live FHIR and live AI, full dependency installation and production builds remain incomplete or unverified. Treat the target scope above as a plan, not delivered functionality.

## 15. Implementation order (recommended)

1. Reconcile repository topology, config exports, dependency graph and actual route inventory.
2. Implement identity, workspace access, consent, audit and synthetic seeds.
3. Implement discovery and provider/patient connection vertical slice.
4. Implement minimum clinical records and health projections.
5. Implement limited synthetic exchange and AI explanation through Laravel.
6. Wire all demo screens, test negative cases, verify builds and rehearse the demo.
7. Add P1 only after P0 is stable; preserve P2 source separately or explicitly mark it deferred.

No source code was changed by authoring this scope document. Historical decision-register completeness and regulatory conformance are not verified.

## Revised MVP scope v1.2 — R01–R10

190 frontend routes (179 original plus 11 approved entries); ten navigation hubs and a scoped consultation list. No new business API, domain, module, AI feature or business table. Existing API contract remains authoritative; consultation SDK aligned to `/api/v1/consultations` and documented complete action. Backend route registration, policy, DTO and integration tests remain open. No dedicated demo functionality.
