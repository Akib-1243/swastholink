# HealthcareOperations — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## InstitutionalManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/InstitutionalManagement`.
Owned table definitions: institutional_profiles (SL-DB-089)

| Operation ID | Method/path                                                         | Purpose                           |
| ------------ | ------------------------------------------------------------------- | --------------------------------- |
| SL-API-287   | `GET /api/v1/healthcare-operations/institutional-management`        | List scoped records               |
| SL-API-288   | `GET /api/v1/healthcare-operations/institutional-management/{id}`   | Read scoped record                |
| SL-API-289   | `POST /api/v1/healthcare-operations/institutional-management`       | Create authorized record/request  |
| SL-API-290   | `PATCH /api/v1/healthcare-operations/institutional-management/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DepartmentManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/DepartmentManagement`.
Owned table definitions: No own table. Uses departments (SL-DB-090).

`Platform/Organizations` writes the table. See [MO-01](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                                                          | Purpose                |
| ------------ | -------------------------------------------------------------------- | ---------------------- |
| SL-API-291   | `GET /api/v1/healthcare-operations/department-management`            | Replaced by SL-API-759 |
| SL-API-292   | `GET /api/v1/platform/organizations/{id}/departments/{departmentId}` | Read one department    |
| SL-API-293   | `POST /api/v1/healthcare-operations/department-management`           | Replaced by SL-API-760 |
| SL-API-294   | `PATCH /api/v1/healthcare-operations/department-management/{id}`     | Replaced by SL-API-761 |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## OutpatientManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/OutpatientManagement`.
Owned table definitions: outpatient_visits (SL-DB-091)

| Operation ID | Method/path                                                              | Purpose                          |
| ------------ | ------------------------------------------------------------------------ | -------------------------------- |
| SL-API-295   | `GET /api/v1/healthcare-operations/outpatient-management`                | List scoped records              |
| SL-API-296   | `GET /api/v1/healthcare-operations/outpatient-management/{id}`           | Read scoped record               |
| SL-API-297   | `POST /api/v1/healthcare-operations/outpatient-management`               | Create authorized record/request |
| SL-API-873   | `POST /api/v1/healthcare-operations/outpatient-management/{id}/start`    | Start: outpatient visit          |
| SL-API-874   | `POST /api/v1/healthcare-operations/outpatient-management/{id}/complete` | Complete: outpatient visit       |
| SL-API-875   | `POST /api/v1/healthcare-operations/outpatient-management/{id}/cancel`   | Cancel: outpatient visit         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## InpatientManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/InpatientManagement`.
Owned table definitions: inpatient_stays (SL-DB-092)

| Operation ID | Method/path                                                              | Purpose                          |
| ------------ | ------------------------------------------------------------------------ | -------------------------------- |
| SL-API-298   | `GET /api/v1/healthcare-operations/inpatient-management`                 | List scoped records              |
| SL-API-299   | `GET /api/v1/healthcare-operations/inpatient-management/{id}`            | Read scoped record               |
| SL-API-300   | `POST /api/v1/healthcare-operations/inpatient-management`                | Create authorized record/request |
| SL-API-876   | `POST /api/v1/healthcare-operations/inpatient-management/{id}/discharge` | Discharge: inpatient stay        |
| SL-API-877   | `POST /api/v1/healthcare-operations/inpatient-management/{id}/cancel`    | Cancel: inpatient stay           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AdmissionManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/AdmissionManagement`.
Owned table definitions: admission_requests (SL-DB-093)

| Operation ID | Method/path                                                            | Purpose                          |
| ------------ | ---------------------------------------------------------------------- | -------------------------------- |
| SL-API-301   | `GET /api/v1/healthcare-operations/admission-management`               | List scoped records              |
| SL-API-302   | `GET /api/v1/healthcare-operations/admission-management/{id}`          | Read scoped record               |
| SL-API-303   | `POST /api/v1/healthcare-operations/admission-management`              | Create authorized record/request |
| SL-API-878   | `POST /api/v1/healthcare-operations/admission-management/{id}/approve` | Approve: admission request       |
| SL-API-879   | `POST /api/v1/healthcare-operations/admission-management/{id}/decline` | Decline: admission request       |
| SL-API-880   | `POST /api/v1/healthcare-operations/admission-management/{id}/admit`   | Admit: admission request         |
| SL-API-881   | `POST /api/v1/healthcare-operations/admission-management/{id}/cancel`  | Cancel: admission request        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DischargeManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/DischargeManagement`.
Owned table definitions: discharge_summaries (SL-DB-094)

| Operation ID | Method/path                                                            | Purpose                          |
| ------------ | ---------------------------------------------------------------------- | -------------------------------- |
| SL-API-304   | `GET /api/v1/healthcare-operations/discharge-management`               | List scoped records              |
| SL-API-305   | `GET /api/v1/healthcare-operations/discharge-management/{id}`          | Read scoped record               |
| SL-API-306   | `POST /api/v1/healthcare-operations/discharge-management`              | Create authorized record/request |
| SL-API-882   | `PATCH /api/v1/healthcare-operations/discharge-management/{id}`        | Change a discharge summary       |
| SL-API-883   | `POST /api/v1/healthcare-operations/discharge-management/{id}/approve` | Approve: discharge summary       |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## TransferManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/TransferManagement`.
Owned table definitions: patient_transfers (SL-DB-095)

| Operation ID | Method/path                                                            | Purpose                          |
| ------------ | ---------------------------------------------------------------------- | -------------------------------- |
| SL-API-307   | `GET /api/v1/healthcare-operations/transfer-management`                | List scoped records              |
| SL-API-308   | `GET /api/v1/healthcare-operations/transfer-management/{id}`           | Read scoped record               |
| SL-API-309   | `POST /api/v1/healthcare-operations/transfer-management`               | Create authorized record/request |
| SL-API-884   | `POST /api/v1/healthcare-operations/transfer-management/{id}/accept`   | Accept: patient transfer         |
| SL-API-885   | `POST /api/v1/healthcare-operations/transfer-management/{id}/decline`  | Decline: patient transfer        |
| SL-API-886   | `POST /api/v1/healthcare-operations/transfer-management/{id}/complete` | Complete: patient transfer       |
| SL-API-887   | `POST /api/v1/healthcare-operations/transfer-management/{id}/cancel`   | Cancel: patient transfer         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## QueueManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/QueueManagement`.
Owned table definitions: queue_tickets (SL-DB-096), check_in_points (SL-DB-265)

| Operation ID | Method/path                                                         | Purpose                          |
| ------------ | ------------------------------------------------------------------- | -------------------------------- |
| SL-API-310   | `GET /api/v1/healthcare-operations/queue-management`                | List scoped records              |
| SL-API-311   | `GET /api/v1/healthcare-operations/queue-management/{id}`           | Read scoped record               |
| SL-API-312   | `POST /api/v1/healthcare-operations/queue-management`               | Create authorized record/request |
| SL-API-888   | `POST /api/v1/healthcare-operations/queue-management/{id}/call`     | Call: queue ticket               |
| SL-API-889   | `POST /api/v1/healthcare-operations/queue-management/{id}/start`    | Start: queue ticket              |
| SL-API-890   | `POST /api/v1/healthcare-operations/queue-management/{id}/complete` | Complete: queue ticket           |
| SL-API-891   | `POST /api/v1/healthcare-operations/queue-management/{id}/skip`     | Skip: queue ticket               |
| SL-API-892   | `POST /api/v1/healthcare-operations/queue-management/{id}/cancel`   | Cancel: queue ticket             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## BedManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/BedManagement`.
Owned table definitions: beds (SL-DB-098), bed_assignments (SL-DB-099)

| Operation ID | Method/path                                                      | Purpose                          |
| ------------ | ---------------------------------------------------------------- | -------------------------------- |
| SL-API-313   | `GET /api/v1/healthcare-operations/bed-management`               | List scoped records              |
| SL-API-314   | `GET /api/v1/healthcare-operations/bed-management/{id}`          | Read scoped record               |
| SL-API-315   | `POST /api/v1/healthcare-operations/bed-management`              | Create authorized record/request |
| SL-API-893   | `PATCH /api/v1/healthcare-operations/bed-management/{id}`        | Change a bed                     |
| SL-API-894   | `POST /api/v1/healthcare-operations/bed-management/{id}/assign`  | Assign: bed                      |
| SL-API-895   | `POST /api/v1/healthcare-operations/bed-management/{id}/release` | Release: bed                     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## WardManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/WardManagement`.
Owned table definitions: wards (SL-DB-097)

| Operation ID | Method/path                                                | Purpose                          |
| ------------ | ---------------------------------------------------------- | -------------------------------- |
| SL-API-316   | `GET /api/v1/healthcare-operations/ward-management`        | List scoped records              |
| SL-API-317   | `GET /api/v1/healthcare-operations/ward-management/{id}`   | Read scoped record               |
| SL-API-318   | `POST /api/v1/healthcare-operations/ward-management`       | Create authorized record/request |
| SL-API-896   | `PATCH /api/v1/healthcare-operations/ward-management/{id}` | Change a ward                    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## NursingManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/NursingManagement`.
Owned table definitions: nursing_notes (SL-DB-100)

| Operation ID | Method/path                                                             | Purpose                          |
| ------------ | ----------------------------------------------------------------------- | -------------------------------- |
| SL-API-319   | `GET /api/v1/healthcare-operations/nursing-management`                  | List scoped records              |
| SL-API-320   | `GET /api/v1/healthcare-operations/nursing-management/{id}`             | Read scoped record               |
| SL-API-321   | `POST /api/v1/healthcare-operations/nursing-management`                 | Create authorized record/request |
| SL-API-897   | `POST /api/v1/healthcare-operations/nursing-management/{id}/amendments` | Amendments: nursing note         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## EmergencyManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/EmergencyManagement`.
Owned table definitions: emergency_visits (SL-DB-101)

| Operation ID | Method/path                                                             | Purpose                          |
| ------------ | ----------------------------------------------------------------------- | -------------------------------- |
| SL-API-322   | `GET /api/v1/healthcare-operations/emergency-management`                | List scoped records              |
| SL-API-323   | `GET /api/v1/healthcare-operations/emergency-management/{id}`           | Read scoped record               |
| SL-API-324   | `POST /api/v1/healthcare-operations/emergency-management`               | Create authorized record/request |
| SL-API-898   | `POST /api/v1/healthcare-operations/emergency-management/{id}/start`    | Start: emergency visit           |
| SL-API-899   | `POST /api/v1/healthcare-operations/emergency-management/{id}/complete` | Complete: emergency visit        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CriticalCare

Implementation boundary: `services/api/app/Modules/HealthcareOperations/CriticalCare`.
Owned table definitions: critical_care_stays (SL-DB-102)

| Operation ID | Method/path                                                 | Purpose                          |
| ------------ | ----------------------------------------------------------- | -------------------------------- |
| SL-API-325   | `GET /api/v1/healthcare-operations/critical-care`           | List scoped records              |
| SL-API-326   | `GET /api/v1/healthcare-operations/critical-care/{id}`      | Read scoped record               |
| SL-API-327   | `POST /api/v1/healthcare-operations/critical-care`          | Create authorized record/request |
| SL-API-900   | `POST /api/v1/healthcare-operations/critical-care/{id}/end` | End: critical care stay          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## OperatingRoomManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/OperatingRoomManagement`.
Owned table definitions: operating_rooms (SL-DB-103), operation_bookings (SL-DB-104)

| Operation ID | Method/path                                                                    | Purpose                          |
| ------------ | ------------------------------------------------------------------------------ | -------------------------------- |
| SL-API-328   | `GET /api/v1/healthcare-operations/operating-room-management`                  | List scoped records              |
| SL-API-329   | `GET /api/v1/healthcare-operations/operating-room-management/{id}`             | Read scoped record               |
| SL-API-330   | `POST /api/v1/healthcare-operations/operating-room-management`                 | Create authorized record/request |
| SL-API-901   | `POST /api/v1/healthcare-operations/operating-room-management/{id}/confirm`    | Confirm: operation booking       |
| SL-API-902   | `POST /api/v1/healthcare-operations/operating-room-management/{id}/start`      | Start: operation booking         |
| SL-API-903   | `POST /api/v1/healthcare-operations/operating-room-management/{id}/complete`   | Complete: operation booking      |
| SL-API-904   | `POST /api/v1/healthcare-operations/operating-room-management/{id}/cancel`     | Cancel: operation booking        |
| SL-API-905   | `POST /api/v1/healthcare-operations/operating-room-management/rooms`           | Create rooms                     |
| SL-API-906   | `PATCH /api/v1/healthcare-operations/operating-room-management/rooms/{roomId}` | Change rooms                     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## BloodServices

Implementation boundary: `services/api/app/Modules/HealthcareOperations/BloodServices`.
Owned table definitions: blood_units (SL-DB-105), blood_requests (SL-DB-266), blood_crossmatches (SL-DB-267)

| Operation ID | Method/path                                                                               | Purpose                          |
| ------------ | ----------------------------------------------------------------------------------------- | -------------------------------- |
| SL-API-331   | `GET /api/v1/healthcare-operations/blood-services`                                        | List scoped records              |
| SL-API-332   | `GET /api/v1/healthcare-operations/blood-services/{id}`                                   | Read scoped record               |
| SL-API-333   | `POST /api/v1/healthcare-operations/blood-services`                                       | Create authorized record/request |
| SL-API-907   | `POST /api/v1/healthcare-operations/blood-services/{id}/match`                            | Match: blood request             |
| SL-API-908   | `POST /api/v1/healthcare-operations/blood-services/{id}/issue`                            | Issue: blood request             |
| SL-API-909   | `POST /api/v1/healthcare-operations/blood-services/{id}/complete`                         | Complete: blood request          |
| SL-API-910   | `POST /api/v1/healthcare-operations/blood-services/{id}/cancel`                           | Cancel: blood request            |
| SL-API-911   | `POST /api/v1/healthcare-operations/blood-services/units`                                 | Create units                     |
| SL-API-912   | `POST /api/v1/healthcare-operations/blood-services/units/{unitId}/release`                | Release: units                   |
| SL-API-913   | `POST /api/v1/healthcare-operations/blood-services/units/{unitId}/discard`                | Discard: units                   |
| SL-API-914   | `POST /api/v1/healthcare-operations/blood-services/crossmatches/{crossmatchId}/transfuse` | Transfuse: crossmatches          |
| SL-API-915   | `POST /api/v1/healthcare-operations/blood-services/crossmatches/{crossmatchId}/return`    | Return: crossmatches             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## WorkforceManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/WorkforceManagement`.
Owned table definitions: workforce_shifts (SL-DB-106)

| Operation ID | Method/path                                                     | Purpose                           |
| ------------ | --------------------------------------------------------------- | --------------------------------- |
| SL-API-334   | `GET /api/v1/healthcare-operations/workforce-management`        | List scoped records               |
| SL-API-335   | `GET /api/v1/healthcare-operations/workforce-management/{id}`   | Read scoped record                |
| SL-API-336   | `POST /api/v1/healthcare-operations/workforce-management`       | Create authorized record/request  |
| SL-API-337   | `PATCH /api/v1/healthcare-operations/workforce-management/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FacilityManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/FacilityManagement`.
Owned table definitions: facility_maintenance (SL-DB-107)

| Operation ID | Method/path                                                    | Purpose                           |
| ------------ | -------------------------------------------------------------- | --------------------------------- |
| SL-API-338   | `GET /api/v1/healthcare-operations/facility-management`        | List scoped records               |
| SL-API-339   | `GET /api/v1/healthcare-operations/facility-management/{id}`   | Read scoped record                |
| SL-API-340   | `POST /api/v1/healthcare-operations/facility-management`       | Create authorized record/request  |
| SL-API-341   | `PATCH /api/v1/healthcare-operations/facility-management/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## EquipmentManagement

Implementation boundary: `services/api/app/Modules/HealthcareOperations/EquipmentManagement`.
Owned table definitions: equipment_assets (SL-DB-108)

| Operation ID | Method/path                                                     | Purpose                           |
| ------------ | --------------------------------------------------------------- | --------------------------------- |
| SL-API-342   | `GET /api/v1/healthcare-operations/equipment-management`        | List scoped records               |
| SL-API-343   | `GET /api/v1/healthcare-operations/equipment-management/{id}`   | Read scoped record                |
| SL-API-344   | `POST /api/v1/healthcare-operations/equipment-management`       | Create authorized record/request  |
| SL-API-345   | `PATCH /api/v1/healthcare-operations/equipment-management/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
