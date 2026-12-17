# Product implementation and release status

## Communication and clinical safety APIs, 17 December 2026

Four modules are served with typed client calls: communication preferences, messaging, support with contact messages, and clinical safety (26 operations). With them every wave 2 module that has a contract is served. The rules are in the [contracts](../api/API_CONTRACTS.md#communication-messages-and-support). Administrators get the new capability `support.manage`.

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called every new route as allowed and refused users on SQLite and on a disposable PostgreSQL 17 database. The migration was applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, pages, a browser check, the restricted database role, and email or SMS. The limit on public contact messages counts by network address; whether the hosted rewrite gives each visitor their own address was not checked, so visitors could share one limit. Nobody is notified of a support answer, and nothing deletes old contact messages.

## Personal health APIs, 17 December 2026

Three modules of `PersonalHealth` are served with typed client calls: monitoring at home, preventive care and pregnancy care (18 operations). The rules are in the [contracts](../api/API_CONTRACTS.md#personal-health).

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called every new route as allowed and refused users on SQLite and on a disposable PostgreSQL 17 database. The migration was applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, pages, a browser check, the restricted database role, and review by a doctor. Nobody is alerted about a dangerous reading or reminded of a due date, and a wrong reading cannot be removed.

## Stock APIs, 17 December 2026

Four modules of `SupplyChain` are served with typed client calls: products, warehouses, batches and inventory with stock counts (21 operations). Dispensing can now take medicine from a batch, and puts it back when the entry was wrong. The rules are in the [contracts](../api/API_CONTRACTS.md#stock).

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called every new route as allowed and refused users on SQLite and on a disposable PostgreSQL 16 database. The migration was applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, two people taking the last item at the same moment, pages, a browser check, the restricted database role, and review by a pharmacist. Nobody is warned about low or expiring stock. Suppliers, purchasing, transfers, distribution, returns and recalls (wave 3) are not built, so nothing can recall a batch yet.

## Diagnostic work APIs, 17 December 2026

Six modules of `Diagnostics` are served with typed client calls: samples, laboratory work, imaging, processing events, quality reviews and finished reports (28 operations). Orders can now name tests from the catalogue and another workspace to perform them; the old short form still works. The rules are in the [contracts](../api/API_CONTRACTS.md#diagnostic-work).

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called every new route as allowed and refused users on SQLite and on a disposable PostgreSQL 16 database. The migration was applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, pages, a browser check, the restricted database role, and review of the steps by a pathologist. An order has one report for all its tests. Images are not stored. Nobody is alerted to a critical result, because `result_acknowledgements` is only designed and its limits need clinical approval. `POST .../diagnostic-reports` stays unbuilt on purpose.

## Medicine APIs, 17 December 2026

Six modules of `MedicationManagement` and `MedicationSupport` of `CareDelivery` are served: 22 registered operations and 16 new ones (SL-API-822 to 837) that change a status or correct a review. Prescriptions can now have structured lines; the old short form still works. The rules are in the [contracts](../api/API_CONTRACTS.md#medicines).

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called every new route as allowed and refused users on SQLite and on a disposable PostgreSQL 16 database. The migration was applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, pages, a browser check, the restricted database role, and review of the rules by a doctor and a pharmacist. The medicine list is empty until someone adds entries; there is no import. Dispensing can take the medicine from [stock](../api/API_CONTRACTS.md#stock). There is no automatic check for allergies or interactions.

## Care delivery APIs, 17 December 2026

Fourteen modules of `CareDelivery` are served: 42 registered operations and 33 new ones (SL-API-789 to 821) that change a status or assign a caregiver. Their rules are in the [contracts](../api/API_CONTRACTS.md#care-delivery). The portal consultation list now gets real data.

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called every new route as allowed and refused users on SQLite and on a disposable PostgreSQL 16 database. The migration was applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, other pages, a browser check, the restricted database role, and clinical review of the status steps. Notifications are not sent for care records. Four operations wait: `Telehealth` (3) needs a video provider, and the schedule `slots` route (1) needs the new schedule tables. A family member cannot be named as a caregiver until family access is decided ([#42](https://github.com/sihab-hasan/swastholink/issues/42)).

## Clinical care APIs, 16 December 2026

Conditions, procedures, immunizations, care plans and referrals are served: 18 registered operations and 9 new ones (SL-API-780 to 788) that change a status or correct a care plan. Their rules are in the [contracts](../api/API_CONTRACTS.md#clinical-care).

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called the routes as allowed and refused users on SQLite and on a disposable PostgreSQL 16 database. The migration was applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, pages, a browser check, the restricted database role, and clinical review of the status steps and code systems. `ClinicalDocuments` waits for the document tables ([#53](https://github.com/sihab-hasan/swastholink/issues/53)). `ClinicalDecisionSupport` waits for the AI request table and a source of recommendations.

## Platform, network and privacy setup APIs, 16 December 2026

49 operations in 14 modules and the invitation detail are served with typed client calls: access reviews, master data, workspace settings, locations, professions, organization types, professional scopes and practice, provider profiles, the healthcare directory, access grants, privacy preferences, data requests and retention rules. Their rules are in the [contracts](../api/API_CONTRACTS.md#platform-network-and-privacy-setup).

**No tests were added to the repository for these operations; the owner set them aside.** A temporary script, not kept, called the routes as allowed and refused users (4 scenarios, 151 assertions) on SQLite and on a disposable PostgreSQL 16 database. The three migrations were applied, rolled back and applied again there. No shared or hosted database was changed.

Not built or not checked: lasting tests, pages, a browser check, the restricted database role and review. Family access (059 to 062) waits for the decision in [#42](https://github.com/sihab-hasan/swastholink/issues/42). `legal_holds`, `feature_flags` and `maintenance_windows` have no registered operation and no table. Apply the migrations and runtime grants before the new API code.

## Private documents and synthetic OCR, 16 December 2026

After approval, the patient document page can locate literal text in the reviewed version, including corrections. Search stays in browser memory, counts matching lines and highlights one line at a time. No query goes to a provider or server. Pending and rejected suggestions have no search controls. Portal verification passed 82 tests with one todo, lint and type checking. Remove the ReviewedText component usage to roll back the display change. No API or migration changes are required.

The local mounted Web, Portal, Laravel and FastAPI stack passed the upload, quarantine, document list, archive and patient correction browser flows at a 375-pixel viewport. The original review image was seeded as clean in an isolated SQLite database. A separate Laravel run with signed ClamAV 1.5.5 and current signatures marked a benign synthetic image clean. The actual local OCR engine produced the draft and the reviewed correction persisted across a reload. A direct-origin upload without a CSRF token was refused. Laravel verified cross-patient download and review denial, private download headers, archived-file retention and the absence of clinical writes.

Laravel passed 856 tests with 41 skips. FastAPI passed 62 tests. Workspace lint, type checking, unit tests, five builds and 43 Node integration tests passed. The offline benchmark passed seven synthetic OCR fixtures. The ClamAV run exercised a benign image. Mocked verdicts covered failed and refused scans. PostgreSQL CI, hosted release verification, and independent pull request review remain. AI stays disabled in deployed environments.

Rollback of the synthetic OCR adapter uses `AI_ENABLED=false` in Laravel and `AI_MODE=disabled` in FastAPI. Any migration rollback that drops these tables requires an owner review of retained documents and reviews before execution.

## Account and admin browser check, 16 December 2026

A scripted Chromium run on the local stack (PostgreSQL, Mailpit, synthetic accounts) passed 26 of 26 checks:

| Area    | Passed                                                                                                                                                                                                                                                                                |
| ------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Account | Register; verify email; enrol as patient, professional and organization; overview, identity, participation, organizations and verification pages; change name; change login email; invite a member and accept; list sessions and sign out the others; change password; reset password |
| Admin   | List users; suspend and restore an account; grant and revoke a platform role; roles and permissions pages; audit log; reject a professional; approve an organization; organization list and details; verification lists                                                               |
| Refused | Enrolment before the email is verified; a wrong password; a signed-out visitor in both apps; an ordinary member inviting others (403); an ordinary user opening admin pages or calling the admin API (403)                                                                            |

Not covered: phone width, the `platform_reviewer` and `audit_reader` roles, closing duplicate accounts, and suspending an organization or workspace. `pnpm test:browser` passes (2 of 2) since the provider development server was restarted and its portal step was corrected to expect enrolment for a user without a patient profile.

## Provider browser check, 16 December 2026

A scripted Chromium run on the local stack (PostgreSQL, synthetic accounts, a production build of the provider app) passed all 27 checks, after one fix:

| Area                          | Passed                                                                                                                                     |
| ----------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------ |
| Appointments                  | Add, close and reopen a time; book; confirm; reschedule; cancel, which frees the time; a clear message when the time is taken              |
| Clinical                      | Add and correct an encounter, note, diagnosis, allergy and observation; complete an encounter; link a note and a diagnosis to an encounter |
| Prescriptions and diagnostics | Add, correct and cancel a prescription; place and cancel an order; record its result and open the report; correct a result to final        |
| Refused                       | No consent, revoked consent and another workspace, for reading and writing; a patient account; a signed-out visitor                        |
| Display                       | The patient pages show the entries; the dashboard, schedule, reports and analytics pages open; six pages fit phone width                   |

The first run found two problems, both now resolved. The first fix has a test that failed before it:

- A correction could not clear an optional value, such as a wrong allergy reaction, because the form left out empty fields. It now sends the removed reaction, encounter or conclusion as empty, and the history keeps the old value.
- The Preview notice, which says that nothing is saved, was shown on connected screens too. The owner then decided to remove the notice from the provider app, so unconnected screens no longer carry a warning.

Double booking was tested with four separate Laravel processes on PostgreSQL, while a held lock made the requests wait together. In five of five rounds exactly one booking succeeded and the others got 409: three rounds with four requests for one time, and two rounds with two doctors booking one patient at the same time. A request that waits longer than the one second `lock_timeout` also gets 409.

Not covered: receptionist and other member roles, and paging of long lists.

## Diagnoses and allergies view, 16 December 2026

`/portal/health/diagnoses` and `/portal/health/allergies` list the signed-in patient's own entries with paging from `GET /api/v1/diagnoses` and `GET /api/v1/allergies`, with clinical status, date and source. Corrected entries and entries made in error are marked, and an entry made in error never shows as active. An empty list says that none have been recorded, not that the patient has none. Both pages first failed for every patient, because the response check expected `per_page` where the API sends `perPage`; the portal tests now run that check on the real response shape. Laravel tests cover the patient, another patient and a signed-out visitor. A local browser check with synthetic data covered both lists, paging, an empty list, a signed-out visitor and phone width. Pull request review remains.

## Health records view, 16 December 2026

`/portal/health/records` lists the signed-in patient's own records newest first with paging and a `recordKind` filter from `GET /api/v1/patient-records`, and `/portal/health/records/[recordId]` shows one record's event/recorded dates, source, status and correction history (`amendments`) from `GET /api/v1/patient-records/{id}`. The patient ID is resolved via `getOwnPatientId()` from `GET /api/v1/identity/participations`, never from the URL; Laravel decides access, and the portal detail view also treats mismatched `patientId` or 404 as `"Record not found"`. Corrected (`amended`) and `entered_in_error` records are clearly marked on both the list and detail pages.

Laravel tests (`PatientRecordViewTest`) cover the patient's own list/filter/paging, detail view with amendments, another patient refused (empty list / 404) and a signed-out visitor (401). Portal unit and component tests cover display formatting, normal/filtered/paginated lists, empty and error states, missing patient profile, corrected and entered-in-error markings, 404/cross-patient not-found states and unexpected errors. Lint, typecheck, contracts, native tests, full Laravel suite (`867` tests: `824` passed, `43` pre-existing skipped), workspace build and a local browser check with synthetic PostgreSQL records (including sign-in redirect, filtering, pagination, keyboard navigation, reload persistence, cross-patient refusal and 375px phone viewport layout) passed. Adding, correcting or sharing records and file downloads remain separate work; pull request review remains.

## Patient lab results view, 16 December 2026

`/portal/health/lab-reports` lists the signed-in patient's own lab reports with paging from `GET /api/v1/diagnostic-results`, and `/portal/health/lab-reports/[reportId]` shows one report's title, conclusion, status, date and measured values from `GET /api/v1/diagnostic-results/{id}`. The patient ID comes from `GET /api/v1/identity/participations`, never from the URL; Laravel decides access. Both preliminary and final reports are shown and clearly marked. The owner decided on 16 December 2026 that patients may see preliminary reports, with the warning that they are not final and may change. Corrected reports and reports entered in error are marked, and one entered in error never shows as final. A missing report, or one that belongs to another patient, shows "Lab report not found". Dates use Bangladesh time, as on the records pages. Also, the detail page says when fewer measured values are returned than the report lists. Laravel tests cover the patient, another patient and a signed-out visitor, preliminary and final reports, paging and invalid input. Portal tests cover normal, empty, error and fewer-values states. Lint, typecheck, contracts, native tests, production build, the full Laravel suite and the portal tests ran locally. A local browser check with synthetic data covered all of these states, phone width and opening a report with the keyboard. Pull request review remains.

## Patient profile view, 16 December 2026

`/portal/settings/profile` shows the signed-in patient's own name, date of birth and gender from `GET /api/v1/patients/{id}`. The patient ID comes from `GET /api/v1/identity/participations`, never from the URL. Laravel tests cover the owner, another patient and a signed-out visitor. A local browser check with synthetic accounts on PostgreSQL covered full and missing details, an account without a patient profile, phone width and a failed patient request.

After signing in, a visitor returns to the portal page they opened. `apps/portal/src/proxy.ts` passes the address, without its query string, to the shared layout and makes no access decision. The routing test allows this file in the portal only. Editing the profile and the health overview are not built.

## Provider workspace candidate, 16 December 2026

The provider dashboard, directory and connections, appointments and availability, clinical entries, prescriptions, diagnostic orders and results, and organization screens use the Laravel session API. See the [provider operation contracts](../api/API_CONTRACTS.md#provider-workspace-operations). These changes preserve patient self-registration and use synthetic records only. The dashboard and lists count records visible in the active workspace. Scheduling and orders are specific to the signed-in professional.

Local checks use the Laravel in-memory SQLite suite, provider component tests with simulated responses through the browser client, API client tests, static analysis and a Next.js build. The browser workflows and concurrent booking were checked later, as recorded above. Restricted-role grants, live rewrites and direct-origin release checks remain unverified. Prescription signing, clinical verification and critical-result notifications remain separate work.

The confirmed isolated synthetic Neon project received `2026_12_16_000001_create_provider_care_tables.php` in batch 2 via a direct connection with verified TLS. A fresh connection confirmed 22 applied migrations, none pending, four new tables and 11 foreign keys. The Laravel role passed the runtime check. Catalog checks confirmed no AI table privileges on the four tables. This evidence covers the database only.

The SQLite run passed 813 tests and skipped 43. Of these, 41 are explicitly skipped placeholders. The independent-connection idempotency test and the consent history trigger test require PostgreSQL. Both passed in a separate disposable local PostgreSQL run with seven related tests (nine passes, 160 assertions). The concurrent appointment booking placeholder remains unimplemented.

Follow the [deployment guide](../development/DEPLOYMENT_GUIDE.md) for other environments. For rollback, restore the previous client and API together. If writes occurred, restore a consistent pre-change database snapshot including clinical records and audit history. Only reverse the isolated migration on an unused database after confirming that no records depend on the new tables.

## Earlier product inventory

**Unverified full product.** Source code, running deployment, real database, and external provider credentials were not supplied. The documentation establishes target scope, not a working clinical product. The following earlier evidence is preserved for engineering reconciliation, not treated as full-product coverage.

# SwasthoLink — Implementation Status

**Current delivery: full product v1.0 in development, native hosting only, not a verified release.**

| Area          | Current evidence                                                                                                                                       | Remaining gates                                                                  |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------- |
| Repository    | All 465 registered page files exist, 362 of them with only a heading; inventory tests pass                                                             | Full frontend builds and functional E2E                                          |
| Routing       | Fixed native base paths, canonical URL resolver, Web rewrites                                                                                          | Full builds, mounted assets/redirects and hosted routing                         |
| Auth          | Native Laravel web guard, CSRF and SSR cookie narrowing; explicit hosted cookie flags and CORS; opt-in trusted proxies                                 | Full Laravel and browser tests, direct-origin verification                       |
| PostgreSQL    | Neon external connection/CA guidance; `neondb` and `swastholink_api` hosted defaults; bootstrap, guarded grants and read-only SQL check prepared       | Real Neon roles, migrations and TLS                                              |
| R2            | Private S3 transport; create-only writes, private cache metadata, MD5/SHA-256 verification, replay compatibility; 19 standalone contract checks passed | Live synthetic R2 transport check, Laravel storage/retention/authorization tests |
| AI            | pgvector scoped adapter and SQL, 9 mock tests pass                                                                                                     | Locked driver, real SQL, document authorization, OCR/embeddings/model/RAG        |
| Cleanup       | Native-only archive; obsolete deployment/orchestration and shared origin credentials removed                                                           | Verify direct-origin security and complete browser integration before release    |
| Documentation | README and documentation index aligned to full product v1.0                                                                                            | Keep reconciled with actual future release                                       |

The actual Laravel migrations and registered routes are a subset of the proposed business inventory; multiple document, healthcare and AI modules are scaffolds. Do not equate 465 page files with 465 working routes or 62 proposed tables with physical tables. Use only synthetic data. See [verification evidence](SOURCE_EVIDENCE.md) for the recorded results.

## Native CI and database configuration

The candidate includes the final GitHub CI workflow and restricted Laravel and AI database role scripts. No developer database access integration is required. Database provisioning, GitHub workflow execution, AI runtime wiring, direct-origin application-security verification and live cloud checks remain unverified or incomplete. See [verification evidence](SOURCE_EVIDENCE.md).
