# SwasthoLink — MVP scope: pages and APIs

> **Scope note:** this plan is for the separate MVP repository `E:\swastholink-mvp`. Its page paths,
> page counts and audit describe that repository. The full v1.0 baseline for this repository stays in
> [PRODUCT_REQUIREMENTS.md](PRODUCT_REQUIREMENTS.md) and [ROUTE_REGISTRY.md](../api/ROUTE_REGISTRY.md).

This file defines the smallest product that works end to end, and lists the pages and Laravel API
endpoints needed to finish it. Pages not listed as MVP stay in the repository as they are; they are
**post-MVP**, not deleted.

## Where the project stands (audited 2026-12-18)

| Area        | State                                                                                                                                             |
| ----------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| Frontend    | 5 apps, **179 `page.tsx` files, all stubs** (`return null`). Feature folders hold only `.gitkeep` and an empty `index.ts`.                        |
| Laravel API | Only health routes (`/api/health`, `/api/health/live`, `/api/health/ready`, `/api/v1/health`, `/api/health/ai`). 13 module route files are empty. |
| Database    | Laravel skeleton migrations only: `users`, `sessions`, `password_reset_tokens`, cache, jobs.                                                      |
| AI service  | Health endpoint only. `AI_ENABLED=false`.                                                                                                         |

So the MVP needs both the backend endpoints and the pages below.

## The MVP in one sentence

A patient finds a verified doctor, books an appointment and consents to share records; the doctor
confirms it, records the visit (diagnosis, allergies, notes) and issues a prescription; the patient
sees the visit, prescription and their own uploaded documents; an admin verifies doctors.

### MVP user journeys

1. **Discover** — visitor browses specialties and verified professionals on `web`.
2. **Account** — user registers, verifies email, chooses patient or professional, completes onboarding.
3. **Professional setup** — professional fills practice profile, uploads credentials, sets weekly availability. A personal workspace is created at onboarding.
4. **Verification** — admin approves or rejects the professional. Only verified professionals appear publicly and can accept bookings.
5. **Booking + consent** — patient picks a slot, ticks consent to share records with that professional, and books.
6. **Appointment handling** — professional confirms or declines, later marks completed or no-show.
7. **Visit record** — professional opens an encounter from the appointment, adds diagnoses, allergies and notes, then finalizes it.
8. **Prescription** — professional issues a prescription from the encounter.
9. **Patient record** — patient sees records, prescriptions, allergies, diagnoses; uploads and views documents.
10. **Control** — patient revokes a provider's access in consent settings; provider then loses access immediately.

### Out of MVP (post-MVP)

Organizations and facilities, multi-member workspaces, family/dependents, health graph / passport / timeline,
public sharing links, diagnostics orders and lab results, services / tests / packages catalogs,
telemedicine consultations, AI assistant and report analysis, interoperability/FHIR, analytics,
payments, notifications beyond email, MFA.

---

## MVP pages (69 of 179)

Paths are relative to each app's `src/app/`. Route groups in parentheses are omitted from the URL.

### `apps/web` — public (10)

| Page                                                     | Purpose                                | APIs                                                                         |
| -------------------------------------------------------- | -------------------------------------- | ---------------------------------------------------------------------------- |
| `(marketing)/page.tsx`                                   | Home: search box, featured specialties | `GET /public/specialties`                                                    |
| `(marketing)/about/page.tsx`                             | Static                                 | —                                                                            |
| `(legal)/privacy/page.tsx`                               | Static                                 | —                                                                            |
| `(legal)/terms/page.tsx`                                 | Static                                 | —                                                                            |
| `(discovery)/search/page.tsx`                            | Search professionals and specialties   | `GET /public/search`                                                         |
| `(discovery)/specialties/page.tsx`                       | List specialties                       | `GET /public/specialties`                                                    |
| `(discovery)/specialties/[slug]/page.tsx`                | Specialty + its professionals          | `GET /public/specialties/{slug}`, `GET /public/professionals?specialty=`     |
| `(discovery)/professionals/page.tsx`                     | List verified professionals            | `GET /public/professions`, `GET /public/professionals`                       |
| `(discovery)/professionals/[profession]/page.tsx`        | Filter by profession                   | `GET /public/professionals?profession=`                                      |
| `(discovery)/professionals/[profession]/[slug]/page.tsx` | Profile, availability, "Book" → portal | `GET /public/professionals/{slug}`, `GET /public/professionals/{slug}/slots` |

Post-MVP: `how-it-works`, `faq`, `contact`, `partners`, `organizations/**`, `services/**`, `tests/**`, `packages/**`.

### `apps/account` — identity (13)

| Page                                            | Purpose                                 | APIs                                                                                  |
| ----------------------------------------------- | --------------------------------------- | ------------------------------------------------------------------------------------- |
| `page.tsx`                                      | Redirect by session/onboarding state    | `GET /auth/me`                                                                        |
| `(auth)/login/page.tsx`                         | Sign in                                 | `GET /sanctum/csrf-cookie`, `POST /auth/login`                                        |
| `(auth)/register/page.tsx`                      | Sign up                                 | `POST /auth/register`                                                                 |
| `(auth)/verify-email/page.tsx`                  | Verify / resend                         | `POST /auth/email/verify`, `POST /auth/email/resend`                                  |
| `(auth)/forgot-password/page.tsx`               | Request reset                           | `POST /auth/forgot-password`                                                          |
| `(auth)/reset-password/page.tsx`                | Set new password                        | `POST /auth/reset-password`                                                           |
| `(onboarding)/onboarding/account-type/page.tsx` | Patient or professional                 | `POST /onboarding/account-type`                                                       |
| `(onboarding)/onboarding/patient/page.tsx`      | DOB, sex, phone, blood group            | `POST /onboarding/patient`                                                            |
| `(onboarding)/onboarding/professional/page.tsx` | Profession, specialty, registration no. | `GET /public/professions`, `GET /public/specialties`, `POST /onboarding/professional` |
| `(onboarding)/onboarding/complete/page.tsx`     | Done → portal or provider               | `GET /onboarding/status`                                                              |
| `(account)/profile/page.tsx`                    | Name, phone                             | `GET /me/profile`, `PATCH /me/profile`                                                |
| `(security)/security/password/page.tsx`         | Change password                         | `PUT /auth/password`                                                                  |
| `(security)/security/sessions/page.tsx`         | List / revoke sessions                  | `GET /auth/sessions`, `DELETE /auth/sessions/{id}`, `DELETE /auth/sessions`           |

Post-MVP: `onboarding/organization`, `identity`, `memberships`, `organizations`, `overview`, `participation`, `verification`.

### `apps/portal` — patient (18)

| Page                                                       | Purpose                                      | APIs                                                                                                       |
| ---------------------------------------------------------- | -------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `page.tsx`                                                 | Redirect to dashboard                        | —                                                                                                          |
| `(patient)/dashboard/page.tsx`                             | Next appointment, recent prescriptions       | `GET /patient/dashboard`                                                                                   |
| `(patient)/appointments/book/page.tsx`                     | Pick professional + slot, consent tick, book | `GET /public/professionals/{slug}`, `GET /public/professionals/{slug}/slots`, `POST /patient/appointments` |
| `(patient)/appointments/upcoming/page.tsx`                 | Upcoming list                                | `GET /patient/appointments?status=upcoming`                                                                |
| `(patient)/appointments/past/page.tsx`                     | Past list                                    | `GET /patient/appointments?status=past`                                                                    |
| `(patient)/appointments/[appointmentId]/page.tsx`          | Detail, cancel                               | `GET /patient/appointments/{id}`, `POST /patient/appointments/{id}/cancel`                                 |
| `(patient)/health/records/page.tsx`                        | Finalized visits                             | `GET /patient/records`                                                                                     |
| `(patient)/health/records/[recordId]/page.tsx`             | Visit summary                                | `GET /patient/records/{id}`                                                                                |
| `(patient)/health/prescriptions/page.tsx`                  | Prescriptions                                | `GET /patient/prescriptions`                                                                               |
| `(patient)/health/prescriptions/[prescriptionId]/page.tsx` | Prescription detail                          | `GET /patient/prescriptions/{id}`                                                                          |
| `(patient)/health/allergies/page.tsx`                      | Allergies                                    | `GET /patient/allergies`                                                                                   |
| `(patient)/health/diagnoses/page.tsx`                      | Diagnoses                                    | `GET /patient/diagnoses`                                                                                   |
| `(patient)/documents/page.tsx`                             | My documents                                 | `GET /patient/documents`                                                                                   |
| `(patient)/documents/upload/page.tsx`                      | Upload                                       | `POST /patient/documents`                                                                                  |
| `(patient)/documents/[documentId]/page.tsx`                | View / download / delete                     | `GET /patient/documents/{id}`, `GET /patient/documents/{id}/download`, `DELETE /patient/documents/{id}`    |
| `(patient)/providers/connected/page.tsx`                   | Professionals with access                    | `GET /patient/connections`                                                                                 |
| `(patient)/settings/consent/page.tsx`                      | Grant / revoke access                        | `GET /patient/consents`, `DELETE /patient/consents/{id}`                                                   |
| `(patient)/settings/profile/page.tsx`                      | Patient profile                              | `GET /patient/profile`, `PATCH /patient/profile`                                                           |

Post-MVP: `consultations/**`, `family/**`, `health/{overview,graph,passport,timeline,vitals,medical-history,diagnostics,documents,lab-reports/**}`, `healthcare/**`, `intelligence/**`, `providers/{connect,requests,[connectionId]}`, `settings/{access,privacy}`, `(sharing)/share/[token]`.

### `apps/provider` — professional (19)

All `w/[workspaceId]` APIs are under `/workspaces/{ws}`.

| Page                                               | Purpose                                                                | APIs                                                                                                                                                                                                            |
| -------------------------------------------------- | ---------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `page.tsx`                                         | Redirect to workspace                                                  | `GET /workspaces`                                                                                                                                                                                               |
| `(provider)/workspaces/page.tsx`                   | Pick workspace                                                         | `GET /workspaces`                                                                                                                                                                                               |
| `(provider)/w/[workspaceId]/page.tsx`              | Redirect to dashboard                                                  | —                                                                                                                                                                                                               |
| `.../dashboard/page.tsx`                           | Today's appointments, pending requests, verification status            | `GET /workspaces/{ws}/dashboard`                                                                                                                                                                                |
| `.../practice/profile/page.tsx`                    | Public profile, fee, bio, specialties                                  | `GET`, `PATCH /workspaces/{ws}/practice/profile`                                                                                                                                                                |
| `.../practice/credentials/page.tsx`                | Upload registration/licence proof                                      | `GET`, `POST /workspaces/{ws}/practice/credentials`                                                                                                                                                             |
| `.../appointments/availability/page.tsx`           | Weekly hours, slot length, days off                                    | `GET`, `PUT /workspaces/{ws}/availability`, `POST`, `DELETE /workspaces/{ws}/availability/exceptions/{id}`                                                                                                      |
| `.../appointments/requests/page.tsx`               | Confirm / decline                                                      | `GET /workspaces/{ws}/appointments?status=requested`, `POST .../{id}/confirm`, `POST .../{id}/decline`                                                                                                          |
| `.../appointments/upcoming/page.tsx`               | Confirmed list                                                         | `GET /workspaces/{ws}/appointments?status=upcoming`                                                                                                                                                             |
| `.../appointments/[appointmentId]/page.tsx`        | Detail, start visit, complete, no-show, cancel                         | `GET .../{id}`, `POST .../{id}/{complete,no-show,cancel}`, `POST /workspaces/{ws}/encounters`                                                                                                                   |
| `.../patients/directory/page.tsx`                  | Connected patients                                                     | `GET /workspaces/{ws}/patients`                                                                                                                                                                                 |
| `.../patients/[patientId]/profile/page.tsx`        | Demographics                                                           | `GET /workspaces/{ws}/patients/{p}`                                                                                                                                                                             |
| `.../patients/[patientId]/health-profile/page.tsx` | Allergies, diagnoses, documents                                        | `GET .../patients/{p}/{allergies,diagnoses,documents}`, `GET .../patients/{p}/documents/{id}/download`                                                                                                          |
| `.../patients/[patientId]/encounters/page.tsx`     | Visit history                                                          | `GET /workspaces/{ws}/patients/{p}/encounters`                                                                                                                                                                  |
| `.../patients/[patientId]/prescriptions/page.tsx`  | Prescription history                                                   | `GET /workspaces/{ws}/patients/{p}/prescriptions`                                                                                                                                                               |
| `.../clinical/encounters/page.tsx`                 | Draft + finalized visits                                               | `GET /workspaces/{ws}/encounters`                                                                                                                                                                               |
| `.../clinical/encounters/[encounterId]/page.tsx`   | Visit editor: notes, vitals, diagnoses, allergies, finalize, prescribe | `GET`, `PATCH .../encounters/{id}`, `POST .../encounters/{id}/{diagnoses,allergies}`, `DELETE .../encounters/{id}/diagnoses/{d}`, `POST .../encounters/{id}/finalize`, `POST .../encounters/{id}/prescriptions` |
| `.../prescriptions/page.tsx`                       | Prescriptions issued                                                   | `GET /workspaces/{ws}/prescriptions`                                                                                                                                                                            |
| `.../prescriptions/[prescriptionId]/page.tsx`      | Detail, edit draft, issue, cancel                                      | `GET`, `PATCH .../prescriptions/{id}`, `POST .../prescriptions/{id}/{issue,cancel}`                                                                                                                             |

Post-MVP: `join`, `onboarding/**` (onboarding lives in `account`), `analytics`, `appointments/calendar`, `clinical/{allergies,diagnoses,notes,observations}` (handled inside the encounter), `diagnostics/**`, `documents`, `integrations/**`, `intelligence/**`, `patients/{connect,registration,requests,search}`, `patients/[patientId]/{access,diagnostics,timeline}`, `practice/schedule`, `settings`, `workspace/**`.

### `apps/admin` — platform admin (9)

| Page                                                | Purpose                                            | APIs                                                                                                            |
| --------------------------------------------------- | -------------------------------------------------- | --------------------------------------------------------------------------------------------------------------- |
| `page.tsx`                                          | Redirect to dashboard                              | —                                                                                                               |
| `(console)/dashboard/page.tsx`                      | Counts: users, pending verifications, appointments | `GET /admin/dashboard`                                                                                          |
| `(console)/professionals/pending/page.tsx`          | Verification queue                                 | `GET /admin/professionals?status=pending`                                                                       |
| `(console)/professionals/verified/page.tsx`         | Verified list                                      | `GET /admin/professionals?status=verified`                                                                      |
| `(console)/professionals/[professionalId]/page.tsx` | Review credentials, approve / reject / suspend     | `GET /admin/professionals/{id}`, `GET .../credentials/{doc}/download`, `POST .../{id}/{approve,reject,suspend}` |
| `(console)/users/page.tsx`                          | User list                                          | `GET /admin/users`                                                                                              |
| `(console)/users/[userId]/page.tsx`                 | User detail, suspend / reactivate                  | `GET /admin/users/{id}`, `POST /admin/users/{id}/{suspend,reactivate}`                                          |
| `(console)/governance/specialties/page.tsx`         | Manage specialties                                 | `GET`, `POST /admin/specialties`, `PATCH /admin/specialties/{id}`                                               |
| `(console)/security/audit-logs/page.tsx`            | Audit trail                                        | `GET /admin/audit-logs`                                                                                         |

Post-MVP: `analytics`, `governance/{organization-types,packages,professions,services,tests}` (professions are seeded), `integrations/**`, `operations/**`, `organizations/**`, `professionals/verification`, `security/{permissions,roles}`, `settings`.

---

## MVP API (Laravel, prefix `/api/v1`)

Rules for every endpoint (from `docs/api/api-contract.md`): server-resolved actor, policy check on the
object, Form Request validation, rate limit, audit event on writes, `Idempotency-Key` on retryable
creates, RFC 7807 errors, `Cache-Control: no-store` on anything personal. Patient data is returned to a
professional **only** through the consent check in `Privacy/ConsentManagement`.

Auth column: **public** = no session; **user** = any signed-in user; **patient** / **pro** = signed in
with that role (pro also requires workspace membership; writes on clinical data require
`verified` status); **admin** = platform admin.

### 1. Platform / Authentication — `Modules/Platform/Authentication`

Session cookie auth with CSRF (Laravel Sanctum SPA mode, `database` session driver). No new auth provider.

| Method | Path                                         | Auth   | Notes                                                             |
| ------ | -------------------------------------------- | ------ | ----------------------------------------------------------------- |
| GET    | `/sanctum/csrf-cookie` (no `/api/v1` prefix) | public | CSRF cookie                                                       |
| POST   | `/auth/register`                             | public | name, email, password; sends verification email; generic response |
| POST   | `/auth/login`                                | public | throttled; generic failure message                                |
| POST   | `/auth/logout`                               | user   |                                                                   |
| GET    | `/auth/me`                                   | user   | id, name, email_verified, roles, onboarding state, workspaces     |
| POST   | `/auth/email/verify`                         | user   | signed id + hash                                                  |
| POST   | `/auth/email/resend`                         | user   | throttled                                                         |
| POST   | `/auth/forgot-password`                      | public | always 202 (no account enumeration)                               |
| POST   | `/auth/reset-password`                       | public | token, email, password                                            |
| PUT    | `/auth/password`                             | user   | current + new; revokes other sessions                             |
| GET    | `/auth/sessions`                             | user   | from `sessions` table                                             |
| DELETE | `/auth/sessions/{id}`                        | user   | own sessions only                                                 |
| DELETE | `/auth/sessions`                             | user   | revoke all others                                                 |

### 2. Platform / Identity + onboarding — `Platform/Identity`, `Platform/Workspaces`

| Method | Path                       | Auth | Notes                                                                           |
| ------ | -------------------------- | ---- | ------------------------------------------------------------------------------- |
| GET    | `/me/profile`              | user |                                                                                 |
| PATCH  | `/me/profile`              | user | name, phone                                                                     |
| GET    | `/onboarding/status`       | user |                                                                                 |
| POST   | `/onboarding/account-type` | user | `patient` \| `professional`; once only                                          |
| POST   | `/onboarding/patient`      | user | creates `patients` row                                                          |
| POST   | `/onboarding/professional` | user | creates `professionals` row (`pending`) + personal workspace + owner membership |
| GET    | `/workspaces`              | pro  | my workspaces                                                                   |
| GET    | `/workspaces/{ws}`         | pro  | member only                                                                     |

### 3. Healthcare network — public discovery — `HealthcareNetwork/{Specialties,Professionals}`, `HealthcareAccess/Discovery`

Only `verified` and active professionals are returned.

| Method | Path                                 | Auth   | Notes                                                                   |
| ------ | ------------------------------------ | ------ | ----------------------------------------------------------------------- |
| GET    | `/public/professions`                | public | seeded reference list                                                   |
| GET    | `/public/specialties`                | public |                                                                         |
| GET    | `/public/specialties/{slug}`         | public |                                                                         |
| GET    | `/public/professionals`              | public | `q`, `profession`, `specialty`, `page`                                  |
| GET    | `/public/professionals/{slug}`       | public | public profile fields only                                              |
| GET    | `/public/professionals/{slug}/slots` | public | `from`, `to` (max 14 days); free slots from availability minus bookings |
| GET    | `/public/search`                     | public | `q` across professionals + specialties                                  |

### 4. Practice — `HealthcareNetwork/{Professionals,ProfessionalCredentials}`, `CareDelivery/Scheduling`

| Method | Path                                            | Auth | Notes                                                |
| ------ | ----------------------------------------------- | ---- | ---------------------------------------------------- |
| GET    | `/workspaces/{ws}/dashboard`                    | pro  | aggregate counts                                     |
| GET    | `/workspaces/{ws}/practice/profile`             | pro  |                                                      |
| PATCH  | `/workspaces/{ws}/practice/profile`             | pro  | bio, fee (minor units + currency), specialties, slug |
| GET    | `/workspaces/{ws}/practice/credentials`         | pro  |                                                      |
| POST   | `/workspaces/{ws}/practice/credentials`         | pro  | multipart; private storage; SHA-256; create-only     |
| GET    | `/workspaces/{ws}/availability`                 | pro  | weekly rules + exceptions                            |
| PUT    | `/workspaces/{ws}/availability`                 | pro  | replace weekly rules, slot length                    |
| POST   | `/workspaces/{ws}/availability/exceptions`      | pro  | day off / changed hours                              |
| DELETE | `/workspaces/{ws}/availability/exceptions/{id}` | pro  |                                                      |

### 5. Appointments — `CareDelivery/Appointments`

Status flow: `requested → confirmed → completed | no_show`; `requested|confirmed → cancelled | declined`.
Slot uniqueness is enforced by a database constraint, not only in code.

| Method | Path                                          | Auth           | Notes                                                                                                                    |
| ------ | --------------------------------------------- | -------------- | ------------------------------------------------------------------------------------------------------------------------ |
| POST   | `/patient/appointments`                       | patient        | `professional_id`, `starts_at`, `reason`, `consent: true`; `Idempotency-Key`; also creates the care connection + consent |
| GET    | `/patient/appointments`                       | patient        | `status=upcoming\|past`                                                                                                  |
| GET    | `/patient/appointments/{id}`                  | patient        | own only                                                                                                                 |
| POST   | `/patient/appointments/{id}/cancel`           | patient        | before start time                                                                                                        |
| GET    | `/workspaces/{ws}/appointments`               | pro            | `status=requested\|upcoming\|past`, `date`                                                                               |
| GET    | `/workspaces/{ws}/appointments/{id}`          | pro            |                                                                                                                          |
| POST   | `/workspaces/{ws}/appointments/{id}/confirm`  | pro (verified) |                                                                                                                          |
| POST   | `/workspaces/{ws}/appointments/{id}/decline`  | pro            | reason                                                                                                                   |
| POST   | `/workspaces/{ws}/appointments/{id}/cancel`   | pro            | reason                                                                                                                   |
| POST   | `/workspaces/{ws}/appointments/{id}/complete` | pro            |                                                                                                                          |
| POST   | `/workspaces/{ws}/appointments/{id}/no-show`  | pro            |                                                                                                                          |

### 6. Consent + connections — `Privacy/ConsentManagement`, `HealthcareNetwork/PatientConnections`

One consent model for the MVP: patient → professional, scope `full_record`, active until revoked.
`ConsentEvaluationService` is the single check used by every provider read below.

| Method | Path                            | Auth          | Notes                                  |
| ------ | ------------------------------- | ------------- | -------------------------------------- |
| GET    | `/patient/connections`          | patient       | professionals with active consent      |
| GET    | `/patient/consents`             | patient       | active + revoked history               |
| DELETE | `/patient/consents/{id}`        | patient       | revoke; effective immediately; audited |
| GET    | `/workspaces/{ws}/patients`     | pro           | patients with active consent only      |
| GET    | `/workspaces/{ws}/patients/{p}` | pro + consent | demographics                           |

### 7. Clinical — `Clinical/{Encounters,Diagnoses,Allergies,ClinicalNotes,Observations,PatientRecords}`

An encounter is editable while `draft`; `finalize` locks it. Corrections after finalizing are post-MVP.

| Method | Path                                             | Auth                     | Notes                                               |
| ------ | ------------------------------------------------ | ------------------------ | --------------------------------------------------- |
| POST   | `/workspaces/{ws}/encounters`                    | pro (verified) + consent | from `appointment_id`                               |
| GET    | `/workspaces/{ws}/encounters`                    | pro                      | `status`, `patient_id`                              |
| GET    | `/workspaces/{ws}/encounters/{id}`               | pro + consent            | with diagnoses, allergies, vitals, notes            |
| PATCH  | `/workspaces/{ws}/encounters/{id}`               | pro                      | chief complaint, notes, vitals (value + unit)       |
| POST   | `/workspaces/{ws}/encounters/{id}/diagnoses`     | pro                      | code (ICD-10 optional), text                        |
| DELETE | `/workspaces/{ws}/encounters/{id}/diagnoses/{d}` | pro                      | draft only                                          |
| POST   | `/workspaces/{ws}/encounters/{id}/allergies`     | pro                      | substance, reaction, severity                       |
| POST   | `/workspaces/{ws}/encounters/{id}/finalize`      | pro                      |                                                     |
| GET    | `/workspaces/{ws}/patients/{p}/encounters`       | pro + consent            | finalized; own workspace + others if consent allows |
| GET    | `/workspaces/{ws}/patients/{p}/allergies`        | pro + consent            |                                                     |
| GET    | `/workspaces/{ws}/patients/{p}/diagnoses`        | pro + consent            |                                                     |
| GET    | `/patient/records`                               | patient                  | finalized encounters                                |
| GET    | `/patient/records/{id}`                          | patient                  | own only                                            |
| GET    | `/patient/allergies`                             | patient                  |                                                     |
| GET    | `/patient/diagnoses`                             | patient                  |                                                     |

### 8. Prescriptions — `MedicationManagement/Prescriptions`

Free-text medicine lines for the MVP (name, strength, dose, frequency, duration, instructions); no drug database.

| Method | Path                                             | Auth           | Notes                              |
| ------ | ------------------------------------------------ | -------------- | ---------------------------------- |
| POST   | `/workspaces/{ws}/encounters/{id}/prescriptions` | pro (verified) | creates draft with items           |
| GET    | `/workspaces/{ws}/prescriptions`                 | pro            |                                    |
| GET    | `/workspaces/{ws}/prescriptions/{id}`            | pro            |                                    |
| PATCH  | `/workspaces/{ws}/prescriptions/{id}`            | pro            | draft only                         |
| POST   | `/workspaces/{ws}/prescriptions/{id}/issue`      | pro            | locks it                           |
| POST   | `/workspaces/{ws}/prescriptions/{id}/cancel`     | pro            | reason; stays visible as cancelled |
| GET    | `/workspaces/{ws}/patients/{p}/prescriptions`    | pro + consent  |                                    |
| GET    | `/patient/prescriptions`                         | patient        | issued + cancelled                 |
| GET    | `/patient/prescriptions/{id}`                    | patient        |                                    |

### 9. Documents — `SharedServices/DocumentManagement`

Existing R2 transport rules apply: private disk, create-only, SHA-256 ledger, size + MIME allowlist
(PDF, JPEG, PNG), downloads streamed by Laravel — never a public URL.

| Method | Path                                                    | Auth          | Notes                                           |
| ------ | ------------------------------------------------------- | ------------- | ----------------------------------------------- |
| POST   | `/patient/documents`                                    | patient       | multipart; title, type, file; `Idempotency-Key` |
| GET    | `/patient/documents`                                    | patient       |                                                 |
| GET    | `/patient/documents/{id}`                               | patient       | metadata                                        |
| GET    | `/patient/documents/{id}/download`                      | patient       | streamed, `no-store`                            |
| DELETE | `/patient/documents/{id}`                               | patient       | soft delete                                     |
| GET    | `/workspaces/{ws}/patients/{p}/documents`               | pro + consent |                                                 |
| GET    | `/workspaces/{ws}/patients/{p}/documents/{id}/download` | pro + consent | audited                                         |

### 10. Patient profile + dashboard — `HealthcareNetwork/Patients`, `PersonalHealth/HealthProfiles`

| Method | Path                 | Auth    | Notes                                           |
| ------ | -------------------- | ------- | ----------------------------------------------- |
| GET    | `/patient/profile`   | patient |                                                 |
| PATCH  | `/patient/profile`   | patient | DOB, sex, blood group, phone, emergency contact |
| GET    | `/patient/dashboard` | patient | next appointment, latest prescriptions, counts  |

### 11. Admin — `Platform/{Verification,Identity,Audit}`, `HealthcareNetwork/Specialties`

| Method | Path                                                   | Auth  | Notes                                           |
| ------ | ------------------------------------------------------ | ----- | ----------------------------------------------- |
| GET    | `/admin/dashboard`                                     | admin | counts                                          |
| GET    | `/admin/professionals`                                 | admin | `status=pending\|verified\|rejected\|suspended` |
| GET    | `/admin/professionals/{id}`                            | admin | profile + credential documents                  |
| GET    | `/admin/professionals/{id}/credentials/{doc}/download` | admin | audited                                         |
| POST   | `/admin/professionals/{id}/approve`                    | admin |                                                 |
| POST   | `/admin/professionals/{id}/reject`                     | admin | reason required                                 |
| POST   | `/admin/professionals/{id}/suspend`                    | admin | hides from discovery, blocks bookings           |
| GET    | `/admin/users`                                         | admin | `q`, `role`, `status`                           |
| GET    | `/admin/users/{id}`                                    | admin | no clinical data                                |
| POST   | `/admin/users/{id}/suspend`                            | admin | revokes sessions                                |
| POST   | `/admin/users/{id}/reactivate`                         | admin |                                                 |
| GET    | `/admin/specialties`                                   | admin |                                                 |
| POST   | `/admin/specialties`                                   | admin |                                                 |
| PATCH  | `/admin/specialties/{id}`                              | admin | rename, deactivate                              |
| GET    | `/admin/audit-logs`                                    | admin | `actor`, `action`, `from`, `to`                 |

**Total: about 100 endpoints across 11 groups.** The AI service needs no new endpoint for the MVP.

---

## Tables needed

> For this repository, the table design with ERDs is in
> [MVP_DATABASE_DESIGN.md](../database/MVP_DATABASE_DESIGN.md). The list below was written for the separate MVP repo.

| Table                                           | Key columns                                                                                                                                              |
| ----------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `users` (extend)                                | `account_type`, `status`, `last_login_at`                                                                                                                |
| `roles`, `user_roles`                           | patient, professional, admin                                                                                                                             |
| `patients`                                      | `user_id`, `date_of_birth`, `sex`, `blood_group`, `phone`, `emergency_contact`                                                                           |
| `professions`, `specialties`                    | `slug`, `name`, `is_active`                                                                                                                              |
| `professionals`                                 | `user_id`, `profession_id`, `registration_number`, `slug`, `bio`, `fee_amount`, `fee_currency`, `verification_status`, `verified_at`, `verified_by`      |
| `professional_specialty`                        | pivot                                                                                                                                                    |
| `professional_credentials`                      | `professional_id`, `document_id`, `type`                                                                                                                 |
| `workspaces`, `workspace_members`               | personal workspace per professional; `role`                                                                                                              |
| `availability_rules`, `availability_exceptions` | `weekday`, `start_time`, `end_time`, `slot_minutes`; `date`, `is_closed`                                                                                 |
| `appointments`                                  | `workspace_id`, `patient_id`, `professional_id`, `starts_at`, `ends_at`, `status`, `reason`; unique (`professional_id`, `starts_at`) for active statuses |
| `consents`                                      | `patient_id`, `professional_id`, `scope`, `granted_at`, `revoked_at`                                                                                     |
| `encounters`                                    | `workspace_id`, `appointment_id`, `patient_id`, `professional_id`, `status`, `chief_complaint`, `notes`, `finalized_at`                                  |
| `observations`                                  | `encounter_id`, `code`, `value`, `unit`                                                                                                                  |
| `diagnoses`, `allergies`                        | `encounter_id`, `patient_id`, details                                                                                                                    |
| `prescriptions`, `prescription_items`           | `encounter_id`, `status`, `issued_at`; item fields                                                                                                       |
| `documents`                                     | `owner_patient_id`, `disk`, `path`, `sha256`, `mime`, `size`, `deleted_at`                                                                               |
| `audit_logs`                                    | `actor_id`, `action`, `subject_type`, `subject_id`, `request_id`, `ip`, `created_at`                                                                     |
| `idempotency_keys`                              | `key`, `user_id`, `route`, `response_hash`, `expires_at`                                                                                                 |

Seed (synthetic only): professions, specialties, one admin, a few verified professionals and patients.

## Build order

Backend first, one module at a time, each finished with tests before the next; then the pages that use it.

| Wave | Backend                                                                                                        | Pages connected at the end of the wave                                                    |
| ---- | -------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| 1    | Auth, identity, onboarding, workspaces, roles, audit log, idempotency                                          | `account` (13)                                                                            |
| 2    | Professions, specialties, professional profile, credentials, admin verification, admin users/specialties/audit | `admin` (9), provider practice pages                                                      |
| 3    | Public discovery, availability, slots                                                                          | `web` (10), provider availability                                                         |
| 4    | Appointments + consent/connections                                                                             | portal booking/appointments/connected/consent, provider appointments + patients directory |
| 5    | Encounters, diagnoses, allergies, observations, prescriptions                                                  | provider clinical + prescriptions, portal records/prescriptions/allergies/diagnoses       |
| 6    | Documents (R2) + dashboards                                                                                    | portal documents + dashboard, provider dashboard + patient health profile                 |

Shared packages per wave: Zod schemas and types in `packages/contracts`, typed calls in
`packages/api-client`, session hook in `packages/auth`, display-only role helpers in `packages/permissions`.

## MVP done when

- The 10 journeys above pass as browser end-to-end tests with synthetic data.
- Every endpoint has feature tests for: success, unauthenticated (401), wrong role / other tenant (403/404), validation (422).
- Consent tests: a professional without consent, or after revocation, gets 403/404 on every patient read.
- `pnpm lint`, `pnpm typecheck`, `pnpm test`, `pnpm build`, PHPUnit and Pint pass in CI.
- No real patient data, secrets or public file URLs anywhere.

## Open decisions for the owner

1. **Auth mode** — Sanctum SPA cookies across the five apps on one domain is assumed. Confirm.
2. **Booking confirmation** — does the professional have to confirm each booking (assumed), or do bookings auto-confirm?
3. **Consent scope** — one `full_record` consent per professional (assumed), or per-visit consent?
4. **Cross-provider history** — can a consented professional see visits recorded by other professionals (assumed yes)?
5. **Fees / payment** — fee is shown only; no payment in the MVP (assumed).

---

## Main project gap audit (18 December 2026)

Audit of this repository (`E:\bracu\swastholink`) against the MVP above, by reading page, feature and
route code. No browser or test run. Names follow this repository, not the MVP repo.

| State                                   |  Pages |
| --------------------------------------- | -----: |
| Complete for the MVP                    |     49 |
| Connected, but missing MVP features     |     12 |
| Static shell: looks built, calls no API |      2 |
| Placeholder: heading only               |      6 |
| **Total**                               | **69** |

### Placeholder pages (6)

- Portal `appointments/upcoming`, `appointments/past`, `appointments/[appointmentId]`: the `AppointmentList` and `AppointmentActions` components already exist; only the pages are unwired.
- Portal `providers/connected`.
- Admin `dashboard` and `professionals/[professionalId]`. Approve and reject already work from the queue pages.

### Static shells (2)

| Page                            | Gap                                                                                  | Backend                                                                    |
| ------------------------------- | ------------------------------------------------------------------------------------ | -------------------------------------------------------------------------- |
| Provider `practice/profile`     | Form has no submit handler; **Save is disabled**. No fee, bio or specialties fields. | `GET/POST/PATCH /api/v1/healthcare-network/professional-practice` served   |
| Provider `practice/credentials` | Empty `RecordList`; **Upload is disabled**.                                          | `GET/POST /api/v1/professional-credentials`, `POST .../{id}/submit` served |

### Connected pages with missing features (12)

| #   | Page                                           | Missing for the MVP                                                                                                                                     | Needs backend change                                                   |
| --- | ---------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------- |
| 1   | Web `professionals/[profession]/[slug]`        | Only name, profession, specialties. No bio, fee, verified badge, free times, **no Book button to the portal**.                                          | Yes: discovery detail does not return these                            |
| 2   | Account `onboarding/patient`                   | Only name, date of birth, gender. No phone, blood group, emergency contact.                                                                             | Check patient fields                                                   |
| 3   | Account `onboarding/professional`              | No specialty choice, no registration number (only a synthetic credential identifier), no document upload.                                               | Partly                                                                 |
| 4   | Portal `appointments/book`                     | A slot shows **only its time**: no doctor or workspace name, no way to pick a doctor, no reason, **no consent step**.                                   | Yes: `/schedules` returns only `id`, `startsAt`, `available`, `booked` |
| 5   | Portal `dashboard`                             | Health section counts only. No next appointment, no recent prescriptions.                                                                               | Maybe an aggregate read                                                |
| 6   | Portal `health/prescriptions/[prescriptionId]` | One free-text medication + instructions per prescription. No several medicines, dose, frequency, duration.                                              | Yes, if structured items are required                                  |
| 7   | Provider `appointments/availability`           | Adds **one slot at a time**. No weekly hours, slot length or days off.                                                                                  | Yes, for recurring availability                                        |
| 8   | Provider `appointments/[appointmentId]`        | Confirm, cancel, reschedule only. No decline, complete, no-show, **no "Start visit"** that opens an encounter.                                          | Yes: no decline/complete/no-show routes                                |
| 9   | Provider `clinical/encounters`                 | New encounter = patient + time + visit type only; not created from the appointment.                                                                     | No                                                                     |
| 10  | Provider `clinical/encounters/[encounterId]`   | No chief complaint, notes, vitals, diagnoses or prescription inside the visit. They are added on separate pages by **typing the encounter ID by hand**. | No: routes exist; UI only                                              |
| 11  | Provider `patients/[patientId]/health-profile` | Allergies, diagnoses, observations, notes; **no patient documents**.                                                                                    | Check consent-scoped document read                                     |
| 12  | Admin `governance/specialties`                 | Read-only list. No add, rename or deactivate.                                                                                                           | No: `POST/PATCH /api/v1/specialties` served                            |

### Backend gaps behind these pages

- `GET /api/v1/schedules`: add the professional/workspace to each slot and allow filtering by professional.
- Public professional detail: bio, fee, verified status, next free times.
- Appointments: decline, complete, no-show transitions; link to an encounter.
- Booking: record the patient's consent to the professional's workspace (or confirm the existing consent flow covers it).
- Recurring availability (weekly rules) if one-slot-at-a-time is not enough.
- Structured prescription items if one free-text line is not enough.
- Patient and admin dashboard aggregates.

### Suggested order

1. Wire the 2 static shells and the 6 placeholders; the APIs mostly exist (frontend only).
2. Booking: doctor on each slot, pick a doctor, consent step, Book button on the public profile (backend + frontend).
3. Visit flow: Start visit from the appointment, one encounter page for notes, diagnoses, allergies and prescription; complete/no-show/decline.
4. Remaining: onboarding fields, dashboards, specialty editing, documents for providers, recurring availability.

### Web app update (19 December 2026)

Public web (`apps/web`), all 30 pages:

- Every listing page has a heading, profession or type tabs, a search bar, a side filter panel
  (a bottom sheet on phones), removable filter chips, sort, a grid or list view, loading
  skeletons, and empty and error states. Filters live in the address, so they work without
  JavaScript.
- Professionals: a Verified badge, the next free time, an "Available today or this week" filter
  and a "Soonest available" sort. The profile shows free times for the next 14 days, grouped by
  day, with a Book button to the patient portal and other professionals in the same specialty.
- Every detail page has a heading and its own page title; every marketing, help and legal page
  has a heading.
- Backend: `GET /api/v1/discovery/professionals` gains `available`, `sort=soonest`, `verified`
  and `nextAvailableAt`; the detail response gains `availableTimes` (see API_CONTRACTS).

Still open. Each needs an owner decision or owner content, not more frontend work:

- News and careers. `ContentManagement` (Articles, job openings) is all `PLANNED`, and the
  registry has no public read route. Owner to approve the public endpoints and the admin
  publishing flow before they are built.
- Terms, privacy and cookies show the "Draft, pending review" outline until approved legal text
  exists.
- Professional bio, photo, fee and practice places are not public data yet, so the profile does
  not show them.
