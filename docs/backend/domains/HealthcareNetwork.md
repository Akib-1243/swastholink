# HealthcareNetwork — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Patients

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/Patients`.
Owned table definitions: patients (SL-DB-021), patient_identifiers (SL-DB-253), patient_addresses (SL-DB-254), patient_contacts (SL-DB-255), patient_registrations (SL-DB-256)

| Operation ID | Method/path                       | Purpose                           |
| ------------ | --------------------------------- | --------------------------------- |
| SL-API-055   | `GET /api/v1/patients`            | List scoped records               |
| SL-API-056   | `GET /api/v1/patients/{id}`       | Read scoped record                |
| SL-API-057   | `POST /api/v1/patients`           | Create authorized record/request  |
| SL-API-058   | `PATCH /api/v1/patients/{id}`     | Update allowlisted mutable fields |
| SL-API-777   | `POST /api/v1/onboarding/patient` | Create own patient profile        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PatientRelationships

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/PatientRelationships`.
Owned table definitions: patient_delegates (SL-DB-022). The registry named `patient_relationships` for these six operations; the table that exists is `patient_delegates`, created by `2026_12_18_000002_create_patient_family_tables.php`. No migration creates a `patient_relationships` table, and no table was renamed.

See [MO-07](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

PatientRelationships owns relationship records, authority type, lifecycle, validity, approval and revocation. A relationship is not consent or clinical access. Child guardian eligibility, adult delegation, age transition and any applicable legal exceptions, evidence, approval, expiry, revocation authority and disputes remain pending owner/legal review.

The invite-only slice of issue #42 is approved and built. A patient sends an invitation to an existing account and only the signed-in account named on that invitation may accept or decline it. The invitation id is the credential, the invitee must have a verified email, and acceptance records the relationship and grants no access, no authority and no consent. The invitation deadline is seven days from sending and is separate from the relationship's own validity. The invitee discovery journey, the production expiry approval and the retention period stay open. See [contract drafts](../../verification/CONTRACT_DRAFTS.md#3-family-access-issue-42-invite-only-slice) and [implementation status](../../verification/IMPLEMENTATION_STATUS.md#family-relationship-invitations-19-december-2026).

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-059   | `GET /api/v1/patient-relationships`               | List scoped records              |
| SL-API-060   | `GET /api/v1/patient-relationships/{id}`          | Read scoped record               |
| SL-API-061   | `POST /api/v1/patient-relationships`              | Create authorized record/request |
| SL-API-062   | `POST /api/v1/patient-relationships/{id}/revoke`  | Withdraw: patient relationship   |
| SL-API-843   | `POST /api/v1/patient-relationships/{id}/accept`  | Accept: patient relationship     |
| SL-API-844   | `POST /api/v1/patient-relationships/{id}/decline` | Decline: patient relationship    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption. SL-API-843 and SL-API-844 are served under the approved invite-only contract; the other four remain planned inventory.

## PatientConnections

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/PatientConnections`.
Owned table definitions: patient_connections (SL-DB-030)

| Operation ID | Method/path                                        | Purpose                          |
| ------------ | -------------------------------------------------- | -------------------------------- |
| SL-API-063   | `GET /api/v1/patient-connections`                  | List scoped records              |
| SL-API-064   | `GET /api/v1/patient-connections/{id}`             | Read scoped record               |
| SL-API-065   | `POST /api/v1/patient-connections`                 | Create authorized record/request |
| SL-API-066   | `POST /api/v1/patient-connections/{id}/accept`     | {id}/accept                      |
| SL-API-067   | `POST /api/v1/patient-connections/{id}/reject`     | {id}/reject                      |
| SL-API-068   | `POST /api/v1/patient-connections/{id}/disconnect` | {id}/disconnect                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Professionals

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/Professionals`.
Owned table definitions: professionals (SL-DB-023). Reads professional_affiliations (SL-DB-029).

| Operation ID | Method/path                            | Purpose                           |
| ------------ | -------------------------------------- | --------------------------------- |
| SL-API-069   | `GET /api/v1/professionals`            | List scoped records               |
| SL-API-070   | `GET /api/v1/professionals/{id}`       | Read scoped record                |
| SL-API-071   | `POST /api/v1/professionals`           | Create authorized record/request  |
| SL-API-072   | `PATCH /api/v1/professionals/{id}`     | Update allowlisted mutable fields |
| SL-API-778   | `POST /api/v1/onboarding/professional` | Apply as a professional           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ProfessionalCredentials

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/ProfessionalCredentials`.
Owned table definitions: professional_credentials (SL-DB-024)

| Operation ID | Method/path                                         | Purpose                          |
| ------------ | --------------------------------------------------- | -------------------------------- |
| SL-API-073   | `GET /api/v1/professional-credentials`              | List scoped records              |
| SL-API-074   | `GET /api/v1/professional-credentials/{id}`         | Read scoped record               |
| SL-API-075   | `POST /api/v1/professional-credentials`             | Create authorized record/request |
| SL-API-076   | `POST /api/v1/professional-credentials/{id}/submit` | {id}/submit                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ProfessionalPractice

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/ProfessionalPractice`.
Owned table definitions: professional_affiliations (SL-DB-029)

See [MO-04](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                                                   | Purpose                           |
| ------------ | ------------------------------------------------------------- | --------------------------------- |
| SL-API-077   | `GET /api/v1/healthcare-network/professional-practice`        | List scoped records               |
| SL-API-078   | `GET /api/v1/healthcare-network/professional-practice/{id}`   | Read scoped record                |
| SL-API-079   | `POST /api/v1/healthcare-network/professional-practice`       | Create authorized record/request  |
| SL-API-080   | `PATCH /api/v1/healthcare-network/professional-practice/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## ProfessionalScopes

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/ProfessionalScopes`.
Owned table definitions: professional_scopes (SL-DB-032)

| Operation ID | Method/path                                                 | Purpose                           |
| ------------ | ----------------------------------------------------------- | --------------------------------- |
| SL-API-081   | `GET /api/v1/healthcare-network/professional-scopes`        | List scoped records               |
| SL-API-082   | `GET /api/v1/healthcare-network/professional-scopes/{id}`   | Read scoped record                |
| SL-API-083   | `POST /api/v1/healthcare-network/professional-scopes`       | Create authorized record/request  |
| SL-API-084   | `PATCH /api/v1/healthcare-network/professional-scopes/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Professions

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/Professions`.
Owned table definitions: professions (SL-DB-033)

| Operation ID | Method/path                                         | Purpose                           |
| ------------ | --------------------------------------------------- | --------------------------------- |
| SL-API-085   | `GET /api/v1/healthcare-network/professions`        | List scoped records               |
| SL-API-086   | `GET /api/v1/healthcare-network/professions/{id}`   | Read scoped record                |
| SL-API-087   | `POST /api/v1/healthcare-network/professions`       | Create authorized record/request  |
| SL-API-088   | `PATCH /api/v1/healthcare-network/professions/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Providers

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/Providers`.
Owned table definitions: provider_profiles (SL-DB-034)

| Operation ID | Method/path                                       | Purpose                           |
| ------------ | ------------------------------------------------- | --------------------------------- |
| SL-API-089   | `GET /api/v1/healthcare-network/providers`        | List scoped records               |
| SL-API-090   | `GET /api/v1/healthcare-network/providers/{id}`   | Read scoped record                |
| SL-API-091   | `POST /api/v1/healthcare-network/providers`       | Create authorized record/request  |
| SL-API-092   | `PATCH /api/v1/healthcare-network/providers/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthcareOrganizations

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/HealthcareOrganizations`.
Owned table definitions: healthcare_organizations (SL-DB-025)

| Operation ID | Method/path                                   | Purpose                           |
| ------------ | --------------------------------------------- | --------------------------------- |
| SL-API-093   | `GET /api/v1/healthcare-organizations`        | List scoped records               |
| SL-API-094   | `GET /api/v1/healthcare-organizations/{id}`   | Read scoped record                |
| SL-API-095   | `POST /api/v1/healthcare-organizations`       | Create authorized record/request  |
| SL-API-096   | `PATCH /api/v1/healthcare-organizations/{id}` | Update allowlisted mutable fields |
| SL-API-779   | `POST /api/v1/onboarding/organization`        | Apply as an organization          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthcareFacilities

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/HealthcareFacilities`.
Owned table definitions: healthcare_facilities (SL-DB-026)

| Operation ID | Method/path                                | Purpose                           |
| ------------ | ------------------------------------------ | --------------------------------- |
| SL-API-097   | `GET /api/v1/healthcare-facilities`        | List scoped records               |
| SL-API-098   | `GET /api/v1/healthcare-facilities/{id}`   | Read scoped record                |
| SL-API-099   | `POST /api/v1/healthcare-facilities`       | Create authorized record/request  |
| SL-API-100   | `PATCH /api/v1/healthcare-facilities/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## OrganizationTypes

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/OrganizationTypes`.
Owned table definitions: organization_types (SL-DB-035)

| Operation ID | Method/path                                                | Purpose                           |
| ------------ | ---------------------------------------------------------- | --------------------------------- |
| SL-API-101   | `GET /api/v1/healthcare-network/organization-types`        | List scoped records               |
| SL-API-102   | `GET /api/v1/healthcare-network/organization-types/{id}`   | Read scoped record                |
| SL-API-103   | `POST /api/v1/healthcare-network/organization-types`       | Create authorized record/request  |
| SL-API-104   | `PATCH /api/v1/healthcare-network/organization-types/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Specialties

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/Specialties`.
Owned table definitions: specialties (SL-DB-027), professional_specialties (SL-DB-028)

| Operation ID | Method/path                      | Purpose                           |
| ------------ | -------------------------------- | --------------------------------- |
| SL-API-105   | `GET /api/v1/specialties`        | List scoped records               |
| SL-API-106   | `GET /api/v1/specialties/{id}`   | Read scoped record                |
| SL-API-107   | `POST /api/v1/specialties`       | Create authorized record/request  |
| SL-API-108   | `PATCH /api/v1/specialties/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthcareDirectory

Implementation boundary: `services/api/app/Modules/HealthcareNetwork/HealthcareDirectory`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                                | Purpose             |
| ------------ | ---------------------------------------------------------- | ------------------- |
| SL-API-109   | `GET /api/v1/healthcare-network/healthcare-directory`      | List scoped records |
| SL-API-110   | `GET /api/v1/healthcare-network/healthcare-directory/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
