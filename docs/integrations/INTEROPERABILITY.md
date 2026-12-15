# SwasthoLink — Interoperability

**Status:** Specification; implementation and release evidence are tracked separately.

## Initial supported profiles and full exchange scope

FHIR R4 initial supported profile set: Patient, Observation, DiagnosticReport and Bundle. Not a general FHIR server or formal conformance statement. External system and system connection differ from patient connection. Laravel owns validation, authorization, transformation and persistence; AI does not import records.

## Exchange sequence

Register verified external system and scoped connection; authenticate service; check connection status/purpose; validate size, JSON structure, allowed resource types and supported profiles; resolve external patient mapping (never match ambiguous names); verify authorization; deduplicate by connection, direction, idempotency key and payload digest; map resources; persist source_records and clinical records transactionally; record transformation outcome and audit; expose provenance in Timeline. Unknown mapping or invalid data rejected/quarantined. No silent overwrite.

| Resource         | Target candidate                             | Mapping guard                                               |
| ---------------- | -------------------------------------------- | ----------------------------------------------------------- |
| Patient          | external_patient_mappings                    | approved mapping to existing patient; no automatic merge    |
| Observation      | observations + patient_records               | preserve code/system/value/unit/date/status, source version |
| DiagnosticReport | diagnostic_reports + diagnostic_result_items | resolve subject/results, preserve report status and source  |
| Bundle           | exchange_transactions                        | supported bundle type, unique references, bounded entries   |

## API and lifecycle

Use proposed POST /api/v1/exchanges/fhir/bundles and GET /api/v1/exchanges/{id}; retries only eligible failed transactions. Same key/different digest returns conflict. Store credential references, not raw secrets. Validate patient scope both at receipt and before persistence. Redact errors and never expose raw payload to unrelated admins. Synchronization records cursor/run status; bounded retries with backoff and reconciliation. Outbound exchange, HL7 v2, DICOM, SMART on FHIR and national connectivity require explicit profile, security and partner approval before activation; no conformance or connectivity claim is made.

## Acceptance

Valid synthetic report appears once in authorized Timeline; duplicate receipt does not duplicate record; unknown patient rejected; revoked connection denied; invalid unit/reference rejected or quarantined; original source provenance visible; unauthorized viewer denied. Test mapper fixtures and transaction rollback.

## D13 — scope confirmation

Keep existing limited FHIR R4 resource and operation inventory. Laravel owns mapping, source-qualified identifiers, provenance, idempotent imports, restricted egress and authorization; synthetic fixtures for testing; live exchange requires approved partner onboarding, profile conformance tests, credentials and incident procedures. No conformance claim.
