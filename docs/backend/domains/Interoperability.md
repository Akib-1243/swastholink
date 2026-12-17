# Interoperability — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## IntegrationGateway

Implementation boundary: `services/api/app/Modules/Interoperability/IntegrationGateway`.
Owned table definitions: integration_ingress_events (SL-DB-184)

| Operation ID | Method/path                                             | Purpose                          |
| ------------ | ------------------------------------------------------- | -------------------------------- |
| SL-API-544   | `GET /api/v1/interoperability/integration-gateway`      | List scoped records              |
| SL-API-545   | `GET /api/v1/interoperability/integration-gateway/{id}` | Read scoped record               |
| SL-API-546   | `POST /api/v1/interoperability/integration-gateway`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ExternalOrganizations

Implementation boundary: `services/api/app/Modules/Interoperability/ExternalOrganizations`.
Owned table definitions: external_organizations (SL-DB-185)

| Operation ID | Method/path                                                  | Purpose                           |
| ------------ | ------------------------------------------------------------ | --------------------------------- |
| SL-API-547   | `GET /api/v1/interoperability/external-organizations`        | List scoped records               |
| SL-API-548   | `GET /api/v1/interoperability/external-organizations/{id}`   | Read scoped record                |
| SL-API-549   | `POST /api/v1/interoperability/external-organizations`       | Create authorized record/request  |
| SL-API-550   | `PATCH /api/v1/interoperability/external-organizations/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ExternalSystems

Implementation boundary: `services/api/app/Modules/Interoperability/ExternalSystems`.
Owned table definitions: external_systems (SL-DB-177)

| Operation ID | Method/path                                  | Purpose                           |
| ------------ | -------------------------------------------- | --------------------------------- |
| SL-API-551   | `GET /api/v1/external-systems`               | List scoped records               |
| SL-API-552   | `GET /api/v1/external-systems/{id}`          | Read scoped record                |
| SL-API-553   | `POST /api/v1/external-systems`              | Create authorized record/request  |
| SL-API-554   | `PATCH /api/v1/external-systems/{id}`        | Update allowlisted mutable fields |
| SL-API-555   | `POST /api/v1/external-systems/{id}/disable` | {id}/disable                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ConnectionManagement

Implementation boundary: `services/api/app/Modules/Interoperability/ConnectionManagement`.
Owned table definitions: system_connections (SL-DB-178)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-556   | `GET /api/v1/system-connections`                | List scoped records              |
| SL-API-557   | `GET /api/v1/system-connections/{id}`           | Read scoped record               |
| SL-API-558   | `POST /api/v1/system-connections`               | Create authorized record/request |
| SL-API-559   | `POST /api/v1/system-connections/{id}/activate` | {id}/activate                    |
| SL-API-560   | `POST /api/v1/system-connections/{id}/revoke`   | {id}/revoke                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DataExchange

Implementation boundary: `services/api/app/Modules/Interoperability/DataExchange`.
Owned table definitions: external_patient_mappings (SL-DB-179), exchange_transactions (SL-DB-180), source_records (SL-DB-181)

| Operation ID | Method/path                           | Purpose             |
| ------------ | ------------------------------------- | ------------------- |
| SL-API-561   | `GET /api/v1/exchanges`               | List scoped records |
| SL-API-562   | `GET /api/v1/exchanges/{id}`          | Read scoped record  |
| SL-API-563   | `POST /api/v1/exchanges/fhir/bundles` | fhir/bundles        |
| SL-API-564   | `POST /api/v1/exchanges/{id}/retry`   | {id}/retry          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DataTransformation

Implementation boundary: `services/api/app/Modules/Interoperability/DataTransformation`.
Owned table definitions: transformation_outcomes (SL-DB-182)

| Operation ID | Method/path                        | Purpose |
| ------------ | ---------------------------------- | ------- |
| SL-API-565   | `GET /api/v1/transformations/{id}` | {id}    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PatientMatching

Implementation boundary: `services/api/app/Modules/Interoperability/PatientMatching`.
Owned table definitions: patient_match_reviews (SL-DB-186)

| Operation ID | Method/path                                                  | Purpose             |
| ------------ | ------------------------------------------------------------ | ------------------- |
| SL-API-566   | `GET /api/v1/interoperability/patient-matching`              | List scoped records |
| SL-API-567   | `GET /api/v1/interoperability/patient-matching/{id}`         | Read scoped record  |
| SL-API-568   | `POST /api/v1/interoperability/patient-matching/candidates`  | candidates          |
| SL-API-569   | `POST /api/v1/interoperability/patient-matching/{id}/review` | {id}/review         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Synchronization

Implementation boundary: `services/api/app/Modules/Interoperability/Synchronization`.
Owned table definitions: sync_runs (SL-DB-183)

| Operation ID | Method/path                                | Purpose             |
| ------------ | ------------------------------------------ | ------------------- |
| SL-API-570   | `GET /api/v1/synchronizations`             | List scoped records |
| SL-API-571   | `GET /api/v1/synchronizations/{id}`        | Read scoped record  |
| SL-API-572   | `POST /api/v1/synchronizations/{id}/retry` | {id}/retry          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Reconciliation

Implementation boundary: `services/api/app/Modules/Interoperability/Reconciliation`.
Owned table definitions: exchange_reconciliations (SL-DB-187)

| Operation ID | Method/path                                                 | Purpose                      |
| ------------ | ----------------------------------------------------------- | ---------------------------- |
| SL-API-573   | `GET /api/v1/interoperability/reconciliation`               | List scoped records          |
| SL-API-574   | `GET /api/v1/interoperability/reconciliation/{id}`          | Read scoped record           |
| SL-API-1013  | `POST /api/v1/interoperability/reconciliation/{id}/resolve` | Resolve: exchange difference |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
