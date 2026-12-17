# Diagnostics — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## TestCatalog

Implementation boundary: `services/api/app/Modules/Diagnostics/TestCatalog`.
Owned table definitions: test_catalog (SL-DB-070), test_offerings (SL-DB-075)

| Operation ID | Method/path                       | Purpose                           |
| ------------ | --------------------------------- | --------------------------------- |
| SL-API-234   | `GET /api/v1/test-catalog`        | List scoped records               |
| SL-API-235   | `GET /api/v1/test-catalog/{id}`   | Read scoped record                |
| SL-API-236   | `POST /api/v1/test-catalog`       | Create authorized record/request  |
| SL-API-237   | `PATCH /api/v1/test-catalog/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DiagnosticOrders

Implementation boundary: `services/api/app/Modules/Diagnostics/DiagnosticOrders`.
Owned table definitions: diagnostic_orders (SL-DB-071), diagnostic_order_items (SL-DB-072)

| Operation ID | Method/path                                  | Purpose                          |
| ------------ | -------------------------------------------- | -------------------------------- |
| SL-API-238   | `GET /api/v1/diagnostic-orders`              | List scoped records              |
| SL-API-239   | `GET /api/v1/diagnostic-orders/{id}`         | Read scoped record               |
| SL-API-240   | `POST /api/v1/diagnostic-orders`             | Create authorized record/request |
| SL-API-241   | `POST /api/v1/diagnostic-orders/{id}/cancel` | {id}/cancel                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Laboratory

Implementation boundary: `services/api/app/Modules/Diagnostics/Laboratory`.
Owned table definitions: laboratory_work_items (SL-DB-076)

| Operation ID | Method/path                                              | Purpose                             |
| ------------ | -------------------------------------------------------- | ----------------------------------- |
| SL-API-242   | `GET /api/v1/diagnostics/laboratory`                     | List scoped records                 |
| SL-API-243   | `GET /api/v1/diagnostics/laboratory/{id}`                | Read scoped record                  |
| SL-API-244   | `POST /api/v1/diagnostics/laboratory`                    | Create authorized record/request    |
| SL-API-861   | `POST /api/v1/diagnostics/laboratory/{id}/start`         | Start: laboratory work item         |
| SL-API-862   | `POST /api/v1/diagnostics/laboratory/{id}/submit-review` | Submit review: laboratory work item |
| SL-API-863   | `POST /api/v1/diagnostics/laboratory/{id}/complete`      | Complete: laboratory work item      |
| SL-API-864   | `POST /api/v1/diagnostics/laboratory/{id}/cancel`        | Cancel: laboratory work item        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Imaging

Implementation boundary: `services/api/app/Modules/Diagnostics/Imaging`.
Owned table definitions: imaging_studies (SL-DB-077)

| Operation ID | Method/path                                            | Purpose                          |
| ------------ | ------------------------------------------------------ | -------------------------------- |
| SL-API-245   | `GET /api/v1/diagnostics/imaging`                      | List scoped records              |
| SL-API-246   | `GET /api/v1/diagnostics/imaging/{id}`                 | Read scoped record               |
| SL-API-247   | `POST /api/v1/diagnostics/imaging`                     | Create authorized record/request |
| SL-API-865   | `POST /api/v1/diagnostics/imaging/{id}/make-available` | Make available: imaging study    |
| SL-API-866   | `POST /api/v1/diagnostics/imaging/{id}/report`         | Report: imaging study            |
| SL-API-867   | `POST /api/v1/diagnostics/imaging/{id}/cancel`         | Cancel: imaging study            |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## SpecimenManagement

Implementation boundary: `services/api/app/Modules/Diagnostics/SpecimenManagement`.
Owned table definitions: specimens (SL-DB-078)

| Operation ID | Method/path                                                 | Purpose                          |
| ------------ | ----------------------------------------------------------- | -------------------------------- |
| SL-API-248   | `GET /api/v1/diagnostics/specimen-management`               | List scoped records              |
| SL-API-249   | `GET /api/v1/diagnostics/specimen-management/{id}`          | Read scoped record               |
| SL-API-250   | `POST /api/v1/diagnostics/specimen-management`              | Create authorized record/request |
| SL-API-868   | `POST /api/v1/diagnostics/specimen-management/{id}/collect` | Collect: specimen                |
| SL-API-869   | `POST /api/v1/diagnostics/specimen-management/{id}/receive` | Receive: specimen                |
| SL-API-870   | `POST /api/v1/diagnostics/specimen-management/{id}/reject`  | Reject: specimen                 |
| SL-API-871   | `POST /api/v1/diagnostics/specimen-management/{id}/discard` | Discard: specimen                |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DiagnosticProcessing

Implementation boundary: `services/api/app/Modules/Diagnostics/DiagnosticProcessing`.
Owned table definitions: diagnostic_processing_events (SL-DB-079)

| Operation ID | Method/path                                          | Purpose                          |
| ------------ | ---------------------------------------------------- | -------------------------------- |
| SL-API-251   | `GET /api/v1/diagnostics/diagnostic-processing`      | List scoped records              |
| SL-API-252   | `GET /api/v1/diagnostics/diagnostic-processing/{id}` | Read scoped record               |
| SL-API-253   | `POST /api/v1/diagnostics/diagnostic-processing`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DiagnosticResults

Implementation boundary: `services/api/app/Modules/Diagnostics/DiagnosticResults`.
Owned table definitions: diagnostic_reports (SL-DB-073), diagnostic_result_items (SL-DB-074), result_acknowledgements (SL-DB-263)

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-254   | `GET /api/v1/diagnostic-results`                  | List scoped records              |
| SL-API-255   | `GET /api/v1/diagnostic-results/{id}`             | Read scoped record               |
| SL-API-256   | `POST /api/v1/diagnostic-results`                 | Create authorized record/request |
| SL-API-257   | `POST /api/v1/diagnostic-results/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DiagnosticReports

Implementation boundary: `services/api/app/Modules/Diagnostics/DiagnosticReports`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-258   | `GET /api/v1/diagnostics/diagnostic-reports`      | List scoped records              |
| SL-API-259   | `GET /api/v1/diagnostics/diagnostic-reports/{id}` | Read scoped record               |
| SL-API-260   | `POST /api/v1/diagnostics/diagnostic-reports`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DiagnosticQuality

Implementation boundary: `services/api/app/Modules/Diagnostics/DiagnosticQuality`.
Owned table definitions: diagnostic_quality_reviews (SL-DB-080)

| Operation ID | Method/path                                       | Purpose                            |
| ------------ | ------------------------------------------------- | ---------------------------------- |
| SL-API-261   | `GET /api/v1/diagnostics/diagnostic-quality`      | List scoped records                |
| SL-API-262   | `GET /api/v1/diagnostics/diagnostic-quality/{id}` | Read scoped record                 |
| SL-API-872   | `POST /api/v1/diagnostics/diagnostic-quality`     | Create a diagnostic quality review |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
