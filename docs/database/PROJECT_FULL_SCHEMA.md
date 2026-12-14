# SwasthoLink — Full Project Database Schema

**Historical full-project reference:** not the MVP runtime inventory or a deployment requirement. Use the corresponding MVP document and actual source for current implementation.

**Revision:** Proposed v1.0 | 2026-12-14
**Status:** Target architecture, pending approval and implementation.
**Coverage:** 19 API domains, 215 route-registry modules, 240 proposed business tables. Counts exclude framework tables and nonmaterialized projections.

## Source baseline

Reviewed PROJECT_IDEA.md, MVP_SCOPE.md, MVP_ROUTES.md, PROJECT_ALL_ROUTES.md and DEVELOPMENT_GUIDE.md in the current workspace. Inspected migration file declarations in swastholink-mvp-complete-structure.zip. The schema below is newly proposed, not an extraction of existing database state. Existing source migrations declare:

- `services/api/database/migrations/0001_01_01_000000_create_users_table.php`: `users`, `password_reset_tokens`, `sessions`
- `services/api/database/migrations/0001_01_01_000001_create_cache_table.php`: `cache`, `cache_locks`
- `services/api/database/migrations/0001_01_01_000002_create_jobs_table.php`: `jobs`, `job_batches`, `failed_jobs`

Framework table schemas are version-controlled by Laravel; preserve or explicitly migrate them. Proposed users UUID/password_hash shape requires reconciliation with existing framework users/password conventions. Session strategy is unresolved; user_sessions/account_tokens are target alternatives to framework session/reset storage, not a requirement to keep both. Cache/jobs may use Redis or framework DB tables per deployment. No migration executed.

## Architecture and implementation contract

- PostgreSQL 16 is the proposed authoritative database, aligned with the development guide. Laravel owns all business writes, transactions, authorization and migrations. Redis is optional cache/queue support, not an authority for identity, records or consent. FastAPI receives authorized minimal context and returns validated assistance; it has no direct clinical write access. Frontends never connect directly to PostgreSQL.
- Use one relational database with snake_case table names in the default application schema for MVP; domain headings denote ownership, not separate databases. Full project extends the same identifiers and tables; do not fork a second patient or identity database. Separate database roles for migrations, API runtime, read-only reporting and optional workers. Never give the application role superuser or BYPASSRLS.
- One user identity can hold several participation contexts. Platform organizations are canonical identities; healthcare organizations are linked public profiles. Workspace is the operational authorization scope. Patient record ownership is separate from patient identity. Access requires policy, context, resource scope and applicable consent; a connection or role alone is insufficient.
- This document is a **proposed logical/physical design specification**, not executable migrations or an assertion that tables currently exist. Exact status enums, external authentication transport, retention periods, clinical terminology, finance rules and production controls require ADR/review. Existing route registries are proposed in part; no route is promoted by this document.

## Column notation and common rules

Every table below has `id uuid PRIMARY KEY`, `created_at timestamptz NOT NULL DEFAULT now()` and `updated_at timestamptz NOT NULL DEFAULT now()` unless append-only, where omit `updated_at`. Application generates UUIDs or a reviewed database default; never reuse identifiers. All listed columns are NOT NULL unless marked nullable. `@table` denotes a UUID FK to `table.id`; use ON DELETE RESTRICT/NO ACTION by default, and index referencing columns where needed. No global cascade across clinical, consent, audit or finance history. Junctions retain surrogate UUIDs and unique business keys. `ts` = timestamptz, `int` = integer, `bool` = boolean, `char3` = char(3), `numeric` = numeric with precision selected by semantic unit, `citext` = case-insensitive text extension (or normalized email with unique functional index after ADR). All times UTC; local timezone is display/scheduling metadata. Use decimal values for observations and quantities; never binary floats for money. Monetary values in integer minor units plus ISO currency; currency and rounding rules explicitly agreed. `text` status values require table-specific CHECK or FK to controlled code sets; do not use unrestricted strings in actual migrations. JSONB only for bounded configuration, structured noncanonical metadata or approved payloads; canonical relationships remain typed FKs. No blanket soft delete. Status transitions and immutable histories are explicit.

### Scope integrity

For every tenant-owned row, establish workspace directly or through an unambiguous FK parent. Add composite unique keys and composite FKs (or transactional constraint triggers where necessary) to enforce same patient/workspace across linked records, facilities, encounters, orders, memberships and consent. A simple UUID FK alone does not prove tenant consistency. Global public catalogue tables have no patient data. For clinical subtype tables, enforce one subtype per patient_records envelope, matching record_kind and ownership; create envelope and subtype atomically. Final records are immutable except controlled lifecycle fields; amendments create new linked versions. Add nullable `supersedes_record_id` FK to patient_records, unique when superseded, and enforce same subject/kind/workspace and no cycles. Derived data never bypasses authorization.

## Full-platform extension invariants

| Domain                       | Additional constraints and release gates                                                                                                                                                                                                                                                                                                                                                                     |
| ---------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Platform / HealthcareNetwork | Unique workspace settings key; unique master data namespace/code/version; unique profession/organization type code and slug; participation and invitation expiry/state; verified professional scope and facility linkage.                                                                                                                                                                                    |
| PersonalHealth / Clinical    | All derived views authorized; subtype records unique by record_id where one-to-one; clinical terminology and versioned amendments reviewed by clinicians; plans do not imply consent.                                                                                                                                                                                                                        |
| CareDelivery                 | Unique active program enrollment per patient/program where appropriate; consistent patient/episode/workspace lineage; schedule conflicts prevented; transitions require recipient acceptance.                                                                                                                                                                                                                |
| Diagnostics                  | Unique accession within issuing laboratory; imaging UID validated; final report review and amendment traceability; storage private; no DICOM claim without separate implementation.                                                                                                                                                                                                                          |
| MedicationManagement         | Positive dispense quantities; medication identifiers versioned; clinician authority for prescriptions and reconciliation; no automated prescribing.                                                                                                                                                                                                                                                          |
| HealthcareOperations         | Unique department/ward/bed/equipment code within parent; prevent concurrent overlapping active bed assignments and room bookings via exclusion constraints or transactional locking; admission/discharge and transfer transitions atomic.                                                                                                                                                                    |
| MedicalResponse              | Restricted location access; one active response per request where policy allows; dispatch/assignment lifecycle, handover acceptance and auditable transitions; not a live emergency service until separately validated.                                                                                                                                                                                      |
| HealthcareAccess             | Exactly one item target per access_order_item, positive quantity and capacity; review rating 1–5, one review per eligible booking/author; no invented availability; public publication moderation.                                                                                                                                                                                                           |
| Finance                      | Nonnegative amounts (except explicitly signed adjustments); currency consistency per invoice/payment/journal; unique provider transaction keys and idempotency; refund <= settled amount net previous refunds; immutable posted journal entries, balanced debit/credit per currency and workspace, transactional posting; never store card PAN/CVV; accounting and jurisdiction rules require expert review. |
| SupplyChain                  | Positive order/receipt/transfer quantities; stock movement nonzero, unique idempotency within warehouse; product/batch consistency, stock availability under lock, atomic transfer pair, recall and expiry restrictions; stock balance derived from movement ledger.                                                                                                                                         |
| Interoperability             | Unique external org/system keys; patient matching reviewed rather than auto-linked; reconciliation retains original source; webhook signature and replay controls.                                                                                                                                                                                                                                           |
| Intelligence                 | Conversation and sources scoped; reviews and model versions traceable; no unauthorized vector search; no autonomous clinical writes.                                                                                                                                                                                                                                                                         |
| Privacy / Governance         | Consent remains authority; access_grants cannot exceed consent; retention and legal holds reviewed before deletion; policies versioned; incidents and complaints restricted.                                                                                                                                                                                                                                 |
| Analytics                    | Approved purpose, scope and disclosure thresholds; aggregates not blanket access to raw PHI; avoid small-cell reidentification; reporting parameters validated.                                                                                                                                                                                                                                              |
| ContentManagement            | Unique slugs per content type; exactly one target for featured_content and seo_metadata; published assets explicitly public and never clinical documents.                                                                                                                                                                                                                                                    |
| SharedServices               | Thread participation checked for each message; notification content minimized; webhook event/attempt unique; workflow steps unique by instance/key when nonrepeatable; support access restricted.                                                                                                                                                                                                            |

Full AI feature persistence map: agents/operational intelligence/population health/knowledge/embeddings/classification/recommendations/workflows/executions use ai_requests, ai_tasks, ai_workflows, knowledge_sources, ai_outputs, ai_reviews and workflow_instances as appropriate. Proposed optional retrieval index must enforce document ACL and deletion, not create a second source of clinical truth. Full feature names follow PROJECT_ALL_ROUTES.md; not all require a dedicated table. Expand each module with specific workflow ADR and migration before release. Financial, emergency, regulated clinical and population-health operations are deferred pending separate product and safety review.

## Domain and module inventory

| Domain               | Modules | Proposed tables |
| -------------------- | ------: | --------------: |
| Platform             |      15 |              20 |
| HealthcareNetwork    |      14 |              15 |
| PersonalHealth       |       8 |               3 |
| Clinical             |      13 |              12 |
| CareDelivery         |      18 |              19 |
| Diagnostics          |       9 |              11 |
| MedicationManagement |       7 |               8 |
| HealthcareOperations |      18 |              20 |
| MedicalResponse      |      13 |              13 |
| HealthcareAccess     |      12 |              13 |
| Finance              |      20 |              24 |
| SupplyChain          |      13 |              18 |
| Interoperability     |       9 |              11 |
| Intelligence         |       9 |              12 |
| Privacy              |       6 |              10 |
| Governance           |      10 |              10 |
| Analytics            |       6 |               1 |
| ContentManagement    |       7 |               7 |
| SharedServices       |       8 |              13 |
| Total                |     215 |             240 |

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

| AccessManagement | `access_reviews` |

| Participation | `participations` |

| Organizations | `organizations` |

| Memberships | `memberships` |

| Invitations | `invitations` |

| Workspaces | `workspaces` |

| Locations | `locations` |

| Configuration | `workspace_settings` |

| MasterData | `master_data_entries` |

| Verification | `verification_requests` |

| Security | `security_events` |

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

#### `access_reviews` — AccessManagement (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule      |
| --------------- | --------------- | -------- | --------------------- |
| `workspace_id`  | `uuid`          | No       | FK → `workspaces.id`  |
| `reviewer_id`   | `uuid`          | No       | FK → `users.id`       |
| `membership_id` | `uuid`          | No       | FK → `memberships.id` |
| `decision`      | `text`          | No       | —                     |
| `reviewed_at`   | `timestamptz`   | No       | —                     |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `participations` — Participation (Full)

| Column             | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------ | --------------- | -------- | -------------------------------------------------- |
| `user_id`          | `uuid`          | No       | FK → `users.id`                                    |
| `workspace_id`     | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `participant_type` | `text`          | No       | —                                                  |
| `status`           | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `invitations` — Invitations (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule               |
| -------------- | --------------- | -------- | ------------------------------ |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`           |
| `invited_by`   | `uuid`          | No       | FK → `users.id`                |
| `email`        | `citext`        | No       | —                              |
| `token_hash`   | `text`          | No       | Unique digest; never raw token |
| `expires_at`   | `timestamptz`   | No       | —                              |
| `accepted_at`  | `timestamptz`   | Yes      | —                              |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `locations` — Locations (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule        |
| ----------------- | --------------- | -------- | ----------------------- |
| `organization_id` | `uuid`          | No       | FK → `organizations.id` |
| `name`            | `text`          | No       | —                       |
| `address`         | `text`          | No       | —                       |
| `latitude`        | `numeric`       | Yes      | —                       |
| `longitude`       | `numeric`       | Yes      | —                       |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `workspace_settings` — Configuration (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule     |
| -------------- | --------------- | -------- | -------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id` |
| `setting_key`  | `text`          | No       | —                    |
| `value`        | `jsonb`         | No       | —                    |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `master_data_entries` — MasterData (Full)

| Column      | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------- | --------------- | -------- | -------------------------------------------------- |
| `namespace` | `text`          | No       | —                                                  |
| `code`      | `text`          | No       | —                                                  |
| `display`   | `text`          | No       | —                                                  |
| `version`   | `text`          | No       | —                                                  |
| `status`    | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `security_events` — Security (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule |
| ---------------- | --------------- | -------- | ---------------- |
| `user_id`        | `uuid`          | Yes      | FK → `users.id`  |
| `event_type`     | `text`          | No       | —                |
| `occurred_at`    | `timestamptz`   | No       | —                |
| `outcome`        | `text`          | No       | —                |
| `correlation_id` | `uuid`          | No       | —                |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### HealthcareNetwork

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Patients | `patients` |

| PatientRelationships | `patient_relationships` |

| PatientConnections | `patient_connections` |

| Professionals | `professionals`, `professional_affiliations` |

| ProfessionalCredentials | `professional_credentials` |

| ProfessionalPractice | `professional_practices` |

| ProfessionalScopes | `professional_scopes` |

| Professions | `professions` |

| Providers | `provider_profiles` |

| HealthcareOrganizations | `healthcare_organizations` |

| HealthcareFacilities | `healthcare_facilities` |

| OrganizationTypes | `organization_types` |

| Specialties | `specialties`, `professional_specialties` |

| HealthcareDirectory | Published professional and organization profiles, specialties and affiliations. |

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

#### `professional_practices` — ProfessionalPractice (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `workspace_id`    | `uuid`          | No       | FK → `workspaces.id`                               |
| `facility_id`     | `uuid`          | Yes      | FK → `healthcare_facilities.id`                    |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `professional_scopes` — ProfessionalScopes (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `specialty_id`    | `uuid`          | Yes      | FK → `specialties.id`                              |
| `scope_code`      | `text`          | No       | —                                                  |
| `valid_until`     | `timestamptz`   | Yes      | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `professions` — Professions (Full)

| Column   | PostgreSQL type | Nullable | Reference / rule                                   |
| -------- | --------------- | -------- | -------------------------------------------------- |
| `code`   | `text`          | No       | —                                                  |
| `name`   | `text`          | No       | —                                                  |
| `slug`   | `text`          | No       | —                                                  |
| `status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `provider_profiles` — Providers (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id`       | `uuid`          | No       | FK → `workspaces.id`                               |
| `public_name`        | `text`          | No       | —                                                  |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `organization_types` — OrganizationTypes (Full)

| Column   | PostgreSQL type | Nullable | Reference / rule                                   |
| -------- | --------------- | -------- | -------------------------------------------------- |
| `code`   | `text`          | No       | —                                                  |
| `name`   | `text`          | No       | —                                                  |
| `slug`   | `text`          | No       | —                                                  |
| `status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### PersonalHealth

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| HealthProfiles | Authorized projection of patient_records, diagnoses, allergies, observations, prescriptions and diagnostic_reports; no independent clinical truth. |

| HealthTimeline | Authorized chronological UNION over patient_records; stable event_at,id ordering. |

| HealthGraph | Authorized nodes/edges derived from explicit encounter, report, order and provenance relationships; no causal inference. |

| HealthPassport | Authorized allowlisted snapshot from clinical records and consent; share_links for controlled access. |

| HealthMonitoring | `health_monitoring_plans` |

| PreventiveHealth | `preventive_health_plans` |

| MaternalHealth | `maternal_health_episodes` |

| FamilyHealth | patients + patient_relationships + consent_grants; explicit delegation. |

#### `health_monitoring_plans` — HealthMonitoring (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `metric_code`  | `text`          | No       | —                                                  |
| `frequency`    | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `preventive_health_plans` — PreventiveHealth (Full)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`        | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id`      | `uuid`          | No       | FK → `workspaces.id`                               |
| `intervention_code` | `text`          | No       | —                                                  |
| `due_on`            | `date`          | Yes      | —                                                  |
| `status`            | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `maternal_health_episodes` — MaternalHealth (Full)

| Column             | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------ | --------------- | -------- | -------------------------------------------------- |
| `patient_id`       | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id`     | `uuid`          | No       | FK → `workspaces.id`                               |
| `started_on`       | `date`          | No       | —                                                  |
| `estimated_due_on` | `date`          | Yes      | —                                                  |
| `status`           | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Clinical

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| PatientRecords | `patient_records` |

| Encounters | `encounters` |

| ClinicalNotes | `clinical_notes` |

| Diagnoses | `diagnoses` |

| Conditions | `conditions` |

| Allergies | `allergies` |

| Observations | `observations` |

| Procedures | `procedures` |

| Immunizations | `immunizations` |

| CarePlans | `care_plans` |

| Referrals | `referrals` |

| ClinicalDocuments | documents + document_records + patient_records. |

| ClinicalDecisionSupport | `clinical_decision_reviews` |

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

#### `conditions` — Conditions (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`   | `uuid`          | No       | FK → `patient_records.id`                          |
| `onset_on`    | `date`          | Yes      | —                                                  |
| `code_system` | `text`          | Yes      | —                                                  |
| `code`        | `text`          | Yes      | —                                                  |
| `display`     | `text`          | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `procedures` — Procedures (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`      | `uuid`          | No       | FK → `patient_records.id`                          |
| `encounter_id`   | `uuid`          | Yes      | FK → `encounters.id`                               |
| `procedure_code` | `text`          | No       | —                                                  |
| `performed_at`   | `timestamptz`   | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `immunizations` — Immunizations (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`       | `uuid`          | No       | FK → `patient_records.id`                          |
| `vaccine_code`    | `text`          | No       | —                                                  |
| `administered_at` | `timestamptz`   | No       | —                                                  |
| `lot_number`      | `text`          | Yes      | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_plans` — CarePlans (Full)

| Column      | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------- | --------------- | -------- | -------------------------------------------------- |
| `record_id` | `uuid`          | No       | FK → `patient_records.id`                          |
| `title`     | `text`          | No       | —                                                  |
| `goal_text` | `text`          | No       | —                                                  |
| `starts_on` | `date`          | No       | —                                                  |
| `ends_on`   | `date`          | Yes      | —                                                  |
| `status`    | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `referrals` — Referrals (Full)

| Column                      | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`                 | `uuid`          | No       | FK → `patient_records.id`                          |
| `referring_professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `recipient_workspace_id`    | `uuid`          | No       | FK → `workspaces.id`                               |
| `reason`                    | `text`          | No       | —                                                  |
| `status`                    | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `clinical_decision_reviews` — ClinicalDecisionSupport (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`      | `uuid`          | No       | FK → `patient_records.id`                          |
| `ai_request_id`  | `uuid`          | Yes      | FK → `ai_requests.id`                              |
| `reviewer_id`    | `uuid`          | Yes      | FK → `users.id`                                    |
| `recommendation` | `text`          | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### CareDelivery

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Appointments | `appointments` |

| Scheduling | `schedules`, `schedule_slots` |

| Consultations | `consultations` |

| Telehealth | `telehealth_sessions` |

| CareCoordination | `care_coordination_cases` |

| CarePrograms | `care_programs` |

| CareEnrollment | `care_enrollments` |

| CareEpisodes | `care_episodes` |

| Caregivers | `caregiver_assignments` |

| CareVisits | `care_visits` |

| CareTasks | `care_tasks` |

| HomeCare | `home_care_plans` |

| Rehabilitation | `rehabilitation_sessions` |

| MedicationSupport | `medication_support_tasks` |

| PatientEngagement | `patient_engagement_events` |

| FollowUps | `follow_ups` |

| CareEscalations | `care_escalations` |

| CareTransitions | `care_transitions` |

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

#### `telehealth_sessions` — Telehealth (Full)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `consultation_id`      | `uuid`          | No       | FK → `consultations.id`                            |
| `provider_session_ref` | `text`          | No       | —                                                  |
| `starts_at`            | `timestamptz`   | Yes      | —                                                  |
| `ends_at`              | `timestamptz`   | Yes      | —                                                  |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_coordination_cases` — CareCoordination (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`     | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id`   | `uuid`          | No       | FK → `workspaces.id`                               |
| `coordinator_id` | `uuid`          | No       | FK → `users.id`                                    |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_programs` — CarePrograms (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `name`         | `text`          | No       | —                                                  |
| `description`  | `text`          | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_enrollments` — CareEnrollment (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `program_id`  | `uuid`          | No       | FK → `care_programs.id`                            |
| `patient_id`  | `uuid`          | No       | FK → `patients.id`                                 |
| `enrolled_at` | `timestamptz`   | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_episodes` — CareEpisodes (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`    | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id`  | `uuid`          | No       | FK → `workspaces.id`                               |
| `enrollment_id` | `uuid`          | Yes      | FK → `care_enrollments.id`                         |
| `starts_at`     | `timestamptz`   | No       | —                                                  |
| `ends_at`       | `timestamptz`   | Yes      | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `caregiver_assignments` — Caregivers (Full)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`        | `uuid`          | No       | FK → `care_episodes.id`                            |
| `caregiver_user_id` | `uuid`          | No       | FK → `users.id`                                    |
| `relationship_id`   | `uuid`          | Yes      | FK → `patient_relationships.id`                    |
| `status`            | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_visits` — CareVisits (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`      | `uuid`          | No       | FK → `care_episodes.id`                            |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `scheduled_at`    | `timestamptz`   | No       | —                                                  |
| `encounter_id`    | `uuid`          | Yes      | FK → `encounters.id`                               |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_tasks` — CareTasks (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`  | `uuid`          | No       | FK → `care_episodes.id`                            |
| `assigned_to` | `uuid`          | Yes      | FK → `users.id`                                    |
| `title`       | `text`          | No       | —                                                  |
| `due_at`      | `timestamptz`   | Yes      | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `home_care_plans` — HomeCare (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`      | `uuid`          | No       | FK → `care_episodes.id`                            |
| `service_address` | `text`          | No       | —                                                  |
| `instructions`    | `text`          | Yes      | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `rehabilitation_sessions` — Rehabilitation (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`      | `uuid`          | No       | FK → `care_episodes.id`                            |
| `professional_id` | `uuid`          | No       | FK → `professionals.id`                            |
| `scheduled_at`    | `timestamptz`   | No       | —                                                  |
| `progress_note`   | `text`          | Yes      | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medication_support_tasks` — MedicationSupport (Full)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`           | `uuid`          | No       | FK → `care_episodes.id`                            |
| `prescription_item_id` | `uuid`          | No       | FK → `prescription_items.id`                       |
| `due_at`               | `timestamptz`   | No       | —                                                  |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `patient_engagement_events` — PatientEngagement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule     |
| -------------- | --------------- | -------- | -------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`   |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id` |
| `channel`      | `text`          | No       | —                    |
| `event_type`   | `text`          | No       | —                    |
| `occurred_at`  | `timestamptz`   | No       | —                    |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `follow_ups` — FollowUps (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`     | `uuid`          | No       | FK → `care_episodes.id`                            |
| `appointment_id` | `uuid`          | Yes      | FK → `appointments.id`                             |
| `due_at`         | `timestamptz`   | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_escalations` — CareEscalations (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`  | `uuid`          | No       | FK → `care_episodes.id`                            |
| `reason_code` | `text`          | No       | —                                                  |
| `assigned_to` | `uuid`          | Yes      | FK → `users.id`                                    |
| `raised_at`   | `timestamptz`   | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `care_transitions` — CareTransitions (Full)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `episode_id`           | `uuid`          | No       | FK → `care_episodes.id`                            |
| `from_workspace_id`    | `uuid`          | No       | FK → `workspaces.id`                               |
| `to_workspace_id`      | `uuid`          | No       | FK → `workspaces.id`                               |
| `handover_document_id` | `uuid`          | Yes      | FK → `documents.id`                                |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Diagnostics

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| TestCatalog | `test_catalog`, `test_offerings` |

| DiagnosticOrders | `diagnostic_orders`, `diagnostic_order_items` |

| Laboratory | `laboratory_work_items` |

| Imaging | `imaging_studies` |

| SpecimenManagement | `specimens` |

| DiagnosticProcessing | `diagnostic_processing_events` |

| DiagnosticResults | `diagnostic_reports`, `diagnostic_result_items` |

| DiagnosticReports | diagnostic_reports + diagnostic_result_items; existing ownership retained. |

| DiagnosticQuality | `diagnostic_quality_reviews` |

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

#### `laboratory_work_items` — Laboratory (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `order_item_id` | `uuid`          | No       | FK → `diagnostic_order_items.id`                   |
| `workspace_id`  | `uuid`          | No       | FK → `workspaces.id`                               |
| `assigned_to`   | `uuid`          | Yes      | FK → `users.id`                                    |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `imaging_studies` — Imaging (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `order_item_id` | `uuid`          | No       | FK → `diagnostic_order_items.id`                   |
| `study_uid`     | `text`          | No       | —                                                  |
| `modality`      | `text`          | No       | —                                                  |
| `storage_ref`   | `text`          | Yes      | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `specimens` — SpecimenManagement (Full)

| Column             | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------ | --------------- | -------- | -------------------------------------------------- |
| `order_item_id`    | `uuid`          | No       | FK → `diagnostic_order_items.id`                   |
| `accession_number` | `text`          | No       | —                                                  |
| `specimen_type`    | `text`          | No       | —                                                  |
| `collected_at`     | `timestamptz`   | Yes      | —                                                  |
| `status`           | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `diagnostic_processing_events` — DiagnosticProcessing (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                 |
| --------------- | --------------- | -------- | -------------------------------- |
| `order_item_id` | `uuid`          | No       | FK → `diagnostic_order_items.id` |
| `actor_id`      | `uuid`          | Yes      | FK → `users.id`                  |
| `step`          | `text`          | No       | —                                |
| `occurred_at`   | `timestamptz`   | No       | —                                |
| `outcome`       | `text`          | No       | —                                |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `diagnostic_quality_reviews` — DiagnosticQuality (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule             |
| ------------- | --------------- | -------- | ---------------------------- |
| `report_id`   | `uuid`          | No       | FK → `diagnostic_reports.id` |
| `reviewer_id` | `uuid`          | No       | FK → `users.id`              |
| `outcome`     | `text`          | No       | —                            |
| `reviewed_at` | `timestamptz`   | No       | —                            |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### MedicationManagement

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| MedicationCatalog | `medication_catalog` |

| Prescriptions | `prescriptions`, `prescription_items` |

| MedicationDispensing | `medication_dispenses` |

| MedicationAdministration | `medication_administrations` |

| MedicationReconciliation | `medication_reconciliations` |

| MedicationSafety | `medication_safety_reviews` |

| Refills | `refill_requests` |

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

#### `medication_catalog` — MedicationCatalog (Full)

| Column     | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------- | --------------- | -------- | -------------------------------------------------- |
| `code`     | `text`          | No       | —                                                  |
| `name`     | `text`          | No       | —                                                  |
| `strength` | `text`          | Yes      | —                                                  |
| `form`     | `text`          | Yes      | —                                                  |
| `status`   | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medication_dispenses` — MedicationDispensing (Full)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `prescription_item_id` | `uuid`          | No       | FK → `prescription_items.id`                       |
| `workspace_id`         | `uuid`          | No       | FK → `workspaces.id`                               |
| `quantity`             | `numeric`       | No       | Positive quantity                                  |
| `dispensed_at`         | `timestamptz`   | No       | —                                                  |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medication_administrations` — MedicationAdministration (Full)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `prescription_item_id` | `uuid`          | No       | FK → `prescription_items.id`                       |
| `administered_by`      | `uuid`          | No       | FK → `users.id`                                    |
| `administered_at`      | `timestamptz`   | No       | —                                                  |
| `dose_text`            | `text`          | No       | —                                                  |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medication_reconciliations` — MedicationReconciliation (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `record_id`     | `uuid`          | No       | FK → `patient_records.id`                          |
| `reviewer_id`   | `uuid`          | No       | FK → `professionals.id`                            |
| `reconciled_at` | `timestamptz`   | No       | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medication_safety_reviews` — MedicationSafety (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `prescription_id` | `uuid`          | No       | FK → `prescriptions.id`                            |
| `reviewer_id`     | `uuid`          | Yes      | FK → `users.id`                                    |
| `alert_code`      | `text`          | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `refill_requests` — Refills (Full)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `prescription_item_id` | `uuid`          | No       | FK → `prescription_items.id`                       |
| `requested_by`         | `uuid`          | No       | FK → `users.id`                                    |
| `requested_at`         | `timestamptz`   | No       | —                                                  |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### HealthcareOperations

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| InstitutionalManagement | `institutional_profiles` |

| DepartmentManagement | `departments` |

| OutpatientManagement | `outpatient_visits` |

| InpatientManagement | `inpatient_stays` |

| AdmissionManagement | `admission_requests` |

| DischargeManagement | `discharge_summaries` |

| TransferManagement | `patient_transfers` |

| QueueManagement | `queue_tickets` |

| BedManagement | `beds`, `bed_assignments` |

| WardManagement | `wards` |

| NursingManagement | `nursing_notes` |

| EmergencyManagement | `emergency_visits` |

| CriticalCare | `critical_care_stays` |

| OperatingRoomManagement | `operating_rooms`, `operation_bookings` |

| BloodServices | `blood_units` |

| WorkforceManagement | `workforce_shifts` |

| FacilityManagement | `facility_maintenance` |

| EquipmentManagement | `equipment_assets` |

#### `institutional_profiles` — InstitutionalManagement (Full)

| Column             | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------ | --------------- | -------- | -------------------------------------------------- |
| `organization_id`  | `uuid`          | No       | FK → `organizations.id`                            |
| `institution_code` | `text`          | No       | —                                                  |
| `status`           | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `departments` — DepartmentManagement (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `facility_id` | `uuid`          | No       | FK → `healthcare_facilities.id`                    |
| `name`        | `text`          | No       | —                                                  |
| `code`        | `text`          | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `outpatient_visits` — OutpatientManagement (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `encounter_id`  | `uuid`          | No       | FK → `encounters.id`                               |
| `department_id` | `uuid`          | No       | FK → `departments.id`                              |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `inpatient_stays` — InpatientManagement (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`    | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id`  | `uuid`          | No       | FK → `workspaces.id`                               |
| `facility_id`   | `uuid`          | No       | FK → `healthcare_facilities.id`                    |
| `admitted_at`   | `timestamptz`   | No       | —                                                  |
| `discharged_at` | `timestamptz`   | Yes      | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `admission_requests` — AdmissionManagement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `requested_by` | `uuid`          | No       | FK → `users.id`                                    |
| `stay_id`      | `uuid`          | Yes      | FK → `inpatient_stays.id`                          |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `discharge_summaries` — DischargeManagement (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `stay_id`     | `uuid`          | No       | FK → `inpatient_stays.id`                          |
| `record_id`   | `uuid`          | No       | FK → `patient_records.id`                          |
| `approved_by` | `uuid`          | Yes      | FK → `professionals.id`                            |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `patient_transfers` — TransferManagement (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `stay_id`            | `uuid`          | No       | FK → `inpatient_stays.id`                          |
| `from_department_id` | `uuid`          | No       | FK → `departments.id`                              |
| `to_department_id`   | `uuid`          | No       | FK → `departments.id`                              |
| `transferred_at`     | `timestamptz`   | Yes      | —                                                  |
| `status`             | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `queue_tickets` — QueueManagement (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id`   | `uuid`          | No       | FK → `workspaces.id`                               |
| `department_id`  | `uuid`          | No       | FK → `departments.id`                              |
| `appointment_id` | `uuid`          | Yes      | FK → `appointments.id`                             |
| `ticket_number`  | `text`          | No       | —                                                  |
| `service_date`   | `date`          | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `wards` — WardManagement (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `facility_id`   | `uuid`          | No       | FK → `healthcare_facilities.id`                    |
| `department_id` | `uuid`          | Yes      | FK → `departments.id`                              |
| `code`          | `text`          | No       | —                                                  |
| `name`          | `text`          | No       | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `beds` — BedManagement (Full)

| Column    | PostgreSQL type | Nullable | Reference / rule                                   |
| --------- | --------------- | -------- | -------------------------------------------------- |
| `ward_id` | `uuid`          | No       | FK → `wards.id`                                    |
| `code`    | `text`          | No       | —                                                  |
| `status`  | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `bed_assignments` — BedManagement (Full)

| Column      | PostgreSQL type | Nullable | Reference / rule          |
| ----------- | --------------- | -------- | ------------------------- |
| `bed_id`    | `uuid`          | No       | FK → `beds.id`            |
| `stay_id`   | `uuid`          | No       | FK → `inpatient_stays.id` |
| `starts_at` | `timestamptz`   | No       | —                         |
| `ends_at`   | `timestamptz`   | Yes      | —                         |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `nursing_notes` — NursingManagement (Full)

| Column      | PostgreSQL type | Nullable | Reference / rule          |
| ----------- | --------------- | -------- | ------------------------- |
| `stay_id`   | `uuid`          | No       | FK → `inpatient_stays.id` |
| `record_id` | `uuid`          | No       | FK → `patient_records.id` |
| `nurse_id`  | `uuid`          | No       | FK → `professionals.id`   |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `emergency_visits` — EmergencyManagement (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `encounter_id`  | `uuid`          | No       | FK → `encounters.id`                               |
| `department_id` | `uuid`          | No       | FK → `departments.id`                              |
| `triage_code`   | `text`          | Yes      | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `critical_care_stays` — CriticalCare (Full)

| Column       | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------ | --------------- | -------- | -------------------------------------------------- |
| `stay_id`    | `uuid`          | No       | FK → `inpatient_stays.id`                          |
| `started_at` | `timestamptz`   | No       | —                                                  |
| `ended_at`   | `timestamptz`   | Yes      | —                                                  |
| `status`     | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `operating_rooms` — OperatingRoomManagement (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `facility_id` | `uuid`          | No       | FK → `healthcare_facilities.id`                    |
| `code`        | `text`          | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `operation_bookings` — OperatingRoomManagement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `room_id`      | `uuid`          | No       | FK → `operating_rooms.id`                          |
| `encounter_id` | `uuid`          | No       | FK → `encounters.id`                               |
| `starts_at`    | `timestamptz`   | No       | —                                                  |
| `ends_at`      | `timestamptz`   | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `blood_units` — BloodServices (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `unit_code`    | `text`          | No       | —                                                  |
| `blood_group`  | `text`          | No       | —                                                  |
| `expires_at`   | `timestamptz`   | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `workforce_shifts` — WorkforceManagement (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `membership_id` | `uuid`          | No       | FK → `memberships.id`                              |
| `starts_at`     | `timestamptz`   | No       | —                                                  |
| `ends_at`       | `timestamptz`   | No       | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `facility_maintenance` — FacilityManagement (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `facility_id` | `uuid`          | No       | FK → `healthcare_facilities.id`                    |
| `description` | `text`          | No       | —                                                  |
| `due_at`      | `timestamptz`   | Yes      | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `equipment_assets` — EquipmentManagement (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `facility_id`    | `uuid`          | No       | FK → `healthcare_facilities.id`                    |
| `asset_code`     | `text`          | No       | —                                                  |
| `equipment_type` | `text`          | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### MedicalResponse

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ResponseRequests | `response_requests` |

| Dispatch | `dispatch_events` |

| ActiveResponses | `active_responses` |

| ResponseAssignments | `response_assignments` |

| ResponseIncidents | `response_incidents` |

| PrehospitalCare | `prehospital_records` |

| MedicalTransfers | `medical_transfers` |

| MedicalTransportation | `medical_transport_trips` |

| MedicalHandovers | `medical_handovers` |

| Responders | `responders` |

| FleetManagement | `fleet_vehicles` |

| Coverage | `coverage_areas` |

| Readiness | `readiness_checks` |

#### `response_requests` — ResponseRequests (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`    | `uuid`          | Yes      | FK → `patients.id`                                 |
| `requester_id`  | `uuid`          | Yes      | FK → `users.id`                                    |
| `location_text` | `text`          | No       | —                                                  |
| `requested_at`  | `timestamptz`   | No       | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `dispatch_events` — Dispatch (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule            |
| --------------- | --------------- | -------- | --------------------------- |
| `request_id`    | `uuid`          | No       | FK → `response_requests.id` |
| `dispatcher_id` | `uuid`          | No       | FK → `users.id`             |
| `occurred_at`   | `timestamptz`   | No       | —                           |
| `event_type`    | `text`          | No       | —                           |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `active_responses` — ActiveResponses (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `request_id`   | `uuid`          | No       | FK → `response_requests.id`                        |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `started_at`   | `timestamptz`   | No       | —                                                  |
| `ended_at`     | `timestamptz`   | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `responders` — Responders (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `professional_id` | `uuid`          | Yes      | FK → `professionals.id`                            |
| `membership_id`   | `uuid`          | No       | FK → `memberships.id`                              |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `response_assignments` — ResponseAssignments (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `response_id`  | `uuid`          | No       | FK → `active_responses.id`                         |
| `responder_id` | `uuid`          | No       | FK → `responders.id`                               |
| `assigned_at`  | `timestamptz`   | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `response_incidents` — ResponseIncidents (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `response_id` | `uuid`          | No       | FK → `active_responses.id`                         |
| `event_type`  | `text`          | No       | —                                                  |
| `occurred_at` | `timestamptz`   | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `prehospital_records` — PrehospitalCare (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule           |
| ------------- | --------------- | -------- | -------------------------- |
| `response_id` | `uuid`          | No       | FK → `active_responses.id` |
| `record_id`   | `uuid`          | No       | FK → `patient_records.id`  |
| `author_id`   | `uuid`          | No       | FK → `users.id`            |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medical_transfers` — MedicalTransfers (Full)

| Column                    | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------------- | --------------- | -------- | -------------------------------------------------- |
| `response_id`             | `uuid`          | No       | FK → `active_responses.id`                         |
| `origin_facility_id`      | `uuid`          | Yes      | FK → `healthcare_facilities.id`                    |
| `destination_facility_id` | `uuid`          | Yes      | FK → `healthcare_facilities.id`                    |
| `status`                  | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `fleet_vehicles` — FleetManagement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `vehicle_code` | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medical_transport_trips` — MedicalTransportation (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `transfer_id`  | `uuid`          | No       | FK → `medical_transfers.id`                        |
| `vehicle_id`   | `uuid`          | No       | FK → `fleet_vehicles.id`                           |
| `departure_at` | `timestamptz`   | Yes      | —                                                  |
| `arrival_at`   | `timestamptz`   | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `medical_handovers` — MedicalHandovers (Full)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `transfer_id`       | `uuid`          | No       | FK → `medical_transfers.id`                        |
| `receiving_user_id` | `uuid`          | Yes      | FK → `users.id`                                    |
| `document_id`       | `uuid`          | Yes      | FK → `documents.id`                                |
| `accepted_at`       | `timestamptz`   | Yes      | —                                                  |
| `status`            | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `coverage_areas` — Coverage (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `area_code`    | `text`          | No       | —                                                  |
| `boundary`     | `jsonb`         | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `readiness_checks` — Readiness (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule         |
| -------------- | --------------- | -------- | ------------------------ |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`     |
| `vehicle_id`   | `uuid`          | Yes      | FK → `fleet_vehicles.id` |
| `checked_by`   | `uuid`          | No       | FK → `users.id`          |
| `checked_at`   | `timestamptz`   | No       | —                        |
| `outcome`      | `text`          | No       | —                        |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### HealthcareAccess

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ServiceCatalog | `service_catalog`, `service_offerings` |

| HealthcarePackages | `healthcare_packages`, `package_items` |

| Listings | `listings` |

| Offerings | service_offerings + test_offerings + healthcare_packages. |

| Availability | `offering_availability` |

| Bookings | `bookings` |

| Reservations | `reservations` |

| Orders | `access_orders`, `access_order_items` |

| Fulfillment | `fulfillment_events` |

| Promotions | `promotions` |

| Reviews | `reviews` |

| Discovery | Public approved catalogue projection across six categories; no PHI. |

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

#### `listings` — Listings (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id`       | `uuid`          | No       | FK → `workspaces.id`                               |
| `title`              | `text`          | No       | —                                                  |
| `slug`               | `text`          | No       | —                                                  |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `offering_availability` — Availability (Full)

| Column                | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------------- | --------------- | -------- | -------------------------------------------------- |
| `service_offering_id` | `uuid`          | No       | FK → `service_offerings.id`                        |
| `starts_at`           | `timestamptz`   | No       | —                                                  |
| `ends_at`             | `timestamptz`   | No       | —                                                  |
| `capacity`            | `integer`       | No       | —                                                  |
| `status`              | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `bookings` — Bookings (Full)

| Column                | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`          | `uuid`          | No       | FK → `patients.id`                                 |
| `service_offering_id` | `uuid`          | No       | FK → `service_offerings.id`                        |
| `appointment_id`      | `uuid`          | Yes      | FK → `appointments.id`                             |
| `status`              | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `reservations` — Reservations (Full)

| Column       | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------ | --------------- | -------- | -------------------------------------------------- |
| `booking_id` | `uuid`          | No       | FK → `bookings.id`                                 |
| `expires_at` | `timestamptz`   | No       | —                                                  |
| `status`     | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `access_orders` — Orders (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `ordered_at`   | `timestamptz`   | No       | —                                                  |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `access_order_items` — Orders (Full)

| Column                | PostgreSQL type | Nullable | Reference / rule              |
| --------------------- | --------------- | -------- | ----------------------------- |
| `order_id`            | `uuid`          | No       | FK → `access_orders.id`       |
| `service_offering_id` | `uuid`          | Yes      | FK → `service_offerings.id`   |
| `test_offering_id`    | `uuid`          | Yes      | FK → `test_offerings.id`      |
| `package_id`          | `uuid`          | Yes      | FK → `healthcare_packages.id` |
| `quantity`            | `integer`       | No       | Positive quantity             |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `fulfillment_events` — Fulfillment (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                   |
| --------------- | --------------- | -------- | -------------------------------------------------- |
| `order_item_id` | `uuid`          | No       | FK → `access_order_items.id`                       |
| `event_type`    | `text`          | No       | —                                                  |
| `occurred_at`   | `timestamptz`   | No       | —                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `promotions` — Promotions (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id`   | `uuid`          | No       | FK → `workspaces.id`                               |
| `code`           | `text`          | No       | —                                                  |
| `starts_at`      | `timestamptz`   | No       | —                                                  |
| `ends_at`        | `timestamptz`   | No       | —                                                  |
| `discount_kind`  | `text`          | No       | —                                                  |
| `discount_value` | `numeric`       | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `reviews` — Reviews (Full)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `booking_id`        | `uuid`          | No       | FK → `bookings.id`                                 |
| `author_id`         | `uuid`          | No       | FK → `users.id`                                    |
| `rating`            | `integer`       | No       | —                                                  |
| `body`              | `text`          | Yes      | —                                                  |
| `moderation_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Finance

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ServicePricing | `service_prices` |

| Estimates | `estimates`, `estimate_items` |

| Charges | `charges` |

| Billing | `billing_accounts` |

| Invoicing | `invoices`, `invoice_items` |

| Payments | `payments` |

| Refunds | `refunds` |

| Insurance | `insurers` |

| Coverage | `insurance_coverages` |

| Claims | `claims`, `claim_items` |

| Reimbursements | `reimbursements` |

| Receivables | `receivables` |

| Payables | `payables` |

| Compensation | `compensation_entries` |

| Commissions | `commissions` |

| Settlements | `settlements` |

| Accounting | `ledger_accounts` |

| Ledgers | `journal_entries`, `journal_lines` |

| FinancialReconciliation | `financial_reconciliations` |

| FinancialReporting | `financial_report_runs` |

#### `service_prices` — ServicePricing (Full)

| Column                | PostgreSQL type | Nullable | Reference / rule                                                                   |
| --------------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `service_offering_id` | `uuid`          | No       | FK → `service_offerings.id`                                                        |
| `amount_minor`        | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`            | `char(3)`       | No       | —                                                                                  |
| `effective_from`      | `timestamptz`   | No       | —                                                                                  |
| `effective_until`     | `timestamptz`   | Yes      | —                                                                                  |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `estimates` — Estimates (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`                                                                 |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                                                               |
| `currency`     | `char(3)`       | No       | —                                                                                  |
| `total_minor`  | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `expires_at`   | `timestamptz`   | Yes      | —                                                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `estimate_items` — Estimates (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                                                   |
| ------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `estimate_id` | `uuid`          | No       | FK → `estimates.id`                                                                |
| `description` | `text`          | No       | —                                                                                  |
| `quantity`    | `numeric`       | No       | Positive quantity                                                                  |
| `unit_minor`  | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `charges` — Charges (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`                                                                 |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                                                               |
| `encounter_id` | `uuid`          | Yes      | FK → `encounters.id`                                                               |
| `amount_minor` | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`     | `char(3)`       | No       | —                                                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `billing_accounts` — Billing (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `patient_id`   | `uuid`          | No       | FK → `patients.id`                                 |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `currency`     | `char(3)`       | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `invoices` — Invoicing (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `billing_account_id` | `uuid`          | No       | FK → `billing_accounts.id`                                                         |
| `invoice_number`     | `text`          | No       | —                                                                                  |
| `currency`           | `char(3)`       | No       | —                                                                                  |
| `total_minor`        | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `issued_at`          | `timestamptz`   | Yes      | —                                                                                  |
| `due_at`             | `timestamptz`   | Yes      | —                                                                                  |
| `status`             | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `invoice_items` — Invoicing (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `invoice_id`   | `uuid`          | No       | FK → `invoices.id`                                                                 |
| `charge_id`    | `uuid`          | Yes      | FK → `charges.id`                                                                  |
| `description`  | `text`          | No       | —                                                                                  |
| `amount_minor` | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `payments` — Payments (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                                                   |
| ----------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `invoice_id`      | `uuid`          | No       | FK → `invoices.id`                                                                 |
| `provider_ref`    | `text`          | No       | —                                                                                  |
| `idempotency_key` | `text`          | No       | —                                                                                  |
| `amount_minor`    | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`        | `char(3)`       | No       | —                                                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `refunds` — Refunds (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `payment_id`   | `uuid`          | No       | FK → `payments.id`                                                                 |
| `provider_ref` | `text`          | Yes      | —                                                                                  |
| `amount_minor` | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `insurers` — Insurance (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `organization_id` | `uuid`          | No       | FK → `organizations.id`                            |
| `insurer_code`    | `text`          | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `insurance_coverages` — Coverage (Full)

| Column             | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------ | --------------- | -------- | -------------------------------------------------- |
| `patient_id`       | `uuid`          | No       | FK → `patients.id`                                 |
| `insurer_id`       | `uuid`          | No       | FK → `insurers.id`                                 |
| `member_reference` | `text`          | No       | —                                                  |
| `valid_from`       | `date`          | No       | —                                                  |
| `valid_until`      | `date`          | Yes      | —                                                  |
| `status`           | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `claims` — Claims (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `coverage_id`  | `uuid`          | No       | FK → `insurance_coverages.id`                      |
| `invoice_id`   | `uuid`          | No       | FK → `invoices.id`                                 |
| `submitted_at` | `timestamptz`   | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `claim_items` — Claims (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                                                   |
| ----------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `claim_id`        | `uuid`          | No       | FK → `claims.id`                                                                   |
| `invoice_item_id` | `uuid`          | No       | FK → `invoice_items.id`                                                            |
| `claimed_minor`   | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `approved_minor`  | `bigint`        | Yes      | Integer minor units; currency consistency and nonnegative unless signed adjustment |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `reimbursements` — Reimbursements (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `claim_id`     | `uuid`          | No       | FK → `claims.id`                                                                   |
| `amount_minor` | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`     | `char(3)`       | No       | —                                                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `receivables` — Receivables (Full)

| Column       | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------ | --------------- | -------- | -------------------------------------------------- |
| `invoice_id` | `uuid`          | No       | FK → `invoices.id`                                 |
| `due_at`     | `timestamptz`   | No       | —                                                  |
| `status`     | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `payables` — Payables (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                                                   |
| ----------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `workspace_id`    | `uuid`          | No       | FK → `workspaces.id`                                                               |
| `counterparty_id` | `uuid`          | No       | FK → `organizations.id`                                                            |
| `amount_minor`    | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`        | `char(3)`       | No       | —                                                                                  |
| `due_at`          | `timestamptz`   | Yes      | —                                                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `compensation_entries` — Compensation (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule                                                                   |
| --------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `membership_id` | `uuid`          | No       | FK → `memberships.id`                                                              |
| `period_start`  | `date`          | No       | —                                                                                  |
| `period_end`    | `date`          | No       | —                                                                                  |
| `amount_minor`  | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`      | `char(3)`       | No       | —                                                                                  |
| `status`        | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `commissions` — Commissions (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                                                   |
| ---------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `payment_id`     | `uuid`          | No       | FK → `payments.id`                                                                 |
| `beneficiary_id` | `uuid`          | No       | FK → `organizations.id`                                                            |
| `amount_minor`   | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `settlements` — Settlements (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                                                               |
| `provider_ref` | `text`          | No       | —                                                                                  |
| `amount_minor` | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `currency`     | `char(3)`       | No       | —                                                                                  |
| `settled_at`   | `timestamptz`   | Yes      | —                                                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required                                 |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ledger_accounts` — Accounting (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `code`         | `text`          | No       | —                                                  |
| `account_type` | `text`          | No       | —                                                  |
| `currency`     | `char(3)`       | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `journal_entries` — Ledgers (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `reference`    | `text`          | No       | —                                                  |
| `posted_at`    | `timestamptz`   | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `journal_lines` — Ledgers (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                                                   |
| -------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `journal_id`   | `uuid`          | No       | FK → `journal_entries.id`                                                          |
| `account_id`   | `uuid`          | No       | FK → `ledger_accounts.id`                                                          |
| `debit_minor`  | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |
| `credit_minor` | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `financial_reconciliations` — FinancialReconciliation (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `period_start` | `date`          | No       | —                                                  |
| `period_end`   | `date`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `financial_report_runs` — FinancialReporting (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `report_type`  | `text`          | No       | —                                                  |
| `period_start` | `date`          | No       | —                                                  |
| `period_end`   | `date`          | No       | —                                                  |
| `document_id`  | `uuid`          | Yes      | FK → `documents.id`                                |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### SupplyChain

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ProductCatalog | `products` |

| Inventory | `stock_movements` |

| Batches | `product_batches` |

| Warehouses | `warehouses` |

| Suppliers | `suppliers` |

| Procurement | `procurement_cases` |

| Requisitions | `requisitions`, `requisition_items` |

| PurchaseOrders | `purchase_orders`, `purchase_order_items` |

| Receiving | `receipts`, `receipt_items` |

| StockTransfers | `stock_transfers`, `stock_transfer_items` |

| Distribution | `distribution_orders`, `distribution_items` |

| Returns | `stock_returns` |

| Recalls | `product_recalls` |

#### `products` — ProductCatalog (Full)

| Column   | PostgreSQL type | Nullable | Reference / rule                                   |
| -------- | --------------- | -------- | -------------------------------------------------- |
| `code`   | `text`          | No       | —                                                  |
| `name`   | `text`          | No       | —                                                  |
| `unit`   | `text`          | No       | —                                                  |
| `status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `warehouses` — Warehouses (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `facility_id`  | `uuid`          | Yes      | FK → `healthcare_facilities.id`                    |
| `name`         | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `product_batches` — Batches (Full)

| Column       | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------ | --------------- | -------- | -------------------------------------------------- |
| `product_id` | `uuid`          | No       | FK → `products.id`                                 |
| `lot_number` | `text`          | No       | —                                                  |
| `expires_on` | `date`          | Yes      | —                                                  |
| `status`     | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `stock_movements` — Inventory (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule          |
| ----------------- | --------------- | -------- | ------------------------- |
| `warehouse_id`    | `uuid`          | No       | FK → `warehouses.id`      |
| `batch_id`        | `uuid`          | No       | FK → `product_batches.id` |
| `quantity_delta`  | `numeric`       | No       | —                         |
| `movement_type`   | `text`          | No       | —                         |
| `occurred_at`     | `timestamptz`   | No       | —                         |
| `idempotency_key` | `text`          | No       | —                         |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `suppliers` — Suppliers (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `organization_id` | `uuid`          | No       | FK → `organizations.id`                            |
| `supplier_code`   | `text`          | No       | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `procurement_cases` — Procurement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `requested_by` | `uuid`          | No       | FK → `users.id`                                    |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `requisitions` — Requisitions (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `case_id`      | `uuid`          | No       | FK → `procurement_cases.id`                        |
| `requested_by` | `uuid`          | No       | FK → `users.id`                                    |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `requisition_items` — Requisitions (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule       |
| ---------------- | --------------- | -------- | ---------------------- |
| `requisition_id` | `uuid`          | No       | FK → `requisitions.id` |
| `product_id`     | `uuid`          | No       | FK → `products.id`     |
| `quantity`       | `numeric`       | No       | Positive quantity      |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `purchase_orders` — PurchaseOrders (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `case_id`     | `uuid`          | No       | FK → `procurement_cases.id`                        |
| `supplier_id` | `uuid`          | No       | FK → `suppliers.id`                                |
| `currency`    | `char(3)`       | No       | —                                                  |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `purchase_order_items` — PurchaseOrders (Full)

| Column              | PostgreSQL type | Nullable | Reference / rule                                                                   |
| ------------------- | --------------- | -------- | ---------------------------------------------------------------------------------- |
| `purchase_order_id` | `uuid`          | No       | FK → `purchase_orders.id`                                                          |
| `product_id`        | `uuid`          | No       | FK → `products.id`                                                                 |
| `quantity`          | `numeric`       | No       | Positive quantity                                                                  |
| `unit_minor`        | `bigint`        | No       | Integer minor units; currency consistency and nonnegative unless signed adjustment |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `receipts` — Receiving (Full)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `purchase_order_id` | `uuid`          | No       | FK → `purchase_orders.id`                          |
| `warehouse_id`      | `uuid`          | No       | FK → `warehouses.id`                               |
| `received_at`       | `timestamptz`   | No       | —                                                  |
| `status`            | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `receipt_items` — Receiving (Full)

| Column                   | PostgreSQL type | Nullable | Reference / rule               |
| ------------------------ | --------------- | -------- | ------------------------------ |
| `receipt_id`             | `uuid`          | No       | FK → `receipts.id`             |
| `purchase_order_item_id` | `uuid`          | No       | FK → `purchase_order_items.id` |
| `batch_id`               | `uuid`          | No       | FK → `product_batches.id`      |
| `quantity`               | `numeric`       | No       | Positive quantity              |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `stock_transfers` — StockTransfers (Full)

| Column              | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------- | --------------- | -------- | -------------------------------------------------- |
| `from_warehouse_id` | `uuid`          | No       | FK → `warehouses.id`                               |
| `to_warehouse_id`   | `uuid`          | No       | FK → `warehouses.id`                               |
| `status`            | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `stock_transfer_items` — StockTransfers (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule          |
| ------------- | --------------- | -------- | ------------------------- |
| `transfer_id` | `uuid`          | No       | FK → `stock_transfers.id` |
| `batch_id`    | `uuid`          | No       | FK → `product_batches.id` |
| `quantity`    | `numeric`       | No       | Positive quantity         |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `distribution_orders` — Distribution (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `warehouse_id` | `uuid`          | No       | FK → `warehouses.id`                               |
| `recipient_id` | `uuid`          | No       | FK → `organizations.id`                            |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `distribution_items` — Distribution (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule              |
| ----------------- | --------------- | -------- | ----------------------------- |
| `distribution_id` | `uuid`          | No       | FK → `distribution_orders.id` |
| `batch_id`        | `uuid`          | No       | FK → `product_batches.id`     |
| `quantity`        | `numeric`       | No       | Positive quantity             |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `stock_returns` — Returns (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `warehouse_id` | `uuid`          | No       | FK → `warehouses.id`                               |
| `batch_id`     | `uuid`          | No       | FK → `product_batches.id`                          |
| `quantity`     | `numeric`       | No       | Positive quantity                                  |
| `reason_code`  | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `product_recalls` — Recalls (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `batch_id`     | `uuid`          | No       | FK → `product_batches.id`                          |
| `reason`       | `text`          | No       | —                                                  |
| `initiated_at` | `timestamptz`   | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Interoperability

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| IntegrationGateway | `integration_ingress_events` |

| ExternalOrganizations | `external_organizations` |

| ExternalSystems | `external_systems` |

| ConnectionManagement | `system_connections` |

| DataExchange | `external_patient_mappings`, `exchange_transactions`, `source_records` |

| DataTransformation | `transformation_outcomes` |

| PatientMatching | `patient_match_reviews` |

| Synchronization | `sync_runs` |

| Reconciliation | `exchange_reconciliations` |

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

#### `integration_ingress_events` — IntegrationGateway (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule             |
| ---------------- | --------------- | -------- | ---------------------------- |
| `connection_id`  | `uuid`          | No       | FK → `system_connections.id` |
| `correlation_id` | `uuid`          | No       | —                            |
| `received_at`    | `timestamptz`   | No       | —                            |
| `outcome`        | `text`          | No       | —                            |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `external_organizations` — ExternalOrganizations (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule           |
| -------------------- | --------------- | -------- | -------------------------- |
| `external_system_id` | `uuid`          | No       | FK → `external_systems.id` |
| `organization_id`    | `uuid`          | No       | FK → `organizations.id`    |
| `external_key`       | `text`          | No       | —                          |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `patient_match_reviews` — PatientMatching (Full)

| Column                 | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------------- | --------------- | -------- | -------------------------------------------------- |
| `external_system_id`   | `uuid`          | No       | FK → `external_systems.id`                         |
| `external_key`         | `text`          | No       | —                                                  |
| `candidate_patient_id` | `uuid`          | Yes      | FK → `patients.id`                                 |
| `reviewer_id`          | `uuid`          | Yes      | FK → `users.id`                                    |
| `status`               | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `exchange_reconciliations` — Reconciliation (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `exchange_id`     | `uuid`          | No       | FK → `exchange_transactions.id`                    |
| `reviewer_id`     | `uuid`          | Yes      | FK → `users.id`                                    |
| `resolution_code` | `text`          | Yes      | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Intelligence

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Conversations | `ai_conversations`, `ai_messages` |

| Assistance | `ai_requests`, `ai_request_sources`, `ai_outputs` |

| AssistedTasks | `ai_tasks` |

| AssistedWorkflows | `ai_workflows` |

| KnowledgeAccess | `knowledge_sources` |

| AISettings | `ai_settings` |

| AIUsage | `ai_usage_events` |

| AIFeedback | `ai_feedback` |

| AIReview | `ai_reviews` |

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

#### `ai_conversations` — Conversations (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `owner_id`     | `uuid`          | No       | FK → `users.id`                                    |
| `patient_id`   | `uuid`          | Yes      | FK → `patients.id`                                 |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_messages` — Conversations (Full)

| Column             | PostgreSQL type | Nullable | Reference / rule           |
| ------------------ | --------------- | -------- | -------------------------- |
| `conversation_id`  | `uuid`          | No       | FK → `ai_conversations.id` |
| `request_id`       | `uuid`          | Yes      | FK → `ai_requests.id`      |
| `role`             | `text`          | No       | —                          |
| `body`             | `text`          | No       | —                          |
| `created_event_at` | `timestamptz`   | No       | —                          |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_tasks` — AssistedTasks (Full)

| Column       | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------ | --------------- | -------- | -------------------------------------------------- |
| `request_id` | `uuid`          | No       | FK → `ai_requests.id`                              |
| `task_type`  | `text`          | No       | —                                                  |
| `status`     | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_workflows` — AssistedWorkflows (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `workflow_key` | `text`          | No       | —                                                  |
| `version`      | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `knowledge_sources` — KnowledgeAccess (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `document_id`  | `uuid`          | No       | FK → `documents.id`                                |
| `version`      | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_settings` — AISettings (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule     |
| ---------------- | --------------- | -------- | -------------------- |
| `workspace_id`   | `uuid`          | No       | FK → `workspaces.id` |
| `model_key`      | `text`          | No       | —                    |
| `policy_version` | `text`          | No       | —                    |
| `enabled`        | `boolean`       | No       | —                    |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_usage_events` — AIUsage (Full)

| Column          | PostgreSQL type | Nullable | Reference / rule      |
| --------------- | --------------- | -------- | --------------------- |
| `request_id`    | `uuid`          | No       | FK → `ai_requests.id` |
| `input_tokens`  | `integer`       | Yes      | —                     |
| `output_tokens` | `integer`       | Yes      | —                     |
| `duration_ms`   | `integer`       | Yes      | —                     |
| `occurred_at`   | `timestamptz`   | No       | —                     |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_feedback` — AIFeedback (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule     |
| ------------- | --------------- | -------- | -------------------- |
| `output_id`   | `uuid`          | No       | FK → `ai_outputs.id` |
| `user_id`     | `uuid`          | No       | FK → `users.id`      |
| `rating`      | `integer`       | Yes      | —                    |
| `reason_code` | `text`          | Yes      | —                    |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_reviews` — AIReview (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule     |
| ------------- | --------------- | -------- | -------------------- |
| `output_id`   | `uuid`          | No       | FK → `ai_outputs.id` |
| `reviewer_id` | `uuid`          | No       | FK → `users.id`      |
| `decision`    | `text`          | No       | —                    |
| `reviewed_at` | `timestamptz`   | No       | —                    |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Privacy

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| ConsentManagement | `consent_grants`, `consent_scopes`, `consent_events` |

| AccessGrants | `access_grants` |

| RecordSharing | `share_links`, `share_link_records` |

| PrivacyPreferences | `privacy_preferences` |

| DataSubjectRequests | `data_subject_requests` |

| DataRetention | `retention_rules`, `legal_holds` |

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

#### `access_grants` — AccessGrants (Full)

| Column                    | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------------- | --------------- | -------- | -------------------------------------------------- |
| `consent_id`              | `uuid`          | No       | FK → `consent_grants.id`                           |
| `recipient_membership_id` | `uuid`          | Yes      | FK → `memberships.id`                              |
| `capability_id`           | `uuid`          | No       | FK → `capabilities.id`                             |
| `status`                  | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `privacy_preferences` — PrivacyPreferences (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule |
| ---------------- | --------------- | -------- | ---------------- |
| `user_id`        | `uuid`          | No       | FK → `users.id`  |
| `preference_key` | `text`          | No       | —                |
| `enabled`        | `boolean`       | No       | —                |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `data_subject_requests` — DataSubjectRequests (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `user_id`      | `uuid`          | No       | FK → `users.id`                                    |
| `patient_id`   | `uuid`          | Yes      | FK → `patients.id`                                 |
| `request_type` | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `resolved_at`  | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `retention_rules` — DataRetention (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `record_kind`    | `text`          | No       | —                                                  |
| `jurisdiction`   | `text`          | No       | —                                                  |
| `policy_version` | `text`          | No       | —                                                  |
| `retention_days` | `integer`       | Yes      | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `legal_holds` — DataRetention (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule          |
| ------------- | --------------- | -------- | ------------------------- |
| `patient_id`  | `uuid`          | Yes      | FK → `patients.id`        |
| `record_id`   | `uuid`          | Yes      | FK → `patient_records.id` |
| `reason_code` | `text`          | No       | —                         |
| `starts_at`   | `timestamptz`   | No       | —                         |
| `released_at` | `timestamptz`   | Yes      | —                         |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Governance

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Policies | `governance_policies` |

| Compliance | `compliance_assessments` |

| Assurance | `assurance_reviews` |

| QualityManagement | `quality_events` |

| RiskManagement | `risk_register` |

| ClinicalSafety | `clinical_safety_cases` |

| IncidentManagement | `incidents` |

| AIGovernance | `ai_governance_reviews` |

| Complaints | `complaints` |

| Disputes | `disputes` |

#### `governance_policies` — Policies (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `policy_key`   | `text`          | No       | —                                                  |
| `version`      | `text`          | No       | —                                                  |
| `document_id`  | `uuid`          | Yes      | FK → `documents.id`                                |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `compliance_assessments` — Compliance (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `framework`    | `text`          | No       | —                                                  |
| `assessed_at`  | `timestamptz`   | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `assurance_reviews` — Assurance (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule     |
| -------------- | --------------- | -------- | -------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id` |
| `reviewer_id`  | `uuid`          | No       | FK → `users.id`      |
| `outcome`      | `text`          | No       | —                    |
| `reviewed_at`  | `timestamptz`   | No       | —                    |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `quality_events` — QualityManagement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `category`     | `text`          | No       | —                                                  |
| `occurred_at`  | `timestamptz`   | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `risk_register` — RiskManagement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `description`  | `text`          | No       | —                                                  |
| `likelihood`   | `text`          | No       | —                                                  |
| `impact`       | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `clinical_safety_cases` — ClinicalSafety (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `record_id`    | `uuid`          | Yes      | FK → `patient_records.id`                          |
| `risk_id`      | `uuid`          | Yes      | FK → `risk_register.id`                            |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `incidents` — IncidentManagement (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `category`     | `text`          | No       | —                                                  |
| `occurred_at`  | `timestamptz`   | No       | —                                                  |
| `severity`     | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `ai_governance_reviews` — AIGovernance (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule |
| ---------------- | --------------- | -------- | ---------------- |
| `model_key`      | `text`          | No       | —                |
| `policy_version` | `text`          | No       | —                |
| `reviewer_id`    | `uuid`          | No       | FK → `users.id`  |
| `decision`       | `text`          | No       | —                |
| `reviewed_at`    | `timestamptz`   | No       | —                |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `complaints` — Complaints (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `submitted_by` | `uuid`          | No       | FK → `users.id`                                    |
| `category`     | `text`          | No       | —                                                  |
| `body`         | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `disputes` — Disputes (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `complaint_id` | `uuid`          | Yes      | FK → `complaints.id`                               |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `resolution`   | `text`          | Yes      | —                                                  |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### Analytics

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| BusinessAnalytics | Scoped aggregates of authorized finance and access data. |

| ClinicalAnalytics | Authorized clinical aggregate views; suppress sensitive small groups. |

| OperationalAnalytics | Scoped aggregate views of operations and queues. |

| PopulationHealth | Approved de-identified aggregates; no raw patient exports. |

| Dashboards | Scoped aggregate queries, no persisted clinical duplicate. |

| Reporting | `analytics_report_runs` |

#### `analytics_report_runs` — Reporting (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `requested_by` | `uuid`          | No       | FK → `users.id`                                    |
| `report_kind`  | `text`          | No       | —                                                  |
| `parameters`   | `jsonb`         | No       | —                                                  |
| `document_id`  | `uuid`          | Yes      | FK → `documents.id`                                |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### ContentManagement

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Pages | `content_pages` |

| Articles | `articles` |

| Announcements | `announcements` |

| Banners | `banners` |

| FeaturedContent | `featured_content` |

| Media | `media_assets` |

| SEO | `seo_metadata` |

#### `content_pages` — Pages (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `slug`               | `text`          | No       | —                                                  |
| `title`              | `text`          | No       | —                                                  |
| `body`               | `text`          | No       | —                                                  |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `published_at`       | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `articles` — Articles (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `slug`               | `text`          | No       | —                                                  |
| `title`              | `text`          | No       | —                                                  |
| `body`               | `text`          | No       | —                                                  |
| `author_id`          | `uuid`          | No       | FK → `users.id`                                    |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |
| `published_at`       | `timestamptz`   | Yes      | —                                                  |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `announcements` — Announcements (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `title`        | `text`          | No       | —                                                  |
| `body`         | `text`          | No       | —                                                  |
| `starts_at`    | `timestamptz`   | No       | —                                                  |
| `ends_at`      | `timestamptz`   | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `banners` — Banners (Full)

| Column             | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------------ | --------------- | -------- | -------------------------------------------------- |
| `title`            | `text`          | No       | —                                                  |
| `document_id`      | `uuid`          | Yes      | FK → `documents.id`                                |
| `destination_path` | `text`          | Yes      | —                                                  |
| `starts_at`        | `timestamptz`   | No       | —                                                  |
| `ends_at`          | `timestamptz`   | Yes      | —                                                  |
| `status`           | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `featured_content` — FeaturedContent (Full)

| Column       | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------ | --------------- | -------- | -------------------------------------------------- |
| `page_id`    | `uuid`          | Yes      | FK → `content_pages.id`                            |
| `article_id` | `uuid`          | Yes      | FK → `articles.id`                                 |
| `position`   | `integer`       | No       | —                                                  |
| `status`     | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `media_assets` — Media (Full)

| Column               | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------------- | --------------- | -------- | -------------------------------------------------- |
| `document_id`        | `uuid`          | No       | FK → `documents.id`                                |
| `alt_text`           | `text`          | Yes      | —                                                  |
| `publication_status` | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `seo_metadata` — SEO (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule        |
| ---------------- | --------------- | -------- | ----------------------- |
| `page_id`        | `uuid`          | Yes      | FK → `content_pages.id` |
| `article_id`     | `uuid`          | Yes      | FK → `articles.id`      |
| `title`          | `text`          | No       | —                       |
| `description`    | `text`          | Yes      | —                       |
| `canonical_path` | `text`          | Yes      | —                       |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

### SharedServices

| Module | Persistence ownership / projection |
| ------ | ---------------------------------- |

| Communication | `communication_preferences` |

| Notifications | `notifications` |

| Messaging | `message_threads`, `message_participants`, `messages` |

| DocumentManagement | `documents`, `document_records` |

| Search | Authorized scoped query/index projections; public search separate from clinical. |

| Workflow | `workflow_instances`, `workflow_steps` |

| Webhooks | `webhook_subscriptions`, `webhook_deliveries` |

| Support | `support_tickets`, `support_messages` |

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

#### `communication_preferences` — Communication (Full)

| Column    | PostgreSQL type | Nullable | Reference / rule |
| --------- | --------------- | -------- | ---------------- |
| `user_id` | `uuid`          | No       | FK → `users.id`  |
| `channel` | `text`          | No       | —                |
| `enabled` | `boolean`       | No       | —                |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `notifications` — Notifications (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `user_id`      | `uuid`          | No       | FK → `users.id`                                    |
| `template_key` | `text`          | No       | —                                                  |
| `read_at`      | `timestamptz`   | Yes      | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `message_threads` — Messaging (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `patient_id`   | `uuid`          | Yes      | FK → `patients.id`                                 |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `message_participants` — Messaging (Full)

| Column      | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------- | --------------- | -------- | -------------------------------------------------- |
| `thread_id` | `uuid`          | No       | FK → `message_threads.id`                          |
| `user_id`   | `uuid`          | No       | FK → `users.id`                                    |
| `status`    | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `messages` — Messaging (Full)

| Column      | PostgreSQL type | Nullable | Reference / rule          |
| ----------- | --------------- | -------- | ------------------------- |
| `thread_id` | `uuid`          | No       | FK → `message_threads.id` |
| `sender_id` | `uuid`          | No       | FK → `users.id`           |
| `body`      | `text`          | No       | —                         |
| `sent_at`   | `timestamptz`   | No       | —                         |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `workflow_instances` — Workflow (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `workspace_id` | `uuid`          | No       | FK → `workspaces.id`                               |
| `workflow_key` | `text`          | No       | —                                                  |
| `version`      | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `workflow_steps` — Workflow (Full)

| Column        | PostgreSQL type | Nullable | Reference / rule                                   |
| ------------- | --------------- | -------- | -------------------------------------------------- |
| `instance_id` | `uuid`          | No       | FK → `workflow_instances.id`                       |
| `step_key`    | `text`          | No       | —                                                  |
| `assigned_to` | `uuid`          | Yes      | FK → `users.id`                                    |
| `status`      | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `webhook_subscriptions` — Webhooks (Full)

| Column           | PostgreSQL type | Nullable | Reference / rule                                   |
| ---------------- | --------------- | -------- | -------------------------------------------------- |
| `connection_id`  | `uuid`          | No       | FK → `system_connections.id`                       |
| `event_type`     | `text`          | No       | —                                                  |
| `credential_ref` | `text`          | No       | —                                                  |
| `status`         | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `webhook_deliveries` — Webhooks (Full)

| Column            | PostgreSQL type | Nullable | Reference / rule                                   |
| ----------------- | --------------- | -------- | -------------------------------------------------- |
| `subscription_id` | `uuid`          | No       | FK → `webhook_subscriptions.id`                    |
| `event_key`       | `text`          | No       | —                                                  |
| `attempt`         | `integer`       | No       | —                                                  |
| `delivered_at`    | `timestamptz`   | Yes      | —                                                  |
| `status`          | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `support_tickets` — Support (Full)

| Column         | PostgreSQL type | Nullable | Reference / rule                                   |
| -------------- | --------------- | -------- | -------------------------------------------------- |
| `requester_id` | `uuid`          | No       | FK → `users.id`                                    |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`                               |
| `category`     | `text`          | No       | —                                                  |
| `status`       | `text`          | No       | Controlled lifecycle values; CHECK/lookup required |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

#### `support_messages` — Support (Full)

| Column      | PostgreSQL type | Nullable | Reference / rule          |
| ----------- | --------------- | -------- | ------------------------- |
| `ticket_id` | `uuid`          | No       | FK → `support_tickets.id` |
| `author_id` | `uuid`          | No       | FK → `users.id`           |
| `body`      | `text`          | No       | —                         |
| `sent_at`   | `timestamptz`   | No       | —                         |

**Constraints / indexes:** Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR..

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

## Full-project migration waves

After MVP gates: (1) platform governance and network metadata, (2) extended clinical and care delivery, diagnostics and medication, (3) healthcare operations and access orders, (4) interoperability, privacy and intelligence extensions, (5) finance ledger and billing, (6) supply chain, (7) medical response with separate safety gate, (8) content, shared services and approved analytics. Use FK topological order within each wave, forward-compatible migrations, feature flags and independent rollback/restore plans. Do not activate future generic CRUD routes merely because tables exist.

## Route-to-data contract and verification

Every operation in the corresponding route registry must be mapped to an owner module, request/response schema, policy, affected tables or projection, transaction boundary and tests before implementation. Frontend pages do not imply separate tables. Read models are projections, not a table per screen. Route aliases and action routes share authoritative entities. No destructive delete for finalized clinical, audit or posted financial history. The module inventory above covers registry modules, not an individually approved payload specification for every route.

## Open decisions

- Confirm Laravel authentication/session strategy and UUID migration of existing users; decide exact role/capability catalog and participation model.
- Approve consent purpose/action vocabulary, delegated authority, emergency exception policy (not MVP), record lifecycle and retention rules.
- Confirm clinical coding systems, unit semantics, FHIR mapping and patient identity linkage; clinical review required.
- Choose private object storage, encryption/key management and backup policies; approve AI model/provider and derived output retention.
- Validate table-specific CHECKs, unique/exclusion constraints, FK scope and RLS in executable migrations; full-project finance, clinical operations, emergency and supply workflows require additional detailed review.

**Verification:** Generated dictionary references were checked for existing target table names and unique table names. No PostgreSQL DDL was run, no migration applied, no runtime/security/conformance claim. Existing source and companion documents remain unchanged.
