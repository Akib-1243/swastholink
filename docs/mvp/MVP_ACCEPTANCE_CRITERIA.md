# SwasthoLink — Mvp Acceptance Criteria

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## P0 release gates

| ID    | Capability   | Given/when/then                                                                                               |
| ----- | ------------ | ------------------------------------------------------------------------------------------------------------- |
| AC-01 | Identity     | Valid synthetic login creates scoped session; expired/revoked session denied                                  |
| AC-02 | Discovery    | Guest searches all six categories, changes filters/sort/page, opens public detail without private fields      |
| AC-03 | Connection   | Patient requests; intended provider accepts; unauthorized actor cannot; connection alone grants no records    |
| AC-04 | Consent      | Patient grants exact record/action to recipient with expiry; allowed read succeeds; outside scope fails       |
| AC-05 | Clinical     | Authorized clinician records encounter/observation; unauthorized workspace denied; amendment retains history  |
| AC-06 | Health views | Profile/Timeline/Graph/Passport derive from authorized records with source and time                           |
| AC-07 | Exchange     | Synthetic valid FHIR import persists once; duplicate idempotency; unmapped patient rejected                   |
| AC-08 | AI           | Explanation cites authorized sources; mode labelled; unsupported claims blocked or flagged; no clinical write |
| AC-09 | Revocation   | Subsequent provider access, share resolution and AI context selection denied after revocation                 |
| AC-10 | Admin        | Verification and audit visible to scoped reviewer; no blanket clinical read                                   |
| AC-11 | Release      | Builds, migration, health, synthetic seed, end-to-end and negative tests recorded                             |

P1 appointments, family, prescriptions and diagnostic orders require separate acceptance; do not block P0 unless demo depends on them. P2 deferred. Each gate needs exact route, fixture, expected status, automated assertion, actual result and reviewer. Status remains unverified until evidence. No placeholders, fake successful calls or hard-coded patient metrics represented as working.

## v1.1 verification alignment (F11)

The original acceptance IDs, capability descriptions and priorities above remain unchanged. Use the existing route and schema registries for traceability. AC-01/09 require cross-app session and revocation evidence; AC-11 includes actual gateway mount, origin security, database/driver compatibility, frozen builds and hosted smoke evidence for hosted release. Test local fallback separately. Record actual results using the evidence format in [Testing Strategy](../development/TESTING_STRATEGY.md). No gate is marked Passed by this documentation revision.

## Revised MVP scope v1.2 — R01–R10

190 frontend routes (179 original plus 11 approved entries); ten navigation hubs and a scoped consultation list. No new business API, domain, module, AI feature or business table. Existing API contract remains authoritative; consultation SDK aligned to `/api/v1/consultations` and documented complete action. Backend route registration, policy, DTO and integration tests remain open. No dedicated demo functionality.
