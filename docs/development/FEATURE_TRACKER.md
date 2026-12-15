# Feature tracker

This is the task list for the full product v1.0: what is built, what is left and what comes next. Follow the [feature workflow](FEATURE_WORKFLOW.md) to build each item.

The numbers were counted on 2026-12-16 from the page registers, the [operation registry](../api/registry/business-operations.json), `php artisan route:list` and the source files. They show what exists. They do not prove that a feature works, because no full browser test has been run.

## Status words

| Word        | Meaning                                                                                         |
| ----------- | ----------------------------------------------------------------------------------------------- |
| Done        | Every line of the [done checklist](FEATURE_WORKFLOW.md#done-checklist) is true                  |
| Built       | Backend routes are served and the pages call them; the full flow is not tested in a browser yet |
| API only    | Backend routes are served, but no page uses them yet                                            |
| Partly      | Some of the needed routes or pages exist                                                        |
| Not started | No route is served and no page is connected; planned files may exist                            |

Nothing is marked Done yet.

## Summary

| Area                                | Now | Full v1.0 | Left |
| ----------------------------------- | --- | --------- | ---- |
| Business API operations served      | 200 | 765       | 565  |
| Modules with every operation served | 37  | 215       | 178  |
| Page files that exist               | 191 | 465       | 274  |
| Pages connected to real data        | 34  | 465       | 431  |
| AI service operations enabled       | 0   | 18        | 18   |

Some pages are static or only link to others, so not all 465 need real data. `Platform/Participation` and `Platform/Security` have no active operation of their own.

### Pages by app

| App      | Planned | Not created | Empty | Links or redirect | Screen only | Connected |
| -------- | ------- | ----------- | ----- | ----------------- | ----------- | --------- |
| Web      | 30      | 7           | 23    | 0                 | 0           | 0         |
| Account  | 39      | 19          | 0     | 1                 | 0           | 19        |
| Portal   | 94      | 41          | 47    | 5                 | 0           | 1         |
| Provider | 199     | 139         | 3     | 5                 | 51          | 1         |
| Admin    | 103     | 68          | 20    | 2                 | 0           | 13        |

"Screen only" means the page shows an interface but does not call the API.

## Next tasks

Do these in order. Tick a line only when it meets the done checklist.

### 0. Before the first feature

- [ ] Fix the failing CI checks: the unused import in the provider integrations page, the nine provider pages that are client components, the inventory test and the extension SDK test.
- [ ] Run the checks not run recently: full build, Laravel suite and AI service tests.
- [ ] Test the built account and admin features in a browser, then mark them Done.

### 1. Patient profile (API only)

- [ ] A patient views their own profile.
- [ ] A patient edits their own profile.
- [ ] A patient sees the health overview.

### 2. Records, diagnoses, allergies and lab results (API only)

- [ ] A patient views their records.
- [ ] A patient views diagnoses and allergies.
- [ ] A patient views lab results.
- [ ] A clinician adds and corrects entries, with consent checked.

### 3. Timeline and health passport (API only)

- [ ] A patient views their timeline.
- [ ] A patient views their health passport.

### 4. Consent and sharing (API only)

- [ ] A patient sees who has access.
- [ ] A patient grants and revokes consent.
- [ ] A patient creates and revokes a share link, and a visitor opens it.

### 5. Family access (Not started)

- [ ] Decide how the two family modules divide the work, and who may act for whom.
- [ ] A patient adds a family member.
- [ ] A patient revokes family access.

### 6. Appointments (Not started)

- [ ] A provider sets availability.
- [ ] A patient books an appointment.
- [ ] A patient or provider confirms, cancels or reschedules.

### 7. Consultation and prescriptions (Partly: encounters are served)

- [ ] A provider starts and completes a consultation.
- [ ] A provider writes a prescription.
- [ ] A patient views consultations and prescriptions.

### 8. Notifications (Not started)

- [ ] A user sees and reads notifications.
- [ ] A user changes notification settings.

### 9. AI extraction (Not started, and AI stays off)

- [ ] A patient uploads and views a private document.
- [ ] Extract text from a document, with human review.
- [ ] Verify the model and workflow before enabling AI.

## Built features

These have served routes and connected pages. Each still needs a full browser test.

| Feature                                                    | App     |
| ---------------------------------------------------------- | ------- |
| Register, login, verify email, reset and change password   | Account |
| Sessions                                                   | Account |
| Profile and identity                                       | Account |
| Onboarding for patients, professionals and organizations   | Account |
| Memberships, organizations, participation and verification | Account |
| Users, roles, permissions and audit logs                   | Admin   |
| Organization and professional verification                 | Admin   |

## After feature 9

This order follows the [delivery roadmap](DEVELOPMENT_ROADMAP.md) and is a proposal. Split each line into features and slices before starting it.

- [ ] Public website: home, help, legal pages, search, professionals, services, tests and packages. Several search and catalogue routes are already served.
- [ ] Provider workspace: connect the existing screens to the API, starting with patients and clinical records.
- [ ] Remaining account security: authenticator, backup codes, devices and recovery.
- [ ] Remaining clinical, diagnostic, medication and care modules.
- [ ] Hospital operations: beds, admissions, wards and staff.
- [ ] Connect: partner systems and data exchange screens.
- [ ] Intelligence: the remaining AI features, one at a time.
- [ ] Finance, then supply chain.
- [ ] Medical response, only with verified dispatch partners.
- [ ] Governance, analytics, content and shared services.

## All modules

Numbers are served operations out of active operations. "Code started" means the module has real code but none of its routes is served.

| Domain               | Served | API served                                                                                                                       | Code started             | Not started                                                                                                                                                                                                                                                                                                                                                        |
| -------------------- | ------ | -------------------------------------------------------------------------------------------------------------------------------- | ------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Platform             | 80/93  | Identity, Authentication, Authorization, Organizations, Memberships, Invitations (4/5), Workspaces, Verification, Audit          | -                        | AccessManagement, Locations, Configuration, MasterData                                                                                                                                                                                                                                                                                                             |
| HealthcareNetwork    | 33/59  | Patients, PatientConnections, Professionals, ProfessionalCredentials, HealthcareOrganizations, HealthcareFacilities, Specialties | -                        | PatientRelationships, ProfessionalPractice, ProfessionalScopes, Professions, Providers, OrganizationTypes, HealthcareDirectory                                                                                                                                                                                                                                     |
| PersonalHealth       | 5/15   | HealthProfiles, HealthTimeline, HealthGraph, HealthPassport                                                                      | -                        | HealthMonitoring, PreventiveHealth, MaternalHealth, FamilyHealth                                                                                                                                                                                                                                                                                                   |
| Clinical             | 25/49  | PatientRecords, Encounters, ClinicalNotes, Diagnoses, Allergies, Observations                                                    | -                        | Conditions, Procedures, Immunizations, CarePlans, Referrals, ClinicalDocuments, ClinicalDecisionSupport                                                                                                                                                                                                                                                            |
| CareDelivery         | 0/59   | -                                                                                                                                | Appointments, Scheduling | Consultations, Telehealth, CareCoordination, CarePrograms, CareEnrollment, CareEpisodes, Caregivers, CareVisits, CareTasks, HomeCare, Rehabilitation, MedicationSupport, PatientEngagement, FollowUps, CareEscalations, CareTransitions                                                                                                                            |
| Diagnostics          | 8/29   | TestCatalog, DiagnosticResults                                                                                                   | DiagnosticOrders         | Laboratory, Imaging, SpecimenManagement, DiagnosticProcessing, DiagnosticReports, DiagnosticQuality                                                                                                                                                                                                                                                                |
| MedicationManagement | 0/24   | -                                                                                                                                | Prescriptions            | MedicationCatalog, MedicationDispensing, MedicationAdministration, MedicationReconciliation, MedicationSafety, Refills                                                                                                                                                                                                                                             |
| HealthcareOperations | 0/56   | -                                                                                                                                | -                        | InstitutionalManagement, DepartmentManagement, OutpatientManagement, InpatientManagement, AdmissionManagement, DischargeManagement, TransferManagement, QueueManagement, BedManagement, WardManagement, NursingManagement, EmergencyManagement, CriticalCare, OperatingRoomManagement, BloodServices, WorkforceManagement, FacilityManagement, EquipmentManagement |
| MedicalResponse      | 0/41   | -                                                                                                                                | -                        | ResponseRequests, Dispatch, ActiveResponses, ResponseAssignments, ResponseIncidents, PrehospitalCare, MedicalTransfers, MedicalTransportation, MedicalHandovers, Responders, FleetManagement, Coverage, Readiness                                                                                                                                                  |
| HealthcareAccess     | 21/53  | ServiceCatalog, HealthcarePackages, Discovery                                                                                    | -                        | Listings, Offerings, Availability, Bookings, Reservations, Orders, Fulfillment, Promotions, Reviews                                                                                                                                                                                                                                                                |
| Finance              | 0/62   | -                                                                                                                                | -                        | ServicePricing, Estimates, Charges, Billing, Invoicing, Payments, Refunds, Insurance, Coverage, Claims, Reimbursements, Receivables, Payables, Compensation, Commissions, Settlements, Accounting, Ledgers, FinancialReconciliation, FinancialReporting                                                                                                            |
| SupplyChain          | 0/42   | -                                                                                                                                | -                        | ProductCatalog, Inventory, Batches, Warehouses, Suppliers, Procurement, Requisitions, PurchaseOrders, Receiving, StockTransfers, Distribution, Returns, Recalls                                                                                                                                                                                                    |
| Interoperability     | 18/31  | ExternalSystems, ConnectionManagement, DataExchange, DataTransformation, Synchronization                                         | -                        | IntegrationGateway, ExternalOrganizations, PatientMatching, Reconciliation                                                                                                                                                                                                                                                                                         |
| Intelligence         | 0/27   | -                                                                                                                                | Assistance               | Conversations, AssistedTasks, AssistedWorkflows, KnowledgeAccess, AISettings, AIUsage, AIFeedback, AIReview                                                                                                                                                                                                                                                        |
| Privacy              | 10/24  | ConsentManagement, RecordSharing                                                                                                 | -                        | AccessGrants, PrivacyPreferences, DataSubjectRequests, DataRetention                                                                                                                                                                                                                                                                                               |
| Governance           | 0/32   | -                                                                                                                                | -                        | Policies, Compliance, Assurance, QualityManagement, RiskManagement, ClinicalSafety, IncidentManagement, AIGovernance, Complaints, Disputes                                                                                                                                                                                                                         |
| Analytics            | 0/13   | -                                                                                                                                | Dashboards               | BusinessAnalytics, ClinicalAnalytics, OperationalAnalytics, PopulationHealth, Reporting                                                                                                                                                                                                                                                                            |
| ContentManagement    | 0/30   | -                                                                                                                                | -                        | Pages, Articles, Announcements, Banners, FeaturedContent, Media, SEO                                                                                                                                                                                                                                                                                               |
| SharedServices       | 0/26   | -                                                                                                                                | DocumentManagement       | Communication, Notifications, Messaging, Search, Workflow, Webhooks, Support                                                                                                                                                                                                                                                                                       |

Full operation lists are in the [route registry](../api/ROUTE_REGISTRY.md). Full page lists are in `docs/applications/<app>/pages.json`.

## Before release

- [ ] Hosted setup checked: Neon roles and migrations, private R2 storage, Render and Vercel.
- [ ] Security tests against the direct backend address, and browser tests for every app.
- [ ] Backup and restore tested.
- [ ] Qualified clinical, legal and privacy review.
- [ ] Every item in [open gaps](../verification/OPEN_GAPS.md) closed.

## Keeping this file current

Update it in the same pull request as each slice: tick the line, change the status word and correct the numbers. Count again from the registers and `php artisan route:list`; do not guess.
