# SwasthoLink — Architecture Decisions

> **Full-product specification v1.0:** The existing approval record is preserved. New production worker, health endpoint and infrastructure choices remain proposals pending separate approval.

**Status:** Specification; implementation and release evidence are tracked separately.

## Decision register

| ID      | Decision                                                                                                  | Status                                                                                            |
| ------- | --------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------- |
| ADR-001 | Five apps web/account/portal/provider/admin                                                               | Working baseline                                                                                  |
| ADR-002 | Six package directories, config groups two independent packages                                           | Explicit requested structure                                                                      |
| ADR-003 | Laravel API plus private FastAPI                                                                          | Working baseline                                                                                  |
| ADR-004 | No developer, locale, i18n, n8n                                                                           | Explicit requested exclusion                                                                      |
| ADR-005 | Full connected healthcare product including Response, Finance and Supply; activation gated                | Working scope                                                                                     |
| ADR-006 | Homepage Premium Concept B                                                                                | Explicit approved design                                                                          |
| ADR-007 | Search Concept A                                                                                          | Pending approval                                                                                  |
| ADR-008 | Feature folders api, hooks, components, schemas, types, utils; no services/; React Query and Zod          | Approved by the project owner on 2026-12-16                                                       |
| ADR-009 | SDK endpoints/ with transport and contracts                                                               | Recommended                                                                                       |
| ADR-010 | PostgreSQL UUID, projections, 276 target business tables                                                  | Proposed schema                                                                                   |
| ADR-011 | Laravel-owned centralized opaque session on the single public origin; preserve existing handoff contracts | Approved engineering direction; physical session mechanism and handoff compatibility remain gated |
| ADR-012 | Governed FHIR R4 exchange with validated partner profiles                                                 | Working scope, not conformance                                                                    |
| ADR-013 | Synthetic test data; gated production data; no autonomous clinical AI                                     | Production safety boundary                                                                        |
| ADR-014 | Remove obsolete infrastructure/scripts after relocating needed configuration                              | Requested target; archive may differ                                                              |
| ADR-015 | Vertical slices and contract-first                                                                        | Recommended approach                                                                              |

## Change procedure

Record context, alternatives, decision, consequences, migration plan, owner, approval and evidence. Do not mark recommendation approved by implication. Preserve original seven documents; where old references differ, use index and reconcile explicitly. Historical full portfolio decisions have not been exhaustively deduplicated. No new approval asserted by generating this register.

## Application of this guideline

D01–D20 were explicitly approved as engineering direction on 2026-12-14. ADR-011 direction is revised as recorded above; no implementation status is promoted. ADR-007 remains pending, and other earlier statuses remain as recorded. Exact runtime choices and compatibility gates remain open.

## Approved engineering decision register — D01–D20

All entries below are approved planning direction, not tested implementation. Conditional choices remain conditional. The development guide carries the detailed implementation rules; protected scope and inventories take precedence over any incompatible engineering suggestion.

| ID  | Approved direction                                                                    | Primary document                                         |
| --- | ------------------------------------------------------------------------------------- | -------------------------------------------------------- |
| D01 | Existing modern stack; pin compatible locks, no gratuitous upgrades                   | [Development guide](../development/DEVELOPMENT_GUIDE.md) |
| D02 | Modular monolith, protected AI, native Next.js path mounts (cutover gated)            | [System architecture](SYSTEM_ARCHITECTURE.md)            |
| D03 | Five apps, six package directories, seven workspace packages, two services            | [Packages](PACKAGE_SPECIFICATION.md)                     |
| D04 | App Router, feature boundaries, server-validated protected pages                      | [Development guide](../development/DEVELOPMENT_GUIDE.md) |
| D05 | Laravel native modules, progressive layers                                            | [Development guide](../development/DEVELOPMENT_GUIDE.md) |
| D06 | Stateless FastAPI, Gemini candidate, labelled deterministic fallback                  | [AI](../integrations/AI_ARCHITECTURE.md)                 |
| D07 | Single PostgreSQL primary, logical tenancy, no initial sharding/partitioning/replicas | [System architecture](SYSTEM_ARCHITECTURE.md)            |
| D08 | Centralized Laravel session direction, compatible existing handoff retained           | [Authentication](../security/AUTHENTICATION.md)          |
| D09 | RBAC + ABAC + ReBAC, independent consent                                              | [Authorization](../security/AUTHORIZATION.md)            |
| D10 | Existing REST contracts and routes unchanged                                          | [Development guide](../development/DEVELOPMENT_GUIDE.md) |
| D11 | Private Cloudflare R2; Laravel mediation; legacy read compatibility                   | [Security](../security/SECURITY_PRIVACY.md)              |
| D12 | Database sessions/cache; synchronous jobs initially; workers deferred                 | [System architecture](SYSTEM_ARCHITECTURE.md)            |
| D13 | Existing limited FHIR R4                                                              | [Interoperability](../integrations/INTEROPERABILITY.md)  |
| D14 | Stateless services, transactional consistency, bounded failures                       | [System architecture](SYSTEM_ARCHITECTURE.md)            |
| D15 | Isolated environments, explicit secret ownership                                      | [Configuration](../development/CONFIGURATION.md)         |
| D16 | swastholink.vercel.app, Vercel, Render, Neon + pgvector, private R2; native local     | [Deployment](../development/DEPLOYMENT_GUIDE.md)         |
| D17 | Frozen builds, PostgreSQL tests, CI and release evidence                              | [Testing](../development/TESTING_STRATEGY.md)            |
| D18 | Structured redacted logs, measured targets and restore drills                         | [Testing](../development/TESTING_STRATEGY.md)            |
| D19 | Preserve approved design, accessibility, light/dark                                   | [Design system](../design/DESIGN_SYSTEM.md)              |
| D20 | Scope-locked vertical slices and evidence-driven agents                               | Repository AGENTS.md (not supplied)                      |

## Approved refinements — F01–F12

Approved 2026-12-14 as documentation-only refinements to D01–D20. The canonical origin, engineering direction and protected registries are unchanged. The [release gate register](../development/TESTING_STRATEGY.md#release-gate-register) tracks F01–F12 evidence and unresolved implementation blockers. ADR-011 selects the centralized direction; current source uses native Laravel database sessions. Browser integration and handoff compatibility remain unverified; existing schema and contracts are preserved. Historical alternatives remain evidence, not parallel approved implementations. No exact dependency version, provider capacity or runtime result is established by this revision. Separate approval is required for any protected inventory change.

## Module ownership decisions

Approved by the project owner on 2026-12-16. One module writes a table; others read it through that module's service or query. The 19 domains, 215 modules, 765 operations and 276 tables stay as registered.

| ID    | Subject                                           | Decision                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| ----- | ------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| MO-01 | `departments`                                     | `Platform/Organizations` owns and writes the table, as the code does today. `HealthcareOperations/DepartmentManagement` holds hospital work that uses departments                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| MO-02 | `break_glass_accesses`, `temporary_access_grants` | `Platform/Authorization` owns and writes both, as the code does today. `Platform/AccessManagement` only does access reviews                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |
| MO-03 | `membership_invitations`                          | `Platform/Memberships` owns the table and serves every invitation operation. `Platform/Invitations` gets no second implementation                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| MO-04 | `professional_affiliations`                       | `HealthcareNetwork/ProfessionalPractice` writes it. `Professionals` and others read it                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| MO-05 | Access grants                                     | `Privacy/ConsentManagement` makes every consent change. `Privacy/AccessGrants` lists who has access; its create (SL-API-609) and revoke (SL-API-610) may only call `ConsentManagement`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| MO-06 | Receivables                                       | `Finance/Receivables` is a read view of invoices and payments. Its create operation (SL-API-480) stays registered but is not built until it is reviewed, because `Invoicing` issues invoices                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| MO-07 | Family access                                     | `HealthcareNetwork/PatientRelationships` owns relationship records, authority type, lifecycle, validity, approval and revocation. `PersonalHealth/FamilyHealth` provides patient-facing family-member and access views; relationship mutations call `PatientRelationships`. A family relationship does not itself grant clinical record access or consent; clinical authorization and consent remain independent. Eligibility, adult delegation, age transition (including any applicable legal exceptions), proof, approval workflow, expiry and revocation policy remain pending in [#42](https://github.com/sihab-hasan/swastholink/issues/42). The invite-only slice of that issue is approved and built: a patient sends an invitation to an existing account and the named invitee accepts or declines it, and acceptance grants no access, authority or consent. See [contract drafts](../verification/CONTRACT_DRAFTS.md#3-family-access-issue-42-invite-only-slice) |

These pairs look alike but stay separate:

- `Clinical/Diagnoses` belongs to one visit; `Clinical/Conditions` is the long-term problem list.
- `HealthcareOperations/TransferManagement` moves a patient inside one hospital; `MedicalResponse/MedicalTransfers` moves a patient between hospitals.
- `HealthcareAccess/Reservations` holds a place for a few minutes, `HealthcareAccess/Bookings` books a service, and `CareDelivery/Appointments` is a visit with a professional.

## Delivery order decision

Approved by the project owner on 2026-12-16.

| ID    | Decision                                                                                                                                                                         |
| ----- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| DO-01 | Build the API and shared packages of all modules first, in the six waves of the [backend-first order](../development/FEATURE_WORKFLOW.md#backend-first-order), then the pages    |
| DO-02 | Add the missing operations that change a status, for example accept or complete, in the wave that builds their module. The 765 registered operations grow with each one          |
| DO-03 | Register all missing operations at once (approved on 2026-12-17): 823 become 1,055. Then write the contracts of a whole wave and have them approved before any code of that wave |

This changes ADR-015 and D20 for the order of work only: a slice may now be one backend module without its pages. Contract-first work, tests, access checks and review stay as they were.

The risk is that a wrong contract is found only when its page is built. So every wave ends by connecting at least one real page, and a feature is not Done until its pages work.

## Retained navigation and consultation refinements

Eleven previously approved page additions are already included in the 465-page product registry; ten navigation hubs and a scoped consultation list. No new business API, domain, module, AI feature or business table. Existing API contract remains authoritative; consultation SDK aligned to `/api/v1/consultations` and documented complete action. Backend route registration, policy, DTO and integration tests remain open. No dedicated demonstration functionality in production.

## Current engineering revision — deployment and storage

D02, D11 and D16 now target native Web rewrites, external Neon PostgreSQL + pgvector and private R2. No extra gateway, Redis or separate vector DB is required initially. The source contains the native routing candidate, R2 transport, scoped pgvector adapter and schema SQL. The shared origin credential is retired in source; direct-origin application security and complete hosted integration remain unverified. Use the unchanged input archive or previous tested deployment for rollback. Existing business inventory, contracts, migrations and authorization remain authoritative. See [deployment](../development/DEPLOYMENT_GUIDE.md) and [verification](../development/../verification/SOURCE_EVIDENCE.md).

## Native CI/CD

GitHub Actions handles CI; native Vercel/Render Git integrations handle deployment after release acceptance.
