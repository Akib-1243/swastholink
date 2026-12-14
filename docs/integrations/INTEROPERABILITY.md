# SwasthoLink — Interoperability

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## MVP scope

FHIR R4 limited demonstration: Patient, Observation, DiagnosticReport and Bundle. Not a general FHIR server or formal conformance statement. External system and system connection differ from patient connection. Laravel owns validation, authorization, transformation and persistence; AI does not import records.

## Exchange sequence

Register synthetic external system and scoped connection; authenticate service; check connection status/purpose; validate size, JSON structure, allowed resource types and supported profiles; resolve external patient mapping (never match ambiguous names); verify authorization; deduplicate by connection, direction, idempotency key and payload digest; map resources; persist source_records and clinical records transactionally; record transformation outcome and audit; expose provenance in Timeline. Unknown mapping or invalid data rejected/quarantined. No silent overwrite.

| Resource         | Target candidate                             | Mapping guard                                               |
| ---------------- | -------------------------------------------- | ----------------------------------------------------------- |
| Patient          | external_patient_mappings                    | approved mapping to existing patient; no automatic merge    |
| Observation      | observations + patient_records               | preserve code/system/value/unit/date/status, source version |
| DiagnosticReport | diagnostic_reports + diagnostic_result_items | resolve subject/results, preserve report status and source  |
| Bundle           | exchange_transactions                        | supported bundle type, unique references, bounded entries   |

## API and lifecycle

Use proposed POST /api/v1/exchanges/fhir/bundles and GET /api/v1/exchanges/{id}; retries only eligible failed transactions. Same key/different digest returns conflict. Store credential references, not raw secrets. Validate patient scope both at receipt and before persistence. Redact errors and never expose raw payload to unrelated admins. Synchronization records cursor/run status; bounded retries with backoff and reconciliation. Outbound exchange, HL7 v2, DICOM, SMART on FHIR and national integration deferred pending specific profiles, security and partner agreements.

## Acceptance

Valid synthetic report appears once in authorized Timeline; duplicate receipt does not duplicate record; unknown patient rejected; revoked connection denied; invalid unit/reference rejected or quarantined; original source provenance visible; unauthorized viewer denied. Test mapper fixtures and transaction rollback.

## D13 — scope confirmation

Keep existing limited FHIR R4 resource and operation inventory. Laravel owns mapping, source-qualified identifiers, provenance, idempotent imports, restricted egress and authorization; synthetic external records only. No new connector, external live data integration or conformance claim.

## v1.1 engineering alignment

Follow the [F01–F12 gate register](../../README.md) and approved D01–D20 baseline. Preserve the existing specification above, including all feature, route, schema and design boundaries. Reconcile actual consumers and contracts before changes; unresolved compatibility is a blocker, not authority to expand scope. No implementation evidence is asserted by this refinement.
