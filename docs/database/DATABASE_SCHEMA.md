# SwasthoLink — Full Project Database Schema

> **Full-product specification v1.0.** This document and [data-dictionary.json](data-dictionary.json) describe the same tables. The dictionary is the machine-readable copy.

**Schema specification:** v1.0 design | 2026-12-16
**Coverage:** 19 domains, 215 modules, 327 tables. Laravel's own tables (sessions, cache, jobs, password reset, migrations) are not counted.

| State                                   |  Tables |
| --------------------------------------- | ------: |
| In the code today, no structural change |      37 |
| In the code today, changes designed     |      33 |
| Designed, no migration yet              |     257 |
| **Total**                               | **327** |

## Source baseline

The earlier v1.0 list had 240 tables. It was compared with the 21 migrations, the running database, 726 Laravel operations, 18 AI operations and 465 pages. The design was then built on an empty PostgreSQL 16 database and tested with made-up rows. No migration was written and no real database was changed.

Two changes apply to the tables that exist today. User IDs change from `bigint` to `uuid`; each such column is marked. Times change from `timestamp` to `timestamptz`; this is not marked, and tables where it is the only change count as unchanged.

### Why 276 and not 240

| Change                                                                |   Count |
| --------------------------------------------------------------------- | ------: |
| Earlier v1.0 list                                                     |     240 |
| Removed because another table already does the job                    |      −7 |
| In the code today but missing from the list                           |     +10 |
| Needed by a page, operation or safety rule, but missing from the list |     +33 |
| **Total**                                                             | **276** |

Removed tables. Their modules, pages and operations stay and use the table named here:

| Removed                  | Use instead                                             | Reason                                                                                                                                                                                   |
| ------------------------ | ------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `user_sessions`          | Laravel `sessions` and `devices`                        | Laravel already keeps sessions; a second copy would drift.                                                                                                                               |
| `invitations`            | `membership_invitations`                                | This is the name the working code uses.                                                                                                                                                  |
| `participations`         | read from `patients`, `professionals` and `memberships` | Each already proves how a person takes part. Creating or changing a participation saves the person's own patient or professional profile. Joining a workspace still needs an invitation. |
| `security_events`        | `audit_events`                                          | The code already reads security activity from the audit list.                                                                                                                            |
| `professional_practices` | `professional_affiliations`                             | Both held the same four columns.                                                                                                                                                         |
| `receivables`            | read from `invoices` and `payments`                     | Money owed is an issued invoice minus what was paid. A stored copy could be wrong. Creating a receivable issues a draft invoice with its due date.                                       |
| `access_grants`          | `consent_grants`                                        | Consent is the only source of access. A second table could disagree with it.                                                                                                             |

Added tables:

| Domain               | Tables                                                                                                                                                                                                                                                  |
| -------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Platform             | `mfa_methods`, `mfa_recovery_codes`, `legacy_user_ids`, `audit_checkpoints`, `break_glass_accesses`, `temporary_access_grants`, `devices`, `idempotency_keys`, `feature_flags`, `maintenance_windows`, `membership_invitations`, `administrative_areas` |
| HealthcareNetwork    | `patient_identifiers`, `patient_addresses`, `patient_contacts`, `patient_registrations`                                                                                                                                                                 |
| PersonalHealth       | `health_passports`, `health_passport_records`, `health_measurements`                                                                                                                                                                                    |
| Clinical             | `patient_record_amendments`                                                                                                                                                                                                                             |
| CareDelivery         | `schedule_rules`, `schedule_exceptions`                                                                                                                                                                                                                 |
| Diagnostics          | `result_acknowledgements`                                                                                                                                                                                                                               |
| MedicationManagement | `medication_reconciliation_items`                                                                                                                                                                                                                       |
| HealthcareOperations | `check_in_points`, `blood_requests`, `blood_crossmatches`                                                                                                                                                                                               |
| HealthcareAccess     | `review_reports`                                                                                                                                                                                                                                        |
| Finance              | `tax_rates`, `payment_provider_events`, `settlement_items`                                                                                                                                                                                              |
| SupplyChain          | `stock_balances`, `stock_counts`, `stock_count_items`                                                                                                                                                                                                   |
| Privacy              | `consent_versions`, `consent_directives`                                                                                                                                                                                                                |
| Governance           | `corrective_actions`                                                                                                                                                                                                                                    |
| ContentManagement    | `job_openings`                                                                                                                                                                                                                                          |
| SharedServices       | `notification_deliveries`, `outbox_events`, `message_attachments`, `private_object_writes`, `contact_messages`                                                                                                                                          |

## Architecture and implementation contract

- PostgreSQL 16 is the authoritative database. Laravel owns all business writes, transactions, authorization and migrations. Redis is optional cache/queue support, not an authority for identity, records or consent. FastAPI receives authorized minimal context and returns validated assistance; it has no direct clinical write access. Frontends never connect directly to PostgreSQL.
- Use one relational database with snake_case table names in the default application schema; domain headings denote ownership, not separate databases. Full project extends the same identifiers and tables; do not fork a second patient or identity database. Separate database roles for migrations, API runtime, read-only reporting and optional workers. Never give the application role superuser or BYPASSRLS.
- One user identity can hold several participation contexts. Platform organizations are canonical identities; healthcare organizations are linked public profiles. Workspace is the operational authorization scope. Patient record ownership is separate from patient identity. Access requires policy, context, resource scope and applicable consent; a connection or role alone is insufficient.
- This document is a design, not a migration. Retention periods, clinical code lists, finance rules and production controls still need approval by the right person. No route is approved by this document.

## Column notation and common rules

- Every table has `id uuid` as its primary key, created by the application. A table without one says so.
- New tables have `created_at`, and `updated_at` unless they are append only. Some link and history tables in the code today have neither. These columns and `id` are not repeated below; `common_columns` in the dictionary lists them for each table.
- Tables that people edit have `version`. A save with an old version is refused.
- "Nullable: Yes" means the column may be empty. All other columns are required.
- Every link is a foreign key with no cascade: a row that something else depends on cannot be deleted. Some tables in the code today still cascade; change those together with the user ID migration.
- A foreign key that is used to find or join rows has an index. The indexes are listed under each table.
- Every `status` has a fixed list of values in a database check and a matching PHP enum.
- Money is a whole number in the smallest unit (poisha) with a currency. Amounts and quantities never use floating point.
- All times are stored in UTC and shown in local time.
- `jsonb` holds settings and parameters only, never links between tables.
- Columns ending in `_encrypted` are encrypted by the application. Columns ending in `_digest` hold a hash, never the original value.
- History tables are append only. The database refuses changes and deletion.

### Scope integrity

For every tenant-owned row, establish workspace directly or through an unambiguous FK parent. Add composite unique keys and composite FKs (or transactional constraint triggers where necessary) to enforce same patient/workspace across linked records, facilities, encounters, orders, memberships and consent. A simple UUID FK alone does not prove tenant consistency. Global public catalogue tables have no patient data. For clinical subtype tables, enforce one subtype per patient_records envelope, matching record_kind and ownership; create envelope and subtype atomically. Final records are immutable except controlled lifecycle fields; amendments create new linked versions. Corrections keep the earlier content in `patient_record_amendments`, as the code does today. Derived data never bypasses authorization.

## Full-platform extension invariants

| Domain                       | Additional constraints and release gates                                                                                                                                                                                                                                                                                                                                                                     |
| ---------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Platform / HealthcareNetwork | Unique workspace settings key; unique master data namespace/code/version; unique profession/organization type code and slug; invitation expiry; verified professional scope and facility linkage.                                                                                                                                                                                                            |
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
| Privacy / Governance         | Consent remains authority; consent is the only source of access; retention and legal holds reviewed before deletion; policies versioned; incidents and complaints restricted.                                                                                                                                                                                                                                |
| Analytics                    | Approved purpose, scope and disclosure thresholds; aggregates not blanket access to raw PHI; avoid small-cell reidentification; reporting parameters validated.                                                                                                                                                                                                                                              |
| ContentManagement            | Unique slugs per content type; exactly one target for featured_content and seo_metadata; published assets explicitly public and never clinical documents.                                                                                                                                                                                                                                                    |
| SharedServices               | Thread participation checked for each message; notification content minimized; webhook event/attempt unique; workflow steps unique by instance/key when nonrepeatable; support access restricted.                                                                                                                                                                                                            |

Full AI feature persistence map: agents/operational intelligence/population health/knowledge/embeddings/classification/recommendations/workflows/executions use ai_requests, ai_tasks, ai_workflows, knowledge_sources, ai_outputs, ai_reviews and workflow_instances as appropriate. Proposed optional retrieval index must enforce document ACL and deletion, not create a second source of clinical truth. Full feature names follow ROUTE_REGISTRY.md; not all require a dedicated table. Expand each module with specific workflow ADR and migration before release. Financial, emergency, regulated clinical and population-health operations are deferred pending separate product and safety review.

### Ecosystem review (19 December 2026)

41 tables were added after comparing every page and leading healthcare platforms: 38 new designs and 3 tables that were migrated but missing here (`family_members`, `patient_delegates`, `ai_workflow_definitions`). Columns were also added to `professionals`, `specialties`, `healthcare_facilities`, `locations`, `provider_profiles`, `media_assets`, `access_orders`, `health_measurements`, `reviews`, `service_catalog` and `test_catalog`. `patient_profile_photos` is now counted. The reasons and one ERD per domain are in [ECOSYSTEM_DATABASE_DESIGN.md](ECOSYSTEM_DATABASE_DESIGN.md).

### MVP migrations (19 December 2026)

Migrations `2026_12_19_000008` to `000012` built the additive MVP tables and columns. The MVP takes a few simpler shapes than the full design, and each is marked "MVP column" below with the table that replaces it later: the fee on `schedules` (later `consultation_fees`), `opening_hours` on `healthcare_facilities` (later `facility_hours`), `search_terms` on `specialties` (later `search_synonyms`), logo and cover on `healthcare_organizations` (later `provider_profiles`) and `price_minor` on `service_offerings` (later `service_prices`). Until the reshape migration, `schedules` keeps the old one-off columns beside the plan columns, with `is_plan` telling the two kinds of row apart.

## Domain and module inventory

| Domain               | Modules |  Tables |
| -------------------- | ------: | ------: |
| Platform             |      15 |      32 |
| HealthcareNetwork    |      14 |      25 |
| PersonalHealth       |       8 |      14 |
| Clinical             |      13 |      15 |
| CareDelivery         |      18 |      27 |
| Diagnostics          |       9 |      14 |
| MedicationManagement |       7 |      12 |
| HealthcareOperations |      18 |      23 |
| MedicalResponse      |      13 |      13 |
| HealthcareAccess     |      12 |      19 |
| Finance              |      20 |      35 |
| SupplyChain          |      13 |      21 |
| Interoperability     |       9 |      11 |
| Intelligence         |       9 |      13 |
| Privacy              |       6 |      11 |
| Governance           |      10 |      11 |
| Analytics            |       6 |       1 |
| ContentManagement    |       7 |      10 |
| SharedServices       |       8 |      20 |
| **Total**            | **215** | **327** |

## Entity relationships (overview)

```mermaid
erDiagram
    USERS ||--o{ MEMBERSHIPS : holds
    ORGANIZATIONS ||--o{ WORKSPACES : owns
    WORKSPACES ||--o{ MEMBERSHIPS : scopes
    USERS |o--o| PATIENTS : "may be"
    PATIENTS ||--o{ PATIENT_REGISTRATIONS : "registered at"
    PATIENTS ||--o{ PATIENT_RELATIONSHIPS : "guardian or family"
    PATIENTS ||--o{ CONSENT_GRANTS : controls
    CONSENT_GRANTS ||--o{ CONSENT_SCOPES : limits
    CONSENT_GRANTS ||--o{ SHARE_LINKS : authorizes
    SCHEDULES ||--o{ SCHEDULE_SLOTS : offers
    SCHEDULE_SLOTS ||--o{ APPOINTMENTS : fills
    APPOINTMENTS ||--o| ENCOUNTERS : becomes
    PATIENTS ||--o{ PATIENT_RECORDS : "belong to"
    WORKSPACES ||--o{ PATIENT_RECORDS : keeps
    PATIENT_RECORDS ||--o| ENCOUNTERS : "is one kind"
    PATIENT_RECORDS ||--o| PRESCRIPTIONS : "is one kind"
    PATIENT_RECORDS ||--o| DIAGNOSTIC_ORDERS : "is one kind"
    PRESCRIPTIONS ||--o{ PRESCRIPTION_ITEMS : lists
    PRESCRIPTION_ITEMS ||--o{ MEDICATION_DISPENSES : "given as"
    PRODUCT_BATCHES ||--o{ STOCK_MOVEMENTS : moves
    STOCK_MOVEMENTS |o--o{ MEDICATION_DISPENSES : "takes stock"
    DIAGNOSTIC_ORDERS ||--o{ DIAGNOSTIC_ORDER_ITEMS : lists
    INPATIENT_STAYS ||--o{ BED_ASSIGNMENTS : uses
    BEDS ||--o{ BED_ASSIGNMENTS : "used by"
    BILLING_ACCOUNTS ||--o{ CHARGES : collects
    BILLING_ACCOUNTS ||--o{ INVOICES : bills
    INVOICES ||--o{ PAYMENTS : "paid by"
    PAYMENTS ||--o{ REFUNDS : returns
    JOURNAL_ENTRIES ||--o{ JOURNAL_LINES : balances
    SYSTEM_CONNECTIONS ||--o{ EXCHANGE_TRANSACTIONS : exchanges
    EXCHANGE_TRANSACTIONS ||--o{ SOURCE_RECORDS : "came from"
    RESPONSE_REQUESTS ||--o{ ACTIVE_RESPONSES : "answered by"
    AI_REQUESTS ||--o| AI_OUTPUTS : produces
```

Main links only. Every link is listed in the tables below.

## Complete domain data dictionary

Tables are in domain order, not build order.

### Platform

| Module           | Tables                                                                                                                            |
| ---------------- | --------------------------------------------------------------------------------------------------------------------------------- |
| Identity         | `users`, `legacy_user_ids`, `policy_acceptances`                                                                                  |
| Authentication   | `account_tokens`, `mfa_methods`, `mfa_recovery_codes`                                                                             |
| Authorization    | `roles`, `capabilities`, `role_capabilities`, `user_roles`, `membership_roles`, `break_glass_accesses`, `temporary_access_grants` |
| AccessManagement | `access_reviews`                                                                                                                  |
| Participation    | read from `patients`, `professionals` and `memberships`                                                                           |
| Organizations    | `organizations`, `departments`                                                                                                    |
| Memberships      | `memberships`, `membership_invitations`                                                                                           |
| Invitations      | Uses `membership_invitations`; stores nothing of its own                                                                          |
| Workspaces       | `workspaces`                                                                                                                      |
| Locations        | `locations`                                                                                                                       |
| Configuration    | `workspace_settings`, `idempotency_keys`, `feature_flags`, `maintenance_windows`                                                  |
| MasterData       | `master_data_entries`, `administrative_areas`                                                                                     |
| Verification     | `verification_requests`, `verification_request_documents`, `verification_checks`                                                  |
| Security         | `devices`, and `audit_events` for security activity                                                                               |
| Audit            | `audit_events`, `audit_checkpoints`                                                                                               |

#### `users` — Identity

State: in the code today, changes designed. Email is unique. A phone number is unique only after it is verified, because families share phones.

| Column                    | Type           | Nullable | Reference / rule                                                    |
| ------------------------- | -------------- | -------- | ------------------------------------------------------------------- |
| `name`                    | `varchar(255)` | No       | —                                                                   |
| `email`                   | `varchar(255)` | No       | —                                                                   |
| `email_verified_at`       | `timestamptz`  | Yes      | —                                                                   |
| `password`                | `varchar(255)` | No       | —                                                                   |
| `remember_token`          | `varchar(100)` | Yes      | —                                                                   |
| `status`                  | `varchar(32)`  | No       | Allowed: `active`, `suspended`, `closed`; Default `active`          |
| `session_epoch`           | `integer`      | No       | Default `1`                                                         |
| `pending_email`           | `varchar(254)` | Yes      | —                                                                   |
| `email_change_digest`     | `char(64)`     | Yes      | —                                                                   |
| `email_change_expires_at` | `timestamptz`  | Yes      | —                                                                   |
| `phone_e164`              | `varchar(16)`  | Yes      | International form, +8801…; New column                              |
| `phone_verified_at`       | `timestamptz`  | Yes      | New column                                                          |
| `preferred_locale`        | `varchar(5)`   | No       | Allowed: `en`, `bn`; Default `en`; New column                       |
| `version`                 | `integer`      | No       | Goes up by one on every change; an old value is refused; New column |

**Constraints / indexes:**

- Unique (email)
- Unique (lower(email))
- Unique (phone_e164) when phone_verified_at IS NOT NULL
- Check: `(phone_e164 ~ '^\+[1-9][0-9]{7,14}$') AND ((phone_verified_at IS NULL) OR (phone_e164 IS NOT NULL))`

#### `account_tokens` — Authentication

State: designed, no migration yet. Short one-time codes. A new code ends the older ones. Password reset keeps Laravel's own table.

| Column               | Type          | Nullable | Reference / rule                                            |
| -------------------- | ------------- | -------- | ----------------------------------------------------------- |
| `user_id`            | `uuid`        | Yes      | FK → `users.id`                                             |
| `patient_id`         | `uuid`        | Yes      | FK → `patients.id`                                          |
| `purpose`            | `varchar(24)` | No       | Allowed: `verify_phone`, `confirm_consent`, `claim_patient` |
| `destination_digest` | `char(64)`    | Yes      | Keyed hash, never the plain value                           |
| `token_digest`       | `char(64)`    | No       | Keyed hash, never the plain value                           |
| `attempts`           | `smallint`    | No       | Default `0`                                                 |
| `expires_at`         | `timestamptz` | No       | —                                                           |
| `consumed_at`        | `timestamptz` | Yes      | —                                                           |

**Constraints / indexes:**

- Check: `(attempts >= 0) AND (attempts <= 5)`
- Check: `expires_at > created_at`
- Check: ` CASE purpose WHEN 'claim_patient' THEN (patient_id IS NOT NULL) WHEN 'verify_phone' THEN ((user_id IS NOT NULL) AND (destination_digest IS NOT NULL)) ELSE ((user_id IS NOT NULL) AND (patient_id IS NOT NULL)) END`
- Index: (expires_at), (user_id)

#### `roles` — Authorization

State: in the code today. Platform roles and workspace roles are separate.

| Column  | Type           | Nullable | Reference / rule                 |
| ------- | -------------- | -------- | -------------------------------- |
| `code`  | `varchar(64)`  | No       | —                                |
| `name`  | `varchar(120)` | No       | —                                |
| `scope` | `varchar(32)`  | No       | Allowed: `platform`, `workspace` |

**Constraints / indexes:**

- Unique (code)

#### `capabilities` — Authorization

State: in the code today. One action a role may allow.

| Column        | Type           | Nullable | Reference / rule |
| ------------- | -------------- | -------- | ---------------- |
| `code`        | `varchar(100)` | No       | —                |
| `description` | `varchar(255)` | No       | —                |

**Constraints / indexes:**

- Unique (code)

#### `role_capabilities` — Authorization

State: in the code today. Links a role to its capabilities.

| Column          | Type   | Nullable | Reference / rule       |
| --------------- | ------ | -------- | ---------------------- |
| `role_id`       | `uuid` | No       | FK → `roles.id`        |
| `capability_id` | `uuid` | No       | FK → `capabilities.id` |

**Constraints / indexes:**

- No `id` column
- Primary key (role_id, capability_id)

#### `user_roles` — Authorization

State: in the code today, changes designed. Platform roles only.

| Column    | Type   | Nullable | Reference / rule                     |
| --------- | ------ | -------- | ------------------------------------ |
| `user_id` | `uuid` | No       | FK → `users.id`; Changes from bigint |
| `role_id` | `uuid` | No       | FK → `roles.id`                      |

**Constraints / indexes:**

- No `id` column
- Primary key (user_id, role_id)

#### `organizations` — Organizations

State: in the code today. The one identity of an organization. Its public health profile is `healthcare_organizations`.

| Column                 | Type           | Nullable | Reference / rule                                                        |
| ---------------------- | -------------- | -------- | ----------------------------------------------------------------------- |
| `name`                 | `varchar(150)` | No       | —                                                                       |
| `slug`                 | `varchar(120)` | No       | —                                                                       |
| `status`               | `varchar(32)`  | No       | Allowed: `active`, `inactive`, `suspended`, `revoked`; Default `active` |
| `legal_name`           | `varchar(200)` | Yes      | New column                                                              |
| `registration_number`  | `varchar(100)` | Yes      | Company or NGO registration; New column                                 |
| `trade_license_number` | `varchar(100)` | Yes      | New column                                                              |
| `established_year`     | `smallint`     | Yes      | New column                                                              |
| `phone_e164`           | `varchar(16)`  | Yes      | New column                                                              |
| `email`                | `varchar(254)` | Yes      | New column                                                              |
| `website_url`          | `varchar(500)` | Yes      | https only; New column                                                  |
| `area_id`              | `uuid`         | Yes      | FK → `administrative_areas.id`; New column                              |
| `address_line`         | `varchar(300)` | Yes      | New column                                                              |

**Constraints / indexes:**

- Unique (slug)
- Index: (area_id)

#### `workspaces` — Workspaces

State: in the code today, changes designed. Belongs to one organization or one person. This is the boundary for staff access.

| Column            | Type           | Nullable | Reference / rule                                                                                  |
| ----------------- | -------------- | -------- | ------------------------------------------------------------------------------------------------- |
| `organization_id` | `uuid`         | Yes      | FK → `organizations.id`                                                                           |
| `owner_user_id`   | `uuid`         | Yes      | FK → `users.id`; Changes from bigint                                                              |
| `name`            | `varchar(150)` | No       | —                                                                                                 |
| `status`          | `varchar(32)`  | No       | Allowed: `active`, `inactive`, `suspended`, `revoked`; Default `active`                           |
| `workspace_type`  | `varchar(16)`  | Yes      | Allowed: `solo_practice`, `clinic`, `hospital`, `laboratory`, `pharmacy`, `ambulance`; New column |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused; New column                               |

**Constraints / indexes:**

- Check: `(organization_id IS NOT NULL) <> (owner_user_id IS NOT NULL)`
- Index: (organization_id), (owner_user_id)

#### `memberships` — Memberships

State: in the code today, changes designed. One per person and workspace.

| Column          | Type           | Nullable | Reference / rule                                                        |
| --------------- | -------------- | -------- | ----------------------------------------------------------------------- |
| `workspace_id`  | `uuid`         | No       | FK → `workspaces.id`                                                    |
| `user_id`       | `uuid`         | No       | FK → `users.id`; Changes from bigint                                    |
| `status`        | `varchar(32)`  | No       | Allowed: `active`, `inactive`, `suspended`, `revoked`; Default `active` |
| `joined_at`     | `timestamptz`  | Yes      | —                                                                       |
| `department_id` | `uuid`         | Yes      | FK → `departments.id`; New column                                       |
| `job_title`     | `varchar(120)` | Yes      | New column                                                              |

**Constraints / indexes:**

- Unique (workspace_id, user_id)
- Index: (department_id), (user_id, status)

#### `membership_roles` — Authorization

State: in the code today. Workspace roles only.

| Column          | Type   | Nullable | Reference / rule      |
| --------------- | ------ | -------- | --------------------- |
| `membership_id` | `uuid` | No       | FK → `memberships.id` |
| `role_id`       | `uuid` | No       | FK → `roles.id`       |

**Constraints / indexes:**

- No `id` column
- Primary key (membership_id, role_id)

#### `verification_requests` — Verification

State: in the code today, changes designed. Exactly one subject. The reviewer cannot be the person who asked.

| Column                       | Type           | Nullable | Reference / rule                                                                                    |
| ---------------------------- | -------------- | -------- | --------------------------------------------------------------------------------------------------- |
| `subject_user_id`            | `uuid`         | Yes      | FK → `users.id`; Changes from bigint                                                                |
| `organization_id`            | `uuid`         | Yes      | FK → `organizations.id`                                                                             |
| `professional_credential_id` | `uuid`         | Yes      | FK → `professional_credentials.id`                                                                  |
| `requested_by`               | `uuid`         | No       | FK → `users.id`; Changes from bigint                                                                |
| `reviewer_id`                | `uuid`         | Yes      | FK → `users.id`; Changes from bigint                                                                |
| `status`                     | `varchar(32)`  | No       | Allowed: `draft`, `submitted`, `approved`, `rejected`; Default `submitted`                          |
| `decision_at`                | `timestamptz`  | Yes      | —                                                                                                   |
| `reason_code`                | `varchar(100)` | Yes      | —                                                                                                   |
| `patient_relationship_id`    | `uuid`         | Yes      | FK → `patient_relationships.id`; New column                                                         |
| `subject_kind`               | `varchar(32)`  | No       | Allowed: `identity`, `professional`, `organization`, `facility`, `patient_relationship`; New column |
| `professional_id`            | `uuid`         | Yes      | FK → `professionals.id`; New column                                                                 |
| `facility_id`                | `uuid`         | Yes      | FK → `healthcare_facilities.id`; New column                                                         |
| `submitted_at`               | `timestamptz`  | Yes      | New column                                                                                          |
| `expires_on`                 | `date`         | Yes      | The earliest licence expiry; verification must be renewed by then; New column                       |
| `reviewer_note_encrypted`    | `text`         | Yes      | New column                                                                                          |
| `version`                    | `integer`      | No       | Goes up by one on every change; an old value is refused                                             |

**Constraints / indexes:**

- Check: `(reviewer_id IS NULL) OR (reviewer_id <> requested_by)`
- Check: `num_nonnulls(subject_user_id, organization_id, patient_relationship_id) = 1`
- Index: (organization_id, status), (status, created_at), (subject_user_id, status)
- Index: (subject_kind, status)
- Index: (expires_on) where status = 'approved'

#### `audit_events` — Audit

State: in the code today, changes designed. Append only. No health information.

| Column           | Type           | Nullable | Reference / rule                     |
| ---------------- | -------------- | -------- | ------------------------------------ |
| `actor_user_id`  | `uuid`         | Yes      | FK → `users.id`; Changes from bigint |
| `workspace_id`   | `uuid`         | Yes      | FK → `workspaces.id`                 |
| `action`         | `varchar(120)` | No       | —                                    |
| `target_type`    | `varchar(80)`  | No       | —                                    |
| `target_id`      | `varchar(120)` | Yes      | —                                    |
| `outcome`        | `varchar(32)`  | No       | —                                    |
| `correlation_id` | `uuid`         | No       | —                                    |
| `request_id`     | `uuid`         | Yes      | —                                    |
| `ip_address`     | `varchar(45)`  | Yes      | —                                    |
| `user_agent`     | `text`         | Yes      | —                                    |
| `reason_code`    | `varchar(100)` | Yes      | —                                    |
| `occurred_at`    | `timestamptz`  | No       | —                                    |
| `role_code`      | `varchar(64)`  | Yes      | —                                    |

**Constraints / indexes:**

- Index: (actor_user_id, occurred_at), (action, occurred_at, id), (correlation_id), (occurred_at, id), (workspace_id, occurred_at, id), (target_type, target_id, occurred_at)
- Append only: the database refuses changes and deletion

#### `access_reviews` — AccessManagement

State: in the code today, changes designed.

| Column          | Type          | Nullable | Reference / rule                                        |
| --------------- | ------------- | -------- | ------------------------------------------------------- |
| `workspace_id`  | `uuid`        | No       | FK → `workspaces.id`                                    |
| `membership_id` | `uuid`        | No       | FK → `memberships.id`                                   |
| `reviewer_id`   | `uuid`        | No       | FK → `users.id`                                         |
| `decision`      | `varchar(16)` | No       | Allowed: `keep`, `reduce`, `remove`                     |
| `comment`       | `text`        | Yes      | —                                                       |
| `reviewed_at`   | `timestamptz` | No       | —                                                       |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (membership_id, reviewed_at), (reviewer_id), (workspace_id)

#### `locations` — Locations

State: in the code today.

| Column            | Type                    | Nullable | Reference / rule                                        |
| ----------------- | ----------------------- | -------- | ------------------------------------------------------- |
| `organization_id` | `uuid`                  | No       | FK → `organizations.id`                                 |
| `facility_id`     | `uuid`                  | Yes      | FK → `healthcare_facilities.id`                         |
| `name`            | `varchar(150)`          | No       | —                                                       |
| `area_id`         | `uuid`                  | Yes      | FK → `administrative_areas.id`                          |
| `address_line`    | `varchar(300)`          | Yes      | —                                                       |
| `latitude`        | `numeric(9,6)`          | Yes      | —                                                       |
| `longitude`       | `numeric(9,6)`          | Yes      | —                                                       |
| `status`          | `varchar(16)`           | No       | Allowed: `active`, `inactive`                           |
| `geo`             | `geography(Point,4326)` | Yes      | Generated from `latitude` and `longitude`; New column   |
| `version`         | `integer`               | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `(latitude is null) = (longitude is null)`
- Index: (area_id), (facility_id), (organization_id)
- Index: GiST on geo

#### `workspace_settings` — Configuration

State: in the code today. Only keys known to the application. Never a password or an access key.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `setting_key`  | `varchar(100)` | No       | —                                                       |
| `value`        | `jsonb`        | No       | —                                                       |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, setting_key)

#### `master_data_entries` — MasterData

State: in the code today. Countries, marital status, blood groups and other short lists. Large coded lists have their own tables.

| Column       | Type           | Nullable | Reference / rule                                        |
| ------------ | -------------- | -------- | ------------------------------------------------------- |
| `namespace`  | `varchar(64)`  | No       | —                                                       |
| `code`       | `varchar(64)`  | No       | —                                                       |
| `display`    | `varchar(255)` | No       | —                                                       |
| `display_bn` | `varchar(255)` | Yes      | —                                                       |
| `release`    | `varchar(32)`  | No       | —                                                       |
| `status`     | `varchar(16)`  | No       | Allowed: `active`, `retired`                            |
| `version`    | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (namespace, code, release)

#### `mfa_methods` — Authentication

State: in the code today (Slice 31). One authenticator enrolment per user (gap G-22). The secret is encrypted and never returned after setup. `last_used_step` stops one code being used twice.

| Column             | Type          | Nullable | Reference / rule              |
| ------------------ | ------------- | -------- | ----------------------------- |
| `user_id`          | `uuid`        | No       | FK → `users.id`               |
| `method_type`      | `varchar(16)` | No       | Allowed: `totp`               |
| `secret_encrypted` | `text`        | No       | Encrypted before it is stored |
| `confirmed_at`     | `timestamptz` | Yes      | —                             |
| `last_used_step`   | `bigint`      | Yes      | —                             |
| `disabled_at`      | `timestamptz` | Yes      | —                             |

**Constraints / indexes:**

- Unique (user_id, method_type) when (confirmed_at IS NOT NULL) AND (disabled_at IS NULL)

#### `mfa_recovery_codes` — Authentication

State: in the code today (Slice 31). Recovery codes for an authenticator; only the SHA-256 digest is kept and each code works once (gap G-22).

| Column        | Type          | Nullable | Reference / rule |
| ------------- | ------------- | -------- | ---------------- |
| `user_id`     | `uuid`        | No       | FK → `users.id`  |
| `code_digest` | `char(64)`    | No       | —                |
| `used_at`     | `timestamptz` | Yes      | —                |

**Constraints / indexes:**

- Unique (user_id, code_digest)

#### `legacy_user_ids` — Identity

State: designed, no migration yet. Lookup from old numeric user IDs to UUIDs, so audit history recorded before the change can still be checked. Not a business table.

| Column      | Type     | Nullable | Reference / rule |
| ----------- | -------- | -------- | ---------------- |
| `legacy_id` | `bigint` | No       | —                |
| `user_id`   | `uuid`   | No       | FK → `users.id`  |

**Constraints / indexes:**

- No `id` column
- Primary key (legacy_id)
- Unique (user_id)

#### `audit_checkpoints` — Audit

State: in the code today, changes designed. A daily seal over the audit list, to detect changes. `format` tells how the seal was calculated.

| Column        | Type       | Nullable | Reference / rule        |
| ------------- | ---------- | -------- | ----------------------- |
| `day`         | `date`     | No       | —                       |
| `event_count` | `integer`  | No       | —                       |
| `digest`      | `char(64)` | No       | —                       |
| `format`      | `smallint` | No       | Default `2`; New column |

**Constraints / indexes:**

- No `id` column
- Primary key (day)
- Append only: the database refuses changes and deletion

#### `break_glass_accesses` — Authorization

State: in the code today, changes designed. Records an emergency claim. It opens nothing until a clinical policy is approved.

| Column          | Type          | Nullable | Reference / rule                     |
| --------------- | ------------- | -------- | ------------------------------------ |
| `workspace_id`  | `uuid`        | No       | FK → `workspaces.id`                 |
| `user_id`       | `uuid`        | No       | FK → `users.id`; Changes from bigint |
| `reason_code`   | `varchar(64)` | No       | —                                    |
| `justification` | `text`        | No       | —                                    |
| `expires_at`    | `timestamptz` | No       | —                                    |
| `ended_at`      | `timestamptz` | Yes      | —                                    |
| `ended_by`      | `uuid`        | Yes      | FK → `users.id`; Changes from bigint |

**Constraints / indexes:**

- Index: (user_id, expires_at), (workspace_id, created_at)

#### `temporary_access_grants` — Authorization

State: in the code today, changes designed. A short, recorded permission for one staff member.

| Column            | Type           | Nullable | Reference / rule                     |
| ----------------- | -------------- | -------- | ------------------------------------ |
| `workspace_id`    | `uuid`         | No       | FK → `workspaces.id`                 |
| `user_id`         | `uuid`         | No       | FK → `users.id`; Changes from bigint |
| `capability_code` | `varchar(100)` | No       | —                                    |
| `granted_by`      | `uuid`         | No       | FK → `users.id`; Changes from bigint |
| `reason_code`     | `varchar(64)`  | No       | —                                    |
| `expires_at`      | `timestamptz`  | No       | —                                    |
| `ended_at`        | `timestamptz`  | Yes      | —                                    |
| `ended_by`        | `uuid`         | Yes      | FK → `users.id`; Changes from bigint |

**Constraints / indexes:**

- Index: (user_id, expires_at), (workspace_id, created_at)

#### `devices` — Security

State: in the code today, changes designed. Signed-in devices the person can review and remove.

| Column                 | Type          | Nullable | Reference / rule                             |
| ---------------------- | ------------- | -------- | -------------------------------------------- |
| `user_id`              | `uuid`        | No       | FK → `users.id`; Changes from bigint         |
| `label`                | `varchar(80)` | No       | —                                            |
| `sign_in_count`        | `integer`     | No       | Default `1`                                  |
| `last_seen_at`         | `timestamptz` | No       | —                                            |
| `revoked_at`           | `timestamptz` | Yes      | —                                            |
| `platform`             | `varchar(16)` | Yes      | Allowed: `web`, `android`, `ios`; New column |
| `push_token_encrypted` | `text`        | Yes      | New column                                   |

**Constraints / indexes:**

- Unique (user_id, label)

#### `idempotency_keys` — Configuration

State: in the code today, changes designed. Stops a repeated request from doing its work twice.

| Column            | Type           | Nullable | Reference / rule    |
| ----------------- | -------------- | -------- | ------------------- |
| `actor_id`        | `uuid`         | No       | Changes from bigint |
| `method`          | `varchar(10)`  | No       | —                   |
| `path`            | `varchar(255)` | No       | —                   |
| `idempotency_key` | `varchar(128)` | No       | —                   |
| `payload_hash`    | `varchar(64)`  | No       | —                   |
| `status_code`     | `smallint`     | No       | —                   |
| `response_body`   | `text`         | No       | —                   |
| `expires_at`      | `timestamptz`  | No       | —                   |

**Constraints / indexes:**

- Unique (actor_id, method, path, idempotency_key)
- Index: (expires_at)

#### `feature_flags` — Configuration

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `flag_key`     | `varchar(100)` | No       | —                                                       |
| `description`  | `varchar(255)` | No       | —                                                       |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `enabled`      | `boolean`      | No       | Default `false`                                         |
| `changed_by`   | `uuid`         | No       | FK → `users.id`                                         |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (flag_key, workspace_id), empty values count as equal
- Index: (changed_by), (workspace_id)

#### `maintenance_windows` — Configuration

State: designed, no migration yet.

| Column          | Type           | Nullable | Reference / rule                                        |
| --------------- | -------------- | -------- | ------------------------------------------------------- |
| `title`         | `varchar(200)` | No       | —                                                       |
| `message`       | `text`         | No       | —                                                       |
| `affected_area` | `varchar(64)`  | No       | —                                                       |
| `starts_at`     | `timestamptz`  | No       | —                                                       |
| `ends_at`       | `timestamptz`  | No       | —                                                       |
| `created_by`    | `uuid`         | No       | FK → `users.id`                                         |
| `status`        | `varchar(16)`  | No       | Allowed: `planned`, `active`, `completed`, `cancelled`  |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `ends_at > starts_at`
- Index: (created_by)

#### `membership_invitations` — Memberships

State: in the code today, changes designed. Only a digest of the invitation code and the recipient is stored.

| Column             | Type          | Nullable | Reference / rule                                          |
| ------------------ | ------------- | -------- | --------------------------------------------------------- |
| `workspace_id`     | `uuid`        | No       | FK → `workspaces.id`                                      |
| `invited_by`       | `uuid`        | No       | FK → `users.id`; Changes from bigint                      |
| `recipient_digest` | `char(64)`    | No       | —                                                         |
| `token_digest`     | `char(64)`    | No       | —                                                         |
| `expires_at`       | `timestamptz` | No       | —                                                         |
| `revoked_at`       | `timestamptz` | Yes      | —                                                         |
| `accepted_at`      | `timestamptz` | Yes      | —                                                         |
| `role_id`          | `uuid`        | Yes      | FK → `roles.id`; the role given on acceptance; New column |

**Constraints / indexes:**

- Unique (token_digest)
- Unique (workspace_id, recipient_digest) when (accepted_at IS NULL) AND (revoked_at IS NULL)
- Check: `(accepted_at IS NULL) OR (revoked_at IS NULL)`
- Index: (workspace_id, invited_by)

#### `administrative_areas` — MasterData

State: in the code today. Divisions, districts and upazilas from the national code list. Used by patients, facilities, coverage and emergency requests.

| Column           | Type           | Nullable | Reference / rule                           |
| ---------------- | -------------- | -------- | ------------------------------------------ |
| `level`          | `varchar(16)`  | No       | Allowed: `division`, `district`, `upazila` |
| `code`           | `varchar(16)`  | No       | —                                          |
| `parent_id`      | `uuid`         | Yes      | FK → `administrative_areas.id`             |
| `name_en`        | `varchar(120)` | No       | —                                          |
| `name_bn`        | `varchar(120)` | Yes      | —                                          |
| `status`         | `varchar(16)`  | No       | Allowed: `active`, `retired`               |
| `source_version` | `varchar(32)`  | No       | —                                          |

**Constraints / indexes:**

- Unique (level, code)
- Check: `(level = 'division') = (parent_id IS NULL)`

#### `departments` — Organizations

State: in the code today, changes designed. Belongs to an organization and, when known, one facility.

| Column            | Type           | Nullable | Reference / rule                                                           |
| ----------------- | -------------- | -------- | -------------------------------------------------------------------------- |
| `organization_id` | `uuid`         | No       | FK → `organizations.id`                                                    |
| `name`            | `varchar(150)` | No       | —                                                                          |
| `code`            | `varchar(32)`  | No       | —                                                                          |
| `status`          | `varchar(32)`  | No       | Allowed: `active`, `inactive`; Default `active`                            |
| `facility_id`     | `uuid`         | Yes      | FK → `healthcare_facilities.id`; New column                                |
| `specialty_id`    | `uuid`         | Yes      | FK → `specialties.id`; lets search find hospitals by specialty; New column |
| `description`     | `text`         | Yes      | New column                                                                 |
| `phone_e164`      | `varchar(16)`  | Yes      | New column                                                                 |
| `location_label`  | `varchar(100)` | Yes      | For example `Level 3, Block B`; New column                                 |

**Constraints / indexes:**

- Unique (organization_id, code)
- Index: (facility_id)
- Index: (specialty_id)

#### `policy_acceptances` — Identity

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Append only. Proof of which terms a person accepted. Health-record consent stays in `consent_grants`.

| Column             | Type          | Nullable | Reference / rule                                     |
| ------------------ | ------------- | -------- | ---------------------------------------------------- |
| `user_id`          | `uuid`        | No       | FK → `users.id`                                      |
| `document_kind`    | `varchar(16)` | No       | Allowed: `terms`, `privacy`, `cookies`, `telehealth` |
| `document_release` | `varchar(32)` | No       | —                                                    |
| `document_sha256`  | `char(64)`    | No       | —                                                    |
| `accepted_at`      | `timestamptz` | No       | —                                                    |
| `ip_digest`        | `char(64)`    | Yes      | —                                                    |

**Constraints / indexes:**

- Unique (user_id, document_kind, document_release)
- Index: (document_kind, document_release)

#### `verification_request_documents` — Verification

State: in the code today. Added in the 19 December 2026 ecosystem review. The evidence attached to a verification request. A rejected file stays for the audit trail.

| Column               | Type          | Nullable | Reference / rule                                                                                                                                                                                                                                           |
| -------------------- | ------------- | -------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `request_id`         | `uuid`        | No       | FK → `verification_requests.id`                                                                                                                                                                                                                            |
| `document_id`        | `uuid`        | No       | FK → `documents.id`; private, seen by the applicant and reviewers only                                                                                                                                                                                     |
| `document_kind`      | `varchar(32)` | No       | Allowed: `national_id`, `passport`, `bmdc_certificate`, `bnmc_certificate`, `pharmacy_council_certificate`, `degree_certificate`, `dghs_license`, `trade_license`, `drug_license`, `tin_certificate`, `owner_national_id`, `authorization_letter`, `other` |
| `status`             | `varchar(16)` | No       | Allowed: `submitted`, `accepted`, `rejected`; Default `submitted`                                                                                                                                                                                          |
| `reject_reason_code` | `varchar(64)` | Yes      | —                                                                                                                                                                                                                                                          |

**Constraints / indexes:**

- Unique (request_id, document_id)
- Index: (request_id, document_kind)

#### `verification_checks` — Verification

State: in the code today. Added in the 19 December 2026 ecosystem review. Append only. A request is approved only when every required check for its subject passes.

| Column               | Type           | Nullable | Reference / rule                                                                                                                                           |
| -------------------- | -------------- | -------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `request_id`         | `uuid`         | No       | FK → `verification_requests.id`                                                                                                                            |
| `check_code`         | `varchar(32)`  | No       | Allowed: `registry_lookup`, `name_match`, `photo_match`, `document_authentic`, `license_valid`, `address_confirmed`, `phone_confirmed`, `duplicate_search` |
| `result`             | `varchar(16)`  | No       | Allowed: `pass`, `fail`, `not_applicable`                                                                                                                  |
| `registry_reference` | `varchar(100)` | Yes      | For example the BMDC registration number checked                                                                                                           |
| `checked_by`         | `bigint`       | No       | FK → `users.id`                                                                                                                                            |
| `checked_at`         | `timestamptz`  | No       | —                                                                                                                                                          |
| `note`               | `varchar(500)` | Yes      | No identity numbers in the note                                                                                                                            |

**Constraints / indexes:**

- Unique (request_id, check_code)
- Index: (checked_by)

### HealthcareNetwork

| Module                  | Tables                                                                                              |
| ----------------------- | --------------------------------------------------------------------------------------------------- |
| Patients                | `patients`, `patient_identifiers`, `patient_addresses`, `patient_contacts`, `patient_registrations` |
| PatientRelationships    | `patient_relationships`                                                                             |
| PatientConnections      | `patient_connections`                                                                               |
| Professionals           | `professionals`; reads `professional_affiliations`, `professional_achievements`                     |
| ProfessionalCredentials | `professional_credentials`, `professional_qualifications`                                           |
| ProfessionalPractice    | `professional_affiliations`                                                                         |
| ProfessionalScopes      | `professional_scopes`                                                                               |
| Professions             | `professions`                                                                                       |
| Providers               | `provider_profiles`                                                                                 |
| HealthcareOrganizations | `healthcare_organizations`, `accreditations`                                                        |
| HealthcareFacilities    | `healthcare_facilities`, `facility_hours`, `facility_amenities`, `facility_media`                   |
| OrganizationTypes       | `organization_types`                                                                                |
| Specialties             | `specialties`, `professional_specialties`                                                           |
| HealthcareDirectory     | Reads other tables; stores nothing of its own                                                       |

#### `patients` — Patients

State: in the code today, changes designed. A patient may have no account. Duplicates are joined only after a person reviews them.

| Column                   | Type           | Nullable | Reference / rule                                                           |
| ------------------------ | -------------- | -------- | -------------------------------------------------------------------------- |
| `user_id`                | `uuid`         | Yes      | FK → `users.id`; Changes from bigint                                       |
| `display_name`           | `varchar(150)` | No       | —                                                                          |
| `birth_date`             | `date`         | Yes      | —                                                                          |
| `administrative_gender`  | `varchar(32)`  | Yes      | Allowed: `female`, `male`, `other`, `unknown`                              |
| `status`                 | `varchar(32)`  | No       | Allowed: `active`, `inactive`, `suspended`, `revoked`; Default `active`    |
| `name_en`                | `varchar(150)` | Yes      | New column                                                                 |
| `name_bn`                | `varchar(150)` | Yes      | New column                                                                 |
| `birth_date_estimated`   | `boolean`      | No       | Default `false`; New column                                                |
| `phone_e164`             | `varchar(16)`  | Yes      | International form, +8801…; New column                                     |
| `merged_into_patient_id` | `uuid`         | Yes      | FK → `patients.id`; New column                                             |
| `marital_status`         | `varchar(16)`  | Yes      | Allowed: `single`, `married`, `widowed`, `divorced`, `unknown`; New column |
| `occupation`             | `varchar(100)` | Yes      | New column                                                                 |
| `version`                | `integer`      | No       | Goes up by one on every change; an old value is refused                    |

**Constraints / indexes:**

- Unique (user_id)
- Check: `(merged_into_patient_id IS NULL) OR ((status = 'inactive') AND (merged_into_patient_id <> id))`
- Check: `phone_e164 ~ '^\+[1-9][0-9]{7,14}$'`
- Index: (phone_e164) when phone_e164 IS NOT NULL

#### `patient_relationships` — PatientRelationships

State: designed, no migration yet. A guardian or family member with an account. A guardian cannot approve themselves, and guardianship always has an end date. A relationship is not consent.

| Column               | Type          | Nullable | Reference / rule                                                           |
| -------------------- | ------------- | -------- | -------------------------------------------------------------------------- |
| `patient_id`         | `uuid`        | No       | FK → `patients.id`                                                         |
| `delegate_user_id`   | `uuid`        | No       | FK → `users.id`                                                            |
| `relationship_type`  | `varchar(16)` | No       | Allowed: `parent`, `child`, `spouse`, `sibling`, `legal_guardian`, `other` |
| `authority`          | `varchar(16)` | No       | Allowed: `guardian`, `delegate`                                            |
| `can_view_records`   | `boolean`     | No       | Default `false`                                                            |
| `can_book_care`      | `boolean`     | No       | Default `false`                                                            |
| `can_manage_consent` | `boolean`     | No       | Default `false`                                                            |
| `status`             | `varchar(16)` | No       | Allowed: `requested`, `active`, `rejected`, `ended`                        |
| `requested_by`       | `uuid`        | No       | FK → `users.id`                                                            |
| `approved_by`        | `uuid`        | Yes      | FK → `users.id`                                                            |
| `approved_at`        | `timestamptz` | Yes      | —                                                                          |
| `valid_from`         | `timestamptz` | No       | —                                                                          |
| `valid_until`        | `timestamptz` | Yes      | —                                                                          |
| `ended_at`           | `timestamptz` | Yes      | —                                                                          |
| `ended_by`           | `uuid`        | Yes      | FK → `users.id`                                                            |
| `version`            | `integer`     | No       | Goes up by one on every change; an old value is refused                    |

**Constraints / indexes:**

- Unique (patient_id, delegate_user_id) when status in ('requested', 'active')
- Check: `valid_until > valid_from`
- Check: `(status <> 'active') OR ((approved_by IS NOT NULL) AND (approved_at IS NOT NULL))`
- Check: `(authority <> 'guardian') OR (status <> 'active') OR ((valid_until IS NOT NULL) AND (approved_by <> delegate_user_id))`
- Check: `(authority = 'guardian') OR (NOT can_manage_consent)`
- Check: `(status = 'ended') = (ended_at IS NOT NULL)`
- Index: (delegate_user_id, status)

#### `professionals` — Professionals

State: in the code today, changes designed. Only verified, approved fields are public.

| Column                   | Type           | Nullable | Reference / rule                                                                                        |
| ------------------------ | -------------- | -------- | ------------------------------------------------------------------------------------------------------- |
| `user_id`                | `uuid`         | No       | FK → `users.id`; Changes from bigint                                                                    |
| `profession_code`        | `varchar(64)`  | No       | —                                                                                                       |
| `public_name`            | `varchar(150)` | No       | —                                                                                                       |
| `publication_status`     | `varchar(32)`  | No       | Allowed: `draft`, `published`, `suspended`; Default `draft`                                             |
| `slug`                   | `varchar(190)` | No       | —                                                                                                       |
| `bio`                    | `text`         | Yes      | New column                                                                                              |
| `qualifications_summary` | `varchar(300)` | Yes      | Short line, for example `MBBS, FCPS (Medicine)`; New column                                             |
| `practice_since_year`    | `smallint`     | Yes      | Experience is shown as years since this; New column                                                     |
| `language_codes`         | `varchar(8)[]` | Yes      | For example `{bn,en}`; New column                                                                       |
| `photo_media_id`         | `uuid`         | Yes      | FK → `media_assets.id`; New column                                                                      |
| `public_gender`          | `varchar(16)`  | Yes      | Allowed: `female`, `male`, `other`; shown and filterable only when the professional chooses; New column |
| `registration_public`    | `boolean`      | No       | Default `false`; shows the regulator number on the profile; New column                                  |
| `version`                | `integer`      | No       | Goes up by one on every change; an old value is refused                                                 |

**Constraints / indexes:**

- Unique (slug)
- Unique (user_id)
- Index: (public_gender) where public_gender is not null
- Index: trigram on public_name

#### `professional_credentials` — ProfessionalCredentials

State: in the code today, changes designed. Evidence files stay private.

| Column            | Type           | Nullable | Reference / rule                                                                       |
| ----------------- | -------------- | -------- | -------------------------------------------------------------------------------------- |
| `professional_id` | `uuid`         | No       | FK → `professionals.id`                                                                |
| `issuer`          | `varchar(150)` | No       | —                                                                                      |
| `credential_type` | `varchar(64)`  | No       | —                                                                                      |
| `identifier`      | `varchar(120)` | No       | —                                                                                      |
| `status`          | `varchar(32)`  | No       | Allowed: `unverified`, `pending`, `verified`, `rejected`, `revoked`; Default `pending` |
| `expires_on`      | `date`         | Yes      | —                                                                                      |
| `document_id`     | `uuid`         | Yes      | FK → `documents.id`; New column                                                        |
| `verified_at`     | `timestamptz`  | Yes      | New column                                                                             |
| `issuing_country` | `char(2)`      | No       | Default `BD`; New column                                                               |
| `issued_on`       | `date`         | Yes      | New column                                                                             |
| `verified_by`     | `bigint`       | Yes      | FK → `users.id`; New column                                                            |

**Constraints / indexes:**

- Unique (lower(issuer), credential_type, lower(identifier)) when status = 'verified'
- Index: (document_id), (professional_id)
- Check: (verified_at IS NULL) = (verified_by IS NULL)

#### `healthcare_organizations` — HealthcareOrganizations

State: in the code today. The public health profile of an organization.

| Column                     | Type           | Nullable | Reference / rule                                                       |
| -------------------------- | -------------- | -------- | ---------------------------------------------------------------------- |
| `organization_id`          | `uuid`         | No       | FK → `organizations.id`                                                |
| `organization_type`        | `varchar(64)`  | No       | —                                                                      |
| `publication_status`       | `varchar(32)`  | No       | Allowed: `draft`, `published`, `suspended`; Default `draft`            |
| `dghs_registration_number` | `varchar(100)` | Yes      | New column                                                             |
| `drug_license_number`      | `varchar(100)` | Yes      | Pharmacies only; New column                                            |
| `ambulance_available`      | `boolean`      | No       | Default `false`; New column                                            |
| `summary`                  | `varchar(500)` | Yes      | New column                                                             |
| `logo_media_id`            | `uuid`         | Yes      | FK → `media_assets.id`; MVP column; moves to `provider_profiles` later |
| `cover_media_id`           | `uuid`         | Yes      | FK → `media_assets.id`; MVP column; moves to `provider_profiles` later |
| `version`                  | `integer`      | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Unique (organization_id)

#### `healthcare_facilities` — HealthcareFacilities

State: in the code today, changes designed. A branch or building.

| Column                       | Type                    | Nullable | Reference / rule                                                                                     |
| ---------------------------- | ----------------------- | -------- | ---------------------------------------------------------------------------------------------------- |
| `healthcare_organization_id` | `uuid`                  | No       | FK → `healthcare_organizations.id`                                                                   |
| `name`                       | `varchar(150)`          | No       | —                                                                                                    |
| `city`                       | `varchar(100)`          | Yes      | —                                                                                                    |
| `status`                     | `varchar(32)`           | No       | Allowed: `active`, `inactive`, `suspended`, `revoked`; Default `active`                              |
| `slug`                       | `varchar(190)`          | No       | —                                                                                                    |
| `district`                   | `varchar(100)`          | Yes      | —                                                                                                    |
| `address`                    | `varchar(300)`          | Yes      | —                                                                                                    |
| `area_id`                    | `uuid`                  | Yes      | FK → `administrative_areas.id`; New column                                                           |
| `latitude`                   | `numeric(9,6)`          | Yes      | New column                                                                                           |
| `longitude`                  | `numeric(9,6)`          | Yes      | New column                                                                                           |
| `phone`                      | `varchar(32)`           | Yes      | International form, +8801…; New column                                                               |
| `dghs_facility_code`         | `varchar(32)`           | Yes      | New column                                                                                           |
| `license_number`             | `varchar(64)`           | Yes      | New column                                                                                           |
| `license_expires_on`         | `date`                  | Yes      | New column                                                                                           |
| `open_24_hours`              | `boolean`               | No       | Default `false`; New column                                                                          |
| `email`                      | `varchar(254)`          | Yes      | New column                                                                                           |
| `website_url`                | `varchar(500)`          | Yes      | https only; New column                                                                               |
| `geo`                        | `geography(Point,4326)` | Yes      | Generated from `latitude` and `longitude`; New column                                                |
| `opening_hours`              | `jsonb`                 | Yes      | MVP column; weekday → open and close; `facility_hours` replaces it later. Empty when `open_24_hours` |
| `version`                    | `integer`               | No       | Goes up by one on every change; an old value is refused                                              |

**Constraints / indexes:**

- Unique (healthcare_organization_id, slug)
- Unique (dghs_facility_code) when dghs_facility_code IS NOT NULL
- Check: (latitude IS NULL) = (longitude IS NULL)
- Check: ((latitude >= ('-90'::integer)::numeric) AND (latitude <= 90::numeric)) AND ((longitude >= ('-180'::integer)::numeric) AND (longitude <= 180::numeric))
- Check: phone ~ '^\+[1-9][0-9]{7,14}$'
- Index: (area_id), (district), (healthcare_organization_id)
- Index: GiST on geo for nearby search
- Index: trigram on name
- Check: open_24_hours = false or opening_hours is null

#### `specialties` — Specialties

State: in the code today. The shared specialty list.

| Column         | Type           | Nullable | Reference / rule                                                                         |
| -------------- | -------------- | -------- | ---------------------------------------------------------------------------------------- |
| `code`         | `varchar(32)`  | No       | —                                                                                        |
| `name`         | `varchar(150)` | No       | —                                                                                        |
| `slug`         | `varchar(150)` | No       | —                                                                                        |
| `status`       | `varchar(32)`  | No       | Allowed: `active`, `inactive`; Default `active`                                          |
| `description`  | `text`         | Yes      | New column                                                                               |
| `icon_key`     | `varchar(40)`  | Yes      | Name of a built-in icon, not an upload; New column                                       |
| `parent_id`    | `uuid`         | Yes      | FK → `specialties.id`; for sub-specialties; New column                                   |
| `position`     | `smallint`     | Yes      | New column                                                                               |
| `search_terms` | `text`         | Yes      | MVP column; plain words such as "heart, chest pain"; `search_synonyms` replaces it later |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused                                  |

**Constraints / indexes:**

- Unique (code)
- Unique (slug)
- Index: (parent_id)
- Index: trigram on name

#### `professional_specialties` — Specialties

State: in the code today. Links a professional to a specialty.

| Column            | Type      | Nullable | Reference / rule                              |
| ----------------- | --------- | -------- | --------------------------------------------- |
| `professional_id` | `uuid`    | No       | FK → `professionals.id`                       |
| `specialty_id`    | `uuid`    | No       | FK → `specialties.id`                         |
| `is_primary`      | `boolean` | No       | Default `false`; at most one per professional |

**Constraints / indexes:**

- Primary key (professional_id, specialty_id)
- Index: (specialty_id)
- Unique (professional_id) when is_primary

#### `professional_affiliations` — ProfessionalPractice

State: in the code today. The facility and department must belong to the workspace's organization (service rule).

| Column             | Type          | Nullable | Reference / rule                                        |
| ------------------ | ------------- | -------- | ------------------------------------------------------- |
| `professional_id`  | `uuid`        | No       | FK → `professionals.id`                                 |
| `workspace_id`     | `uuid`        | No       | FK → `workspaces.id`                                    |
| `facility_id`      | `uuid`        | Yes      | FK → `healthcare_facilities.id`                         |
| `department_id`    | `uuid`        | Yes      | FK → `departments.id`                                   |
| `affiliation_type` | `varchar(16)` | No       | Allowed: `owner`, `employee`, `visiting`                |
| `status`           | `varchar(16)` | No       | Allowed: `requested`, `active`, `ended`                 |
| `starts_on`        | `date`        | Yes      | —                                                       |
| `ends_on`          | `date`        | Yes      | —                                                       |
| `version`          | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (professional_id, workspace_id, facility_id) when status <> 'ended', empty values count as equal
- Check: `ends_on >= starts_on`
- Index: (department_id), (facility_id), (professional_id), (workspace_id)

#### `patient_connections` — PatientConnections

State: in the code today, changes designed. Exactly one recipient. A connection gives no access to records.

| Column            | Type          | Nullable | Reference / rule                                                           |
| ----------------- | ------------- | -------- | -------------------------------------------------------------------------- |
| `patient_id`      | `uuid`        | No       | FK → `patients.id`                                                         |
| `professional_id` | `uuid`        | Yes      | FK → `professionals.id`                                                    |
| `workspace_id`    | `uuid`        | Yes      | FK → `workspaces.id`                                                       |
| `requested_by`    | `uuid`        | No       | FK → `users.id`; Changes from bigint                                       |
| `status`          | `varchar(32)` | No       | Allowed: `requested`, `accepted`, `rejected`, `ended`; Default `requested` |
| `responded_at`    | `timestamptz` | Yes      | —                                                                          |
| `ended_at`        | `timestamptz` | Yes      | —                                                                          |

**Constraints / indexes:**

- Unique (patient_id, professional_id) when status in ('requested', 'accepted')
- Unique (patient_id, workspace_id) when status in ('requested', 'accepted')
- Check: `(status in ('requested', 'accepted', 'rejected', 'ended')) AND (num_nonnulls(professional_id, workspace_id) = 1)`
- Index: (patient_id, status), (professional_id, status), (workspace_id, status)

#### `professional_scopes` — ProfessionalScopes

State: in the code today, changes designed. Prescribing, reporting and operating each need an approved scope.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `professional_id` | `uuid`        | No       | FK → `professionals.id`                                 |
| `specialty_id`    | `uuid`        | Yes      | FK → `specialties.id`                                   |
| `scope_code`      | `varchar(64)` | No       | —                                                       |
| `status`          | `varchar(16)` | No       | Allowed: `requested`, `approved`, `expired`, `revoked`  |
| `approved_by`     | `uuid`        | Yes      | FK → `users.id`                                         |
| `valid_until`     | `timestamptz` | Yes      | —                                                       |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (professional_id, specialty_id, scope_code) when status in ('requested', 'approved'), empty values count as equal
- Check: `status <> 'approved' or approved_by is not null`
- Index: (approved_by), (professional_id), (specialty_id)

#### `professions` — Professions

State: in the code today. `regulator_code` names the body that licenses the profession, for example BMDC.

| Column           | Type           | Nullable | Reference / rule                                        |
| ---------------- | -------------- | -------- | ------------------------------------------------------- |
| `code`           | `varchar(64)`  | No       | —                                                       |
| `name`           | `varchar(150)` | No       | —                                                       |
| `slug`           | `varchar(150)` | No       | —                                                       |
| `regulator_code` | `varchar(32)`  | Yes      | —                                                       |
| `status`         | `varchar(16)`  | No       | Allowed: `active`, `inactive`                           |
| `version`        | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (code)
- Unique (slug)

#### `provider_profiles` — Providers

State: in the code today, changes designed. The logo and cover columns follow when the `documents` table exists.

| Column               | Type           | Nullable | Reference / rule                                                 |
| -------------------- | -------------- | -------- | ---------------------------------------------------------------- |
| `workspace_id`       | `uuid`         | No       | FK → `workspaces.id`                                             |
| `public_name`        | `varchar(150)` | No       | —                                                                |
| `slug`               | `varchar(190)` | No       | —                                                                |
| `summary`            | `text`         | Yes      | —                                                                |
| `logo_document_id`   | `uuid`         | Yes      | FK → `documents.id`                                              |
| `cover_document_id`  | `uuid`         | Yes      | FK → `documents.id`                                              |
| `publication_status` | `varchar(16)`  | No       | Allowed: `draft`, `published`, `suspended`                       |
| `logo_media_id`      | `uuid`         | Yes      | FK → `media_assets.id`; replaces `logo_document_id`; New column  |
| `cover_media_id`     | `uuid`         | Yes      | FK → `media_assets.id`; replaces `cover_document_id`; New column |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused          |

**Constraints / indexes:**

- Unique (slug)
- Unique (workspace_id)
- Index: (cover_document_id), (logo_document_id)

#### `organization_types` — OrganizationTypes

State: in the code today.

| Column    | Type           | Nullable | Reference / rule                                        |
| --------- | -------------- | -------- | ------------------------------------------------------- |
| `code`    | `varchar(64)`  | No       | —                                                       |
| `name`    | `varchar(150)` | No       | —                                                       |
| `slug`    | `varchar(150)` | No       | —                                                       |
| `status`  | `varchar(16)`  | No       | Allowed: `active`, `inactive`                           |
| `version` | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (code)
- Unique (slug)

#### `patient_profile_photos`

One private profile image per active patient. Laravel stores only the normalized JPEG. Replacing or removing a photo removes its prior value from the active table.

| Column        | Type | Nullable | Rule |
| ------------- | ---- | -------- | ---- |
| patient_id    | uuid | No       | Primary key and foreign key to patients.id with cascading deletion |
| jpeg_base64   | text | No       | Base64 of a re-encoded JPEG with a maximum dimension of 320 pixels |

#### `external_identifiers` — PatientMatching

State: in the code today (Slice 22). A partner system's id for one of our records, through one connection; 409 when the value already names another record.

| Column           | Type           | Nullable | Reference / rule                                                 |
| ---------------- | -------------- | -------- | ---------------------------------------------------------------- |
| `connection_id`  | `uuid`         | No       | FK → `system_connections.id`                                   |
| `entity_type`    | `varchar(32)`  | No       | Allowed: `patient`, `encounter`, `practitioner`, `organization` |
| `entity_id`      | `uuid`         | No       | —                                                                |
| `external_value` | `varchar(190)` | No       | —                                                                |

**Constraints / indexes:**

- Unique (connection_id, entity_type, external_value)
- Index: (connection_id, entity_type, entity_id)

#### `patient_identifiers` — Patients

State: designed, no migration yet. The number is encrypted; the digest is for exact search and only the last four characters are shown. A verified number belongs to one patient.

| Column                | Type          | Nullable | Reference / rule                                                 |
| --------------------- | ------------- | -------- | ---------------------------------------------------------------- |
| `patient_id`          | `uuid`        | No       | FK → `patients.id`                                               |
| `identifier_type`     | `varchar(32)` | No       | Allowed: `uhid`, `national_id`, `birth_registration`, `passport` |
| `issuing_country`     | `char(2)`     | No       | Default `BD`                                                     |
| `value_encrypted`     | `text`        | No       | Encrypted before it is stored                                    |
| `value_digest`        | `char(64)`    | No       | Keyed hash, never the plain value                                |
| `value_last4`         | `varchar(4)`  | No       | —                                                                |
| `status`              | `varchar(16)` | No       | Allowed: `unverified`, `verified`, `retired`                     |
| `recorded_by`         | `uuid`        | No       | FK → `users.id`                                                  |
| `verified_by`         | `uuid`        | Yes      | FK → `users.id`                                                  |
| `verified_at`         | `timestamptz` | Yes      | —                                                                |
| `verification_method` | `varchar(32)` | Yes      | Allowed: `document_seen`, `dghs`                                 |
| `retired_at`          | `timestamptz` | Yes      | —                                                                |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused          |

**Constraints / indexes:**

- Unique (patient_id, identifier_type, issuing_country) when status <> 'retired'
- Unique (identifier_type, issuing_country, value_digest) when status = 'verified'
- Check: `(status <> 'verified') OR ((verified_at IS NOT NULL) AND (verification_method IS NOT NULL))`
- Check: `(status = 'retired') = (retired_at IS NOT NULL)`

#### `patient_addresses` — Patients

State: designed, no migration yet. One present and one permanent address. Bangladesh addresses need an upazila.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `patient_id`   | `uuid`         | No       | FK → `patients.id`                                      |
| `address_type` | `varchar(16)`  | No       | Allowed: `present`, `permanent`                         |
| `area_id`      | `uuid`         | Yes      | FK → `administrative_areas.id`                          |
| `line`         | `varchar(300)` | Yes      | —                                                       |
| `postal_code`  | `varchar(16)`  | Yes      | —                                                       |
| `country`      | `char(2)`      | No       | Default `BD`                                            |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (patient_id, address_type)
- Check: `(country <> 'BD') OR (area_id IS NOT NULL)`

#### `patient_contacts` — Patients

State: designed, no migration yet. Parents and emergency contacts. They need no account and get no access.

| Column                 | Type           | Nullable | Reference / rule                                                               |
| ---------------------- | -------------- | -------- | ------------------------------------------------------------------------------ |
| `patient_id`           | `uuid`         | No       | FK → `patients.id`                                                             |
| `relationship`         | `varchar(16)`  | No       | Allowed: `father`, `mother`, `spouse`, `child`, `sibling`, `guardian`, `other` |
| `name`                 | `varchar(150)` | No       | —                                                                              |
| `phone_e164`           | `varchar(16)`  | Yes      | International form, +8801…                                                     |
| `is_emergency`         | `boolean`      | No       | Default `false`                                                                |
| `identifier_type`      | `varchar(32)`  | Yes      | Allowed: `uhid`, `national_id`, `birth_registration`                           |
| `identifier_encrypted` | `text`         | Yes      | Encrypted before it is stored                                                  |
| `version`              | `integer`      | No       | Goes up by one on every change; an old value is refused                        |

**Constraints / indexes:**

- Check: `(identifier_type IS NULL) = (identifier_encrypted IS NULL)`
- Check: `(NOT is_emergency) OR (phone_e164 IS NOT NULL)`
- Index: (patient_id)

#### `patient_registrations` — Patients

State: designed, no migration yet. Which workspace registered the patient, with its own local number. It never opens health records.

| Column          | Type          | Nullable | Reference / rule                                        |
| --------------- | ------------- | -------- | ------------------------------------------------------- |
| `workspace_id`  | `uuid`        | No       | FK → `workspaces.id`                                    |
| `patient_id`    | `uuid`        | No       | FK → `patients.id`                                      |
| `local_number`  | `varchar(32)` | No       | —                                                       |
| `status`        | `varchar(16)` | No       | Allowed: `active`, `ended`                              |
| `registered_by` | `uuid`        | No       | FK → `users.id`                                         |
| `registered_at` | `timestamptz` | No       | —                                                       |
| `ended_at`      | `timestamptz` | Yes      | —                                                       |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, local_number)
- Unique (workspace_id, patient_id)
- Check: `(status = 'ended') = (ended_at IS NOT NULL)`
- Index: (patient_id)

#### `professional_qualifications` — ProfessionalCredentials

State: in the code today. Added in the 19 December 2026 ecosystem review. Degrees shown on the public profile, verified by an admin from the evidence.

| Column                 | Type           | Nullable | Reference / rule                                                    |
| ---------------------- | -------------- | -------- | ------------------------------------------------------------------- |
| `professional_id`      | `uuid`         | No       | FK → `professionals.id`                                             |
| `degree_code`          | `varchar(64)`  | No       | Master data `degree`, for example `mbbs`, `fcps`                    |
| `degree_name`          | `varchar(150)` | No       | —                                                                   |
| `field`                | `varchar(150)` | Yes      | For example `Medicine`                                              |
| `institution`          | `varchar(200)` | No       | —                                                                   |
| `country`              | `char(2)`      | No       | ISO 3166-1, for example `BD`                                        |
| `completed_year`       | `smallint`     | Yes      | —                                                                   |
| `evidence_document_id` | `uuid`         | Yes      | FK → `documents.id`; private, seen by admins only                   |
| `verification_status`  | `varchar(16)`  | No       | Allowed: `unverified`, `verified`, `rejected`; Default `unverified` |
| `position`             | `smallint`     | No       | Display order                                                       |
| `version`              | `integer`      | No       | Goes up by one on every change; an old value is refused             |

**Constraints / indexes:**

- Index: (professional_id, position)
- Check: completed_year between 1900 and 2100

#### `professional_achievements` — Professionals

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Self-reported; the profile labels them as such.

| Column            | Type           | Nullable | Reference / rule                                                        |
| ----------------- | -------------- | -------- | ----------------------------------------------------------------------- |
| `professional_id` | `uuid`         | No       | FK → `professionals.id`                                                 |
| `kind`            | `varchar(16)`  | No       | Allowed: `award`, `membership`, `fellowship`, `publication`, `training` |
| `title`           | `varchar(200)` | No       | —                                                                       |
| `issuer`          | `varchar(200)` | Yes      | —                                                                       |
| `year`            | `smallint`     | Yes      | —                                                                       |
| `url`             | `varchar(500)` | Yes      | https only                                                              |
| `position`        | `smallint`     | No       | Display order                                                           |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused                 |

**Constraints / indexes:**

- Index: (professional_id, kind, position)

#### `facility_hours` — HealthcareFacilities

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Feeds "open now" and the opening-hours block. `open_24_hours` on the facility overrides it.

| Column          | Type          | Nullable | Reference / rule                                                                           |
| --------------- | ------------- | -------- | ------------------------------------------------------------------------------------------ |
| `facility_id`   | `uuid`        | No       | FK → `healthcare_facilities.id`                                                            |
| `service_scope` | `varchar(16)` | No       | Allowed: `general`, `outpatient`, `emergency`, `pharmacy`, `laboratory`; Default `general` |
| `weekday`       | `smallint`    | No       | 0 = Sunday … 6 = Saturday                                                                  |
| `opens_at`      | `time`        | No       | Local time of the facility                                                                 |
| `closes_at`     | `time`        | No       | Earlier than `opens_at` means it closes after midnight                                     |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused                                    |

**Constraints / indexes:**

- Unique (facility_id, service_scope, weekday, opens_at)
- Check: weekday between 0 and 6

#### `facility_amenities` — HealthcareFacilities

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Facets for facility search.

| Column         | Type           | Nullable | Reference / rule                                                                                           |
| -------------- | -------------- | -------- | ---------------------------------------------------------------------------------------------------------- |
| `facility_id`  | `uuid`         | No       | FK → `healthcare_facilities.id`                                                                            |
| `amenity_code` | `varchar(64)`  | No       | Master data `facility_amenity`, for example `parking`, `wheelchair_access`, `icu`, `pharmacy`, `ambulance` |
| `note`         | `varchar(200)` | Yes      | —                                                                                                          |

**Constraints / indexes:**

- Primary key (facility_id, amenity_code)
- Index: (amenity_code)

#### `facility_media` — HealthcareFacilities

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Photo gallery of a facility. Never clinical images.

| Column        | Type           | Nullable | Reference / rule                          |
| ------------- | -------------- | -------- | ----------------------------------------- |
| `facility_id` | `uuid`         | No       | FK → `healthcare_facilities.id`           |
| `media_id`    | `uuid`         | No       | FK → `media_assets.id`; must be published |
| `position`    | `smallint`     | No       | —                                         |
| `caption`     | `varchar(200)` | Yes      | —                                         |

**Constraints / indexes:**

- Unique (facility_id, media_id)
- Index: (facility_id, position)

#### `accreditations` — HealthcareOrganizations

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Quality accreditations shown on the public page once verified.

| Column                       | Type           | Nullable | Reference / rule                                                                    |
| ---------------------------- | -------------- | -------- | ----------------------------------------------------------------------------------- |
| `healthcare_organization_id` | `uuid`         | Yes      | FK → `healthcare_organizations.id`                                                  |
| `facility_id`                | `uuid`         | Yes      | FK → `healthcare_facilities.id`                                                     |
| `body_code`                  | `varchar(32)`  | No       | Master data `accreditation_body`, for example `jci`, `iso_15189`, `iso_9001`, `cap` |
| `certificate_number`         | `varchar(100)` | Yes      | —                                                                                   |
| `valid_from`                 | `date`         | No       | —                                                                                   |
| `valid_until`                | `date`         | Yes      | —                                                                                   |
| `evidence_document_id`       | `uuid`         | Yes      | FK → `documents.id`                                                                 |
| `verification_status`        | `varchar(16)`  | No       | Allowed: `unverified`, `verified`, `rejected`; Default `unverified`                 |
| `version`                    | `integer`      | No       | Goes up by one on every change; an old value is refused                             |

**Constraints / indexes:**

- Check: exactly one of healthcare_organization_id, facility_id
- Index: (body_code, verification_status)

### PersonalHealth

| Module           | Tables                                                                                                                                    |
| ---------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| HealthProfiles   | `health_profiles`                                                                                                                         |
| HealthTimeline   | Reads other tables; stores nothing of its own                                                                                             |
| HealthGraph      | Reads other tables; stores nothing of its own                                                                                             |
| HealthPassport   | `health_passports`, `health_passport_records`                                                                                             |
| HealthMonitoring | `health_monitoring_plans`, `health_measurements`, `health_goals`, `health_data_sources`, `medication_reminders`, `medication_intake_logs` |
| PreventiveHealth | `preventive_health_plans`                                                                                                                 |
| MaternalHealth   | `maternal_health_episodes`                                                                                                                |
| FamilyHealth     | `family_health_histories`, `family_members`, `patient_delegates`                                                                          |

#### `health_monitoring_plans` — HealthMonitoring

State: in the code today.

| Column           | Type            | Nullable | Reference / rule                                        |
| ---------------- | --------------- | -------- | ------------------------------------------------------- |
| `patient_id`     | `uuid`          | No       | FK → `patients.id`                                      |
| `workspace_id`   | `uuid`          | No       | FK → `workspaces.id`                                    |
| `metric_code`    | `varchar(64)`   | No       | —                                                       |
| `frequency_text` | `varchar(120)`  | No       | —                                                       |
| `target_low`     | `numeric(18,6)` | Yes      | —                                                       |
| `target_high`    | `numeric(18,6)` | Yes      | —                                                       |
| `unit_code`      | `varchar(32)`   | No       | —                                                       |
| `starts_on`      | `date`          | No       | —                                                       |
| `ends_on`        | `date`          | Yes      | —                                                       |
| `status`         | `varchar(16)`   | No       | Allowed: `active`, `paused`, `ended`                    |
| `ordered_by`     | `uuid`          | Yes      | FK → `professionals.id`                                 |
| `version`        | `integer`       | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (patient_id, workspace_id, metric_code) when status = 'active'
- Check: target_high >= target_low
- Index: (ordered_by), (patient_id), (workspace_id)
- Check: ends_on >= starts_on

#### `preventive_health_plans` — PreventiveHealth

State: in the code today.

| Column                | Type           | Nullable | Reference / rule                                        |
| --------------------- | -------------- | -------- | ------------------------------------------------------- |
| `patient_id`          | `uuid`         | No       | FK → `patients.id`                                      |
| `workspace_id`        | `uuid`         | No       | FK → `workspaces.id`                                    |
| `intervention_code`   | `varchar(64)`  | No       | —                                                       |
| `title`               | `varchar(200)` | No       | —                                                       |
| `due_on`              | `date`         | Yes      | —                                                       |
| `completed_record_id` | `uuid`         | Yes      | FK → `patient_records.id`                               |
| `status`              | `varchar(16)`  | No       | Allowed: `due`, `completed`, `declined`, `cancelled`    |
| `version`             | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (completed_record_id), (patient_id, due_on), (workspace_id)

#### `maternal_health_episodes` — MaternalHealth

State: in the code today.

| Column                 | Type          | Nullable | Reference / rule                                        |
| ---------------------- | ------------- | -------- | ------------------------------------------------------- |
| `patient_id`           | `uuid`        | No       | FK → `patients.id`                                      |
| `workspace_id`         | `uuid`        | No       | FK → `workspaces.id`                                    |
| `lead_professional_id` | `uuid`        | Yes      | FK → `professionals.id`                                 |
| `started_on`           | `date`        | No       | —                                                       |
| `last_menstrual_on`    | `date`        | Yes      | —                                                       |
| `estimated_due_on`     | `date`        | Yes      | —                                                       |
| `ended_on`             | `date`        | Yes      | —                                                       |
| `outcome_code`         | `varchar(64)` | Yes      | —                                                       |
| `status`               | `varchar(16)` | No       | Allowed: `active`, `completed`, `ended`                 |
| `version`              | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (patient_id) when status = 'active'
- Check: (status = 'active') = (ended_on is null)
- Index: (lead_professional_id), (patient_id), (workspace_id)

#### `health_passports` — HealthPassport

State: in the code today. A snapshot the patient made.

| Column         | Type          | Nullable | Reference / rule   |
| -------------- | ------------- | -------- | ------------------ |
| `patient_id`   | `uuid`        | No       | FK → `patients.id` |
| `sections`     | `json`        | No       | —                  |
| `generated_at` | `timestamptz` | No       | —                  |

**Constraints / indexes:**

- Unique (patient_id)

#### `health_passport_records` — HealthPassport

State: in the code today. The records inside a passport, with their version at that moment.

| Column           | Type      | Nullable | Reference / rule           |
| ---------------- | --------- | -------- | -------------------------- |
| `passport_id`    | `uuid`    | No       | FK → `health_passports.id` |
| `record_id`      | `uuid`    | No       | FK → `patient_records.id`  |
| `record_version` | `integer` | No       | —                          |

**Constraints / indexes:**

- Unique (passport_id, record_id)
- Index: (record_id)

#### `health_measurements` — HealthMonitoring

State: in the code today. Readings the patient takes at home, for example blood pressure (`value_second` is the lower number). Kept apart from clinical observations and labelled as reported by the patient. A reading belongs to a plan and cannot be changed or removed.

| Column          | Type            | Nullable | Reference / rule                                                         |
| --------------- | --------------- | -------- | ------------------------------------------------------------------------ |
| `patient_id`    | `uuid`          | No       | FK → `patients.id`                                                       |
| `plan_id`       | `uuid`          | No       | FK → `health_monitoring_plans.id`                                        |
| `metric_code`   | `varchar(64)`   | No       | —                                                                        |
| `value_numeric` | `numeric(18,6)` | No       | —                                                                        |
| `value_second`  | `numeric(18,6)` | Yes      | —                                                                        |
| `unit_code`     | `varchar(32)`   | No       | —                                                                        |
| `measured_at`   | `timestamptz`   | No       | —                                                                        |
| `recorded_by`   | `uuid`          | No       | FK → `users.id`                                                          |
| `source`        | `varchar(16)`   | No       | Allowed: `manual`, `device`                                              |
| `device_label`  | `varchar(120)`  | Yes      | —                                                                        |
| `source_id`     | `uuid`          | Yes      | FK → `health_data_sources.id`; set when `source` is `device`; New column |

**Constraints / indexes:**

- Index: (patient_id, metric_code, measured_at), (plan_id, measured_at), (recorded_by)

#### `health_profiles` — HealthProfiles

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. The patient's own summary: blood group, lifestyle and body facts that are not a clinical observation. Weight and vitals stay in `health_measurements`.

| Column                   | Type           | Nullable | Reference / rule                                                       |
| ------------------------ | -------------- | -------- | ---------------------------------------------------------------------- |
| `patient_id`             | `uuid`         | No       | FK → `patients.id`; one row per patient                                |
| `blood_group`            | `varchar(8)`   | No       | Allowed: `A`, `B`, `AB`, `O`, `unknown`; Default `unknown`             |
| `rh_factor`              | `varchar(8)`   | No       | Allowed: `positive`, `negative`, `unknown`; Default `unknown`          |
| `height_cm`              | `numeric(5,1)` | Yes      | —                                                                      |
| `smoking_status`         | `varchar(16)`  | No       | Allowed: `never`, `former`, `current`, `unknown`; Default `unknown`    |
| `alcohol_use`            | `varchar(16)`  | No       | Allowed: `none`, `occasional`, `regular`, `unknown`; Default `unknown` |
| `physical_activity`      | `varchar(16)`  | No       | Allowed: `low`, `moderate`, `high`, `unknown`; Default `unknown`       |
| `disabilities_encrypted` | `text`         | Yes      | —                                                                      |
| `organ_donor`            | `boolean`      | Yes      | —                                                                      |
| `updated_by`             | `uuid`         | No       | FK → `users.id`                                                        |
| `version`                | `integer`      | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Unique (patient_id)

#### `family_health_histories` — FamilyHealth

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Diseases in the family, for example diabetes in a parent. Health information under consent.

| Column                    | Type           | Nullable | Reference / rule                                                                      |
| ------------------------- | -------------- | -------- | ------------------------------------------------------------------------------------- |
| `patient_id`              | `uuid`         | No       | FK → `patients.id`                                                                    |
| `relation`                | `varchar(16)`  | No       | Allowed: `mother`, `father`, `sibling`, `child`, `grandparent`, `aunt_uncle`, `other` |
| `condition_code_system`   | `varchar(32)`  | Yes      | For example `icd-10`                                                                  |
| `condition_code`          | `varchar(32)`  | Yes      | —                                                                                     |
| `condition_display`       | `varchar(200)` | No       | —                                                                                     |
| `onset_age`               | `smallint`     | Yes      | —                                                                                     |
| `deceased_from_condition` | `boolean`      | Yes      | —                                                                                     |
| `note_encrypted`          | `text`         | Yes      | —                                                                                     |
| `recorded_by`             | `uuid`         | No       | FK → `users.id`                                                                       |
| `version`                 | `integer`      | No       | Goes up by one on every change; an old value is refused                               |

**Constraints / indexes:**

- Index: (patient_id, relation)

#### `health_goals` — HealthMonitoring

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. For example "blood pressure below 130/80" or "8,000 steps a day".

| Column        | Type            | Nullable | Reference / rule                                             |
| ------------- | --------------- | -------- | ------------------------------------------------------------ |
| `patient_id`  | `uuid`          | No       | FK → `patients.id`                                           |
| `plan_id`     | `uuid`          | Yes      | FK → `health_monitoring_plans.id`                            |
| `metric_code` | `varchar(64)`   | No       | Same codes as `health_measurements`                          |
| `target_low`  | `numeric(18,6)` | Yes      | —                                                            |
| `target_high` | `numeric(18,6)` | Yes      | —                                                            |
| `unit_code`   | `varchar(32)`   | No       | —                                                            |
| `due_on`      | `date`          | Yes      | —                                                            |
| `status`      | `varchar(16)`   | No       | Allowed: `active`, `achieved`, `cancelled`; Default `active` |
| `set_by`      | `uuid`          | No       | FK → `users.id`                                              |
| `version`     | `integer`       | No       | Goes up by one on every change; an old value is refused      |

**Constraints / indexes:**

- Check: target_low is not null or target_high is not null
- Index: (patient_id, status)

#### `health_data_sources` — HealthMonitoring

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. A connected device or app. Tokens live in the vault, never here.

| Column                | Type           | Nullable | Reference / rule                                               |
| --------------------- | -------------- | -------- | -------------------------------------------------------------- |
| `patient_id`          | `uuid`         | No       | FK → `patients.id`                                             |
| `source_kind`         | `varchar(16)`  | No       | Allowed: `device`, `app`                                       |
| `vendor_code`         | `varchar(64)`  | No       | For example `omron`, `google_fit`                              |
| `device_label`        | `varchar(120)` | Yes      | —                                                              |
| `external_ref_digest` | `char(64)`     | Yes      | —                                                              |
| `status`              | `varchar(16)`  | No       | Allowed: `connected`, `paused`, `revoked`; Default `connected` |
| `connected_at`        | `timestamptz`  | No       | —                                                              |
| `revoked_at`          | `timestamptz`  | Yes      | —                                                              |
| `version`             | `integer`      | No       | Goes up by one on every change; an old value is refused        |

**Constraints / indexes:**

- Index: (patient_id, status)

#### `medication_reminders` — HealthMonitoring

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column                    | Type           | Nullable | Reference / rule                                        |
| ------------------------- | -------------- | -------- | ------------------------------------------------------- |
| `patient_id`              | `uuid`         | No       | FK → `patients.id`                                      |
| `prescription_item_id`    | `uuid`         | Yes      | FK → `prescription_items.id`                            |
| `medication_statement_id` | `uuid`         | Yes      | FK → `medication_statements.id`                         |
| `label`                   | `varchar(150)` | No       | What the reminder shows, for example "Metformin 500 mg" |
| `times_of_day`            | `time[]`       | No       | Local times                                             |
| `timezone`                | `varchar(64)`  | No       | Default `Asia/Dhaka`                                    |
| `starts_on`               | `date`         | No       | —                                                       |
| `ends_on`                 | `date`         | Yes      | —                                                       |
| `status`                  | `varchar(16)`  | No       | Allowed: `active`, `paused`, `ended`; Default `active`  |
| `version`                 | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: at most one of prescription_item_id, medication_statement_id
- Index: (patient_id, status)

#### `medication_intake_logs` — HealthMonitoring

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Append only. Adherence view for the patient and consented carers.

| Column          | Type          | Nullable | Reference / rule                                        |
| --------------- | ------------- | -------- | ------------------------------------------------------- |
| `reminder_id`   | `uuid`        | No       | FK → `medication_reminders.id`                          |
| `scheduled_for` | `timestamptz` | No       | —                                                       |
| `status`        | `varchar(16)` | No       | Allowed: `taken`, `skipped`, `missed`                   |
| `recorded_at`   | `timestamptz` | No       | —                                                       |
| `recorded_by`   | `uuid`        | Yes      | FK → `users.id`; empty when marked missed by the system |

**Constraints / indexes:**

- Unique (reminder_id, scheduled_for)

#### `family_members` — FamilyHealth

State: in the code today. Added in the 19 December 2026 ecosystem review. In the code today (migration 2026_12_18_000002) but was missing from this list. Overlaps `patient_contacts`; merge them when `patient_contacts` is migrated.

| Column                 | Type           | Nullable | Reference / rule                                        |
| ---------------------- | -------------- | -------- | ------------------------------------------------------- |
| `patient_id`           | `uuid`         | No       | FK → `patients.id`                                      |
| `display_name`         | `varchar(255)` | No       | —                                                       |
| `relationship_type`    | `varchar(32)`  | No       | —                                                       |
| `phone`                | `varchar(32)`  | Yes      | —                                                       |
| `email`                | `varchar(255)` | Yes      | —                                                       |
| `is_emergency_contact` | `boolean`      | No       | Default `false`                                         |
| `is_emergency_primary` | `boolean`      | No       | Default `false`                                         |
| `notes`                | `text`         | Yes      | —                                                       |
| `revoked_at`           | `timestamptz`  | Yes      | —                                                       |
| `version`              | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (patient_id, revoked_at)

#### `patient_delegates` — FamilyHealth

State: in the code today, changes designed. Added in the 19 December 2026 ecosystem review. In the code today (migration 2026_12_18_000002) but was missing from this list. Overlaps `patient_relationships`; merge them when `patient_relationships` is migrated.

| Column              | Type          | Nullable | Reference / rule                                        |
| ------------------- | ------------- | -------- | ------------------------------------------------------- |
| `patient_id`        | `uuid`        | No       | FK → `patients.id`                                      |
| `family_member_id`  | `uuid`        | No       | FK → `family_members.id`                                |
| `delegate_user_id`  | `uuid`        | Yes      | FK → `users.id`; Changes from bigint                    |
| `relationship_type` | `varchar(32)` | No       | —                                                       |
| `valid_from`        | `timestamptz` | No       | —                                                       |
| `valid_until`       | `timestamptz` | Yes      | —                                                       |
| `revoked_at`        | `timestamptz` | Yes      | —                                                       |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (patient_id, revoked_at)

### Clinical

| Module                  | Tables                                                           |
| ----------------------- | ---------------------------------------------------------------- |
| PatientRecords          | `patient_records`, `patient_record_amendments`, `patient_alerts` |
| Encounters              | `encounters`                                                     |
| ClinicalNotes           | `clinical_notes`                                                 |
| Diagnoses               | `diagnoses`                                                      |
| Conditions              | `conditions`                                                     |
| Allergies               | `allergies`                                                      |
| Observations            | `observations`                                                   |
| Procedures              | `procedures`                                                     |
| Immunizations           | `immunizations`, `immunization_recommendations`                  |
| CarePlans               | `care_plans`                                                     |
| Referrals               | `referrals`                                                      |
| ClinicalDocuments       | Reads other tables; stores nothing of its own                    |
| ClinicalDecisionSupport | `clinical_decision_reviews`                                      |

#### `patient_records` — PatientRecords

State: in the code today, changes designed. The envelope of every health record; each kind has its own table with the same `record_id`. `record_kind` also needs the new kinds: condition, procedure, immunization, care_plan, referral, decision_review, diagnostic_order, medication_reconciliation, nursing_note, discharge_summary and prehospital. A draft is visible only to the workspace writing it.

| Column         | Type          | Nullable | Reference / rule                                                          |
| -------------- | ------------- | -------- | ------------------------------------------------------------------------- |
| `patient_id`   | `uuid`        | No       | FK → `patients.id`                                                        |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                                      |
| `record_kind`  | `varchar(32)` | No       | —                                                                         |
| `authored_by`  | `uuid`        | Yes      | FK → `users.id`; Changes from bigint                                      |
| `source_kind`  | `varchar(32)` | No       | —                                                                         |
| `event_at`     | `timestamptz` | No       | —                                                                         |
| `recorded_at`  | `timestamptz` | No       | —                                                                         |
| `status`       | `varchar(32)` | No       | Allowed: `draft`, `final`, `amended`, `entered_in_error`; Default `final` |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused                   |
| `has_content`  | `boolean`     | No       | Default `false`                                                           |

**Constraints / indexes:**

- Unique (id, patient_id, workspace_id)
- Index: (patient_id, event_at, id), (workspace_id, event_at)

#### `encounters` — Encounters

State: in the code today, changes designed. One visit. The start time is `patient_records.event_at`. The start of the visit is already `patient_records.event_at`.

| Column                  | Type          | Nullable | Reference / rule                                                                              |
| ----------------------- | ------------- | -------- | --------------------------------------------------------------------------------------------- |
| `record_id`             | `uuid`        | No       | FK → `patient_records.id`                                                                     |
| `facility_id`           | `uuid`        | Yes      | FK → `healthcare_facilities.id`                                                               |
| `encounter_type`        | `varchar(32)` | No       | —                                                                                             |
| `ended_at`              | `timestamptz` | Yes      | —                                                                                             |
| `professional_id`       | `uuid`        | Yes      | FK → `professionals.id`; New column                                                           |
| `appointment_id`        | `uuid`        | Yes      | FK → `appointments.id`; New column                                                            |
| `department_id`         | `uuid`        | Yes      | FK → `departments.id`; New column                                                             |
| `status`                | `varchar(16)` | No       | Allowed: `planned`, `in_progress`, `finished`, `cancelled`; Default `in_progress`; New column |
| `started_at`            | `timestamptz` | Yes      | New column                                                                                    |
| `reason_text_encrypted` | `text`        | Yes      | Chief complaint; New column                                                                   |
| `version`               | `integer`     | No       | Goes up by one on every change; an old value is refused; New column                           |

**Constraints / indexes:**

- Unique (record_id)
- Unique (appointment_id) when appointment_id IS NOT NULL
- Index: (department_id), (professional_id)

#### `clinical_notes` — ClinicalNotes

State: in the code today. Final text does not change; corrections keep the earlier content.

| Column         | Type          | Nullable | Reference / rule                                                                                                  |
| -------------- | ------------- | -------- | ----------------------------------------------------------------------------------------------------------------- |
| `record_id`    | `uuid`        | No       | FK → `patient_records.id`                                                                                         |
| `encounter_id` | `uuid`        | Yes      | FK → `encounters.id`                                                                                              |
| `body`         | `text`        | No       | —                                                                                                                 |
| `note_type`    | `varchar(32)` | No       | Allowed: `progress`, `history`, `examination`, `assessment`, `plan`, `advice`, `discharge`, `nursing`; New column |
| `author_id`    | `uuid`        | No       | FK → `users.id`; New column                                                                                       |
| `status`       | `varchar(16)` | No       | Allowed: `draft`, `signed`, `amended`, `entered_in_error`; Default `draft`; New column                            |
| `signed_at`    | `timestamptz` | Yes      | New column                                                                                                        |
| `amends_id`    | `uuid`        | Yes      | FK → `clinical_notes.id`; New column                                                                              |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused; New column                                               |

**Constraints / indexes:**

- Unique (record_id)
- Index: (encounter_id)
- Check: status = 'draft' or signed_at is not null
- Index: (encounter_id, note_type)

#### `diagnoses` — Diagnoses

State: in the code today. Belongs to one visit. The long-term problem list is `conditions`.

| Column            | Type           | Nullable | Reference / rule                          |
| ----------------- | -------------- | -------- | ----------------------------------------- |
| `record_id`       | `uuid`         | No       | FK → `patient_records.id`                 |
| `encounter_id`    | `uuid`         | Yes      | FK → `encounters.id`                      |
| `coding_system`   | `varchar(32)`  | Yes      | —                                         |
| `code`            | `varchar(64)`  | Yes      | —                                         |
| `display`         | `varchar(255)` | No       | —                                         |
| `clinical_status` | `varchar(32)`  | No       | Allowed: `active`, `inactive`, `resolved` |

**Constraints / indexes:**

- Unique (record_id)
- Check: `(coding_system IS NULL) = (code IS NULL)`
- Index: (encounter_id)

#### `allergies` — Allergies

State: in the code today. An empty list does not mean "no allergies".

| Column                | Type           | Nullable | Reference / rule                                                                  |
| --------------------- | -------------- | -------- | --------------------------------------------------------------------------------- |
| `record_id`           | `uuid`         | No       | FK → `patient_records.id`                                                         |
| `substance`           | `varchar(255)` | No       | —                                                                                 |
| `reaction`            | `varchar(500)` | Yes      | —                                                                                 |
| `criticality`         | `varchar(32)`  | Yes      | —                                                                                 |
| `clinical_status`     | `varchar(32)`  | No       | Allowed: `active`, `inactive`, `resolved`                                         |
| `category`            | `varchar(16)`  | No       | Allowed: `medication`, `food`, `environment`, `other`; New column                 |
| `severity`            | `varchar(16)`  | Yes      | Allowed: `mild`, `moderate`, `severe`; New column                                 |
| `onset_on`            | `date`         | Yes      | New column                                                                        |
| `verification_status` | `varchar(16)`  | No       | Allowed: `unconfirmed`, `confirmed`, `refuted`; Default `unconfirmed`; New column |
| `recorded_by`         | `uuid`         | No       | FK → `users.id`; New column                                                       |
| `version`             | `integer`      | No       | Goes up by one on every change; an old value is refused; New column               |

**Constraints / indexes:**

- Unique (record_id)

#### `observations` — Observations

State: in the code today. Exactly one value. Units are checked by the application.

| Column              | Type            | Nullable | Reference / rule          |
| ------------------- | --------------- | -------- | ------------------------- |
| `record_id`         | `uuid`          | No       | FK → `patient_records.id` |
| `encounter_id`      | `uuid`          | Yes      | FK → `encounters.id`      |
| `code_system`       | `varchar(32)`   | Yes      | —                         |
| `code`              | `varchar(64)`   | Yes      | —                         |
| `display`           | `varchar(255)`  | No       | —                         |
| `value_kind`        | `varchar(16)`   | No       | —                         |
| `value_numeric`     | `numeric(16,6)` | Yes      | —                         |
| `value_text`        | `text`          | Yes      | —                         |
| `value_boolean`     | `boolean`       | Yes      | —                         |
| `unit`              | `varchar(64)`   | Yes      | —                         |
| `unit_system`       | `varchar(32)`   | Yes      | —                         |
| `unit_code`         | `varchar(64)`   | Yes      | —                         |
| `value_code_system` | `varchar(32)`   | Yes      | —                         |
| `value_code`        | `varchar(64)`   | Yes      | —                         |
| `interpretation`    | `varchar(16)`   | Yes      | —                         |
| `reference_range`   | `varchar(255)`  | Yes      | —                         |

**Constraints / indexes:**

- Unique (record_id)
- Check: `(code_system IS NULL) = (code IS NULL)`
- Check: `(num_nonnulls(value_numeric, value_text, value_boolean) = 1) AND CASE value_kind WHEN 'numeric' THEN (value_numeric IS NOT NULL) WHEN 'text' THEN (value_text IS NOT NULL) WHEN 'boolean' THEN (value_boolean IS NOT NULL) ELSE false END`
- Index: (encounter_id)

#### `conditions` — Conditions

State: in the code today. The patient's long-term problem list. `diagnoses` belong to one visit.

| Column                | Type           | Nullable | Reference / rule                                                                  |
| --------------------- | -------------- | -------- | --------------------------------------------------------------------------------- |
| `record_id`           | `uuid`         | No       | FK → `patient_records.id`                                                         |
| `code_system`         | `varchar(32)`  | Yes      | —                                                                                 |
| `code`                | `varchar(64)`  | Yes      | —                                                                                 |
| `display`             | `varchar(255)` | No       | —                                                                                 |
| `onset_on`            | `date`         | Yes      | —                                                                                 |
| `resolved_on`         | `date`         | Yes      | —                                                                                 |
| `clinical_status`     | `varchar(16)`  | No       | Allowed: `active`, `inactive`, `resolved`                                         |
| `category`            | `varchar(16)`  | No       | Allowed: `problem_list`, `encounter_diagnosis`, `health_concern`; New column      |
| `severity`            | `varchar(16)`  | Yes      | Allowed: `mild`, `moderate`, `severe`; New column                                 |
| `verification_status` | `varchar(16)`  | No       | Allowed: `provisional`, `confirmed`, `refuted`; Default `provisional`; New column |
| `recorded_by`         | `uuid`         | No       | FK → `users.id`; New column                                                       |
| `note_encrypted`      | `text`         | Yes      | New column                                                                        |
| `version`             | `integer`      | No       | Goes up by one on every change; an old value is refused; New column               |

**Constraints / indexes:**

- Unique (record_id)
- Check: `(code is null) = (code_system is null)`
- Check: `resolved_on >= onset_on`

#### `procedures` — Procedures

State: in the code today.

| Column         | Type           | Nullable | Reference / rule                |
| -------------- | -------------- | -------- | ------------------------------- |
| `record_id`    | `uuid`         | No       | FK → `patient_records.id`       |
| `encounter_id` | `uuid`         | Yes      | FK → `encounters.id`            |
| `code_system`  | `varchar(32)`  | Yes      | —                               |
| `code`         | `varchar(64)`  | Yes      | —                               |
| `display`      | `varchar(255)` | No       | —                               |
| `performed_at` | `timestamptz`  | No       | —                               |
| `performed_by` | `uuid`         | Yes      | FK → `professionals.id`         |
| `outcome`      | `text`         | Yes      | —                               |
| `status`       | `varchar(16)`  | No       | Allowed: `completed`, `stopped` |

**Constraints / indexes:**

- Unique (record_id)
- Check: `(code is null) = (code_system is null)`
- Index: (encounter_id), (performed_by)

#### `immunizations` — Immunizations

State: in the code today.

| Column                | Type           | Nullable | Reference / rule                 |
| --------------------- | -------------- | -------- | -------------------------------- |
| `record_id`           | `uuid`         | No       | FK → `patient_records.id`        |
| `encounter_id`        | `uuid`         | Yes      | FK → `encounters.id`             |
| `vaccine_code_system` | `varchar(32)`  | No       | —                                |
| `vaccine_code`        | `varchar(64)`  | No       | —                                |
| `display`             | `varchar(255)` | No       | —                                |
| `dose_number`         | `smallint`     | Yes      | —                                |
| `lot_number`          | `varchar(64)`  | Yes      | —                                |
| `administered_at`     | `timestamptz`  | No       | —                                |
| `administered_by`     | `uuid`         | Yes      | FK → `professionals.id`          |
| `site_code`           | `varchar(32)`  | Yes      | —                                |
| `route_code`          | `varchar(32)`  | Yes      | —                                |
| `status`              | `varchar(16)`  | No       | Allowed: `completed`, `not_done` |

**Constraints / indexes:**

- Unique (record_id)
- Check: `dose_number > 0`
- Index: (administered_by), (encounter_id)

#### `care_plans` — CarePlans

State: in the code today.

| Column      | Type           | Nullable | Reference / rule                                                |
| ----------- | -------------- | -------- | --------------------------------------------------------------- |
| `record_id` | `uuid`         | No       | FK → `patient_records.id`                                       |
| `title`     | `varchar(200)` | No       | —                                                               |
| `goal_text` | `text`         | No       | —                                                               |
| `starts_on` | `date`         | No       | —                                                               |
| `ends_on`   | `date`         | Yes      | —                                                               |
| `status`    | `varchar(16)`  | No       | Allowed: `draft`, `active`, `on_hold`, `completed`, `cancelled` |

**Constraints / indexes:**

- Unique (record_id)
- Check: `ends_on >= starts_on`

#### `referrals` — Referrals

State: in the code today. A referral gives no access to records. The patient must consent to the recipient.

| Column                      | Type           | Nullable | Reference / rule                                                  |
| --------------------------- | -------------- | -------- | ----------------------------------------------------------------- |
| `record_id`                 | `uuid`         | No       | FK → `patient_records.id`                                         |
| `encounter_id`              | `uuid`         | Yes      | FK → `encounters.id`                                              |
| `referring_professional_id` | `uuid`         | No       | FK → `professionals.id`                                           |
| `recipient_workspace_id`    | `uuid`         | Yes      | FK → `workspaces.id`                                              |
| `recipient_professional_id` | `uuid`         | Yes      | FK → `professionals.id`                                           |
| `recipient_name`            | `varchar(200)` | Yes      | —                                                                 |
| `specialty_id`              | `uuid`         | Yes      | FK → `specialties.id`                                             |
| `urgency`                   | `varchar(16)`  | No       | Allowed: `routine`, `urgent`, `emergency`                         |
| `reason`                    | `text`         | No       | Encrypted before it is stored                                     |
| `status`                    | `varchar(16)`  | No       | Allowed: `sent`, `accepted`, `declined`, `completed`, `cancelled` |
| `answered_at`               | `timestamptz`  | Yes      | —                                                                 |
| `appointment_id`            | `uuid`         | Yes      | FK → `appointments.id`                                            |
| `version`                   | `integer`      | No       | Goes up by one on every change; an old value is refused           |

**Constraints / indexes:**

- Unique (record_id)
- Check: `num_nonnulls(recipient_workspace_id,recipient_professional_id,recipient_name) >= 1`
- Index: (appointment_id), (encounter_id), (recipient_professional_id), (recipient_workspace_id), (referring_professional_id), (specialty_id)

#### `clinical_decision_reviews` — ClinicalDecisionSupport

State: designed, no migration yet.

| Column            | Type           | Nullable | Reference / rule                                        |
| ----------------- | -------------- | -------- | ------------------------------------------------------- |
| `record_id`       | `uuid`         | No       | FK → `patient_records.id`                               |
| `ai_request_id`   | `uuid`         | Yes      | FK → `ai_requests.id`                                   |
| `rule_key`        | `varchar(100)` | Yes      | —                                                       |
| `recommendation`  | `text`         | No       | —                                                       |
| `status`          | `varchar(16)`  | No       | Allowed: `open`, `accepted`, `rejected`                 |
| `reviewer_id`     | `uuid`         | Yes      | FK → `users.id`                                         |
| `reviewed_at`     | `timestamptz`  | Yes      | —                                                       |
| `decision_reason` | `text`         | Yes      | —                                                       |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (record_id)
- Check: `num_nonnulls(ai_request_id,rule_key) = 1`
- Check: `(status = 'open') = (reviewed_at is null) and (status = 'open' or reviewer_id is not null)`
- Index: (ai_request_id), (reviewer_id)

#### `patient_record_amendments` — PatientRecords

State: in the code today, changes designed. Keeps the earlier content when a record is corrected.

| Column              | Type          | Nullable | Reference / rule                     |
| ------------------- | ------------- | -------- | ------------------------------------ |
| `record_id`         | `uuid`        | No       | FK → `patient_records.id`            |
| `amended_by`        | `uuid`        | No       | FK → `users.id`; Changes from bigint |
| `reason_code`       | `varchar(32)` | No       | —                                    |
| `previous_event_at` | `timestamptz` | No       | —                                    |
| `previous_status`   | `varchar(32)` | No       | —                                    |
| `amended_at`        | `timestamptz` | No       | —                                    |
| `previous_content`  | `json`        | Yes      | —                                    |

**Constraints / indexes:**

- Index: (record_id, amended_at)
- Append only: the database refuses changes and deletion

#### `clinical_record_signatures` — PatientRecords

State: in the code today. One row per signed version of a clinical record: who signed, when, and the SHA-256 of the record as signed. Rows are never changed.

| Column           | Type          | Nullable | Reference / rule                     |
| ---------------- | ------------- | -------- | ------------------------------------ |
| `id`             | `uuid`        | No       | PK                                   |
| `record_id`      | `uuid`        | No       | FK → `patient_records.id`            |
| `signed_by`      | `uuid`        | No       | FK → `users.id`                      |
| `record_version` | `int4`        | No       | Record version that was signed       |
| `content_hash`   | `char(64)`    | No       | SHA-256 of the signed record version |
| `signed_at`      | `timestamptz` | No       | —                                    |
| `created_at`     | `timestamptz` | Yes      | —                                    |

**Constraints / indexes:**

- Unique: (record_id, record_version)
- Index: (signed_by, signed_at)

#### `immunization_recommendations` — Immunizations

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Calculated from the birth date and the national schedule; a reminder, not a clinical order.

| Column            | Type          | Nullable | Reference / rule                                                        |
| ----------------- | ------------- | -------- | ----------------------------------------------------------------------- |
| `patient_id`      | `uuid`        | No       | FK → `patients.id`                                                      |
| `schedule_code`   | `varchar(32)` | No       | For example `bd_epi`                                                    |
| `vaccine_code`    | `varchar(32)` | No       | —                                                                       |
| `dose_number`     | `smallint`    | No       | —                                                                       |
| `due_on`          | `date`        | No       | —                                                                       |
| `status`          | `varchar(16)` | No       | Allowed: `due`, `overdue`, `completed`, `not_applicable`; Default `due` |
| `immunization_id` | `uuid`        | Yes      | FK → `immunizations.id`; set when given                                 |

**Constraints / indexes:**

- Unique (patient_id, schedule_code, vaccine_code, dose_number)
- Index: (patient_id, due_on)

#### `patient_alerts` — PatientRecords

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. A banner clinicians must see when they open the record (FHIR Flag).

| Column         | Type           | Nullable | Reference / rule                                |
| -------------- | -------------- | -------- | ----------------------------------------------- |
| `record_id`    | `uuid`         | No       | FK → `patient_records.id`                       |
| `category`     | `varchar(16)`  | No       | Allowed: `clinical`, `safety`, `administrative` |
| `code`         | `varchar(64)`  | No       | For example `fall_risk`, `infection_control`    |
| `display`      | `varchar(200)` | No       | —                                               |
| `severity`     | `varchar(16)`  | No       | Allowed: `info`, `warning`, `critical`          |
| `active_from`  | `timestamptz`  | No       | —                                               |
| `active_until` | `timestamptz`  | Yes      | —                                               |
| `created_by`   | `uuid`         | No       | FK → `users.id`                                 |

**Constraints / indexes:**

- Unique (record_id)

### CareDelivery

| Module            | Tables                                                                                                                   |
| ----------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Appointments      | `appointments`, `waitlist_entries`                                                                                       |
| Scheduling        | `schedules`, `schedule_slots`, `schedule_rules`, `schedule_exceptions`, `consultation_fees`                              |
| Consultations     | `consultations`                                                                                                          |
| Telehealth        | `telehealth_sessions`                                                                                                    |
| CareCoordination  | `care_coordination_cases`                                                                                                |
| CarePrograms      | `care_programs`                                                                                                          |
| CareEnrollment    | `care_enrollments`                                                                                                       |
| CareEpisodes      | `care_episodes`                                                                                                          |
| Caregivers        | `caregiver_assignments`                                                                                                  |
| CareVisits        | `care_visits`                                                                                                            |
| CareTasks         | `care_tasks`                                                                                                             |
| HomeCare          | `home_care_plans`                                                                                                        |
| Rehabilitation    | `rehabilitation_sessions`                                                                                                |
| MedicationSupport | `medication_support_tasks`                                                                                               |
| PatientEngagement | `patient_engagement_events`, `questionnaires`, `questionnaire_items`, `questionnaire_responses`, `questionnaire_answers` |
| FollowUps         | `follow_ups`                                                                                                             |
| CareEscalations   | `care_escalations`                                                                                                       |
| CareTransitions   | `care_transitions`                                                                                                       |

#### `schedules` — Scheduling

State: in the code today, changes designed.

| Column            | Type          | Nullable | Reference / rule                                                                                                                          |
| ----------------- | ------------- | -------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| `workspace_id`    | `uuid`        | No       | FK → `workspaces.id`                                                                                                                      |
| `professional_id` | `uuid`        | No       | FK → `professionals.id`                                                                                                                   |
| `facility_id`     | `uuid`        | Yes      | FK → `healthcare_facilities.id`                                                                                                           |
| `department_id`   | `uuid`        | Yes      | FK → `departments.id`                                                                                                                     |
| `visit_mode`      | `varchar(16)` | No       | Allowed: `in_person`, `video`, `home`                                                                                                     |
| `slot_minutes`    | `integer`     | No       | —                                                                                                                                         |
| `timezone`        | `varchar(64)` | No       | —                                                                                                                                         |
| `booking_mode`    | `varchar(16)` | No       | Allowed: `automatic`, `approval`                                                                                                          |
| `plan_status`     | `varchar(16)` | No       | Allowed: `draft`, `active`, `paused`, `ended`; Default `active`. Named `plan_status` so joins with `appointments.status` stay unambiguous |
| `fee_minor`       | `bigint`      | Yes      | MVP column; the fee for this chamber and visit mode; `consultation_fees` replaces it later                                                |
| `currency`        | `char(3)`     | No       | Default `BDT`                                                                                                                             |
| `starts_at`       | `timestamptz` | No       | Legacy one-off time; a placeholder on a plan row. Dropped by the reshape migration                                                        |
| `available`       | `boolean`     | No       | Legacy one-off flag; Default `true`. Dropped by the reshape migration                                                                     |
| `is_plan`         | `boolean`     | No       | Default `false`; `true` on a weekly plan row. Dropped by the reshape migration                                                            |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused                                                                                   |

**Constraints / indexes:**

- Unique (id, workspace_id, professional_id)
- Unique (professional_id, starts_at) when is_plan = false (one-off times only)
- Unique (workspace_id, professional_id, facility_id, visit_mode) when plan_status <> 'ended', empty values count as equal, added by the reshape migration
- Check: slot_minutes between 5 and 480
- Check: fee_minor is null or >= 0
- Index: (department_id), (facility_id), (professional_id, plan_status), (workspace_id)

#### `schedule_slots` — Scheduling

State: in the code today. `booked_count` changes under a row lock in the booking transaction, so the last place cannot be sold twice.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `schedule_id`     | `uuid`        | No       | FK → `schedules.id`                                     |
| `workspace_id`    | `uuid`        | No       | FK → `workspaces.id`                                    |
| `professional_id` | `uuid`        | No       | FK → `professionals.id`                                 |
| `starts_at`       | `timestamptz` | No       | —                                                       |
| `ends_at`         | `timestamptz` | No       | —                                                       |
| `capacity`        | `smallint`    | No       | —                                                       |
| `booked_count`    | `smallint`    | No       | Default `0`                                             |
| `status`          | `varchar(16)` | No       | Allowed: `open`, `blocked`, `cancelled`                 |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (id, workspace_id, professional_id)
- Must match together: (schedule_id, workspace_id, professional_id) → schedules (id, workspace_id, professional_id)
- No overlapping times (starts_at, ends_at) for the same schedule_id
- Check: ends_at > starts_at and capacity > 0 and booked_count between 0 and capacity
- Index: (professional_id), (schedule_id), (workspace_id)

#### `appointments` — Appointments

State: in the code today, changes designed. `reason` is encrypted. Visits only; buying a service or package uses `bookings`.

| Column                | Type          | Nullable | Reference / rule                                                                              |
| --------------------- | ------------- | -------- | --------------------------------------------------------------------------------------------- |
| `patient_id`          | `uuid`        | No       | FK → `patients.id`                                                                            |
| `workspace_id`        | `uuid`        | No       | FK → `workspaces.id`                                                                          |
| `professional_id`     | `uuid`        | No       | FK → `professionals.id`                                                                       |
| `slot_id`             | `uuid`        | Yes      | FK → `schedule_slots.id`                                                                      |
| `facility_id`         | `uuid`        | Yes      | FK → `healthcare_facilities.id`                                                               |
| `booked_by`           | `uuid`        | No       | FK → `users.id`                                                                               |
| `visit_mode`          | `varchar(16)` | No       | Allowed: `in_person`, `video`, `home`                                                         |
| `visit_type`          | `varchar(16)` | No       | Allowed: `first`, `follow_up`, `report_review`                                                |
| `starts_at`           | `timestamptz` | No       | —                                                                                             |
| `ends_at`             | `timestamptz` | No       | —                                                                                             |
| `status`              | `varchar(16)` | No       | Allowed: `requested`, `confirmed`, `checked_in`, `completed`, `cancelled`, `no_show`          |
| `reason`              | `text`        | Yes      | Encrypted before it is stored                                                                 |
| `cancelled_at`        | `timestamptz` | Yes      | —                                                                                             |
| `cancelled_by`        | `uuid`        | Yes      | FK → `users.id`                                                                               |
| `cancel_reason_code`  | `varchar(64)` | Yes      | —                                                                                             |
| `rescheduled_from_id` | `uuid`        | Yes      | FK → `appointments.id`                                                                        |
| `serial_number`       | `integer`     | Yes      | Chamber serial, set at booking for every appointment and shown beside the time; New column    |
| `consultation_fee_id` | `uuid`        | Yes      | FK → `consultation_fees.id`; the fee row used; New column                                     |
| `fee_minor`           | `bigint`      | Yes      | Fee shown at booking, kept even if the fee changes; New column                                |
| `currency`            | `char(3)`     | Yes      | New column                                                                                    |
| `schedule_id`         | `uuid`        | No       | FK → `schedules.id`; legacy, still filled for every booking. Dropped by the reshape migration |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused                                       |

**Constraints / indexes:**

- Unique (patient_id, slot_id) when (status in ('requested', 'confirmed', 'checked_in')) AND (slot_id IS NOT NULL)
- Unique (rescheduled_from_id) when rescheduled_from_id IS NOT NULL
- Must match together: (slot_id, workspace_id, professional_id) → schedule_slots (id, workspace_id, professional_id)
- Check: ends_at > starts_at and (status = 'cancelled') = (cancelled_at is not null)
- Index: (booked_by), (cancelled_by), (facility_id), (patient_id), (professional_id, starts_at), (slot_id), (workspace_id, starts_at)
- Unique (slot_id, serial_number)
- Index: (professional_id, starts_at)

#### `consultations` — Consultations

State: in the code today.

| Column           | Type          | Nullable | Reference / rule                                        |
| ---------------- | ------------- | -------- | ------------------------------------------------------- |
| `appointment_id` | `uuid`        | Yes      | FK → `appointments.id`                                  |
| `encounter_id`   | `uuid`        | No       | FK → `encounters.id`                                    |
| `modality`       | `varchar(16)` | No       | Allowed: `in_person`, `video`, `home`                   |
| `status`         | `varchar(16)` | No       | Allowed: `in_progress`, `completed`, `cancelled`        |
| `started_at`     | `timestamptz` | Yes      | New column                                              |
| `ended_at`       | `timestamptz` | Yes      | New column                                              |
| `follow_up_on`   | `date`        | Yes      | New column                                              |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (encounter_id)
- Unique (appointment_id) when (appointment_id IS NOT NULL) AND (status <> 'cancelled')
- Index: (appointment_id)

#### `telehealth_sessions` — Telehealth

State: designed, no migration yet. No recording in v1.0. Joining needs a short token made for one person.

| Column                           | Type          | Nullable | Reference / rule                                        |
| -------------------------------- | ------------- | -------- | ------------------------------------------------------- |
| `consultation_id`                | `uuid`        | No       | FK → `consultations.id`                                 |
| `provider_key`                   | `varchar(32)` | No       | —                                                       |
| `provider_session_ref_encrypted` | `text`        | No       | Encrypted before it is stored                           |
| `status`                         | `varchar(16)` | No       | Allowed: `scheduled`, `live`, `ended`, `failed`         |
| `starts_at`                      | `timestamptz` | Yes      | —                                                       |
| `ends_at`                        | `timestamptz` | Yes      | —                                                       |
| `recording_allowed`              | `boolean`     | No       | Default `false`                                         |
| `version`                        | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `ends_at >= starts_at`
- Check: `recording_allowed = false`
- Index: (consultation_id)

#### `care_coordination_cases` — CareCoordination

State: in the code today.

| Column           | Type          | Nullable | Reference / rule                                        |
| ---------------- | ------------- | -------- | ------------------------------------------------------- |
| `patient_id`     | `uuid`        | No       | FK → `patients.id`                                      |
| `workspace_id`   | `uuid`        | No       | FK → `workspaces.id`                                    |
| `episode_id`     | `uuid`        | Yes      | FK → `care_episodes.id`                                 |
| `coordinator_id` | `uuid`        | No       | FK → `users.id`                                         |
| `summary`        | `text`        | Yes      | —                                                       |
| `status`         | `varchar(16)` | No       | Allowed: `open`, `closed`                               |
| `closed_at`      | `timestamptz` | Yes      | —                                                       |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `(status = 'closed') = (closed_at is not null)`
- Index: (coordinator_id), (episode_id), (patient_id), (workspace_id)

#### `care_programs` — CarePrograms

State: in the code today.

| Column           | Type           | Nullable | Reference / rule                                        |
| ---------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`   | `uuid`         | No       | FK → `workspaces.id`                                    |
| `name`           | `varchar(200)` | No       | —                                                       |
| `description`    | `text`         | Yes      | —                                                       |
| `condition_code` | `varchar(64)`  | Yes      | —                                                       |
| `status`         | `varchar(16)`  | No       | Allowed: `draft`, `active`, `closed`                    |
| `version`        | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, name)

#### `care_enrollments` — CareEnrollment

State: in the code today.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `program_id`      | `uuid`        | No       | FK → `care_programs.id`                                 |
| `patient_id`      | `uuid`        | No       | FK → `patients.id`                                      |
| `enrolled_at`     | `timestamptz` | No       | —                                                       |
| `ended_at`        | `timestamptz` | Yes      | —                                                       |
| `end_reason_code` | `varchar(64)` | Yes      | —                                                       |
| `status`          | `varchar(16)` | No       | Allowed: `active`, `completed`, `withdrawn`             |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (program_id, patient_id) when status = 'active'
- Check: `(status = 'active') = (ended_at is null)`
- Index: (patient_id), (program_id)

#### `care_episodes` — CareEpisodes

State: in the code today.

| Column                 | Type           | Nullable | Reference / rule                                                  |
| ---------------------- | -------------- | -------- | ----------------------------------------------------------------- |
| `patient_id`           | `uuid`         | No       | FK → `patients.id`                                                |
| `workspace_id`         | `uuid`         | No       | FK → `workspaces.id`                                              |
| `enrollment_id`        | `uuid`         | Yes      | FK → `care_enrollments.id`                                        |
| `lead_professional_id` | `uuid`         | Yes      | FK → `professionals.id`                                           |
| `title`                | `varchar(200)` | No       | —                                                                 |
| `starts_at`            | `timestamptz`  | No       | —                                                                 |
| `ends_at`              | `timestamptz`  | Yes      | —                                                                 |
| `status`               | `varchar(16)`  | No       | Allowed: `planned`, `active`, `on_hold`, `completed`, `cancelled` |
| `version`              | `integer`      | No       | Goes up by one on every change; an old value is refused           |

**Constraints / indexes:**

- Check: `ends_at >= starts_at`
- Index: (enrollment_id), (lead_professional_id), (patient_id), (workspace_id)

#### `caregiver_assignments` — Caregivers

State: in the code today. `relationship_id` waits for patient relationships.

| Column              | Type          | Nullable | Reference / rule                                        |
| ------------------- | ------------- | -------- | ------------------------------------------------------- |
| `episode_id`        | `uuid`        | No       | FK → `care_episodes.id`                                 |
| `caregiver_user_id` | `uuid`        | No       | FK → `users.id`                                         |
| `relationship_id`   | `uuid`        | Yes      | FK → `patient_relationships.id`                         |
| `role_code`         | `varchar(64)` | No       | —                                                       |
| `starts_on`         | `date`        | No       | —                                                       |
| `ends_on`           | `date`        | Yes      | —                                                       |
| `status`            | `varchar(16)` | No       | Allowed: `active`, `ended`                              |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (episode_id, caregiver_user_id) when status = 'active'
- Index: (caregiver_user_id), (episode_id), (relationship_id)

#### `care_visits` — CareVisits

State: in the code today. `address_id` waits for patient addresses.

| Column            | Type          | Nullable | Reference / rule                                                      |
| ----------------- | ------------- | -------- | --------------------------------------------------------------------- |
| `episode_id`      | `uuid`        | No       | FK → `care_episodes.id`                                               |
| `professional_id` | `uuid`        | No       | FK → `professionals.id`                                               |
| `scheduled_at`    | `timestamptz` | No       | —                                                                     |
| `arrived_at`      | `timestamptz` | Yes      | —                                                                     |
| `finished_at`     | `timestamptz` | Yes      | —                                                                     |
| `encounter_id`    | `uuid`        | Yes      | FK → `encounters.id`                                                  |
| `address_id`      | `uuid`        | Yes      | FK → `patient_addresses.id`                                           |
| `status`          | `varchar(16)` | No       | Allowed: `planned`, `in_progress`, `completed`, `missed`, `cancelled` |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused               |

**Constraints / indexes:**

- Unique (encounter_id) when encounter_id IS NOT NULL
- Check: `finished_at >= arrived_at`
- Index: (address_id), (episode_id), (professional_id)

#### `care_tasks` — CareTasks

State: in the code today.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `episode_id`   | `uuid`         | No       | FK → `care_episodes.id`                                 |
| `assigned_to`  | `uuid`         | Yes      | FK → `users.id`                                         |
| `title`        | `varchar(200)` | No       | —                                                       |
| `details`      | `text`         | Yes      | —                                                       |
| `due_at`       | `timestamptz`  | Yes      | —                                                       |
| `completed_at` | `timestamptz`  | Yes      | —                                                       |
| `completed_by` | `uuid`         | Yes      | FK → `users.id`                                         |
| `status`       | `varchar(16)`  | No       | Allowed: `open`, `done`, `cancelled`                    |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `(status = 'done') = (completed_at is not null)`
- Index: (assigned_to, status, due_at), (completed_by), (episode_id)

#### `home_care_plans` — HomeCare

State: in the code today. `address_id` waits for patient addresses.

| Column                   | Type          | Nullable | Reference / rule                                        |
| ------------------------ | ------------- | -------- | ------------------------------------------------------- |
| `episode_id`             | `uuid`        | No       | FK → `care_episodes.id`                                 |
| `address_id`             | `uuid`        | Yes      | FK → `patient_addresses.id`                             |
| `access_notes_encrypted` | `text`        | Yes      | Encrypted before it is stored                           |
| `instructions`           | `text`        | Yes      | —                                                       |
| `status`                 | `varchar(16)` | No       | Allowed: `draft`, `active`, `ended`                     |
| `version`                | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (episode_id) when status <> 'ended'
- Index: (address_id), (episode_id)

#### `rehabilitation_sessions` — Rehabilitation

State: in the code today.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `episode_id`      | `uuid`        | No       | FK → `care_episodes.id`                                 |
| `professional_id` | `uuid`        | No       | FK → `professionals.id`                                 |
| `scheduled_at`    | `timestamptz` | No       | —                                                       |
| `session_number`  | `smallint`    | No       | —                                                       |
| `note_record_id`  | `uuid`        | Yes      | FK → `patient_records.id`                               |
| `status`          | `varchar(16)` | No       | Allowed: `planned`, `completed`, `missed`, `cancelled`  |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (episode_id, session_number)
- Index: (note_record_id), (professional_id)

#### `medication_support_tasks` — MedicationSupport

State: in the code today.

| Column                 | Type          | Nullable | Reference / rule                                        |
| ---------------------- | ------------- | -------- | ------------------------------------------------------- |
| `episode_id`           | `uuid`        | No       | FK → `care_episodes.id`                                 |
| `prescription_item_id` | `uuid`        | No       | FK → `prescription_items.id`                            |
| `due_at`               | `timestamptz` | No       | —                                                       |
| `confirmed_at`         | `timestamptz` | Yes      | —                                                       |
| `confirmed_by`         | `uuid`        | Yes      | FK → `users.id`                                         |
| `status`               | `varchar(16)` | No       | Allowed: `due`, `taken`, `missed`, `skipped`            |
| `version`              | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (prescription_item_id, due_at)
- Check: `(status = 'taken') = (confirmed_at is not null)`
- Index: (confirmed_by), (episode_id)

#### `patient_engagement_events` — PatientEngagement

State: in the code today.

| Column         | Type          | Nullable | Reference / rule                                    |
| -------------- | ------------- | -------- | --------------------------------------------------- |
| `patient_id`   | `uuid`        | No       | FK → `patients.id`                                  |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                |
| `channel`      | `varchar(16)` | No       | Allowed: `in_app`, `email`, `sms`, `phone`, `visit` |
| `event_type`   | `varchar(64)` | No       | —                                                   |
| `occurred_at`  | `timestamptz` | No       | —                                                   |
| `recorded_by`  | `uuid`        | Yes      | FK → `users.id`                                     |

**Constraints / indexes:**

- Index: (patient_id, occurred_at), (recorded_by), (workspace_id)
- Append only: the database refuses changes and deletion

#### `follow_ups` — FollowUps

State: in the code today. The visit that asked for it is linked, so every doctor can use follow-ups without a care programme.

| Column                | Type          | Nullable | Reference / rule                                             |
| --------------------- | ------------- | -------- | ------------------------------------------------------------ |
| `patient_id`          | `uuid`        | No       | FK → `patients.id`                                           |
| `workspace_id`        | `uuid`        | No       | FK → `workspaces.id`                                         |
| `episode_id`          | `uuid`        | Yes      | FK → `care_episodes.id`                                      |
| `source_encounter_id` | `uuid`        | Yes      | FK → `encounters.id`                                         |
| `appointment_id`      | `uuid`        | Yes      | FK → `appointments.id`                                       |
| `reason`              | `text`        | Yes      | —                                                            |
| `due_on`              | `date`        | No       | —                                                            |
| `reminded_at`         | `timestamptz` | Yes      | —                                                            |
| `status`              | `varchar(16)` | No       | Allowed: `due`, `booked`, `completed`, `missed`, `cancelled` |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused      |

**Constraints / indexes:**

- Index: (appointment_id), (episode_id), (patient_id), (source_encounter_id), (workspace_id, status, due_on)

#### `care_escalations` — CareEscalations

State: in the code today.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `episode_id`      | `uuid`        | No       | FK → `care_episodes.id`                                 |
| `reason_code`     | `varchar(64)` | No       | —                                                       |
| `severity`        | `varchar(16)` | No       | Allowed: `low`, `medium`, `high`                        |
| `raised_by`       | `uuid`        | Yes      | FK → `users.id`                                         |
| `assigned_to`     | `uuid`        | Yes      | FK → `users.id`                                         |
| `raised_at`       | `timestamptz` | No       | —                                                       |
| `acknowledged_at` | `timestamptz` | Yes      | —                                                       |
| `resolved_at`     | `timestamptz` | Yes      | —                                                       |
| `status`          | `varchar(16)` | No       | Allowed: `open`, `acknowledged`, `resolved`             |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `(status = 'resolved') = (resolved_at is not null)`
- Index: (assigned_to), (episode_id), (raised_by)

#### `care_transitions` — CareTransitions

State: in the code today. `handover_document_id` waits for the document tables.

| Column                 | Type          | Nullable | Reference / rule                                                       |
| ---------------------- | ------------- | -------- | ---------------------------------------------------------------------- |
| `episode_id`           | `uuid`        | No       | FK → `care_episodes.id`                                                |
| `from_workspace_id`    | `uuid`        | No       | FK → `workspaces.id`                                                   |
| `to_workspace_id`      | `uuid`        | No       | FK → `workspaces.id`                                                   |
| `handover_document_id` | `uuid`        | Yes      | FK → `documents.id`                                                    |
| `requested_by`         | `uuid`        | No       | FK → `users.id`                                                        |
| `answered_by`          | `uuid`        | Yes      | FK → `users.id`                                                        |
| `answered_at`          | `timestamptz` | Yes      | —                                                                      |
| `status`               | `varchar(16)` | No       | Allowed: `requested`, `accepted`, `declined`, `completed`, `cancelled` |
| `version`              | `integer`     | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Check: `from_workspace_id <> to_workspace_id`
- Index: (answered_by), (episode_id), (from_workspace_id), (handover_document_id), (requested_by), (to_workspace_id)

#### `schedule_rules` — Scheduling

State: in the code today. The doctor's normal week. Slots are made from these rows for the coming weeks.

| Column        | Type       | Nullable | Reference / rule                                        |
| ------------- | ---------- | -------- | ------------------------------------------------------- |
| `schedule_id` | `uuid`     | No       | FK → `schedules.id`                                     |
| `weekday`     | `smallint` | No       | —                                                       |
| `starts_at`   | `time`     | No       | —                                                       |
| `ends_at`     | `time`     | No       | —                                                       |
| `capacity`    | `smallint` | No       | —                                                       |
| `valid_from`  | `date`     | No       | —                                                       |
| `valid_until` | `date`     | Yes      | —                                                       |
| `version`     | `integer`  | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: weekday between 0 and 6 and ends_at > starts_at and capacity > 0
- Check: valid_until >= valid_from
- Index: (schedule_id)

#### `schedule_exceptions` — Scheduling

State: in the code today.

| Column           | Type          | Nullable | Reference / rule                |
| ---------------- | ------------- | -------- | ------------------------------- |
| `schedule_id`    | `uuid`        | No       | FK → `schedules.id`             |
| `starts_at`      | `timestamptz` | No       | —                               |
| `ends_at`        | `timestamptz` | No       | —                               |
| `exception_type` | `varchar(16)` | No       | Allowed: `closed`, `extra_time` |
| `reason_code`    | `varchar(64)` | Yes      | —                               |
| `created_by`     | `uuid`        | No       | FK → `users.id`                 |

**Constraints / indexes:**

- Check: ends_at > starts_at
- Index: (created_by), (schedule_id)

#### `consultation_fees` — Scheduling

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. A doctor's fee for each chamber, visit mode and visit type. Append only: a change adds a row with a new `effective_from`.

| Column                 | Type          | Nullable | Reference / rule                                                            |
| ---------------------- | ------------- | -------- | --------------------------------------------------------------------------- |
| `schedule_id`          | `uuid`        | No       | FK → `schedules.id`                                                         |
| `visit_type`           | `varchar(16)` | No       | Allowed: `first`, `follow_up`, `report_review`                              |
| `amount_minor`         | `bigint`      | No       | Smallest money unit (poisha); not below 0                                   |
| `currency`             | `char(3)`     | No       | Default `BDT`                                                               |
| `follow_up_valid_days` | `smallint`    | Yes      | A follow-up within this many days of the first visit uses the follow-up fee |
| `effective_from`       | `timestamptz` | No       | —                                                                           |
| `effective_until`      | `timestamptz` | Yes      | —                                                                           |
| `created_by`           | `uuid`        | No       | FK → `users.id`                                                             |

**Constraints / indexes:**

- Exclusion: no overlapping (schedule_id, visit_type) periods
- Index: (schedule_id, visit_type, effective_from)

#### `waitlist_entries` — Appointments

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. When a slot is freed, the first waiting patient gets an offer that expires.

| Column             | Type          | Nullable | Reference / rule                                                                   |
| ------------------ | ------------- | -------- | ---------------------------------------------------------------------------------- |
| `patient_id`       | `uuid`        | No       | FK → `patients.id`                                                                 |
| `workspace_id`     | `uuid`        | No       | FK → `workspaces.id`                                                               |
| `professional_id`  | `uuid`        | No       | FK → `professionals.id`                                                            |
| `schedule_id`      | `uuid`        | Yes      | FK → `schedules.id`                                                                |
| `earliest_on`      | `date`        | No       | —                                                                                  |
| `latest_on`        | `date`        | No       | —                                                                                  |
| `visit_mode`       | `varchar(16)` | No       | Allowed: `in_person`, `video`, `home`                                              |
| `status`           | `varchar(16)` | No       | Allowed: `waiting`, `offered`, `booked`, `expired`, `cancelled`; Default `waiting` |
| `offered_slot_id`  | `uuid`        | Yes      | FK → `schedule_slots.id`                                                           |
| `offer_expires_at` | `timestamptz` | Yes      | —                                                                                  |
| `version`          | `integer`     | No       | Goes up by one on every change; an old value is refused                            |

**Constraints / indexes:**

- Check: latest_on >= earliest_on
- Index: (professional_id, status, earliest_on), (patient_id, status)

#### `questionnaires` — PatientEngagement

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Pre-visit intake, screening (for example PHQ-9), outcome and satisfaction forms. An active release is never edited; a change makes a new release.

| Column         | Type           | Nullable | Reference / rule                                                       |
| -------------- | -------------- | -------- | ---------------------------------------------------------------------- |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`; empty = a platform form                          |
| `code`         | `varchar(64)`  | No       | —                                                                      |
| `title`        | `varchar(200)` | No       | —                                                                      |
| `purpose`      | `varchar(16)`  | No       | Allowed: `intake`, `screening`, `outcome`, `satisfaction`, `follow_up` |
| `language`     | `varchar(16)`  | No       | Allowed: `en`, `bn`; Default `en`                                      |
| `release`      | `varchar(32)`  | No       | Form version shown to people                                           |
| `status`       | `varchar(16)`  | No       | Allowed: `draft`, `active`, `retired`; Default `draft`                 |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Unique (workspace_id, code, release)

#### `questionnaire_items` — PatientEngagement

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column             | Type           | Nullable | Reference / rule                                                       |
| ------------------ | -------------- | -------- | ---------------------------------------------------------------------- |
| `questionnaire_id` | `uuid`         | No       | FK → `questionnaires.id`                                               |
| `link_id`          | `varchar(64)`  | No       | Stable key of the question                                             |
| `position`         | `smallint`     | No       | —                                                                      |
| `text`             | `varchar(500)` | No       | —                                                                      |
| `answer_type`      | `varchar(16)`  | No       | Allowed: `text`, `number`, `boolean`, `choice`, `multi_choice`, `date` |
| `options`          | `jsonb`        | Yes      | Choice list and limits; parameters only                                |
| `required`         | `boolean`      | No       | Default `false`                                                        |
| `unit_code`        | `varchar(32)`  | Yes      | —                                                                      |

**Constraints / indexes:**

- Unique (questionnaire_id, link_id)
- Unique (questionnaire_id, position)

#### `questionnaire_responses` — PatientEngagement

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Health information: read only with consent, like the record.

| Column             | Type            | Nullable | Reference / rule                                                      |
| ------------------ | --------------- | -------- | --------------------------------------------------------------------- |
| `questionnaire_id` | `uuid`          | No       | FK → `questionnaires.id`                                              |
| `patient_id`       | `uuid`          | No       | FK → `patients.id`                                                    |
| `workspace_id`     | `uuid`          | No       | FK → `workspaces.id`                                                  |
| `appointment_id`   | `uuid`          | Yes      | FK → `appointments.id`                                                |
| `booking_id`       | `uuid`          | Yes      | FK → `bookings.id`                                                    |
| `encounter_id`     | `uuid`          | Yes      | FK → `encounters.id`                                                  |
| `submitted_by`     | `uuid`          | No       | FK → `users.id`; the patient or a delegate                            |
| `status`           | `varchar(16)`   | No       | Allowed: `in_progress`, `completed`, `amended`; Default `in_progress` |
| `submitted_at`     | `timestamptz`   | Yes      | —                                                                     |
| `score`            | `numeric(18,6)` | Yes      | For scored forms                                                      |
| `version`          | `integer`       | No       | Goes up by one on every change; an old value is refused               |

**Constraints / indexes:**

- Index: (patient_id, submitted_at), (appointment_id), (questionnaire_id, status)

#### `questionnaire_answers` — PatientEngagement

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column                 | Type            | Nullable | Reference / rule                     |
| ---------------------- | --------------- | -------- | ------------------------------------ |
| `response_id`          | `uuid`          | No       | FK → `questionnaire_responses.id`    |
| `item_id`              | `uuid`          | No       | FK → `questionnaire_items.id`        |
| `value_text_encrypted` | `text`          | Yes      | —                                    |
| `value_numeric`        | `numeric(18,6)` | Yes      | —                                    |
| `value_boolean`        | `boolean`       | Yes      | —                                    |
| `value_date`           | `date`          | Yes      | —                                    |
| `value_codes`          | `varchar(500)`  | Yes      | Chosen option codes, comma separated |

**Constraints / indexes:**

- Unique (response_id, item_id)
- Check: at least one value is set

### Diagnostics

| Module               | Tables                                                                       |
| -------------------- | ---------------------------------------------------------------------------- |
| TestCatalog          | `test_catalog`, `test_offerings`, `test_components`, `test_reference_ranges` |
| DiagnosticOrders     | `diagnostic_orders`, `diagnostic_order_items`                                |
| Laboratory           | `laboratory_work_items`                                                      |
| Imaging              | `imaging_studies`                                                            |
| SpecimenManagement   | `specimens`                                                                  |
| DiagnosticProcessing | `diagnostic_processing_events`                                               |
| DiagnosticResults    | `diagnostic_reports`, `diagnostic_result_items`, `result_acknowledgements`   |
| DiagnosticReports    | Reads other tables; stores nothing of its own                                |
| DiagnosticQuality    | `diagnostic_quality_reviews`                                                 |

#### `test_catalog` — TestCatalog

State: in the code today, changes designed. The shared test list. `loinc_code` is used for exchange.

| Column             | Type           | Nullable | Reference / rule                                        |
| ------------------ | -------------- | -------- | ------------------------------------------------------- |
| `code`             | `varchar(32)`  | No       | —                                                       |
| `name`             | `varchar(150)` | No       | —                                                       |
| `slug`             | `varchar(150)` | No       | —                                                       |
| `status`           | `varchar(32)`  | No       | Allowed: `active`, `inactive`; Default `active`         |
| `specimen_type`    | `varchar(100)` | Yes      | —                                                       |
| `loinc_code`       | `varchar(32)`  | Yes      | New column                                              |
| `is_imaging`       | `boolean`      | No       | Default `false`; New column                             |
| `preparation_text` | `text`         | Yes      | General preparation, for example fasting; New column    |
| `version`          | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (code)
- Unique (slug)
- Index: trigram on name

#### `diagnostic_orders` — DiagnosticOrders

State: in the code today in an older form. Today the table has `workspace_id`, `professional_id`, `patient_id`, `test_name`, `result_id`, `performing_workspace_id`, `priority`, `clinical_reason`, `version` and the status `ordered`, `reported` or `cancelled`; the other columns are designed.

| Column                    | Type          | Nullable | Reference / rule                                                          |
| ------------------------- | ------------- | -------- | ------------------------------------------------------------------------- |
| `record_id`               | `uuid`        | No       | FK → `patient_records.id`                                                 |
| `encounter_id`            | `uuid`        | Yes      | FK → `encounters.id`                                                      |
| `requested_by`            | `uuid`        | Yes      | FK → `professionals.id`                                                   |
| `order_number`            | `varchar(32)` | No       | —                                                                         |
| `priority`                | `varchar(16)` | No       | Allowed: `routine`, `urgent`, `stat`                                      |
| `clinical_reason`         | `text`        | Yes      | —                                                                         |
| `status`                  | `varchar(16)` | No       | Allowed: `requested`, `accepted`, `in_progress`, `completed`, `cancelled` |
| `performing_workspace_id` | `uuid`        | Yes      | FK → `workspaces.id`                                                      |
| `ordered_at`              | `timestamptz` | No       | —                                                                         |
| `version`                 | `integer`     | No       | Goes up by one on every change; an old value is refused                   |

**Constraints / indexes:**

- Unique (order_number)
- Unique (record_id)
- Index: (encounter_id), (performing_workspace_id, status), (requested_by)

#### `diagnostic_order_items` — DiagnosticOrders

State: in the code today. Never changes after the order is placed. The progress of a test is in the sample, laboratory and imaging tables. The same test may be ordered twice. `test_offering_id` waits for test offerings.

| Column     | Type       | Nullable | Reference / rule            |
| ---------- | ---------- | -------- | --------------------------- |
| `order_id` | `uuid`     | No       | FK → `diagnostic_orders.id` |
| `position` | `smallint` | No       | —                           |
| `test_id`  | `uuid`     | No       | FK → `test_catalog.id`      |

**Constraints / indexes:**

- Unique (order_id, "position")
- Check: position > 0
- Index: (test_id)

#### `diagnostic_reports` — DiagnosticResults

State: in the code today, changes designed. A final report does not change; a correction adds a revision.

| Column          | Type           | Nullable | Reference / rule                                            |
| --------------- | -------------- | -------- | ----------------------------------------------------------- |
| `record_id`     | `uuid`         | No       | FK → `patient_records.id`                                   |
| `title`         | `varchar(255)` | No       | —                                                           |
| `conclusion`    | `text`         | Yes      | —                                                           |
| `report_status` | `varchar(32)`  | No       | Allowed: `preliminary`, `final`                             |
| `issued_at`     | `timestamptz`  | Yes      | —                                                           |
| `order_id`      | `uuid`         | Yes      | FK → `diagnostic_orders.id`; New column                     |
| `revision_note` | `text`         | Yes      | New column                                                  |
| `performed_by`  | `uuid`         | Yes      | FK → `users.id`; New column                                 |
| `verified_by`   | `uuid`         | Yes      | FK → `users.id`; the pathologist or radiologist; New column |
| `verified_at`   | `timestamptz`  | Yes      | New column                                                  |
| `document_id`   | `uuid`         | Yes      | FK → `documents.id`; the signed PDF; New column             |

**Constraints / indexes:**

- Unique (record_id)
- Index: (order_id)
- Check: report_status <> 'final' or verified_at is not null

#### `diagnostic_result_items` — DiagnosticResults

State: in the code today, changes designed. Links a report to its observations.

| Column           | Type   | Nullable | Reference / rule                             |
| ---------------- | ------ | -------- | -------------------------------------------- |
| `report_id`      | `uuid` | No       | FK → `diagnostic_reports.id`                 |
| `observation_id` | `uuid` | No       | FK → `observations.id`                       |
| `order_item_id`  | `uuid` | Yes      | FK → `diagnostic_order_items.id`; New column |

**Constraints / indexes:**

- Unique (report_id, observation_id)
- Index: (observation_id), (order_item_id)

#### `test_offerings` — TestCatalog

State: designed, no migration yet.

| Column               | Type          | Nullable | Reference / rule                                        |
| -------------------- | ------------- | -------- | ------------------------------------------------------- |
| `test_id`            | `uuid`        | No       | FK → `test_catalog.id`                                  |
| `workspace_id`       | `uuid`        | No       | FK → `workspaces.id`                                    |
| `facility_id`        | `uuid`        | Yes      | FK → `healthcare_facilities.id`                         |
| `turnaround_hours`   | `smallint`    | Yes      | —                                                       |
| `preparation_text`   | `text`        | Yes      | —                                                       |
| `home_collection`    | `boolean`     | No       | Default `false`                                         |
| `publication_status` | `varchar(16)` | No       | Allowed: `draft`, `published`, `suspended`              |
| `version`            | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, test_id, facility_id), empty values count as equal
- Index: (facility_id), (test_id)

#### `laboratory_work_items` — Laboratory

State: in the code today.

| Column          | Type          | Nullable | Reference / rule                                                     |
| --------------- | ------------- | -------- | -------------------------------------------------------------------- |
| `order_item_id` | `uuid`        | No       | FK → `diagnostic_order_items.id`                                     |
| `workspace_id`  | `uuid`        | No       | FK → `workspaces.id`                                                 |
| `specimen_id`   | `uuid`        | Yes      | FK → `specimens.id`                                                  |
| `assigned_to`   | `uuid`        | Yes      | FK → `users.id`                                                      |
| `bench`         | `varchar(64)` | Yes      | —                                                                    |
| `status`        | `varchar(16)` | No       | Allowed: `queued`, `running`, `awaiting_review`, `done`, `cancelled` |
| `started_at`    | `timestamptz` | Yes      | —                                                                    |
| `finished_at`   | `timestamptz` | Yes      | —                                                                    |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused              |

**Constraints / indexes:**

- Unique (order_item_id) when status in ('queued','running','awaiting_review')
- Check: (status = 'done') = (finished_at is not null)
- Index: (assigned_to), (order_item_id), (specimen_id), (workspace_id, status)

#### `imaging_studies` — Imaging

State: in the code today. Keeps the number of the study. It is not a DICOM server, and a link to its files waits for the document tables.

| Column          | Type           | Nullable | Reference / rule                                           |
| --------------- | -------------- | -------- | ---------------------------------------------------------- |
| `order_item_id` | `uuid`         | No       | FK → `diagnostic_order_items.id`                           |
| `study_uid`     | `varchar(64)`  | No       | —                                                          |
| `modality`      | `varchar(16)`  | No       | —                                                          |
| `body_site`     | `varchar(120)` | Yes      | —                                                          |
| `performed_at`  | `timestamptz`  | Yes      | —                                                          |
| `status`        | `varchar(16)`  | No       | Allowed: `scheduled`, `available`, `reported`, `cancelled` |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused    |

**Constraints / indexes:**

- Unique (study_uid)
- Check: status not in ('available','reported') or performed_at is not null
- Index: (order_item_id)

#### `specimens` — SpecimenManagement

State: in the code today.

| Column                 | Type           | Nullable | Reference / rule                                                      |
| ---------------------- | -------------- | -------- | --------------------------------------------------------------------- |
| `order_item_id`        | `uuid`         | No       | FK → `diagnostic_order_items.id`                                      |
| `workspace_id`         | `uuid`         | No       | FK → `workspaces.id`                                                  |
| `accession_number`     | `varchar(64)`  | No       | —                                                                     |
| `specimen_type`        | `varchar(100)` | No       | —                                                                     |
| `collected_at`         | `timestamptz`  | Yes      | —                                                                     |
| `collected_by`         | `uuid`         | Yes      | FK → `users.id`                                                       |
| `received_at`          | `timestamptz`  | Yes      | —                                                                     |
| `rejected_reason_code` | `varchar(64)`  | Yes      | —                                                                     |
| `status`               | `varchar(16)`  | No       | Allowed: `expected`, `collected`, `received`, `rejected`, `discarded` |
| `version`              | `integer`      | No       | Goes up by one on every change; an old value is refused               |

**Constraints / indexes:**

- Unique (workspace_id, accession_number)
- Check: received_at >= collected_at
- Check: status <> 'rejected' or rejected_reason_code is not null
- Index: (collected_by), (order_item_id)

#### `diagnostic_processing_events` — DiagnosticProcessing

State: in the code today.

| Column          | Type          | Nullable | Reference / rule                           |
| --------------- | ------------- | -------- | ------------------------------------------ |
| `order_item_id` | `uuid`        | No       | FK → `diagnostic_order_items.id`           |
| `actor_id`      | `uuid`        | Yes      | FK → `users.id`                            |
| `step`          | `varchar(64)` | No       | —                                          |
| `outcome`       | `varchar(16)` | No       | Allowed: `passed`, `failed`, `information` |
| `note`          | `text`        | Yes      | —                                          |
| `occurred_at`   | `timestamptz` | No       | —                                          |

**Constraints / indexes:**

- Index: (actor_id), (order_item_id)
- Append only: the database refuses changes and deletion

#### `diagnostic_quality_reviews` — DiagnosticQuality

State: in the code today.

| Column        | Type          | Nullable | Reference / rule                |
| ------------- | ------------- | -------- | ------------------------------- |
| `report_id`   | `uuid`        | No       | FK → `diagnostic_reports.id`    |
| `reviewer_id` | `uuid`        | No       | FK → `users.id`                 |
| `outcome`     | `varchar(16)` | No       | Allowed: `approved`, `returned` |
| `comment`     | `text`        | Yes      | —                               |
| `reviewed_at` | `timestamptz` | No       | —                               |

**Constraints / indexes:**

- Index: (report_id, reviewed_at), (reviewer_id)

#### `result_acknowledgements` — DiagnosticResults

State: designed, no migration yet. A critical result stays open until a clinician confirms it. The limits need clinical approval.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `report_id`       | `uuid`        | No       | FK → `diagnostic_reports.id`                            |
| `observation_id`  | `uuid`        | Yes      | FK → `observations.id`                                  |
| `severity`        | `varchar(16)` | No       | Allowed: `abnormal`, `critical`                         |
| `notified_at`     | `timestamptz` | No       | —                                                       |
| `due_at`          | `timestamptz` | No       | —                                                       |
| `acknowledged_by` | `uuid`        | Yes      | FK → `users.id`                                         |
| `acknowledged_at` | `timestamptz` | Yes      | —                                                       |
| `action_taken`    | `text`        | Yes      | —                                                       |
| `escalated_at`    | `timestamptz` | Yes      | —                                                       |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (report_id, observation_id), empty values count as equal
- Check: `(acknowledged_at is null) = (acknowledged_by is null)`
- Index: (acknowledged_by), (due_at) when acknowledged_at IS NULL, (observation_id)

#### `test_components` — TestCatalog

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. The parts of a panel, for example the rows of a CBC report.

| Column        | Type           | Nullable | Reference / rule                                        |
| ------------- | -------------- | -------- | ------------------------------------------------------- |
| `test_id`     | `uuid`         | No       | FK → `test_catalog.id`                                  |
| `code_system` | `varchar(32)`  | No       | For example `loinc`                                     |
| `code`        | `varchar(32)`  | No       | —                                                       |
| `display`     | `varchar(200)` | No       | For example `Haemoglobin`                               |
| `unit_code`   | `varchar(32)`  | Yes      | —                                                       |
| `value_kind`  | `varchar(16)`  | No       | Allowed: `numeric`, `text`, `coded`                     |
| `position`    | `smallint`     | No       | —                                                       |
| `version`     | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (test_id, code_system, code)
- Unique (test_id, position)

#### `test_reference_ranges` — TestCatalog

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Normal ranges by sex and age. A result copies the range it used, so later edits never change old reports.

| Column         | Type            | Nullable | Reference / rule                                             |
| -------------- | --------------- | -------- | ------------------------------------------------------------ |
| `component_id` | `uuid`          | No       | FK → `test_components.id`                                    |
| `sex`          | `varchar(16)`   | No       | Allowed: `any`, `female`, `male`; Default `any`              |
| `age_min_days` | `integer`       | Yes      | —                                                            |
| `age_max_days` | `integer`       | Yes      | —                                                            |
| `low`          | `numeric(18,6)` | Yes      | —                                                            |
| `high`         | `numeric(18,6)` | Yes      | —                                                            |
| `text_range`   | `varchar(120)`  | Yes      | For non-numeric results                                      |
| `workspace_id` | `uuid`          | Yes      | FK → `workspaces.id`; empty = default; a lab may set its own |

**Constraints / indexes:**

- Index: (component_id, sex)
- Check: low is not null or high is not null or text_range is not null

### MedicationManagement

| Module                   | Tables                                                                                         |
| ------------------------ | ---------------------------------------------------------------------------------------------- |
| MedicationCatalog        | `medication_catalog`                                                                           |
| Prescriptions            | `prescriptions`, `prescription_items`, `prescription_templates`, `prescription_template_items` |
| MedicationDispensing     | `medication_dispenses`                                                                         |
| MedicationAdministration | `medication_administrations`                                                                   |
| MedicationReconciliation | `medication_reconciliations`, `medication_reconciliation_items`, `medication_statements`       |
| MedicationSafety         | `medication_safety_reviews`                                                                    |
| Refills                  | `refill_requests`                                                                              |

#### `prescriptions` — Prescriptions

State: in the code today in a shorter form, changes designed. A nullable `encounter_id` links a prescription to a completed encounter for the same patient and workspace. Creation immediately records a non-cancelled prescription; there is no separate issued state or electronic signature. Today the table has `record_id`, `encounter_id`, the two texts `medication` and `instructions`, `cancelled` and `valid_until`; the other columns are designed.

| Column                | Type          | Nullable | Reference / rule                                        |
| --------------------- | ------------- | -------- | ------------------------------------------------------- |
| `record_id`           | `uuid`        | No       | FK → `patient_records.id`                               |
| `encounter_id`        | `uuid`        | Yes      | FK → `encounters.id`                                    |
| `prescriber_id`       | `uuid`        | No       | FK → `professionals.id`                                 |
| `prescription_number` | `varchar(32)` | No       | —                                                       |
| `status`              | `varchar(16)` | No       | Allowed: `draft`, `issued`, `cancelled`, `completed`    |
| `issued_at`           | `timestamptz` | Yes      | —                                                       |
| `valid_until`         | `date`        | Yes      | —                                                       |
| `cancelled_at`        | `timestamptz` | Yes      | —                                                       |
| `cancel_reason_code`  | `varchar(64)` | Yes      | —                                                       |
| `replaces_id`         | `uuid`        | Yes      | FK → `prescriptions.id`                                 |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (prescription_number)
- Unique (record_id)
- Unique (replaces_id) when replaces_id IS NOT NULL
- Check: `status = 'draft' or issued_at is not null`
- Check: `(status = 'cancelled') = (cancelled_at is not null)`
- Index: (encounter_id), (prescriber_id)
- Starts as a draft; after issue only its status fields may change

#### `prescription_items` — Prescriptions

State: in the code today. `medication_name` keeps what the doctor wrote, even if the catalogue changes later. Lines change only by a correction, and only while nothing has used them. A short prescription has no lines.

| Column                 | Type            | Nullable | Reference / rule             |
| ---------------------- | --------------- | -------- | ---------------------------- |
| `prescription_id`      | `uuid`          | No       | FK → `prescriptions.id`      |
| `position`             | `smallint`      | No       | —                            |
| `medication_id`        | `uuid`          | Yes      | FK → `medication_catalog.id` |
| `medication_name`      | `varchar(255)`  | No       | —                            |
| `dose_quantity`        | `numeric(18,6)` | Yes      | —                            |
| `dose_unit`            | `varchar(32)`   | Yes      | —                            |
| `dose_text`            | `varchar(255)`  | No       | —                            |
| `route_code`           | `varchar(32)`   | Yes      | —                            |
| `frequency_text`       | `varchar(255)`  | No       | —                            |
| `as_needed`            | `boolean`       | No       | Default `false`              |
| `duration_days`        | `smallint`      | Yes      | —                            |
| `quantity`             | `numeric(18,6)` | Yes      | —                            |
| `quantity_unit`        | `varchar(32)`   | Yes      | Set when quantity is set     |
| `refills_allowed`      | `smallint`      | No       | Default `0`                  |
| `substitution_allowed` | `boolean`       | No       | Default `false`              |
| `instructions`         | `text`          | Yes      | —                            |

**Constraints / indexes:**

- Unique (prescription_id, "position")
- Check: `position > 0 and refills_allowed >= 0`
- Check: `quantity > 0 and dose_quantity > 0 and duration_days > 0`
- Index: (medication_id)
- Lines change only while the parent is a draft

#### `medication_catalog` — MedicationCatalog

State: in the code today. Imported from the DGDA list. `release` shows which import it came from.

| Column                  | Type           | Nullable | Reference / rule                                        |
| ----------------------- | -------------- | -------- | ------------------------------------------------------- |
| `code_system`           | `varchar(32)`  | No       | —                                                       |
| `code`                  | `varchar(64)`  | No       | —                                                       |
| `generic_name`          | `varchar(255)` | No       | —                                                       |
| `brand_name`            | `varchar(255)` | Yes      | —                                                       |
| `strength`              | `varchar(120)` | Yes      | —                                                       |
| `form`                  | `varchar(120)` | Yes      | —                                                       |
| `route_code`            | `varchar(32)`  | Yes      | —                                                       |
| `manufacturer`          | `varchar(200)` | Yes      | —                                                       |
| `prescription_required` | `boolean`      | No       | Default `false`                                         |
| `is_antibiotic`         | `boolean`      | No       | Default `false`                                         |
| `is_controlled`         | `boolean`      | No       | Default `false`                                         |
| `release`               | `varchar(32)`  | No       | —                                                       |
| `status`                | `varchar(16)`  | No       | Allowed: `active`, `retired`                            |
| `version`               | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (code_system, code)
- Index: (generic_name)

#### `medication_dispenses` — MedicationDispensing

State: in the code today. The item is empty only for medicine sold without a prescription, which the service refuses for antibiotics and controlled medicine. The total given may not pass what was prescribed. `stock_movement_id` and `batch_id` are empty when the medicine was not taken from stock.

| Column                 | Type            | Nullable | Reference / rule                                        |
| ---------------------- | --------------- | -------- | ------------------------------------------------------- |
| `prescription_item_id` | `uuid`          | Yes      | FK → `prescription_items.id`                            |
| `patient_id`           | `uuid`          | No       | FK → `patients.id`                                      |
| `workspace_id`         | `uuid`          | No       | FK → `workspaces.id`                                    |
| `dispensed_by`         | `uuid`          | No       | FK → `users.id`                                         |
| `medication_id`        | `uuid`          | No       | FK → `medication_catalog.id`                            |
| `stock_movement_id`    | `uuid`          | Yes      | FK → `stock_movements.id`                               |
| `batch_id`             | `uuid`          | Yes      | FK → `product_batches.id`                               |
| `quantity`             | `numeric(18,6)` | No       | —                                                       |
| `unit`                 | `varchar(32)`   | No       | —                                                       |
| `dispensed_at`         | `timestamptz`   | No       | —                                                       |
| `status`               | `varchar(16)`   | No       | Allowed: `completed`, `returned`, `entered_in_error`    |
| `idempotency_key`      | `varchar(128)`  | No       | —                                                       |
| `version`              | `integer`       | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, idempotency_key)
- Check: quantity > 0
- Index: (batch_id), (dispensed_by), (medication_id), (patient_id), (prescription_item_id), (stock_movement_id)

#### `medication_administrations` — MedicationAdministration

State: in the code today. `stay_id` waits for inpatient stays.

| Column                 | Type           | Nullable | Reference / rule                                                       |
| ---------------------- | -------------- | -------- | ---------------------------------------------------------------------- |
| `prescription_item_id` | `uuid`         | No       | FK → `prescription_items.id`                                           |
| `stay_id`              | `uuid`         | Yes      | FK → `inpatient_stays.id`                                              |
| `administered_by`      | `uuid`         | No       | FK → `users.id`                                                        |
| `scheduled_at`         | `timestamptz`  | Yes      | —                                                                      |
| `administered_at`      | `timestamptz`  | Yes      | —                                                                      |
| `dose_text`            | `varchar(255)` | No       | —                                                                      |
| `status`               | `varchar(16)`  | No       | Allowed: `scheduled`, `given`, `missed`, `refused`, `entered_in_error` |
| `reason_code`          | `varchar(64)`  | Yes      | —                                                                      |
| `version`              | `integer`      | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Check: `(status = 'given') = (administered_at is not null) or status = 'entered_in_error'`
- Index: (administered_by), (prescription_item_id), (stay_id, scheduled_at)

#### `medication_reconciliations` — MedicationReconciliation

State: in the code today. The version is the one of the record.

| Column          | Type          | Nullable | Reference / rule                                        |
| --------------- | ------------- | -------- | ------------------------------------------------------- |
| `record_id`     | `uuid`        | No       | FK → `patient_records.id`                               |
| `encounter_id`  | `uuid`        | Yes      | FK → `encounters.id`                                    |
| `reviewer_id`   | `uuid`        | No       | FK → `professionals.id`                                 |
| `point`         | `varchar(16)` | No       | Allowed: `admission`, `transfer`, `discharge`, `visit`  |
| `reconciled_at` | `timestamptz` | Yes      | —                                                       |
| `status`        | `varchar(16)` | No       | Allowed: `draft`, `completed`                           |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (record_id)
- Check: `(status = 'completed') = (reconciled_at is not null)`
- Index: (encounter_id), (reviewer_id)

#### `medication_safety_reviews` — MedicationSafety

State: in the code today.

| Column                 | Type          | Nullable | Reference / rule                                        |
| ---------------------- | ------------- | -------- | ------------------------------------------------------- |
| `prescription_id`      | `uuid`        | No       | FK → `prescriptions.id`                                 |
| `prescription_item_id` | `uuid`        | Yes      | FK → `prescription_items.id`                            |
| `alert_code`           | `varchar(64)` | No       | —                                                       |
| `severity`             | `varchar(16)` | No       | Allowed: `information`, `warning`, `serious`            |
| `status`               | `varchar(16)` | No       | Allowed: `open`, `accepted`, `overridden`               |
| `reviewer_id`          | `uuid`        | Yes      | FK → `users.id`                                         |
| `reviewed_at`          | `timestamptz` | Yes      | —                                                       |
| `override_reason`      | `text`        | Yes      | —                                                       |
| `version`              | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `status <> 'overridden' or override_reason is not null`
- Check: `(status = 'open') = (reviewed_at is null)`
- Index: (prescription_id), (prescription_item_id), (reviewer_id)

#### `refill_requests` — Refills

State: in the code today.

| Column                  | Type          | Nullable | Reference / rule                                                       |
| ----------------------- | ------------- | -------- | ---------------------------------------------------------------------- |
| `prescription_item_id`  | `uuid`        | No       | FK → `prescription_items.id`                                           |
| `requested_by`          | `uuid`        | No       | FK → `users.id`                                                        |
| `pharmacy_workspace_id` | `uuid`        | Yes      | FK → `workspaces.id`                                                   |
| `status`                | `varchar(16)` | No       | Allowed: `requested`, `approved`, `declined`, `dispensed`, `cancelled` |
| `requested_at`          | `timestamptz` | No       | —                                                                      |
| `answered_by`           | `uuid`        | Yes      | FK → `users.id`                                                        |
| `answered_at`           | `timestamptz` | Yes      | —                                                                      |
| `reason_code`           | `varchar(64)` | Yes      | —                                                                      |
| `version`               | `integer`     | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Unique (prescription_item_id) when status = 'requested'
- Index: (answered_by), (pharmacy_workspace_id), (prescription_item_id), (requested_by)

#### `medication_reconciliation_items` — MedicationReconciliation

State: in the code today.

| Column                 | Type           | Nullable | Reference / rule                            |
| ---------------------- | -------------- | -------- | ------------------------------------------- |
| `reconciliation_id`    | `uuid`         | No       | FK → `medication_reconciliations.id`        |
| `prescription_item_id` | `uuid`         | Yes      | FK → `prescription_items.id`                |
| `medication_name`      | `varchar(255)` | No       | —                                           |
| `dose_text`            | `varchar(255)` | Yes      | —                                           |
| `source`               | `varchar(16)`  | No       | Allowed: `prescription`, `patient`, `other` |
| `decision`             | `varchar(16)`  | No       | Allowed: `continue`, `change`, `stop`       |
| `reason`               | `text`         | Yes      | —                                           |

**Constraints / indexes:**

- Index: (prescription_item_id), (reconciliation_id)

#### `medication_statements` — MedicationReconciliation

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Medicines the patient takes that were not prescribed here, including over-the-counter. Reconciliation reads it.

| Column            | Type           | Nullable | Reference / rule                                          |
| ----------------- | -------------- | -------- | --------------------------------------------------------- |
| `patient_id`      | `uuid`         | No       | FK → `patients.id`                                        |
| `medication_id`   | `uuid`         | Yes      | FK → `medication_catalog.id`                              |
| `medication_name` | `varchar(200)` | No       | What the patient calls it                                 |
| `dose_text`       | `varchar(120)` | Yes      | —                                                         |
| `frequency_text`  | `varchar(120)` | Yes      | —                                                         |
| `started_on`      | `date`         | Yes      | —                                                         |
| `stopped_on`      | `date`         | Yes      | —                                                         |
| `source`          | `varchar(16)`  | No       | Allowed: `patient`, `clinician`, `import`                 |
| `status`          | `varchar(16)`  | No       | Allowed: `active`, `stopped`, `unknown`; Default `active` |
| `recorded_by`     | `uuid`         | No       | FK → `users.id`                                           |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused   |

**Constraints / indexes:**

- Index: (patient_id, status)

#### `prescription_templates` — Prescriptions

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. A doctor's own reusable prescription. Applying it copies the items into a new prescription for the doctor to check; it never prescribes by itself.

| Column            | Type           | Nullable | Reference / rule                                        |
| ----------------- | -------------- | -------- | ------------------------------------------------------- |
| `professional_id` | `uuid`         | No       | FK → `professionals.id`                                 |
| `name`            | `varchar(150)` | No       | For example `Adult fever`                               |
| `advice_text`     | `text`         | Yes      | General advice printed on the prescription              |
| `follow_up_days`  | `smallint`     | Yes      | —                                                       |
| `status`          | `varchar(16)`  | No       | Allowed: `active`, `retired`; Default `active`          |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (professional_id, name)

#### `prescription_template_items` — Prescriptions

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column            | Type           | Nullable | Reference / rule                 |
| ----------------- | -------------- | -------- | -------------------------------- |
| `template_id`     | `uuid`         | No       | FK → `prescription_templates.id` |
| `position`        | `smallint`     | No       | —                                |
| `medication_id`   | `uuid`         | Yes      | FK → `medication_catalog.id`     |
| `medication_name` | `varchar(200)` | No       | —                                |
| `dose_text`       | `varchar(120)` | Yes      | —                                |
| `frequency_text`  | `varchar(120)` | Yes      | For example `1+0+1`              |
| `duration_days`   | `smallint`     | Yes      | —                                |
| `instructions`    | `varchar(300)` | Yes      | For example `after meals`        |

**Constraints / indexes:**

- Unique (template_id, position)

### HealthcareOperations

| Module                  | Tables                                                                |
| ----------------------- | --------------------------------------------------------------------- |
| InstitutionalManagement | `institutional_profiles`                                              |
| DepartmentManagement    | Uses `departments`; stores nothing of its own                         |
| OutpatientManagement    | `outpatient_visits`                                                   |
| InpatientManagement     | `inpatient_stays`                                                     |
| AdmissionManagement     | `admission_requests`                                                  |
| DischargeManagement     | `discharge_summaries`                                                 |
| TransferManagement      | `patient_transfers`                                                   |
| QueueManagement         | `queue_tickets`, `check_in_points`                                    |
| BedManagement           | `beds`, `bed_assignments`                                             |
| WardManagement          | `wards`                                                               |
| NursingManagement       | `nursing_notes`                                                       |
| EmergencyManagement     | `emergency_visits`                                                    |
| CriticalCare            | `critical_care_stays`                                                 |
| OperatingRoomManagement | `operating_rooms`, `operation_bookings`                               |
| BloodServices           | `blood_units`, `blood_requests`, `blood_crossmatches`, `blood_donors` |
| WorkforceManagement     | `workforce_shifts`                                                    |
| FacilityManagement      | `facility_maintenance`                                                |
| EquipmentManagement     | `equipment_assets`                                                    |

#### `institutional_profiles` — InstitutionalManagement

State: designed, no migration yet.

| Column                | Type          | Nullable | Reference / rule                                        |
| --------------------- | ------------- | -------- | ------------------------------------------------------- |
| `organization_id`     | `uuid`        | No       | FK → `organizations.id`                                 |
| `institution_code`    | `varchar(64)` | No       | —                                                       |
| `ownership`           | `varchar(16)` | No       | Allowed: `government`, `private`, `ngo`, `military`     |
| `licensed_beds`       | `integer`     | Yes      | —                                                       |
| `emergency_available` | `boolean`     | No       | Default `false`                                         |
| `status`              | `varchar(16)` | No       | Allowed: `active`, `inactive`                           |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (institution_code)
- Unique (organization_id)
- Check: `licensed_beds >= 0`

#### `outpatient_visits` — OutpatientManagement

State: designed, no migration yet.

| Column            | Type          | Nullable | Reference / rule                                            |
| ----------------- | ------------- | -------- | ----------------------------------------------------------- |
| `encounter_id`    | `uuid`        | No       | FK → `encounters.id`                                        |
| `department_id`   | `uuid`        | No       | FK → `departments.id`                                       |
| `queue_ticket_id` | `uuid`        | Yes      | FK → `queue_tickets.id`                                     |
| `disposition`     | `varchar(16)` | No       | Allowed: `home`, `admitted`, `referred`, `left`, `unknown`  |
| `status`          | `varchar(16)` | No       | Allowed: `waiting`, `in_progress`, `completed`, `cancelled` |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused     |

**Constraints / indexes:**

- Unique (encounter_id)
- Index: (department_id), (queue_ticket_id)

#### `inpatient_stays` — InpatientManagement

State: designed, no migration yet.

| Column                      | Type          | Nullable | Reference / rule                                                                 |
| --------------------------- | ------------- | -------- | -------------------------------------------------------------------------------- |
| `patient_id`                | `uuid`        | No       | FK → `patients.id`                                                               |
| `workspace_id`              | `uuid`        | No       | FK → `workspaces.id`                                                             |
| `facility_id`               | `uuid`        | No       | FK → `healthcare_facilities.id`                                                  |
| `admission_number`          | `varchar(32)` | No       | —                                                                                |
| `encounter_id`              | `uuid`        | Yes      | FK → `encounters.id`                                                             |
| `attending_professional_id` | `uuid`        | Yes      | FK → `professionals.id`                                                          |
| `admitted_at`               | `timestamptz` | No       | —                                                                                |
| `expected_discharge_on`     | `date`        | Yes      | —                                                                                |
| `discharged_at`             | `timestamptz` | Yes      | —                                                                                |
| `discharge_type`            | `varchar(16)` | Yes      | Allowed: `recovered`, `referred`, `against_advice`, `absconded`, `died`, `other` |
| `status`                    | `varchar(16)` | No       | Allowed: `admitted`, `discharged`, `cancelled`                                   |
| `version`                   | `integer`     | No       | Goes up by one on every change; an old value is refused                          |

**Constraints / indexes:**

- Unique (workspace_id, admission_number)
- Unique (patient_id, workspace_id) when status = 'admitted'
- Check: `discharged_at >= admitted_at`
- Check: `(status = 'discharged') = (discharged_at is not null)`
- Index: (attending_professional_id), (encounter_id), (facility_id), (patient_id)

#### `admission_requests` — AdmissionManagement

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                                                                         |
| -------------- | ------------- | -------- | ---------------------------------------------------------------------------------------- |
| `patient_id`   | `uuid`        | No       | FK → `patients.id`                                                                       |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                                                     |
| `requested_by` | `uuid`        | No       | FK → `users.id`                                                                          |
| `ward_type`    | `varchar(16)` | No       | Allowed: `general`, `cabin`, `icu`, `hdu`, `nicu`, `maternity`, `emergency`, `isolation` |
| `priority`     | `varchar(16)` | No       | Allowed: `planned`, `urgent`, `emergency`                                                |
| `reason`       | `text`        | Yes      | —                                                                                        |
| `wanted_on`    | `date`        | Yes      | —                                                                                        |
| `stay_id`      | `uuid`        | Yes      | FK → `inpatient_stays.id`                                                                |
| `decided_by`   | `uuid`        | Yes      | FK → `users.id`                                                                          |
| `status`       | `varchar(16)` | No       | Allowed: `requested`, `approved`, `declined`, `admitted`, `cancelled`                    |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused                                  |

**Constraints / indexes:**

- Unique (stay_id) when stay_id IS NOT NULL
- Check: `(status = 'admitted') = (stay_id is not null)`
- Index: (decided_by), (patient_id), (requested_by), (workspace_id)

#### `discharge_summaries` — DischargeManagement

State: designed, no migration yet.

| Column           | Type          | Nullable | Reference / rule                                        |
| ---------------- | ------------- | -------- | ------------------------------------------------------- |
| `record_id`      | `uuid`        | No       | FK → `patient_records.id`                               |
| `stay_id`        | `uuid`        | No       | FK → `inpatient_stays.id`                               |
| `summary`        | `text`        | No       | —                                                       |
| `follow_up_text` | `text`        | Yes      | —                                                       |
| `approved_by`    | `uuid`        | Yes      | FK → `professionals.id`                                 |
| `approved_at`    | `timestamptz` | Yes      | —                                                       |
| `status`         | `varchar(16)` | No       | Allowed: `draft`, `approved`                            |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (record_id)
- Unique (stay_id)
- Check: `(status = 'approved') = (approved_at is not null) and (approved_at is null) = (approved_by is null)`
- Index: (approved_by)

#### `patient_transfers` — TransferManagement

State: designed, no migration yet. Moves inside one hospital. Moves between hospitals use `medical_transfers`.

| Column           | Type          | Nullable | Reference / rule                                                       |
| ---------------- | ------------- | -------- | ---------------------------------------------------------------------- |
| `stay_id`        | `uuid`        | No       | FK → `inpatient_stays.id`                                              |
| `from_ward_id`   | `uuid`        | Yes      | FK → `wards.id`                                                        |
| `to_ward_id`     | `uuid`        | No       | FK → `wards.id`                                                        |
| `to_bed_id`      | `uuid`        | Yes      | FK → `beds.id`                                                         |
| `requested_by`   | `uuid`        | No       | FK → `users.id`                                                        |
| `accepted_by`    | `uuid`        | Yes      | FK → `users.id`                                                        |
| `transferred_at` | `timestamptz` | Yes      | —                                                                      |
| `reason`         | `text`        | Yes      | —                                                                      |
| `status`         | `varchar(16)` | No       | Allowed: `requested`, `accepted`, `completed`, `declined`, `cancelled` |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Check: `from_ward_id <> to_ward_id`
- Check: `(status = 'completed') = (transferred_at is not null)`
- Index: (accepted_by), (from_ward_id), (requested_by), (stay_id), (to_bed_id), (to_ward_id)

#### `queue_tickets` — QueueManagement

State: designed, no migration yet.

| Column              | Type          | Nullable | Reference / rule                                                           |
| ------------------- | ------------- | -------- | -------------------------------------------------------------------------- |
| `workspace_id`      | `uuid`        | No       | FK → `workspaces.id`                                                       |
| `department_id`     | `uuid`        | No       | FK → `departments.id`                                                      |
| `patient_id`        | `uuid`        | No       | FK → `patients.id`                                                         |
| `appointment_id`    | `uuid`        | Yes      | FK → `appointments.id`                                                     |
| `check_in_point_id` | `uuid`        | Yes      | FK → `check_in_points.id`                                                  |
| `service_date`      | `date`        | No       | —                                                                          |
| `ticket_number`     | `integer`     | No       | —                                                                          |
| `priority`          | `varchar(16)` | No       | Allowed: `normal`, `elderly`, `emergency`                                  |
| `status`            | `varchar(16)` | No       | Allowed: `waiting`, `called`, `in_service`, `done`, `skipped`, `cancelled` |
| `checked_in_at`     | `timestamptz` | No       | —                                                                          |
| `called_at`         | `timestamptz` | Yes      | —                                                                          |
| `finished_at`       | `timestamptz` | Yes      | —                                                                          |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused                    |

**Constraints / indexes:**

- Unique (department_id, service_date, ticket_number)
- Unique (appointment_id) when (appointment_id IS NOT NULL) AND (status <> ALL ((ARRAY['cancelled', 'skipped'])))
- Check: `ticket_number > 0`
- Index: (appointment_id), (check_in_point_id), (patient_id), (workspace_id)

#### `wards` — WardManagement

State: designed, no migration yet.

| Column          | Type           | Nullable | Reference / rule                                                                         |
| --------------- | -------------- | -------- | ---------------------------------------------------------------------------------------- |
| `facility_id`   | `uuid`         | No       | FK → `healthcare_facilities.id`                                                          |
| `department_id` | `uuid`         | Yes      | FK → `departments.id`                                                                    |
| `code`          | `varchar(32)`  | No       | —                                                                                        |
| `name`          | `varchar(120)` | No       | —                                                                                        |
| `ward_type`     | `varchar(16)`  | No       | Allowed: `general`, `cabin`, `icu`, `hdu`, `nicu`, `maternity`, `emergency`, `isolation` |
| `gender_rule`   | `varchar(16)`  | No       | Allowed: `any`, `female`, `male`                                                         |
| `status`        | `varchar(16)`  | No       | Allowed: `active`, `closed`                                                              |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused                                  |

**Constraints / indexes:**

- Unique (facility_id, code)
- Index: (department_id)

#### `beds` — BedManagement

State: designed, no migration yet. "Occupied" is not stored. It comes from an open bed assignment, so the two can never disagree.

| Column     | Type          | Nullable | Reference / rule                                                                                             |
| ---------- | ------------- | -------- | ------------------------------------------------------------------------------------------------------------ |
| `ward_id`  | `uuid`        | No       | FK → `wards.id`                                                                                              |
| `code`     | `varchar(32)` | No       | —                                                                                                            |
| `status`   | `varchar(16)` | No       | Allowed: `available`, `cleaning`, `maintenance`, `closed`                                                    |
| `bed_type` | `varchar(16)` | No       | Allowed: `general`, `cabin`, `icu`, `hdu`, `ccu`, `nicu`, `picu`, `isolation`; Default `general`; New column |
| `label`    | `varchar(64)` | Yes      | New column                                                                                                   |
| `version`  | `integer`     | No       | Goes up by one on every change; an old value is refused                                                      |

**Constraints / indexes:**

- Unique (ward_id, code)
- Index: (bed_type, status)

#### `bed_assignments` — BedManagement

State: designed, no migration yet. The database refuses two patients in one bed and one patient in two beds at the same time.

| Column        | Type          | Nullable | Reference / rule                                        |
| ------------- | ------------- | -------- | ------------------------------------------------------- |
| `bed_id`      | `uuid`        | No       | FK → `beds.id`                                          |
| `stay_id`     | `uuid`        | No       | FK → `inpatient_stays.id`                               |
| `assigned_by` | `uuid`        | No       | FK → `users.id`                                         |
| `starts_at`   | `timestamptz` | No       | —                                                       |
| `ends_at`     | `timestamptz` | Yes      | —                                                       |
| `version`     | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- No overlapping times (starts_at, ends_at) for the same bed_id
- No overlapping times (starts_at, ends_at) for the same stay_id
- Check: `ends_at > starts_at`
- Index: (assigned_by), (bed_id), (stay_id)

#### `nursing_notes` — NursingManagement

State: designed, no migration yet.

| Column      | Type          | Nullable | Reference / rule                       |
| ----------- | ------------- | -------- | -------------------------------------- |
| `record_id` | `uuid`        | No       | FK → `patient_records.id`              |
| `stay_id`   | `uuid`        | No       | FK → `inpatient_stays.id`              |
| `nurse_id`  | `uuid`        | No       | FK → `professionals.id`                |
| `shift`     | `varchar(16)` | No       | Allowed: `morning`, `evening`, `night` |
| `body`      | `text`        | No       | —                                      |

**Constraints / indexes:**

- Unique (record_id)
- Index: (nurse_id), (stay_id)

#### `emergency_visits` — EmergencyManagement

State: designed, no migration yet. A person sets the triage level. Software and AI never do.

| Column          | Type          | Nullable | Reference / rule                                                      |
| --------------- | ------------- | -------- | --------------------------------------------------------------------- |
| `encounter_id`  | `uuid`        | No       | FK → `encounters.id`                                                  |
| `department_id` | `uuid`        | No       | FK → `departments.id`                                                 |
| `arrival_mode`  | `varchar(16)` | No       | Allowed: `walk_in`, `ambulance`, `referred`, `police`                 |
| `triage_scale`  | `varchar(32)` | Yes      | —                                                                     |
| `triage_level`  | `smallint`    | Yes      | —                                                                     |
| `triaged_by`    | `uuid`        | Yes      | FK → `professionals.id`                                               |
| `triaged_at`    | `timestamptz` | Yes      | —                                                                     |
| `disposition`   | `varchar(16)` | No       | Allowed: `home`, `admitted`, `transferred`, `left`, `died`, `unknown` |
| `status`        | `varchar(16)` | No       | Allowed: `waiting`, `in_treatment`, `completed`                       |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused               |

**Constraints / indexes:**

- Unique (encounter_id)
- Check: `(triage_level is null) = (triage_scale is null) and (triage_level is null) = (triaged_by is null)`
- Index: (department_id), (triaged_by)

#### `critical_care_stays` — CriticalCare

State: designed, no migration yet.

| Column       | Type          | Nullable | Reference / rule                                        |
| ------------ | ------------- | -------- | ------------------------------------------------------- |
| `stay_id`    | `uuid`        | No       | FK → `inpatient_stays.id`                               |
| `ward_id`    | `uuid`        | No       | FK → `wards.id`                                         |
| `started_at` | `timestamptz` | No       | —                                                       |
| `ended_at`   | `timestamptz` | Yes      | —                                                       |
| `ventilated` | `boolean`     | No       | Default `false`                                         |
| `status`     | `varchar(16)` | No       | Allowed: `active`, `ended`                              |
| `version`    | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (stay_id) when status = 'active'
- Check: `ended_at >= started_at`
- Check: `(status = 'active') = (ended_at is null)`
- Index: (stay_id), (ward_id)

#### `operating_rooms` — OperatingRoomManagement

State: designed, no migration yet.

| Column        | Type           | Nullable | Reference / rule                                        |
| ------------- | -------------- | -------- | ------------------------------------------------------- |
| `facility_id` | `uuid`         | No       | FK → `healthcare_facilities.id`                         |
| `code`        | `varchar(32)`  | No       | —                                                       |
| `name`        | `varchar(120)` | No       | —                                                       |
| `status`      | `varchar(16)`  | No       | Allowed: `active`, `maintenance`, `closed`              |
| `version`     | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (facility_id, code)

#### `operation_bookings` — OperatingRoomManagement

State: designed, no migration yet.

| Column                 | Type           | Nullable | Reference / rule                                                           |
| ---------------------- | -------------- | -------- | -------------------------------------------------------------------------- |
| `room_id`              | `uuid`         | No       | FK → `operating_rooms.id`                                                  |
| `patient_id`           | `uuid`         | No       | FK → `patients.id`                                                         |
| `stay_id`              | `uuid`         | Yes      | FK → `inpatient_stays.id`                                                  |
| `encounter_id`         | `uuid`         | Yes      | FK → `encounters.id`                                                       |
| `lead_professional_id` | `uuid`         | No       | FK → `professionals.id`                                                    |
| `procedure_display`    | `varchar(255)` | No       | —                                                                          |
| `starts_at`            | `timestamptz`  | No       | —                                                                          |
| `ends_at`              | `timestamptz`  | No       | —                                                                          |
| `actual_started_at`    | `timestamptz`  | Yes      | —                                                                          |
| `actual_ended_at`      | `timestamptz`  | Yes      | —                                                                          |
| `consent_document_id`  | `uuid`         | Yes      | FK → `documents.id`                                                        |
| `status`               | `varchar(16)`  | No       | Allowed: `requested`, `confirmed`, `in_progress`, `completed`, `cancelled` |
| `version`              | `integer`      | No       | Goes up by one on every change; an old value is refused                    |

**Constraints / indexes:**

- No overlapping times (starts_at, ends_at) for the same lead_professional_id
- No overlapping times (starts_at, ends_at) for the same room_id
- Check: `ends_at > starts_at`
- Index: (consent_document_id), (encounter_id), (lead_professional_id), (patient_id), (room_id), (stay_id)

#### `blood_units` — BloodServices

State: designed, no migration yet. The donor's identity is not stored in v1.0.

| Column             | Type          | Nullable | Reference / rule                                                                               |
| ------------------ | ------------- | -------- | ---------------------------------------------------------------------------------------------- |
| `workspace_id`     | `uuid`        | No       | FK → `workspaces.id`                                                                           |
| `unit_code`        | `varchar(64)` | No       | —                                                                                              |
| `component`        | `varchar(16)` | No       | Allowed: `whole_blood`, `red_cells`, `platelets`, `plasma`, `cryoprecipitate`                  |
| `blood_group`      | `varchar(16)` | No       | Allowed: `A`, `B`, `AB`, `O`                                                                   |
| `rh`               | `varchar(16)` | No       | Allowed: `positive`, `negative`                                                                |
| `collected_at`     | `timestamptz` | No       | —                                                                                              |
| `expires_at`       | `timestamptz` | No       | —                                                                                              |
| `screening_status` | `varchar(16)` | No       | Allowed: `pending`, `passed`, `failed`                                                         |
| `status`           | `varchar(16)` | No       | Allowed: `quarantine`, `available`, `reserved`, `issued`, `transfused`, `discarded`, `expired` |
| `version`          | `integer`     | No       | Goes up by one on every change; an old value is refused                                        |

**Constraints / indexes:**

- Unique (workspace_id, unit_code)
- Check: `expires_at > collected_at`
- Check: `status not in ('available','reserved','issued','transfused') or screening_status = 'passed'`
- Index: (workspace_id, status, blood_group, rh, expires_at)

#### `workforce_shifts` — WorkforceManagement

State: designed, no migration yet.

| Column          | Type          | Nullable | Reference / rule                                                 |
| --------------- | ------------- | -------- | ---------------------------------------------------------------- |
| `membership_id` | `uuid`        | No       | FK → `memberships.id`                                            |
| `department_id` | `uuid`        | Yes      | FK → `departments.id`                                            |
| `starts_at`     | `timestamptz` | No       | —                                                                |
| `ends_at`       | `timestamptz` | No       | —                                                                |
| `shift_type`    | `varchar(16)` | No       | Allowed: `regular`, `on_call`, `overtime`                        |
| `status`        | `varchar(16)` | No       | Allowed: `planned`, `confirmed`, `worked`, `absent`, `cancelled` |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused          |

**Constraints / indexes:**

- No overlapping times (starts_at, ends_at) for the same membership_id
- Check: `ends_at > starts_at`
- Index: (department_id), (membership_id)

#### `facility_maintenance` — FacilityManagement

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `facility_id`  | `uuid`         | No       | FK → `healthcare_facilities.id`                         |
| `equipment_id` | `uuid`         | Yes      | FK → `equipment_assets.id`                              |
| `title`        | `varchar(200)` | No       | —                                                       |
| `description`  | `text`         | Yes      | —                                                       |
| `priority`     | `varchar(16)`  | No       | Allowed: `low`, `normal`, `urgent`                      |
| `reported_by`  | `uuid`         | No       | FK → `users.id`                                         |
| `assigned_to`  | `uuid`         | Yes      | FK → `users.id`                                         |
| `due_at`       | `timestamptz`  | Yes      | —                                                       |
| `completed_at` | `timestamptz`  | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `open`, `in_progress`, `done`, `cancelled`     |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `(status = 'done') = (completed_at is not null)`
- Index: (assigned_to), (equipment_id), (facility_id), (reported_by)

#### `equipment_assets` — EquipmentManagement

State: designed, no migration yet.

| Column            | Type           | Nullable | Reference / rule                                        |
| ----------------- | -------------- | -------- | ------------------------------------------------------- |
| `facility_id`     | `uuid`         | No       | FK → `healthcare_facilities.id`                         |
| `department_id`   | `uuid`         | Yes      | FK → `departments.id`                                   |
| `asset_code`      | `varchar(64)`  | No       | —                                                       |
| `name`            | `varchar(150)` | No       | —                                                       |
| `equipment_type`  | `varchar(64)`  | No       | —                                                       |
| `serial_number`   | `varchar(100)` | Yes      | —                                                       |
| `purchased_on`    | `date`         | Yes      | —                                                       |
| `next_service_on` | `date`         | Yes      | —                                                       |
| `status`          | `varchar(16)`  | No       | Allowed: `in_use`, `maintenance`, `broken`, `retired`   |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (facility_id, asset_code)
- Index: (department_id), (next_service_on)

#### `check_in_points` — QueueManagement

State: designed, no migration yet. The QR code at reception. It holds a random token only. Scanning it shares the patient's name and appointment after they confirm.

| Column          | Type           | Nullable | Reference / rule                                        |
| --------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`  | `uuid`         | No       | FK → `workspaces.id`                                    |
| `facility_id`   | `uuid`         | No       | FK → `healthcare_facilities.id`                         |
| `department_id` | `uuid`         | Yes      | FK → `departments.id`                                   |
| `name`          | `varchar(120)` | No       | —                                                       |
| `token_digest`  | `char(64)`     | No       | —                                                       |
| `status`        | `varchar(16)`  | No       | Allowed: `active`, `disabled`                           |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (token_digest)
- Index: (department_id), (facility_id), (workspace_id)

#### `blood_requests` — BloodServices

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                                                              |
| -------------- | ------------- | -------- | ----------------------------------------------------------------------------- |
| `patient_id`   | `uuid`        | No       | FK → `patients.id`                                                            |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                                          |
| `encounter_id` | `uuid`        | Yes      | FK → `encounters.id`                                                          |
| `stay_id`      | `uuid`        | Yes      | FK → `inpatient_stays.id`                                                     |
| `requested_by` | `uuid`        | No       | FK → `professionals.id`                                                       |
| `component`    | `varchar(16)` | No       | Allowed: `whole_blood`, `red_cells`, `platelets`, `plasma`, `cryoprecipitate` |
| `blood_group`  | `varchar(16)` | No       | Allowed: `A`, `B`, `AB`, `O`                                                  |
| `rh`           | `varchar(16)` | No       | Allowed: `positive`, `negative`                                               |
| `units_needed` | `smallint`    | No       | —                                                                             |
| `needed_at`    | `timestamptz` | No       | —                                                                             |
| `urgency`      | `varchar(16)` | No       | Allowed: `routine`, `urgent`, `emergency`                                     |
| `status`       | `varchar(16)` | No       | Allowed: `requested`, `matched`, `issued`, `completed`, `cancelled`           |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused                       |

**Constraints / indexes:**

- Check: `units_needed > 0`
- Index: (encounter_id), (patient_id), (requested_by), (stay_id), (workspace_id)

#### `blood_crossmatches` — BloodServices

State: designed, no migration yet. One unit can be promised to one request only. An incompatible unit can never be issued.

| Column                     | Type          | Nullable | Reference / rule                                                  |
| -------------------------- | ------------- | -------- | ----------------------------------------------------------------- |
| `request_id`               | `uuid`        | No       | FK → `blood_requests.id`                                          |
| `unit_id`                  | `uuid`        | No       | FK → `blood_units.id`                                             |
| `tested_by`                | `uuid`        | No       | FK → `users.id`                                                   |
| `result`                   | `varchar(16)` | No       | Allowed: `compatible`, `incompatible`, `not_done`                 |
| `tested_at`                | `timestamptz` | No       | —                                                                 |
| `reserved_until`           | `timestamptz` | Yes      | —                                                                 |
| `issued_at`                | `timestamptz` | Yes      | —                                                                 |
| `issued_by`                | `uuid`        | Yes      | FK → `users.id`                                                   |
| `emergency_release_reason` | `text`        | Yes      | —                                                                 |
| `status`                   | `varchar(16)` | No       | Allowed: `tested`, `reserved`, `issued`, `transfused`, `returned` |
| `version`                  | `integer`     | No       | Goes up by one on every change; an old value is refused           |

**Constraints / indexes:**

- Unique (request_id, unit_id)
- Unique (unit_id) when status in ('reserved', 'issued', 'transfused')
- Check: `status = 'tested' or result = 'compatible' or (result = 'not_done' and emergency_release_reason is not null)`
- Check: `(issued_at is null) = (issued_by is null)`
- Index: (issued_by), (tested_by), (unit_id)

#### `blood_donors` — BloodServices

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Volunteer donor register for blood requests. The donor is never shown publicly.

| Column              | Type          | Nullable | Reference / rule                                             |
| ------------------- | ------------- | -------- | ------------------------------------------------------------ |
| `user_id`           | `uuid`        | No       | FK → `users.id`                                              |
| `blood_group`       | `varchar(8)`  | No       | Allowed: `A`, `B`, `AB`, `O`                                 |
| `rh_factor`         | `varchar(8)`  | No       | Allowed: `positive`, `negative`                              |
| `area_id`           | `uuid`        | No       | FK → `administrative_areas.id`                               |
| `available`         | `boolean`     | No       | Default `true`                                               |
| `last_donated_on`   | `date`        | Yes      | —                                                            |
| `contact_shareable` | `boolean`     | No       | Default `false`; contact goes to a blood bank only when true |
| `status`            | `varchar(16)` | No       | Allowed: `active`, `paused`, `withdrawn`; Default `active`   |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused      |

**Constraints / indexes:**

- Unique (user_id)
- Index: (blood_group, rh_factor, area_id, available)

### MedicalResponse

| Module                | Tables                    |
| --------------------- | ------------------------- |
| ResponseRequests      | `response_requests`       |
| Dispatch              | `dispatch_events`         |
| ActiveResponses       | `active_responses`        |
| ResponseAssignments   | `response_assignments`    |
| ResponseIncidents     | `response_incidents`      |
| PrehospitalCare       | `prehospital_records`     |
| MedicalTransfers      | `medical_transfers`       |
| MedicalTransportation | `medical_transport_trips` |
| MedicalHandovers      | `medical_handovers`       |
| Responders            | `responders`              |
| FleetManagement       | `fleet_vehicles`          |
| Coverage              | `coverage_areas`          |
| Readiness             | `readiness_checks`        |

#### `response_requests` — ResponseRequests

State: designed, no migration yet. The exact place is deleted after the approved period. "Submitted" is never shown as "help is coming".

| Column                     | Type           | Nullable | Reference / rule                                                                     |
| -------------------------- | -------------- | -------- | ------------------------------------------------------------------------------------ |
| `patient_id`               | `uuid`         | Yes      | FK → `patients.id`                                                                   |
| `requester_id`             | `uuid`         | Yes      | FK → `users.id`                                                                      |
| `request_number`           | `varchar(32)`  | No       | —                                                                                    |
| `callback_phone_encrypted` | `text`         | No       | Encrypted before it is stored                                                        |
| `location_text_encrypted`  | `text`         | No       | Encrypted before it is stored                                                        |
| `area_id`                  | `uuid`         | Yes      | FK → `administrative_areas.id`                                                       |
| `latitude`                 | `numeric(9,6)` | Yes      | —                                                                                    |
| `longitude`                | `numeric(9,6)` | Yes      | —                                                                                    |
| `accuracy_m`               | `integer`      | Yes      | —                                                                                    |
| `situation_text_encrypted` | `text`         | Yes      | Encrypted before it is stored                                                        |
| `requested_at`             | `timestamptz`  | No       | —                                                                                    |
| `idempotency_key`          | `varchar(128)` | No       | —                                                                                    |
| `cancelled_at`             | `timestamptz`  | Yes      | —                                                                                    |
| `status`                   | `varchar(16)`  | No       | Allowed: `submitted`, `accepted`, `dispatched`, `completed`, `declined`, `cancelled` |
| `version`                  | `integer`      | No       | Goes up by one on every change; an old value is refused                              |

**Constraints / indexes:**

- Unique (idempotency_key)
- Unique (request_number)
- Check: `(latitude is null) = (longitude is null) and (status = 'cancelled') = (cancelled_at is not null)`
- Index: (area_id), (patient_id), (requester_id), (status, requested_at)

#### `dispatch_events` — Dispatch

State: designed, no migration yet.

| Column          | Type          | Nullable | Reference / rule            |
| --------------- | ------------- | -------- | --------------------------- |
| `request_id`    | `uuid`        | No       | FK → `response_requests.id` |
| `response_id`   | `uuid`        | Yes      | FK → `active_responses.id`  |
| `dispatcher_id` | `uuid`        | No       | FK → `users.id`             |
| `event_type`    | `varchar(64)` | No       | —                           |
| `note`          | `text`        | Yes      | —                           |
| `occurred_at`   | `timestamptz` | No       | —                           |

**Constraints / indexes:**

- Index: (dispatcher_id), (request_id, occurred_at), (response_id)
- Append only: the database refuses changes and deletion

#### `active_responses` — ActiveResponses

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                                                                                   |
| -------------- | ------------- | -------- | -------------------------------------------------------------------------------------------------- |
| `request_id`   | `uuid`        | No       | FK → `response_requests.id`                                                                        |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                                                               |
| `accepted_by`  | `uuid`        | No       | FK → `users.id`                                                                                    |
| `accepted_at`  | `timestamptz` | No       | —                                                                                                  |
| `on_scene_at`  | `timestamptz` | Yes      | —                                                                                                  |
| `ended_at`     | `timestamptz` | Yes      | —                                                                                                  |
| `status`       | `varchar(16)` | No       | Allowed: `accepted`, `dispatched`, `on_scene`, `transporting`, `handed_over`, `ended`, `cancelled` |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused                                            |

**Constraints / indexes:**

- Unique (request_id) when status <> ALL ((ARRAY['ended', 'cancelled']))
- Check: `(status in ('ended','cancelled')) = (ended_at is not null)`
- Index: (accepted_by), (request_id), (workspace_id)

#### `responders` — Responders

State: designed, no migration yet.

| Column                     | Type          | Nullable | Reference / rule                                                |
| -------------------------- | ------------- | -------- | --------------------------------------------------------------- |
| `membership_id`            | `uuid`        | No       | FK → `memberships.id`                                           |
| `professional_id`          | `uuid`        | Yes      | FK → `professionals.id`                                         |
| `responder_type`           | `varchar(16)` | No       | Allowed: `driver`, `paramedic`, `nurse`, `doctor`, `dispatcher` |
| `certification_expires_on` | `date`        | Yes      | —                                                               |
| `status`                   | `varchar(16)` | No       | Allowed: `available`, `on_duty`, `off_duty`, `suspended`        |
| `version`                  | `integer`     | No       | Goes up by one on every change; an old value is refused         |

**Constraints / indexes:**

- Unique (membership_id)
- Index: (professional_id)

#### `response_assignments` — ResponseAssignments

State: designed, no migration yet. One responder can work on one emergency at a time.

| Column         | Type          | Nullable | Reference / rule                                        |
| -------------- | ------------- | -------- | ------------------------------------------------------- |
| `response_id`  | `uuid`        | No       | FK → `active_responses.id`                              |
| `responder_id` | `uuid`        | No       | FK → `responders.id`                                    |
| `vehicle_id`   | `uuid`        | Yes      | FK → `fleet_vehicles.id`                                |
| `assigned_by`  | `uuid`        | No       | FK → `users.id`                                         |
| `assigned_at`  | `timestamptz` | No       | —                                                       |
| `accepted_at`  | `timestamptz` | Yes      | —                                                       |
| `released_at`  | `timestamptz` | Yes      | —                                                       |
| `status`       | `varchar(16)` | No       | Allowed: `assigned`, `accepted`, `declined`, `released` |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (responder_id) when status in ('assigned', 'accepted')
- Check: `(status = 'released') = (released_at is not null)`
- Index: (assigned_by), (responder_id), (response_id), (vehicle_id)

#### `response_incidents` — ResponseIncidents

State: designed, no migration yet.

| Column        | Type          | Nullable | Reference / rule                                        |
| ------------- | ------------- | -------- | ------------------------------------------------------- |
| `response_id` | `uuid`        | No       | FK → `active_responses.id`                              |
| `incident_id` | `uuid`        | Yes      | FK → `incidents.id`                                     |
| `event_type`  | `varchar(64)` | No       | —                                                       |
| `details`     | `text`        | Yes      | —                                                       |
| `reported_by` | `uuid`        | No       | FK → `users.id`                                         |
| `occurred_at` | `timestamptz` | No       | —                                                       |
| `status`      | `varchar(16)` | No       | Allowed: `open`, `resolved`                             |
| `version`     | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (incident_id), (reported_by), (response_id)

#### `prehospital_records` — PrehospitalCare

State: designed, no migration yet.

| Column        | Type   | Nullable | Reference / rule           |
| ------------- | ------ | -------- | -------------------------- |
| `record_id`   | `uuid` | No       | FK → `patient_records.id`  |
| `response_id` | `uuid` | No       | FK → `active_responses.id` |
| `author_id`   | `uuid` | No       | FK → `users.id`            |
| `findings`    | `text` | No       | —                          |
| `treatment`   | `text` | Yes      | —                          |

**Constraints / indexes:**

- Unique (record_id)
- Index: (author_id), (response_id)

#### `medical_transfers` — MedicalTransfers

State: designed, no migration yet.

| Column                    | Type          | Nullable | Reference / rule                                                                     |
| ------------------------- | ------------- | -------- | ------------------------------------------------------------------------------------ |
| `response_id`             | `uuid`        | Yes      | FK → `active_responses.id`                                                           |
| `patient_id`              | `uuid`        | No       | FK → `patients.id`                                                                   |
| `requested_by`            | `uuid`        | No       | FK → `users.id`                                                                      |
| `origin_facility_id`      | `uuid`        | Yes      | FK → `healthcare_facilities.id`                                                      |
| `destination_facility_id` | `uuid`        | No       | FK → `healthcare_facilities.id`                                                      |
| `stay_id`                 | `uuid`        | Yes      | FK → `inpatient_stays.id`                                                            |
| `urgency`                 | `varchar(16)` | No       | Allowed: `planned`, `urgent`, `emergency`                                            |
| `accepted_by`             | `uuid`        | Yes      | FK → `users.id`                                                                      |
| `accepted_at`             | `timestamptz` | Yes      | —                                                                                    |
| `status`                  | `varchar(16)` | No       | Allowed: `requested`, `accepted`, `in_transit`, `completed`, `declined`, `cancelled` |
| `version`                 | `integer`     | No       | Goes up by one on every change; an old value is refused                              |

**Constraints / indexes:**

- Check: `origin_facility_id <> destination_facility_id`
- Check: `(accepted_at is null) = (accepted_by is null)`
- Index: (accepted_by), (destination_facility_id), (origin_facility_id), (patient_id), (requested_by), (response_id), (stay_id)

#### `fleet_vehicles` — FleetManagement

State: designed, no migration yet.

| Column                | Type          | Nullable | Reference / rule                                           |
| --------------------- | ------------- | -------- | ---------------------------------------------------------- |
| `workspace_id`        | `uuid`        | No       | FK → `workspaces.id`                                       |
| `vehicle_code`        | `varchar(32)` | No       | —                                                          |
| `registration_number` | `varchar(32)` | No       | —                                                          |
| `vehicle_type`        | `varchar(16)` | No       | Allowed: `basic`, `advanced`, `icu`, `neonatal`, `freezer` |
| `license_expires_on`  | `date`        | Yes      | —                                                          |
| `status`              | `varchar(16)` | No       | Allowed: `ready`, `on_trip`, `maintenance`, `retired`      |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused    |

**Constraints / indexes:**

- Unique (registration_number)
- Unique (workspace_id, vehicle_code)

#### `medical_transport_trips` — MedicalTransportation

State: designed, no migration yet. The fare is shown before the trip starts, because unclear ambulance prices are a known problem.

| Column         | Type            | Nullable | Reference / rule                                        |
| -------------- | --------------- | -------- | ------------------------------------------------------- |
| `transfer_id`  | `uuid`          | Yes      | FK → `medical_transfers.id`                             |
| `response_id`  | `uuid`          | Yes      | FK → `active_responses.id`                              |
| `vehicle_id`   | `uuid`          | No       | FK → `fleet_vehicles.id`                                |
| `departure_at` | `timestamptz`   | Yes      | —                                                       |
| `arrival_at`   | `timestamptz`   | Yes      | —                                                       |
| `distance_km`  | `numeric(18,6)` | Yes      | —                                                       |
| `fare_minor`   | `bigint`        | Yes      | Smallest money unit (poisha); not below 0               |
| `currency`     | `char(3)`       | Yes      | —                                                       |
| `status`       | `varchar(16)`   | No       | Allowed: `planned`, `moving`, `arrived`, `cancelled`    |
| `version`      | `integer`       | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (vehicle_id) when status = 'moving'
- Check: `num_nonnulls(transfer_id,response_id) >= 1 and (fare_minor is null) = (currency is null)`
- Check: `arrival_at >= departure_at`
- Index: (response_id), (transfer_id), (vehicle_id)

#### `medical_handovers` — MedicalHandovers

State: designed, no migration yet.

| Column              | Type          | Nullable | Reference / rule                                        |
| ------------------- | ------------- | -------- | ------------------------------------------------------- |
| `transfer_id`       | `uuid`        | Yes      | FK → `medical_transfers.id`                             |
| `response_id`       | `uuid`        | Yes      | FK → `active_responses.id`                              |
| `handed_by`         | `uuid`        | No       | FK → `users.id`                                         |
| `receiving_user_id` | `uuid`        | Yes      | FK → `users.id`                                         |
| `summary_record_id` | `uuid`        | Yes      | FK → `patient_records.id`                               |
| `document_id`       | `uuid`        | Yes      | FK → `documents.id`                                     |
| `offered_at`        | `timestamptz` | No       | —                                                       |
| `accepted_at`       | `timestamptz` | Yes      | —                                                       |
| `status`            | `varchar(16)` | No       | Allowed: `offered`, `accepted`, `refused`               |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `num_nonnulls(transfer_id,response_id) >= 1 and (status = 'accepted') = (accepted_at is not null)`
- Check: `status <> 'accepted' or receiving_user_id is not null`
- Index: (document_id), (handed_by), (receiving_user_id), (response_id), (summary_record_id), (transfer_id)

#### `coverage_areas` — Coverage

State: designed, no migration yet. Uses the shared list of upazilas. Map shapes can be added when a partner needs them.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `area_id`      | `uuid`         | No       | FK → `administrative_areas.id`                          |
| `hours_text`   | `varchar(120)` | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `active`, `paused`                             |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, area_id)
- Index: (area_id)

#### `readiness_checks` — Readiness

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                         |
| -------------- | ------------- | -------- | ---------------------------------------- |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                     |
| `vehicle_id`   | `uuid`        | Yes      | FK → `fleet_vehicles.id`                 |
| `checked_by`   | `uuid`        | No       | FK → `users.id`                          |
| `checklist`    | `jsonb`       | No       | —                                        |
| `outcome`      | `varchar(16)` | No       | Allowed: `ready`, `limited`, `not_ready` |
| `checked_at`   | `timestamptz` | No       | —                                        |

**Constraints / indexes:**

- Index: (checked_by), (vehicle_id, checked_at), (workspace_id)

### HealthcareAccess

| Module             | Tables                                                            |
| ------------------ | ----------------------------------------------------------------- |
| ServiceCatalog     | `service_catalog`, `service_offerings`                            |
| HealthcarePackages | `healthcare_packages`, `package_items`                            |
| Listings           | `listings`                                                        |
| Offerings          | Reads other tables; stores nothing of its own                     |
| Availability       | `offering_availability`                                           |
| Bookings           | `bookings`                                                        |
| Reservations       | `reservations`                                                    |
| Orders             | `access_orders`, `access_order_items`, `order_prescriptions`      |
| Fulfillment        | `fulfillment_events`                                              |
| Promotions         | `promotions`, `promotion_redemptions`                             |
| Reviews            | `reviews`, `review_reports`, `review_aspects`, `rating_summaries` |
| Discovery          | `saved_providers`                                                 |

#### `service_catalog` — ServiceCatalog

State: in the code today. The shared service list.

| Column        | Type           | Nullable | Reference / rule                                        |
| ------------- | -------------- | -------- | ------------------------------------------------------- |
| `code`        | `varchar(32)`  | No       | —                                                       |
| `name`        | `varchar(150)` | No       | —                                                       |
| `slug`        | `varchar(150)` | No       | —                                                       |
| `status`      | `varchar(32)`  | No       | Allowed: `active`, `inactive`; Default `active`         |
| `description` | `text`         | Yes      | —                                                       |
| `icon_key`    | `varchar(40)`  | Yes      | New column                                              |
| `version`     | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (code)
- Unique (slug)
- Index: trigram on name

#### `service_offerings` — ServiceCatalog

State: in the code today, changes designed.

| Column               | Type          | Nullable | Reference / rule                                                           |
| -------------------- | ------------- | -------- | -------------------------------------------------------------------------- |
| `service_id`         | `uuid`        | No       | FK → `service_catalog.id`                                                  |
| `workspace_id`       | `uuid`        | No       | FK → `workspaces.id`                                                       |
| `facility_id`        | `uuid`        | Yes      | FK → `healthcare_facilities.id`                                            |
| `professional_id`    | `uuid`        | Yes      | FK → `professionals.id`                                                    |
| `description`        | `text`        | Yes      | —                                                                          |
| `duration_minutes`   | `smallint`    | Yes      | —                                                                          |
| `delivery`           | `varchar(16)` | No       | Allowed: `in_person`, `video`, `home`                                      |
| `publication_status` | `varchar(16)` | No       | Allowed: `draft`, `published`, `suspended`                                 |
| `status`             | `varchar(32)` | No       | In the code today; replaced by `publication_status` later                  |
| `price_minor`        | `bigint`      | Yes      | MVP column; one price per organization; `service_prices` replaces it later |
| `currency`           | `char(3)`     | Yes      | Set exactly when `price_minor` is set                                      |
| `version`            | `integer`     | No       | Goes up by one on every change; an old value is refused                    |

**Constraints / indexes:**

- Unique (workspace_id, service_id, facility_id, professional_id, delivery), empty values count as equal
- Check: duration_minutes > 0
- Index: (facility_id), (professional_id), (service_id)

#### `healthcare_packages` — HealthcarePackages

State: in the code today. Its price columns move to `service_prices` and are then retired.

| Column               | Type           | Nullable | Reference / rule                                            |
| -------------------- | -------------- | -------- | ----------------------------------------------------------- |
| `workspace_id`       | `uuid`         | No       | FK → `workspaces.id`                                        |
| `name`               | `varchar(150)` | No       | —                                                           |
| `slug`               | `varchar(190)` | No       | —                                                           |
| `publication_status` | `varchar(32)`  | No       | Allowed: `draft`, `published`; Default `draft`              |
| `price_minor`        | `bigint`       | Yes      | Smallest money unit (poisha); not below 0                   |
| `currency`           | `char(3)`      | Yes      | —                                                           |
| `summary`            | `varchar(300)` | Yes      | New column                                                  |
| `description`        | `text`         | Yes      | New column                                                  |
| `cover_media_id`     | `uuid`         | Yes      | FK → `media_assets.id`; New column                          |
| `compare_at_minor`   | `bigint`       | Yes      | Price of the items bought one by one; New column            |
| `gender_rule`        | `varchar(16)`  | No       | Allowed: `any`, `female`, `male`; Default `any`; New column |
| `age_min_years`      | `smallint`     | Yes      | New column                                                  |
| `age_max_years`      | `smallint`     | Yes      | New column                                                  |
| `validity_days`      | `smallint`     | Yes      | Days to use the package after buying; New column            |
| `home_collection`    | `boolean`      | No       | Default `false`; New column                                 |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused     |

**Constraints / indexes:**

- Unique (slug)
- Check: `(price_minor >= 0) AND ((price_minor IS NULL) = (currency IS NULL))`
- Index: (workspace_id, publication_status)

#### `package_items` — HealthcarePackages

State: in the code today. Exactly one service or test.

| Column       | Type       | Nullable | Reference / rule              |
| ------------ | ---------- | -------- | ----------------------------- |
| `package_id` | `uuid`     | No       | FK → `healthcare_packages.id` |
| `service_id` | `uuid`     | Yes      | FK → `service_catalog.id`     |
| `test_id`    | `uuid`     | Yes      | FK → `test_catalog.id`        |
| `quantity`   | `smallint` | No       | Default `1`                   |

**Constraints / indexes:**

- Unique (package_id, service_id)
- Unique (package_id, test_id)
- Check: `((service_id IS NULL) <> (test_id IS NULL)) AND (quantity > 0)`

#### `listings` — Listings

State: designed, no migration yet.

| Column                | Type           | Nullable | Reference / rule                                        |
| --------------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`        | `uuid`         | No       | FK → `workspaces.id`                                    |
| `service_offering_id` | `uuid`         | Yes      | FK → `service_offerings.id`                             |
| `test_offering_id`    | `uuid`         | Yes      | FK → `test_offerings.id`                                |
| `package_id`          | `uuid`         | Yes      | FK → `healthcare_packages.id`                           |
| `title`               | `varchar(200)` | No       | —                                                       |
| `slug`                | `varchar(190)` | No       | —                                                       |
| `summary`             | `text`         | Yes      | —                                                       |
| `publication_status`  | `varchar(16)`  | No       | Allowed: `draft`, `published`, `suspended`              |
| `published_at`        | `timestamptz`  | Yes      | —                                                       |
| `version`             | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (slug)
- Check: `num_nonnulls(service_offering_id,test_offering_id,package_id) = 1`
- Index: (package_id), (service_offering_id), (test_offering_id), (workspace_id)

#### `offering_availability` — Availability

State: designed, no migration yet.

| Column                | Type          | Nullable | Reference / rule                                        |
| --------------------- | ------------- | -------- | ------------------------------------------------------- |
| `service_offering_id` | `uuid`        | No       | FK → `service_offerings.id`                             |
| `starts_at`           | `timestamptz` | No       | —                                                       |
| `ends_at`             | `timestamptz` | No       | —                                                       |
| `capacity`            | `integer`     | No       | —                                                       |
| `booked_count`        | `integer`     | No       | Default `0`                                             |
| `status`              | `varchar(16)` | No       | Allowed: `open`, `closed`                               |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- No overlapping times (starts_at, ends_at) for the same service_offering_id
- Check: `ends_at > starts_at and capacity > 0 and booked_count between 0 and capacity`
- Index: (service_offering_id)

#### `bookings` — Bookings

State: designed, no migration yet.

| Column                | Type          | Nullable | Reference / rule                                                       |
| --------------------- | ------------- | -------- | ---------------------------------------------------------------------- |
| `patient_id`          | `uuid`        | No       | FK → `patients.id`                                                     |
| `service_offering_id` | `uuid`        | No       | FK → `service_offerings.id`                                            |
| `availability_id`     | `uuid`        | Yes      | FK → `offering_availability.id`                                        |
| `order_item_id`       | `uuid`        | Yes      | FK → `access_order_items.id`                                           |
| `appointment_id`      | `uuid`        | Yes      | FK → `appointments.id`                                                 |
| `booked_by`           | `uuid`        | No       | FK → `users.id`                                                        |
| `status`              | `varchar(16)` | No       | Allowed: `requested`, `confirmed`, `completed`, `cancelled`, `no_show` |
| `cancelled_at`        | `timestamptz` | Yes      | —                                                                      |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused                |

**Constraints / indexes:**

- Unique (appointment_id) when appointment_id IS NOT NULL
- Unique (order_item_id) when (order_item_id IS NOT NULL) AND (status <> 'cancelled')
- Check: `(status = 'cancelled') = (cancelled_at is not null)`
- Index: (availability_id), (booked_by), (order_item_id), (patient_id), (service_offering_id)

#### `reservations` — Reservations

State: designed, no migration yet. Holds a place for a few minutes while the patient pays.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `availability_id` | `uuid`        | No       | FK → `offering_availability.id`                         |
| `booking_id`      | `uuid`        | Yes      | FK → `bookings.id`                                      |
| `held_by`         | `uuid`        | No       | FK → `users.id`                                         |
| `quantity`        | `integer`     | No       | —                                                       |
| `expires_at`      | `timestamptz` | No       | —                                                       |
| `status`          | `varchar(16)` | No       | Allowed: `held`, `used`, `released`, `expired`          |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (booking_id) when booking_id IS NOT NULL
- Check: `quantity > 0 and (status <> 'used' or booking_id is not null)`
- Index: (availability_id), (expires_at) when status = 'held', (held_by)

#### `access_orders` — Orders

State: designed, no migration yet.

| Column                | Type          | Nullable | Reference / rule                                                                                |
| --------------------- | ------------- | -------- | ----------------------------------------------------------------------------------------------- |
| `patient_id`          | `uuid`        | No       | FK → `patients.id`                                                                              |
| `workspace_id`        | `uuid`        | No       | FK → `workspaces.id`                                                                            |
| `order_number`        | `varchar(32)` | No       | —                                                                                               |
| `ordered_by`          | `uuid`        | No       | FK → `users.id`                                                                                 |
| `currency`            | `char(3)`     | No       | —                                                                                               |
| `status`              | `varchar(16)` | No       | Allowed: `draft`, `placed`, `accepted`, `completed`, `cancelled`                                |
| `ordered_at`          | `timestamptz` | Yes      | —                                                                                               |
| `cancelled_at`        | `timestamptz` | Yes      | —                                                                                               |
| `fulfilment_mode`     | `varchar(16)` | No       | Allowed: `on_site`, `pickup`, `home_delivery`, `home_collection`; Default `on_site`; New column |
| `delivery_address_id` | `uuid`        | Yes      | FK → `patient_addresses.id`; New column                                                         |
| `window_starts_at`    | `timestamptz` | Yes      | Delivery or sample-collection window; New column                                                |
| `window_ends_at`      | `timestamptz` | Yes      | New column                                                                                      |
| `contact_phone_e164`  | `varchar(16)` | Yes      | New column                                                                                      |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused                                         |

**Constraints / indexes:**

- Unique (id, currency)
- Unique (order_number)
- Check: `status in ('draft','cancelled') or ordered_at is not null`
- Index: (ordered_by), (patient_id), (workspace_id)
- Check: fulfilment_mode in ('home_delivery','home_collection') = (delivery_address_id is not null)

#### `access_order_items` — Orders

State: designed, no migration yet. The price is copied at the time of the order.

| Column                | Type           | Nullable | Reference / rule                          |
| --------------------- | -------------- | -------- | ----------------------------------------- |
| `order_id`            | `uuid`         | No       | FK → `access_orders.id`                   |
| `service_offering_id` | `uuid`         | Yes      | FK → `service_offerings.id`               |
| `test_offering_id`    | `uuid`         | Yes      | FK → `test_offerings.id`                  |
| `package_id`          | `uuid`         | Yes      | FK → `healthcare_packages.id`             |
| `description`         | `varchar(255)` | No       | —                                         |
| `quantity`            | `integer`      | No       | —                                         |
| `unit_minor`          | `bigint`       | No       | Smallest money unit (poisha); not below 0 |
| `discount_minor`      | `bigint`       | No       | Smallest money unit (poisha); not below 0 |
| `product_id`          | `uuid`         | Yes      | FK → `products.id`; New column            |

**Constraints / indexes:**

- Check: `num_nonnulls(service_offering_id,test_offering_id,package_id) = 1`
- Check: `quantity > 0 and discount_minor <= unit_minor * quantity`
- Index: (order_id), (package_id), (service_offering_id), (test_offering_id)

#### `fulfillment_events` — Fulfillment

State: designed, no migration yet.

| Column          | Type          | Nullable | Reference / rule                                                   |
| --------------- | ------------- | -------- | ------------------------------------------------------------------ |
| `order_item_id` | `uuid`        | No       | FK → `access_order_items.id`                                       |
| `event_type`    | `varchar(16)` | No       | Allowed: `accepted`, `started`, `completed`, `failed`, `cancelled` |
| `note`          | `text`        | Yes      | —                                                                  |
| `actor_id`      | `uuid`        | Yes      | FK → `users.id`                                                    |
| `occurred_at`   | `timestamptz` | No       | —                                                                  |

**Constraints / indexes:**

- Index: (actor_id), (order_item_id)
- Append only: the database refuses changes and deletion

#### `promotions` — Promotions

State: designed, no migration yet.

| Column          | Type            | Nullable | Reference / rule                                        |
| --------------- | --------------- | -------- | ------------------------------------------------------- |
| `workspace_id`  | `uuid`          | No       | FK → `workspaces.id`                                    |
| `code`          | `varchar(32)`   | No       | —                                                       |
| `title`         | `varchar(150)`  | No       | —                                                       |
| `discount_kind` | `varchar(16)`   | No       | Allowed: `percent`, `amount`                            |
| `percent_off`   | `numeric(18,6)` | Yes      | —                                                       |
| `amount_minor`  | `bigint`        | Yes      | Smallest money unit (poisha); not below 0               |
| `currency`      | `char(3)`       | Yes      | —                                                       |
| `starts_at`     | `timestamptz`   | No       | —                                                       |
| `ends_at`       | `timestamptz`   | No       | —                                                       |
| `usage_limit`   | `integer`       | Yes      | —                                                       |
| `used_count`    | `integer`       | No       | Default `0`                                             |
| `status`        | `varchar(16)`   | No       | Allowed: `draft`, `active`, `paused`, `ended`           |
| `version`       | `integer`       | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, code)
- Check: `ends_at > starts_at and used_count >= 0`
- Check: `used_count <= usage_limit`
- Check: `(discount_kind = 'percent') = (percent_off is not null) and (discount_kind = 'amount') = (amount_minor is not null) and (amount_minor is null) = (currency is null)`
- Check: `percent_off > 0 and percent_off <= 100`

#### `reviews` — Reviews

State: designed, no migration yet. Only after a completed visit or booking.

| Column                | Type          | Nullable | Reference / rule                                                      |
| --------------------- | ------------- | -------- | --------------------------------------------------------------------- |
| `appointment_id`      | `uuid`        | Yes      | FK → `appointments.id`                                                |
| `booking_id`          | `uuid`        | Yes      | FK → `bookings.id`                                                    |
| `author_id`           | `uuid`        | No       | FK → `users.id`                                                       |
| `rating`              | `smallint`    | No       | —                                                                     |
| `body`                | `text`        | Yes      | —                                                                     |
| `moderation_status`   | `varchar(16)` | No       | Allowed: `pending`, `published`, `rejected`                           |
| `moderated_by`        | `uuid`        | Yes      | FK → `users.id`                                                       |
| `provider_reply`      | `text`        | Yes      | —                                                                     |
| `provider_replied_at` | `timestamptz` | Yes      | —                                                                     |
| `display_anonymous`   | `boolean`     | No       | Default `false`; hides the author's name; New column                  |
| `professional_id`     | `uuid`        | Yes      | FK → `professionals.id`; copied from the visit for search; New column |
| `facility_id`         | `uuid`        | Yes      | FK → `healthcare_facilities.id`; New column                           |
| `service_offering_id` | `uuid`        | Yes      | FK → `service_offerings.id`; New column                               |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused               |

**Constraints / indexes:**

- Unique (appointment_id, author_id) when appointment_id IS NOT NULL
- Unique (booking_id, author_id) when booking_id IS NOT NULL
- Check: `num_nonnulls(appointment_id,booking_id) = 1 and rating between 1 and 5`
- Index: (author_id), (moderated_by)
- Index: (professional_id, moderation_status), (facility_id, moderation_status)

#### `review_reports` — Reviews

State: designed, no migration yet.

| Column        | Type          | Nullable | Reference / rule                                        |
| ------------- | ------------- | -------- | ------------------------------------------------------- |
| `review_id`   | `uuid`        | No       | FK → `reviews.id`                                       |
| `reported_by` | `uuid`        | No       | FK → `users.id`                                         |
| `reason_code` | `varchar(64)` | No       | —                                                       |
| `details`     | `text`        | Yes      | —                                                       |
| `status`      | `varchar(16)` | No       | Allowed: `open`, `upheld`, `dismissed`                  |
| `decided_by`  | `uuid`        | Yes      | FK → `users.id`                                         |
| `decided_at`  | `timestamptz` | Yes      | —                                                       |
| `version`     | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (review_id, reported_by)
- Check: `(status = 'open') = (decided_at is null)`
- Index: (decided_by), (reported_by)

#### `saved_providers` — Discovery

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. A person's saved doctors, places and services. Private to that person.

| Column                | Type   | Nullable | Reference / rule                |
| --------------------- | ------ | -------- | ------------------------------- |
| `user_id`             | `uuid` | No       | FK → `users.id`                 |
| `professional_id`     | `uuid` | Yes      | FK → `professionals.id`         |
| `facility_id`         | `uuid` | Yes      | FK → `healthcare_facilities.id` |
| `service_offering_id` | `uuid` | Yes      | FK → `service_offerings.id`     |

**Constraints / indexes:**

- Check: exactly one of professional_id, facility_id, service_offering_id
- Unique (user_id, professional_id), (user_id, facility_id), (user_id, service_offering_id)

#### `review_aspects` — Reviews

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Ratings by topic beside the overall rating.

| Column        | Type          | Nullable | Reference / rule                                                                               |
| ------------- | ------------- | -------- | ---------------------------------------------------------------------------------------------- |
| `review_id`   | `uuid`        | No       | FK → `reviews.id`                                                                              |
| `aspect_code` | `varchar(32)` | No       | Allowed: `wait_time`, `explanation`, `friendliness`, `value_for_money`, `cleanliness`, `staff` |
| `rating`      | `smallint`    | No       | 1 to 5                                                                                         |

**Constraints / indexes:**

- Primary key (review_id, aspect_code)
- Check: rating between 1 and 5

#### `promotion_redemptions` — Promotions

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Append only. `promotions.used_count` is checked against this table under a row lock.

| Column           | Type          | Nullable | Reference / rule                          |
| ---------------- | ------------- | -------- | ----------------------------------------- |
| `promotion_id`   | `uuid`        | No       | FK → `promotions.id`                      |
| `user_id`        | `uuid`        | No       | FK → `users.id`                           |
| `order_id`       | `uuid`        | Yes      | FK → `access_orders.id`                   |
| `booking_id`     | `uuid`        | Yes      | FK → `bookings.id`                        |
| `discount_minor` | `bigint`      | No       | Smallest money unit (poisha); not below 0 |
| `currency`       | `char(3)`     | No       | —                                         |
| `redeemed_at`    | `timestamptz` | No       | —                                         |
| `reversed_at`    | `timestamptz` | Yes      | Set when the order is cancelled           |

**Constraints / indexes:**

- Check: exactly one of order_id, booking_id
- Unique (promotion_id, order_id), (promotion_id, booking_id)
- Index: (promotion_id, user_id)

#### `order_prescriptions` — Orders

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Medicines that need a prescription are released only after a pharmacist accepts one.

| Column               | Type          | Nullable | Reference / rule                                              |
| -------------------- | ------------- | -------- | ------------------------------------------------------------- |
| `order_id`           | `uuid`        | No       | FK → `access_orders.id`                                       |
| `prescription_id`    | `uuid`        | Yes      | FK → `prescriptions.id`; a SwasthoLink prescription           |
| `document_id`        | `uuid`        | Yes      | FK → `documents.id`; an uploaded paper prescription           |
| `status`             | `varchar(16)` | No       | Allowed: `pending`, `accepted`, `rejected`; Default `pending` |
| `checked_by`         | `uuid`        | Yes      | FK → `users.id`; the pharmacist                               |
| `checked_at`         | `timestamptz` | Yes      | —                                                             |
| `reject_reason_code` | `varchar(64)` | Yes      | —                                                             |
| `version`            | `integer`     | No       | Goes up by one on every change; an old value is refused       |

**Constraints / indexes:**

- Check: exactly one of prescription_id, document_id
- Index: (order_id), (status, created_at)

#### `rating_summaries` — Reviews

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Rebuilt from published reviews when one changes; never edited by hand. Lets search sort by rating.

| Column                | Type           | Nullable | Reference / rule                         |
| --------------------- | -------------- | -------- | ---------------------------------------- |
| `professional_id`     | `uuid`         | Yes      | FK → `professionals.id`                  |
| `facility_id`         | `uuid`         | Yes      | FK → `healthcare_facilities.id`          |
| `service_offering_id` | `uuid`         | Yes      | FK → `service_offerings.id`              |
| `review_count`        | `integer`      | No       | Default `0`                              |
| `rating_average`      | `numeric(3,2)` | Yes      | —                                        |
| `rating_histogram`    | `integer[]`    | No       | Five counts, one per star                |
| `aspect_averages`     | `jsonb`        | Yes      | Average per `review_aspects.aspect_code` |
| `refreshed_at`        | `timestamptz`  | No       | —                                        |

**Constraints / indexes:**

- Check: exactly one of professional_id, facility_id, service_offering_id
- Unique (professional_id), (facility_id), (service_offering_id)
- Index: (rating_average)

### Finance

| Module                  | Tables                                                                                                                                  |
| ----------------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| ServicePricing          | `service_prices`                                                                                                                        |
| Estimates               | `estimates`, `estimate_items`                                                                                                           |
| Charges                 | `charges`                                                                                                                               |
| Billing                 | `billing_accounts`, `subscription_plans`, `subscriptions`, `subscription_members`                                                       |
| Invoicing               | `invoices`, `invoice_items`, `tax_rates`                                                                                                |
| Payments                | `payments`, `payment_provider_events`, `wallet_accounts`, `wallet_entries`, `referral_codes`, `referral_redemptions`, `payment_methods` |
| Refunds                 | `refunds`                                                                                                                               |
| Insurance               | `insurers`, `provider_insurance_acceptances`                                                                                            |
| Coverage                | `insurance_coverages`                                                                                                                   |
| Claims                  | `claims`, `claim_items`                                                                                                                 |
| Reimbursements          | `reimbursements`                                                                                                                        |
| Receivables             | read from `invoices` and `payments`                                                                                                     |
| Payables                | `payables`                                                                                                                              |
| Compensation            | `compensation_entries`                                                                                                                  |
| Commissions             | `commissions`                                                                                                                           |
| Settlements             | `settlements`, `settlement_items`                                                                                                       |
| Accounting              | `ledger_accounts`                                                                                                                       |
| Ledgers                 | `journal_entries`, `journal_lines`                                                                                                      |
| FinancialReconciliation | `financial_reconciliations`                                                                                                             |
| FinancialReporting      | `financial_report_runs`                                                                                                                 |

#### `service_prices` — ServicePricing

State: designed, no migration yet. The only place for prices. A new price closes the old one, so old invoices can always be explained. `healthcare_packages.price_minor` is copied here and then retired.

| Column                | Type          | Nullable | Reference / rule                                         |
| --------------------- | ------------- | -------- | -------------------------------------------------------- |
| `service_offering_id` | `uuid`        | Yes      | FK → `service_offerings.id`                              |
| `test_offering_id`    | `uuid`        | Yes      | FK → `test_offerings.id`                                 |
| `package_id`          | `uuid`        | Yes      | FK → `healthcare_packages.id`                            |
| `amount_minor`        | `bigint`      | No       | Smallest money unit (poisha); not below 0                |
| `currency`            | `char(3)`     | No       | —                                                        |
| `effective_from`      | `timestamptz` | No       | —                                                        |
| `effective_until`     | `timestamptz` | Yes      | —                                                        |
| `created_by`          | `uuid`        | No       | FK → `users.id`                                          |
| `product_id`          | `uuid`        | Yes      | FK → `products.id`; medicines and shop items; New column |

**Constraints / indexes:**

- No overlapping times (effective_from, effective_until) for the same COALESCE(service_offering_id, test_offering_id, package_id)
- Check: `num_nonnulls(service_offering_id,test_offering_id,package_id) = 1`
- Check: `effective_until > effective_from`
- Index: (created_by), (package_id), (service_offering_id), (test_offering_id)
- Check: exactly one of service_offering_id, test_offering_id, package_id, product_id

#### `estimates` — Estimates

State: designed, no migration yet.

| Column            | Type          | Nullable | Reference / rule                                            |
| ----------------- | ------------- | -------- | ----------------------------------------------------------- |
| `patient_id`      | `uuid`        | No       | FK → `patients.id`                                          |
| `workspace_id`    | `uuid`        | No       | FK → `workspaces.id`                                        |
| `estimate_number` | `varchar(32)` | No       | —                                                           |
| `currency`        | `char(3)`     | No       | —                                                           |
| `total_minor`     | `bigint`      | No       | Smallest money unit (poisha); not below 0                   |
| `expires_at`      | `timestamptz` | Yes      | —                                                           |
| `status`          | `varchar(16)` | No       | Allowed: `draft`, `sent`, `accepted`, `declined`, `expired` |
| `created_by`      | `uuid`        | No       | FK → `users.id`                                             |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused     |

**Constraints / indexes:**

- Unique (workspace_id, estimate_number)
- Index: (created_by), (patient_id)

#### `estimate_items` — Estimates

State: designed, no migration yet.

| Column        | Type            | Nullable | Reference / rule                          |
| ------------- | --------------- | -------- | ----------------------------------------- |
| `estimate_id` | `uuid`          | No       | FK → `estimates.id`                       |
| `description` | `varchar(255)`  | No       | —                                         |
| `quantity`    | `numeric(18,6)` | No       | —                                         |
| `unit_minor`  | `bigint`        | No       | Smallest money unit (poisha); not below 0 |
| `tax_minor`   | `bigint`        | No       | Smallest money unit (poisha); not below 0 |
| `line_minor`  | `bigint`        | No       | Smallest money unit (poisha); not below 0 |

**Constraints / indexes:**

- Check: `quantity > 0`
- Index: (estimate_id)

#### `charges` — Charges

State: designed, no migration yet. One test, order line or dispense can be charged once only.

| Column                     | Type            | Nullable | Reference / rule                                        |
| -------------------------- | --------------- | -------- | ------------------------------------------------------- |
| `patient_id`               | `uuid`          | No       | FK → `patients.id`                                      |
| `workspace_id`             | `uuid`          | No       | FK → `workspaces.id`                                    |
| `billing_account_id`       | `uuid`          | No       | FK → `billing_accounts.id`                              |
| `encounter_id`             | `uuid`          | Yes      | FK → `encounters.id`                                    |
| `stay_id`                  | `uuid`          | Yes      | FK → `inpatient_stays.id`                               |
| `order_item_id`            | `uuid`          | Yes      | FK → `access_order_items.id`                            |
| `diagnostic_order_item_id` | `uuid`          | Yes      | FK → `diagnostic_order_items.id`                        |
| `dispense_id`              | `uuid`          | Yes      | FK → `medication_dispenses.id`                          |
| `description`              | `varchar(255)`  | No       | —                                                       |
| `quantity`                 | `numeric(18,6)` | No       | —                                                       |
| `unit_minor`               | `bigint`        | No       | Smallest money unit (poisha); not below 0               |
| `amount_minor`             | `bigint`        | No       | Smallest money unit (poisha); not below 0               |
| `currency`                 | `char(3)`       | No       | —                                                       |
| `charged_at`               | `timestamptz`   | No       | —                                                       |
| `created_by`               | `uuid`          | No       | FK → `users.id`                                         |
| `status`                   | `varchar(16)`   | No       | Allowed: `open`, `invoiced`, `voided`                   |
| `void_reason_code`         | `varchar(64)`   | Yes      | —                                                       |
| `version`                  | `integer`       | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (id, currency)
- Unique (diagnostic_order_item_id) when (diagnostic_order_item_id IS NOT NULL) AND (status <> 'voided')
- Unique (dispense_id) when (dispense_id IS NOT NULL) AND (status <> 'voided')
- Unique (order_item_id) when (order_item_id IS NOT NULL) AND (status <> 'voided')
- Must match together: (billing_account_id, patient_id, workspace_id, currency) → billing_accounts (id, patient_id, workspace_id, currency)
- Check: `quantity > 0 and num_nonnulls(order_item_id,diagnostic_order_item_id,dispense_id) <= 1`
- Check: `status <> 'voided' or void_reason_code is not null`
- Index: (billing_account_id), (created_by), (diagnostic_order_item_id), (dispense_id), (encounter_id), (order_item_id), (patient_id), (stay_id), (workspace_id)

#### `billing_accounts` — Billing

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                                        |
| -------------- | ------------- | -------- | ------------------------------------------------------- |
| `patient_id`   | `uuid`        | No       | FK → `patients.id`                                      |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                    |
| `currency`     | `char(3)`     | No       | —                                                       |
| `status`       | `varchar(16)` | No       | Allowed: `active`, `closed`                             |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (id, currency)
- Unique (id, patient_id, workspace_id, currency)
- Unique (patient_id, workspace_id, currency)
- Index: (workspace_id)

#### `invoices` — Invoicing

State: designed, no migration yet. Lines and amounts cannot change after issue. Corrections use a credit note.

| Column                | Type          | Nullable | Reference / rule                                          |
| --------------------- | ------------- | -------- | --------------------------------------------------------- |
| `billing_account_id`  | `uuid`        | No       | FK → `billing_accounts.id`                                |
| `order_id`            | `uuid`        | Yes      | FK → `access_orders.id`                                   |
| `invoice_number`      | `varchar(32)` | No       | —                                                         |
| `invoice_type`        | `varchar(16)` | No       | Allowed: `invoice`, `credit_note`                         |
| `corrects_invoice_id` | `uuid`        | Yes      | FK → `invoices.id`                                        |
| `currency`            | `char(3)`     | No       | —                                                         |
| `subtotal_minor`      | `bigint`      | No       | Smallest money unit (poisha); not below 0                 |
| `discount_minor`      | `bigint`      | No       | Smallest money unit (poisha); not below 0                 |
| `tax_minor`           | `bigint`      | No       | Smallest money unit (poisha); not below 0                 |
| `total_minor`         | `bigint`      | No       | Smallest money unit (poisha); not below 0                 |
| `issued_at`           | `timestamptz` | Yes      | —                                                         |
| `due_at`              | `timestamptz` | Yes      | —                                                         |
| `voided_at`           | `timestamptz` | Yes      | —                                                         |
| `status`              | `varchar(16)` | No       | Allowed: `draft`, `issued`, `part_paid`, `paid`, `voided` |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused   |

**Constraints / indexes:**

- Unique (id, currency)
- Unique (invoice_number)
- Must match together: (billing_account_id, currency) → billing_accounts (id, currency)
- Check: `total_minor = subtotal_minor - discount_minor + tax_minor and discount_minor <= subtotal_minor`
- Check: `status in ('draft','voided') or issued_at is not null`
- Check: `(invoice_type = 'credit_note') = (corrects_invoice_id is not null)`
- Index: (billing_account_id, status), (corrects_invoice_id), (order_id)
- Issuing is refused unless the lines add up to the total
- Starts as a draft; after issue only its status fields may change

#### `invoice_items` — Invoicing

State: designed, no migration yet.

| Column           | Type            | Nullable | Reference / rule                          |
| ---------------- | --------------- | -------- | ----------------------------------------- |
| `invoice_id`     | `uuid`          | No       | FK → `invoices.id`                        |
| `charge_id`      | `uuid`          | Yes      | FK → `charges.id`                         |
| `position`       | `smallint`      | No       | —                                         |
| `description`    | `varchar(255)`  | No       | —                                         |
| `quantity`       | `numeric(18,6)` | No       | —                                         |
| `unit_minor`     | `bigint`        | No       | Smallest money unit (poisha); not below 0 |
| `discount_minor` | `bigint`        | No       | Smallest money unit (poisha); not below 0 |
| `tax_rate_id`    | `uuid`          | Yes      | FK → `tax_rates.id`                       |
| `tax_minor`      | `bigint`        | No       | Smallest money unit (poisha); not below 0 |
| `line_minor`     | `bigint`        | No       | Smallest money unit (poisha); not below 0 |

**Constraints / indexes:**

- Unique (invoice_id, "position")
- Unique (charge_id) when charge_id IS NOT NULL
- Check: `position > 0 and quantity > 0`
- Index: (tax_rate_id)
- Lines change only while the parent is a draft

#### `payments` — Payments

State: designed, no migration yet. Only the checked answer from the payment company can mark an online payment as succeeded. Card numbers are never stored.

| Column            | Type           | Nullable | Reference / rule                                             |
| ----------------- | -------------- | -------- | ------------------------------------------------------------ |
| `invoice_id`      | `uuid`         | No       | FK → `invoices.id`                                           |
| `currency`        | `char(3)`      | No       | —                                                            |
| `amount_minor`    | `bigint`       | No       | Smallest money unit (poisha); not below 0                    |
| `method`          | `varchar(16)`  | No       | Allowed: `card`, `mobile_money`, `bank`, `cash`, `insurance` |
| `gateway`         | `varchar(32)`  | Yes      | —                                                            |
| `gateway_ref`     | `varchar(190)` | Yes      | —                                                            |
| `idempotency_key` | `varchar(128)` | No       | —                                                            |
| `receipt_number`  | `varchar(32)`  | Yes      | —                                                            |
| `received_by`     | `uuid`         | Yes      | FK → `users.id`                                              |
| `status`          | `varchar(16)`  | No       | Allowed: `pending`, `succeeded`, `failed`, `cancelled`       |
| `paid_at`         | `timestamptz`  | Yes      | —                                                            |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused      |

**Constraints / indexes:**

- Unique (id, currency)
- Unique (idempotency_key)
- Unique (gateway, gateway_ref) when gateway_ref IS NOT NULL
- Unique (receipt_number) when receipt_number IS NOT NULL
- Must match together: (invoice_id, currency) → invoices (id, currency)
- Check: `amount_minor > 0 and (status = 'succeeded') = (paid_at is not null)`
- Check: `method not in ('cash','insurance') or received_by is not null`
- Check: `method not in ('card','mobile_money') or gateway is not null`
- Index: (invoice_id), (received_by)

#### `refunds` — Refunds

State: designed, no migration yet. The person who asks cannot approve. All refunds together may not pass the payment (checked with the payment row locked).

| Column            | Type           | Nullable | Reference / rule                                                                  |
| ----------------- | -------------- | -------- | --------------------------------------------------------------------------------- |
| `payment_id`      | `uuid`         | No       | FK → `payments.id`                                                                |
| `currency`        | `char(3)`      | No       | —                                                                                 |
| `amount_minor`    | `bigint`       | No       | Smallest money unit (poisha); not below 0                                         |
| `reason_code`     | `varchar(64)`  | No       | —                                                                                 |
| `requested_by`    | `uuid`         | No       | FK → `users.id`                                                                   |
| `approved_by`     | `uuid`         | Yes      | FK → `users.id`                                                                   |
| `approved_at`     | `timestamptz`  | Yes      | —                                                                                 |
| `gateway_ref`     | `varchar(190)` | Yes      | —                                                                                 |
| `idempotency_key` | `varchar(128)` | No       | —                                                                                 |
| `status`          | `varchar(16)`  | No       | Allowed: `requested`, `approved`, `declined`, `processing`, `succeeded`, `failed` |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused                           |

**Constraints / indexes:**

- Unique (idempotency_key)
- Must match together: (payment_id, currency) → payments (id, currency)
- Check: `amount_minor > 0 and approved_by <> requested_by`
- Check: `status not in ('approved','processing','succeeded') or (approved_by is not null and approved_at is not null)`
- Index: (approved_by), (payment_id), (requested_by)

#### `insurers` — Insurance

State: designed, no migration yet.

| Column               | Type           | Nullable | Reference / rule                                        |
| -------------------- | -------------- | -------- | ------------------------------------------------------- |
| `organization_id`    | `uuid`         | No       | FK → `organizations.id`                                 |
| `insurer_code`       | `varchar(64)`  | No       | —                                                       |
| `status`             | `varchar(16)`  | No       | Allowed: `active`, `inactive`                           |
| `claims_phone_e164`  | `varchar(16)`  | Yes      | New column                                              |
| `website_url`        | `varchar(500)` | Yes      | New column                                              |
| `cashless_supported` | `boolean`      | No       | Default `false`; New column                             |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (insurer_code)
- Unique (organization_id)

#### `insurance_coverages` — Coverage

State: designed, no migration yet.

| Column                       | Type           | Nullable | Reference / rule                                        |
| ---------------------------- | -------------- | -------- | ------------------------------------------------------- |
| `patient_id`                 | `uuid`         | No       | FK → `patients.id`                                      |
| `insurer_id`                 | `uuid`         | No       | FK → `insurers.id`                                      |
| `plan_name`                  | `varchar(200)` | Yes      | —                                                       |
| `member_reference_encrypted` | `text`         | No       | Encrypted before it is stored                           |
| `member_reference_digest`    | `char(64)`     | No       | Keyed hash, never the plain value                       |
| `valid_from`                 | `date`         | No       | —                                                       |
| `valid_until`                | `date`         | Yes      | —                                                       |
| `status`                     | `varchar(16)`  | No       | Allowed: `unverified`, `active`, `ended`                |
| `version`                    | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (insurer_id, member_reference_digest, patient_id)
- Check: `valid_until >= valid_from`
- Index: (patient_id)

#### `claims` — Claims

State: designed, no migration yet.

| Column           | Type          | Nullable | Reference / rule                                                                            |
| ---------------- | ------------- | -------- | ------------------------------------------------------------------------------------------- |
| `coverage_id`    | `uuid`        | No       | FK → `insurance_coverages.id`                                                               |
| `invoice_id`     | `uuid`        | No       | FK → `invoices.id`                                                                          |
| `claim_number`   | `varchar(32)` | No       | —                                                                                           |
| `currency`       | `char(3)`     | No       | —                                                                                           |
| `claimed_minor`  | `bigint`      | No       | Smallest money unit (poisha); not below 0                                                   |
| `approved_minor` | `bigint`      | Yes      | Smallest money unit (poisha); not below 0                                                   |
| `submitted_at`   | `timestamptz` | Yes      | —                                                                                           |
| `decided_at`     | `timestamptz` | Yes      | —                                                                                           |
| `decided_by`     | `uuid`        | Yes      | FK → `users.id`                                                                             |
| `status`         | `varchar(16)` | No       | Allowed: `draft`, `submitted`, `in_review`, `approved`, `part_approved`, `rejected`, `paid` |
| `rejection_code` | `varchar(64)` | Yes      | —                                                                                           |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused                                     |

**Constraints / indexes:**

- Unique (claim_number)
- Unique (id, currency)
- Unique (coverage_id, invoice_id) when status <> 'rejected'
- Must match together: (invoice_id, currency) → invoices (id, currency)
- Check: `approved_minor <= claimed_minor`
- Check: `status = 'draft' or submitted_at is not null`
- Index: (coverage_id), (decided_by), (invoice_id)

#### `claim_items` — Claims

State: designed, no migration yet.

| Column            | Type          | Nullable | Reference / rule                          |
| ----------------- | ------------- | -------- | ----------------------------------------- |
| `claim_id`        | `uuid`        | No       | FK → `claims.id`                          |
| `invoice_item_id` | `uuid`        | No       | FK → `invoice_items.id`                   |
| `claimed_minor`   | `bigint`      | No       | Smallest money unit (poisha); not below 0 |
| `approved_minor`  | `bigint`      | Yes      | Smallest money unit (poisha); not below 0 |
| `rejection_code`  | `varchar(64)` | Yes      | —                                         |

**Constraints / indexes:**

- Unique (claim_id, invoice_item_id)
- Check: `approved_minor <= claimed_minor`
- Index: (invoice_item_id)

#### `reimbursements` — Reimbursements

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                                        |
| -------------- | ------------- | -------- | ------------------------------------------------------- |
| `claim_id`     | `uuid`        | No       | FK → `claims.id`                                        |
| `payment_id`   | `uuid`        | Yes      | FK → `payments.id`                                      |
| `currency`     | `char(3)`     | No       | —                                                       |
| `amount_minor` | `bigint`      | No       | Smallest money unit (poisha); not below 0               |
| `status`       | `varchar(16)` | No       | Allowed: `expected`, `received`, `cancelled`            |
| `received_at`  | `timestamptz` | Yes      | —                                                       |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Must match together: (claim_id, currency) → claims (id, currency)
- Check: `amount_minor > 0`
- Check: `(status = 'received') = (received_at is not null)`
- Index: (claim_id), (payment_id)

#### `payables` — Payables

State: designed, no migration yet.

| Column              | Type          | Nullable | Reference / rule                                              |
| ------------------- | ------------- | -------- | ------------------------------------------------------------- |
| `workspace_id`      | `uuid`        | No       | FK → `workspaces.id`                                          |
| `counterparty_id`   | `uuid`        | No       | FK → `organizations.id`                                       |
| `purchase_order_id` | `uuid`        | Yes      | FK → `purchase_orders.id`                                     |
| `bill_reference`    | `varchar(64)` | No       | —                                                             |
| `amount_minor`      | `bigint`      | No       | Smallest money unit (poisha); not below 0                     |
| `paid_minor`        | `bigint`      | No       | Smallest money unit (poisha); not below 0; Default `0`        |
| `currency`          | `char(3)`     | No       | —                                                             |
| `due_at`            | `timestamptz` | Yes      | —                                                             |
| `approved_by`       | `uuid`        | Yes      | FK → `users.id`                                               |
| `status`            | `varchar(16)` | No       | Allowed: `open`, `approved`, `part_paid`, `paid`, `cancelled` |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused       |

**Constraints / indexes:**

- Unique (workspace_id, counterparty_id, bill_reference)
- Check: `paid_minor <= amount_minor and (status <> 'paid' or paid_minor = amount_minor)`
- Index: (approved_by), (counterparty_id), (purchase_order_id)

#### `compensation_entries` — Compensation

State: designed, no migration yet.

| Column          | Type          | Nullable | Reference / rule                                                           |
| --------------- | ------------- | -------- | -------------------------------------------------------------------------- |
| `membership_id` | `uuid`        | No       | FK → `memberships.id`                                                      |
| `period_start`  | `date`        | No       | —                                                                          |
| `period_end`    | `date`        | No       | —                                                                          |
| `component`     | `varchar(24)` | No       | Allowed: `salary`, `allowance`, `consultation_share`, `bonus`, `deduction` |
| `amount_minor`  | `bigint`      | No       | Smallest money unit (poisha); not below 0                                  |
| `currency`      | `char(3)`     | No       | —                                                                          |
| `approved_by`   | `uuid`        | Yes      | FK → `users.id`                                                            |
| `status`        | `varchar(16)` | No       | Allowed: `draft`, `approved`, `paid`, `cancelled`                          |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused                    |

**Constraints / indexes:**

- Check: `period_end >= period_start`
- Check: `status not in ('approved','paid') or approved_by is not null`
- Index: (approved_by), (membership_id)

#### `commissions` — Commissions

State: designed, no migration yet. The platform's own fee. Paying a doctor to send patients is not supported.

| Column           | Type            | Nullable | Reference / rule                                        |
| ---------------- | --------------- | -------- | ------------------------------------------------------- |
| `payment_id`     | `uuid`          | No       | FK → `payments.id`                                      |
| `beneficiary_id` | `uuid`          | No       | FK → `organizations.id`                                 |
| `rate_percent`   | `numeric(18,6)` | No       | —                                                       |
| `amount_minor`   | `bigint`        | No       | Smallest money unit (poisha); not below 0               |
| `currency`       | `char(3)`       | No       | —                                                       |
| `status`         | `varchar(16)`   | No       | Allowed: `accrued`, `settled`, `reversed`               |
| `version`        | `integer`       | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (payment_id, beneficiary_id)
- Must match together: (payment_id, currency) → payments (id, currency)
- Check: `rate_percent between 0 and 100`
- Index: (beneficiary_id)

#### `settlements` — Settlements

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `gateway`      | `varchar(32)`  | No       | —                                                       |
| `gateway_ref`  | `varchar(190)` | No       | —                                                       |
| `gross_minor`  | `bigint`       | No       | Smallest money unit (poisha); not below 0               |
| `fee_minor`    | `bigint`       | No       | Smallest money unit (poisha); not below 0               |
| `net_minor`    | `bigint`       | No       | Smallest money unit (poisha); not below 0               |
| `currency`     | `char(3)`      | No       | —                                                       |
| `period_start` | `date`         | No       | —                                                       |
| `period_end`   | `date`         | No       | —                                                       |
| `settled_at`   | `timestamptz`  | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `expected`, `received`, `reconciled`           |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (gateway, gateway_ref)
- Unique (id, currency)
- Check: `net_minor = gross_minor - fee_minor and period_end >= period_start`
- Index: (workspace_id)

#### `ledger_accounts` — Accounting

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                             |
| -------------- | -------------- | -------- | ------------------------------------------------------------ |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                         |
| `code`         | `varchar(32)`  | No       | —                                                            |
| `name`         | `varchar(150)` | No       | —                                                            |
| `account_type` | `varchar(16)`  | No       | Allowed: `asset`, `liability`, `equity`, `income`, `expense` |
| `currency`     | `char(3)`      | No       | —                                                            |
| `parent_id`    | `uuid`         | Yes      | FK → `ledger_accounts.id`                                    |
| `status`       | `varchar(16)`  | No       | Allowed: `active`, `closed`                                  |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused      |

**Constraints / indexes:**

- Unique (id, workspace_id, currency)
- Unique (workspace_id, code)
- Index: (parent_id)

#### `journal_entries` — Ledgers

State: designed, no migration yet. Posting is refused unless debit equals credit. A posted entry and its lines cannot change; a mistake is fixed with a reversing entry.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `entry_number` | `varchar(32)`  | No       | —                                                       |
| `currency`     | `char(3)`      | No       | —                                                       |
| `description`  | `varchar(255)` | No       | —                                                       |
| `source_type`  | `varchar(64)`  | Yes      | —                                                       |
| `source_id`    | `uuid`         | Yes      | —                                                       |
| `entry_date`   | `date`         | No       | —                                                       |
| `posted_at`    | `timestamptz`  | Yes      | —                                                       |
| `posted_by`    | `uuid`         | Yes      | FK → `users.id`                                         |
| `reverses_id`  | `uuid`         | Yes      | FK → `journal_entries.id`                               |
| `status`       | `varchar(16)`  | No       | Allowed: `draft`, `posted`                              |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (id, workspace_id, currency)
- Unique (workspace_id, entry_number)
- Unique (reverses_id) when reverses_id IS NOT NULL
- Unique (source_type, source_id) when (source_id IS NOT NULL) AND (reverses_id IS NULL)
- Check: `(status = 'posted') = (posted_at is not null) and (posted_at is null) = (posted_by is null)`
- Index: (posted_by)
- Posting is refused unless debit equals credit
- Starts as a draft; after issue only its status fields may change

#### `journal_lines` — Ledgers

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                          |
| -------------- | -------------- | -------- | ----------------------------------------- |
| `journal_id`   | `uuid`         | No       | FK → `journal_entries.id`                 |
| `account_id`   | `uuid`         | No       | FK → `ledger_accounts.id`                 |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                      |
| `currency`     | `char(3)`      | No       | —                                         |
| `debit_minor`  | `bigint`       | No       | Smallest money unit (poisha); not below 0 |
| `credit_minor` | `bigint`       | No       | Smallest money unit (poisha); not below 0 |
| `memo`         | `varchar(255)` | Yes      | —                                         |

**Constraints / indexes:**

- Must match together: (account_id, workspace_id, currency) → ledger_accounts (id, workspace_id, currency)
- Must match together: (journal_id, workspace_id, currency) → journal_entries (id, workspace_id, currency)
- Check: `(debit_minor = 0) <> (credit_minor = 0)`
- Index: (account_id), (journal_id), (workspace_id)
- Lines change only while the parent is a draft

#### `financial_reconciliations` — FinancialReconciliation

State: designed, no migration yet.

| Column           | Type          | Nullable | Reference / rule                                        |
| ---------------- | ------------- | -------- | ------------------------------------------------------- |
| `workspace_id`   | `uuid`        | No       | FK → `workspaces.id`                                    |
| `settlement_id`  | `uuid`        | Yes      | FK → `settlements.id`                                   |
| `period_start`   | `date`        | No       | —                                                       |
| `period_end`     | `date`        | No       | —                                                       |
| `expected_minor` | `bigint`      | No       | —                                                       |
| `actual_minor`   | `bigint`      | No       | —                                                       |
| `currency`       | `char(3)`     | No       | —                                                       |
| `prepared_by`    | `uuid`        | No       | FK → `users.id`                                         |
| `reviewed_by`    | `uuid`        | Yes      | FK → `users.id`                                         |
| `reviewed_at`    | `timestamptz` | Yes      | —                                                       |
| `notes`          | `text`        | Yes      | —                                                       |
| `status`         | `varchar(16)` | No       | Allowed: `open`, `matched`, `different`, `closed`       |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `period_end >= period_start and reviewed_by <> prepared_by`
- Index: (prepared_by), (reviewed_by), (settlement_id), (workspace_id)

#### `financial_report_runs` — FinancialReporting

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                                    |
| -------------- | ------------- | -------- | --------------------------------------------------- |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                |
| `requested_by` | `uuid`        | No       | FK → `users.id`                                     |
| `report_type`  | `varchar(64)` | No       | —                                                   |
| `period_start` | `date`        | No       | —                                                   |
| `period_end`   | `date`        | No       | —                                                   |
| `document_id`  | `uuid`        | Yes      | FK → `documents.id`                                 |
| `status`       | `varchar(16)` | No       | Allowed: `queued`, `running`, `completed`, `failed` |
| `finished_at`  | `timestamptz` | Yes      | —                                                   |
| `error_code`   | `varchar(64)` | Yes      | —                                                   |

**Constraints / indexes:**

- Check: `period_end >= period_start`
- Index: (document_id), (requested_by), (workspace_id)

#### `tax_rates` — Invoicing

State: designed, no migration yet. An accountant must confirm the rates and which health services are exempt.

| Column            | Type            | Nullable | Reference / rule             |
| ----------------- | --------------- | -------- | ---------------------------- |
| `code`            | `varchar(32)`   | No       | —                            |
| `name`            | `varchar(120)`  | No       | —                            |
| `rate_percent`    | `numeric(18,6)` | No       | —                            |
| `effective_from`  | `date`          | No       | —                            |
| `effective_until` | `date`          | Yes      | —                            |
| `status`          | `varchar(16)`   | No       | Allowed: `active`, `retired` |

**Constraints / indexes:**

- Unique (code, effective_from)
- Check: `rate_percent between 0 and 100`
- Check: `effective_until >= effective_from`

#### `payment_provider_events` — Payments

State: designed, no migration yet.

| Column              | Type           | Nullable | Reference / rule                                       |
| ------------------- | -------------- | -------- | ------------------------------------------------------ |
| `gateway`           | `varchar(32)`  | No       | —                                                      |
| `event_ref`         | `varchar(190)` | No       | —                                                      |
| `payment_id`        | `uuid`         | Yes      | FK → `payments.id`                                     |
| `event_type`        | `varchar(64)`  | No       | —                                                      |
| `signature_valid`   | `boolean`      | No       | Default `false`                                        |
| `payload_digest`    | `char(64)`     | No       | —                                                      |
| `occurred_at`       | `timestamptz`  | No       | —                                                      |
| `processed_outcome` | `varchar(16)`  | No       | Allowed: `applied`, `duplicate`, `ignored`, `rejected` |

**Constraints / indexes:**

- Unique (gateway, event_ref)
- Index: (payment_id)
- Append only: the database refuses changes and deletion

#### `settlement_items` — Settlements

State: designed, no migration yet.

| Column          | Type      | Nullable | Reference / rule      |
| --------------- | --------- | -------- | --------------------- |
| `settlement_id` | `uuid`    | No       | FK → `settlements.id` |
| `payment_id`    | `uuid`    | Yes      | FK → `payments.id`    |
| `refund_id`     | `uuid`    | Yes      | FK → `refunds.id`     |
| `currency`      | `char(3)` | No       | —                     |
| `signed_minor`  | `bigint`  | No       | —                     |

**Constraints / indexes:**

- Unique (payment_id) when payment_id IS NOT NULL
- Unique (refund_id) when refund_id IS NOT NULL
- Must match together: (settlement_id, currency) → settlements (id, currency)
- Check: `num_nonnulls(payment_id,refund_id) = 1 and (payment_id is null) = (signed_minor < 0) and signed_minor <> 0`
- Index: (settlement_id)

#### `provider_insurance_acceptances` — Insurance

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Which insurers a provider accepts; feeds the insurance filter.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `insurer_id`   | `uuid`         | No       | FK → `insurers.id`                                      |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `facility_id`  | `uuid`         | Yes      | FK → `healthcare_facilities.id`                         |
| `plan_name`    | `varchar(150)` | Yes      | Empty = all plans of the insurer                        |
| `cashless`     | `boolean`      | No       | Default `false`                                         |
| `valid_from`   | `date`         | No       | —                                                       |
| `valid_until`  | `date`         | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `active`, `ended`; Default `active`            |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (insurer_id, status), (workspace_id, facility_id)

#### `subscription_plans` — Billing

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Health membership plans: family plans, yearly check-up plans, corporate plans.

| Column           | Type           | Nullable | Reference / rule                                              |
| ---------------- | -------------- | -------- | ------------------------------------------------------------- |
| `workspace_id`   | `uuid`         | Yes      | FK → `workspaces.id`; empty = a platform plan                 |
| `code`           | `varchar(64)`  | No       | —                                                             |
| `name`           | `varchar(150)` | No       | —                                                             |
| `description`    | `text`         | Yes      | —                                                             |
| `price_minor`    | `bigint`       | No       | Smallest money unit (poisha); not below 0                     |
| `currency`       | `char(3)`      | No       | —                                                             |
| `billing_period` | `varchar(16)`  | No       | Allowed: `month`, `quarter`, `year`                           |
| `max_members`    | `smallint`     | No       | Default `1`; more for family plans                            |
| `benefits`       | `jsonb`        | Yes      | Benefit parameters, for example free consultations per period |
| `status`         | `varchar(16)`  | No       | Allowed: `draft`, `active`, `retired`; Default `draft`        |
| `version`        | `integer`      | No       | Goes up by one on every change; an old value is refused       |

**Constraints / indexes:**

- Unique (workspace_id, code)

#### `subscriptions` — Billing

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column               | Type          | Nullable | Reference / rule                                                                    |
| -------------------- | ------------- | -------- | ----------------------------------------------------------------------------------- |
| `plan_id`            | `uuid`        | No       | FK → `subscription_plans.id`                                                        |
| `payer_user_id`      | `uuid`        | No       | FK → `users.id`                                                                     |
| `billing_account_id` | `uuid`        | Yes      | FK → `billing_accounts.id`; for a company payer                                     |
| `starts_on`          | `date`        | No       | —                                                                                   |
| `ends_on`            | `date`        | No       | —                                                                                   |
| `auto_renew`         | `boolean`     | No       | Default `false`                                                                     |
| `status`             | `varchar(16)` | No       | Allowed: `pending`, `active`, `past_due`, `cancelled`, `expired`; Default `pending` |
| `cancelled_at`       | `timestamptz` | Yes      | —                                                                                   |
| `version`            | `integer`     | No       | Goes up by one on every change; an old value is refused                             |

**Constraints / indexes:**

- Check: ends_on > starts_on
- Index: (payer_user_id, status), (plan_id, status)

#### `subscription_members` — Billing

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Who a plan covers. Never more active rows than `subscription_plans.max_members`.

| Column            | Type          | Nullable | Reference / rule        |
| ----------------- | ------------- | -------- | ----------------------- |
| `subscription_id` | `uuid`        | No       | FK → `subscriptions.id` |
| `patient_id`      | `uuid`        | No       | FK → `patients.id`      |
| `added_at`        | `timestamptz` | No       | —                       |
| `removed_at`      | `timestamptz` | Yes      | —                       |

**Constraints / indexes:**

- Unique (subscription_id, patient_id)
- Index: (patient_id)

#### `wallet_accounts` — Payments

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Non-cash credit only (refunds, rewards); it cannot be topped up or cashed out, so it is not stored e-money. The balance is the sum of its entries.

| Column     | Type          | Nullable | Reference / rule                                        |
| ---------- | ------------- | -------- | ------------------------------------------------------- |
| `user_id`  | `uuid`        | No       | FK → `users.id`                                         |
| `currency` | `char(3)`     | No       | Default `BDT`                                           |
| `status`   | `varchar(16)` | No       | Allowed: `active`, `frozen`, `closed`; Default `active` |
| `version`  | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (user_id, currency)

#### `wallet_entries` — Payments

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Append only. A spend never makes the balance negative (checked under a row lock).

| Column            | Type           | Nullable | Reference / rule                                             |
| ----------------- | -------------- | -------- | ------------------------------------------------------------ |
| `wallet_id`       | `uuid`         | No       | FK → `wallet_accounts.id`                                    |
| `amount_minor`    | `bigint`       | No       | Signed: credit above 0, spend below 0                        |
| `currency`        | `char(3)`      | No       | —                                                            |
| `reason`          | `varchar(16)`  | No       | Allowed: `refund`, `reward`, `spend`, `expiry`, `adjustment` |
| `refund_id`       | `uuid`         | Yes      | FK → `refunds.id`                                            |
| `payment_id`      | `uuid`         | Yes      | FK → `payments.id`                                           |
| `expires_at`      | `timestamptz`  | Yes      | —                                                            |
| `idempotency_key` | `varchar(100)` | No       | —                                                            |
| `created_by`      | `uuid`         | Yes      | FK → `users.id`                                              |

**Constraints / indexes:**

- Unique (wallet_id, idempotency_key)
- Check: amount_minor <> 0
- Index: (wallet_id, created_at)

#### `referral_codes` — Payments

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column    | Type          | Nullable | Reference / rule                                |
| --------- | ------------- | -------- | ----------------------------------------------- |
| `user_id` | `uuid`        | No       | FK → `users.id`                                 |
| `code`    | `varchar(32)` | No       | —                                               |
| `status`  | `varchar(16)` | No       | Allowed: `active`, `disabled`; Default `active` |

**Constraints / indexes:**

- Unique (code)
- Unique (user_id)

#### `referral_redemptions` — Payments

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Append only. A person cannot use their own code.

| Column             | Type          | Nullable | Reference / rule                                |
| ------------------ | ------------- | -------- | ----------------------------------------------- |
| `referral_code_id` | `uuid`        | No       | FK → `referral_codes.id`                        |
| `referred_user_id` | `uuid`        | No       | FK → `users.id`                                 |
| `qualified_at`     | `timestamptz` | Yes      | When the new user completed the qualifying step |
| `reward_entry_id`  | `uuid`        | Yes      | FK → `wallet_entries.id`                        |

**Constraints / indexes:**

- Unique (referred_user_id)
- Index: (referral_code_id)

#### `payment_methods` — Payments

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Saved payment methods for one-tap payment (bKash tokenized agreement, card token). Never stores card numbers.

| Column            | Type          | Nullable | Reference / rule                                                  |
| ----------------- | ------------- | -------- | ----------------------------------------------------------------- |
| `user_id`         | `uuid`        | No       | FK → `users.id`                                                   |
| `gateway`         | `varchar(32)` | No       | Allowed: `bkash`, `nagad`, `rocket`, `sslcommerz`, `card_gateway` |
| `token_encrypted` | `text`        | No       | The gateway's agreement or card token; never a card number or PIN |
| `display_label`   | `varchar(64)` | No       | For example `bKash ••••4821` or `Visa ••••1234`                   |
| `expires_on`      | `date`        | Yes      | —                                                                 |
| `is_default`      | `boolean`     | No       | Default `false`                                                   |
| `status`          | `varchar(16)` | No       | Allowed: `active`, `revoked`, `expired`; Default `active`         |
| `revoked_at`      | `timestamptz` | Yes      | —                                                                 |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused           |

**Constraints / indexes:**

- Unique (user_id) where is_default and status = 'active'
- Index: (user_id, status)

### SupplyChain

| Module         | Tables                                                                   |
| -------------- | ------------------------------------------------------------------------ |
| ProductCatalog | `products`                                                               |
| Inventory      | `stock_movements`, `stock_balances`, `stock_counts`, `stock_count_items` |
| Batches        | `product_batches`                                                        |
| Warehouses     | `warehouses`                                                             |
| Suppliers      | `suppliers`                                                              |
| Procurement    | `procurement_cases`                                                      |
| Requisitions   | `requisitions`, `requisition_items`                                      |
| PurchaseOrders | `purchase_orders`, `purchase_order_items`                                |
| Receiving      | `receipts`, `receipt_items`                                              |
| StockTransfers | `stock_transfers`, `stock_transfer_items`                                |
| Distribution   | `distribution_orders`, `distribution_items`                              |
| Returns        | `stock_returns`                                                          |
| Recalls        | `product_recalls`                                                        |

#### `products` — ProductCatalog

State: in the code today. An empty workspace means the shared catalogue. The unit, category and medicine are fixed once the product has a batch.

| Column                | Type           | Nullable | Reference / rule                                                   |
| --------------------- | -------------- | -------- | ------------------------------------------------------------------ |
| `workspace_id`        | `uuid`         | Yes      | FK → `workspaces.id`                                               |
| `medication_id`       | `uuid`         | Yes      | FK → `medication_catalog.id`                                       |
| `code`                | `varchar(64)`  | No       | —                                                                  |
| `name`                | `varchar(255)` | No       | —                                                                  |
| `category`            | `varchar(16)`  | No       | Allowed: `medicine`, `consumable`, `equipment`, `reagent`, `other` |
| `unit`                | `varchar(32)`  | No       | —                                                                  |
| `requires_batch`      | `boolean`      | No       | Default `false`                                                    |
| `requires_cold_chain` | `boolean`      | No       | Default `false`                                                    |
| `status`              | `varchar(16)`  | No       | Allowed: `active`, `retired`                                       |
| `version`             | `integer`      | No       | Goes up by one on every change; an old value is refused            |

**Constraints / indexes:**

- Unique (workspace_id, code), empty values count as equal
- Check: category <> 'medicine' or requires_batch
- Index: (medication_id)

#### `warehouses` — Warehouses

State: in the code today.

| Column           | Type           | Nullable | Reference / rule                                        |
| ---------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`   | `uuid`         | No       | FK → `workspaces.id`                                    |
| `facility_id`    | `uuid`         | Yes      | FK → `healthcare_facilities.id`                         |
| `code`           | `varchar(32)`  | No       | —                                                       |
| `name`           | `varchar(150)` | No       | —                                                       |
| `warehouse_type` | `varchar(16)`  | No       | Allowed: `main`, `pharmacy`, `ward`, `cold_store`       |
| `status`         | `varchar(16)`  | No       | Allowed: `active`, `closed`                             |
| `version`        | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, code)
- Index: (facility_id)

#### `product_batches` — Batches

State: in the code today. `expired` is not set by anything: the date decides.

| Column            | Type           | Nullable | Reference / rule                                          |
| ----------------- | -------------- | -------- | --------------------------------------------------------- |
| `product_id`      | `uuid`         | No       | FK → `products.id`                                        |
| `lot_number`      | `varchar(64)`  | No       | —                                                         |
| `manufacturer`    | `varchar(200)` | Yes      | —                                                         |
| `manufactured_on` | `date`         | Yes      | —                                                         |
| `expires_on`      | `date`         | Yes      | —                                                         |
| `status`          | `varchar(16)`  | No       | Allowed: `available`, `quarantine`, `recalled`, `expired` |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused   |

**Constraints / indexes:**

- Unique (product_id, lot_number, manufacturer), empty values count as equal
- Check: expires_on > manufactured_on
- Index: (expires_on)

#### `stock_movements` — Inventory

State: in the code today. The true history of stock. A mistake is corrected with a new movement.

| Column            | Type            | Nullable | Reference / rule                                                                                                  |
| ----------------- | --------------- | -------- | ----------------------------------------------------------------------------------------------------------------- |
| `warehouse_id`    | `uuid`          | No       | FK → `warehouses.id`                                                                                              |
| `batch_id`        | `uuid`          | No       | FK → `product_batches.id`                                                                                         |
| `quantity_delta`  | `numeric(18,6)` | No       | —                                                                                                                 |
| `movement_type`   | `varchar(16)`   | No       | Allowed: `receipt`, `dispense`, `transfer_out`, `transfer_in`, `distribution`, `return`, `adjustment`, `disposal` |
| `reason_code`     | `varchar(64)`   | Yes      | —                                                                                                                 |
| `source_type`     | `varchar(64)`   | Yes      | —                                                                                                                 |
| `source_id`       | `uuid`          | Yes      | —                                                                                                                 |
| `moved_by`        | `uuid`          | No       | FK → `users.id`                                                                                                   |
| `occurred_at`     | `timestamptz`   | No       | —                                                                                                                 |
| `idempotency_key` | `varchar(128)`  | No       | —                                                                                                                 |

**Constraints / indexes:**

- Unique (warehouse_id, idempotency_key)
- Check: quantity_delta <> 0
- Check: movement_type not in ('adjustment','disposal') or reason_code is not null
- Index: (batch_id, occurred_at), (moved_by)
- Each new row updates `stock_balances`
- the service refuses to receive or dispense a recalled, blocked or expired batch
- Append only: the database refuses changes and deletion

#### `suppliers` — Suppliers

State: designed, no migration yet.

| Column               | Type           | Nullable | Reference / rule                                        |
| -------------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`       | `uuid`         | No       | FK → `workspaces.id`                                    |
| `organization_id`    | `uuid`         | Yes      | FK → `organizations.id`                                 |
| `name`               | `varchar(200)` | No       | —                                                       |
| `supplier_code`      | `varchar(64)`  | No       | —                                                       |
| `phone_e164`         | `varchar(16)`  | Yes      | International form, +8801…                              |
| `email`              | `varchar(254)` | Yes      | —                                                       |
| `license_number`     | `varchar(64)`  | Yes      | —                                                       |
| `license_expires_on` | `date`         | Yes      | —                                                       |
| `status`             | `varchar(16)`  | No       | Allowed: `pending`, `approved`, `suspended`             |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, supplier_code)
- Index: (organization_id)

#### `procurement_cases` — Procurement

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `case_number`  | `varchar(32)`  | No       | —                                                       |
| `title`        | `varchar(200)` | No       | —                                                       |
| `requested_by` | `uuid`         | No       | FK → `users.id`                                         |
| `status`       | `varchar(16)`  | No       | Allowed: `open`, `ordered`, `completed`, `cancelled`    |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, case_number)
- Index: (requested_by)

#### `requisitions` — Requisitions

State: designed, no migration yet.

| Column               | Type          | Nullable | Reference / rule                                                              |
| -------------------- | ------------- | -------- | ----------------------------------------------------------------------------- |
| `case_id`            | `uuid`        | Yes      | FK → `procurement_cases.id`                                                   |
| `workspace_id`       | `uuid`        | No       | FK → `workspaces.id`                                                          |
| `warehouse_id`       | `uuid`        | No       | FK → `warehouses.id`                                                          |
| `requisition_number` | `varchar(32)` | No       | —                                                                             |
| `requested_by`       | `uuid`        | No       | FK → `users.id`                                                               |
| `needed_on`          | `date`        | Yes      | —                                                                             |
| `approved_by`        | `uuid`        | Yes      | FK → `users.id`                                                               |
| `approved_at`        | `timestamptz` | Yes      | —                                                                             |
| `status`             | `varchar(16)` | No       | Allowed: `draft`, `submitted`, `approved`, `declined`, `ordered`, `cancelled` |
| `version`            | `integer`     | No       | Goes up by one on every change; an old value is refused                       |

**Constraints / indexes:**

- Unique (workspace_id, requisition_number)
- Check: `approved_by <> requested_by and (status not in ('approved','ordered') or approved_by is not null)`
- Index: (approved_by), (case_id), (requested_by), (warehouse_id)

#### `requisition_items` — Requisitions

State: designed, no migration yet.

| Column           | Type            | Nullable | Reference / rule       |
| ---------------- | --------------- | -------- | ---------------------- |
| `requisition_id` | `uuid`          | No       | FK → `requisitions.id` |
| `product_id`     | `uuid`          | No       | FK → `products.id`     |
| `quantity`       | `numeric(18,6)` | No       | —                      |
| `note`           | `varchar(255)`  | Yes      | —                      |

**Constraints / indexes:**

- Unique (requisition_id, product_id)
- Check: `quantity > 0`
- Index: (product_id)

#### `purchase_orders` — PurchaseOrders

State: designed, no migration yet.

| Column           | Type          | Nullable | Reference / rule                                                               |
| ---------------- | ------------- | -------- | ------------------------------------------------------------------------------ |
| `workspace_id`   | `uuid`        | No       | FK → `workspaces.id`                                                           |
| `case_id`        | `uuid`        | Yes      | FK → `procurement_cases.id`                                                    |
| `requisition_id` | `uuid`        | Yes      | FK → `requisitions.id`                                                         |
| `supplier_id`    | `uuid`        | No       | FK → `suppliers.id`                                                            |
| `order_number`   | `varchar(32)` | No       | —                                                                              |
| `currency`       | `char(3)`     | No       | —                                                                              |
| `total_minor`    | `bigint`      | No       | Smallest money unit (poisha); not below 0                                      |
| `ordered_by`     | `uuid`        | No       | FK → `users.id`                                                                |
| `approved_by`    | `uuid`        | Yes      | FK → `users.id`                                                                |
| `ordered_at`     | `timestamptz` | Yes      | —                                                                              |
| `expected_on`    | `date`        | Yes      | —                                                                              |
| `status`         | `varchar(16)` | No       | Allowed: `draft`, `approved`, `sent`, `part_received`, `received`, `cancelled` |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused                        |

**Constraints / indexes:**

- Unique (workspace_id, order_number)
- Check: `approved_by <> ordered_by and (status in ('draft','cancelled') or approved_by is not null)`
- Index: (approved_by), (case_id), (ordered_by), (requisition_id), (supplier_id)

#### `purchase_order_items` — PurchaseOrders

State: designed, no migration yet.

| Column              | Type            | Nullable | Reference / rule                          |
| ------------------- | --------------- | -------- | ----------------------------------------- |
| `purchase_order_id` | `uuid`          | No       | FK → `purchase_orders.id`                 |
| `product_id`        | `uuid`          | No       | FK → `products.id`                        |
| `quantity`          | `numeric(18,6)` | No       | —                                         |
| `unit_minor`        | `bigint`        | No       | Smallest money unit (poisha); not below 0 |
| `received_quantity` | `numeric(18,6)` | No       | Default `0`                               |

**Constraints / indexes:**

- Unique (purchase_order_id, product_id)
- Check: `quantity > 0 and received_quantity >= 0`
- Index: (product_id)

#### `receipts` — Receiving

State: designed, no migration yet.

| Column                 | Type          | Nullable | Reference / rule                                        |
| ---------------------- | ------------- | -------- | ------------------------------------------------------- |
| `purchase_order_id`    | `uuid`        | No       | FK → `purchase_orders.id`                               |
| `warehouse_id`         | `uuid`        | No       | FK → `warehouses.id`                                    |
| `receipt_number`       | `varchar(32)` | No       | —                                                       |
| `supplier_invoice_ref` | `varchar(64)` | Yes      | —                                                       |
| `received_by`          | `uuid`        | No       | FK → `users.id`                                         |
| `received_at`          | `timestamptz` | No       | —                                                       |
| `status`               | `varchar(16)` | No       | Allowed: `draft`, `accepted`, `rejected`                |
| `version`              | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (warehouse_id, receipt_number)
- Index: (purchase_order_id), (received_by)

#### `receipt_items` — Receiving

State: designed, no migration yet.

| Column                   | Type            | Nullable | Reference / rule               |
| ------------------------ | --------------- | -------- | ------------------------------ |
| `receipt_id`             | `uuid`          | No       | FK → `receipts.id`             |
| `purchase_order_item_id` | `uuid`          | No       | FK → `purchase_order_items.id` |
| `batch_id`               | `uuid`          | No       | FK → `product_batches.id`      |
| `quantity`               | `numeric(18,6)` | No       | —                              |
| `rejected_quantity`      | `numeric(18,6)` | No       | Default `0`                    |
| `movement_id`            | `uuid`          | Yes      | FK → `stock_movements.id`      |

**Constraints / indexes:**

- Unique (receipt_id, purchase_order_item_id, batch_id)
- Check: `quantity >= 0 and rejected_quantity >= 0 and quantity + rejected_quantity > 0`
- Index: (batch_id), (movement_id), (purchase_order_item_id)

#### `stock_transfers` — StockTransfers

State: designed, no migration yet.

| Column              | Type          | Nullable | Reference / rule                                        |
| ------------------- | ------------- | -------- | ------------------------------------------------------- |
| `from_warehouse_id` | `uuid`        | No       | FK → `warehouses.id`                                    |
| `to_warehouse_id`   | `uuid`        | No       | FK → `warehouses.id`                                    |
| `transfer_number`   | `varchar(32)` | No       | —                                                       |
| `requested_by`      | `uuid`        | No       | FK → `users.id`                                         |
| `sent_at`           | `timestamptz` | Yes      | —                                                       |
| `received_at`       | `timestamptz` | Yes      | —                                                       |
| `received_by`       | `uuid`        | Yes      | FK → `users.id`                                         |
| `status`            | `varchar(16)` | No       | Allowed: `draft`, `sent`, `received`, `cancelled`       |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (from_warehouse_id, transfer_number)
- Check: `from_warehouse_id <> to_warehouse_id`
- Index: (received_by), (requested_by), (to_warehouse_id)

#### `stock_transfer_items` — StockTransfers

State: designed, no migration yet.

| Column              | Type            | Nullable | Reference / rule          |
| ------------------- | --------------- | -------- | ------------------------- |
| `transfer_id`       | `uuid`          | No       | FK → `stock_transfers.id` |
| `batch_id`          | `uuid`          | No       | FK → `product_batches.id` |
| `quantity`          | `numeric(18,6)` | No       | —                         |
| `received_quantity` | `numeric(18,6)` | Yes      | —                         |

**Constraints / indexes:**

- Unique (transfer_id, batch_id)
- Check: `quantity > 0`
- Check: `received_quantity between 0 and quantity`
- Index: (batch_id)

#### `distribution_orders` — Distribution

State: designed, no migration yet.

| Column          | Type          | Nullable | Reference / rule                                                     |
| --------------- | ------------- | -------- | -------------------------------------------------------------------- |
| `warehouse_id`  | `uuid`        | No       | FK → `warehouses.id`                                                 |
| `recipient_id`  | `uuid`        | No       | FK → `organizations.id`                                              |
| `order_number`  | `varchar(32)` | No       | —                                                                    |
| `requested_by`  | `uuid`        | No       | FK → `users.id`                                                      |
| `dispatched_at` | `timestamptz` | Yes      | —                                                                    |
| `delivered_at`  | `timestamptz` | Yes      | —                                                                    |
| `status`        | `varchar(16)` | No       | Allowed: `draft`, `approved`, `dispatched`, `delivered`, `cancelled` |
| `version`       | `integer`     | No       | Goes up by one on every change; an old value is refused              |

**Constraints / indexes:**

- Unique (warehouse_id, order_number)
- Index: (recipient_id), (requested_by)

#### `distribution_items` — Distribution

State: designed, no migration yet.

| Column            | Type            | Nullable | Reference / rule              |
| ----------------- | --------------- | -------- | ----------------------------- |
| `distribution_id` | `uuid`          | No       | FK → `distribution_orders.id` |
| `batch_id`        | `uuid`          | No       | FK → `product_batches.id`     |
| `quantity`        | `numeric(18,6)` | No       | —                             |

**Constraints / indexes:**

- Unique (distribution_id, batch_id)
- Check: `quantity > 0`
- Index: (batch_id)

#### `stock_returns` — Returns

State: designed, no migration yet. Medicine returned by a patient never goes back into sellable stock.

| Column         | Type            | Nullable | Reference / rule                                          |
| -------------- | --------------- | -------- | --------------------------------------------------------- |
| `warehouse_id` | `uuid`          | No       | FK → `warehouses.id`                                      |
| `batch_id`     | `uuid`          | No       | FK → `product_batches.id`                                 |
| `supplier_id`  | `uuid`          | Yes      | FK → `suppliers.id`                                       |
| `dispense_id`  | `uuid`          | Yes      | FK → `medication_dispenses.id`                            |
| `quantity`     | `numeric(18,6)` | No       | —                                                         |
| `reason_code`  | `varchar(64)`   | No       | —                                                         |
| `recorded_by`  | `uuid`          | No       | FK → `users.id`                                           |
| `movement_id`  | `uuid`          | Yes      | FK → `stock_movements.id`                                 |
| `status`       | `varchar(16)`   | No       | Allowed: `requested`, `accepted`, `rejected`, `completed` |
| `version`      | `integer`       | No       | Goes up by one on every change; an old value is refused   |

**Constraints / indexes:**

- Check: `quantity > 0`
- Index: (batch_id), (dispense_id), (movement_id), (recorded_by), (supplier_id), (warehouse_id)

#### `product_recalls` — Recalls

State: designed, no migration yet. A recall blocks the batch at once. Patients who received it are found through `medication_dispenses.batch_id`.

| Column         | Type          | Nullable | Reference / rule                                        |
| -------------- | ------------- | -------- | ------------------------------------------------------- |
| `batch_id`     | `uuid`        | No       | FK → `product_batches.id`                               |
| `reference`    | `varchar(64)` | Yes      | —                                                       |
| `reason`       | `text`        | No       | —                                                       |
| `severity`     | `varchar(16)` | No       | Allowed: `low`, `medium`, `high`                        |
| `initiated_by` | `uuid`        | No       | FK → `users.id`                                         |
| `initiated_at` | `timestamptz` | No       | —                                                       |
| `closed_at`    | `timestamptz` | Yes      | —                                                       |
| `status`       | `varchar(16)` | No       | Allowed: `active`, `closed`                             |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (batch_id) when status = 'active'
- Check: `(status = 'closed') = (closed_at is not null)`
- Index: (batch_id), (initiated_by)

#### `stock_balances` — Inventory

State: in the code today. Kept by the database from `stock_movements`; the application never writes it. It stops two sales taking the last item.

| Column         | Type            | Nullable | Reference / rule          |
| -------------- | --------------- | -------- | ------------------------- |
| `warehouse_id` | `uuid`          | No       | FK → `warehouses.id`      |
| `batch_id`     | `uuid`          | No       | FK → `product_batches.id` |
| `quantity`     | `numeric(18,6)` | No       | —                         |

**Constraints / indexes:**

- Unique (warehouse_id, batch_id)
- Check: quantity >= 0
- Index: (batch_id)

#### `stock_counts` — Inventory

State: in the code today. Two open counts would correct the same difference twice.

| Column         | Type          | Nullable | Reference / rule                                        |
| -------------- | ------------- | -------- | ------------------------------------------------------- |
| `warehouse_id` | `uuid`        | No       | FK → `warehouses.id`                                    |
| `counted_on`   | `date`        | No       | —                                                       |
| `counted_by`   | `uuid`        | No       | FK → `users.id`                                         |
| `approved_by`  | `uuid`        | Yes      | FK → `users.id`                                         |
| `status`       | `varchar(16)` | No       | Allowed: `draft`, `submitted`, `approved`, `cancelled`  |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: approved_by <> counted_by and (status <> 'approved' or approved_by is not null)
- Index: (approved_by), (counted_by), (warehouse_id)
- Unique (warehouse_id) when status in ('draft','submitted')

#### `stock_count_items` — Inventory

State: in the code today.

| Column              | Type            | Nullable | Reference / rule          |
| ------------------- | --------------- | -------- | ------------------------- |
| `count_id`          | `uuid`          | No       | FK → `stock_counts.id`    |
| `batch_id`          | `uuid`          | No       | FK → `product_batches.id` |
| `expected_quantity` | `numeric(18,6)` | No       | —                         |
| `counted_quantity`  | `numeric(18,6)` | No       | —                         |
| `movement_id`       | `uuid`          | Yes      | FK → `stock_movements.id` |

**Constraints / indexes:**

- Unique (count_id, batch_id)
- Check: counted_quantity >= 0
- Index: (batch_id), (movement_id)

### Interoperability

| Module                | Tables                                                                 |
| --------------------- | ---------------------------------------------------------------------- |
| IntegrationGateway    | `integration_ingress_events`                                           |
| ExternalOrganizations | `external_organizations`                                               |
| ExternalSystems       | `external_systems`                                                     |
| ConnectionManagement  | `system_connections`                                                   |
| DataExchange          | `external_patient_mappings`, `exchange_transactions`, `source_records` |
| DataTransformation    | `transformation_outcomes`                                              |
| PatientMatching       | `patient_match_reviews`                                                |
| Synchronization       | `sync_runs`                                                            |
| Reconciliation        | `exchange_reconciliations`                                             |

#### `external_systems` — ExternalSystems

State: in the code today. Only reviewed connection types.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `name`         | `varchar(150)` | No       | —                                                       |
| `system_key`   | `varchar(64)`  | No       | —                                                       |
| `adapter_type` | `varchar(32)`  | No       | Allowed: `fhir_r4`                                      |
| `status`       | `varchar(32)`  | No       | Allowed: `active`, `disabled`                           |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, system_key)

#### `system_connections` — ConnectionManagement

State: in the code today. Only a digest of the access key is stored.

| Column               | Type          | Nullable | Reference / rule                        |
| -------------------- | ------------- | -------- | --------------------------------------- |
| `external_system_id` | `uuid`        | No       | FK → `external_systems.id`              |
| `workspace_id`       | `uuid`        | No       | FK → `workspaces.id`                    |
| `credential_hash`    | `char(64)`    | Yes      | —                                       |
| `status`             | `varchar(32)` | No       | Allowed: `pending`, `active`, `revoked` |
| `allowed_direction`  | `varchar(16)` | No       | Allowed: `inbound`                      |
| `activated_at`       | `timestamptz` | Yes      | —                                       |
| `revoked_at`         | `timestamptz` | Yes      | —                                       |

**Constraints / indexes:**

- Unique (credential_hash)
- Unique (external_system_id) when status <> 'revoked'
- Check: `(status <> 'active') OR (credential_hash IS NOT NULL)`
- Index: (external_system_id), (workspace_id)

#### `external_patient_mappings` — DataExchange

State: in the code today. Verified matches only.

| Column                 | Type           | Nullable | Reference / rule               |
| ---------------------- | -------------- | -------- | ------------------------------ |
| `external_system_id`   | `uuid`         | No       | FK → `external_systems.id`     |
| `external_patient_key` | `varchar(128)` | No       | —                              |
| `patient_id`           | `uuid`         | No       | FK → `patients.id`             |
| `status`               | `varchar(32)`  | No       | Allowed: `verified`, `revoked` |

**Constraints / indexes:**

- Unique (external_system_id, external_patient_key)
- Index: (patient_id)

#### `exchange_transactions` — DataExchange

State: in the code today. The same key with different content is refused.

| Column            | Type           | Nullable | Reference / rule                                       |
| ----------------- | -------------- | -------- | ------------------------------------------------------ |
| `connection_id`   | `uuid`         | No       | FK → `system_connections.id`                           |
| `direction`       | `varchar(16)`  | No       | —                                                      |
| `idempotency_key` | `varchar(128)` | No       | —                                                      |
| `payload_digest`  | `char(64)`     | No       | —                                                      |
| `payload`         | `text`         | Yes      | —                                                      |
| `status`          | `varchar(32)`  | No       | Allowed: `received`, `completed`, `rejected`, `failed` |
| `error_code`      | `varchar(64)`  | Yes      | —                                                      |
| `attempts`        | `integer`      | No       | Default `0`                                            |
| `correlation_id`  | `uuid`         | No       | —                                                      |
| `received_at`     | `timestamptz`  | No       | —                                                      |
| `completed_at`    | `timestamptz`  | Yes      | —                                                      |

**Constraints / indexes:**

- Unique (connection_id, direction, idempotency_key)
- Index: (connection_id, received_at)

#### `source_records` — DataExchange

State: in the code today. Where an imported record came from. Never overwritten silently.

| Column               | Type          | Nullable | Reference / rule                |
| -------------------- | ------------- | -------- | ------------------------------- |
| `external_system_id` | `uuid`        | No       | FK → `external_systems.id`      |
| `exchange_id`        | `uuid`        | No       | FK → `exchange_transactions.id` |
| `resource_type`      | `varchar(64)` | No       | —                               |
| `external_id`        | `varchar(64)` | No       | —                               |
| `external_version`   | `varchar(64)` | No       | —                               |
| `record_id`          | `uuid`        | No       | FK → `patient_records.id`       |
| `payload_digest`     | `char(64)`    | No       | —                               |
| `mapping_version`    | `varchar(32)` | No       | —                               |
| `imported_at`        | `timestamptz` | No       | —                               |

**Constraints / indexes:**

- Unique (record_id)
- Unique (external_system_id, resource_type, external_id, external_version)
- Index: (exchange_id)

#### `transformation_outcomes` — DataTransformation

State: in the code today. Error codes only, no health details.

| Column            | Type          | Nullable | Reference / rule                                                  |
| ----------------- | ------------- | -------- | ----------------------------------------------------------------- |
| `exchange_id`     | `uuid`        | No       | FK → `exchange_transactions.id`                                   |
| `attempt`         | `integer`     | No       | —                                                                 |
| `resource_type`   | `varchar(64)` | No       | —                                                                 |
| `external_id`     | `varchar(64)` | Yes      | —                                                                 |
| `status`          | `varchar(32)` | No       | Allowed: `matched`, `created`, `duplicate`, `skipped`, `rejected` |
| `mapping_version` | `varchar(32)` | No       | —                                                                 |
| `error_code`      | `varchar(64)` | Yes      | —                                                                 |
| `record_id`       | `uuid`        | Yes      | FK → `patient_records.id`                                         |

**Constraints / indexes:**

- Index: (exchange_id)

#### `sync_runs` — Synchronization

State: in the code today. The position moves forward only after success.

| Column           | Type          | Nullable | Reference / rule                          |
| ---------------- | ------------- | -------- | ----------------------------------------- |
| `connection_id`  | `uuid`        | No       | FK → `system_connections.id`              |
| `status`         | `varchar(32)` | No       | Allowed: `running`, `completed`, `failed` |
| `cursor_before`  | `varchar(64)` | Yes      | —                                         |
| `cursor_after`   | `varchar(64)` | Yes      | —                                         |
| `exchange_count` | `integer`     | No       | Default `0`                               |
| `imported_count` | `integer`     | No       | Default `0`                               |
| `started_at`     | `timestamptz` | No       | —                                         |
| `finished_at`    | `timestamptz` | Yes      | —                                         |

**Constraints / indexes:**

- Index: (connection_id, started_at)

#### `integration_ingress_events` — IntegrationGateway

State: designed, no migration yet.

| Column           | Type          | Nullable | Reference / rule                                |
| ---------------- | ------------- | -------- | ----------------------------------------------- |
| `connection_id`  | `uuid`        | Yes      | FK → `system_connections.id`                    |
| `correlation_id` | `uuid`        | No       | —                                               |
| `source_digest`  | `char(64)`    | Yes      | —                                               |
| `outcome`        | `varchar(16)` | No       | Allowed: `accepted`, `rejected`, `rate_limited` |
| `error_code`     | `varchar(64)` | Yes      | —                                               |
| `received_at`    | `timestamptz` | No       | —                                               |

**Constraints / indexes:**

- Index: (connection_id, received_at)
- Append only: the database refuses changes and deletion

#### `external_organizations` — ExternalOrganizations

State: designed, no migration yet.

| Column               | Type           | Nullable | Reference / rule                                        |
| -------------------- | -------------- | -------- | ------------------------------------------------------- |
| `external_system_id` | `uuid`         | No       | FK → `external_systems.id`                              |
| `organization_id`    | `uuid`         | Yes      | FK → `organizations.id`                                 |
| `facility_id`        | `uuid`         | Yes      | FK → `healthcare_facilities.id`                         |
| `external_key`       | `varchar(128)` | No       | —                                                       |
| `external_name`      | `varchar(200)` | No       | —                                                       |
| `status`             | `varchar(16)`  | No       | Allowed: `unmatched`, `matched`, `rejected`             |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (external_system_id, external_key)
- Index: (facility_id), (organization_id)

#### `patient_match_reviews` — PatientMatching

State: designed, no migration yet. Also used for two profiles of one person inside SwasthoLink. A person always decides; nothing merges automatically.

| Column                   | Type          | Nullable | Reference / rule                                             |
| ------------------------ | ------------- | -------- | ------------------------------------------------------------ |
| `external_system_id`     | `uuid`        | Yes      | FK → `external_systems.id`                                   |
| `external_key_encrypted` | `text`        | Yes      | Encrypted before it is stored                                |
| `first_patient_id`       | `uuid`        | Yes      | FK → `patients.id`                                           |
| `candidate_patient_id`   | `uuid`        | Yes      | FK → `patients.id`                                           |
| `match_reasons`          | `jsonb`       | No       | —                                                            |
| `reviewer_id`            | `uuid`        | Yes      | FK → `users.id`                                              |
| `reviewed_at`            | `timestamptz` | Yes      | —                                                            |
| `status`                 | `varchar(16)` | No       | Allowed: `open`, `same_person`, `different`, `cannot_decide` |
| `version`                | `integer`     | No       | Goes up by one on every change; an old value is refused      |

**Constraints / indexes:**

- Check: `num_nonnulls(external_system_id,first_patient_id) = 1 and (external_system_id is null) = (external_key_encrypted is null)`
- Check: `(status = 'open') = (reviewed_at is null) and first_patient_id <> candidate_patient_id`
- Index: (candidate_patient_id), (external_system_id), (first_patient_id), (reviewer_id)

#### `exchange_reconciliations` — Reconciliation

State: designed, no migration yet.

| Column            | Type          | Nullable | Reference / rule                                        |
| ----------------- | ------------- | -------- | ------------------------------------------------------- |
| `exchange_id`     | `uuid`        | No       | FK → `exchange_transactions.id`                         |
| `difference_code` | `varchar(64)` | No       | —                                                       |
| `reviewer_id`     | `uuid`        | Yes      | FK → `users.id`                                         |
| `resolution_code` | `varchar(64)` | Yes      | —                                                       |
| `resolved_at`     | `timestamptz` | Yes      | —                                                       |
| `status`          | `varchar(16)` | No       | Allowed: `open`, `resolved`                             |
| `version`         | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `(status = 'resolved') = (resolved_at is not null)`
- Index: (exchange_id), (reviewer_id)

### Intelligence

| Module            | Tables                                            |
| ----------------- | ------------------------------------------------- |
| Conversations     | `ai_conversations`, `ai_messages`                 |
| Assistance        | `ai_requests`, `ai_request_sources`, `ai_outputs` |
| AssistedTasks     | `ai_tasks`                                        |
| AssistedWorkflows | `ai_workflows`, `ai_workflow_definitions`         |
| KnowledgeAccess   | `knowledge_sources`                               |
| AISettings        | `ai_settings`                                     |
| AIUsage           | `ai_usage_events`                                 |
| AIFeedback        | `ai_feedback`                                     |
| AIReview          | `ai_reviews`                                      |

#### `ai_requests` — Assistance

The synthetic document slice persists the requesting user, patient, model, correlation ID, and immutable document ID and document version. The remaining generic assistance fields are planned. The prompt itself is not stored.

| Column            | Type           | Nullable | Reference / rule                                               |
| ----------------- | -------------- | -------- | -------------------------------------------------------------- |
| `requester_id`    | `uuid`         | No       | FK → `users.id`                                                |
| `patient_id`      | `uuid`         | Yes      | FK → `patients.id`                                             |
| `workspace_id`    | `uuid`         | Yes      | FK → `workspaces.id`                                           |
| `conversation_id` | `uuid`         | Yes      | FK → `ai_conversations.id`                                     |
| `consent_id`      | `uuid`         | Yes      | FK → `consent_grants.id`                                       |
| `task_type`       | `varchar(64)`  | No       | —                                                              |
| `model_key`       | `varchar(100)` | Yes      | —                                                              |
| `prompt_version`  | `varchar(32)`  | No       | —                                                              |
| `mode`            | `varchar(16)`  | No       | Allowed: `synthetic`, `live`                                   |
| `status`          | `varchar(16)`  | No       | Allowed: `queued`, `running`, `completed`, `failed`, `blocked` |
| `correlation_id`  | `uuid`         | No       | —                                                              |
| `idempotency_key` | `varchar(128)` | No       | —                                                              |
| `error_code`      | `varchar(64)`  | Yes      | —                                                              |
| `finished_at`     | `timestamptz`  | Yes      | —                                                              |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused        |

**Constraints / indexes:**

- Unique (requester_id, idempotency_key)
- Index: (consent_id), (conversation_id), (patient_id), (status, created_at), (workspace_id)

#### `ai_request_sources` — Assistance

State: designed, no migration yet.

| Column           | Type      | Nullable | Reference / rule          |
| ---------------- | --------- | -------- | ------------------------- |
| `ai_request_id`  | `uuid`    | No       | FK → `ai_requests.id`     |
| `record_id`      | `uuid`    | No       | FK → `patient_records.id` |
| `record_version` | `integer` | No       | —                         |

**Constraints / indexes:**

- Unique (ai_request_id, record_id)
- Index: (record_id)

#### `ai_outputs` — Assistance

The synthetic extraction slice encrypts suggestions, applies a 24-hour read expiry, and rechecks source ownership on every read. The document workflow does not copy suggestions into clinical records.

| Column                  | Type          | Nullable | Reference / rule                                           |
| ----------------------- | ------------- | -------- | ---------------------------------------------------------- |
| `ai_request_id`         | `uuid`        | No       | FK → `ai_requests.id`                                      |
| `output_text_encrypted` | `text`        | Yes      | Encrypted before it is stored                              |
| `output_document_id`    | `uuid`        | Yes      | FK → `documents.id`                                        |
| `safety_outcome`        | `varchar(16)` | No       | Allowed: `passed`, `limited`, `blocked`                    |
| `review_status`         | `varchar(16)` | No       | Allowed: `not_required`, `waiting`, `approved`, `rejected` |
| `generated_at`          | `timestamptz` | No       | —                                                          |
| `expires_at`            | `timestamptz` | No       | —                                                          |
| `version`               | `integer`     | No       | Goes up by one on every change; an old value is refused    |

**Constraints / indexes:**

- Unique (ai_request_id)
- Check: `num_nonnulls(output_text_encrypted,output_document_id) <= 1 and expires_at > generated_at`
- Index: (output_document_id)

#### `ai_conversations` — Conversations

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `owner_id`     | `uuid`         | No       | FK → `users.id`                                         |
| `patient_id`   | `uuid`         | Yes      | FK → `patients.id`                                      |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `title`        | `varchar(200)` | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `active`, `archived`                           |
| `expires_at`   | `timestamptz`  | No       | —                                                       |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (owner_id, created_at), (patient_id), (workspace_id)

#### `ai_messages` — Conversations

State: designed, no migration yet.

| Column            | Type          | Nullable | Reference / rule              |
| ----------------- | ------------- | -------- | ----------------------------- |
| `conversation_id` | `uuid`        | No       | FK → `ai_conversations.id`    |
| `position`        | `integer`     | No       | —                             |
| `ai_request_id`   | `uuid`        | Yes      | FK → `ai_requests.id`         |
| `role`            | `varchar(16)` | No       | Allowed: `user`, `assistant`  |
| `body_encrypted`  | `text`        | No       | Encrypted before it is stored |

**Constraints / indexes:**

- Unique (conversation_id, "position")
- Index: (ai_request_id)

#### `ai_tasks` — AssistedTasks

State: designed, no migration yet.

| Column          | Type           | Nullable | Reference / rule                                        |
| --------------- | -------------- | -------- | ------------------------------------------------------- |
| `ai_request_id` | `uuid`         | No       | FK → `ai_requests.id`                                   |
| `assigned_to`   | `uuid`         | Yes      | FK → `users.id`                                         |
| `title`         | `varchar(200)` | No       | —                                                       |
| `status`        | `varchar(16)`  | No       | Allowed: `proposed`, `accepted`, `rejected`, `done`     |
| `decided_by`    | `uuid`         | Yes      | FK → `users.id`                                         |
| `decided_at`    | `timestamptz`  | Yes      | —                                                       |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (ai_request_id), (assigned_to), (decided_by)

#### `ai_workflows` — AssistedWorkflows

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `workflow_key` | `varchar(100)` | No       | —                                                       |
| `release`      | `varchar(32)`  | No       | —                                                       |
| `definition`   | `jsonb`        | No       | —                                                       |
| `approved_by`  | `uuid`         | Yes      | FK → `users.id`                                         |
| `status`       | `varchar(16)`  | No       | Allowed: `draft`, `approved`, `retired`                 |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, workflow_key, release), empty values count as equal
- Check: `status <> 'approved' or approved_by is not null`
- Index: (approved_by)

#### `knowledge_sources` — KnowledgeAccess

State: designed, no migration yet. The AI service keeps its search index in its own schema, `intelligence.document_embeddings`, and only from approved sources.

| Column          | Type           | Nullable | Reference / rule                                        |
| --------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`  | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `document_id`   | `uuid`         | No       | FK → `documents.id`                                     |
| `title`         | `varchar(200)` | No       | —                                                       |
| `release`       | `varchar(32)`  | No       | —                                                       |
| `reviewed_by`   | `uuid`         | Yes      | FK → `users.id`                                         |
| `reviewed_at`   | `timestamptz`  | Yes      | —                                                       |
| `review_due_on` | `date`         | Yes      | —                                                       |
| `status`        | `varchar(16)`  | No       | Allowed: `draft`, `approved`, `retired`                 |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (document_id, release)
- Check: `status <> 'approved' or reviewed_by is not null`
- Index: (reviewed_by), (workspace_id)

#### `ai_settings` — AISettings

State: designed, no migration yet. The database refuses to switch on a task without a governance approval.

| Column               | Type           | Nullable | Reference / rule                                        |
| -------------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`       | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `task_type`          | `varchar(64)`  | No       | —                                                       |
| `model_key`          | `varchar(100)` | No       | —                                                       |
| `policy_version`     | `varchar(32)`  | No       | —                                                       |
| `enabled`            | `boolean`      | No       | Default `false`                                         |
| `approved_review_id` | `uuid`         | Yes      | FK → `ai_governance_reviews.id`                         |
| `daily_limit`        | `integer`      | Yes      | —                                                       |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, task_type), empty values count as equal
- Check: `not enabled or approved_review_id is not null`
- Index: (approved_review_id)

#### `ai_usage_events` — AIUsage

State: designed, no migration yet.

| Column          | Type          | Nullable | Reference / rule      |
| --------------- | ------------- | -------- | --------------------- |
| `ai_request_id` | `uuid`        | No       | FK → `ai_requests.id` |
| `input_tokens`  | `integer`     | Yes      | —                     |
| `output_tokens` | `integer`     | Yes      | —                     |
| `duration_ms`   | `integer`     | Yes      | —                     |
| `cost_micro`    | `bigint`      | Yes      | —                     |
| `occurred_at`   | `timestamptz` | No       | —                     |

**Constraints / indexes:**

- Check: `input_tokens >= 0 and output_tokens >= 0`
- Index: (ai_request_id)
- Append only: the database refuses changes and deletion

#### `ai_feedback` — AIFeedback

State: designed, no migration yet.

| Column        | Type          | Nullable | Reference / rule                                        |
| ------------- | ------------- | -------- | ------------------------------------------------------- |
| `output_id`   | `uuid`        | No       | FK → `ai_outputs.id`                                    |
| `user_id`     | `uuid`        | No       | FK → `users.id`                                         |
| `helpful`     | `boolean`     | No       | Default `false`                                         |
| `reason_code` | `varchar(64)` | Yes      | —                                                       |
| `comment`     | `text`        | Yes      | —                                                       |
| `version`     | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (output_id, user_id)
- Index: (user_id)

#### `ai_reviews` — AIReview

The synthetic extraction slice stores one review per output with the actual user key, decision, review time and an optional encrypted correction. A stale or repeated decision is rejected.

| Column        | Type          | Nullable | Reference / rule                |
| ------------- | ------------- | -------- | ------------------------------- |
| `output_id`   | `uuid`        | No       | FK → `ai_outputs.id`            |
| `reviewer_id` | `uuid`        | No       | FK → `users.id`                 |
| `decision`    | `varchar(16)` | No       | Allowed: `approved`, `rejected` |
| `comment`     | `text`        | Yes      | —                               |
| `reviewed_at` | `timestamptz` | No       | —                               |

**Constraints / indexes:**

- Index: (output_id, reviewed_at), (reviewer_id)

#### `ai_workflow_definitions` — AssistedWorkflows

State: in the code today, changes designed. Added in the 19 December 2026 ecosystem review. In the code today (migration 2026_12_19_000002) but was missing from this list. Not enabled until the workflow and model are verified.

| Column         | Type           | Nullable | Reference / rule                                         |
| -------------- | -------------- | -------- | -------------------------------------------------------- |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                     |
| `workflow_key` | `varchar(100)` | No       | —                                                        |
| `release`      | `varchar(32)`  | No       | —                                                        |
| `definition`   | `jsonb`        | No       | Steps and parameters only                                |
| `approved_by`  | `uuid`         | Yes      | FK → `users.id`; Changes from bigint                     |
| `status`       | `varchar(16)`  | No       | Allowed: `draft`, `approved`, `retired`; Default `draft` |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused  |

**Constraints / indexes:**

- Index: (workspace_id), (approved_by)

### Privacy

| Module              | Tables                                                                                         |
| ------------------- | ---------------------------------------------------------------------------------------------- |
| ConsentManagement   | `consent_grants`, `consent_scopes`, `consent_events`, `consent_versions`, `consent_directives` |
| AccessGrants        | `consent_grants`                                                                               |
| RecordSharing       | `share_links`, `share_link_records`                                                            |
| PrivacyPreferences  | `privacy_preferences`                                                                          |
| DataSubjectRequests | `data_subject_requests`                                                                        |
| DataRetention       | `retention_rules`, `legal_holds`                                                               |

#### `consent_grants` — ConsentManagement

State: in the code today, changes designed. One recipient, a purpose and an end date. A revoked consent never comes back. `staff_recorded` is for a patient without an account.

| Column                   | Type           | Nullable | Reference / rule                                                                     |
| ------------------------ | -------------- | -------- | ------------------------------------------------------------------------------------ |
| `patient_id`             | `uuid`         | No       | FK → `patients.id`                                                                   |
| `requested_by`           | `uuid`         | No       | FK → `users.id`; Changes from bigint                                                 |
| `grantor_user_id`        | `uuid`         | Yes      | FK → `users.id`; Changes from bigint                                                 |
| `recipient_user_id`      | `uuid`         | Yes      | FK → `users.id`; Changes from bigint                                                 |
| `recipient_workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                                                 |
| `purpose`                | `varchar(32)`  | No       | —                                                                                    |
| `status`                 | `varchar(32)`  | No       | Allowed: `requested`, `denied`, `active`, `revoked`                                  |
| `valid_from`             | `timestamptz`  | No       | —                                                                                    |
| `valid_until`            | `timestamptz`  | No       | —                                                                                    |
| `revoked_at`             | `timestamptz`  | Yes      | —                                                                                    |
| `version`                | `integer`      | No       | Goes up by one on every change; an old value is refused                              |
| `consent_version_id`     | `uuid`         | Yes      | FK → `consent_versions.id`; New column                                               |
| `capture_method`         | `varchar(16)`  | No       | Allowed: `account`, `point_of_care`, `staff_recorded`; Default `account`; New column |
| `relationship_id`        | `uuid`         | Yes      | FK → `patient_relationships.id`; New column                                          |
| `recorded_by`            | `uuid`         | Yes      | FK → `users.id`; New column                                                          |
| `signer_name`            | `varchar(150)` | Yes      | New column                                                                           |

**Constraints / indexes:**

- Unique (patient_id, recipient_user_id) when status = 'requested'
- Unique (patient_id, recipient_workspace_id) when status = 'requested'
- Check: `(status in ('requested', 'denied', 'active', 'revoked')) AND (num_nonnulls(recipient_user_id, recipient_workspace_id) = 1) AND (valid_until > valid_from) AND ((status = 'revoked') = (revoked_at IS NOT NULL)) AND CASE WHEN (capture_method = 'staff_recorded') THEN ((grantor_user_id IS NULL) AND (recorded_by IS NOT NULL) AND (signer_name IS NOT NULL) AND (consent_version_id IS NOT NULL) AND (recipient_workspace_id IS NOT NULL) AND (relationship_id IS NULL)) ELSE ((status <> 'active') OR (grantor_user_id IS NOT NULL)) END`
- Index: (patient_id, status), (recipient_user_id, status), (recipient_workspace_id, status)

#### `consent_scopes` — ConsentManagement

State: in the code today. A consent needs at least one scope. There is no "everything" scope.

| Column        | Type          | Nullable | Reference / rule          |
| ------------- | ------------- | -------- | ------------------------- |
| `consent_id`  | `uuid`        | No       | FK → `consent_grants.id`  |
| `record_kind` | `varchar(32)` | Yes      | —                         |
| `record_id`   | `uuid`        | Yes      | FK → `patient_records.id` |
| `action`      | `varchar(16)` | No       | —                         |

**Constraints / indexes:**

- Unique (consent_id, record_id, action)
- Unique (consent_id, record_kind, action)
- Check: `(num_nonnulls(record_kind, record_id) = 1) AND (action in ('read', 'write'))`

#### `consent_events` — ConsentManagement

State: in the code today, changes designed. Append only, saved together with the consent change.

| Column          | Type          | Nullable | Reference / rule                     |
| --------------- | ------------- | -------- | ------------------------------------ |
| `consent_id`    | `uuid`        | No       | FK → `consent_grants.id`             |
| `actor_user_id` | `uuid`        | No       | FK → `users.id`; Changes from bigint |
| `event_type`    | `varchar(32)` | No       | —                                    |
| `occurred_at`   | `timestamptz` | No       | —                                    |
| `reason_code`   | `varchar(64)` | Yes      | New column                           |

**Constraints / indexes:**

- Index: (consent_id, occurred_at)
- Append only: the database refuses changes and deletion

#### `share_links` — RecordSharing

State: in the code today, changes designed. Only a digest of the link is stored. Consent is checked on every use.

| Column       | Type          | Nullable | Reference / rule                     |
| ------------ | ------------- | -------- | ------------------------------------ |
| `consent_id` | `uuid`        | No       | FK → `consent_grants.id`             |
| `created_by` | `uuid`        | No       | FK → `users.id`; Changes from bigint |
| `token_hash` | `char(64)`    | No       | —                                    |
| `expires_at` | `timestamptz` | No       | —                                    |
| `revoked_at` | `timestamptz` | Yes      | —                                    |

**Constraints / indexes:**

- Unique (token_hash)
- Check: `expires_at > created_at`
- Index: (consent_id)

#### `share_link_records` — RecordSharing

State: in the code today. Never more than the consent allows.

| Column          | Type   | Nullable | Reference / rule          |
| --------------- | ------ | -------- | ------------------------- |
| `share_link_id` | `uuid` | No       | FK → `share_links.id`     |
| `record_id`     | `uuid` | No       | FK → `patient_records.id` |

**Constraints / indexes:**

- Unique (share_link_id, record_id)
- Index: (record_id)

#### `privacy_preferences` — PrivacyPreferences

State: in the code today, changes designed. Everything starts switched off.

| Column           | Type          | Nullable | Reference / rule                                        |
| ---------------- | ------------- | -------- | ------------------------------------------------------- |
| `user_id`        | `uuid`        | No       | FK → `users.id`                                         |
| `preference_key` | `varchar(32)` | No       | Allowed: `ai_assistance`, `analytics`, `marketing`      |
| `enabled`        | `boolean`     | No       | Default `false`                                         |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (user_id, preference_key)

#### `data_subject_requests` — DataSubjectRequests

State: in the code today, changes designed. An erasure request deletes nothing by itself; a person decides. The time limit needs legal approval.

| Column         | Type          | Nullable | Reference / rule                                          |
| -------------- | ------------- | -------- | --------------------------------------------------------- |
| `user_id`      | `uuid`        | No       | FK → `users.id`                                           |
| `patient_id`   | `uuid`        | Yes      | FK → `patients.id`                                        |
| `request_type` | `varchar(16)` | No       | Allowed: `access`, `correction`, `portability`, `erasure` |
| `details`      | `text`        | Yes      | Encrypted before it is stored                             |
| `status`       | `varchar(16)` | No       | Allowed: `received`, `in_review`, `completed`, `refused`  |
| `due_at`       | `timestamptz` | No       | —                                                         |
| `handled_by`   | `uuid`        | Yes      | FK → `users.id`                                           |
| `reason_code`  | `varchar(64)` | Yes      | —                                                         |
| `resolved_at`  | `timestamptz` | Yes      | —                                                         |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused   |

**Constraints / indexes:**

- Check: `(status in ('completed', 'refused')) = (resolved_at IS NOT NULL)`
- Check: `(status <> 'refused') OR (reason_code IS NOT NULL)`
- Index: (status, due_at), (user_id)

#### `retention_rules` — DataRetention

State: in the code today, changes designed.

| Column           | Type          | Nullable | Reference / rule                                        |
| ---------------- | ------------- | -------- | ------------------------------------------------------- |
| `record_kind`    | `varchar(64)` | No       | —                                                       |
| `jurisdiction`   | `char(2)`     | No       | —                                                       |
| `policy_version` | `varchar(32)` | No       | —                                                       |
| `retention_days` | `integer`     | Yes      | —                                                       |
| `action`         | `varchar(16)` | No       | Allowed: `delete`, `anonymise`, `keep`                  |
| `legal_basis`    | `text`        | No       | —                                                       |
| `approved_by`    | `uuid`        | Yes      | FK → `users.id`                                         |
| `status`         | `varchar(16)` | No       | Allowed: `draft`, `active`, `retired`                   |
| `version`        | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (record_kind, jurisdiction) when status = 'active'
- Check: `retention_days > 0`
- Check: `status <> 'active' or approved_by is not null`
- Check: `action = 'keep' or retention_days is not null`
- Index: (approved_by)

#### `legal_holds` — DataRetention

State: designed, no migration yet. A hold always wins over a retention rule.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `patient_id`   | `uuid`         | Yes      | FK → `patients.id`                                      |
| `record_id`    | `uuid`         | Yes      | FK → `patient_records.id`                               |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `reason_code`  | `varchar(64)`  | No       | —                                                       |
| `reference`    | `varchar(120)` | Yes      | —                                                       |
| `placed_by`    | `uuid`         | No       | FK → `users.id`                                         |
| `starts_at`    | `timestamptz`  | No       | —                                                       |
| `released_at`  | `timestamptz`  | Yes      | —                                                       |
| `released_by`  | `uuid`         | Yes      | FK → `users.id`                                         |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `num_nonnulls(patient_id,record_id,workspace_id) = 1`
- Check: `(released_at is null) = (released_by is null)`
- Index: (patient_id), (placed_by), (record_id), (released_by), (workspace_id)

#### `consent_versions` — ConsentManagement

State: designed, no migration yet. The exact text a person agreed to. It can never change after it is published.

| Column           | Type           | Nullable | Reference / rule                                        |
| ---------------- | -------------- | -------- | ------------------------------------------------------- |
| `version`        | `varchar(16)`  | No       | Goes up by one on every change; an old value is refused |
| `language`       | `varchar(5)`   | No       | Allowed: `en`, `bn`                                     |
| `title`          | `varchar(200)` | No       | —                                                       |
| `body`           | `text`         | No       | —                                                       |
| `body_sha256`    | `char(64)`     | No       | —                                                       |
| `published_by`   | `uuid`         | No       | FK → `users.id`                                         |
| `effective_from` | `timestamptz`  | No       | —                                                       |

**Constraints / indexes:**

- Unique (version, language)
- Append only: the database refuses changes and deletion

#### `consent_directives` — ConsentManagement

State: designed, no migration yet. A standing "do not share this" from the patient. It wins over every consent.

| Column        | Type          | Nullable | Reference / rule          |
| ------------- | ------------- | -------- | ------------------------- |
| `patient_id`  | `uuid`        | No       | FK → `patients.id`        |
| `record_kind` | `varchar(32)` | Yes      | —                         |
| `record_id`   | `uuid`        | Yes      | FK → `patient_records.id` |
| `created_by`  | `uuid`        | No       | FK → `users.id`           |
| `lifted_at`   | `timestamptz` | Yes      | —                         |
| `lifted_by`   | `uuid`        | Yes      | FK → `users.id`           |

**Constraints / indexes:**

- Unique (patient_id, record_kind) when (lifted_at IS NULL) AND (record_kind IS NOT NULL)
- Unique (record_id) when (lifted_at IS NULL) AND (record_id IS NOT NULL)
- Check: `num_nonnulls(record_kind, record_id) = 1`
- Check: `(lifted_at IS NULL) = (lifted_by IS NULL)`

### Governance

| Module             | Tables                                 |
| ------------------ | -------------------------------------- |
| Policies           | `governance_policies`                  |
| Compliance         | `compliance_assessments`               |
| Assurance          | `assurance_reviews`                    |
| QualityManagement  | `quality_events`, `corrective_actions` |
| RiskManagement     | `risk_register`                        |
| ClinicalSafety     | `clinical_safety_cases`                |
| IncidentManagement | `incidents`                            |
| AIGovernance       | `ai_governance_reviews`                |
| Complaints         | `complaints`                           |
| Disputes           | `disputes`                             |

#### `governance_policies` — Policies

State: designed, no migration yet.

| Column           | Type           | Nullable | Reference / rule                                        |
| ---------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`   | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `policy_key`     | `varchar(100)` | No       | —                                                       |
| `release`        | `varchar(32)`  | No       | —                                                       |
| `title`          | `varchar(200)` | No       | —                                                       |
| `document_id`    | `uuid`         | Yes      | FK → `documents.id`                                     |
| `approved_by`    | `uuid`         | Yes      | FK → `users.id`                                         |
| `effective_from` | `date`         | Yes      | —                                                       |
| `review_on`      | `date`         | Yes      | —                                                       |
| `status`         | `varchar(16)`  | No       | Allowed: `draft`, `approved`, `retired`                 |
| `version`        | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workspace_id, policy_key, release), empty values count as equal
- Check: `status <> 'approved' or (approved_by is not null and effective_from is not null)`
- Index: (approved_by), (document_id)

#### `compliance_assessments` — Compliance

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `framework`    | `varchar(100)` | No       | —                                                       |
| `assessor_id`  | `uuid`         | No       | FK → `users.id`                                         |
| `assessed_at`  | `timestamptz`  | Yes      | —                                                       |
| `result`       | `varchar(16)`  | Yes      | Allowed: `met`, `partly_met`, `not_met`                 |
| `document_id`  | `uuid`         | Yes      | FK → `documents.id`                                     |
| `status`       | `varchar(16)`  | No       | Allowed: `planned`, `in_progress`, `completed`          |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `(status = 'completed') = (result is not null)`
- Index: (assessor_id), (document_id), (workspace_id)

#### `assurance_reviews` — Assurance

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                            |
| -------------- | ------------- | -------- | ------------------------------------------- |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                        |
| `reviewer_id`  | `uuid`        | No       | FK → `users.id`                             |
| `subject_type` | `varchar(64)` | No       | —                                           |
| `subject_id`   | `uuid`        | Yes      | —                                           |
| `outcome`      | `varchar(16)` | No       | Allowed: `passed`, `needs_action`, `failed` |
| `comment`      | `text`        | Yes      | —                                           |
| `reviewed_at`  | `timestamptz` | No       | —                                           |

**Constraints / indexes:**

- Index: (reviewer_id), (workspace_id)

#### `quality_events` — QualityManagement

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `category`     | `varchar(64)`  | No       | —                                                       |
| `title`        | `varchar(200)` | No       | —                                                       |
| `details`      | `text`         | Yes      | —                                                       |
| `occurred_at`  | `timestamptz`  | No       | —                                                       |
| `reported_by`  | `uuid`         | No       | FK → `users.id`                                         |
| `status`       | `varchar(16)`  | No       | Allowed: `open`, `in_review`, `closed`                  |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (reported_by), (workspace_id)

#### `risk_register` — RiskManagement

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `title`        | `varchar(200)` | No       | —                                                       |
| `description`  | `text`         | No       | —                                                       |
| `likelihood`   | `smallint`     | No       | —                                                       |
| `impact`       | `smallint`     | No       | —                                                       |
| `owner_id`     | `uuid`         | No       | FK → `users.id`                                         |
| `treatment`    | `text`         | Yes      | —                                                       |
| `review_on`    | `date`         | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `open`, `accepted`, `reduced`, `closed`        |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `likelihood between 1 and 5 and impact between 1 and 5`
- Index: (owner_id), (workspace_id)

#### `clinical_safety_cases` — ClinicalSafety

State: in the code today. `incident_id` and `risk_id` wait for the incident and risk tables of wave 6.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id` | `uuid`         | No       | FK → `workspaces.id`                                    |
| `record_id`    | `uuid`         | Yes      | FK → `patient_records.id`                               |
| `title`        | `varchar(200)` | No       | —                                                       |
| `hazard`       | `text`         | No       | —                                                       |
| `mitigation`   | `text`         | Yes      | —                                                       |
| `written_by`   | `uuid`         | No       | FK → `users.id`                                         |
| `approved_by`  | `uuid`         | Yes      | FK → `users.id`                                         |
| `approved_at`  | `timestamptz`  | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `draft`, `in_review`, `approved`, `closed`     |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: (approved_at is null) = (approved_by is null)
- Check: approved_by <> written_by
- Index: (approved_by), (record_id), (workspace_id), (written_by)

#### `incidents` — IncidentManagement

State: designed, no migration yet. The notice times support the breach duties of the 2026 data protection law.

| Column                  | Type           | Nullable | Reference / rule                                                  |
| ----------------------- | -------------- | -------- | ----------------------------------------------------------------- |
| `workspace_id`          | `uuid`         | Yes      | FK → `workspaces.id`                                              |
| `incident_number`       | `varchar(32)`  | No       | —                                                                 |
| `category`              | `varchar(16)`  | No       | Allowed: `clinical`, `privacy`, `security`, `service`, `response` |
| `severity`              | `varchar(16)`  | No       | Allowed: `low`, `medium`, `high`, `critical`                      |
| `title`                 | `varchar(200)` | No       | —                                                                 |
| `details_encrypted`     | `text`         | No       | Encrypted before it is stored                                     |
| `occurred_at`           | `timestamptz`  | No       | —                                                                 |
| `detected_at`           | `timestamptz`  | No       | —                                                                 |
| `reported_by`           | `uuid`         | No       | FK → `users.id`                                                   |
| `owner_id`              | `uuid`         | Yes      | FK → `users.id`                                                   |
| `authority_notified_at` | `timestamptz`  | Yes      | —                                                                 |
| `people_notified_at`    | `timestamptz`  | Yes      | —                                                                 |
| `closed_at`             | `timestamptz`  | Yes      | —                                                                 |
| `status`                | `varchar(16)`  | No       | Allowed: `open`, `contained`, `closed`                            |
| `version`               | `integer`      | No       | Goes up by one on every change; an old value is refused           |

**Constraints / indexes:**

- Unique (incident_number)
- Check: `detected_at >= occurred_at and (status = 'closed') = (closed_at is not null)`
- Index: (owner_id), (reported_by), (workspace_id)

#### `ai_governance_reviews` — AIGovernance

State: designed, no migration yet.

| Column                 | Type           | Nullable | Reference / rule                             |
| ---------------------- | -------------- | -------- | -------------------------------------------- |
| `model_key`            | `varchar(100)` | No       | —                                            |
| `policy_version`       | `varchar(32)`  | No       | —                                            |
| `task_type`            | `varchar(64)`  | No       | —                                            |
| `reviewer_id`          | `uuid`         | No       | FK → `users.id`                              |
| `decision`             | `varchar(16)`  | No       | Allowed: `approved`, `rejected`, `suspended` |
| `evidence_document_id` | `uuid`         | Yes      | FK → `documents.id`                          |
| `comment`              | `text`         | Yes      | —                                            |
| `reviewed_at`          | `timestamptz`  | No       | —                                            |
| `valid_until`          | `date`         | Yes      | —                                            |

**Constraints / indexes:**

- Index: (evidence_document_id), (model_key, task_type, reviewed_at), (reviewer_id)

#### `complaints` — Complaints

State: designed, no migration yet.

| Column             | Type          | Nullable | Reference / rule                                        |
| ------------------ | ------------- | -------- | ------------------------------------------------------- |
| `workspace_id`     | `uuid`        | Yes      | FK → `workspaces.id`                                    |
| `submitted_by`     | `uuid`        | No       | FK → `users.id`                                         |
| `patient_id`       | `uuid`        | Yes      | FK → `patients.id`                                      |
| `complaint_number` | `varchar(32)` | No       | —                                                       |
| `category`         | `varchar(64)` | No       | —                                                       |
| `body_encrypted`   | `text`        | No       | Encrypted before it is stored                           |
| `assigned_to`      | `uuid`        | Yes      | FK → `users.id`                                         |
| `answered_at`      | `timestamptz` | Yes      | —                                                       |
| `status`           | `varchar(16)` | No       | Allowed: `received`, `in_review`, `answered`, `closed`  |
| `version`          | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (complaint_number)
- Index: (assigned_to), (patient_id), (submitted_by), (workspace_id)

#### `disputes` — Disputes

State: designed, no migration yet.

| Column         | Type          | Nullable | Reference / rule                                        |
| -------------- | ------------- | -------- | ------------------------------------------------------- |
| `complaint_id` | `uuid`        | Yes      | FK → `complaints.id`                                    |
| `invoice_id`   | `uuid`        | Yes      | FK → `invoices.id`                                      |
| `payment_id`   | `uuid`        | Yes      | FK → `payments.id`                                      |
| `workspace_id` | `uuid`        | No       | FK → `workspaces.id`                                    |
| `raised_by`    | `uuid`        | No       | FK → `users.id`                                         |
| `details`      | `text`        | No       | —                                                       |
| `resolution`   | `text`        | Yes      | —                                                       |
| `decided_by`   | `uuid`        | Yes      | FK → `users.id`                                         |
| `decided_at`   | `timestamptz` | Yes      | —                                                       |
| `status`       | `varchar(16)` | No       | Allowed: `open`, `in_review`, `resolved`, `rejected`    |
| `version`      | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `num_nonnulls(complaint_id,invoice_id,payment_id) >= 1`
- Index: (complaint_id), (decided_by), (invoice_id), (payment_id), (raised_by), (workspace_id)

#### `corrective_actions` — QualityManagement

State: designed, no migration yet.

| Column             | Type           | Nullable | Reference / rule                                        |
| ------------------ | -------------- | -------- | ------------------------------------------------------- |
| `incident_id`      | `uuid`         | Yes      | FK → `incidents.id`                                     |
| `quality_event_id` | `uuid`         | Yes      | FK → `quality_events.id`                                |
| `risk_id`          | `uuid`         | Yes      | FK → `risk_register.id`                                 |
| `assessment_id`    | `uuid`         | Yes      | FK → `compliance_assessments.id`                        |
| `title`            | `varchar(200)` | No       | —                                                       |
| `owner_id`         | `uuid`         | No       | FK → `users.id`                                         |
| `due_on`           | `date`         | No       | —                                                       |
| `completed_at`     | `timestamptz`  | Yes      | —                                                       |
| `verified_by`      | `uuid`         | Yes      | FK → `users.id`                                         |
| `status`           | `varchar(16)`  | No       | Allowed: `open`, `done`, `verified`, `cancelled`        |
| `version`          | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `num_nonnulls(incident_id,quality_event_id,risk_id,assessment_id) = 1 and verified_by <> owner_id`
- Index: (assessment_id), (incident_id), (owner_id), (quality_event_id), (risk_id), (verified_by)

### Analytics

| Module               | Tables                                        |
| -------------------- | --------------------------------------------- |
| BusinessAnalytics    | Reads other tables; stores nothing of its own |
| ClinicalAnalytics    | Reads other tables; stores nothing of its own |
| OperationalAnalytics | Reads other tables; stores nothing of its own |
| PopulationHealth     | Reads other tables; stores nothing of its own |
| Dashboards           | Reads other tables; stores nothing of its own |
| Reporting            | `analytics_report_runs`                       |

#### `analytics_report_runs` — Reporting

State: designed, no migration yet. A group with fewer people than `smallest_group` is hidden, so nobody can be recognised. The number 10 needs privacy approval.

| Column           | Type           | Nullable | Reference / rule                                    |
| ---------------- | -------------- | -------- | --------------------------------------------------- |
| `workspace_id`   | `uuid`         | Yes      | FK → `workspaces.id`                                |
| `requested_by`   | `uuid`         | No       | FK → `users.id`                                     |
| `report_kind`    | `varchar(64)`  | No       | —                                                   |
| `purpose`        | `varchar(255)` | No       | —                                                   |
| `parameters`     | `jsonb`        | No       | —                                                   |
| `smallest_group` | `smallint`     | No       | —                                                   |
| `document_id`    | `uuid`         | Yes      | FK → `documents.id`                                 |
| `status`         | `varchar(16)`  | No       | Allowed: `queued`, `running`, `completed`, `failed` |
| `finished_at`    | `timestamptz`  | Yes      | —                                                   |
| `error_code`     | `varchar(64)`  | Yes      | —                                                   |

**Constraints / indexes:**

- Check: `smallest_group >= 10`
- Index: (document_id), (requested_by), (workspace_id)

### ContentManagement

| Module          | Tables                                           |
| --------------- | ------------------------------------------------ |
| Pages           | `content_pages`, `job_openings`                  |
| Articles        | `articles`, `health_questions`, `health_answers` |
| Announcements   | `announcements`                                  |
| Banners         | `banners`                                        |
| FeaturedContent | `featured_content`                               |
| Media           | `media_assets`                                   |
| SEO             | `seo_metadata`                                   |

#### `content_pages` — Pages

State: designed, no migration yet.

| Column               | Type           | Nullable | Reference / rule                                        |
| -------------------- | -------------- | -------- | ------------------------------------------------------- |
| `page_type`          | `varchar(16)`  | No       | Allowed: `page`, `help`, `faq`, `legal`, `partner`      |
| `slug`               | `varchar(190)` | No       | —                                                       |
| `language`           | `varchar(16)`  | No       | Allowed: `en`, `bn`                                     |
| `title`              | `varchar(200)` | No       | —                                                       |
| `body`               | `text`         | No       | —                                                       |
| `author_id`          | `uuid`         | No       | FK → `users.id`                                         |
| `publication_status` | `varchar(16)`  | No       | Allowed: `draft`, `in_review`, `published`, `archived`  |
| `published_at`       | `timestamptz`  | Yes      | —                                                       |
| `position`           | `integer`      | Yes      | —                                                       |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (page_type, slug, language)
- Check: `publication_status <> 'published' or published_at is not null`
- Index: (author_id)

#### `articles` — Articles

State: designed, no migration yet. A health article needs a named medical reviewer before it is published.

| Column                | Type           | Nullable | Reference / rule                                        |
| --------------------- | -------------- | -------- | ------------------------------------------------------- |
| `category`            | `varchar(16)`  | No       | Allowed: `news`, `health`                               |
| `slug`                | `varchar(190)` | No       | —                                                       |
| `language`            | `varchar(16)`  | No       | Allowed: `en`, `bn`                                     |
| `title`               | `varchar(200)` | No       | —                                                       |
| `summary`             | `text`         | Yes      | —                                                       |
| `body`                | `text`         | No       | —                                                       |
| `author_id`           | `uuid`         | No       | FK → `users.id`                                         |
| `medical_reviewer_id` | `uuid`         | Yes      | FK → `professionals.id`                                 |
| `reviewed_on`         | `date`         | Yes      | —                                                       |
| `publication_status`  | `varchar(16)`  | No       | Allowed: `draft`, `in_review`, `published`, `archived`  |
| `published_at`        | `timestamptz`  | Yes      | —                                                       |
| `specialty_id`        | `uuid`         | Yes      | FK → `specialties.id`; New column                       |
| `cover_media_id`      | `uuid`         | Yes      | FK → `media_assets.id`; New column                      |
| `version`             | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (slug, language)
- Check: `publication_status <> 'published' or published_at is not null`
- Check: `category <> 'health' or publication_status <> 'published' or medical_reviewer_id is not null`
- Index: (author_id), (medical_reviewer_id)
- Index: (specialty_id, publication_status)

#### `announcements` — Announcements

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                              |
| -------------- | -------------- | -------- | ------------------------------------------------------------- |
| `workspace_id` | `uuid`         | Yes      | FK → `workspaces.id`                                          |
| `audience`     | `varchar(16)`  | No       | Allowed: `everyone`, `patients`, `professionals`, `workspace` |
| `title`        | `varchar(200)` | No       | —                                                             |
| `body`         | `text`         | No       | —                                                             |
| `created_by`   | `uuid`         | No       | FK → `users.id`                                               |
| `starts_at`    | `timestamptz`  | No       | —                                                             |
| `ends_at`      | `timestamptz`  | Yes      | —                                                             |
| `status`       | `varchar(16)`  | No       | Allowed: `draft`, `published`, `archived`                     |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused       |

**Constraints / indexes:**

- Check: `ends_at > starts_at`
- Check: `(audience = 'workspace') = (workspace_id is not null)`
- Index: (created_by), (workspace_id)

#### `banners` — Banners

State: designed, no migration yet.

| Column             | Type           | Nullable | Reference / rule                                        |
| ------------------ | -------------- | -------- | ------------------------------------------------------- |
| `title`            | `varchar(200)` | No       | —                                                       |
| `media_id`         | `uuid`         | Yes      | FK → `media_assets.id`                                  |
| `destination_path` | `varchar(300)` | Yes      | —                                                       |
| `starts_at`        | `timestamptz`  | No       | —                                                       |
| `ends_at`          | `timestamptz`  | Yes      | —                                                       |
| `position`         | `integer`      | No       | —                                                       |
| `status`           | `varchar(16)`  | No       | Allowed: `draft`, `published`, `archived`               |
| `version`          | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `ends_at > starts_at`
- Check: `destination_path like '/%' and destination_path not like '//%'`
- Index: (media_id)

#### `featured_content` — FeaturedContent

State: designed, no migration yet. `sponsored` must be shown to the visitor.

| Column                | Type          | Nullable | Reference / rule                                        |
| --------------------- | ------------- | -------- | ------------------------------------------------------- |
| `page_id`             | `uuid`        | Yes      | FK → `content_pages.id`                                 |
| `article_id`          | `uuid`        | Yes      | FK → `articles.id`                                      |
| `provider_profile_id` | `uuid`        | Yes      | FK → `provider_profiles.id`                             |
| `position`            | `integer`     | No       | —                                                       |
| `sponsored`           | `boolean`     | No       | Default `false`                                         |
| `starts_at`           | `timestamptz` | No       | —                                                       |
| `ends_at`             | `timestamptz` | Yes      | —                                                       |
| `status`              | `varchar(16)` | No       | Allowed: `active`, `inactive`                           |
| `version`             | `integer`     | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: `num_nonnulls(page_id,article_id,provider_profile_id) = 1`
- Index: (article_id), (page_id), (provider_profile_id)

#### `media_assets` — Media

State: in the code today.

| Column               | Type           | Nullable | Reference / rule                                                              |
| -------------------- | -------------- | -------- | ----------------------------------------------------------------------------- |
| `document_id`        | `uuid`         | No       | FK → `documents.id`                                                           |
| `alt_text`           | `varchar(300)` | No       | —                                                                             |
| `credit`             | `varchar(200)` | Yes      | —                                                                             |
| `publication_status` | `varchar(16)`  | No       | Allowed: `draft`, `published`, `archived`                                     |
| `purpose`            | `varchar(16)`  | No       | Allowed: `photo`, `logo`, `cover`, `gallery`, `article`, `banner`; New column |
| `width_px`           | `integer`      | Yes      | New column                                                                    |
| `height_px`          | `integer`      | Yes      | New column                                                                    |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused                       |

**Constraints / indexes:**

- Unique (document_id)

#### `seo_metadata` — SEO

State: designed, no migration yet.

| Column           | Type           | Nullable | Reference / rule                                        |
| ---------------- | -------------- | -------- | ------------------------------------------------------- |
| `page_id`        | `uuid`         | Yes      | FK → `content_pages.id`                                 |
| `article_id`     | `uuid`         | Yes      | FK → `articles.id`                                      |
| `route_path`     | `varchar(300)` | Yes      | —                                                       |
| `title`          | `varchar(200)` | No       | —                                                       |
| `description`    | `varchar(320)` | Yes      | —                                                       |
| `canonical_path` | `varchar(300)` | Yes      | —                                                       |
| `noindex`        | `boolean`      | No       | Default `false`                                         |
| `version`        | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (article_id) when article_id IS NOT NULL
- Unique (page_id) when page_id IS NOT NULL
- Unique (route_path) when route_path IS NOT NULL
- Check: `num_nonnulls(page_id,article_id,route_path) = 1`

#### `job_openings` — Pages

State: designed, no migration yet.

| Column               | Type           | Nullable | Reference / rule                                        |
| -------------------- | -------------- | -------- | ------------------------------------------------------- |
| `slug`               | `varchar(190)` | No       | —                                                       |
| `title`              | `varchar(200)` | No       | —                                                       |
| `location`           | `varchar(150)` | No       | —                                                       |
| `body`               | `text`         | No       | —                                                       |
| `closes_on`          | `date`         | Yes      | —                                                       |
| `publication_status` | `varchar(16)`  | No       | Allowed: `draft`, `published`, `closed`                 |
| `version`            | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (slug)

#### `health_questions` — Articles

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Public health questions answered by verified professionals. Not for emergencies or personal diagnosis.

| Column              | Type           | Nullable | Reference / rule                                               |
| ------------------- | -------------- | -------- | -------------------------------------------------------------- |
| `asked_by`          | `uuid`         | No       | FK → `users.id`; never shown publicly                          |
| `specialty_id`      | `uuid`         | Yes      | FK → `specialties.id`                                          |
| `title`             | `varchar(200)` | No       | —                                                              |
| `body`              | `text`         | No       | Public once published; the form warns against personal details |
| `moderation_status` | `varchar(16)`  | No       | Allowed: `pending`, `published`, `rejected`; Default `pending` |
| `moderated_by`      | `uuid`         | Yes      | FK → `users.id`                                                |
| `published_at`      | `timestamptz`  | Yes      | —                                                              |
| `version`           | `integer`      | No       | Goes up by one on every change; an old value is refused        |

**Constraints / indexes:**

- Index: (specialty_id, moderation_status, published_at)

#### `health_answers` — Articles

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column              | Type          | Nullable | Reference / rule                                               |
| ------------------- | ------------- | -------- | -------------------------------------------------------------- |
| `question_id`       | `uuid`        | No       | FK → `health_questions.id`                                     |
| `professional_id`   | `uuid`        | No       | FK → `professionals.id`; published and verified                |
| `body`              | `text`        | No       | —                                                              |
| `moderation_status` | `varchar(16)` | No       | Allowed: `pending`, `published`, `rejected`; Default `pending` |
| `helpful_count`     | `integer`     | No       | Default `0`                                                    |
| `published_at`      | `timestamptz` | Yes      | —                                                              |
| `version`           | `integer`     | No       | Goes up by one on every change; an old value is refused        |

**Constraints / indexes:**

- Index: (question_id, moderation_status), (professional_id)

### SharedServices

| Module             | Tables                                                                                |
| ------------------ | ------------------------------------------------------------------------------------- |
| Communication      | `communication_preferences`                                                           |
| Notifications      | `notifications`, `notification_deliveries`, `outbox_events`, `notification_templates` |
| Messaging          | `message_threads`, `message_participants`, `messages`, `message_attachments`          |
| DocumentManagement | `documents`, `document_records`, `private_object_writes`                              |
| Search             | `search_synonyms`                                                                     |
| Workflow           | `workflow_instances`, `workflow_steps`                                                |
| Webhooks           | `webhook_subscriptions`, `webhook_deliveries`                                         |
| Support            | `support_tickets`, `support_messages`, `contact_messages`                             |

#### `documents` — DocumentManagement

The patient upload migration uses `documents.id` as the foreign key to `private_object_writes.id`. This slice requires `patient_id` and leaves the planned `workspace_id` column for a future workspace upload flow. A file opens only after a clean scan and an access check.

| Column          | Type           | Nullable | Reference / rule                                        |
| --------------- | -------------- | -------- | ------------------------------------------------------- |
| `patient_id`    | `uuid`         | Yes      | FK → `patients.id`                                      |
| `workspace_id`  | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `uploaded_by`   | `uuid`         | No       | FK → `users.id`                                         |
| `title`         | `varchar(255)` | No       | —                                                       |
| `document_type` | `varchar(64)`  | No       | —                                                       |
| `storage_disk`  | `varchar(24)`  | No       | —                                                       |
| `storage_key`   | `varchar(255)` | No       | —                                                       |
| `content_type`  | `varchar(100)` | No       | —                                                       |
| `size_bytes`    | `bigint`       | No       | —                                                       |
| `sha256`        | `char(64)`     | No       | —                                                       |
| `scan_status`   | `varchar(16)`  | No       | Allowed: `pending`, `clean`, `infected`, `failed`       |
| `status`        | `varchar(16)`  | No       | Allowed: `active`, `archived`                           |
| `captured_on`   | `date`         | Yes      | —                                                       |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (storage_key)
- Check: size_bytes > 0 and num_nonnulls(patient_id,workspace_id) > 0
- Index: (patient_id), (uploaded_by), (workspace_id)

#### `document_records` — DocumentManagement

State: designed, no migration yet.

| Column        | Type   | Nullable | Reference / rule          |
| ------------- | ------ | -------- | ------------------------- |
| `document_id` | `uuid` | No       | FK → `documents.id`       |
| `record_id`   | `uuid` | No       | FK → `patient_records.id` |

**Constraints / indexes:**

- Unique (document_id, record_id)
- Index: (record_id)

#### `communication_preferences` — Communication

State: in the code today. Security messages cannot be turned off. Only choices are stored: without one, in-app is on and the other channels are off.

| Column     | Type          | Nullable | Reference / rule                                                          |
| ---------- | ------------- | -------- | ------------------------------------------------------------------------- |
| `user_id`  | `uuid`        | No       | FK → `users.id`                                                           |
| `category` | `varchar(16)` | No       | Allowed: `appointments`, `results`, `billing`, `care`, `security`, `news` |
| `channel`  | `varchar(16)` | No       | Allowed: `in_app`, `email`, `sms`                                         |
| `enabled`  | `boolean`     | No       | Default `false`                                                           |

**Constraints / indexes:**

- Unique (user_id, category, channel)
- Check: enabled or category <> 'security'

#### `notifications` — Notifications

State: in the code today, changes designed. The text is built from the template when shown, so no health detail is stored here.

| Column         | Type           | Nullable | Reference / rule                                                          |
| -------------- | -------------- | -------- | ------------------------------------------------------------------------- |
| `user_id`      | `uuid`         | No       | FK → `users.id`; Changes from bigint                                      |
| `category`     | `varchar(16)`  | No       | Allowed: `appointments`, `results`, `billing`, `care`, `security`, `news` |
| `template_key` | `varchar(100)` | No       | —                                                                         |
| `subject_type` | `varchar(64)`  | Yes      | —                                                                         |
| `subject_id`   | `uuid`         | Yes      | —                                                                         |
| `read_at`      | `timestamptz`  | Yes      | —                                                                         |

**Constraints / indexes:**

- Index: (user_id, created_at)

#### `message_threads` — Messaging

State: in the code today.

| Column            | Type           | Nullable | Reference / rule                                        |
| ----------------- | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`    | `uuid`         | No       | FK → `workspaces.id`                                    |
| `patient_id`      | `uuid`         | No       | FK → `patients.id`                                      |
| `appointment_id`  | `uuid`         | Yes      | FK → `appointments.id`                                  |
| `subject`         | `varchar(200)` | No       | —                                                       |
| `status`          | `varchar(16)`  | No       | Allowed: `open`, `closed`                               |
| `last_message_at` | `timestamptz`  | No       | —                                                       |
| `version`         | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Index: (appointment_id), (patient_id), (workspace_id)

#### `message_participants` — Messaging

State: in the code today.

| Column         | Type          | Nullable | Reference / rule          |
| -------------- | ------------- | -------- | ------------------------- |
| `thread_id`    | `uuid`        | No       | FK → `message_threads.id` |
| `user_id`      | `uuid`        | No       | FK → `users.id`           |
| `status`       | `varchar(16)` | No       | Allowed: `active`, `left` |
| `last_read_at` | `timestamptz` | Yes      | —                         |

**Constraints / indexes:**

- Unique (thread_id, user_id)
- Index: (user_id)

#### `messages` — Messaging

State: in the code today. A message never changes. Not for emergencies. The page must say so.

| Column           | Type          | Nullable | Reference / rule              |
| ---------------- | ------------- | -------- | ----------------------------- |
| `thread_id`      | `uuid`        | No       | FK → `message_threads.id`     |
| `sender_id`      | `uuid`        | No       | FK → `users.id`               |
| `body_encrypted` | `text`        | No       | Encrypted before it is stored |
| `sent_at`        | `timestamptz` | No       | —                             |

**Constraints / indexes:**

- Index: (sender_id), (thread_id, sent_at)

#### `workflow_instances` — Workflow

State: designed, no migration yet.

| Column             | Type           | Nullable | Reference / rule                                        |
| ------------------ | -------------- | -------- | ------------------------------------------------------- |
| `workspace_id`     | `uuid`         | Yes      | FK → `workspaces.id`                                    |
| `workflow_key`     | `varchar(100)` | No       | —                                                       |
| `workflow_version` | `varchar(32)`  | No       | —                                                       |
| `subject_type`     | `varchar(64)`  | No       | —                                                       |
| `subject_id`       | `uuid`         | No       | —                                                       |
| `started_by`       | `uuid`         | Yes      | FK → `users.id`                                         |
| `status`           | `varchar(16)`  | No       | Allowed: `running`, `completed`, `cancelled`            |
| `finished_at`      | `timestamptz`  | Yes      | —                                                       |
| `version`          | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (workflow_key, subject_type, subject_id) when status = 'running'
- Index: (started_by), (workspace_id)

#### `workflow_steps` — Workflow

State: designed, no migration yet.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `instance_id`  | `uuid`         | No       | FK → `workflow_instances.id`                            |
| `step_key`     | `varchar(100)` | No       | —                                                       |
| `position`     | `smallint`     | No       | —                                                       |
| `assigned_to`  | `uuid`         | Yes      | FK → `users.id`                                         |
| `due_at`       | `timestamptz`  | Yes      | —                                                       |
| `completed_by` | `uuid`         | Yes      | FK → `users.id`                                         |
| `completed_at` | `timestamptz`  | Yes      | —                                                       |
| `status`       | `varchar(16)`  | No       | Allowed: `waiting`, `open`, `done`, `skipped`           |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (instance_id, step_key)
- Index: (assigned_to), (completed_by)

#### `webhook_subscriptions` — Webhooks

State: designed, no migration yet.

| Column              | Type           | Nullable | Reference / rule                                        |
| ------------------- | -------------- | -------- | ------------------------------------------------------- |
| `connection_id`     | `uuid`         | No       | FK → `system_connections.id`                            |
| `event_type`        | `varchar(120)` | No       | —                                                       |
| `target_url`        | `varchar(500)` | No       | —                                                       |
| `secret_encrypted`  | `text`         | No       | Encrypted before it is stored                           |
| `secret_rotated_at` | `timestamptz`  | Yes      | —                                                       |
| `status`            | `varchar(16)`  | No       | Allowed: `active`, `paused`, `disabled`                 |
| `version`           | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (connection_id, event_type, target_url) when status <> 'disabled'
- Check: `target_url like 'https://%'`
- Index: (connection_id)

#### `webhook_deliveries` — Webhooks

State: designed, no migration yet.

| Column            | Type          | Nullable | Reference / rule                          |
| ----------------- | ------------- | -------- | ----------------------------------------- |
| `subscription_id` | `uuid`        | No       | FK → `webhook_subscriptions.id`           |
| `outbox_event_id` | `uuid`        | No       | FK → `outbox_events.id`                   |
| `attempts`        | `smallint`    | No       | Default `0`                               |
| `response_code`   | `smallint`    | Yes      | —                                         |
| `next_attempt_at` | `timestamptz` | Yes      | —                                         |
| `delivered_at`    | `timestamptz` | Yes      | —                                         |
| `status`          | `varchar(16)` | No       | Allowed: `pending`, `delivered`, `failed` |

**Constraints / indexes:**

- Unique (subscription_id, outbox_event_id)
- Index: (next_attempt_at) when status = 'pending', (outbox_event_id)

#### `support_tickets` — Support

State: in the code today. Not assigned to one person yet: every support user sees all tickets.

| Column          | Type           | Nullable | Reference / rule                                              |
| --------------- | -------------- | -------- | ------------------------------------------------------------- |
| `requester_id`  | `uuid`         | No       | FK → `users.id`                                               |
| `workspace_id`  | `uuid`         | Yes      | FK → `workspaces.id`                                          |
| `ticket_number` | `varchar(32)`  | No       | —                                                             |
| `category`      | `varchar(64)`  | No       | —                                                             |
| `subject`       | `varchar(200)` | No       | —                                                             |
| `priority`      | `varchar(16)`  | No       | Allowed: `low`, `normal`, `high`, `urgent`                    |
| `escalated_at`  | `timestamptz`  | Yes      | —                                                             |
| `resolved_at`   | `timestamptz`  | Yes      | —                                                             |
| `status`        | `varchar(16)`  | No       | Allowed: `open`, `waiting`, `escalated`, `resolved`, `closed` |
| `version`       | `integer`      | No       | Goes up by one on every change; an old value is refused       |

**Constraints / indexes:**

- Unique (ticket_number)
- Index: (requester_id), (status, priority, created_at), (workspace_id)

#### `support_messages` — Support

State: in the code today.

| Column      | Type          | Nullable | Reference / rule              |
| ----------- | ------------- | -------- | ----------------------------- |
| `ticket_id` | `uuid`        | No       | FK → `support_tickets.id`     |
| `author_id` | `uuid`        | No       | FK → `users.id`               |
| `body`      | `text`        | No       | Encrypted before it is stored |
| `internal`  | `boolean`     | No       | Default `false`               |
| `sent_at`   | `timestamptz` | No       | —                             |

**Constraints / indexes:**

- Index: (author_id), (ticket_id, sent_at)

#### `notification_deliveries` — Notifications

State: designed, no migration yet.

| Column            | Type           | Nullable | Reference / rule                                  |
| ----------------- | -------------- | -------- | ------------------------------------------------- |
| `notification_id` | `uuid`         | No       | FK → `notifications.id`                           |
| `channel`         | `varchar(16)`  | No       | Allowed: `email`, `sms`                           |
| `status`          | `varchar(16)`  | No       | Allowed: `pending`, `sent`, `delivered`, `failed` |
| `attempts`        | `smallint`     | No       | Default `0`                                       |
| `provider_ref`    | `varchar(190)` | Yes      | —                                                 |
| `next_attempt_at` | `timestamptz`  | Yes      | —                                                 |
| `error_code`      | `varchar(64)`  | Yes      | —                                                 |

**Constraints / indexes:**

- Unique (notification_id, channel)
- Index: (status, next_attempt_at)

#### `outbox_events` — Notifications

State: designed, no migration yet. Saved in the same transaction as the change, then sent by the worker. Holds IDs only, never health details.

| Column            | Type           | Nullable | Reference / rule |
| ----------------- | -------------- | -------- | ---------------- |
| `event_type`      | `varchar(120)` | No       | —                |
| `subject_type`    | `varchar(64)`  | No       | —                |
| `subject_id`      | `uuid`         | No       | —                |
| `organization_id` | `uuid`         | Yes      | Index; scope: `organizations.id` |
| `payload`         | `jsonb`        | No       | —                |
| `available_at`    | `timestamptz`  | No       | —                |
| `processed_at`    | `timestamptz`  | Yes      | —                |
| `attempts`        | `smallint`     | No       | Default `0`      |
| `last_error_code` | `varchar(64)`  | Yes      | —                |

**Constraints / indexes:**

- Index: (available_at) when processed_at IS NULL
- Index: (organization_id)

#### `message_attachments` — Messaging

State: designed, no migration yet.

| Column        | Type   | Nullable | Reference / rule    |
| ------------- | ------ | -------- | ------------------- |
| `message_id`  | `uuid` | No       | FK → `messages.id`  |
| `document_id` | `uuid` | No       | FK → `documents.id` |

**Constraints / indexes:**

- Unique (message_id, document_id)
- Index: (document_id)

#### `private_object_writes` — DocumentManagement

State: in the code today. Tracks each file upload so an unfinished one can be found and removed.

| Column         | Type           | Nullable | Reference / rule |
| -------------- | -------------- | -------- | ---------------- |
| `disk`         | `varchar(24)`  | No       | —                |
| `object_key`   | `varchar(255)` | No       | —                |
| `sha256`       | `char(64)`     | No       | —                |
| `size`         | `integer`      | No       | —                |
| `mime`         | `varchar(32)`  | No       | —                |
| `finalized_at` | `timestamptz`  | Yes      | —                |

**Constraints / indexes:**

- Unique (object_key)
- Index: (finalized_at, created_at)

#### `contact_messages` — Support

State: in the code today. From the public contact and partner pages. Nothing deletes old messages yet; the period must be approved.

| Column    | Type           | Nullable | Reference / rule                                          |
| --------- | -------------- | -------- | --------------------------------------------------------- |
| `name`    | `varchar(150)` | No       | —                                                         |
| `email`   | `varchar(254)` | No       | —                                                         |
| `topic`   | `varchar(16)`  | No       | Allowed: `general`, `partner`, `press`, `career`, `other` |
| `body`    | `text`         | No       | Encrypted before it is stored                             |
| `status`  | `varchar(16)`  | No       | Allowed: `new`, `handled`, `spam`                         |
| `version` | `integer`      | No       | Goes up by one on every change; an old value is refused   |

**Constraints / indexes:**

- Index: (status, created_at)

#### `notification_templates` — Notifications

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `template_key` | `varchar(100)` | No       | Matches `notifications.template_key`                    |
| `channel`      | `varchar(16)`  | No       | Allowed: `in_app`, `email`, `sms`, `push`               |
| `language`     | `varchar(16)`  | No       | Allowed: `en`, `bn`; Default `en`                       |
| `subject`      | `varchar(200)` | Yes      | —                                                       |
| `body`         | `text`         | No       | No health details; links to the app instead             |
| `variables`    | `jsonb`        | Yes      | Allowed placeholder names                               |
| `status`       | `varchar(16)`  | No       | Allowed: `draft`, `active`, `retired`; Default `draft`  |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Unique (template_key, channel, language)

#### `search_synonyms` — Search

State: designed, no migration yet. Added in the 19 December 2026 ecosystem review. Maps everyday words to a specialty, service or test, so "heart" finds Cardiology.

| Column         | Type           | Nullable | Reference / rule                                        |
| -------------- | -------------- | -------- | ------------------------------------------------------- |
| `term`         | `varchar(120)` | No       | Plain word people type, for example `heart`             |
| `specialty_id` | `uuid`         | Yes      | FK → `specialties.id`                                   |
| `service_id`   | `uuid`         | Yes      | FK → `service_catalog.id`                               |
| `test_id`      | `uuid`         | Yes      | FK → `test_catalog.id`                                  |
| `language`     | `varchar(16)`  | No       | Allowed: `en`, `bn`; Default `en`                       |
| `status`       | `varchar(16)`  | No       | Allowed: `active`, `retired`; Default `active`          |
| `version`      | `integer`      | No       | Goes up by one on every change; an old value is refused |

**Constraints / indexes:**

- Check: exactly one of specialty_id, service_id, test_id
- Unique (term, language, specialty_id, service_id, test_id)
- Index: trigram on term

## Security, indexes and lifecycle

| Area          | Required design / acceptance                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Authorization | Authenticate; resolve active membership/workspace; check role/capability, object, purpose and consent; deny by default. Admin cannot read patient records by default.                                                                                                                                                                                                                                                                                               |
| Consent       | Validate grantor authority; explicit recipient, purpose, actions and resource scope; valid_from <= now < valid_until when present; revoked grants never revive; version changes audited. A relationship or accepted connection does not grant access.                                                                                                                                                                                                               |
| Revocation    | Recheck before every protected read, export, link redemption, queued operation and AI output. Serialize sensitive reads/writes against grant changes as appropriate; invalidate caches; already exported copies cannot be recalled.                                                                                                                                                                                                                                 |
| RLS           | Defense in depth after policy matrix and threat model. Use transaction-scoped trusted context, connection pool reset, FORCE ROW LEVEL SECURITY where appropriate; deny absent context. Test owner bypass, background workers and cross-tenant joins. Do not assume RLS is implemented.                                                                                                                                                                              |
| Secrets       | Hash random session/reset/share tokens; password hashes via framework; connector access keys are stored only as a digest; webhook secrets are encrypted. No raw credentials or clinical payloads in logs.                                                                                                                                                                                                                                                           |
| Documents     | Private object storage, validated MIME and size, scan/quarantine, authorized short-lived download, no public object URLs for PHI.                                                                                                                                                                                                                                                                                                                                   |
| Indexes       | FK indexes as query patterns require; patient_records(patient_id,event_at DESC,id), patient_records(workspace_id,patient_id,event_at DESC,id), memberships(workspace_id,user_id), consent_grants(patient_id,status,valid_from), exchange_transactions(connection_id,status,received_at), audit_events(target_type,target_id,occurred_at), appointments(workspace_id,starts_at,id). Verify EXPLAIN on representative synthetic data; no speculative index explosion. |
| Public search | Only approved fields and published records, six categories. Optional PostgreSQL tsvector GIN or pg_trgm after benchmarking; stable sort plus id; allowlisted fields, capped pages; never mix private records into public index.                                                                                                                                                                                                                                     |
| Audit         | Append-only event writes; actor, action, target ID, outcome, correlation and time. Separate DB grants; no PHI, passwords or tokens. Retention subject to approved policy.                                                                                                                                                                                                                                                                                           |
| Recovery      | Encrypted backups, restricted restore, point-in-time recovery when configured, test restore and migration upgrade. No production migrate:fresh.                                                                                                                                                                                                                                                                                                                     |

## Interoperability and AI persistence

FHIR R4 initial profile: Patient resolves via verified external_patient_mappings; Observation maps to observations plus patient_records; DiagnosticReport maps to diagnostic_reports with explicit result references; Bundle maps to exchange_transactions and transformation_outcomes. Validate resource type, required supported subset, references, source identity, version and authorized patient. Same idempotency key + same digest returns prior outcome; changed digest is conflict. Duplicate resource/version cannot overwrite clinician records; reject or review conflict. Commit atomic accepted bundle and provenance before advancing cursor. Unsupported content fails safely. Payload storage is optional encrypted private quarantine with approved retention; no unrestricted URLs or arbitrary external requests. No full FHIR conformance, HL7 v2 or DICOM claim.

AI uses ai_requests, ai_request_sources and ai_outputs under Laravel ownership. Assistant, clinical_intelligence, documents, extraction, summarization, retrieval, safety and evaluation may be stateless; no required AI-owned database. Document metadata lives in documents; retrieval is authorized and scoped. Evaluation fixtures are synthetic and version-controlled; safety checks return sanitized codes. No raw prompts by default; output is derived sensitive data with source lineage and review state. No autonomous clinical write. Full AI extensions may add controlled knowledge indexing and workflow runs only after privacy and model approval; vector storage is optional and stays in the AI service's own `intelligence` schema.

## Migration and implementation sequence

Build in this order. Each stage gives people something that works, and each needs the ones before it.

1. Accounts, patients and consent: user IDs to UUID, `timestamptz`, phone and second sign-in step, patient identifiers, guardians, proof of consent.
2. Appointments, check-in, documents, messages and notifications.
3. Visits, prescriptions, laboratory and pharmacy dispensing.
4. Follow-up care.
5. Hospital operations: admission, beds, nursing, theatre, blood.
6. Marketplace and finance.
7. Supply. `product_batches` and `stock_movements` come early, with pharmacy dispensing in stage 3.
8. Connections, governance and support. `retention_rules` and `legal_holds` come before any real data is deleted.
9. AI, analytics and content. AI stays off until its workflow and model are verified.
10. Emergency response, after signed partners and a separate safety review.

Some tables link to a table from a later stage. Create the column in its own stage and add the link when the other table exists. The new design needs the PostgreSQL extension `btree_gist`, which the migration role must install.

Back up before the user ID and time changes; they cannot be undone by a migration. Later stages only add tables and columns, so a release can be withdrawn without losing data. Never use `migrate:fresh` on real data.

## Acceptance tests and seed plan

- Deterministic fictional patient A/B, delegate, two unrelated workspaces, professional, admin, six published catalogue categories, one unpublished result. No real PHI.
- Duplicate email, invalid FK, duplicate active membership/connection, mismatched scope, incorrect clinical subtype, invalid date range and invalid money/unit shape must fail.
- Patient A cannot read B; workspace X cannot read Y; admin cannot read clinical records without explicit authorization; accepted connection alone denies; authorized grant allows only scoped actions; revoke then deny share link, export and AI result.
- Concurrent slot booking, duplicate import, differing payload with same idempotency key, wrong external patient mapping, malformed bundle and failed cursor update are tested.
- Final note amendment preserves original; report observations remain linked; timeline orders by clinical event time not import time; graph links correspond to source records.
- Two patients in one bed, two bookings in one theatre, overlapping doctor slots, selling more stock than exists, dispensing a recalled batch, an unbalanced journal, changing an issued invoice or prescription, and approving one's own refund must all fail on PostgreSQL.
- Test private file access and revocation, log redaction, backup restore, clean migrations and forward upgrade on real PostgreSQL test database. SQLite is insufficient for PostgreSQL-specific behavior.

## Route-to-data contract and verification

Every operation in the corresponding route registry must be mapped to an owner module, request/response schema, policy, affected tables or projection, transaction boundary and tests before implementation. Frontend pages do not imply separate tables. Read models are projections, not a table per screen. Route aliases and action routes share authoritative entities. No destructive delete for finalized clinical, audit or posted financial history. The module inventory above covers registry modules, not an individually approved payload specification for every route.

## Open decisions

These need a person with the right authority. The design uses the strict choice until then.

- **Clinic access after consent is revoked.** A clinic cannot read even its own records today. A lawyer must say whether it has a duty to keep and use them.
- **Emergency access.** An emergency claim is recorded but opens nothing until a clinical policy is approved.
- **Clinical rules.** Critical result limits, triage scales, medicine safety alerts and code lists (ICD-11, LOINC, DGDA) need a clinician.
- **Finance rules.** VAT rates, exempt services, rounding and claim rules need an accountant.
- **Retention and data location.** How long each kind of record is kept, and whether it must stay in Bangladesh, need a lawyer.
- **SMS and payment companies.** Not chosen. Email stays required until an SMS provider is approved.
- **Connected apps page.** The Account app has `/connected-apps`, but no operation or rule exists for outside apps, so no table is designed for it.

## Verification

Checked on 2026-12-16 with PostgreSQL 16 in a temporary container and made-up data:

- The present schema, the changes and all new tables were built together without errors.
- Each of the 208 tables added after stage 1 accepted a correct row.
- 41 checks of important rules behaved as designed, including those listed under acceptance tests.
- Every column in this document and the dictionary was generated from that database.

Not done: migrations, models, operations for the new tables, speed tests with large data, and the project's own test suite against this design. SQLite, used by most tests today, does not support the overlap rules, so those tests must run on PostgreSQL.

#### `processing_records` — DataRetention

State: in the code today (Slice 26). A record of processing activity (PDPO s.18–19): what is processed, why, and for how long the record is kept (at least five years).

| Column                 | Type          | Nullable | Reference / rule                                                                                  |
| ---------------------- | ------------- | -------- | ------------------------------------------------------------------------------------------------- |
| `workspace_id`         | `uuid`        | Yes      | FK → `workspaces.id`                                                                              |
| `purpose`              | `varchar(190)` | No       | —                                                                                                 |
| `data_categories`      | `json`        | No       | —                                                                                                 |
| `legal_basis`          | `varchar(64)` | No       | Allowed: `consent`, `contract`, `legal_obligation`, `vital_interest`, `public_task`, `legitimate_interest` |
| `retention_days`       | `integer`     | No       | At least 1825                                                                                     |
| `cross_border_transfer` | `boolean`    | No       | Default `false`                                                                                   |
| `recorded_by`          | `uuid`        | No       | FK → `users.id`                                                                                 |
| `reviewed_at`          | `timestamptz` | Yes      | —                                                                                                 |
| `version`              | `integer`     | No       | Default `1`                                                                                       |

**Constraints / indexes:**

- Index: (workspace_id)

#### `specimen_events` — SpecimenManagement

State: in the code today (Slice 28). The append-only chain of a specimen's steps (created, collected, received, rejected, discarded), gap G-18.

| Column        | Type          | Nullable | Reference / rule                                                          |
| ------------- | ------------- | -------- | ------------------------------------------------------------------------- |
| `specimen_id` | `uuid`        | No       | FK → `specimens.id`                                                     |
| `actor_id`    | `uuid`        | Yes      | FK → `users.id`                                                         |
| `event_type`  | `varchar(32)` | No       | Allowed: `created`, `collected`, `received`, `rejected`, `discarded`      |
| `from_status` | `varchar(16)` | Yes      | —                                                                         |
| `to_status`   | `varchar(16)` | Yes      | —                                                                         |
| `note`        | `text`        | Yes      | —                                                                         |
| `sequence`    | `integer`     | No       | Unique per specimen                                                       |
| `occurred_at` | `timestamptz` | No       | —                                                                         |

**Constraints / indexes:**

- Unique (specimen_id, sequence)
- Index: (specimen_id, occurred_at)
- Append only on PostgreSQL: the database refuses changes and deletion

#### `inbound_messages` — IntegrationGateway

State: in the code today (Slice 29). One row per message a connected external system sent, whatever became of it: the channel-agnostic store beside `exchange_transactions` (gap G-19).

| Column          | Type           | Nullable | Reference / rule                                                                                          |
| --------------- | -------------- | -------- | --------------------------------------------------------------------------------------------------------- |
| `connection_id`   | `uuid`           | No       | FK → `system_connections.id`                                                                        |
| `message_key`     | `varchar(128)`   | No       | The sender's Idempotency-Key, or a generated key when the header was missing                              |
| `channel`         | `varchar(24)`    | No       | Allowed: `fhir_r4`, `hl7_v2`, `json`                                                             |
| `message_type`    | `varchar(64)`    | Yes      | e.g. `Bundle`                                                                                          |
| `payload_digest`  | `char(64)`        | No       | SHA-256 of the raw message                                                                                |
| `payload`         | `longtext`        | Yes      | Encrypted raw message; cleared once processed, when the import is not retryable, or after 7 days          |
| `status`          | `varchar(16)`    | No       | Allowed: `received`, `processed`, `failed`                                                     |
| `error_code`      | `varchar(64)`    | Yes      | `invalid_key`, `too_large`, `invalid_request`, `connection_mismatch`, or the import's error code |
| `error_detail`    | `text`            | Yes      | Code-only account of the failure; never medical content                                                   |
| `attempts`        | `integer`         | No       | Import attempts recorded on the message                                                                   |
| `exchange_id`     | `uuid`            | Yes      | FK → `exchange_transactions.id`                                                                     |
| `correlation_id`  | `uuid`            | No       | Matches the exchange's correlation id                                                                     |
| `received_at`     | `timestamptz`     | No       | —                                                                                                         |
| `processed_at`    | `timestamptz`     | Yes      | —                                                                                                         |

**Constraints / indexes:**

- Unique (connection_id, message_key)
- Indexes: (connection_id, received_at), (status), (exchange_id)
- PostgreSQL check constraints on `channel` and `status`

#### `shr_submissions` — IntegrationGateway

State: in the code today (Slice 30). One row per request to send a patient's records to the Shared Health Record; the bundle is never stored (gap G-20).

| Column          | Type           | Nullable | Reference / rule                                                                                          |
| --------------- | -------------- | -------- | --------------------------------------------------------------------------------------------------------- |
| `workspace_id`    | `uuid`           | No       | FK → `workspaces.id`                                                                              |
| `patient_id`      | `uuid`           | No       | FK → `patients.id`                                                                                |
| `requested_by`    | `uuid`           | Yes      | FK → `users.id`                                                                                   |
| `status`          | `varchar(16)`    | No       | Allowed: `pending`, `sent`, `failed`                                                     |
| `bundle_digest`   | `char(64)`        | Yes      | SHA-256 of the FHIR bundle sent                                                                           |
| `resource_count`  | `integer`         | No       | FHIR resources in the bundle                                                                              |
| `attempts`        | `integer`         | No       | Send attempts so far                                                                                      |
| `response_code`   | `smallint`        | Yes      | HTTP status from the SHR endpoint; null when it could not be reached                                     |
| `error_code`      | `varchar(64)`    | Yes      | `http_error`, `connection_error`                                                                   |
| `error_detail`    | `text`            | Yes      | Code-only account of the failure; never medical content                                                   |
| `submitted_at`    | `timestamptz`     | Yes      | —                                                                                                         |

**Constraints / indexes:**

- Indexes: (workspace_id, created_at), (patient_id, created_at)
- PostgreSQL check constraint on `status`
