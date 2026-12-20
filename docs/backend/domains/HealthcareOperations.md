# HealthcareOperations — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Implementation status, 19 December 2026

The owner approved 43 state-change operations, SL-API-873 to SL-API-915, across 13 of the 18 modules below. Those 43 are implemented, served and tested. The read and create operations that were not approved are not implemented, and no generic CRUD was inferred for them.

### Served modules and approved state changes

| Module                  | Served operations | Approved state changes                                                                                         |
| ----------------------- | ----------------- | -------------------------------------------------------------------------------------------------------------- |
| OutpatientManagement    | 6                 | SL-API-873 to 875 (start, complete, cancel)                                                                    |
| InpatientManagement     | 5                 | SL-API-876, SL-API-877 (discharge, cancel)                                                                     |
| AdmissionManagement     | 7                 | SL-API-878 to 881 (approve, decline, admit, cancel)                                                            |
| DischargeManagement     | 5                 | SL-API-882, SL-API-883 (amend, approve)                                                                        |
| TransferManagement      | 7                 | SL-API-884 to 887 (accept, decline, complete, cancel)                                                          |
| QueueManagement         | 8                 | SL-API-888 to 892 (call, start, complete, skip, cancel)                                                        |
| BedManagement           | 6                 | SL-API-893 to 895 (change, assign, release)                                                                    |
| WardManagement          | 4                 | SL-API-896 (change)                                                                                            |
| NursingManagement       | 4                 | SL-API-897 (amendment)                                                                                         |
| EmergencyManagement     | 5                 | SL-API-898, SL-API-899 (start, complete)                                                                       |
| CriticalCare            | 4                 | SL-API-900 (end)                                                                                               |
| OperatingRoomManagement | 8                 | SL-API-901 to 906 (confirm, start, complete, cancel, create room, change room)                                 |
| BloodServices           | 13                | SL-API-907 to 915 (match, issue, complete, cancel, create unit, release unit, discard unit, transfuse, return) |

InstitutionalManagement, WorkforceManagement, FacilityManagement and EquipmentManagement are not served: none of their operations were approved, so no route, model or table was created for them.

### Persistence

One migration creates the 18 tables for the domain: `services/api/database/migrations/2026_12_19_000003_create_healthcare_operations_tables.php`. Every table uses a UUID primary key, named foreign keys, indexes for the scoped read paths, uniqueness rules where a record may exist only once, and PostgreSQL check constraints for the legal status values.

### Access and isolation

Every route requires an authenticated session. Reads and writes are scoped to the workspace, and where a record names a facility, patient record, encounter or inpatient stay, the request must also name that record and it must belong to the same workspace and facility. A provider may act only on records inside the workspaces their membership covers; a workspace manager may act on the whole workspace; an outsider is refused, and a record in another workspace is not found rather than reported as forbidden.

The shared clinical services live in `services/api/app/Shared/Clinical`: `FacilityScope` resolves the owning organisation of a facility through `HealthcareOrganization`, `RecordScope` resolves the patient record and encounter behind a clinical row, and `WorkspaceClinicalAccess` decides whether the caller may reach the workspace.

### Legal transitions

Fifteen status enums implement `App\Shared\Contracts\StepStatus`, and every one accepts only the states the migration allows. A state change that is not legal for the current status is refused, and a change that carries a stale `version` is refused with HTTP 409 rather than applied.

Bed occupancy is held by an open `bed_assignments` row. Assigning a bed does not change the bed's condition. Releasing a bed closes the assignment and moves the bed to `cleaning`. The legal bed transitions are:

| From          | To                                   |
| ------------- | ------------------------------------ |
| `available`   | `cleaning`, `maintenance`, `closed`  |
| `cleaning`    | `available`, `maintenance`, `closed` |
| `maintenance` | `available`, `closed`                |
| `closed`      | none; the state is terminal          |

Nursing-note amendments are held in `nursing_notes.amends_note_id`, a nullable self-reference, so an amendment keeps its parent rather than replacing it.

Blood services follow the crossmatch, not the unit, once matched. Matching reserves an available blood unit. Issuing, transfusion and return all use the crossmatch's own version. Returning a reserved or issued unit makes that unit available again, and `BloodUnitStatus` permits `issued` to move to `available`.

### Contracts, client and tests

`packages/contracts/src/types/healthcare-operations.ts` holds the resource types and the status unions for all 43 operations and is exported from the package index. `packages/api-client/src/endpoints/healthcare-operations/` holds 13 endpoint groups, registered as `client.healthcareOperations` on `ApiClient`, covering the URL, method, API version and request body of every served route.

`docs/api/API_CONTRACTS.md` lists all 69 HealthcareOperations routes. `RouteClientParityTest` carries 69 HealthcareOperations cases and the documented contract parity test passes in both directions for them, with the five new placeholders `{reportId}`, `{actionId}`, `{roomId}`, `{unitId}` and `{crossmatchId}` substituted.

`packages/api-client/tests/healthcare-operations.test.ts` holds 17 client tests. The Laravel suite `services/api/tests/Feature/HealthcareOperations/HealthcareOperationsTransitionsTest.php` holds the journey tests: 42 tests and 239 assertions, all passing.

### Verification on the working tree

| Check                                           | Result                                                                   |
| ----------------------------------------------- | ------------------------------------------------------------------------ |
| HealthcareOperations PHP syntax                 | 173 files linted, 0 failures                                             |
| Product inventory                               | 3 of 3 passed                                                            |
| Route and client parity                         | 716 passed, 1286 assertions                                              |
| Contract schema parity and contract conformance | passed                                                                   |
| API-client tests                                | 5 files passed, 39 tests passed, including 17 HealthcareOperations tests |
| Contracts tests                                 | 2 files passed, 7 tests passed                                           |
| Contracts and API-client type checks            | no compiler errors                                                       |
| Documented contract parity                      | 718 passed, 1 failed, 1129 assertions                                    |
| Workspace type check                            | 10 of 10 tasks passed                                                    |
| Native integration suite                        | 31 of 31 passed                                                          |
| Full Laravel suite                              | 55 failed, 41 skipped, 2079 passed, 10269 assertions                     |

The single documented-contract failure is pre-existing and unrelated: `SL-API-590 GET api/v1/intelligence/ai-settings` is served by `App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController` while the contract expects the Intelligence module. The full Laravel suite has the same 55 failures as the baseline, confirmed by a JUnit comparison; no failure was introduced or fixed by this work.

### Open items

The migration was validated against SQLite in memory only. Applying it to the hosted PostgreSQL database was blocked because the application role may not read or write the `migrations` table, so it must be applied in an environment that permits that. The 13 modules remain `partial` in their module plans, because each one's create operation was not among the approved state changes. The create paths, and the four unserved modules, need a separate approval.

`EncounterFactory` and `ProfessionalFactory` remain unimplemented scaffold stubs. Browser journeys, hosted PostgreSQL parity and independent clinical review are not established by this evidence.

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

Module contract for SL-API-876: the body carries `version` and an optional `dischargeType`, one of `home`, `hospital`, `transfer`, `self`, `cancelled`. The database rule `inpatient_stays_discharge_state_check` requires a discharged stay to record when the patient left, so a discharge always sets `dischargedAt`.

Module contract for SL-API-877: the body carries `version`. A cancelled stay records only how it ended, because the patient never left, so `dischargedAt` stays empty.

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

Module contract for SL-API-880: the body carries `version` and `stayId`. The stay named must belong to the same patient and the same workspace as the request, otherwise the admission is refused with 409. The database rule `admission_requests_admitted_check` requires an admitted request to name its stay, so the stay is the record of the admission.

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
