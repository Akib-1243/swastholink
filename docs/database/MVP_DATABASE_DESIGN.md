# SwasthoLink MVP database design

Status: **proposal for the owner to approve** (19 December 2026). Nothing here is migrated yet
unless the table is marked ✅. The whole-product design is in
[ECOSYSTEM_DATABASE_DESIGN.md](ECOSYSTEM_DATABASE_DESIGN.md).

**Built so far (19 December 2026):** the additive part is migrated (`2026_12_19_000008` to
`000012`): `media_assets`, `schedule_rules`, `schedule_exceptions`, `schedule_slots`, the new
columns on `documents`, `schedules`, `appointments` and the profile tables, plus
`professional_qualifications`, `verification_request_documents` and `verification_checks`. The
reshape below is not done: `schedules` still holds old one-off times next to weekly plans, told
apart by a temporary `is_plan` column, and `appointments.schedule_id` is still filled. The
column-by-column state is in [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md).

This is the MVP slice of the [full schema](DATABASE_SCHEMA.md). It reuses the 188 tables that
already exist in `services/api/database/migrations` and only adds what the MVP pages in
[project-mvp.md](../product/project-mvp.md) need. Names, types and rules follow the full schema:
UUID keys, `version` for safe edits, `publication_status` for anything public, money in
`*_minor` (poisha) plus `currency`, timestamps in UTC.

Legend: ✅ exists as is · ➕ exists, add columns · 🆕 new table (already planned in the full schema).

## How the pieces connect, in plain words

| Question                                                | Answer in the database                                                                                                                                                                                                                                             |
| ------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| How does a patient find a doctor?                       | `professionals` (published) + `professional_specialties` + `specialties`. The doctor's chambers are `professional_affiliations` → `healthcare_facilities`.                                                                                                         |
| How does a patient book?                                | The doctor's weekly plan is a `schedule` with `schedule_rules`; it produces `schedule_slots`. Booking a slot creates an `appointment`.                                                                                                                             |
| How do patient and doctor stay connected after a visit? | `patient_connections` (requested → accepted → ended). It is the ongoing care link, separate from any single appointment.                                                                                                                                           |
| When can a doctor see the patient's records?            | Only with an active `consent_grants` row (patient → doctor or workspace, with scopes in `consent_scopes`). Laravel checks it through `ConsentEvaluationService` on every read.                                                                                     |
| What happens in the visit?                              | `encounters` (one per visit, from the appointment) → `clinical_notes`, `observations`, `diagnoses`, `allergies`, `prescriptions` + `prescription_items`. All hang off `patient_records`.                                                                           |
| How does a doctor belong to a hospital or clinic?       | `professional_affiliations` (owner, employee or visiting) links the doctor to a `healthcare_facilities` row of a `healthcare_organizations`.                                                                                                                       |
| How does a patient use a hospital, lab or pharmacy?     | The organization publishes `service_offerings` and `healthcare_packages`. A patient's `bookings` row reserves one. Consent to an organization uses `consent_grants.recipient_workspace_id`.                                                                        |
| Who owns the data?                                      | Every operational row has a `workspace_id` (the doctor's practice or the organization). People reach a workspace through `memberships`.                                                                                                                            |
| Where do pictures live?                                 | Files go to private R2 through `documents`. Public pictures (doctor photo, organization logo and cover) are `media_assets` rows that point at a document and must be `published` before anyone sees them. Patient photos stay private in `patient_profile_photos`. |

## ERD 1: people, organizations and places

```mermaid
erDiagram
    users ||--o| patients : "is a"
    users ||--o| professionals : "is a"
    users ||--o{ memberships : "joins"
    organizations ||--o{ workspaces : "has"
    workspaces ||--o{ memberships : "has members"
    organizations ||--o| healthcare_organizations : "is a"
    healthcare_organizations ||--o{ healthcare_facilities : "runs"
    healthcare_facilities ||--o| locations : "is at"
    locations }o--|| administrative_areas : "in district"
    professionals ||--o{ professional_specialties : "has"
    specialties ||--o{ professional_specialties : "groups"
    professionals ||--o{ professional_credentials : "proves with"
    professionals ||--o{ professional_affiliations : "practises at"
    healthcare_facilities ||--o{ professional_affiliations : "hosts"
    patients ||--o{ patient_connections : "connects"
    professionals ||--o{ patient_connections : "connects"
    patients ||--o{ consent_grants : "grants"
    consent_grants ||--o{ consent_scopes : "covers"

    users {
        uuid id PK
        string name
        string email UK
        string status
    }
    patients {
        uuid id PK
        uuid user_id FK
        string display_name
        date birth_date
        string administrative_gender
    }
    professionals {
        uuid id PK
        uuid user_id FK
        string profession_code
        string public_name
        string slug UK
        string publication_status
        text bio "new"
        string qualifications "new"
        smallint practice_since_year "new"
        uuid photo_media_id FK "new"
    }
    specialties {
        uuid id PK
        string code UK
        string name
        string slug UK
        text description "new"
        string icon_key "new"
        text search_terms "new"
    }
    professional_specialties {
        uuid professional_id FK
        uuid specialty_id FK
        boolean is_primary "new"
    }
    professional_credentials {
        uuid id PK
        uuid professional_id FK
        string issuer
        string credential_type
        string identifier
        string status
        uuid document_id FK "new"
    }
    healthcare_organizations {
        uuid id PK
        uuid organization_id FK
        string organization_type
        string publication_status
        text summary "new"
        uuid logo_media_id FK "new"
        uuid cover_media_id FK "new"
    }
    healthcare_facilities {
        uuid id PK
        uuid healthcare_organization_id FK
        string name
        string slug
        string city
        string district
        string address
        string phone "new"
        jsonb opening_hours "new"
        boolean open_24_hours "new"
    }
    professional_affiliations {
        uuid id PK
        uuid professional_id FK
        uuid facility_id FK
        string affiliation_type
        string status
    }
    patient_connections {
        uuid id PK
        uuid patient_id FK
        uuid professional_id FK
        string status
    }
    consent_grants {
        uuid id PK
        uuid patient_id FK
        uuid recipient_user_id FK
        uuid recipient_workspace_id FK
        string purpose
        string status
        timestamptz valid_until
        timestamptz revoked_at
    }
```

## ERD 2: availability, booking and the visit

```mermaid
erDiagram
    professionals ||--o{ schedules : "plans"
    healthcare_facilities |o--o{ schedules : "at chamber"
    schedules ||--o{ schedule_rules : "weekly hours"
    schedules ||--o{ schedule_exceptions : "days off"
    schedules ||--o{ schedule_slots : "produces"
    schedule_slots ||--o{ appointments : "booked as"
    patients ||--o{ appointments : "books"
    appointments ||--o| encounters : "becomes"
    patients ||--|| patient_records : "owns"
    patient_records ||--o{ encounters : "holds"
    encounters ||--o{ clinical_notes : "has"
    encounters ||--o{ observations : "has"
    encounters ||--o{ diagnoses : "has"
    encounters ||--o{ prescriptions : "has"
    prescriptions ||--o{ prescription_items : "lists"
    patients ||--o{ allergies : "has"
    patients ||--o{ documents : "uploads"
    appointments ||--o| reviews : "rated by"

    schedules {
        uuid id PK
        uuid professional_id FK
        uuid facility_id FK
        string visit_mode
        smallint slot_minutes
        string booking_mode
        bigint fee_minor "new"
        char currency "new"
        string status
    }
    schedule_rules {
        uuid id PK
        uuid schedule_id FK
        smallint weekday
        time starts_at
        time ends_at
        date valid_from
        date valid_until
    }
    schedule_exceptions {
        uuid id PK
        uuid schedule_id FK
        timestamptz starts_at
        timestamptz ends_at
        string exception_type
    }
    schedule_slots {
        uuid id PK
        uuid schedule_id FK
        uuid professional_id FK
        timestamptz starts_at
        timestamptz ends_at
        smallint capacity
        smallint booked_count
        string status
    }
    appointments {
        uuid id PK
        uuid patient_id FK
        uuid professional_id FK
        uuid slot_id FK
        string visit_mode
        string visit_type
        timestamptz starts_at
        string status
        text reason "encrypted"
        uuid rescheduled_from_id FK
    }
    encounters {
        uuid id PK
        uuid record_id FK
        uuid appointment_id FK "new"
        uuid facility_id FK
        string encounter_type
        timestamptz ended_at
    }
    prescriptions {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        text instructions
    }
    prescription_items {
        uuid id PK
        uuid prescription_id FK
        string medication_name
        string dose_text
        string frequency_text
        smallint duration_days
    }
    documents {
        uuid id PK
        uuid patient_id FK
        string document_type
        string storage_disk
        string storage_key
        string content_type
        string scan_status
    }
    reviews {
        uuid id PK
        uuid appointment_id FK
        uuid author_id FK
        smallint rating
        text body
        string moderation_status
    }
```

## ERD 3: services, tests, packages and pictures

```mermaid
erDiagram
    service_catalog ||--o{ service_offerings : "offered as"
    workspaces ||--o{ service_offerings : "offers"
    workspaces ||--o{ healthcare_packages : "sells"
    healthcare_packages ||--o{ package_items : "contains"
    service_catalog |o--o{ package_items : "item"
    test_catalog |o--o{ package_items : "item"
    service_offerings ||--o{ offering_availability : "open times"
    service_offerings ||--o{ bookings : "booked as"
    patients ||--o{ bookings : "books"
    documents ||--o| media_assets : "published as"
    media_assets |o--o{ professionals : "photo"
    media_assets |o--o{ healthcare_organizations : "logo or cover"

    service_catalog {
        uuid id PK
        string name
        string slug UK
        text description
    }
    test_catalog {
        uuid id PK
        string name
        string slug UK
        string specimen_type
    }
    service_offerings {
        uuid id PK
        uuid service_id FK
        uuid workspace_id FK
        bigint price_minor "new"
        char currency "new"
        string status
    }
    healthcare_packages {
        uuid id PK
        uuid workspace_id FK
        string name
        string slug UK
        bigint price_minor
        char currency
        string publication_status
    }
    package_items {
        uuid id PK
        uuid package_id FK
        uuid service_id FK
        uuid test_id FK
        smallint quantity
    }
    offering_availability {
        uuid id PK
        uuid service_offering_id FK
        timestamptz starts_at
        timestamptz ends_at
        smallint capacity
        smallint booked_count
    }
    bookings {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid service_offering_id FK
        string status
        text patient_note
    }
    media_assets {
        uuid id PK
        uuid document_id FK
        string alt_text
        string credit
        string publication_status
    }
```

## Changes, table by table

### Keep as they are ✅

`users`, `roles`, `user_roles`, `capabilities`, `organizations`, `workspaces`, `memberships`,
`audit_events`, `idempotency_keys`, `patients`, `patient_profile_photos`, `patient_connections`,
`consent_grants`, `consent_scopes`, `consent_events`, `patient_records`, `clinical_notes`,
`observations`, `diagnoses`, `allergies`, `prescription_items`, `documents`, `locations`,
`administrative_areas`, `service_catalog`, `test_catalog`, `healthcare_packages`, `package_items`,
`offering_availability`, `bookings`, `reviews`, `notifications`.

### Add columns ➕

| Table                      | New columns                                                                                                                                                               | Why                                                                                                                                                                  |
| -------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `professionals`            | `bio text null`, `qualifications varchar(300) null` (for example "MBBS, FCPS (Medicine)"), `practice_since_year smallint null`, `photo_media_id uuid null → media_assets` | A real public profile. Experience is a year, so it never goes stale.                                                                                                 |
| `specialties`              | `description text null`, `icon_key varchar(40) null`, `search_terms text null` (for example "heart, chest pain" for Cardiology)                                           | Specialty pages and plain-word search. The icon is a key in `packages/ui` icons, not an upload.                                                                      |
| `professional_specialties` | `is_primary boolean default false`                                                                                                                                        | Show one main specialty on cards. At most one per doctor (partial unique index).                                                                                     |
| `professional_credentials` | `document_id uuid null → documents`, `verified_at`, `verified_by → users`                                                                                                 | The admin sees the uploaded certificate (for example the BMDC registration) and who verified it.                                                                     |
| `healthcare_organizations` | `summary text null`, `logo_media_id`, `cover_media_id → media_assets`                                                                                                     | Organization page. (The full schema puts logo and cover on `provider_profiles`; for the MVP they sit on the organization, because every organization page reads it.) |
| `healthcare_facilities`    | `phone varchar(32) null`, `opening_hours jsonb null` (weekday → open/close), `open_24_hours boolean default false`                                                        | Facility cards and "open now".                                                                                                                                       |
| `schedules`                | `fee_minor bigint`, `currency char(3) default 'BDT'`                                                                                                                      | A doctor's fee depends on the chamber and on in-person or video, so it belongs on the schedule.                                                                      |
| `service_offerings`        | `price_minor bigint null`, `currency char(3)`                                                                                                                             | A price per organization for a service. (Full schema: `service_prices` with dates; post-MVP.)                                                                        |
| `encounters`               | `appointment_id uuid null unique → appointments`                                                                                                                          | One visit record per appointment.                                                                                                                                    |

### New tables 🆕

| Table                 | Purpose                                                 |
| --------------------- | ------------------------------------------------------- |
| `schedule_rules`      | Weekly hours: "Sunday 17:00–21:00 at Chamber A".        |
| `schedule_exceptions` | Days off or extra hours.                                |
| `schedule_slots`      | The bookable times made from rules minus exceptions.    |
| `media_assets`        | Public pictures, pointing at a private `documents` row. |

### Reshape: `schedules` and `appointments` (needs your OK)

Today `schedules` is used as **one row per bookable time** (`starts_at`, `available`), and
`appointments` points at it through `schedule_id`. The full schema (and this design) turns
`schedules` into the **weekly plan**, with times in `schedule_slots`. Migration:

1. Create `schedule_slots`. Copy every current `schedules` row into it (`ends_at` = `starts_at` +
   15 minutes, `status` = `open` or `blocked` from `available`).
2. Add the plan columns to `schedules` (`facility_id`, `visit_mode`, `slot_minutes`, `timezone`,
   `booking_mode`, `fee_minor`, `currency`, `status`) and make one plan row per professional.
3. Add `appointments.slot_id`, `professional_id`, `starts_at`, `ends_at`, `visit_mode`,
   `visit_type`, `reason` (encrypted), `cancelled_at`, `cancelled_by`, `cancel_reason_code` and
   `rescheduled_from_id`. Fill `slot_id` from `schedule_id`, then drop `schedule_id`.
4. Update the discovery free-time query and its tests (`HealthcareDiscoveryService::freeTimes`)
   to read `schedule_slots`.

Appointment statuses: `requested → confirmed → checked_in → completed`, or `cancelled` /
`no_show`. One active appointment per slot is enforced by `booked_count <= capacity` in a row
lock, not only by the application.

## Rules that keep the data safe and fast

- **Tenancy:** every operational row carries `workspace_id`. Queries filter by the caller's
  workspace before anything else.
- **Consent:** no professional read of `patient_records` and its children without an active
  `consent_grants` row. Revoking sets `revoked_at` and writes a `consent_events` row.
- **Public data:** only rows with `publication_status = 'published'` (and, for doctors, a valid
  credential) appear in discovery.
- **Pictures:** stored in private R2. A published `media_assets` row is served through a Laravel
  route with caching headers; the bucket itself never becomes public.
- **Money:** whole poisha in `bigint`, never floats.
- **Indexes:** unique `slug` per public table; `pg_trgm` indexes on `professionals.public_name`,
  `specialties.name`, `service_catalog.name`, `test_catalog.name` and `healthcare_facilities.name`
  for search; `(professional_id, starts_at)` and `(status, starts_at)` on `schedule_slots`;
  `(patient_id, starts_at)` and `(professional_id, starts_at)` on `appointments`.

## Pictures the MVP needs

| Picture                        | Where                                                      | Who sees it                           |
| ------------------------------ | ---------------------------------------------------------- | ------------------------------------- |
| Doctor photo                   | `professionals.photo_media_id`                             | Everyone, once published              |
| Organization logo and cover    | `healthcare_organizations.logo_media_id`, `cover_media_id` | Everyone, once published              |
| Credential scan                | `professional_credentials.document_id`                     | The doctor and admins only            |
| Patient photo                  | `patient_profile_photos`                                   | The patient and consented providers   |
| Medical files (reports, scans) | `documents`                                                | The patient and consented providers   |
| Specialty icon                 | `specialties.icon_key`                                     | Everyone (no upload; a built-in icon) |

## Out of the MVP

News and job openings (`articles`, `job_openings`), messaging, payments and invoices, dated
prices (`service_prices`), departments, inpatient care, stock and AI tables. They already exist
in the full schema or as tables, and wait for later waves.

## Decisions for the owner

1. Approve the `schedules` / `schedule_slots` reshape above (it touches working discovery code).
2. Doctor gender on the public profile: many patients filter by it, but it is personal data.
   Not included unless you approve it.
3. Fee shown only, or paid online? This design only stores and shows the fee.
4. Public pictures through a Laravel media route (assumed), rather than a public bucket.
