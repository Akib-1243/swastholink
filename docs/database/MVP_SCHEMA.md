# SwasthoLink — Hackathon MVP Database Schema

**Revision:** Proposed v1.0 | 2026-12-14
**Status:** Target architecture, pending approval and implementation.
**Coverage:** 13 API domains, 47 route-registry modules, 62 proposed business tables. Counts exclude framework tables and nonmaterialized projections.

## Source baseline

Reviewed PROJECT_IDEA.md, MVP_SCOPE.md, MVP_ROUTES.md, PROJECT_ALL_ROUTES.md and DEVELOPMENT_GUIDE.md in the current workspace. Inspected migration file declarations in swastholink-mvp-complete-structure.zip. The schema below is newly proposed, not an extraction of existing database state. Existing source migrations declare:

- `services/api/database/migrations/0001_01_01_000000_create_users_table.php`: `users`, `password_reset_tokens`, `sessions`
- `services/api/database/migrations/0001_01_01_000001_create_cache_table.php`: `cache`, `cache_locks`
- `services/api/database/migrations/0001_01_01_000002_create_jobs_table.php`: `jobs`, `job_batches`, `failed_jobs`

Framework table schemas are version-controlled by Laravel; preserve or explicitly migrate them. Proposed users UUID/password_hash shape requires reconciliation with existing framework users/password conventions. Current runtime uses Laravel framework database sessions and cache, with synchronous jobs. The proposed `user_sessions` and `account_tokens` definitions do not require a second session authority; reconcile their intended token/handoff workflows against existing source. This schema is not a migration result.

## Architecture and implementation contract

- PostgreSQL is the authoritative database; CI uses PostgreSQL 16 and the actual hosted major must be verified. Laravel owns all business writes, transactions, authorization and migrations. Redis is not required for the current MVP. FastAPI receives authorized minimal context and returns validated assistance; it has no direct clinical write access. Frontends never connect directly to PostgreSQL.
- Use one relational database with snake_case table names in the default application schema for MVP; domain headings denote ownership, not separate databases. Full project extends the same identifiers and tables; do not fork a second patient or identity database. Separate database roles for migrations, API runtime, read-only reporting and optional workers. Never give the application role superuser or BYPASSRLS.
- One user identity can hold several participation contexts. Platform organizations are canonical identities; healthcare organizations are linked public profiles. Workspace is the operational authorization scope. Patient record ownership is separate from patient identity. Access requires policy, context, resource scope and applicable consent; a connection or role alone is insufficient.
- This document is a **proposed logical/physical design specification**, not executable migrations or an assertion that tables currently exist. Exact status enums, external authentication transport, retention periods, clinical terminology, finance rules and production controls require ADR/review. Existing route registries are proposed in part; no route is promoted by this document.

## Column notation and common rules

Every table below has `id uuid PRIMARY KEY`, `created_at timestamptz NOT NULL DEFAULT now()` and `updated_at timestamptz NOT NULL DEFAULT now()` unless append-only, where omit `updated_at`. Application generates UUIDs or a reviewed database default; never reuse identifiers. All listed columns are NOT NULL unless marked nullable. `@table` denotes a UUID FK to `table.id`; use ON DELETE RESTRICT/NO ACTION by default, and index referencing columns where needed. No global cascade across clinical, consent, audit or finance history. Junctions retain surrogate UUIDs and unique business keys. `ts` = timestamptz, `int` = integer, `bool` = boolean, `char3` = char(3), `numeric` = numeric with precision selected by semantic unit, `citext` = case-insensitive text extension (or normalized email with unique functional index after ADR). All times UTC; local timezone is display/scheduling metadata. Use decimal values for observations and quantities; never binary floats for money. Monetary values in integer minor units plus ISO currency; currency and rounding rules explicitly agreed. `text` status values require table-specific CHECK or FK to controlled code sets; do not use unrestricted strings in actual migrations. JSONB only for bounded configuration, structured noncanonical metadata or approved payloads; canonical relationships remain typed FKs. No blanket soft delete. Status transitions and immutable histories are explicit.

### Scope integrity

For every tenant-owned row, establish workspace directly or through an unambiguous FK parent. Add composite unique keys and composite FKs (or transactional constraint triggers where necessary) to enforce same patient/workspace across linked records, facilities, encounters, orders, memberships and consent. A simple UUID FK alone does not prove tenant consistency. Global public catalogue tables have no patient data. For clinical subtype tables, enforce one subtype per patient_records envelope, matching record_kind and ownership; create envelope and subtype atomically. Final records are immutable except controlled lifecycle fields; amendments create new linked versions. Add nullable `supersedes_record_id` FK to patient_records, unique when superseded, and enforce same subject/kind/workspace and no cycles. Derived data never bypasses authorization.

## Domain and module inventory

| Domain               | Modules | Proposed tables |
| -------------------- | ------: | --------------: |
| Platform             |       8 |              13 |
| HealthcareNetwork    |       8 |              10 |
| PersonalHealth       |       5 |               0 |
| Clinical             |       6 |               6 |
| CareDelivery         |       3 |               4 |
| Diagnostics          |       3 |               6 |
| MedicationManagement |       1 |               2 |
| HealthcareAccess     |       3 |               4 |
| Interoperability     |       5 |               7 |
| Intelligence         |       1 |               3 |
| Privacy              |       2 |               5 |
| Analytics            |       1 |               0 |
| SharedServices       |       1 |               2 |
| Total                |      47 |              62 |

## Entity relationships (overview)

```mermaid
erDiagram
    USERS ||--o{ MEMBERSHIPS : holds
    ORGANIZATIONS ||--o{ WORKSPACES : owns
    WORKSPACES ||--o{ MEMBERSHIPS : scopes
    PATIENTS ||--o{ PATIENT_CONNECTIONS : requests
    PATIENTS ||--o{ CONSENT_GRANTS : controls
    CONSENT_GRANTS ||--o{ CONSENT_SCOPES : limits
    CONSENT_GRANTS ||--o{ SHARE_LINKS : authorizes
    PATIENTS ||--o{ PATIENT_RECORDS : subject
    WORKSPACES ||--o{ PATIENT_RECORDS : custody
    PATIENT_RECORDS ||--o| ENCOUNTERS : subtype
    PATIENT_RECORDS ||--o| OBSERVATIONS : subtype
    PATIENT_RECORDS ||--o| DIAGNOSTIC_REPORTS : subtype
    EXTERNAL_SYSTEMS ||--o{ SYSTEM_CONNECTIONS : connects
    SYSTEM_CONNECTIONS ||--o{ EXCHANGE_TRANSACTIONS : exchanges
    EXCHANGE_TRANSACTIONS ||--o{ SOURCE_RECORDS : provenance
    AI_REQUESTS ||--o{ AI_REQUEST_SOURCES : context
    AI_REQUESTS ||--o| AI_OUTPUTS : derives
```

Illustrative subset; full FK inventory follows. Optional cardinalities and same-scope checks are defined in tables.

## Complete domain data dictionary

Common columns and rules apply to every table; not repeated in each dictionary. Tables appear in domain order, not FK creation order.

### Platform

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Identity | `users` |

| Authentication | `user_sessions`, `account_tokens` |

| Authorization | `roles`, `capabilities`, `role_capabilities`, `user_roles`, `membership_roles` |

| Organizations | `organizations` |

| Memberships | `memberships` |

| Workspaces | `workspaces` |

| Verification | `verification_requests` |

| Audit | `audit_events` |

#### `users` — Identity (MVP)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `email`             | `citext`        | No       | —                                                  |
| `password_hash`     | `text`          | Yes      | —                                                  |
| `display_name`      | `text`          | No       | —                                                  |
| `email_verified_at` | `timestamptz`   | Yes      | —                                                  |
| `status`            | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique email; status active/suspended/closed; password nullable only for approved external identity.

#### `user_sessions` — Authentication (MVP)

| Column         | PostgreSQL type | Nullable | Reference / rule               |
| -------------- | --------------- | -------- | ------------------------------ |
| `user_id`      | `uuid`          | No       | FK → `users.id`                |
| `token_hash`   | `text`          | No       | Unique digest; never raw token |
| `expires_at`   | `timestamptz`   | No       | —                              |
| `revoked_at`   | `timestamptz`   | Yes      | —                              |
| `last_seen_at` | `timestamptz`   | Yes      | —                              |

**Constraints / indexes:** unique token_hash; index user_id,expires_at.

#### `account_tokens` — Authentication (MVP)

| Column        | PostgreSQL type | Nullable | Reference / rule               |
| ------------- | --------------- | -------- | ------------------------------ |
| `user_id`     | `uuid`          | No       | FK → `users.id`                |
| `purpose`     | `text`          | No       | —                              |
| `token_hash`  | `text`          | No       | Unique digest; never raw token |
| `expires_at`  | `timestamptz`   | No       | —                              |
| `consumed_at` | `timestamptz`   | Yes      | —                              |

**Constraints / indexes:** unique token_hash; purpose verify_email/reset_password/handoff; consume atomically.

#### `roles` — Authorization (MVP)

| Column  | PostgreSQL type | Nullable | Reference / rule |
| ------- | --------------- | -------- | ---------------- |
| `code`  | `text`          | No       | —                |
| `name`  | `text`          | No       | —                |
| `scope` | `text`          | No       | —                |

**Constraints / indexes:** unique code; scope platform/workspace.

#### `capabilities` — Authorization (MVP)

| Column        | PostgreSQL type | Nullable | Reference / rule |
| ------------- | --------------- | -------- | ---------------- |
| `code`        | `text`          | No       | —                |
| `description` | `text`          | No       | —                |

**Constraints / indexes:** unique code.

#### `role_capabilities` — Authorization (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule       |
| --------------- | --------------- | -------- | ---------------------- |
| `role_id`       | `uuid`          | No       | FK → `roles.id`        |
| `capability_id` | `uuid`          | No       | FK → `capabilities.id` |

**Constraints / indexes:** unique role_id,capability_id.

#### `user_roles` — Authorization (MVP)

| Column    | PostgreSQL type | Nullable | Reference / rule |
| --------- | --------------- | -------- | ---------------- |
| `user_id` | `uuid`          | No       | FK → `users.id`  |
| `role_id` | `uuid`          | No       | FK → `roles.id`  |

**Constraints / indexes:** unique user_id,role_id; platform roles only.

#### `organizations` — Organizations (MVP)

| Column   | PostgreSQL type | Nullable | Reference / rule                                   |
| -------- | --------------- | -------- | -------------------------------------------------- |
| `name`   | `text`          | No       | —                                                  |
| `slug`   | `text`          | No       | —                                                  |
| `status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique slug; canonical organization identity.

#### `workspaces` — Workspaces (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `organization_id` | `uuid`          | Yes      | FK → `organizations.id`                            |
| `owner_user_id`   | `uuid`          | Yes      | FK → `users.id`                                    |
| `name`            | `text`          | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** exactly one organization or individual owner.

#### `memberships` — Memberships (MVP)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `user_id`      | `uuid`          | No       | FK → `users.id`                                    |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `joined_at`    | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** unique workspace_id,user_id.

#### `membership_roles` — Authorization (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule      |
| --------------- | --------------- | -------- | --------------------- |
| `membership_id` | `uuid`          | No       | FK → `memberships.id` |
| `role_id`       | `uuid`          | No       | FK → `roles.id`       |

**Constraints / indexes:** unique membership_id,role_id; workspace roles only.

#### `verification_requests` — Verification (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `subject_user_id` | `uuid`          | Yes      | FK → `users.id`                                    |
| `organization_id` | `uuid`          | Yes      | FK → `organizations.id`                            |
| `requested_by`    | `uuid`          | No       | FK → `users.id`                                    |
| `reviewer_id`     | `uuid`          | Yes      | FK → `users.id`                                    |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `decision_at`     | `timestamptz`   | Yes      | —                                                  |
| `reason_code`     | `text`          | Yes      | —                                                  |

**Constraints / indexes:** exactly one subject; reviewer required for decision.

#### `audit_events` — Audit (MVP)

| Column           | PostgreSQL type | Nullable | Reference / rule     |
| ---------------- | --------------- | -------- | -------------------- |
| `actor_user_id`  | `uuid`          | Yes      | FK → `users.id`      |
| `workspace_id`   | `uuid`          | Yes      | FK → `workspaces.id` |
| `action`         | `text`          | No       | —                    |
| `target_type`    | `text`          | No       | —                    |
| `target_id`      | `uuid`          | Yes      | —                    |
| `outcome`        | `text`          | No       | —                    |
| `correlation_id` | `uuid`          | No       | —                    |
| `occurred_at`    | `timestamptz`   | No       | —                    |
| `reason_code`    | `text`          | Yes      | —                    |

**Constraints / indexes:** append only; index target_type,target_id,occurred_at and correlation_id; no PHI.

### HealthcareNetwork

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Patients | `patients` |

| PatientRelationships | `patient_relationships` |

| PatientConnections | `patient_connections` |

| Professionals | `professionals`, `professional_affiliations` |

| ProfessionalCredentials | `professional_credentials` |

| HealthcareOrganizations | `healthcare_organizations` |

| HealthcareFacilities | `healthcare_facilities` |

| Specialties | `specialties`, `professional_specialties` |

**Implemented differences** (migration `2026_12_15_000004`): `patients` and `patient_records` have a `version`. `consent_grants` also keeps `requested_by`, its `grantor_user_id` is empty until the patient agrees, and `valid_until` is required. `patient_record_amendments` is an extra table that keeps the earlier values of a corrected record. `consent_events` and `patient_record_amendments` are append only. `patient_relationships` is not created yet; it belongs to the family step.

#### `patients` — Patients (MVP)

| Column                  | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------------- | --------------- | -------- | -------------------------------------------------- |
| `user_id`               | `uuid`          | Yes      | FK → `users.id`                                    |
| `display_name`          | `text`          | No       | —                                                  |
| `birth_date`            | `date`          | Yes      | —                                                  |
| `administrative_gender` | `text`          | Yes      | —                                                  |
| `status`                | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique user_id when present; unclaimed patient permitted; no automatic matching.

#### `patient_relationships` — PatientRelationships (MVP)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`        | `uuid`          | No       | FK → `patients.id`                                 |
| `delegate_user_id`  | `uuid`          | No       | FK → `users.id`                                    |
| `relationship_type` | `text`          | No       | —                                                  |
| `status`            | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `valid_from`        | `timestamptz`   | No       | —                                                  |
| `valid_until`       | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** unique active pair where appropriate; relationship is not consent.

**Implemented differences** (migration `2026_12_15_000002`): editable rows have a `version` for conflict checks. A credential is unique only once verified, so a false claim cannot block the real holder. `healthcare_organizations` has no `public_slug`, because `organizations.slug` is already unique. `healthcare_facilities` also keeps `city`; `district` is nullable for rows made before it existed. `professional_affiliations` is not created yet: no MVP operation writes it until scheduling.

#### `professionals` — Professionals (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `user_id`            | `uuid`          | No       | FK → `users.id`                                    |
| `profession_code`    | `text`          | No       | —                                                  |
| `public_name`        | `text`          | No       | —                                                  |
| `slug`               | `text`          | No       | —                                                  |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique user_id and slug; publish verified approved fields only.

#### `professional_credentials` — ProfessionalCredentials (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `issuer`          | `text`          | No       | —                                                  |
| `credential_type` | `text`          | No       | —                                                  |
| `identifier`      | `text`          | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `expires_on`      | `date`          | Yes      | —                                                  |

**Constraints / indexes:** unique issuer,credential_type,identifier; restrict private evidence.

#### `healthcare_organizations` — HealthcareOrganizations (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `organization_id`    | `uuid`          | No       | FK → `organizations.id`                            |
| `organization_type`  | `text`          | No       | —                                                  |
| `public_slug`        | `text`          | No       | —                                                  |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique organization_id and public_slug.

#### `healthcare_facilities` — HealthcareFacilities (MVP)

| Column                       | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------------- | --------------- | -------- | -------------------------------------------------- |
| `healthcare_organization_id` | `uuid`          | No       | FK → `healthcare_organizations.id`                 |
| `name`                       | `text`          | No       | —                                                  |
| `slug`                       | `text`          | No       | —                                                  |
| `district`                   | `text`          | No       | —                                                  |
| `address`                    | `text`          | Yes      | —                                                  |
| `status`                     | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique healthcare_organization_id,slug; index district.

#### `specialties` — Specialties (MVP)

| Column   | PostgreSQL type | Nullable | Reference / rule                                   |
| -------- | --------------- | -------- | -------------------------------------------------- |
| `code`   | `text`          | No       | —                                                  |
| `name`   | `text`          | No       | —                                                  |
| `slug`   | `text`          | No       | —                                                  |
| `status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique code and slug.

#### `professional_specialties` — Specialties (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule        |
| ----------------- | --------------- | -------- | ----------------------- |
| `professional_id` | `uuid`          | No       | FK → `professionals.id` |
| `specialty_id`    | `uuid`          | No       | FK → `specialties.id`   |

**Constraints / indexes:** unique pair.

#### `professional_affiliations` — Professionals (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `workspace_id`    | `uuid`          | No       | FK → `workspaces.id`                               |
| `facility_id`     | `uuid`          | Yes      | FK → `healthcare_facilities.id`                    |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique active professional/workspace/facility; validate ownership.

#### `patient_connections` — PatientConnections (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`      | `uuid`          | No       | FK → `patients.id`                                 |
| `professional_id` | `uuid`          | Yes      | FK → `professionals.id`                            |
| `workspace_id`    | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `requested_by`    | `uuid`          | No       | FK → `users.id`                                    |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `responded_at`    | `timestamptz`   | Yes      | —                                                  |
| `ended_at`        | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** exactly one recipient; partial unique active/requested recipient pair; no implied record permission.

### PersonalHealth

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| HealthProfiles | Authorized projection of patient_records, diagnoses, allergies, observations, prescriptions and diagnostic_reports; no independent clinical truth. |

| HealthTimeline | Authorized chronological UNION over patient_records; stable event_at,id ordering. |

| HealthGraph | Authorized nodes/edges derived from explicit encounter, report, order and provenance relationships; no causal inference. |

| HealthPassport | Authorized allowlisted snapshot from clinical records and consent; share_links for controlled access. |

| FamilyHealth | patients + patient_relationships + consent_grants; explicit delegation. |

**Implemented differences** (migration `2026_12_15_000006`): a health passport has two small tables. `health_passports` holds one row per patient (`patient_id` unique, `sections`, `generated_at`) and `health_passport_records` the chosen records (`passport_id`, `record_id`, `record_version`; unique pair). They name records and never copy medical content.

### Clinical

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| PatientRecords | `patient_records` |

| Encounters | `encounters` |

| ClinicalNotes | `clinical_notes` |

| Diagnoses | `diagnoses` |

| Allergies | `allergies` |

| Observations | `observations` |

#### `patient_records` — PatientRecords (MVP)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `record_kind`  | `text`          | No       | —                                                  |
| `authored_by`  | `uuid`          | Yes      | FK → `users.id`                                    |
| `source_kind`  | `text`          | No       | —                                                  |
| `event_at`     | `timestamptz`   | No       | —                                                  |
| `recorded_at`  | `timestamptz`   | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique id,patient_id,workspace_id; canonical clinical record envelope; index patient_id,event_at,id.

**Implemented differences** (migration `2026_12_15_000005`): the start of an encounter and the time of an observation are `patient_records.event_at`, and the encounter's clinician is the record's author, so `started_at`, `effective_at` and `professional_id` are not repeated. A corrected note keeps its earlier text in `patient_record_amendments.previous_content` instead of `revision` and `supersedes_id`, in the same way as every other kind. `patient_records.has_content` tells whether the entry was written. The same patient and workspace for a linked encounter is checked in the request, not by a composite key.

#### `encounters` — Encounters (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                |
| ----------------- | --------------- | -------- | ------------------------------- |
| `record_id`       | `uuid`          | No       | FK → `patient_records.id`       |
| `professional_id` | `uuid`          | Yes      | FK → `professionals.id`         |
| `facility_id`     | `uuid`          | Yes      | FK → `healthcare_facilities.id` |
| `started_at`      | `timestamptz`   | No       | —                               |
| `ended_at`        | `timestamptz`   | Yes      | —                               |
| `encounter_type`  | `text`          | No       | —                               |

**Constraints / indexes:** unique record_id; end >= start.

#### `clinical_notes` — ClinicalNotes (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule          |
| --------------- | --------------- | -------- | ------------------------- |
| `record_id`     | `uuid`          | No       | FK → `patient_records.id` |
| `encounter_id`  | `uuid`          | Yes      | FK → `encounters.id`      |
| `body`          | `text`          | No       | —                         |
| `revision`      | `integer`       | No       | —                         |
| `supersedes_id` | `uuid`          | Yes      | FK → `clinical_notes.id`  |

**Constraints / indexes:** unique record_id; immutable finalized content; same patient/workspace revision chain.

#### `diagnoses` — Diagnoses (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`       | `uuid`          | No       | FK → `patient_records.id`                          |
| `encounter_id`    | `uuid`          | Yes      | FK → `encounters.id`                               |
| `coding_system`   | `text`          | Yes      | —                                                  |
| `code`            | `text`          | Yes      | —                                                  |
| `display`         | `text`          | No       | —                                                  |
| `clinical_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique record_id; code/system together.

#### `allergies` — Allergies (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`       | `uuid`          | No       | FK → `patient_records.id`                          |
| `substance`       | `text`          | No       | —                                                  |
| `reaction`        | `text`          | Yes      | —                                                  |
| `criticality`     | `text`          | Yes      | —                                                  |
| `clinical_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique record_id; no inference from absence.

#### `observations` — Observations (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule          |
| --------------- | --------------- | -------- | ------------------------- |
| `record_id`     | `uuid`          | No       | FK → `patient_records.id` |
| `encounter_id`  | `uuid`          | Yes      | FK → `encounters.id`      |
| `code_system`   | `text`          | Yes      | —                         |
| `code`          | `text`          | Yes      | —                         |
| `display`       | `text`          | No       | —                         |
| `value_kind`    | `text`          | No       | —                         |
| `value_numeric` | `numeric`       | Yes      | —                         |
| `value_text`    | `text`          | Yes      | —                         |
| `value_boolean` | `boolean`       | Yes      | —                         |
| `unit`          | `text`          | Yes      | —                         |
| `unit_system`   | `text`          | Yes      | —                         |
| `unit_code`     | `text`          | Yes      | —                         |
| `effective_at`  | `timestamptz`   | No       | —                         |

**Constraints / indexes:** unique record_id; exactly one supported value or explicit absent reason via status; validate units.

### CareDelivery

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Appointments | `appointments` |

| Scheduling | `schedules`, `schedule_slots` |

| Consultations | `consultations` |

#### `schedules` — Scheduling (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id`    | `uuid`          | No       | FK → `workspaces.id`                               |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `facility_id`     | `uuid`          | Yes      | FK → `healthcare_facilities.id`                    |
| `timezone`        | `text`          | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** index workspace_id,professional_id.

#### `schedule_slots` — Scheduling (MVP)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `schedule_id` | `uuid`          | No       | FK → `schedules.id`                                |
| `starts_at`   | `timestamptz`   | No       | —                                                  |
| `ends_at`     | `timestamptz`   | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** end > start; prevent overlapping active slots per schedule.

#### `appointments` — Appointments (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`      | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id`    | `uuid`          | No       | FK → `workspaces.id`                               |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `slot_id`         | `uuid`          | Yes      | FK → `schedule_slots.id`                           |
| `starts_at`       | `timestamptz`   | No       | —                                                  |
| `ends_at`         | `timestamptz`   | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `reason`          | `text`          | Yes      | —                                                  |

**Constraints / indexes:** partial unique active slot_id; scope slot to professional/workspace; prevent double booking.

#### `consultations` — Consultations (MVP)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `appointment_id` | `uuid`          | Yes      | FK → `appointments.id`                             |
| `encounter_id`   | `uuid`          | No       | FK → `encounters.id`                               |
| `modality`       | `text`          | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique encounter_id; verify appointment patient/workspace consistency.

### Diagnostics

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| TestCatalog | `test_catalog`, `test_offerings` |

| DiagnosticOrders | `diagnostic_orders`, `diagnostic_order_items` |

| DiagnosticResults | `diagnostic_reports`, `diagnostic_result_items` |

#### `test_catalog` — TestCatalog (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `code`          | `text`          | No       | —                                                  |
| `name`          | `text`          | No       | —                                                  |
| `slug`          | `text`          | No       | —                                                  |
| `specimen_type` | `text`          | Yes      | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique code and slug.

#### `diagnostic_orders` — DiagnosticOrders (MVP)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`    | `uuid`          | No       | FK → `patient_records.id`                          |
| `encounter_id` | `uuid`          | Yes      | FK → `encounters.id`                               |
| `requested_by` | `uuid`          | Yes      | FK → `professionals.id`                            |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique record_id; patient scope through record.

#### `diagnostic_order_items` — DiagnosticOrders (MVP)

| Column     | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------- | --------------- | -------- | -------------------------------------------------- |
| `order_id` | `uuid`          | No       | FK → `diagnostic_orders.id`                        |
| `test_id`  | `uuid`          | No       | FK → `test_catalog.id`                             |
| `status`   | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** index order_id; repeat tests allowed with separate item IDs.

#### `diagnostic_reports` — DiagnosticResults (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`     | `uuid`          | No       | FK → `patient_records.id`                          |
| `order_id`      | `uuid`          | Yes      | FK → `diagnostic_orders.id`                        |
| `title`         | `text`          | No       | —                                                  |
| `issued_at`     | `timestamptz`   | Yes      | —                                                  |
| `conclusion`    | `text`          | Yes      | —                                                  |
| `report_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique record_id; immutable final revisions via record lineage.

#### `diagnostic_result_items` — DiagnosticResults (MVP)

| Column           | PostgreSQL type | Nullable | Reference / rule                 |
| ---------------- | --------------- | -------- | -------------------------------- |
| `report_id`      | `uuid`          | No       | FK → `diagnostic_reports.id`     |
| `observation_id` | `uuid`          | No       | FK → `observations.id`           |
| `order_item_id`  | `uuid`          | Yes      | FK → `diagnostic_order_items.id` |

**Constraints / indexes:** unique report_id,observation_id; same patient/workspace across links.

#### `test_offerings` — TestCatalog (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `test_id`            | `uuid`          | No       | FK → `test_catalog.id`                                                             |
| `workspace_id`       | `uuid`          | No       | FK → `workspaces.id`                                                               |
| `facility_id`        | `uuid`          | Yes      | FK → `healthcare_facilities.id`                                                    |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |
| `price_minor`        | `bigint`        | Yes      | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`           | `char(3)`       | Yes      | —                                                                                  |

**Constraints / indexes:** same price constraints; scope facility.

### MedicationManagement

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Prescriptions | `prescriptions`, `prescription_items` |

#### `prescriptions` — Prescriptions (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`     | `uuid`          | No       | FK → `patient_records.id`                          |
| `encounter_id`  | `uuid`          | Yes      | FK → `encounters.id`                               |
| `prescriber_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `issued_at`     | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** unique record_id; clinician approval only.

#### `prescription_items` — Prescriptions (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule        |
| ----------------- | --------------- | -------- | ----------------------- |
| `prescription_id` | `uuid`          | No       | FK → `prescriptions.id` |
| `medication_name` | `text`          | No       | —                       |
| `dose_text`       | `text`          | No       | —                       |
| `route`           | `text`          | Yes      | —                       |
| `frequency_text`  | `text`          | No       | —                       |
| `duration_text`   | `text`          | Yes      | —                       |
| `instructions`    | `text`          | Yes      | —                       |

**Constraints / indexes:** index prescription_id; no AI autonomous writes.

### HealthcareAccess

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ServiceCatalog | `service_catalog`, `service_offerings` |

| HealthcarePackages | `healthcare_packages`, `package_items` |

| Discovery | Public approved catalogue projection across six categories; no PHI. |

**Implemented differences** (migration `2026_12_15_000003`): catalogue and package rows have a `version`. `healthcare_packages.slug` is unique everywhere, because its public address has no workspace in it. `service_offerings` and `test_offerings` are not created yet: no MVP operation writes them.

#### `service_catalog` — ServiceCatalog (MVP)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `code`        | `text`          | No       | —                                                  |
| `name`        | `text`          | No       | —                                                  |
| `slug`        | `text`          | No       | —                                                  |
| `description` | `text`          | Yes      | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique code and slug.

#### `service_offerings` — ServiceCatalog (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `service_id`         | `uuid`          | No       | FK → `service_catalog.id`                                                          |
| `workspace_id`       | `uuid`          | No       | FK → `workspaces.id`                                                               |
| `facility_id`        | `uuid`          | Yes      | FK → `healthcare_facilities.id`                                                    |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |
| `price_minor`        | `bigint`        | Yes      | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`           | `char(3)`       | Yes      | —                                                                                  |

**Constraints / indexes:** price >=0; currency required with price.

#### `healthcare_packages` — HealthcarePackages (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `workspace_id`       | `uuid`          | No       | FK → `workspaces.id`                                                               |
| `slug`               | `text`          | No       | —                                                                                  |
| `name`               | `text`          | No       | —                                                                                  |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |
| `price_minor`        | `bigint`        | Yes      | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`           | `char(3)`       | Yes      | —                                                                                  |

**Constraints / indexes:** unique workspace_id,slug; price constraints.

#### `package_items` — HealthcarePackages (MVP)

| Column       | PostgreSQL type | Nullable | Reference / rule              |
| ------------ | --------------- | -------- | ----------------------------- |
| `package_id` | `uuid`          | No       | FK → `healthcare_packages.id` |
| `service_id` | `uuid`          | Yes      | FK → `service_catalog.id`     |
| `test_id`    | `uuid`          | Yes      | FK → `test_catalog.id`        |
| `quantity`   | `integer`       | No       | Positive quantity             |

**Constraints / indexes:** exactly one service/test; quantity >0.

### Interoperability

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ExternalSystems | `external_systems` |

| ConnectionManagement | `system_connections` |

| DataExchange | `external_patient_mappings`, `exchange_transactions`, `source_records` |

| DataTransformation | `transformation_outcomes` |

| Synchronization | `sync_runs` |

**Implemented differences** (migration `2026_12_15_000007`): `system_connections` stores `credential_hash`, a SHA-256 digest of the credential we issue, in place of `credential_ref`: we only check the credential, so there is nothing for a secret manager to hold. `exchange_transactions` adds `attempts` and an encrypted `payload` that is cleared after an import or after seven days. `transformation_outcomes` adds `attempt` and `record_id`; `sync_runs` adds `exchange_count` and `imported_count`. `source_records.record_id` is required, because a source is stored only with its record. Only `inbound` connections and the `fhir_r4` adapter are allowed, and one open connection per system. `diagnostic_reports.order_id` and `diagnostic_result_items.order_item_id` come with the test order tables.

Migration `2026_12_15_000008` adds `value_code_system`, `value_code`, `interpretation` and `reference_range` (all nullable) to `observations`, for imported laboratory values, and the outcome `skipped`.

#### `external_systems` — ExternalSystems (MVP)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `name`         | `text`          | No       | —                                                  |
| `system_key`   | `text`          | No       | —                                                  |
| `adapter_type` | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique workspace_id,system_key; vetted adapter only.

#### `system_connections` — ConnectionManagement (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `external_system_id` | `uuid`          | No       | FK → `external_systems.id`                         |
| `workspace_id`       | `uuid`          | No       | FK → `workspaces.id`                               |
| `credential_ref`     | `text`          | No       | —                                                  |
| `status`             | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `allowed_direction`  | `text`          | No       | —                                                  |

**Constraints / indexes:** secret manager reference only; workspace ownership check.

#### `external_patient_mappings` — DataExchange (MVP)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `external_system_id`   | `uuid`          | No       | FK → `external_systems.id`                         |
| `external_patient_key` | `text`          | No       | —                                                  |
| `patient_id`           | `uuid`          | No       | FK → `patients.id`                                 |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique external_system_id,external_patient_key; verified mapping only.

#### `exchange_transactions` — DataExchange (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `connection_id`   | `uuid`          | No       | FK → `system_connections.id`                       |
| `direction`       | `text`          | No       | —                                                  |
| `idempotency_key` | `text`          | No       | —                                                  |
| `payload_digest`  | `text`          | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `correlation_id`  | `uuid`          | No       | —                                                  |
| `received_at`     | `timestamptz`   | No       | —                                                  |
| `completed_at`    | `timestamptz`   | Yes      | —                                                  |
| `error_code`      | `text`          | Yes      | —                                                  |

**Constraints / indexes:** unique connection_id,direction,idempotency_key; same key different digest conflict.

#### `source_records` — DataExchange (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                |
| -------------------- | --------------- | -------- | ------------------------------- |
| `external_system_id` | `uuid`          | No       | FK → `external_systems.id`      |
| `exchange_id`        | `uuid`          | No       | FK → `exchange_transactions.id` |
| `resource_type`      | `text`          | No       | —                               |
| `external_id`        | `text`          | No       | —                               |
| `external_version`   | `text`          | No       | —                               |
| `record_id`          | `uuid`          | Yes      | FK → `patient_records.id`       |
| `payload_digest`     | `text`          | No       | —                               |
| `mapping_version`    | `text`          | No       | —                               |
| `imported_at`        | `timestamptz`   | No       | —                               |

**Constraints / indexes:** unique external_system_id,resource_type,external_id,external_version; no silent overwrite.

#### `transformation_outcomes` — DataTransformation (MVP)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `exchange_id`     | `uuid`          | No       | FK → `exchange_transactions.id`                    |
| `resource_type`   | `text`          | No       | —                                                  |
| `external_id`     | `text`          | Yes      | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `mapping_version` | `text`          | No       | —                                                  |
| `error_code`      | `text`          | Yes      | —                                                  |

**Constraints / indexes:** index exchange_id; sanitized errors only.

#### `sync_runs` — Synchronization (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `connection_id` | `uuid`          | No       | FK → `system_connections.id`                       |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `cursor_before` | `text`          | Yes      | —                                                  |
| `cursor_after`  | `text`          | Yes      | —                                                  |
| `started_at`    | `timestamptz`   | No       | —                                                  |
| `finished_at`   | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** cursor advances only after committed success; no PHI cursor.

### Intelligence

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Assistance | `ai_requests`, `ai_request_sources`, `ai_outputs` |

#### `ai_requests` — Assistance (MVP)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `requester_id`   | `uuid`          | No       | FK → `users.id`                                    |
| `patient_id`     | `uuid`          | Yes      | FK → `patients.id`                                 |
| `workspace_id`   | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `task_type`      | `text`          | No       | —                                                  |
| `model_key`      | `text`          | Yes      | —                                                  |
| `prompt_version` | `text`          | No       | —                                                  |
| `mode`           | `text`          | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `correlation_id` | `uuid`          | No       | —                                                  |
| `error_code`     | `text`          | Yes      | —                                                  |

**Constraints / indexes:** mode synthetic/live; no raw prompt by default; reauthorize before result read.

#### `ai_request_sources` — Assistance (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule          |
| --------------- | --------------- | -------- | ------------------------- |
| `ai_request_id` | `uuid`          | No       | FK → `ai_requests.id`     |
| `record_id`     | `uuid`          | No       | FK → `patient_records.id` |

**Constraints / indexes:** unique pair; source authorization checked.

#### `ai_outputs` — Assistance (MVP)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `ai_request_id`      | `uuid`          | No       | FK → `ai_requests.id`                              |
| `output_document_id` | `uuid`          | Yes      | FK → `documents.id`                                |
| `output_text`        | `text`          | Yes      | —                                                  |
| `review_status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `generated_at`       | `timestamptz`   | No       | —                                                  |

**Constraints / indexes:** one output per request for MVP; protected derived PHI; expiry policy.

### Privacy

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ConsentManagement | `consent_grants`, `consent_scopes`, `consent_events` |

| RecordSharing | `share_links`, `share_link_records` |

#### `consent_grants` — ConsentManagement (MVP)

| Column                   | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------------ | --------------- | -------- | -------------------------------------------------- |
| `patient_id`             | `uuid`          | No       | FK → `patients.id`                                 |
| `grantor_user_id`        | `uuid`          | No       | FK → `users.id`                                    |
| `recipient_user_id`      | `uuid`          | Yes      | FK → `users.id`                                    |
| `recipient_workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `purpose`                | `text`          | No       | —                                                  |
| `status`                 | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `valid_from`             | `timestamptz`   | No       | —                                                  |
| `valid_until`            | `timestamptz`   | Yes      | —                                                  |
| `revoked_at`             | `timestamptz`   | Yes      | —                                                  |
| `version`                | `integer`       | No       | —                                                  |

**Constraints / indexes:** exactly one recipient; validity ordered; revoked terminal; index patient_id,status.

#### `consent_scopes` — ConsentManagement (MVP)

| Column        | PostgreSQL type | Nullable | Reference / rule          |
| ------------- | --------------- | -------- | ------------------------- |
| `consent_id`  | `uuid`          | No       | FK → `consent_grants.id`  |
| `record_kind` | `text`          | Yes      | —                         |
| `record_id`   | `uuid`          | Yes      | FK → `patient_records.id` |
| `action`      | `text`          | No       | —                         |

**Constraints / indexes:** at least one explicit scope; verify record belongs to consent patient; no wildcard default.

#### `consent_events` — ConsentManagement (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule         |
| --------------- | --------------- | -------- | ------------------------ |
| `consent_id`    | `uuid`          | No       | FK → `consent_grants.id` |
| `actor_user_id` | `uuid`          | No       | FK → `users.id`          |
| `event_type`    | `text`          | No       | —                        |
| `occurred_at`   | `timestamptz`   | No       | —                        |
| `reason_code`   | `text`          | Yes      | —                        |

**Constraints / indexes:** append only; transactional with grant state.

#### `share_links` — RecordSharing (MVP)

| Column       | PostgreSQL type | Nullable | Reference / rule               |
| ------------ | --------------- | -------- | ------------------------------ |
| `consent_id` | `uuid`          | No       | FK → `consent_grants.id`       |
| `created_by` | `uuid`          | No       | FK → `users.id`                |
| `token_hash` | `text`          | No       | Unique digest; never raw token |
| `expires_at` | `timestamptz`   | No       | —                              |
| `revoked_at` | `timestamptz`   | Yes      | —                              |

**Constraints / indexes:** unique token_hash; enforce consent on every use; no raw token.

#### `share_link_records` — RecordSharing (MVP)

| Column          | PostgreSQL type | Nullable | Reference / rule          |
| --------------- | --------------- | -------- | ------------------------- |
| `share_link_id` | `uuid`          | No       | FK → `share_links.id`     |
| `record_id`     | `uuid`          | No       | FK → `patient_records.id` |

**Constraints / indexes:** unique pair; subset of consent scope.

### Analytics

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Dashboards | Scoped aggregate queries, no persisted clinical duplicate. |

### SharedServices

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| DocumentManagement | `documents`, `document_records` |

#### `documents` — DocumentManagement (MVP)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`   | `uuid`          | Yes      | FK → `patients.id`                                 |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `uploaded_by`  | `uuid`          | No       | FK → `users.id`                                    |
| `storage_key`  | `text`          | No       | —                                                  |
| `content_type` | `text`          | No       | —                                                  |
| `size_bytes`   | `bigint`        | No       | —                                                  |
| `sha256`       | `text`          | No       | —                                                  |
| `scan_status`  | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** unique storage_key; size >0; private storage; owner context required.

#### `document_records` — DocumentManagement (MVP)

| Column        | PostgreSQL type | Nullable | Reference / rule          |
| ------------- | --------------- | -------- | ------------------------- |
| `document_id` | `uuid`          | No       | FK → `documents.id`       |
| `record_id`   | `uuid`          | No       | FK → `patient_records.id` |

**Constraints / indexes:** unique pair; patient scope checked.

## Security, indexes and lifecycle

| Area          | Required design / acceptance                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Authorization | Authenticate; resolve active membership/workspace; check role/capability, object, purpose and consent; deny by default. Admin cannot read patient records by default.                                                                                                                                                                                                                                                                                               |
| Consent       | Validate grantor authority; explicit recipient, purpose, actions and resource scope; valid_from <= now < valid_until when present; revoked grants never revive; version changes audited. A relationship or accepted connection does not grant access.                                                                                                                                                                                                               |
| Revocation    | Recheck before every protected read, export, link redemption, queued operation and AI output. Serialize sensitive reads/writes against grant changes as appropriate; invalidate caches; already exported copies cannot be recalled.                                                                                                                                                                                                                                 |
| RLS           | Defense in depth after policy matrix and threat model. Use transaction-scoped trusted context, connection pool reset, FORCE ROW LEVEL SECURITY where appropriate; deny absent context. Test owner bypass, background workers and cross-tenant joins. Do not assume RLS is implemented.                                                                                                                                                                              |
| Secrets       | Hash random session/reset/share tokens; password hashes via framework; connector secrets in secret manager, store references only. No raw credentials or clinical payloads in logs.                                                                                                                                                                                                                                                                                 |
| Documents     | Private object storage, validated MIME and size, scan/quarantine, authorized short-lived download, no public object URLs for PHI.                                                                                                                                                                                                                                                                                                                                   |
| Indexes       | FK indexes as query patterns require; patient_records(patient_id,event_at DESC,id), patient_records(workspace_id,patient_id,event_at DESC,id), memberships(workspace_id,user_id), consent_grants(patient_id,status,valid_from), exchange_transactions(connection_id,status,received_at), audit_events(target_type,target_id,occurred_at), appointments(workspace_id,starts_at,id). Verify EXPLAIN on representative synthetic data; no speculative index explosion. |
| Public search | Only approved fields and published records, six categories. Optional PostgreSQL tsvector GIN or pg_trgm after benchmarking; stable sort plus id; allowlisted fields, capped pages; never mix private records into public index.                                                                                                                                                                                                                                     |
| Audit         | Append-only event writes; actor, action, target ID, outcome, correlation and time. Separate DB grants; no PHI, passwords or tokens. Retention subject to approved policy.                                                                                                                                                                                                                                                                                           |
| Recovery      | Encrypted backups, restricted restore, point-in-time recovery when configured, test restore and migration upgrade. No production migrate:fresh.                                                                                                                                                                                                                                                                                                                     |

## Interoperability and AI persistence

FHIR R4 MVP: Patient resolves via verified external_patient_mappings; Observation maps to observations plus patient_records; DiagnosticReport maps to diagnostic_reports with explicit result references; Bundle maps to exchange_transactions and transformation_outcomes. Validate resource type, required supported subset, references, source identity, version and authorized patient. Same idempotency key + same digest returns prior outcome; changed digest is conflict. Duplicate resource/version cannot overwrite clinician records; reject or review conflict. Commit atomic accepted bundle and provenance before advancing cursor. Unsupported content fails safely. Payload storage is optional encrypted private quarantine with approved retention; no unrestricted URLs or arbitrary external requests. No full FHIR conformance, HL7 v2 or DICOM claim.

AI uses ai_requests, ai_request_sources and ai_outputs under Laravel ownership. Assistant, clinical_intelligence, documents, extraction, summarization, retrieval, safety and evaluation may be stateless; no required AI-owned database. Document metadata lives in documents; retrieval is authorized and scoped. Evaluation fixtures are synthetic and version-controlled; safety checks return sanitized codes. No raw prompts by default; output is derived sensitive data with source lineage and review state. No autonomous clinical write. Full AI extensions may add controlled knowledge indexing and workflow runs only after privacy and model approval; vector storage is optional, not required for MVP.

## Migration and implementation sequence

1. Audit existing migrations and choose identity/session ADR. Preserve existing Laravel framework tables or migrate them explicitly; do not create a second users table. Test clean install and upgrade.
2. Install reviewed extensions; create identity, roles/capabilities, organizations, workspaces, memberships and audit foundations.
3. Patient/professional profiles, healthcare organizations, facilities, specialties, catalogue and public discovery projection.
4. Patient relationships/connections, consent and explicit grants; add policy matrix and negative tests before clinical access.
5. Patient record envelope and clinical subtypes, notes, diagnostic orders/results and provenance; enforce composite scope and version invariants.
6. Appointments/schedules, prescriptions, private documents, sharing links and health projections.
7. External system, connection, mapping, exchange, transformation and synchronization tables; synthetic import tests.
8. AI request/source/output metadata; authorized source-aware response and review tests.
9. Add indexes and optional RLS after validating policy context, test migrations and seed; verify all five apps through vertical slices. For FK cycles, add constraints after both tables exist; topologically sort actual dependencies rather than treating this phase list as literal DDL order.

## Acceptance tests and seed plan

- Deterministic fictional patient A/B, delegate, two unrelated workspaces, professional, admin, six published catalogue categories, one unpublished result. No real PHI.
- Duplicate email, invalid FK, duplicate active membership/connection, mismatched scope, incorrect clinical subtype, invalid date range and invalid money/unit shape must fail.
- Patient A cannot read B; workspace X cannot read Y; admin cannot read clinical records without explicit authorization; accepted connection alone denies; authorized grant allows only scoped actions; revoke then deny share link, export and AI result.
- Concurrent slot booking, duplicate import, differing payload with same idempotency key, wrong external patient mapping, malformed bundle and failed cursor update are tested.
- Final note amendment preserves original; report observations remain linked; timeline orders by clinical event time not import time; graph links correspond to source records.
- Test private file access and revocation, log redaction, backup restore, clean migrations and forward upgrade on real PostgreSQL test database. SQLite is insufficient for PostgreSQL-specific behavior.

## Route-to-data contract and verification

Every operation in the corresponding route registry must be mapped to an owner module, request/response schema, policy, affected tables or projection, transaction boundary and tests before implementation. Frontend pages do not imply separate tables. Read models are projections, not a table per screen. Route aliases and action routes share authoritative entities. No destructive delete for finalized clinical, audit or posted financial history. The module inventory above covers registry modules, not an individually approved payload specification for every route.

## Open decisions

- Confirm Laravel authentication/session strategy and UUID migration of existing users; decide exact role/capability catalog and participation model.
- Approve consent purpose/action vocabulary, delegated authority, emergency exception policy (not MVP), record lifecycle and retention rules.
- Confirm clinical coding systems, unit semantics, FHIR mapping and patient identity linkage; clinical review required.
- Choose private object storage, encryption/key management and backup policies; approve AI model/provider and derived output retention.
- Validate table-specific CHECKs, unique/exclusion constraints, FK scope and RLS in executable migrations; full-project finance, clinical operations, emergency and supply workflows require additional detailed review.

**Verification:** Generated dictionary references were checked for existing target table names and unique table names. No PostgreSQL DDL was run, no migration applied, no runtime/security/conformance claim. Existing source and companion documents remain unchanged.
