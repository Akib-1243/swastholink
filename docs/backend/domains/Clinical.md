# Clinical — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## PatientRecords

Implementation boundary: `services/api/app/Modules/Clinical/PatientRecords`.
Owned table definitions: patient_records (SL-DB-039), patient_record_amendments (SL-DB-260)

| Operation ID | Method/path                                    | Purpose                          |
| ------------ | ---------------------------------------------- | -------------------------------- |
| SL-API-126   | `GET /api/v1/patient-records`                  | List scoped records              |
| SL-API-127   | `GET /api/v1/patient-records/{id}`             | Read scoped record               |
| SL-API-128   | `POST /api/v1/patient-records`                 | Create authorized record/request |
| SL-API-129   | `POST /api/v1/patient-records/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Encounters

Implementation boundary: `services/api/app/Modules/Clinical/Encounters`.
Owned table definitions: encounters (SL-DB-040)

| Operation ID | Method/path                               | Purpose                                                                          |
| ------------ | ----------------------------------------- | -------------------------------------------------------------------------------- |
| SL-API-130   | `GET /api/v1/encounters`                  | List scoped records                                                              |
| SL-API-131   | `GET /api/v1/encounters/{id}`             | Read scoped record                                                               |
| SL-API-132   | `POST /api/v1/encounters`                 | Create standalone encounter or start one from a confirmed/checked-in appointment |
| SL-API-133   | `POST /api/v1/encounters/{id}/complete`   | {id}/complete                                                                    |
| SL-API-134   | `POST /api/v1/encounters/{id}/amendments` | {id}/amendments                                                                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ClinicalNotes

Implementation boundary: `services/api/app/Modules/Clinical/ClinicalNotes`.
Owned table definitions: clinical_notes (SL-DB-041)

| Operation ID | Method/path                                   | Purpose                          |
| ------------ | --------------------------------------------- | -------------------------------- |
| SL-API-135   | `GET /api/v1/clinical-notes`                  | List scoped records              |
| SL-API-136   | `GET /api/v1/clinical-notes/{id}`             | Read scoped record               |
| SL-API-137   | `POST /api/v1/clinical-notes`                 | Create authorized record/request |
| SL-API-138   | `POST /api/v1/clinical-notes/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Diagnoses

Implementation boundary: `services/api/app/Modules/Clinical/Diagnoses`.
Owned table definitions: diagnoses (SL-DB-042)

| Operation ID | Method/path                              | Purpose                          |
| ------------ | ---------------------------------------- | -------------------------------- |
| SL-API-139   | `GET /api/v1/diagnoses`                  | List scoped records              |
| SL-API-140   | `GET /api/v1/diagnoses/{id}`             | Read scoped record               |
| SL-API-141   | `POST /api/v1/diagnoses`                 | Create authorized record/request |
| SL-API-142   | `POST /api/v1/diagnoses/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Conditions

Implementation boundary: `services/api/app/Modules/Clinical/Conditions`.
Owned table definitions: conditions (SL-DB-045)

| Operation ID | Method/path                                        | Purpose                          |
| ------------ | -------------------------------------------------- | -------------------------------- |
| SL-API-143   | `GET /api/v1/clinical/conditions`                  | List scoped records              |
| SL-API-144   | `GET /api/v1/clinical/conditions/{id}`             | Read scoped record               |
| SL-API-145   | `POST /api/v1/clinical/conditions`                 | Create authorized record/request |
| SL-API-146   | `POST /api/v1/clinical/conditions/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Allergies

Implementation boundary: `services/api/app/Modules/Clinical/Allergies`.
Owned table definitions: allergies (SL-DB-043)

| Operation ID | Method/path                              | Purpose                          |
| ------------ | ---------------------------------------- | -------------------------------- |
| SL-API-147   | `GET /api/v1/allergies`                  | List scoped records              |
| SL-API-148   | `GET /api/v1/allergies/{id}`             | Read scoped record               |
| SL-API-149   | `POST /api/v1/allergies`                 | Create authorized record/request |
| SL-API-150   | `POST /api/v1/allergies/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Observations

Implementation boundary: `services/api/app/Modules/Clinical/Observations`.
Owned table definitions: observations (SL-DB-044)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-151   | `GET /api/v1/observations`                  | List scoped records              |
| SL-API-152   | `GET /api/v1/observations/{id}`             | Read scoped record               |
| SL-API-153   | `POST /api/v1/observations`                 | Create authorized record/request |
| SL-API-154   | `POST /api/v1/observations/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Procedures

Implementation boundary: `services/api/app/Modules/Clinical/Procedures`.
Owned table definitions: procedures (SL-DB-046)

| Operation ID | Method/path                                        | Purpose                          |
| ------------ | -------------------------------------------------- | -------------------------------- |
| SL-API-155   | `GET /api/v1/clinical/procedures`                  | List scoped records              |
| SL-API-156   | `GET /api/v1/clinical/procedures/{id}`             | Read scoped record               |
| SL-API-157   | `POST /api/v1/clinical/procedures`                 | Create authorized record/request |
| SL-API-158   | `POST /api/v1/clinical/procedures/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Immunizations

Implementation boundary: `services/api/app/Modules/Clinical/Immunizations`.
Owned table definitions: immunizations (SL-DB-047)

| Operation ID | Method/path                                           | Purpose                          |
| ------------ | ----------------------------------------------------- | -------------------------------- |
| SL-API-159   | `GET /api/v1/clinical/immunizations`                  | List scoped records              |
| SL-API-160   | `GET /api/v1/clinical/immunizations/{id}`             | Read scoped record               |
| SL-API-161   | `POST /api/v1/clinical/immunizations`                 | Create authorized record/request |
| SL-API-162   | `POST /api/v1/clinical/immunizations/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CarePlans

Implementation boundary: `services/api/app/Modules/Clinical/CarePlans`.
Owned table definitions: care_plans (SL-DB-048)

| Operation ID | Method/path                                        | Purpose                          |
| ------------ | -------------------------------------------------- | -------------------------------- |
| SL-API-163   | `GET /api/v1/clinical/care-plans`                  | List scoped records              |
| SL-API-164   | `GET /api/v1/clinical/care-plans/{id}`             | Read scoped record               |
| SL-API-165   | `POST /api/v1/clinical/care-plans`                 | Create authorized record/request |
| SL-API-780   | `POST /api/v1/clinical/care-plans/{id}/amendments` | Correct a care plan              |
| SL-API-781   | `POST /api/v1/clinical/care-plans/{id}/activate`   | Start or resume a care plan      |
| SL-API-782   | `POST /api/v1/clinical/care-plans/{id}/hold`       | Pause a care plan                |
| SL-API-783   | `POST /api/v1/clinical/care-plans/{id}/complete`   | Complete a care plan             |
| SL-API-784   | `POST /api/v1/clinical/care-plans/{id}/cancel`     | Cancel a care plan               |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Referrals

Implementation boundary: `services/api/app/Modules/Clinical/Referrals`.
Owned table definitions: referrals (SL-DB-049)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-166   | `GET /api/v1/clinical/referrals`                | List scoped records              |
| SL-API-167   | `GET /api/v1/clinical/referrals/{id}`           | Read scoped record               |
| SL-API-168   | `POST /api/v1/clinical/referrals`               | Create authorized record/request |
| SL-API-785   | `POST /api/v1/clinical/referrals/{id}/accept`   | Accept a referral                |
| SL-API-786   | `POST /api/v1/clinical/referrals/{id}/decline`  | Decline a referral               |
| SL-API-787   | `POST /api/v1/clinical/referrals/{id}/complete` | Complete a referral              |
| SL-API-788   | `POST /api/v1/clinical/referrals/{id}/cancel`   | Cancel a referral                |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ClinicalDocuments

Implementation boundary: `services/api/app/Modules/Clinical/ClinicalDocuments`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                                | Purpose                          |
| ------------ | ---------------------------------------------------------- | -------------------------------- |
| SL-API-169   | `GET /api/v1/clinical/clinical-documents`                  | List scoped records              |
| SL-API-170   | `GET /api/v1/clinical/clinical-documents/{id}`             | Read scoped record               |
| SL-API-171   | `POST /api/v1/clinical/clinical-documents`                 | Create authorized record/request |
| SL-API-172   | `POST /api/v1/clinical/clinical-documents/{id}/amendments` | {id}/amendments                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ClinicalDecisionSupport

Implementation boundary: `services/api/app/Modules/Clinical/ClinicalDecisionSupport`.
Owned table definitions: clinical_decision_reviews (SL-DB-050)

| Operation ID | Method/path                                                   | Purpose                 |
| ------------ | ------------------------------------------------------------- | ----------------------- |
| SL-API-173   | `GET /api/v1/clinical/clinical-decision-support`              | List scoped records     |
| SL-API-174   | `GET /api/v1/clinical/clinical-decision-support/{id}`         | Read scoped record      |
| SL-API-857   | `POST /api/v1/clinical/clinical-decision-support/{id}/accept` | Accept: decision review |
| SL-API-858   | `POST /api/v1/clinical/clinical-decision-support/{id}/reject` | Reject: decision review |

`ClinicalDecisionReviewController` serves the two existing synthetic reads. It uses the same scoped examples service and does not read clinical decision-review records. The accept and reject contracts remain pending.

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
