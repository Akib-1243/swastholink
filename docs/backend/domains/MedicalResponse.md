# MedicalResponse — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## ResponseRequests

Implementation boundary: `services/api/app/Modules/MedicalResponse/ResponseRequests`.
Owned table definitions: response_requests (SL-DB-109)

| Operation ID | Method/path                                                   | Purpose                          |
| ------------ | ------------------------------------------------------------- | -------------------------------- |
| SL-API-346   | `GET /api/v1/medical-response/response-requests`              | List scoped records              |
| SL-API-347   | `GET /api/v1/medical-response/response-requests/{id}`         | Read scoped record               |
| SL-API-348   | `POST /api/v1/medical-response/response-requests`             | Create authorized record/request |
| SL-API-349   | `POST /api/v1/medical-response/response-requests/{id}/cancel` | {id}/cancel                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Dispatch

Implementation boundary: `services/api/app/Modules/MedicalResponse/Dispatch`.
Owned table definitions: dispatch_events (SL-DB-110)

| Operation ID | Method/path                                          | Purpose             |
| ------------ | ---------------------------------------------------- | ------------------- |
| SL-API-350   | `GET /api/v1/medical-response/dispatch`              | List scoped records |
| SL-API-351   | `GET /api/v1/medical-response/dispatch/{id}`         | Read scoped record  |
| SL-API-352   | `POST /api/v1/medical-response/dispatch/assignments` | assignments         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ActiveResponses

Implementation boundary: `services/api/app/Modules/MedicalResponse/ActiveResponses`.
Owned table definitions: active_responses (SL-DB-111)

| Operation ID | Method/path                                          | Purpose                          |
| ------------ | ---------------------------------------------------- | -------------------------------- |
| SL-API-353   | `GET /api/v1/medical-response/active-responses`      | List scoped records              |
| SL-API-354   | `GET /api/v1/medical-response/active-responses/{id}` | Read scoped record               |
| SL-API-355   | `POST /api/v1/medical-response/active-responses`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ResponseAssignments

Implementation boundary: `services/api/app/Modules/MedicalResponse/ResponseAssignments`.
Owned table definitions: response_assignments (SL-DB-113)

| Operation ID | Method/path                                              | Purpose                          |
| ------------ | -------------------------------------------------------- | -------------------------------- |
| SL-API-356   | `GET /api/v1/medical-response/response-assignments`      | List scoped records              |
| SL-API-357   | `GET /api/v1/medical-response/response-assignments/{id}` | Read scoped record               |
| SL-API-358   | `POST /api/v1/medical-response/response-assignments`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ResponseIncidents

Implementation boundary: `services/api/app/Modules/MedicalResponse/ResponseIncidents`.
Owned table definitions: response_incidents (SL-DB-114)

| Operation ID | Method/path                                            | Purpose                          |
| ------------ | ------------------------------------------------------ | -------------------------------- |
| SL-API-359   | `GET /api/v1/medical-response/response-incidents`      | List scoped records              |
| SL-API-360   | `GET /api/v1/medical-response/response-incidents/{id}` | Read scoped record               |
| SL-API-361   | `POST /api/v1/medical-response/response-incidents`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PrehospitalCare

Implementation boundary: `services/api/app/Modules/MedicalResponse/PrehospitalCare`.
Owned table definitions: prehospital_records (SL-DB-115)

| Operation ID | Method/path                                          | Purpose                          |
| ------------ | ---------------------------------------------------- | -------------------------------- |
| SL-API-362   | `GET /api/v1/medical-response/prehospital-care`      | List scoped records              |
| SL-API-363   | `GET /api/v1/medical-response/prehospital-care/{id}` | Read scoped record               |
| SL-API-364   | `POST /api/v1/medical-response/prehospital-care`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicalTransfers

Implementation boundary: `services/api/app/Modules/MedicalResponse/MedicalTransfers`.
Owned table definitions: medical_transfers (SL-DB-116)

| Operation ID | Method/path                                           | Purpose                          |
| ------------ | ----------------------------------------------------- | -------------------------------- |
| SL-API-365   | `GET /api/v1/medical-response/medical-transfers`      | List scoped records              |
| SL-API-366   | `GET /api/v1/medical-response/medical-transfers/{id}` | Read scoped record               |
| SL-API-367   | `POST /api/v1/medical-response/medical-transfers`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicalTransportation

Implementation boundary: `services/api/app/Modules/MedicalResponse/MedicalTransportation`.
Owned table definitions: medical_transport_trips (SL-DB-118)

| Operation ID | Method/path                                                | Purpose                          |
| ------------ | ---------------------------------------------------------- | -------------------------------- |
| SL-API-368   | `GET /api/v1/medical-response/medical-transportation`      | List scoped records              |
| SL-API-369   | `GET /api/v1/medical-response/medical-transportation/{id}` | Read scoped record               |
| SL-API-370   | `POST /api/v1/medical-response/medical-transportation`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicalHandovers

Implementation boundary: `services/api/app/Modules/MedicalResponse/MedicalHandovers`.
Owned table definitions: medical_handovers (SL-DB-119)

| Operation ID | Method/path                                           | Purpose                          |
| ------------ | ----------------------------------------------------- | -------------------------------- |
| SL-API-371   | `GET /api/v1/medical-response/medical-handovers`      | List scoped records              |
| SL-API-372   | `GET /api/v1/medical-response/medical-handovers/{id}` | Read scoped record               |
| SL-API-373   | `POST /api/v1/medical-response/medical-handovers`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Responders

Implementation boundary: `services/api/app/Modules/MedicalResponse/Responders`.
Owned table definitions: responders (SL-DB-112)

| Operation ID | Method/path                                    | Purpose                          |
| ------------ | ---------------------------------------------- | -------------------------------- |
| SL-API-374   | `GET /api/v1/medical-response/responders`      | List scoped records              |
| SL-API-375   | `GET /api/v1/medical-response/responders/{id}` | Read scoped record               |
| SL-API-376   | `POST /api/v1/medical-response/responders`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FleetManagement

Implementation boundary: `services/api/app/Modules/MedicalResponse/FleetManagement`.
Owned table definitions: fleet_vehicles (SL-DB-117)

| Operation ID | Method/path                                            | Purpose                           |
| ------------ | ------------------------------------------------------ | --------------------------------- |
| SL-API-377   | `GET /api/v1/medical-response/fleet-management`        | List scoped records               |
| SL-API-378   | `GET /api/v1/medical-response/fleet-management/{id}`   | Read scoped record                |
| SL-API-379   | `POST /api/v1/medical-response/fleet-management`       | Create authorized record/request  |
| SL-API-380   | `PATCH /api/v1/medical-response/fleet-management/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Coverage

Implementation boundary: `services/api/app/Modules/MedicalResponse/Coverage`.
Owned table definitions: coverage_areas (SL-DB-120)

| Operation ID | Method/path                                    | Purpose                           |
| ------------ | ---------------------------------------------- | --------------------------------- |
| SL-API-381   | `GET /api/v1/medical-response/coverage`        | List scoped records               |
| SL-API-382   | `GET /api/v1/medical-response/coverage/{id}`   | Read scoped record                |
| SL-API-383   | `POST /api/v1/medical-response/coverage`       | Create authorized record/request  |
| SL-API-384   | `PATCH /api/v1/medical-response/coverage/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Readiness

Implementation boundary: `services/api/app/Modules/MedicalResponse/Readiness`.
Owned table definitions: readiness_checks (SL-DB-121)

| Operation ID | Method/path                                   | Purpose             |
| ------------ | --------------------------------------------- | ------------------- |
| SL-API-385   | `GET /api/v1/medical-response/readiness`      | List scoped records |
| SL-API-386   | `GET /api/v1/medical-response/readiness/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
