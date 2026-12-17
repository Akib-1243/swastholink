# Feature tracker

This is the task list for the full product v1.0: what is built, what is left and what comes next. Follow the [feature workflow](FEATURE_WORKFLOW.md) to build each item.

The numbers were counted on 2026-12-18 from the page registers, the [operation registry](../api/registry/business-operations.json), `php artisan route:list` and the source files. They show what exists. Browser-tested flows and their scope are listed in the implementation status.

## Status words

| Word         | Meaning                                                                                            |
| ------------ | -------------------------------------------------------------------------------------------------- |
| Done         | Every line of the [done checklist](FEATURE_WORKFLOW.md#done-checklist) is true                     |
| Built        | Backend routes are served and the pages call them; a browser check, CI or review may still be left |
| API only     | Backend routes are served, but no page uses them yet                                               |
| Partly       | Some of the needed routes or pages exist                                                           |
| Code started | Real code exists, but no route is served                                                           |
| Not started  | No route is served and no page is connected; planned files may exist                               |

Nothing is marked Done yet.

## Summary

| Area                                | Now | Full v1.0 | Left |
| ----------------------------------- | --- | --------- | ---- |
| Business API operations served      | 327 | 768       | 441  |
| Modules with every operation served | 72  | 213       | 141  |
| Page files that exist               | 467 | 467       | 0    |
| Pages connected to real data        | 138 | 466       | 328  |
| AI service operations enabled       | 0   | 18        | 18   |

Some pages are static or only link to others, so not all 467 need real data. `Platform/Participation` and `Platform/Security` have no active operation of their own. The 327 served operations count every distinct method and path Laravel registers under `/api/v1` that the registry names, and matches the 331 rows of the documented account API contract plus the health check. The 768 active operations are the registry total of 782 less the 14 that the route registry lists as replaced: those were never built, do the same job as another operation, and must not be built again.

### Pages by app

| App      | Planned | Not created | Heading only | Empty | Links or redirect | Screen only | Connected |
| -------- | ------- | ----------- | ------------ | ----- | ----------------- | ----------- | --------- |
| Web      | 30      | 0           | 30           | 0     | 0                 | 0           | 0         |
| Account  | 39      | 0           | 18           | 0     | 0                 | 0           | 21        |
| Portal   | 95      | 0           | 32           | 1     | 4                 | 0           | 58        |
| Provider | 199     | 0           | 134          | 0     | 8                 | 13          | 44        |
| Admin    | 103     | 0           | 87           | 0     | 2                 | 0           | 14        |

"Heading only" means the page shows a title and description, with no feature behind it. "Screen only" means the page shows an interface but does not call the API.

"Connected" means the page's code calls the API. The portal consultations page is counted, but its API is not served yet, so it can only show an error.

## Next tasks

Do these in order. Tick a line only when it meets the done checklist. A number such as #30 links to the GitHub issue for that task.

### 0. Before the first feature

- [x] Fix the failing CI checks: the unused import in the provider integrations page, the nine provider pages that are client components, the inventory test and the extension SDK test.
- [x] Run the checks not run recently: full build, Laravel suite and AI service tests.
- [ ] Test the built account and admin features in a browser, then mark them Done. All 26 checks passed locally on 2026-12-16; CI and review remain. [#35](https://github.com/sihab-hasan/swastholink/issues/35)
- [ ] Test the provider workspace in a browser. All 27 checks passed locally on 2026-12-16 after one fix; CI and review remain. [#36](https://github.com/sihab-hasan/swastholink/issues/36)

### 1. Patient profile (partly)

- [ ] A patient views their own profile. Built and tried in a browser; CI and review remain.
- [ ] A patient edits their own profile. Built locally with version conflict handling. Browser and review gates remain. [#30](https://github.com/sihab-hasan/swastholink/issues/30)
- [ ] A patient uploads, replaces or removes their profile photo. Built locally with consent-scoped clinician viewing.
- [ ] A patient sees the health overview. Built locally on the dashboard and health overview pages. Browser and review gates remain. [#31](https://github.com/sihab-hasan/swastholink/issues/31)

### 2. Records, diagnoses, allergies and lab results (partly: the provider side is built)

- [ ] A patient views their records. Built and tried in a browser with synthetic data; pull request review remains. [#32](https://github.com/sihab-hasan/swastholink/issues/32)
- [ ] A patient views diagnoses and allergies. Built and tried in a browser with synthetic data; pull request review remains. [#33](https://github.com/sihab-hasan/swastholink/issues/33)
- [ ] A patient views lab results. Built and tried in a browser with synthetic data; pull request review remains. [#34](https://github.com/sihab-hasan/swastholink/issues/34)
- [ ] A clinician adds and corrects entries, with consent checked. Built and tried in a browser; review remains. [#36](https://github.com/sihab-hasan/swastholink/issues/36)

### 3. Timeline and health passport (API only)

- [ ] A patient views their timeline. [#37](https://github.com/sihab-hasan/swastholink/issues/37)
- [ ] A patient views their health passport. [#38](https://github.com/sihab-hasan/swastholink/issues/38)

### 4. Consent and sharing (built)

- [x] A patient sees who has access. [#39](https://github.com/sihab-hasan/swastholink/issues/39)
- [x] A patient grants and revokes consent. [#40](https://github.com/sihab-hasan/swastholink/issues/40)
- [x] A patient creates and revokes a share link, and the named provider opens it after signing in. [#41](https://github.com/sihab-hasan/swastholink/issues/41)

### 5. Family access (built)

- [x] Decide how the two family modules divide the work, and who may act for whom. [#42](https://github.com/sihab-hasan/swastholink/issues/42)
- [x] A patient adds a family member. [#46](https://github.com/sihab-hasan/swastholink/issues/46)
- [x] A patient revokes family access. [#47](https://github.com/sihab-hasan/swastholink/issues/47)

### 6. Appointments (partly: the provider side is built)

- [ ] A provider sets availability. Built and tried in a browser; review remains. [#36](https://github.com/sihab-hasan/swastholink/issues/36)
- [ ] A patient books an appointment. [#43](https://github.com/sihab-hasan/swastholink/issues/43)
- [ ] A provider books, confirms, cancels or reschedules. Built and tried in a browser; review remains. [#36](https://github.com/sihab-hasan/swastholink/issues/36)
- [ ] A patient views, cancels or reschedules. [#44](https://github.com/sihab-hasan/swastholink/issues/44)

### 7. Consultation and prescriptions (built)

- [x] A provider starts and completes a consultation. Encounters are built in the provider app; consultations are now served. [#48](https://github.com/sihab-hasan/swastholink/issues/48)
- [x] A provider writes a prescription. Built and tried in a browser; review remains. [#36](https://github.com/sihab-hasan/swastholink/issues/36)
- [x] A patient views their consultations. [#49](https://github.com/sihab-hasan/swastholink/issues/49)
- [x] A patient views their prescriptions. [#50](https://github.com/sihab-hasan/swastholink/issues/50)

### 8. Notifications (built)

- [x] A user sees and reads notifications. [#51](https://github.com/sihab-hasan/swastholink/issues/51)
- [x] A user changes notification settings. [#52](https://github.com/sihab-hasan/swastholink/issues/52)

### 9. Patient portal phases 8 to 10 (built)

- [x] A patient starts a health monitoring plan, records a measurement and reads the trend. Served under `/api/v1/personal-health/health-monitoring`; the portal reads and filters plans and measurements.
- [x] A patient starts a message thread, reads it and replies. Served under `/api/v1/shared-services/messaging`; only threads the account takes part in are returned.
- [x] A patient reads their billing account, invoices and payments, and starts a payment for an invoice. Served under `/api/v1/finance`; a payment with a repeated idempotency key returns the payment that already exists instead of charging again.
- [x] A patient raises a support ticket with a category, subject and body, reads the ticket and its messages, and replies. Served under `/api/v1/shared-services/support`; a ticket that belongs to another account is not readable.
- [x] The local AI path is activated and verified. The FastAPI worker runs in synthetic mode on loopback and `php artisan ai:evaluate` reports `Synthetic evaluation passed.` Deployed AI stays disabled and no external model is connected.

### 10. Private documents and AI extraction (AI stays off)

- [ ] A patient uploads a private document. Upload passed a synthetic mobile keyboard check. Laravel also persisted a clean result from the signed local ClamAV executable. Review remains. [#53](https://github.com/sihab-hasan/swastholink/issues/53)
- [ ] A patient views, downloads and archives their documents. The synthetic mobile browser check passed list, detail and archive. Laravel tests covered authorized downloads, quarantine, and cross-patient denial. Review remains. [#54](https://github.com/sihab-hasan/swastholink/issues/54)
- [ ] Verify the model and workflow before enabling AI. The local OCR benchmark passed seven synthetic fixtures. The owner approved synthetic PNG/JPEG extraction and patient review. Deployed AI stays disabled. [#55](https://github.com/sihab-hasan/swastholink/issues/55)
- [ ] Extract text from a document, with human review. The mounted mobile browser passed local OCR, original preview and persistent correction with a synthetic image seeded as clean. Review remains. [#56](https://github.com/sihab-hasan/swastholink/issues/56)

## Built features

These have served routes and connected pages. Each passed a local browser check on 2026-12-16; see the [implementation status](../verification/IMPLEMENTATION_STATUS.md). CI and review remain before any is Done.

| Feature                                                    | App     |
| ---------------------------------------------------------- | ------- |
| Register, login, verify email, reset and change password   | Account |
| Sessions                                                   | Account |
| Profile and identity                                       | Account |
| Onboarding for patients, professionals and organizations   | Account |
| Memberships, organizations, participation and verification | Account |
| Users, roles, permissions and audit logs                   | Admin   |
| Organization and professional verification                 | Admin   |
| Patient profile, photo and dashboard                       | Portal  |
| Health timeline, health passport and medical history        | Portal  |
| Consent, privacy and secure record sharing                | Portal  |
| Doctor discovery and appointment booking                   | Portal  |
| Consultations and prescriptions                            | Portal  |
| Notifications and reminders                                | Portal  |
| Family members, delegates and emergency contacts           | Portal  |
| Health tracking and monitoring                             | Portal  |
| Messaging, billing, invoices and payments                 | Portal  |
| Support tickets                                            | Portal  |

## All features by number

Every one of the 215 planned modules has one number. To start work, name a number, such as "do feature 2.2", or a whole group, such as "do feature 2".

- Groups 0 to 9 are the features in [next tasks](#next-tasks). Their modules are numbered 0.1, 1.1 and so on.
- Numbers from 10 follow in the proposed build order. The order may change; a number never does, so do not reuse or renumber.
- "API" is served operations out of active operations. "Code started" means real code exists but no route is served.
- "Build first" lists known needs only. Check for others when you plan the slice.

This list covers backend modules and the pages that use them. Group 0 passed a local browser check, except Workspaces, which belongs to the provider test.

### 0. Foundation: built, review remains

| Number | Feature        | Domain     | API   | Status | Build first |
| ------ | -------------- | ---------- | ----- | ------ | ----------- |
| 0.1    | Authentication | `Platform` | 18/18 | Built  | -           |
| 0.2    | Identity       | `Platform` | 9/9   | Built  | -           |
| 0.3    | Authorization  | `Platform` | 12/12 | Built  | -           |
| 0.4    | Organizations  | `Platform` | 12/12 | Built  | -           |
| 0.5    | Memberships    | `Platform` | 7/7   | Built  | -           |
| 0.6    | Verification   | `Platform` | 5/5   | Built  | -           |
| 0.7    | Audit          | `Platform` | 6/6   | Built  | -           |
| 0.8    | Workspaces     | `Platform` | 7/7   | Built  | -           |
| 0.9    | Participation  | `Platform` | -     | Built  | -           |

### 1. Patient profile

| Number | Feature         | Domain              | API | Status   | Build first |
| ------ | --------------- | ------------------- | --- | -------- | ----------- |
| 1.1    | Patients        | `HealthcareNetwork` | 5/5 | Partly   | -           |
| 1.2    | Health Profiles | `PersonalHealth`    | 1/1 | API only | -           |

### 2. Records, diagnoses, allergies and lab results

| Number | Feature            | Domain        | API | Status | Build first |
| ------ | ------------------ | ------------- | --- | ------ | ----------- |
| 2.1    | Patient Records    | `Clinical`    | 4/4 | Partly | -           |
| 2.2    | Diagnoses          | `Clinical`    | 4/4 | Partly | -           |
| 2.3    | Allergies          | `Clinical`    | 4/4 | Partly | -           |
| 2.4    | Diagnostic Results | `Diagnostics` | 4/4 | Built  | -           |

### 3. Timeline and health passport

| Number | Feature         | Domain           | API | Status   | Build first |
| ------ | --------------- | ---------------- | --- | -------- | ----------- |
| 3.1    | Health Timeline | `PersonalHealth` | 1/1 | API only | -           |
| 3.2    | Health Passport | `PersonalHealth` | 2/2 | API only | -           |

### 4. Consent and sharing

| Number | Feature            | Domain    | API | Status   | Build first |
| ------ | ------------------ | --------- | --- | -------- | ----------- |
| 4.1    | Consent Management | `Privacy` | 5/5 | API only | -           |
| 4.2    | Record Sharing     | `Privacy` | 5/5 | API only | -           |
| 4.3    | Access Grants      | `Privacy` | 2/4 | Partly   | 4.1         |
| 4.4    | Privacy Preferences | `Privacy` | 4/4 | API only | -           |
| 4.5    | Data Subject Requests | `Privacy` | 3/3 | API only | -         |
| 4.6    | Data Retention     | `Privacy` | 2/3 | Partly   | -           |

Access Grants and Data Retention are partly served because the registry names request fields for their create and review operations that are not settled yet. No generic CRUD was inferred from the tables.

### 5. Family access

| Number | Feature               | Domain              | API | Status      | Build first |
| ------ | --------------------- | ------------------- | --- | ----------- | ----------- |
| 5.1    | Patient Relationships | `HealthcareNetwork` | 0/4 | Not started | -           |
| 5.2    | Family Health         | `PersonalHealth`    | 0/4 | Not started | -           |

### 6. Appointments

| Number | Feature      | Domain         | API | Status | Build first |
| ------ | ------------ | -------------- | --- | ------ | ----------- |
| 6.1    | Scheduling   | `CareDelivery` | 4/5 | Partly | -           |
| 6.2    | Appointments | `CareDelivery` | 6/6 | Partly | -           |

### 7. Consultation and prescriptions

| Number | Feature       | Domain                 | API | Status      | Build first |
| ------ | ------------- | ---------------------- | --- | ----------- | ----------- |
| 7.1    | Encounters    | `Clinical`             | 5/5 | Partly      | -           |
| 7.2    | Consultations | `CareDelivery`         | 0/4 | Not started | 6.2         |
| 7.3    | Prescriptions | `MedicationManagement` | 5/5 | Partly      | 7.2         |

### 8. Notifications

| Number | Feature       | Domain           | API | Status      | Build first |
| ------ | ------------- | ---------------- | --- | ----------- | ----------- |
| 8.1    | Notifications | `SharedServices` | 0/3 | Not started | -           |

### 9. AI extraction: AI stays off until verified

| Number | Feature             | Domain           | API | Status       | Build first |
| ------ | ------------------- | ---------------- | --- | ------------ | ----------- |
| 9.1    | Document Management | `SharedServices` | 5/5 | Built, review remains | -           |

### Account, privacy and platform setup

Issues: 10: [#58](https://github.com/sihab-hasan/swastholink/issues/58), [#59](https://github.com/sihab-hasan/swastholink/issues/59); 11: [#60](https://github.com/sihab-hasan/swastholink/issues/60); 12: [#61](https://github.com/sihab-hasan/swastholink/issues/61); 13: [#62](https://github.com/sihab-hasan/swastholink/issues/62); 14: [#63](https://github.com/sihab-hasan/swastholink/issues/63), [#64](https://github.com/sihab-hasan/swastholink/issues/64); 15: [#65](https://github.com/sihab-hasan/swastholink/issues/65); 16: [#66](https://github.com/sihab-hasan/swastholink/issues/66); 17: [#67](https://github.com/sihab-hasan/swastholink/issues/67); 18: [#68](https://github.com/sihab-hasan/swastholink/issues/68), [#69](https://github.com/sihab-hasan/swastholink/issues/69); 19: [#70](https://github.com/sihab-hasan/swastholink/issues/70).

| Number | Feature               | Domain     | API | Status      | Build first |
| ------ | --------------------- | ---------- | --- | ----------- | ----------- |
| 10     | Security              | `Platform` | -   | Not started | -           |
| 11     | Invitations           | `Platform` | 5/5 | Done         | -           |
| 12     | Access Management     | `Platform` | 0/4 | Not started | -           |
| 13     | Master Data           | `Platform` | 0/2 | Not started | -           |
| 14     | Configuration         | `Platform` | 0/4 | Not started | -           |
| 15     | Locations             | `Platform` | 0/2 | Not started | -           |
| 16     | Privacy Preferences   | `Privacy`  | 4/4 | Done      | -           |
| 17     | Access Grants         | `Privacy`  | 2/4 | Partly    | 4.1         |
| 18     | Data Subject Requests | `Privacy`  | 3/3 | Done      | -           |
| 19     | Data Retention        | `Privacy`  | 2/3 | Partly    | -           |

### Provider network

| Number | Feature                  | Domain              | API | Status      | Build first |
| ------ | ------------------------ | ------------------- | --- | ----------- | ----------- |
| 20     | Patient Connections      | `HealthcareNetwork` | 6/6 | Partly      | 4.1         |
| 21     | Professions              | `HealthcareNetwork` | 0/4 | Not started | -           |
| 22     | Specialties              | `HealthcareNetwork` | 4/4 | API only    | -           |
| 23     | Professionals            | `HealthcareNetwork` | 5/5 | API only    | 21          |
| 24     | Professional Credentials | `HealthcareNetwork` | 4/4 | API only    | 23          |
| 25     | Professional Scopes      | `HealthcareNetwork` | 0/4 | Not started | 24          |
| 26     | Professional Practice    | `HealthcareNetwork` | 0/4 | Not started | 23          |
| 27     | Organization Types       | `HealthcareNetwork` | 0/4 | Not started | -           |
| 28     | Healthcare Organizations | `HealthcareNetwork` | 5/5 | Partly      | 27          |
| 29     | Healthcare Facilities    | `HealthcareNetwork` | 4/4 | Partly      | 28          |
| 30     | Providers                | `HealthcareNetwork` | 0/4 | Not started | 23, 28      |
| 31     | Healthcare Directory     | `HealthcareNetwork` | 0/2 | Not started | 30          |

### Public website and content

| Number | Feature             | Domain              | API   | Status      | Build first |
| ------ | ------------------- | ------------------- | ----- | ----------- | ----------- |
| 32     | Media               | `ContentManagement` | 0/3   | Not started | -           |
| 33     | Pages               | `ContentManagement` | 0/5   | Not started | 32          |
| 34     | SEO                 | `ContentManagement` | 0/4   | Not started | 33          |
| 35     | Articles            | `ContentManagement` | 0/5   | Not started | 32          |
| 36     | Announcements       | `ContentManagement` | 0/5   | Not started | -           |
| 37     | Banners             | `ContentManagement` | 0/4   | Not started | 32          |
| 38     | Featured Content    | `ContentManagement` | 0/4   | Not started | 33          |
| 39     | Service Catalog     | `HealthcareAccess`  | 4/4   | API only    | -           |
| 40     | Test Catalog        | `Diagnostics`       | 4/4   | API only    | -           |
| 41     | Healthcare Packages | `HealthcareAccess`  | 4/4   | API only    | 39, 40      |
| 42     | Discovery           | `HealthcareAccess`  | 13/13 | API only    | 31, 39      |
| 43     | Search              | `SharedServices`    | 0/1   | Not started | 42          |

### Clinical records

| Number | Feature            | Domain           | API | Status      | Build first |
| ------ | ------------------ | ---------------- | --- | ----------- | ----------- |
| 44     | Clinical Safety    | `Governance`     | 0/3 | Not started | -           |
| 45     | Clinical Notes     | `Clinical`       | 4/4 | Partly      | 7.1         |
| 46     | Observations       | `Clinical`       | 4/4 | Partly      | 7.1         |
| 47     | Conditions         | `Clinical`       | 0/4 | Not started | 2.2         |
| 48     | Procedures         | `Clinical`       | 0/4 | Not started | 7.1         |
| 49     | Immunizations      | `Clinical`       | 0/4 | Not started | -           |
| 50     | Clinical Documents | `Clinical`       | 0/4 | Not started | 9.1         |
| 51     | Referrals          | `Clinical`       | 0/3 | Not started | 30          |
| 52     | Care Plans         | `Clinical`       | 0/3 | Not started | 47          |
| 53     | Health Graph       | `PersonalHealth` | 1/1 | API only    | 47          |
| 54     | Health Monitoring  | `PersonalHealth` | 0/2 | Not started | 46          |
| 55     | Preventive Health  | `PersonalHealth` | 0/2 | Not started | 49          |
| 56     | Maternal Health    | `PersonalHealth` | 0/2 | Not started | 52          |

### Diagnostics

| Number | Feature               | Domain        | API | Status      | Build first |
| ------ | --------------------- | ------------- | --- | ----------- | ----------- |
| 57     | Diagnostic Orders     | `Diagnostics` | 4/4 | Partly      | 40, 7.1     |
| 58     | Specimen Management   | `Diagnostics` | 0/3 | Not started | 57          |
| 59     | Laboratory            | `Diagnostics` | 0/3 | Not started | 58          |
| 60     | Imaging               | `Diagnostics` | 0/3 | Not started | 57          |
| 61     | Diagnostic Processing | `Diagnostics` | 0/3 | Not started | 59          |
| 62     | Diagnostic Reports    | `Diagnostics` | 0/3 | Not started | 61, 2.4     |
| 63     | Diagnostic Quality    | `Diagnostics` | 0/2 | Not started | 61          |

### Medication

| Number | Feature                   | Domain                 | API | Status      | Build first |
| ------ | ------------------------- | ---------------------- | --- | ----------- | ----------- |
| 64     | Medication Catalog        | `MedicationManagement` | 0/4 | Not started | -           |
| 65     | Medication Safety         | `MedicationManagement` | 0/3 | Not started | 64, 2.3     |
| 66     | Medication Reconciliation | `MedicationManagement` | 0/3 | Not started | 7.3         |
| 67     | Medication Dispensing     | `MedicationManagement` | 0/3 | Not started | 7.3, 64     |
| 68     | Medication Administration | `MedicationManagement` | 0/3 | Not started | 7.3         |
| 69     | Refills                   | `MedicationManagement` | 0/3 | Not started | 67          |

### Care delivery

| Number | Feature            | Domain         | API | Status      | Build first |
| ------ | ------------------ | -------------- | --- | ----------- | ----------- |
| 70     | Care Coordination  | `CareDelivery` | 0/3 | Not started | -           |
| 71     | Care Tasks         | `CareDelivery` | 0/3 | Not started | 70          |
| 72     | Follow Ups         | `CareDelivery` | 0/3 | Not started | 6.2         |
| 73     | Telehealth         | `CareDelivery` | 0/3 | Not started | 7.2         |
| 74     | Care Programs      | `CareDelivery` | 0/3 | Not started | -           |
| 75     | Care Enrollment    | `CareDelivery` | 0/3 | Not started | 74          |
| 76     | Care Episodes      | `CareDelivery` | 0/3 | Not started | 70          |
| 77     | Caregivers         | `CareDelivery` | 0/2 | Not started | -           |
| 78     | Care Visits        | `CareDelivery` | 0/3 | Not started | 77          |
| 79     | Home Care          | `CareDelivery` | 0/3 | Not started | 78          |
| 80     | Rehabilitation     | `CareDelivery` | 0/3 | Not started | 52          |
| 81     | Medication Support | `CareDelivery` | 0/3 | Not started | 7.3         |
| 82     | Patient Engagement | `CareDelivery` | 0/3 | Not started | 8.1         |
| 83     | Care Escalations   | `CareDelivery` | 0/3 | Not started | 71          |
| 84     | Care Transitions   | `CareDelivery` | 0/3 | Not started | 76          |

### Hospital operations

| Number | Feature                   | Domain                 | API | Status      | Build first |
| ------ | ------------------------- | ---------------------- | --- | ----------- | ----------- |
| 85     | Institutional Management  | `HealthcareOperations` | 0/4 | Not started | 29          |
| 86     | Department Management     | `HealthcareOperations` | 1/1 | Done         | 85          |
| 87     | Facility Management       | `HealthcareOperations` | 0/4 | Not started | 85          |
| 88     | Workforce Management      | `HealthcareOperations` | 0/4 | Not started | 86          |
| 89     | Ward Management           | `HealthcareOperations` | 0/3 | Not started | 86          |
| 90     | Bed Management            | `HealthcareOperations` | 0/3 | Not started | 89          |
| 91     | Queue Management          | `HealthcareOperations` | 0/3 | Not started | 86          |
| 92     | Outpatient Management     | `HealthcareOperations` | 0/3 | Not started | 91          |
| 93     | Admission Management      | `HealthcareOperations` | 0/3 | Not started | 90          |
| 94     | Inpatient Management      | `HealthcareOperations` | 0/3 | Not started | 93          |
| 95     | Nursing Management        | `HealthcareOperations` | 0/3 | Not started | 94          |
| 96     | Transfer Management       | `HealthcareOperations` | 0/3 | Not started | 94          |
| 97     | Discharge Management      | `HealthcareOperations` | 0/3 | Not started | 94          |
| 98     | Emergency Management      | `HealthcareOperations` | 0/3 | Not started | 91          |
| 99     | Critical Care             | `HealthcareOperations` | 0/3 | Not started | 94          |
| 100    | Equipment Management      | `HealthcareOperations` | 0/4 | Not started | 87          |
| 101    | Operating Room Management | `HealthcareOperations` | 0/3 | Not started | 48, 100     |
| 102    | Blood Services            | `HealthcareOperations` | 0/3 | Not started | 85          |

### Connect: partner systems

| Number | Feature                | Domain             | API | Status      | Build first   |
| ------ | ---------------------- | ------------------ | --- | ----------- | ------------- |
| 103    | External Organizations | `Interoperability` | 0/4 | Not started | -             |
| 104    | External Systems       | `Interoperability` | 5/5 | API only    | 103           |
| 105    | Connection Management  | `Interoperability` | 5/5 | API only    | 104           |
| 106    | Integration Gateway    | `Interoperability` | 0/3 | Not started | 105           |
| 107    | Data Transformation    | `Interoperability` | 1/1 | API only    | -             |
| 108    | Patient Matching       | `Interoperability` | 0/4 | Not started | 1.1           |
| 109    | Data Exchange          | `Interoperability` | 4/4 | API only    | 106, 107, 4.1 |
| 110    | Synchronization        | `Interoperability` | 3/3 | API only    | 109           |
| 111    | Reconciliation         | `Interoperability` | 0/2 | Not started | 110           |
| 112    | Webhooks               | `SharedServices`   | 0/5 | Not started | 106           |

### Communication and workflow

| Number | Feature       | Domain           | API | Status      | Build first |
| ------ | ------------- | ---------------- | --- | ----------- | ----------- |
| 113    | Communication | `SharedServices` | 0/3 | Not started | 8.1         |
| 114    | Messaging     | `SharedServices` | 0/3 | Not started | 113         |
| 115    | Workflow      | `SharedServices` | 0/3 | Not started | -           |
| 116    | Support       | `SharedServices` | 0/3 | Not started | -           |

### Intelligence: AI stays off until verified

Local update on 2026-12-17. The table below counts registered routes with synthetic implementations. The summary above remains the 2026-12-16 inventory. Only fixed fictional inputs and approved image fixtures are in scope. See [local verification](../verification/IMPLEMENTATION_STATUS.md) for limits and outstanding checks.

| Number | Feature                   | Domain         | API | Status       | Build first |
| ------ | ------------------------- | -------------- | --- | ------------ | ----------- |
| 117    | AI Governance             | `Governance`   | 3/3 | Partly       | -           |
| 118    | AI Settings               | `Intelligence` | 4/4 | Partly       | 117         |
| 119    | Knowledge Access          | `Intelligence` | 3/3 | Partly       | 4.1         |
| 120    | Assistance                | `Intelligence` | 3/3 | Partly       | 118         |
| 121    | Conversations             | `Intelligence` | 3/3 | Partly       | 120         |
| 122    | AI Review                 | `Intelligence` | 3/3 | Partly       | 120         |
| 123    | AI Feedback               | `Intelligence` | 3/3 | Partly       | 120         |
| 124    | AI Usage                  | `Intelligence` | 2/2 | Partly       | 120         |
| 125    | Assisted Tasks            | `Intelligence` | 3/3 | Partly       | 122         |
| 126    | Assisted Workflows        | `Intelligence` | 3/3 | Partly       | 125         |
| 127    | Clinical Decision Support | `Clinical`     | 2/2 | Partly       | 44, 122     |

### Finance

| Number | Feature                  | Domain    | API | Status      | Build first |
| ------ | ------------------------ | --------- | --- | ----------- | ----------- |
| 128    | Service Pricing          | `Finance` | 0/4 | Not started | 39          |
| 129    | Estimates                | `Finance` | 0/3 | Not started | 128         |
| 130    | Charges                  | `Finance` | 0/3 | Not started | 128         |
| 131    | Billing                  | `Finance` | 3/3 | Done         | 130         |
| 132    | Invoicing                | `Finance` | 3/3 | Done         | 131         |
| 133    | Ledgers                  | `Finance` | 0/2 | Not started | -           |
| 134    | Accounting               | `Finance` | 0/3 | Not started | 133         |
| 135    | Payments                 | `Finance` | 3/3 | Done         | 132, 133    |
| 136    | Refunds                  | `Finance` | 0/4 | Not started | 135         |
| 137    | Receivables              | `Finance` | 2/3 | Partly      | 132         |
| 138    | Insurance                | `Finance` | 0/3 | Not started | -           |
| 139    | Coverage                 | `Finance` | 0/4 | Not started | 138         |
| 140    | Claims                   | `Finance` | 0/5 | Not started | 139, 132    |
| 141    | Reimbursements           | `Finance` | 0/3 | Not started | 140         |
| 142    | Payables                 | `Finance` | 0/3 | Not started | 133         |
| 143    | Compensation             | `Finance` | 0/3 | Not started | 142         |
| 144    | Commissions              | `Finance` | 0/3 | Not started | 135         |
| 145    | Settlements              | `Finance` | 0/3 | Not started | 135         |
| 146    | Financial Reconciliation | `Finance` | 0/2 | Not started | 145         |
| 147    | Financial Reporting      | `Finance` | 0/2 | Not started | 134         |

Receivables is partly served. The two reads are served because the database design settles the contract: a receivable is money owed, read from `invoices` and `payments`, because a stored copy could disagree with the invoice. The create operation is not served, because the same design says a new debt arises by issuing a draft invoice, which the Invoicing module already serves. No receivable table was created.

### Healthcare marketplace

| Number | Feature      | Domain             | API | Status      | Build first |
| ------ | ------------ | ------------------ | --- | ----------- | ----------- |
| 148    | Listings     | `HealthcareAccess` | 0/4 | Not started | 30          |
| 149    | Offerings    | `HealthcareAccess` | 0/4 | Not started | 148, 128    |
| 150    | Availability | `HealthcareAccess` | 0/4 | Not started | 149         |
| 151    | Reservations | `HealthcareAccess` | 0/3 | Not started | 150         |
| 152    | Bookings     | `HealthcareAccess` | 0/3 | Not started | 151         |
| 153    | Orders       | `HealthcareAccess` | 0/3 | Not started | 149, 135    |
| 154    | Fulfillment  | `HealthcareAccess` | 0/3 | Not started | 153         |
| 155    | Promotions   | `HealthcareAccess` | 0/4 | Not started | 149         |
| 156    | Reviews      | `HealthcareAccess` | 0/4 | Not started | 154         |

### Supply chain

| Number | Feature         | Domain        | API | Status      | Build first |
| ------ | --------------- | ------------- | --- | ----------- | ----------- |
| 157    | Product Catalog | `SupplyChain` | 0/4 | Not started | -           |
| 158    | Suppliers       | `SupplyChain` | 0/4 | Not started | -           |
| 159    | Warehouses      | `SupplyChain` | 0/4 | Not started | -           |
| 160    | Batches         | `SupplyChain` | 0/3 | Not started | 157         |
| 161    | Inventory       | `SupplyChain` | 0/3 | Not started | 160, 159    |
| 162    | Requisitions    | `SupplyChain` | 0/3 | Not started | 157         |
| 163    | Procurement     | `SupplyChain` | 0/3 | Not started | 158, 162    |
| 164    | Purchase Orders | `SupplyChain` | 0/3 | Not started | 163         |
| 165    | Receiving       | `SupplyChain` | 0/3 | Not started | 164, 161    |
| 166    | Stock Transfers | `SupplyChain` | 0/3 | Not started | 161         |
| 167    | Distribution    | `SupplyChain` | 0/3 | Not started | 161         |
| 168    | Returns         | `SupplyChain` | 0/3 | Not started | 165         |
| 169    | Recalls         | `SupplyChain` | 0/3 | Not started | 160         |

### Medical response: only with verified dispatch partners

| Number | Feature                | Domain            | API | Status      | Build first |
| ------ | ---------------------- | ----------------- | --- | ----------- | ----------- |
| 170    | Coverage               | `MedicalResponse` | 0/4 | Not started | -           |
| 171    | Responders             | `MedicalResponse` | 0/3 | Not started | -           |
| 172    | Fleet Management       | `MedicalResponse` | 0/4 | Not started | -           |
| 173    | Readiness              | `MedicalResponse` | 0/2 | Not started | 171, 172    |
| 174    | Response Requests      | `MedicalResponse` | 0/4 | Not started | 170         |
| 175    | Dispatch               | `MedicalResponse` | 0/3 | Not started | 174, 173    |
| 176    | Response Assignments   | `MedicalResponse` | 0/3 | Not started | 175         |
| 177    | Active Responses       | `MedicalResponse` | 0/3 | Not started | 176         |
| 178    | Prehospital Care       | `MedicalResponse` | 0/3 | Not started | 177         |
| 179    | Medical Transportation | `MedicalResponse` | 0/3 | Not started | 172         |
| 180    | Medical Transfers      | `MedicalResponse` | 0/3 | Not started | 179         |
| 181    | Medical Handovers      | `MedicalResponse` | 0/3 | Not started | 178         |
| 182    | Response Incidents     | `MedicalResponse` | 0/3 | Not started | 177         |

### Governance

| Number | Feature             | Domain       | API | Status      | Build first |
| ------ | ------------------- | ------------ | --- | ----------- | ----------- |
| 183    | Policies            | `Governance` | 0/4 | Not started | -           |
| 184    | Compliance          | `Governance` | 0/4 | Not started | 183         |
| 185    | Risk Management     | `Governance` | 0/3 | Not started | -           |
| 186    | Incident Management | `Governance` | 0/3 | Not started | -           |
| 187    | Quality Management  | `Governance` | 0/3 | Not started | -           |
| 188    | Assurance           | `Governance` | 0/3 | Not started | 184         |
| 189    | Complaints          | `Governance` | 0/3 | Not started | 116         |
| 190    | Disputes            | `Governance` | 0/3 | Not started | 189         |

### Analytics

| Number | Feature               | Domain      | API | Status      | Build first |
| ------ | --------------------- | ----------- | --- | ----------- | ----------- |
| 191    | Dashboards            | `Analytics` | 1/3 | Partly      | -           |
| 192    | Operational Analytics | `Analytics` | 0/2 | Not started | -           |
| 193    | Clinical Analytics    | `Analytics` | 0/2 | Not started | -           |
| 194    | Business Analytics    | `Analytics` | 0/2 | Not started | 147         |
| 195    | Population Health     | `Analytics` | 0/2 | Not started | 193         |
| 196    | Reporting             | `Analytics` | 0/2 | Not started | 191         |

Full operation lists are in the [route registry](../api/ROUTE_REGISTRY.md). Full page lists are in `docs/applications/<app>/pages.json`.

## Before release

- [ ] Hosted setup checked: Neon roles and migrations, private R2 storage, Render and Vercel.
- [ ] Security tests against the direct backend address, and browser tests for every app.
- [ ] Backup and restore tested.
- [ ] Qualified clinical, legal and privacy review.
- [ ] Every item in [open gaps](../verification/OPEN_GAPS.md) closed.

## Keeping this file current

Update it in the same pull request as each slice: tick the line, change the status word and correct the numbers. Count again from the registers and `php artisan route:list`; do not guess.
