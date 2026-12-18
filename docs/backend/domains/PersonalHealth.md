# PersonalHealth — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## HealthProfiles

Implementation boundary: `services/api/app/Modules/PersonalHealth/HealthProfiles`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                       | Purpose         |
| ------------ | ------------------------------------------------- | --------------- |
| SL-API-111   | `GET /api/v1/patients/{patientId}/health-profile` | Read projection |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthTimeline

Implementation boundary: `services/api/app/Modules/PersonalHealth/HealthTimeline`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                        | Purpose         |
| ------------ | -------------------------------------------------- | --------------- |
| SL-API-112   | `GET /api/v1/patients/{patientId}/health-timeline` | Read projection |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthGraph

Implementation boundary: `services/api/app/Modules/PersonalHealth/HealthGraph`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                     | Purpose         |
| ------------ | ----------------------------------------------- | --------------- |
| SL-API-113   | `GET /api/v1/patients/{patientId}/health-graph` | Read projection |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthPassport

Implementation boundary: `services/api/app/Modules/PersonalHealth/HealthPassport`.
Owned table definitions: health_passports (SL-DB-257), health_passport_records (SL-DB-258)

| Operation ID | Method/path                                                  | Purpose         |
| ------------ | ------------------------------------------------------------ | --------------- |
| SL-API-114   | `GET /api/v1/patients/{patientId}/health-passport`           | Read projection |
| SL-API-115   | `POST /api/v1/patients/{patientId}/health-passport/generate` | generate        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthMonitoring

Implementation boundary: `services/api/app/Modules/PersonalHealth/HealthMonitoring`.

The plan list accepts `metricType` to filter by the stored metric code after applying the caller's existing patient and workspace scope. The account's own measurements can be filtered by the same query field.
Owned table definitions: health_monitoring_plans (SL-DB-036), health_measurements (SL-DB-259)

| Operation ID | Method/path                                                        | Purpose                  |
| ------------ | ------------------------------------------------------------------ | ------------------------ |
| SL-API-116   | `GET /api/v1/personal-health/health-monitoring`                    | List scoped records      |
| SL-API-117   | `GET /api/v1/personal-health/health-monitoring/{id}`               | Read scoped record       |
| SL-API-845   | `POST /api/v1/personal-health/health-monitoring`                   | Create a monitoring plan |
| SL-API-846   | `POST /api/v1/personal-health/health-monitoring/{id}/pause`        | Pause: monitoring plan   |
| SL-API-847   | `POST /api/v1/personal-health/health-monitoring/{id}/resume`       | Resume: monitoring plan  |
| SL-API-848   | `POST /api/v1/personal-health/health-monitoring/{id}/end`          | End: monitoring plan     |
| SL-API-849   | `POST /api/v1/personal-health/health-monitoring/{id}/measurements` | Create measurements      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PreventiveHealth

Implementation boundary: `services/api/app/Modules/PersonalHealth/PreventiveHealth`.
Owned table definitions: preventive_health_plans (SL-DB-037)

| Operation ID | Method/path                                                    | Purpose                          |
| ------------ | -------------------------------------------------------------- | -------------------------------- |
| SL-API-118   | `GET /api/v1/personal-health/preventive-health`                | List scoped records              |
| SL-API-119   | `GET /api/v1/personal-health/preventive-health/{id}`           | Read scoped record               |
| SL-API-850   | `POST /api/v1/personal-health/preventive-health`               | Create a preventive health plan  |
| SL-API-851   | `POST /api/v1/personal-health/preventive-health/{id}/complete` | Complete: preventive health plan |
| SL-API-852   | `POST /api/v1/personal-health/preventive-health/{id}/decline`  | Decline: preventive health plan  |
| SL-API-853   | `POST /api/v1/personal-health/preventive-health/{id}/cancel`   | Cancel: preventive health plan   |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MaternalHealth

Implementation boundary: `services/api/app/Modules/PersonalHealth/MaternalHealth`.
Owned table definitions: maternal_health_episodes (SL-DB-038)

| Operation ID | Method/path                                                  | Purpose                           |
| ------------ | ------------------------------------------------------------ | --------------------------------- |
| SL-API-120   | `GET /api/v1/personal-health/maternal-health`                | List scoped records               |
| SL-API-121   | `GET /api/v1/personal-health/maternal-health/{id}`           | Read scoped record                |
| SL-API-854   | `POST /api/v1/personal-health/maternal-health`               | Create a maternal health episode  |
| SL-API-855   | `POST /api/v1/personal-health/maternal-health/{id}/complete` | Complete: maternal health episode |
| SL-API-856   | `POST /api/v1/personal-health/maternal-health/{id}/end`      | End: maternal health episode      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FamilyHealth

Implementation boundary: `services/api/app/Modules/PersonalHealth/FamilyHealth`.
Owned table definitions: No own table. Uses patient_relationships (SL-DB-022).

Patient-facing family-member and access views over `HealthcareNetwork/PatientRelationships`, which owns every relationship change. A family relationship does not itself grant clinical record access or consent; clinical authorization and consent remain independently enforced. Family policy and the API contract remain pending owner approval; the operations below are planned inventory, not approved contracts. See [MO-07](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                               | Purpose                          |
| ------------ | ----------------------------------------- | -------------------------------- |
| SL-API-122   | `GET /api/v1/family-members`              | List scoped records              |
| SL-API-123   | `GET /api/v1/family-members/{id}`         | Read scoped record               |
| SL-API-124   | `POST /api/v1/family-members`             | Create authorized record/request |
| SL-API-125   | `POST /api/v1/family-members/{id}/revoke` | {id}/revoke                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
