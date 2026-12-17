# Governance — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Policies

Implementation boundary: `services/api/app/Modules/Governance/Policies`.
Owned table definitions: governance_policies (SL-DB-210)

| Operation ID | Method/path                                     | Purpose                           |
| ------------ | ----------------------------------------------- | --------------------------------- |
| SL-API-626   | `GET /api/v1/governance/policies`               | List scoped records               |
| SL-API-627   | `GET /api/v1/governance/policies/{id}`          | Read scoped record                |
| SL-API-628   | `POST /api/v1/governance/policies`              | Create authorized record/request  |
| SL-API-629   | `PATCH /api/v1/governance/policies/{id}`        | Update allowlisted mutable fields |
| SL-API-1025  | `POST /api/v1/governance/policies/{id}/approve` | Approve: governance policy        |
| SL-API-1026  | `POST /api/v1/governance/policies/{id}/retire`  | Retire: governance policy         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Compliance

Implementation boundary: `services/api/app/Modules/Governance/Compliance`.
Owned table definitions: compliance_assessments (SL-DB-211)

| Operation ID | Method/path                                | Purpose                           |
| ------------ | ------------------------------------------ | --------------------------------- |
| SL-API-630   | `GET /api/v1/governance/compliance`        | List scoped records               |
| SL-API-631   | `GET /api/v1/governance/compliance/{id}`   | Read scoped record                |
| SL-API-632   | `POST /api/v1/governance/compliance`       | Create authorized record/request  |
| SL-API-633   | `PATCH /api/v1/governance/compliance/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Assurance

Implementation boundary: `services/api/app/Modules/Governance/Assurance`.
Owned table definitions: assurance_reviews (SL-DB-212)

| Operation ID | Method/path                             | Purpose                          |
| ------------ | --------------------------------------- | -------------------------------- |
| SL-API-634   | `GET /api/v1/governance/assurance`      | List scoped records              |
| SL-API-635   | `GET /api/v1/governance/assurance/{id}` | Read scoped record               |
| SL-API-636   | `POST /api/v1/governance/assurance`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## QualityManagement

Implementation boundary: `services/api/app/Modules/Governance/QualityManagement`.
Owned table definitions: quality_events (SL-DB-213), corrective_actions (SL-DB-277)

| Operation ID | Method/path                                                              | Purpose                          |
| ------------ | ------------------------------------------------------------------------ | -------------------------------- |
| SL-API-637   | `GET /api/v1/governance/quality-management`                              | List scoped records              |
| SL-API-638   | `GET /api/v1/governance/quality-management/{id}`                         | Read scoped record               |
| SL-API-639   | `POST /api/v1/governance/quality-management`                             | Create authorized record/request |
| SL-API-1027  | `POST /api/v1/governance/quality-management/{id}/review`                 | Review: quality event            |
| SL-API-1028  | `POST /api/v1/governance/quality-management/{id}/close`                  | Close: quality event             |
| SL-API-1029  | `POST /api/v1/governance/quality-management/{id}/actions`                | Create actions                   |
| SL-API-1030  | `POST /api/v1/governance/quality-management/actions/{actionId}/complete` | Complete: actions                |
| SL-API-1031  | `POST /api/v1/governance/quality-management/actions/{actionId}/verify`   | Verify: actions                  |
| SL-API-1032  | `POST /api/v1/governance/quality-management/actions/{actionId}/cancel`   | Cancel: actions                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## RiskManagement

Implementation boundary: `services/api/app/Modules/Governance/RiskManagement`.
Owned table definitions: risk_register (SL-DB-214)

| Operation ID | Method/path                                           | Purpose                          |
| ------------ | ----------------------------------------------------- | -------------------------------- |
| SL-API-640   | `GET /api/v1/governance/risk-management`              | List scoped records              |
| SL-API-641   | `GET /api/v1/governance/risk-management/{id}`         | Read scoped record               |
| SL-API-642   | `POST /api/v1/governance/risk-management`             | Create authorized record/request |
| SL-API-1033  | `POST /api/v1/governance/risk-management/{id}/accept` | Accept: risk                     |
| SL-API-1034  | `POST /api/v1/governance/risk-management/{id}/reduce` | Reduce: risk                     |
| SL-API-1035  | `POST /api/v1/governance/risk-management/{id}/close`  | Close: risk                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ClinicalSafety

Implementation boundary: `services/api/app/Modules/Governance/ClinicalSafety`.
Owned table definitions: clinical_safety_cases (SL-DB-215)

| Operation ID | Method/path                                            | Purpose                          |
| ------------ | ------------------------------------------------------ | -------------------------------- |
| SL-API-643   | `GET /api/v1/governance/clinical-safety`               | List scoped records              |
| SL-API-644   | `GET /api/v1/governance/clinical-safety/{id}`          | Read scoped record               |
| SL-API-645   | `POST /api/v1/governance/clinical-safety`              | Create authorized record/request |
| SL-API-1036  | `POST /api/v1/governance/clinical-safety/{id}/submit`  | Submit: clinical safety case     |
| SL-API-1037  | `POST /api/v1/governance/clinical-safety/{id}/approve` | Approve: clinical safety case    |
| SL-API-1038  | `POST /api/v1/governance/clinical-safety/{id}/close`   | Close: clinical safety case      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## IncidentManagement

Implementation boundary: `services/api/app/Modules/Governance/IncidentManagement`.
Owned table definitions: incidents (SL-DB-216)

| Operation ID | Method/path                                                | Purpose                          |
| ------------ | ---------------------------------------------------------- | -------------------------------- |
| SL-API-646   | `GET /api/v1/governance/incident-management`               | List scoped records              |
| SL-API-647   | `GET /api/v1/governance/incident-management/{id}`          | Read scoped record               |
| SL-API-648   | `POST /api/v1/governance/incident-management`              | Create authorized record/request |
| SL-API-1039  | `POST /api/v1/governance/incident-management/{id}/contain` | Contain: incident                |
| SL-API-1040  | `POST /api/v1/governance/incident-management/{id}/close`   | Close: incident                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AIGovernance

Implementation boundary: `services/api/app/Modules/Governance/AIGovernance`.
Owned table definitions: ai_governance_reviews (SL-DB-217)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-649   | `GET /api/v1/governance/ai-governance`      | List scoped records              |
| SL-API-650   | `GET /api/v1/governance/ai-governance/{id}` | Read scoped record               |
| SL-API-651   | `POST /api/v1/governance/ai-governance`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Complaints

Implementation boundary: `services/api/app/Modules/Governance/Complaints`.
Owned table definitions: complaints (SL-DB-218)

| Operation ID | Method/path                                      | Purpose                          |
| ------------ | ------------------------------------------------ | -------------------------------- |
| SL-API-652   | `GET /api/v1/governance/complaints`              | List scoped records              |
| SL-API-653   | `GET /api/v1/governance/complaints/{id}`         | Read scoped record               |
| SL-API-654   | `POST /api/v1/governance/complaints`             | Create authorized record/request |
| SL-API-1041  | `POST /api/v1/governance/complaints/{id}/review` | Review: complaint                |
| SL-API-1042  | `POST /api/v1/governance/complaints/{id}/answer` | Answer: complaint                |
| SL-API-1043  | `POST /api/v1/governance/complaints/{id}/close`  | Close: complaint                 |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Disputes

Implementation boundary: `services/api/app/Modules/Governance/Disputes`.
Owned table definitions: disputes (SL-DB-219)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-655   | `GET /api/v1/governance/disputes`               | List scoped records              |
| SL-API-656   | `GET /api/v1/governance/disputes/{id}`          | Read scoped record               |
| SL-API-657   | `POST /api/v1/governance/disputes`              | Create authorized record/request |
| SL-API-1044  | `POST /api/v1/governance/disputes/{id}/review`  | Review: dispute                  |
| SL-API-1045  | `POST /api/v1/governance/disputes/{id}/resolve` | Resolve: dispute                 |
| SL-API-1046  | `POST /api/v1/governance/disputes/{id}/reject`  | Reject: dispute                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
