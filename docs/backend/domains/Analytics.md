# Analytics — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## BusinessAnalytics

Implementation boundary: `services/api/app/Modules/Analytics/BusinessAnalytics`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                     | Purpose             |
| ------------ | ----------------------------------------------- | ------------------- |
| SL-API-658   | `GET /api/v1/analytics/business-analytics`      | List scoped records |
| SL-API-659   | `GET /api/v1/analytics/business-analytics/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ClinicalAnalytics

Implementation boundary: `services/api/app/Modules/Analytics/ClinicalAnalytics`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                     | Purpose             |
| ------------ | ----------------------------------------------- | ------------------- |
| SL-API-660   | `GET /api/v1/analytics/clinical-analytics`      | List scoped records |
| SL-API-661   | `GET /api/v1/analytics/clinical-analytics/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## OperationalAnalytics

Implementation boundary: `services/api/app/Modules/Analytics/OperationalAnalytics`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                        | Purpose             |
| ------------ | -------------------------------------------------- | ------------------- |
| SL-API-662   | `GET /api/v1/analytics/operational-analytics`      | List scoped records |
| SL-API-663   | `GET /api/v1/analytics/operational-analytics/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PopulationHealth

Implementation boundary: `services/api/app/Modules/Analytics/PopulationHealth`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                    | Purpose             |
| ------------ | ---------------------------------------------- | ------------------- |
| SL-API-664   | `GET /api/v1/analytics/population-health`      | List scoped records |
| SL-API-665   | `GET /api/v1/analytics/population-health/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Dashboards

Implementation boundary: `services/api/app/Modules/Analytics/Dashboards`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                        | Purpose   |
| ------------ | ---------------------------------- | --------- |
| SL-API-666   | `GET /api/v1/dashboards/patient`   | patient   |
| SL-API-667   | `GET /api/v1/dashboards/workspace` | workspace |
| SL-API-668   | `GET /api/v1/dashboards/admin`     | admin     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Reporting

Implementation boundary: `services/api/app/Modules/Analytics/Reporting`.
Owned table definitions: analytics_report_runs (SL-DB-220)

| Operation ID | Method/path                            | Purpose             |
| ------------ | -------------------------------------- | ------------------- |
| SL-API-669   | `GET /api/v1/analytics/reporting`      | List scoped records |
| SL-API-670   | `GET /api/v1/analytics/reporting/{id}` | Read scoped record  |
| SL-API-1047  | `POST /api/v1/analytics/reporting`     | Create a report     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
