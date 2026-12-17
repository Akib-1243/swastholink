# MedicationManagement — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## MedicationCatalog

Implementation boundary: `services/api/app/Modules/MedicationManagement/MedicationCatalog`.
Owned table definitions: medication_catalog (SL-DB-083)

| Operation ID | Method/path                                                   | Purpose                           |
| ------------ | ------------------------------------------------------------- | --------------------------------- |
| SL-API-263   | `GET /api/v1/medication-management/medication-catalog`        | List scoped records               |
| SL-API-264   | `GET /api/v1/medication-management/medication-catalog/{id}`   | Read scoped record                |
| SL-API-265   | `POST /api/v1/medication-management/medication-catalog`       | Create authorized record/request  |
| SL-API-266   | `PATCH /api/v1/medication-management/medication-catalog/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Prescriptions

Implementation boundary: `services/api/app/Modules/MedicationManagement/Prescriptions`.
Owned table definitions: prescriptions (SL-DB-081), prescription_items (SL-DB-082)

| Operation ID | Method/path                                  | Purpose                          |
| ------------ | -------------------------------------------- | -------------------------------- |
| SL-API-267   | `GET /api/v1/prescriptions`                  | List scoped records              |
| SL-API-268   | `GET /api/v1/prescriptions/{id}`             | Read scoped record               |
| SL-API-269   | `POST /api/v1/prescriptions`                 | Create authorized record/request |
| SL-API-270   | `POST /api/v1/prescriptions/{id}/amendments` | {id}/amendments                  |
| SL-API-271   | `POST /api/v1/prescriptions/{id}/cancel`     | {id}/cancel                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicationDispensing

Implementation boundary: `services/api/app/Modules/MedicationManagement/MedicationDispensing`.
Owned table definitions: medication_dispenses (SL-DB-084)

| Operation ID | Method/path                                                                   | Purpose                             |
| ------------ | ----------------------------------------------------------------------------- | ----------------------------------- |
| SL-API-272   | `GET /api/v1/medication-management/medication-dispensing`                     | List scoped records                 |
| SL-API-273   | `GET /api/v1/medication-management/medication-dispensing/{id}`                | Read scoped record                  |
| SL-API-274   | `POST /api/v1/medication-management/medication-dispensing`                    | Create authorized record/request    |
| SL-API-822   | `POST /api/v1/medication-management/medication-dispensing/{id}/return`        | Record returned medicine            |
| SL-API-823   | `POST /api/v1/medication-management/medication-dispensing/{id}/mark-in-error` | Mark a dispense as entered in error |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicationAdministration

Implementation boundary: `services/api/app/Modules/MedicationManagement/MedicationAdministration`.
Owned table definitions: medication_administrations (SL-DB-085)

| Operation ID | Method/path                                                                       | Purpose                                |
| ------------ | --------------------------------------------------------------------------------- | -------------------------------------- |
| SL-API-275   | `GET /api/v1/medication-management/medication-administration`                     | List scoped records                    |
| SL-API-276   | `GET /api/v1/medication-management/medication-administration/{id}`                | Read scoped record                     |
| SL-API-277   | `POST /api/v1/medication-management/medication-administration`                    | Create authorized record/request       |
| SL-API-824   | `POST /api/v1/medication-management/medication-administration/{id}/give`          | Record that a planned dose was given   |
| SL-API-825   | `POST /api/v1/medication-management/medication-administration/{id}/miss`          | Mark a dose as missed                  |
| SL-API-826   | `POST /api/v1/medication-management/medication-administration/{id}/refuse`        | Record that the patient refused a dose |
| SL-API-827   | `POST /api/v1/medication-management/medication-administration/{id}/mark-in-error` | Mark a dose as entered in error        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicationReconciliation

Implementation boundary: `services/api/app/Modules/MedicationManagement/MedicationReconciliation`.
Owned table definitions: medication_reconciliations (SL-DB-086), medication_reconciliation_items (SL-DB-264)

| Operation ID | Method/path                                                                    | Purpose                          |
| ------------ | ------------------------------------------------------------------------------ | -------------------------------- |
| SL-API-278   | `GET /api/v1/medication-management/medication-reconciliation`                  | List scoped records              |
| SL-API-279   | `GET /api/v1/medication-management/medication-reconciliation/{id}`             | Read scoped record               |
| SL-API-280   | `POST /api/v1/medication-management/medication-reconciliation`                 | Create authorized record/request |
| SL-API-828   | `POST /api/v1/medication-management/medication-reconciliation/{id}/amendments` | Correct a medicine review        |
| SL-API-829   | `POST /api/v1/medication-management/medication-reconciliation/{id}/complete`   | Complete a medicine review       |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicationSafety

Implementation boundary: `services/api/app/Modules/MedicationManagement/MedicationSafety`.
Owned table definitions: medication_safety_reviews (SL-DB-087)

| Operation ID | Method/path                                                          | Purpose                                |
| ------------ | -------------------------------------------------------------------- | -------------------------------------- |
| SL-API-281   | `GET /api/v1/medication-management/medication-safety`                | List scoped records                    |
| SL-API-282   | `GET /api/v1/medication-management/medication-safety/{id}`           | Read scoped record                     |
| SL-API-283   | `POST /api/v1/medication-management/medication-safety`               | Create authorized record/request       |
| SL-API-830   | `POST /api/v1/medication-management/medication-safety/{id}/accept`   | Agree with a safety alert              |
| SL-API-831   | `POST /api/v1/medication-management/medication-safety/{id}/override` | Keep the prescription despite an alert |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Refills

Implementation boundary: `services/api/app/Modules/MedicationManagement/Refills`.
Owned table definitions: refill_requests (SL-DB-088)

| Operation ID | Method/path                                               | Purpose                          |
| ------------ | --------------------------------------------------------- | -------------------------------- |
| SL-API-284   | `GET /api/v1/medication-management/refills`               | List scoped records              |
| SL-API-285   | `GET /api/v1/medication-management/refills/{id}`          | Read scoped record               |
| SL-API-286   | `POST /api/v1/medication-management/refills`              | Create authorized record/request |
| SL-API-832   | `POST /api/v1/medication-management/refills/{id}/approve` | Approve a refill                 |
| SL-API-833   | `POST /api/v1/medication-management/refills/{id}/decline` | Decline a refill                 |
| SL-API-834   | `POST /api/v1/medication-management/refills/{id}/cancel`  | Cancel an own refill request     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
