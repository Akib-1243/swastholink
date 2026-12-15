# Full product acceptance and release gates

| ID    | Capability   | Given/when/then                                                                                               |
| ----- | ------------ | ------------------------------------------------------------------------------------------------------------- |
| AC-01 | Identity     | Valid login in isolated test creates scoped session; expired/revoked session denied                           |
| AC-02 | Discovery    | Guest searches all six categories, changes filters/sort/page, opens public detail without private fields      |
| AC-03 | Connection   | Patient requests; intended provider accepts; unauthorized actor cannot; connection alone grants no records    |
| AC-04 | Consent      | Patient grants exact record/action to recipient with expiry; allowed read succeeds; outside scope fails       |
| AC-05 | Clinical     | Authorized clinician records encounter/observation; unauthorized workspace denied; amendment retains history  |
| AC-06 | Health views | Profile/Timeline/Graph/Passport derive from authorized records with source and time                           |
| AC-07 | Exchange     | Synthetic valid FHIR import persists once; duplicate idempotency; unmapped patient rejected                   |
| AC-08 | AI           | Explanation cites authorized sources; mode labelled; unsupported claims blocked or flagged; no clinical write |
| AC-09 | Revocation   | Subsequent provider access, share resolution and AI context selection denied after revocation                 |
| AC-10 | Admin        | Verification and audit visible to scoped reviewer; no blanket clinical read                                   |
| AC-11 | Release      | Builds, migration, health, isolated test fixtures, end-to-end and negative tests recorded                     |

## Complete product gates

- **Platform:** all 54 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **HealthcareNetwork:** all 56 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **PersonalHealth:** all 15 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Clinical:** all 49 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **CareDelivery:** all 59 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Diagnostics:** all 29 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **MedicationManagement:** all 24 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **HealthcareOperations:** all 59 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **MedicalResponse:** all 41 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **HealthcareAccess:** all 53 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Finance:** all 62 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **SupplyChain:** all 42 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Interoperability:** all 31 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Intelligence:** all 27 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Privacy:** all 24 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Governance:** all 32 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **Analytics:** all 13 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **ContentManagement:** all 30 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.
- **SharedServices:** all 26 documented business operations require reviewed contracts, authorization, persistence, concurrency/idempotency as applicable, errors, audit and integration evidence.

All 465 pages require actual data, permissions and interaction tests; all 240 tables require approved migrations and integrity tests; all 18 AI operations require grounding, safe failure, isolation and human review as applicable. No feature is released merely because its files exist. For each requirement record owner, build SHA, environment, test, result, evidence and sign-off.

## Live production gate

Require signed clinical/privacy/security review, verified partner onboarding, real mail delivery, backup and restore, monitoring and escalation, accessibility, incident handling, billing reconciliation, emergency safety review, data subject procedures, credential verification and controlled rollout. Finance, supply and response require additional domain-specific tests (see production operations).
