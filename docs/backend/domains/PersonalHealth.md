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
Owned table definitions: health_monitoring_plans (SL-DB-036), health_measurements (SL-DB-259)

| Operation ID | Method/path                                          | Purpose             |
| ------------ | ---------------------------------------------------- | ------------------- |
| SL-API-116   | `GET /api/v1/personal-health/health-monitoring`      | List scoped records |
| SL-API-117   | `GET /api/v1/personal-health/health-monitoring/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PreventiveHealth

Implementation boundary: `services/api/app/Modules/PersonalHealth/PreventiveHealth`.
Owned table definitions: preventive_health_plans (SL-DB-037)

| Operation ID | Method/path                                          | Purpose             |
| ------------ | ---------------------------------------------------- | ------------------- |
| SL-API-118   | `GET /api/v1/personal-health/preventive-health`      | List scoped records |
| SL-API-119   | `GET /api/v1/personal-health/preventive-health/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MaternalHealth

Implementation boundary: `services/api/app/Modules/PersonalHealth/MaternalHealth`.
Owned table definitions: maternal_health_episodes (SL-DB-038)

| Operation ID | Method/path                                        | Purpose             |
| ------------ | -------------------------------------------------- | ------------------- |
| SL-API-120   | `GET /api/v1/personal-health/maternal-health`      | List scoped records |
| SL-API-121   | `GET /api/v1/personal-health/maternal-health/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FamilyHealth

Implementation boundary: `services/api/app/Modules/PersonalHealth/FamilyHealth`.
Owned table definitions: No own table. Uses patient_relationships (SL-DB-022).

A view over `HealthcareNetwork/PatientRelationships`, which makes every change. See [MO-07](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                               | Purpose                          |
| ------------ | ----------------------------------------- | -------------------------------- |
| SL-API-122   | `GET /api/v1/family-members`              | List scoped records              |
| SL-API-123   | `GET /api/v1/family-members/{id}`         | Read scoped record               |
| SL-API-124   | `POST /api/v1/family-members`             | Create authorized record/request |
| SL-API-125   | `POST /api/v1/family-members/{id}/revoke` | {id}/revoke                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
