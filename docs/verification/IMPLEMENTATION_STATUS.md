# Product implementation and release status

## Registers and frontend structure repaired, 20 December 2026

The provider/admin action wave added pages, PHP files and feature code without updating the inventories the native tests pin, and it broke the feature-structure rules. `pnpm test:native`, `frontend-structure` and three app suites failed behind it; the workspace build itself passed.

- **Inventories.** Six Laravel `module-plan.json` file lists were synced with disk (Scheduling, ContentManagement Articles and Pages, Diagnostics TestCatalog, HealthcareAccess Discovery and Listings). Module drift is now 0 of 215 and no `publicApiStatus` changed. The four unregistered pages are registered (`SL-PG-PROVIDER-200`, `SL-PG-ADMIN-105` to `107`), the three Admin route patterns were added and the Admin route pin moved to 107. The page pin is 473: web 30, account 39, portal 97, provider 200, admin 107.
- **Route registry.** Five missing page rows were inserted and the job-opening read/update paths corrected to `{id}`, the parameter `routes/modules/content-management.php` actually declares. Section 2 now holds 473 rows, matching its headings; the 19 domain operation headings still match the 1159 active registry operations.
- **Structure.** The provider server component and its `server-only` data function moved into `features/clinical-workspace/`, so the three clinical server pages import a feature barrel rather than a deep path and the client-side `clinical-records` barrel no longer carries server code. Plan and package actions became hooks (`usePlanCommands`, `usePackageCommands`); Admin gained hook/type/api splits for professional status, catalog details, listing moderation, the SHR connector, organization lifecycle and webhook deliveries; the Portal access log was split the same way. Raw checkbox and button markup was replaced with `@swastholink/ui` controls, and `catalog-details.ts` now resolves its client inside the call instead of at import time.
- **Tests corrected against served behavior, not weakened.** Provider availability plan asserts the hours row now that the same rule also appears in the stop-hours picker; the encounter chart got a prescriptions list fixture for the panel inside it; the Admin menu filter expects the reviewer's new Listing review entry; the webhook delivery test provides a React Query client; the two Portal appointment suites mock `nextjs-toploader/app`, the router those components use; the web directory-filter test now asserts the sort and availability values `DiscoveryRequest` and the contracts accept (`soonest`, `nearest`, `available=today|week`, `lat`/`lng`).
- **Docs.** README counts (473 pages, 333 tables, 1553 page and business API routes), FEATURE_TRACKER planned/connected columns, the OPEN_GAPS registry gap (22 action-wave routes still absent from `business-operations.json`, an owner decision because registering them moves the pinned count), the build-order boundary note and build-log slice 33.
- **Checks run.** Full workspace `pnpm test`: **15/15 tasks** (native integration plus every package and app suite; portal 44 test files passed, admin 16 passed + 35 todo, account 16, provider 13, web 15). `pnpm test:native` 31/31 passed; `pnpm lint` 10/10 tasks; `pnpm typecheck` 10/10 tasks; `pnpm build` 5/5 apps (only the Windows long-path link-name warning on the Admin standalone output).
- **Not run.** Browser journeys, PostgreSQL-backed PHPUnit (this host lacks `pdo_pgsql` and GD), and hosted Neon/R2/Render/Vercel checks. No Git writes: the concurrent worker's staged files were left untouched.

## Account two-step verification pages connected, 20 December 2026

Laravel and the api-client already served authenticator-app MFA, recovery codes and the 202 sign-in challenge; the Account pages for them were still showing `NotYetAvailable`.

- **Contracts and api-client.** `parseLoginResponse` accepts either the session or the `mfa_required` challenge (`MfaChallenge`). `platform.auth.login` now returns `AccountSessionResponse | MfaChallenge` and clears the CSRF token only once a session exists. `verifyMfa` was already present.
- **Account.** The login form sends a challenge to `/mfa`, keeping `returnTo` and the URL fragment. The new `MfaChallengeForm` verifies an authenticator or backup code and finishes the sign-in with the same destination rules as sign-in. New screens replace the placeholders: `/security/mfa` (status overview), `/security/authenticator` (start setup with key and `otpauth` link, confirm, show recovery codes once, turn off; a 403 asks to confirm the current password again), `/security/backup-codes` (remaining count, regenerate codes) and `/security/recovery` (email reset plus backup-code state). `/verify-otp` and `/verify-phone` still show `NotYetAvailable`: Laravel serves no phone-verification or sign-in one-time-code route, and SMS needs a provider decision.
- **Tests.** `apps/account/tests/components/login-form.test.tsx` adds the challenge redirect; new `mfa-settings.test.tsx` covers challenge success and a wrong code, enrolment with recovery codes and disable, overview, backup-code regeneration, recovery links and the disabled state. New `packages/api-client/tests/auth-mfa.test.ts` covers the 202 challenge, completion with `verifyMfa` and a malformed challenge.
- **Checks run.** Contracts typecheck and 7 tests passed; api-client typecheck and 53 tests passed; the full Account suite passed (typecheck, 16 test files, 55 tests); ESLint on the changed Account, api-client and contracts files passed with no warnings. `pnpm build` (5/5 apps) and workspace `pnpm typecheck` (10/10 tasks) were rerun after this slice and passed.
- **Not run.** Browser check of the MFA journey (enrol, sign out, sign in with code and backup code, disable), and PostgreSQL-backed Laravel tests (this slice changed no PHP).

## Full workspace build and AI suite, 20 December 2026

- `pnpm build` (Turbo, all five Next.js apps): 5/5 tasks successful in about 64 seconds. The only warning was a Windows long-path link-name warning while assembling the Admin standalone output; no build failed.
- `python -m pytest services/ai/tests -q`: 150 passed, 7 subtests passed. AI still stays disabled outside local synthetic mode.
- Full `pnpm lint` was not rerun workspace-wide; ESLint passed on the changed Portal, Contracts and api-client files. Full `pnpm typecheck`: Portal, Contracts and api-client passed; the build covered all apps.

## Scheduling conflicts, diagnostic reporting and booking record sharing, 20 December 2026

The three open policy questions were answered by the owner's instruction to complete them with the recommended defaults.

- **Scheduling.** A slot's capacity remains a session (several patients per slot). A booking or move onto a slot now answers 409 when a live appointment (`pending`, `requested`, `confirmed`, `checked_in`) of the same professional on another slot overlaps its window or a one-off time falls inside it. The claim locks the slot row and the professional row, so concurrent claims on overlapping slots of one professional serialise. A reschedule ignores the appointment being moved, so moving to an overlapping time of the same professional works. `SlotBookingService.php` (`claim`, `professionalIsBusy`, `moveToSlot`).
- **Diagnostics.** Only a `final` report answers an order and sets it to `reported` with `resultId`. A `preliminary` report with `orderId` is recorded while the order stays `ordered`, after checking the current version and that the order is still `ordered` (409 otherwise). `DiagnosticResultController.php`.
- **Booking record sharing.** A live treatment consent for the booking workspace is reused only when it already reads every record kind with no record-specific limits through at least the intended end (90 days after the visit, at most one year). A narrower live consent is left unchanged and cannot be duplicated; the booking response reports `recordSharing` (`not_requested`, `granted`, `already_shared`, `existing_limited`) and the Portal shows a truthful sentence for each, never claiming full access the clinic does not have. Contracts add `RecordSharing`, `SlotBooking.recordSharing` and `BookSlotRequest`; the api-client's `slots.book` now uses `BookSlotRequest`.
- **Tests.** `SlotBookingTest` adds overlapping-plan refusal, non-overlapping neighbour allowed, capacity session (two patients, third refused), reschedule across overlapping plans, full-share reuse, narrower-share left unchanged and `recordSharing` assertions. `ProviderCareTest` adds preliminary-then-final order reporting and refusal on a cancelled order. `apps/portal/tests/components/book-appointment-button.test.tsx` adds the full-share and narrower-consent messages.
- **One-off times.** `ScheduleService` applies the same professional-overlap check at a one-off instant: `POST /api/v1/schedules` refuses a time inside a live slot appointment (or at the same moment as another live one-off appointment), and `ScheduleService::reserve` (used by `POST /api/v1/appointments` and the provider's one-off reschedule) refuses when the professional already has a live appointment covering that moment. Reservation ignores the appointment being moved. `AppointmentBookingTest` covers both directions.
- **Checks run.** `php vendor/bin/pint --dirty --format agent` passed. Focused `php vendor/bin/phpunit tests/Feature/Scheduling/SlotBookingTest.php tests/Feature/Provider/ProviderCareTest.php tests/Feature/Diagnostics/DiagnosticResultTest.php --colors=never`: 33 tests, 649 assertions passed. Full `php vendor/bin/phpunit --colors=never` (SQLite `:memory:`): 3,034 tests, 2,954 passed, 40 skipped, 2 failures — both the known `PatientPhotoTest` GD-extension failures on this host (no `imagejpeg()`), not code regressions. After the one-off change, the focused `SlotBookingTest|AppointmentBookingTest|AppointmentLifecycleTest|ProviderCareTest` run: 33 tests, 678 assertions passed and Pint passed; the full suite was not rerun after that last small change.
- Portal booking-button test: 4 passed; Portal typecheck and ESLint on the changed files passed. Contracts typecheck + 7 tests passed; api-client typecheck + 51 tests passed. `pnpm test` (all workspace apps/packages): 15/15 tasks passed; Portal 279 passed + 1 todo.
- **Docs.** `API_CONTRACTS.md` records the new booking response, conflict rule, sharing outcomes and preliminary/final order rule; `OPEN_GAPS.md` records the decisions and one remaining gap: `ScheduleService::reserve` for a one-off time does not yet run the professional-overlap check against booked slots.
- **Not run.** PostgreSQL-backed PHPUnit (host PHP lacks `pdo_pgsql`), browser checks, hosted checks.

## Patient-owned medication doses covered by Laravel tests, 20 December 2026

New `services/api/tests/Feature/CareDelivery/MedicationSupportTaskTest.php` covers the 19 December owner decision that a patient records their own doses (taken, skipped, missed) while anyone else needs the patient's care-plan consent.

- With consent revoked, the clinic and an unrelated professional see an empty list and get 404 on a dose; the patient still lists their tasks and records the outcome. The tests check the stored `status`, `confirmed_by`/`confirmed_at` and `clinical.care.write` audit.
- Transitions are checked: a second change on the same dose is refused (409), a stale `version` is refused (409), `miss` on a future dose is refused (409), while `skip` and `miss` succeed on due doses. A dose cannot be marked missed before its time.
- With consent active, the clinic can list the tasks and take a dose; after revocation it loses both.
- `php vendor/bin/pint --dirty` passed; `php vendor/bin/phpunit --filter MedicationSupportTaskTest tests/Feature/CareDelivery/MedicationSupportTaskTest.php` (run by file path, `--colors=never`): 2 tests, 68 assertions passed.

## Full Laravel suite and UI checks, 20 December 2026

- `php vendor/bin/phpunit --colors=never` (`services/api`, SQLite `:memory:`): 3,027 tests, 2,947 passed, 40 skipped, 2 failures. Both failures are `Tests\Feature\Patients\PatientPhotoTest` upload tests that receive 500 because the host PHP (php.new Windows build) has no GD extension: `Call to undefined function ...\imagejpeg()` at `NormalizePatientPhoto.php:39`. A focused rerun of that class shows all three tests cannot run here for the same reason, including `UploadedFile::fake()->image()` fixture generation. The API container has `gd` but no `vendor/bin/phpunit`. These are environment failures, not code failures; the photo path is unverified on this host.
- `pnpm --filter @swastholink/ui typecheck` passes and `pnpm --filter @swastholink/ui test` passes (4 files, 15 tests).
- `pnpm test` (native integration plus Turbo tests for every workspace package and app): all 15 tasks passed. Portal: 277 passed, 1 todo, 45 test files (1 skipped); Admin: 42 passed, 35 todo; the new Portal booking-button test is included.
- Not run: PostgreSQL-backed PHPUnit (host PHP lacks `pdo_pgsql`; CI runs PostgreSQL 16), browser checks, hosted checks.

## Fresh PostgreSQL schema check, 20 December 2026

A separate scratch database (`swastholink_arch_check_20261220`) was created on the local `pgvector/pgvector:pg17` container and migrated from empty through all migrations with the running API container (the host PHP has no `pdo_pgsql`; `phpunit.xml` stays on in-memory SQLite). The scratch database was dropped afterwards; the development database was not touched.

- Every migration ran to DONE, including the seven design waves, the alignment migration and `restore_missing_foreign_keys`.
- Result: 335 tables — all 327 tables in [data-dictionary.json](../database/data-dictionary.json) plus Laravel's 8 framework tables (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`, `password_reset_tokens`). No dictionary table is missing from the fresh schema.
- `information_schema.table_constraints`: 869 `FOREIGN KEY`, 2,695 `CHECK`, 204 `UNIQUE`, 335 `PRIMARY KEY`. `pg_indexes`: 1,172.
- Not covered: the upgrade path of an older database (historical foreign-key repair), column-by-column dictionary comparison, hosted Neon, and runtime behaviour on PostgreSQL. The Laravel suite still runs on SQLite.

## Booking outcome shows the real status, 20 December 2026

A patient booking an approval-based schedule was told "Your appointment is booked." even though Laravel records it as `requested` and the clinic still has to confirm it.

- **Laravel.** `POST /api/v1/slots/{id}/book` now answers 201 with `{ id, status }`; `status` is the new appointment's actual row state (`confirmed` for automatic plans, `requested` for approval plans). The change is additive: `id` is unchanged. `SlotBookingTest` now asserts both outcomes in the response.
- **Packages.** `@swastholink/contracts` gained `SlotBooking` (`id`, `status: AppointmentStatus`); `@swastholink/api-client` `careDelivery.slots.book` now defaults its response type to `SlotBooking`.
- **Portal.** The booking schema requires `status`, and the booking button now says "Your appointment is confirmed." only for `confirmed`; an approval booking says "Your appointment request has been sent. The clinic still needs to confirm it." The optional record-sharing sentence is unchanged. New test `tests/components/book-appointment-button.test.tsx` covers both messages and the redirect.
- **Docs.** The booking rule in the [API contracts](../api/API_CONTRACTS.md) now states the response shape. The three Portal pages missing from the Markdown register (`SL-PG-PORTAL-095` `/portal/support/new`, `SL-PG-PORTAL-096` `/portal/billing/receivables`, `SL-PG-PORTAL-097` `/portal/health/visits/[encounterId]`) were added from their existing `pages.json` records; the summary counts in other documents (465/467) are still to be reconciled.

Checks run (synthetic fixtures, local SQLite :memory: for Laravel):

| Check                             | Command                                                                                                                                                                                        | Result                          |
| --------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------- |
| Laravel format                    | `php vendor/bin/pint --dirty` (`services/api`)                                                                                                                                                 | passed                          |
| Slot booking tests                | `php vendor/bin/phpunit --filter SlotBookingTest tests/Feature/Scheduling/SlotBookingTest.php`                                                                                                 | 18 tests, 311 assertions passed |
| Appointment booking and lifecycle | `php vendor/bin/phpunit --filter 'AppointmentBookingTest\|AppointmentLifecycleTest' tests/Feature/Scheduling/AppointmentBookingTest.php tests/Feature/Scheduling/AppointmentLifecycleTest.php` | 6 tests, 163 assertions passed  |
| Portal booking button             | `pnpm --filter @swastholink/portal exec vitest run tests/components/book-appointment-button.test.tsx`                                                                                          | 1 file, 2 tests passed          |
| Portal typecheck and lint         | `pnpm --filter @swastholink/portal typecheck`; ESLint on the three changed files                                                                                                               | passed                          |
| Contracts                         | `pnpm --filter @swastholink/contracts typecheck` and `test`                                                                                                                                    | passed; 2 files, 7 tests        |
| API client                        | `pnpm --filter @swastholink/api-client typecheck` and `test`                                                                                                                                   | passed; 8 files, 51 tests       |
| Native integration                | `pnpm test:native`                                                                                                                                                                             | 31 tests passed                 |

Not run: full Laravel suite, full workspace build, PostgreSQL migration check, browser check. No database, migration or route-path changes.

## Patient portal pages connected and restyled, 19 December 2026

Every one of the 97 portal pages now renders real content; none shows a placeholder heading. All data comes from Laravel through the api-client; nothing is mocked, and a refused call shows an error instead of guessed data.

- **Dashboard.** A greeting, four KPI cards from `GET /api/v1/dashboards/patient`, quick actions, the next three appointments and a six-month visits chart from the patient's own past appointments, then the existing health summary.
- **Hubs.** Health, Healthcare and Providers list their sections as cards with an icon and a one-line description; Health is grouped into four parts.
- **Newly connected pages (21).** Vitals with trend lines, diagnostic tests and their detail, imaging, medicine reminders and their detail, clinical documents, the specialty, service, test and package catalogues with search, telemedicine sessions, payments and their detail, provider connection requests (accept or decline), connection detail (disconnect), how to connect, access grants and their detail (withdraw), sent family invitations, and an emergency request's status with the 999 call button.
- **Also connected.** Notification settings now switch each category on or off for in-app, email and SMS (security cannot be turned off), and the consultation session page shows the video session and a Join button.
- **Shared pieces.** `apps/portal/src/components/common/` holds the record table (cards on phones), record details, load error, pager, status badge, confirm dialog, query scope and Dhaka date and money formatting. `packages/ui` gained `trend-chart.tsx` (bar, line or area in the design system's chart colour). Colours and components come only from `packages/ui`.
- **Backend fixes found while connecting.** The patient dashboard counted prescriptions with status `issued`, which is never set, so it always showed 0; it now counts prescriptions that are not cancelled and still valid. Emergency response requests were readable only by platform staff, so a person could not see their own request; the requester and the patient may now read it, and changing it still needs staff access.
- **Page-by-page layouts (second pass).** Each page now uses the layout its job needs instead of one shared pattern. Vitals: a tile per measurement with the latest value, a Normal/High/Low badge and a sparkline; choosing a tile opens its trend. Lab reports: each value shows a Normal/High/Low badge and a bar showing where it falls in the normal range. Diagnostic tests: a four-step progress (received, testing, doctor review, ready). Medications and the dashboard: today's doses by part of the day with a progress ring and a seven-day taken/missed count. Payments: balance owed with Pay now, then paid per month. Appointments: the next visit as a large card. Imaging and clinical documents: cards grouped by month with a chip per kind. Access grants: a provider card with its scopes and days left. Emergency: a call-999 card, and a request's progress as steps. Notifications (shared `MessageInbox`, so all four apps): grouped by day with category icons and unread marks.
- **Own doses.** `MedicationSupportTaskController` lets the patient whose dose it is take, skip or miss it; anyone else still needs the patient's consent to manage their care. Today's doses show Taken and Skip buttons.
- **Sidebar.** Grouped by what the patient wants to do: Overview, My care, My health (now listing Lab Reports, Prescriptions, Medications and Vitals), Find care, Bills (Billing and Payments), Family and privacy, Help. Emergency is a red button above the account.
- **New `packages/ui` components.** `range-bar.tsx`, `sparkline.tsx`, `progress-ring.tsx`, `timeline.tsx`.
- **Checks, 19 December 2026.** Portal: `tsc --noEmit` passes, `eslint .` passes, `vitest run` 275 passed and 1 todo. `packages/ui`: lint passes, 11 tests pass; typecheck fails only in `bento.tsx` (it passes `variant` to `Card`, which has no such prop), a file these changes did not touch. Account 49, provider 46 and admin 42 tests pass with the shared notification inbox. Three portal tests were updated for the new sidebar groups and the plain-words lab labels. No browser check ran. `php -l` passes on the two changed PHP files; the Laravel suite did not run.

## Every registry operation served, 19 December 2026

Laravel now registers all 1,058 active registry operations (1,072 in the registry, 14 replaced); `route:list` shows 1,088 `/api/v1` routes including health, auth and the payment provider webhook. All 213 modules with active operations are served. Every route resolves to a controller of the module the registry names. The owner asked for the whole backend, including the operations still marked PENDING_CONTRACT_REVIEW.

- **Rules kept.** Status changes go forward only through each module's status enum and carry the `version` the caller read (stale → 409). Patient records are read and written through `ConsentEvaluationService`; amendments go through `AmendClinicalRecord` and keep history. Workspace writes use `RecordPolicy` or the module's own policy; the OperatingRoom and BloodService creates now check the workspace capability before writing.
- **Server-owned values.** Counters and moments the server owns are not accepted from the client: a payable starts with `paid_minor = 0`, a promotion with `used_count = 0`, a journal entry gets `posted_at` only when posted, an integration ingress event gets `received_at = now()`.
- **New behavior.** Service offerings (draft → published with price, duration and delivery), reservations (15-minute holds within capacity), reviews and review reports, telehealth join, schedule slots, clinical documents, patient-match review that never merges records, response assignment, prehospital amendments, webhook secret rotation (`whsec_`, shown once), workflow step completion, public search over published directory entries, packages, catalogue services and articles, job openings, and analytics summaries that hide any group under 10.
- **Payments.** `POST /api/v1/finance/payments/provider-events` takes no session; it needs an `X-Signature: sha256=` HMAC over the body with `PAYMENT_WEBHOOK_SECRET`, a body under 64 KB, and the exchange rate limit.
- **Packages.** The api-client calls every served route except the health check, the FHIR bundle exchange and the payment provider webhook, which other systems call. 69 endpoint files were added and 21 extended; `client.ts` gained `medicalResponse` and `contentManagement`, and `finance` now also holds its module clients. New calls take and return `unknown` until typed contracts are written. `RouteClientParityTest` lists the new calls, the served-operations table in the [contracts](../api/API_CONTRACTS.md#served-operations) lists 1,087 rows, and every `module-plan.json` was synced with its files and coverage.
- **Checks.** Only `php -l` on changed PHP files and `route:list` ran. No test, lint, typecheck or browser check ran. See [open gaps](OPEN_GAPS.md#backend-completion-19-december-2026).

## Appointment and booking lifecycle across the apps, 19 December 2026

The owner set the rules on 19 December 2026: a patient may edit the reason and visit type and move to another open slot of the same professional before the start; nothing is deleted, cancelling keeps the record; providers get decline, check-in, complete and no-show and may move a booking to another slot without the patient's approval; platform staff only read, with the new capability `operations.read`.

- **Laravel.** Patient `GET`/`PATCH /api/v1/my/appointments/{id}` and `POST .../reschedule`; `when=upcoming|past` on the patient list; provider `decline`, `check-in`, `complete` and `no-show`, slot reschedule (`slotId`) and comma-separated status filters; workspace booking reads (`workspaceId` on the bookings list and detail); read-only `GET /api/v1/platform/appointments` and `/platform/bookings`. A moved appointment becomes `cancelled` with reason `rescheduled` and the new one points back to it. The professional is told when a patient cancels or moves; the patient is told when a provider declines. Migration `2026_12_19_000013` adds `declined` to the PostgreSQL status check. Tests: `AppointmentLifecycleTest` and a new case in `BookingsAndOrdersTest`.
- **Packages.** `@swastholink/contracts` has `AppointmentStatus`, `PatientAppointment`, `PlatformAppointment` and `PlatformBooking`; the api-client covers every new route (`slots.getMine`, `updateMine`, `rescheduleMine`, appointment `decline`, `checkIn`, `complete`, `noShow`, `careDelivery.oversight`); `operations.read` is in the permissions list.
- **Portal.** The appointment lists now use the patient endpoints; they used the provider list before, which Laravel refuses without a workspace, so patients saw an error. `/appointments/past` and `/appointments/[appointmentId]` are built: detail, edit, reschedule and a two-step cancel. Booking asks for visit type and an optional reason and opens the new appointment. The patient no longer sees a "Confirm" button. A signed-out visitor returns to the same doctor and day after signing in.
- **Provider.** Requests list both `pending` and `requested` (slot bookings that need approval never showed before), with Confirm and Decline; check-in, complete and no-show appear only when allowed; slot bookings move to another open slot of the same professional. `/appointments/completed`, `/bookings` and `/bookings/[bookingId]` are built.
- **Admin.** `/operations/appointments` lists appointments and bookings across workspaces for staff with `operations.read`, status and timing only.
- Web is unchanged: its "Book" link already goes to the portal booking page.

## Sign-in, sign-out and page protection across the five apps, 19 December 2026

Laravel already served every documented auth flow except MFA, and the api-client already covered each served auth route, so this slice changed only the apps and one routing test.

- **Return after sign-in.** Account, provider and admin now pass the opened page to their protected layouts through `src/proxy.ts`, as the portal already did, so a signed-out visitor returns to that page after signing in. The proxy only sets `x-return-path`; it makes no access decision. The query string is not kept.
- **Signed-in visitors.** Account's `/login` sends a signed-in visitor straight on to the safe `returnTo` page, keeping an emailed invitation or email-change link. `/register` sends a signed-in visitor to Overview. If the session service cannot be reached, both pages still show their form.
- **Provider entry pages.** The `(provider)` layout now requires a signed-in identity, so `/settings`, `/notifications` and `/workspaces` are all protected. Workspace pages still require membership and `provider.enter`.
- **Sign out.** Provider (entry and workspace headers) and admin (header) now have a sign-out button. It calls `POST /api/v1/auth/logout` and goes to Account sign-in. An already-ended session counts as signed out.
- **Web.** The public header asks Laravel for the session in the browser (`GET /api/v1/auth/session`). It shows "My account" and "Sign out" when signed in, and "Log in" otherwise. `lib/access.ts` now forwards the visitor's cookie; it never did before, so it always found no session. `lib/auth/require-auth.ts` now redirects to Account sign-in instead of showing "not found". No web page is protected.
- The owner decided on 19 December 2026 to leave provider and admin menus unfiltered by capability for now, since Laravel refuses every request the person may not make, and to keep MFA planned.

Tests added: return-path tests in account, provider and admin; login-form redirect tests in account; sign-out button tests in provider and admin; account-menu tests in web. `tests/integration/native-routing.test.mjs` now allows `proxy.ts` in the four signed-in apps, never in web, and applies the "address only" checks to each.

Not covered: a browser check across mounts on the local stack.

## Account frontend connections, 18 December 2026

Six Account pages that had served APIs now call them instead of showing placeholder headings:

- `/invitations` lists the signed-in account's received invitations page by page from `GET /api/v1/memberships/invitations/received`, showing status and timestamps. Acceptance remains on the overview with the emailed `#invitation=<token>` link; no list-based acceptance or decline API is invented.
- `/preferences` reads and replaces the account's communication choices through `GET`/`POST /api/v1/shared-services/communication`. It shows the server defaults (in-app on, email and SMS off), keeps security messages from being turned off, and shows API errors such as the 422 security refusal. These preferences are distinct from the privacy data choices under `/privacy`.
- `/access` lists the platform and workspace capability codes returned by `GET /api/v1/authorization/capabilities`; it makes no access decision in the browser.
- `/security/activity` shows paginated security events from `GET /api/v1/account/security-activity` and paginated sign-in history from `GET /api/v1/auth/login-history`.
- `/security/devices` lists devices from `GET /api/v1/auth/devices` and removes a non-current device with `DELETE /api/v1/auth/devices/{id}`. A 403 opens the existing password-confirmation step-up; 409 and 404 show the server message, and the current device offers no remove button.
- `/onboarding/identity` reuses the identity details from `GET /api/v1/identity/me` and links to the existing participation choice.

Ten Account pages remain heading-only because no served page-specific backend API exists: `/connected-apps`, `/mfa`, `/verify-otp`, `/verify-phone`, `/onboarding/provider`, `/welcome`, `/security/authenticator`, `/security/backup-codes`, `/security/mfa` and `/security/recovery`. They were not mocked or connected to guessed endpoints.

Checks run on the local working tree (no backend or package changes, synthetic test fixtures only):

| Check                        | Command                                        | Result                                                                                                                                               |
| ---------------------------- | ---------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| Account unit/component tests | `pnpm --filter @swastholink/account test`      | 13 files, 43 tests passed                                                                                                                            |
| Account lint                 | `pnpm --filter @swastholink/account lint`      | passed                                                                                                                                               |
| Account typecheck            | `pnpm --filter @swastholink/account typecheck` | 3 pre-existing errors in `apps/account/src/config/navigation.ts` lines 96, 102, 108 (`keywords` not on `NavigationItem`); no errors in changed files |

Not run in this slice: Laravel tests (no backend changes), contract/API-client tests (no package changes), browser checks (phone width/keyboard), and Next.js production build (blocked by the pre-existing navigation type errors). The Account browser flows, CI, review and hosted checks remain open. Rollback is limited to reverting the changed Account feature/page/test files and the documentation updates; no schema, migration, environment or Git state was changed.

## Phase 0 baseline reconciliation, 19 December 2026

The local working tree was reconciled against three upstream revisions without any Git write: `db32ee4c` (Phase 0 Laravel baseline), `28bb312d` (Clinical Decision Support) and `585ccc14` (telehealth session management and Portal updates). Every local modification, deletion and untracked file was preserved; upstream functionality the local tree had reverted was restored, and local improvements that still applied were carried forward.

The clinical decision-support module now keeps both sides. The local list and detail reads serve the module's synthetic examples with the clinician and workspace access checks, and the upstream audited `accept` and `reject` transitions write their audit events. The registered routes are `GET /api/v1/clinical/clinical-decision-support`, `GET /api/v1/clinical/clinical-decision-support/{id}` and `POST /api/v1/clinical/clinical-decision-support/{id}/accept`, with no duplicates.

The documented contract parity test no longer carries the transitional allowlist. Routes that now use their registered module controller are checked against that owner. Patient-relationship routes resolve to `App\Modules\HealthcareNetwork\PatientRelationships\Controllers\PatientRelationshipController`.

Notification auditing stays limited to the first unread-to-read transition. A repeated read keeps the original timestamp and writes no further audit event. The audit enum retains its historical cases, `PrivacyPreferenceUpdate`, `DataSubjectRequestCreate`, `SupportMessageCreate` and `MessageCreate`, alongside the local `isHistorical()` behaviour.

The Portal mocks were brought onto the current `api-client` method contracts: support uses `list` and `getById`; messaging uses `list`, `getById` and `listMessages`; health monitoring uses `list`, `listMeasurements` and `getById`, and forwards `metricType` in plan requests. The `HealthMonitoringPlan` and `HealthMeasurement` fixtures were reshaped to the current contract fields, and the health-overview and health-passport components now build their JSX outside `try`/`catch` using the repository's `.catch(() => null)` pattern. The duplicate `@tanstack/react-query` entry was removed from the Portal manifest.

AI remains disabled by default through `AI_ENABLED=false` in `services/api/config/intelligence.php`, and all data used is synthetic.

Fresh verification on the reconciled tree:

| Check                                            | Environment                           | Result                                                 |
| ------------------------------------------------ | ------------------------------------- | ------------------------------------------------------ |
| Route ownership, client parity, audit actions    | `services/api`                        | 1,445 tests, 3,305 assertions, 0 failures              |
| CDS, telehealth, notifications, consultations    | `services/api`                        | 26 tests, 345 assertions, 0 failures                   |
| Family access, monitoring, privacy, scoped reads | `services/api`                        | 47 tests, 575 assertions, 0 failures                   |
| Full Laravel suite                               | `services/api`                        | 2,197 tests, 11,755 assertions, 41 skipped, 0 failures |
| Contracts                                        | root pnpm workspace, Vitest 5.1.2     | 2 files, 7 tests passed                                |
| API client                                       | root pnpm workspace, Vitest 5.1.2     | 7 files, 43 tests passed, including CDS and telehealth |
| Native integration                               | root pnpm workspace, Node test runner | 31 tests passed                                        |
| Portal suite                                     | `apps/portal`                         | 218 passed, 1 skipped, 1 todo, 0 failed                |
| Portal lint and typecheck                        | `apps/portal`                         | passed                                                 |
| Workspace lint and typecheck                     | root pnpm workspace                   | 10 of 10 tasks each                                    |

The registry recount on this tree gives 1,058 active operations, 718 served and 340 unserved, with 121 of 213 modules fully served.

The two remaining workspace failures are fixed, and the whole workspace suite is green. The Account privacy page test was written against an older privacy contract family. The server serves `RetentionRule` with `recordKind`, `jurisdiction`, `policyVersion` and `legalBasis`, and it serves no `counts` object on an access grant, only `meta.total`. A preference is changed with `enabled` and `version`, and a data-subject request is raised with `requestType`, `patientId` and `details`. The test now asserts the contract the server actually serves, so the assertions still hold against the privacy and access rules rather than bypassing them. The Base UI tab control activates on `mouseDown`, so the test presses the tab before clicking it.

The Admin governance test failed at import because the governance barrel exports the server-only catalog list alongside the client governance component. The test now mocks `server-only`, the pattern the Portal and Provider suites already use.

| Check                            | Environment         | Result                       |
| -------------------------------- | ------------------- | ---------------------------- |
| Native integration               | root pnpm workspace | 31 passed, 0 failed          |
| Permissions, contracts, auth, ui | root pnpm workspace | 2, 7, 8 and 5 tests passed   |
| API client                       | root pnpm workspace | 43 tests passed              |
| Web                              | `apps/web`          | 15 tests passed              |
| Account                          | `apps/account`      | 23 tests passed              |
| Provider                         | `apps/provider`     | 31 tests passed              |
| Admin                            | `apps/admin`        | 32 passed, 35 todo, 0 failed |
| Portal                           | `apps/portal`       | 218 passed, 1 todo, 0 failed |
| Workspace test                   | root pnpm workspace | exit code 0                  |
| Workspace lint and typecheck     | root pnpm workspace | 10 of 10 tasks each          |

The Account and Admin suites carry pre-existing `todo` placeholders for workflows that are not implemented. They are placeholders, not failures.

This evidence is local. It does not establish hosted browser behaviour, PostgreSQL parity, deployment, rollback rehearsal or independent security review. The family member as caregiver question stays open.

## Family relationship invitations, 19 December 2026

The invite-only slice of issue #42 is implemented and served. The owner
approved SL-API-843 `POST /api/v1/patient-relationships/{id}/accept` and
SL-API-844 `POST /api/v1/patient-relationships/{id}/decline`. The contract, the
decisions and the migration plan are in
[contract drafts](verification/CONTRACT_DRAFTS.md#3-family-access-issue-42-invite-only-slice).

The patient sends an invitation to an **existing account**, and only the
signed-in account named on that invitation may answer it. The invitation id is
the credential; there is no invitation token. The invitee must have a verified
email address. A third party receives `404`, so the response does not confirm
that the invitation exists.

Acceptance records the relationship and nothing else. It grants no family-list
access, no patient-view access, no clinical record access, no authority to act
for the patient and no consent. The consent tables and the membership tables
are not touched by the accept path, and the test asserts that.

The invitation deadline is `expires_at`, seven days from sending, and it is
separate from the relationship's own `valid_from` and `valid_until`. The status
is stored: `pending`, `accepted`, `declined`, `expired` or `revoked`. A null
status is a row that predates this slice; it was never sent to anybody and was
never accepted, so it is not answerable and it reads as `legacy`. A PostgreSQL
check constraint refuses a non-null status on a row with no invitation, so a
defect in the application cannot promote a legacy row. A withdrawn invitation
keeps the decision it already carried, so the constraint allows `revoked`
alongside an `accepted_at` timestamp; it still refuses a `declined_at` on a
withdrawn row, because the application refuses that withdrawal.

The decision is applied in a transaction with a row lock and as a conditional
update, so two competing requests cannot both record a decision. Repeating the
same decision is idempotent and returns the same record. The opposite decision,
a stale `version` and an expired invitation all return `409`. The audit event
is written once, by the request that recorded the decision, so a retry does not
duplicate it.

The sending patient sees their own history through an explicit `status` filter
on the existing relationship list; the default list behaviour and the access
scope are unchanged. The filter agrees with the status the API reports: a
pending invitation whose deadline has passed reads as `expired`, so it is found
by `status=expired` and is not found by `status=pending`. The sending patient
may revoke their own pending invitation. Resending creates a new row and keeps
the original decision history.

A withdrawal uses the same discipline as an answer: the row is locked, the
version the patient read is checked when one is sent, and the change is applied
as a conditional update, so a retry and a competing request cannot withdraw
twice. Repeating a withdrawal is idempotent and writes no second audit event. A
stale version and a withdrawal over a declined invitation return `409`. An
accepted relationship can still be withdrawn, because the patient may end a
relationship they established. The version is optional, because a relationship
recorded before this slice is withdrawn without one and keeps its null status,
so it stays `legacy`.

New files: the migration
`2026_12_19_000007_add_relationship_invitation_lifecycle_to_patient_delegates.php`,
`RelationshipStatus`, `AnswerRelationshipInvitationRequest`,
`WithdrawRelationshipRequest`, `RelationshipInvitationService` and
`InvitationDecision` in
`HealthcareNetwork/PatientRelationships`, and
`tests/Feature/PersonalHealth/RelationshipInvitationTest.php`. Changed: the
`PatientDelegate` model, the `PatientRelationshipController`, the
`PatientDelegateResource`, the `AuditAction` enum and the personal-health route
file. The registry's six PatientRelationships rows now name `patient_delegates`,
which is the table that exists; no table was renamed.

`StorePatientDelegateRequest` validated `delegateUserId` as a UUID while
`patient_delegates.delegate_user_id` is a foreign id to `users` and therefore an
integer. The rule now validates an integer, so an invitee can actually be
named.

Not built or not checked: the invitee discovery journey, which is a separate
contract decision and is recorded as open in section 3.8 of the contract
drafts. Until a discovery route or a notification exists, a real invitee has no
way to learn the invitation id, so the slice cannot be exercised end to end by a
person. Retention of the invitations and their decision history stays pending
the owner, and no automated deletion was added. The seven-day expiry is the
proposed product default for synthetic verification and still needs production
approval. Accountless invitations, staff approval, guardianship, age
transitions, legal exceptions and representative authority remain out of
scope. The family member as caregiver question stays open.

### What was checked

| Check                               | Result                                                                                                                                                                        |
| ----------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `vendor/bin/pint --dirty --test`    | 13 changed PHP files, no style issues                                                                                                                                         |
| PHPStan on the changed files        | No error in any changed file. The tree has 62 errors, one fewer than the 63 on the baseline, so this slice fixed one and added none                                           |
| New feature tests                   | `RelationshipInvitationTest`, 43 tests, 570 assertions, all passing                                                                                                           |
| Existing family tests               | `FamilyMemberTest`, 10 tests, 122 assertions, all passing                                                                                                                     |
| Laravel suite on SQLite             | 2,205 passed, 39 skipped, 0 failed, 12,353 assertions                                                                                                                         |
| Laravel suite on PostgreSQL 16      | 2,205 passed, 39 skipped, 0 failed, 12,353 assertions, against a disposable `postgres:16-alpine` container with `DB_SSLMODE=disable`                                          |
| Migration on PostgreSQL 16          | Applied cleanly. Both check constraints are present and correctly formed                                                                                                      |
| Migration rollback on PostgreSQL 16 | The six columns and both constraints are removed, and the migration re-applies                                                                                                |     | Route registration | `php artisan route:list --path=patient-relationships` lists all six routes |
| Route and client parity             | `RouteClientParityTest` passes with the two new routes                                                                                                                        |
| Documented contract parity          | `DocumentedContractParityTest` passes; the served table lists 718 operations                                                                                                  |
| Audit action parity                 | `AuditActionTest` passes                                                                                                                                                      |
| Workspace test suite                | `pnpm test`, 15 of 15 turbo tasks successful                                                                                                                                  |
| Workspace lint and typecheck        | `pnpm check`, 10 of 10 turbo tasks successful, both lint and typecheck                                                                                                        |
| Contracts and api-client typecheck  | `tsc --noEmit` clean in both packages                                                                                                                                         |
| api-client tests                    | 51 passed across 8 files, including 8 family endpoint tests                                                                                                                   |
| Native integration suite            | `pnpm test:native`, 31 of 31 passed, including the register inventory check                                                                                                   |
| Browser                             | `pnpm test:browser`, 3 of 3 passed against a disposable local stack: the account sign-in journey, the mobile accessibility check, and the new relationship invitation journey |
| Stack routing                       | `pnpm test:stack`, 2 of 2 passed                                                                                                                                              |

The browser journey is `tests/e2e/relationship-invitation.spec.ts`. It runs
against a disposable local stack with synthetic data and the AI service
disabled. It registers three separate accounts in three separate browser
contexts, so the sessions never share a cookie jar, and it verifies each
account's email address through the local mail sink the way a person would.
It then sends the invitation, checks that an account which is not named on it
receives `404`, accepts it as the named invitee, checks that the opposite
decision is refused with `409` and that a retry of the same decision is
idempotent, checks that the invitee still has no access to the patient's
relationships or family list, checks that the patient sees the acceptance and
the status filter, and checks that a stale withdrawal version is refused with
`409`, that a withdrawal with the current version succeeds, that a retried
withdrawal is idempotent and moves the version only once, that a withdrawn
invitation cannot be answered, and that it stays in the history.

### What the browser journey could not do

The journey had to hand the API the invitee's raw user id, because that is all
`delegateUserId` accepts. There is no route that resolves an email address to
an account: `GET /api/v1/identity/people/{id}` needs an id, and the account
administration routes need the platform admin role. So a patient has no way to
name an invitee by email, and no way to learn the id of an invitation sent to
them. This is the invitee discovery gap, confirmed by running the journey
rather than by reading the route table, and it is the reason the in-app journey
stays open.

## PostgreSQL parity, 19 December 2026

CI run `50227470895` reported the Laravel job failing with 41 failures against PostgreSQL 16 while the same commit passed locally on SQLite. The failures were reproduced and fixed against a disposable `postgres:16-alpine` container matching the CI service image, user, database and `DB_SSLMODE=disable`.

Seven distinct constraint violations sat behind those 41 failures. SQLite does not enforce check constraints and allows a null in a column PostgreSQL declares `NOT NULL`, so none of them could appear in the local run.

Five were fixture defects. A test that wrote a row directly, rather than through the controller, left out a column the controller always writes, and the direct write then broke the rule the controller upholds.

- `knowledge_sources_review_check` needs a reviewer before a source is approved; the fixture wrote the approved row without `reviewed_by` and `reviewed_at`.
- `governance_policies_approval_check` and `ai_workflow_definitions_approval_check` need the approver; the fixtures wrote the approved row without `approved_by`.
- `healthcare_facilities` and `professionals` declare `slug` as `NOT NULL`; the direct inserts left it empty.
- `reservations_quantity_check` requires a used reservation to name the booking that took the place. The fixture held a reservation with no booking, so using it broke the rule. The fixture now creates the booking and links it.

Two were production defects, where a served endpoint always failed on PostgreSQL and never on SQLite.

- `inpatient_stays_discharge_type_check` allowed `recovered`, `referred`, `against_advice`, `absconded`, `died` and `other`, while the discharge endpoint accepts and writes `home`, `hospital`, `transfer`, `self` and `cancelled`. Every discharge and every cancellation was refused by the database. Migration `2026_12_19_000006` replaces the constraint with the vocabulary the application writes, keeping the earlier values accepted so no stored row becomes invalid. This follows the pattern the HealthcareAccess migration already used when it replaced its own narrower checks.
- `admission_requests_admitted_check` requires an admitted request to name its stay, and the admit transition never set one, so the endpoint always failed. The transition now takes the stay in the body as `stayId`, the pattern the bed assignment action already uses. The stay named must belong to the same patient and the same workspace as the request, otherwise the admission is refused with 409, so a request cannot be admitted into somebody else's admission.

One further production defect sat behind the cancellation failure. `inpatient_stays_discharge_state_check` requires a discharged stay to record when the patient left, so a cancelled stay must leave `discharged_at` empty. The cancellation wrote a discharge time for a patient who never left. It now records only how the stay ended.

The API client was brought onto the same contract: `admissionRequests.admit` takes the stay as a third argument and sends `stayId` with the version. The client test asserts the body. The module plan lists the new request class, and the domain document and the API contract table record the module contract for the admit, discharge and cancel operations.

| Check                           | Environment                           | Result                                                              |
| ------------------------------- | ------------------------------------- | ------------------------------------------------------------------- |
| Full Laravel suite              | `services/api`, PostgreSQL 16         | 2,158 tests, 11,767 assertions, 39 skipped, 0 failures, exit code 0 |
| Full Laravel suite              | `services/api`, SQLite                | 2,158 tests, 11,767 assertions, 39 skipped, 0 failures, exit code 0 |
| Affected transition classes     | `services/api`, PostgreSQL 16         | 133 tests, 790 assertions, 0 failures                               |
| Workspace test                  | root pnpm workspace                   | exit code 0                                                         |
| Extension SDK regression        | root pnpm workspace, Node test runner | 13 tests passed                                                     |
| Contracts                       | root pnpm workspace, Vitest 5.1.2     | 7 tests passed                                                      |
| API client                      | root pnpm workspace, Vitest 5.1.2     | 43 tests passed                                                     |
| Workspace lint and typecheck    | root pnpm workspace                   | exit code 0 each                                                    |
| Build of the five frontend apps | root pnpm workspace                   | all compiled successfully                                           |
| Contract, session and R2 checks | `tests/integration`                   | 7, 24 and 19 checks passed                                          |
| Route registration              | `services/api`                        | 728 routes registered                                               |

The Frontend CI job also failed, on the extension SDK regression test. The patient client exposes `getPhoto`, `uploadPhoto` and `removePhoto` for the three registered photo operations, and the approved-cases list had not been extended with them, so the assertion on the exported method set failed. The three cases were added; the test now exercises those methods and their path building as well.

This evidence is local and uses a disposable database container. It does not establish hosted PostgreSQL parity against the production database, hosted browser behaviour, deployment, rollback rehearsal or independent security review.

## Contract drafts, 19 December 2026

Two backend slices are drafted for owner review in
[contract drafts](CONTRACT_DRAFTS.md). Neither is implemented. No route,
table, model, policy, contract type or client call was changed for either
slice.

Scheduling, `GET /api/v1/schedules/{id}/slots` (SL-API-185), stays pending.
The registered nested path is kept and the contract is drafted. The draft
records a disagreement between the registry and the schema first: the registry
names four tables for the Scheduling module and only `schedules` exists, with
no `schedule_slots`, no `schedule_rules` and no `schedule_exceptions` table in
a PostgreSQL 16 database migrated from the repository's own migrations. Each
`schedules` row is one bookable slot, so the parent schedule, the weekly rules
and the exceptions the owner asked to have defined would have to be built, not
described. The draft sets out three models and asks the owner to choose. The
`booked` count is left out of the draft, because no workflow needs it, and the
reason is recorded: for a single slot the count can only be 0 or 1, so it
reads as a capacity signal it is not. The existing `GET /api/v1/schedules/{id}`
route does return it, and that is recorded too, so the choice is a real one
rather than a change of behaviour.

The next backend slice with an approved contract is
`POST /api/v1/finance/payments/provider-events` (SL-API-961), which is
`OWNER_APPROVED`. There are 93 registered `OWNER_APPROVED` operations that are
not served, in 49 module groups, and most of those groups are `PLANNED:` stubs
whose tables do not exist. `Finance/Payments` is the strongest candidate
because its table, its two models, its resource and its service are real, and
the repository already carries a skipped scaffold test named
`PaymentWebhookReplayTest` that names the intended behaviour. The provider
authentication rule, the replay rule and the ordering rule are finance
decisions, and the replay rule needs a column or a unique index the table does
not have yet, so the slice is drafted and left for the owner.

## Backend baseline fixes

The four existing settings routes now use the `Intelligence/AISettings` controller named by the registry. The governance controller keeps review operations. Both use the existing local administrator rules and the same lock to serialize reviews and settings changes.

The existing clinical decision-support reads also use their registered module controller. Their shared service retains the synthetic data and clinician/workspace access checks.

Conversation list, detail and create also use their registered module controller with the existing synthetic contract. The archive endpoint keeps its separate state-change policy and persistence.

Knowledge access, AI feedback, AI usage, assisted tasks and extraction review now use the controllers in their registered modules. Patient relationship routes use the approved `HealthcareNetwork/PatientRelationships` owner. The family invitation accept and decline routes are implemented on the invite-only slice approved for issue #42.

The route ownership check, AI governance and transition tests, family tests and extraction tests passed in a 766-test run. Invitation read tests now cover the current scoped response with identical `404` responses for inaccessible and unknown invitations. Notifications retain their first read time and record the first read once in the route transaction. The audit enum and transition checks passed in a 55-test run, with existing historical audit identifiers retained.

The full Laravel suite passed on SQLite with 2,135 passes, 41 skips and 11,532 assertions. The initial run had 35 failures and 20 errors. An isolated SQLite migration run applied all 49 migrations. FastAPI passed 130 tests and 7 subtests with AI disabled. The contracts and API client passed 46 tests combined and type checking. All 31 native integration checks passed. The workspace test run still reported 22 Portal test failures. PostgreSQL and hosted verification remain open.

## HealthcareOperations, 19 December 2026

The owner approved 43 state-change operations, SL-API-873 to SL-API-915, across 13 of the 18 HealthcareOperations modules. Those 43 are implemented, served and tested. The reads and creates that were not approved are not implemented, and no generic CRUD was inferred for them.

The 13 served modules are outpatient visits, inpatient stays, admission requests, discharge summaries, patient transfers, queue tickets, beds, wards, nursing notes, emergency visits, critical-care stays, operating rooms with bookings, and blood services. One migration creates their 18 tables with UUID keys, foreign keys, indexes, uniqueness rules and PostgreSQL status check constraints. Fifteen status enums implement `App\Shared\Contracts\StepStatus` and accept only the states the migration allows. An illegal change is refused; a stale `version` is refused with HTTP 409.

Every route requires an authenticated session and is scoped to the workspace, and where a record names a facility, patient record, encounter or inpatient stay, to that record as well. A provider acts only inside the workspaces their membership covers, a workspace manager acts on the whole workspace, and an outsider is refused; a record in another workspace is not found rather than reported as forbidden. The shared clinical services `FacilityScope`, `RecordScope` and `WorkspaceClinicalAccess` live in `services/api/app/Shared/Clinical`.

Bed occupancy is held by an open `bed_assignments` row, so assigning a bed does not change the bed's condition; releasing it closes the assignment and moves the bed to `cleaning`. `closed` is a terminal bed state. Nursing-note amendments keep their parent through a nullable self-reference. Blood services follow the crossmatch once matched: matching reserves an available unit, issuing, transfusion and return use the crossmatch's own version, and returning a reserved or issued unit makes it available again.

The 43 operations have 69 routes, all listed in the [contract](../api/API_CONTRACTS.md). The contracts package holds the resource types and status unions, the api-client holds 13 endpoint groups registered as `client.healthcareOperations`, and 17 client tests cover the URL, method, version and body of each group.

Verification on the working tree: 173 HealthcareOperations PHP files linted with no failures, the product inventory 3 of 3, route and client parity 716 passed with 1286 assertions, contract schema parity and contract conformance passed, 39 api-client tests across 5 files including the 17 HealthcareOperations tests, 7 contracts tests across 2 files, no compiler errors in the contracts or api-client type checks, the documented contract parity 718 passed and 1 failed, the workspace type check 10 of 10, the native integration suite 31 of 31, and the HealthcareOperations journey suite 42 tests with 239 assertions.

The single documented-contract failure is pre-existing and unrelated: `SL-API-590 GET api/v1/intelligence/ai-settings` is served by the Governance module while the contract expects Intelligence. The full Laravel suite has the same 55 failures as the baseline, confirmed by a JUnit comparison, with none introduced or fixed here.

The migration was validated against SQLite in memory only. Applying it to the hosted PostgreSQL database was blocked because the application role may not read or write the `migrations` table, so it must be applied where that is permitted. The 13 modules stay `partial` in their module plans because each one's create operation was not among the approved state changes. Browser journeys, hosted PostgreSQL parity and independent clinical review are not established by this evidence. The rules are in the [domain document](../backend/domains/HealthcareOperations.md).

## AKIB and develop integration

Integration snapshot (taken before the 19–20 December 2026 slices): the integrated registry had 1,058 active business operations. Laravel registered 573 of them, leaving 485. The 111 unfinished modules were counted from their registered operations. This count measures route registration. The current figures are in RECOUNT.md: 1,159 active operations, all served.

The integration retains develop migration history. A disposable SQLite database applied all 36 develop migrations and then the nine integration migrations successfully. PostgreSQL upgrade and hosted checks remain open. The patient-photo operations use SL-API-1070 to 1072 so existing care-plan IDs remain stable.

Route inventory, the frozen lockfile install and workspace type checking passed. The frontend and Laravel behavioral suites still have failures around overlapping workflows and route-module ownership. Keep the merge open for reconciliation and review.

The verification results below were recorded on their respective branches before integration.

## Patient portal phases 1 to 11, 17 December 2026

The patient portal is complete across the eleven tracked phases. Every phase has a persisted API, a shared contract type, an api-client endpoint, a server-only portal read, a React Query hook, Zod validation where input exists, an authorization rule, accessible loading, error and empty states, and a focused test.

| Phase | Feature                                                       | Backend                     | Portal |
| ----- | ------------------------------------------------------------- | --------------------------- | ------ |
| 1     | Patient profile, photo upload, dashboard                      | Built                       | Built  |
| 2     | Health timeline, health passport, medical history             | Built                       | Built  |
| 3     | Consent, privacy, secure record sharing                       | Built                       | Built  |
| 4     | Doctor discovery and appointment booking                      | Built                       | Built  |
| 5     | Consultations and prescriptions                               | Built                       | Built  |
| 6     | Notifications and reminders                                   | Built                       | Built  |
| 7     | Family members and emergency information                      | Built                       | Built  |
| 8     | Health tracking and analytics                                 | Built                       | Built  |
| 9     | Messaging, billing and support                                | Built                       | Built  |
| 10    | Live AI activation and verification                           | Built, local synthetic only | Built  |
| 11    | Integration testing, security review, deployment verification | Built                       | Built  |

Phase 9 covers billing, invoicing and payments under `/api/v1/finance`, messaging and support under `/api/v1/shared-services`, and health monitoring under `/api/v1/personal-health/health-monitoring`. Account-scoped ownership is enforced on every read and write: a patient who asks for another patient's invoice or ticket receives 404 rather than 403, so the response does not confirm that the record exists. An account with no patient profile receives 403 on the patient-scoped modules.

Phase 10 was activated locally and in synthetic mode only. The FastAPI worker runs with `AI_ENV=local` and `AI_MODE=synthetic` on loopback with one worker. Laravel runs with `AI_ENABLED=true`, the matching service token and the loopback URL. The authenticated evaluation round trip returns `{"mode":"synthetic","result":"passed","sources":["synthetic:alpha"]}` with the request correlation identifier echoed back, and `php artisan ai:evaluate` reports `Synthetic evaluation passed.` No live model is connected, `AI_VERIFIED_OPENROUTER_MODEL` is unset, and the OpenRouter qualification remains outstanding. Both service tokens live only in git-ignored local environment files.

Phase 11 fixed four real defects found by the verification gates. The portal components for appointments, booking, consent withdrawal and share withdrawal called the API modules directly; they now use React Query mutation hooks, and their tests wrap the render in a `QueryClientProvider`. The share index moved from the shared-record route group to the signed-in patient group, and the shared-record shell now applies only to the token view, so `/share` and `/share/[token]` no longer collide. The documented account API contract now lists every served endpoint, and the parity test passes in both directions. Three audit actions that no code emitted were either wired to the billing and payment write endpoints or removed. The origin allowlist is now fixed in the test environment, so the security suite no longer depends on a developer's local environment file.

Verification on the local workspace:

| Check           | Command                                 | Result                                          |
| --------------- | --------------------------------------- | ----------------------------------------------- |
| Laravel suite   | `php artisan test`                      | 1126 passed, 41 skipped, 6920 assertions        |
| Workspace tests | `pnpm test`                             | 15 of 15 package tasks, 204 portal tests passed |
| Type checking   | `pnpm typecheck`                        | 10 of 10 tasks                                  |
| Lint            | `pnpm lint`                             | 10 of 10 tasks                                  |
| Build           | `pnpm build`                            | 5 of 5 tasks                                    |
| AI service      | `.venv/Scripts/python.exe -m pytest -q` | 130 passed, 7 subtests                          |
| AI round trip   | `php artisan ai:evaluate`               | Synthetic evaluation passed                     |

This evidence is local. It does not establish browser behaviour on a hosted stack, PostgreSQL parity, independent security review or release readiness. The gaps that remain are listed in [Remaining gaps](OPEN_GAPS.md).

## Clinical entries, care plans, bookings and orders, 18 December 2026

Conditions, procedures, immunizations and care plans are real clinical record kinds, not generic CRUD over a table. Each kind names only its model, resource and request, and reuses the shared `ClinicalEntryController`, `ClinicalEntryRequest` and `ClinicalEntryResource`, so the four kinds follow one set of rules: a patient may read their own entries, an entry is created against a patient record, a correction is kept as history, and an entry made in error is never shown as active. The registry defines an amendment operation for the first three kinds but not for care plans, so care plans are read and created only and the test asserts that the amendment path is not served.

`GET /api/v1/healthcare-access/bookings` and `GET /api/v1/healthcare-access/orders` serve the signed-in patient's own bookings and orders. A booking names the offering it is for, or the appointment it is about, and the provider comes from that offering or appointment rather than from the request. An order's line totals and its total are worked out by the server, so a client cannot state the price. `GET /api/v1/healthcare-access/offerings` serves the services providers offer, which is what the booking form chooses from; the registry also defines a create and an update operation for that module, but their field allowlists are still unresolved, so they are not implemented and no generic CRUD was inferred.

Laravel tests cover the patient, a patient without a profile, a signed-out visitor, one patient reading another's booking and order, a withdrawn offering, a booking that names neither service nor appointment, an order with no lines, a derived line total, and the audit record each write leaves. The portal tests cover both lists and both detail views, their empty state, the empty page past the end, and the failure state.

The Laravel suite passed with 1126 tests and 6920 assertions. The workspace tests, typecheck, lint and build all passed.

## Account privacy, 18 December 2026

The account `/privacy` page now reads real data from four Privacy modules instead of showing a heading. `GET /api/v1/privacy/access-grants` is a read-only projection over `consent_grants`, `consent_scopes` and `consent_events`, as the registry lists: it shows the access the signed-in patient granted, who received it, which records were named, and a count per state that the server derives. The registry also defines a create and a revoke operation for that module, but their request fields name `consent_id`, `recipient_membership_id` and `capability_id`, which are not settled, so they are not implemented and no generic CRUD was inferred. Granting and revoking stay with the consent module, which already serves those operations.

`GET /api/v1/privacy/privacy-preferences` serves the choices the signed-in account made about its own data. The key is one of a fixed list rather than free text, so a client cannot invent a setting the server never reads, and the owner is always the session user: a body that names another account is refused rather than silently ignored. Setting a key again changes that choice instead of adding a second row, and a change that carries a stale version is refused with 409. `GET /api/v1/privacy/data-subject-requests` serves the requests the account raised about its own data, and a request that names another patient's profile is refused.

`GET /api/v1/privacy/data-retention` serves the retention rules. A rule is policy rather than personal data, so every signed-in account reads the same rules. The registry also defines a review operation for that module, but it names no reviewer role, so it is not implemented.

Laravel tests cover the patient, a user without a patient profile, a signed-out visitor, one patient reading another's grant, preference and request, a body naming another account, another patient's profile, an unknown preference key, an unknown request type, a stale version, a legal hold on a retention rule, the audit record each write leaves, and the operations the registry does not define, which are refused. The account tests cover the loaded page, the server-derived counts, the empty state, the failure state with a retry, turning a choice off, raising a request and the retention rules.

The Laravel suite passed with 1172 tests, 41 skipped and 7219 assertions. The workspace tests, typecheck, lint and build all passed. This evidence is local: it does not establish hosted PostgreSQL parity, hosted browser behaviour, deployment or rollback rehearsal, or independent security review.

## Invitation and department reads, 18 December 2026

Two registry operations that were already described in the route registry are now served. `GET /api/v1/memberships/invitations/{id}` (SL-API-030) reads one invitation. The invited address and the token are stored only as digests, so the response carries the id, the workspace, the inviter's name, the creation time and the expiry, and never the address or the token. A caller may read an invitation only when it may manage the memberships of the workspace that issued it, which is the same capability the list and the revoke use, so a platform administrator without that workspace role cannot read it.

`GET /api/v1/platform/organizations/{id}/departments/{departmentId}` (SL-API-292) reads one department. A department belongs to its organisation, so the path must name the organisation that owns it: a department of another organisation is not found through this path, and a caller who is not a member of the organisation is refused before the department is looked up.

Both are read-only. Nothing was inferred from the tables beyond what the registry states, and neither operation writes, so neither leaves an audit event.

Laravel tests cover a manager reading an invitation, the digest fields staying absent, a revoked invitation staying readable to the workspace that issued it, an outsider and a platform administrator being refused, a department inside its own organisation, a department of another organisation being unreachable, and a signed-out visitor. The route/client parity test and the documented contract parity test were extended with both routes.

The Laravel suite passed with 1182 tests, 41 skipped and 7282 assertions. The workspace tests, typecheck, lint and build all passed. This evidence is local: it does not establish hosted PostgreSQL parity, hosted browser behaviour, deployment or rollback rehearsal, or independent security review.

## Receivables, 18 December 2026

`GET /api/v1/finance/receivables` and `GET /api/v1/finance/receivables/{id}` (SL-API-478, SL-API-479) serve the money the signed-in patient owes.

A receivable is not stored. The database design records that a stored copy could disagree with the invoice, so the amount owed is always derived: the invoice total minus what has been paid against it. A void invoice owes nothing however much was charged on it, a fully paid invoice is settled, and a part-paid invoice still owes the remainder. The invoice's own amount due is unchanged, because that is what the patient is billed; the receivable adds the rule that a cancelled invoice owes nothing.

The registry also defines a create operation for that module. It is not served, because the same design says a new debt arises by issuing a draft invoice with its due date, which the Invoicing module already serves. No receivable table was created, and a test asserts that one does not exist.

The patient reads the result in the portal at `/billing/receivables`, which lists what is owed with the invoice it comes from. The provider workspace finance pages remain placeholders: those pages are scoped to a workspace, while the receivables are scoped to the signed-in patient, so wiring them together would have shown a provider their own account's balance rather than the workspace's.

Laravel tests cover a patient listing what they owe, reading one receivable, a part-paid invoice, a fully paid invoice, a void invoice, the absence of a stored table, another patient being refused, an account with no patient profile, and a signed-out visitor. The portal tests cover the list, the amounts shown, the settled state, the empty state and the failure state.

The Laravel suite passed with 1195 tests, 41 skipped and 7402 assertions. The workspace tests, typecheck, lint and build all passed. This evidence is local: it does not establish hosted PostgreSQL parity, hosted browser behaviour, deployment or rollback rehearsal, or independent security review.

## Patient profile, profile photo and health overview, 17 December 2026

The portal profile page saves name, date of birth and administrative gender through the versioned patient API. Laravel restricts the update to the profile owner and refuses stale saves. The dashboard and health overview show scoped counts and link to the working record pages. A limited section is labelled as such.

Patients can upload, replace or remove one profile photo. The API accepts JPEG and PNG uploads up to 2 MiB and stores only a JPEG with a maximum side of 320 pixels. The private database row is replaced or deleted in the same transaction as the audit event. The clinician record header shows the photo only if the existing consent check finds a readable record in the requested workspace. The transport uses private no-store responses and needs no R2 bucket. The API runtime needs GD with JPEG and PNG support.

The local Laravel suite passed 932 tests with 41 skips on in-memory SQLite. The portal passed 90 tests with one todo, changed-file lint and type checking, and a Next.js build. Provider type checking and changed-file lint passed. Route and schema inventory checks passed. Hosted verification and independent review remain. The frontend structure check found an existing shared-control violation on the admin AI governance page.

To roll back the photo slice, revert its portal and clinician controls and the three photo endpoints. Retain the photo migration and stored rows unless the owner approves deleting them. Rolling back the migration drops the stored photos. Profile editing and the health summary can be reverted independently without removing the pre-existing patient API or records.

## Local intelligence workflows, 17 December 2026

Only isolated synthetic data is supported. Apply the governance, workflow and history migrations to a disposable database. Use a single local FastAPI worker as described in [the service guide](../../services/ai/README.md). Laravel requires local or testing mode, the matched service token, loopback URL and explicit local AI flag. No live model is connected.

In Admin > Intelligence, a verified platform administrator with `ai.manage` records a review, creates a disabled setting and enables it using the latest approval. Every new decision disables the setting. Approve extraction separately for the existing allowlisted OCR flow. The assistant setting also covers report explanations. Workflow checks use the selected policy and synthetic examples. Execution status requires a previous workflow or agent run.

Patients need verified email and an active patient profile. Clinicians need verified email, a current verified credential and eligible clinician membership in the requested workspace. Each can use their own fictional examples in Intelligence > Assistant, follow up on the same example, inspect sources and submit one feedback choice per result. Provider Tasks and Clinical Summary show fictional specimen summaries. Workflows check fictional source fields. Decision support reads only the clinician's own scoped synthetic summaries. The recent list shows up to 25 results within ten minutes. Expiry limits visibility and does not purge stored rows. Admin, patient and workspace histories are separate. These routes do not read clinical tables or grant access to another person's data.

The Laravel suite on in-memory SQLite passed 920 tests with 41 skipped using the default local CORS origins and a 512 MB process limit. FastAPI passed 123 tests plus seven subtests. The Laravel runner passed 68 requests against loopback FastAPI across 17 non-OCR operations. The three app component selections and the SDK, permissions and contracts tests passed 29 tests combined. The changed apps passed TypeScript checks and local Next.js builds. The evaluation operation uses one fixed source check. This evidence does not establish model quality, browser behavior, PostgreSQL parity or release readiness. Browser flows, direct-origin checks, review and hosted release gates remain outstanding.

A separate disposable SQLite run used a synthetic test administrator and exercised all 17 task settings and 18 local operations, including a real Tesseract transcription through the Laravel adapter. Seven offline OCR fixtures passed. This was a test of synthetic processing. The test administrator is not an interactive account.

OpenRouter qualification is separate. The Liquid and NVIDIA free endpoints returned HTTP 404 under the no-collection policy. No external model passed qualification. The optional model check is restricted to server-defined fictional fields and glossary lines. It requires matching model approval and a separate FastAPI key. No OCR, uploaded files or user-supplied text are sent to OpenRouter. See the [qualification procedure](../../services/ai/README.md#openrouter-qualification-for-fictional-source-checks).

For rollback, disable local processing with `AI_ENABLED=false` and `AI_MODE=disabled` and restart both processes. Preserve governance records and workflow history for owner review before any schema rollback.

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

Not covered: receptionist and other member roles, paging of long lists, and `pnpm test:browser`, which still needs the provider development server restarted.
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

After signing in, a visitor returns to the portal page they opened. `apps/portal/src/proxy.ts` passes the address, without its query string, to the shared layout and makes no access decision. Since 19 December 2026 the routing test allows this file in account, provider and admin too, never in web. Editing the profile and the health overview are not built.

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

## Provider clinical slices, 20 December 2026 (workspace state)

Three provider screens were built against routes that were already served. No API or
schema change: `Clinical/Encounters`, `CareDelivery/Scheduling` and
`MedicationManagement/Prescriptions` keep their existing contracts.

- **Encounter chart** — `clinical/encounters/[encounterId]` now reads its own route
  parameter and shows the encounter, its notes, diagnoses and the patient's allergies,
  with a note form, a diagnosis form, an allergy form and a two-press complete action.
  Completing sends `record.version`; a completed visit hides every form and says a later
  change is an amendment. `vitest` 3 tests.
- **Weekly availability plan** — `appointments/availability` now offers the
  `schedule-plans` feature that had routes and no screen: create a plan
  (`visitMode`, `slotMinutes`, `bookingMode`, fee), add weekly rules
  (`weekday` Sunday-first, `HH:MM` hours, `capacity`, validity window), add a day off or
  extra hours, and generate the bookable slots (idempotent; reports how many were
  created). `vitest` 4 tests.
- **Prescription writing** — a signed prescription can now be written from a completed
  encounter (`POST /prescriptions` with `items[]`, max 20 lines), listed per patient and
  per workspace, opened at `prescriptions/[prescriptionId]`, and cancelled with
  `reasonCode: status_change`. The form is shown only after the visit is closed, because
  `StorePrescriptionRequest::checkAgainst` refuses an open encounter with 409. Known
  allergies from the same chart are repeated above the form.

Checks run: `pnpm typecheck` (clean), `eslint` on every changed file (clean),
`vitest run` for apps/provider (13 files, 65 tests passing). No browser run and no
PostgreSQL run; no new tests were written for the prescription slice at the owner's
request, so its request bodies are verified by typecheck only.

## Diagnostics provider screens, 20 December 2026 (workspace state)

The order → specimen → laboratory → report chain now has screens. No API or schema
change; every route was already served.

- **Orders** — `diagnostics/orders` places an order from the active test catalogue
  (`items[{testId}]`, max 20, priority routine/urgent/stat, optional clinical reason) and
  lists the workspace's orders. `diagnostics/orders/[orderId]` reads its own id, shows the
  items, takes a specimen per item, and cancels the order with `version` (two-press).
- **Specimens** — `diagnostics/specimens` runs the chain: collect → receive at the lab,
  reject or discard, plus the laboratory worklist (start → submit for review → complete).
- **Results** — `diagnostics/results` lists reports. The order detail carries the recorder:
  each value is posted as an observation first, then the report references the returned
  `observationIds`, because `StoreDiagnosticResultRequest` requires them. A final report
  answers the order; a preliminary one leaves it `ordered`.

Checks: `pnpm typecheck` and `eslint` clean on every changed file. No tests were written
(owner instruction) and no browser or PostgreSQL run was made, so the request bodies are
verified by typecheck only.

## Patient chart hub, 20 December 2026 (workspace state)

All ten `patients/[patientId]/*` provider pages were replaced. Three of them previously
rendered a generic board that ignored the patient in the URL, and the root page was a
redirect. Each page now reads `params.patientId`, renders `PatientChartHeader` with the real
patient (name, birth date, gender, access level) and the ten section links, and loads data
filtered by `workspaceId` + `patientId`.

New component: `features/patient-records/components/patient-chart.tsx`
(`PatientChartHeader`, `PatientOverview`, `PatientProfilePanel`, `PatientHealthPanel`,
`PatientTimelinePanel`, `PatientAccessPanel`, `PatientRecordList`, `patientChartApi`).

No API or schema change. The identifier list is masked to the last four digits, matching
`PatientIdentifierResource`; the access page mirrors the `access` value the server returns
(`self` / `consented` / `connected`) rather than asserting access of its own.

Checks: `pnpm typecheck` and `eslint` clean. No tests were written (owner instruction); no
browser or PostgreSQL run.

## Corrections across clinical entries, 20 December 2026 (workspace state)

`CorrectionPanel` + `AmendmentHistory` in `features/clinical-records/components/correction-panel.tsx`
make the documented amendment rule reachable from a screen for the first time. Wired into the
encounter chart (notes, diagnoses), the prescription detail and the diagnostic report cards.

Each correction posts to `POST /{resource}/{id}/amendments` with the `version` it read, one of the
six accepted reason codes and only the fields that changed, or `enteredInError: true` for a
whole-entry mistake behind a two-press confirm.

No API or schema change. Checks: `pnpm typecheck` and `eslint` clean. No tests (owner instruction).

## Front desk operations, 20 December 2026 (workspace state)

Seven `(facility-operations)` pages were placeholders. They now render
`features/facility-operations/components/front-desk.tsx`: wards, beds (assign / release /
close), admission requests (approve / decline / admit to a stay), inpatient stays (open,
discharge with a type), transfers (accept / decline / complete / cancel) and discharge
summaries (write, approve).

No API or schema change; every route used was already served under
`/api/v1/healthcare-operations`. The admission detail page now reads its own route
parameter instead of showing a list.

Checks: `pnpm typecheck` and `eslint` clean. No tests were written (owner instruction); no
browser run and no PostgreSQL run, so the request bodies are verified by typecheck only.

## Billing and payments, 20 December 2026 (workspace state)

Four finance pages that rendered placeholder boards now read the served finance API:
invoice list, invoice detail (items, issue, void), payments (list, intent, cancel) and a refund
request form. `apps/provider/src/features/finance/components/billing-workspace.tsx`.

The refund form replaces the fields the old board sent (`amount`, `reason`) with the ones
`StoreRefundRequest` actually validates (`amountMinor`, `currency`, `reasonCode`,
`idempotencyKey`), so refund creation is no longer rejected on every attempt.

Amounts are converted and rendered in minor units with no floating-point arithmetic.

Checks: `pnpm typecheck` and `eslint` clean. No tests (owner instruction); no browser run and no
PostgreSQL run.

## Registry recount, 20 December 2026

`php artisan route:list --json` was run (PHP 8.5.13, exit 0): 1132 routes, 1124 under
`/api/v1`. Against 1072 registry entries, 1056 match a live route and **16 do not**.
The full list and method are in `RECOUNT.md`.

This corrects two published figures: the tracker's "1058 / 1058 served" and
OPEN_GAPS' "342 active operations and 93 modules not fully served". Both documents were
updated in place.

Registering a route is not verifying behaviour. The 20-Dec slices, the provider screens
built on 20 Dec and the 19-Dec route slice still have no browser run and no PostgreSQL
run, and 768 registry operations remain `PENDING_CONTRACT_REVIEW`.

## Registry recount, closed 20 December 2026

`php artisan route:list --json` gives 1132 routes, 1124 under `/api/v1`. Of 1072 registry
entries, 14 are `REPLACED` by design, leaving **1058 active operations — all 1058 served,
0 unserved**.

Two registry entries (`SL-API-1050`, `SL-API-1052`) named a `{jobId}` path parameter where
the route registers `{id}`; the endpoints already existed and the registry paths were
corrected. The tracker's "1058 / 1058" was right; OPEN_GAPS' "342 unserved" was wrong by
two orders of magnitude and is corrected in place.

Registered is not verified: 768 operations remain `PENDING_CONTRACT_REVIEW`, and no browser
or PostgreSQL run backs the 20-Dec screens.

> Later on 20 December 2026 the remaining 90 served routes were registered as SL-API-1084 to SL-API-1173: registry entries 1173, active operations 1159, all served, 869 at `PENDING_CONTRACT_REVIEW` (RECOUNT.md, third addendum).

## Professional product, 20 December 2026 (workspace state)

`docs/product/products/PROFESSIONAL.md` is now a real specification: actors, credential and
publication state machines, the four refusals already enforced server-side, seven gaps and
four owner decisions, with the invariant that publication is not clinical privilege.

One S1 was fixed: `CredentialExpiry` warns a professional that a credential lapses within
60 days and that a lapse hides their public profile, because
`VerifiedProfessionalQuery::published()` filters on today's date and nothing notified them.
Wired into `practice/credentials`. No API or schema change.

Checks: `pnpm typecheck` and `eslint` clean. No tests (owner instruction); no browser run, so
the panel's rendering is unverified against a live API.

## Structure product, 20 December 2026 (workspace state)

`docs/product/products/STRUCTURE.md` is now a real specification: actors, the
organization/membership/invitation state machines, the served routes behind each move, and
seven gaps with four owner decisions.

Two of its acceptance clauses were checked against source. **Self-approval is already
blocked** — `VerificationService::decide()` refuses a reviewer who requested the decision
(403). **Suspension had no control at all**, and now does:
`OrganizationLifecycle` on the admin organization page calls the served
`/suspend` and `/restore` routes, requires one of the seven accepted reason codes, and warns
that workspaces stop serving without any clinical history being deleted.

No API or schema change. Checks: `pnpm typecheck` and `eslint` clean. No tests (owner
instruction); no browser run.

## Provider production build, 20 December 2026 (verified)

`pnpm build` in `apps/provider` now succeeds: Turbopack compiled, the TypeScript step
finished with no diagnostics, and the seven static pages were generated.

Two defects were fixed, in this order:

1. **Server/client boundary leak (the reported error).** The `clinical-records` barrel
   re-exported the server component `WorkspaceClinicalRecords`; four client components
   pulled it in transitively. Export removed, `import "server-only"` added to the
   component, three server pages rewired to the component path. Graph audit: 227 client
   files in provider, 0 violations; 0 across admin (130), portal (53), web (21),
   account (49).
2. **Stale build cache.** After the leak was fixed the build failed at TS2307 on an
   untracked, present, self-consistent module. Package-level `tsc` was clean; clearing
   `apps/provider/.next` resolved it.

Not verified: a browser run of any screen. The build proves compilation, not behaviour.

## Access product, 20 December 2026 (workspace state)

`docs/product/products/ACCESS.md` is now a real specification: actors, the
booking/order/reservation/review state machines, the measured 40-route inventory, the
verified 16-page public projection layer, five gaps and four owner decisions.

`AvailabilityNote` now states on `/professionals` and `/specialties` that an availability
window is capacity and not an appointment — the product doc's middle acceptance clause,
which had no representation in copy.

**Finding recorded rather than papered over:** review moderation cannot be built yet.
Reports can be created and decided, but nothing lists them and `ReviewResource` carries no
report id, so no UI can obtain the `reportId` that `uphold`/`dismiss` require. The missing
list route is the blocker, not the screen.

Checks: `pnpm typecheck` and `eslint` clean in `apps/web`. No tests (owner instruction); no
browser run, so the note's rendering is unverified against a live build.

## Health product, 20 December 2026 (workspace state)

`docs/product/products/HEALTH.md` is now a real specification: actors, the
clinician-verified / patient-entered / device / external provenance model, the measured
34-route inventory, the 41-page portal surface, five gaps and four owner decisions.

`MeasurementCard` now states how each reading was obtained — _recorded by you_ versus
_recorded by a clinician from what you reported_, and manual entry versus a named device —
using `source`, `deviceLabel` and `recordedByPatient`, all of which the API already served
and the card ignored.

**Finding recorded rather than papered over:** a patient-authored clinical record cannot be
represented. `PatientRecord.source_kind` accepts only `clinician` and `external_system`, and
`CreatePatientRecord` hardcodes `clinician`, so patient entry into the record layer would be
a false clinical attestation. Latent until patient entry ships; needs a third enum value.

Checks: `pnpm typecheck` and `eslint` clean in `apps/portal`. No tests (owner instruction);
no browser run, so the provenance line is unverified against a live API.

## Care product, 20 December 2026 (workspace state)

`docs/product/products/CARE.md` is now a real specification: actors, the programme /
enrolment / episode / visit / task / escalation / transition state machines, the measured
123-route inventory with the request rules that matter (`version` on episode status change,
`endReasonCode` on withdrawal), the 18-screen provider surface, six gaps and four decisions.

`CareBoard` could always perform lifecycle actions; **no view ever told it to**. Actions are
now declared on eight boards: escalations (acknowledge, resolve), tasks (complete, cancel),
visits (start, complete, miss), medication support (take, miss, skip), programmes (activate,
close), episodes (activate, hold, complete), enrolment (complete) and transitions (accept,
decline, complete). `version` is sent automatically from the row.

Checks: `pnpm typecheck` and `eslint` clean in `apps/provider`. No tests (owner instruction);
no browser run, so no action has been seen firing against a live API. Every action's
legality was inferred from the served route and its request rules, not observed.

## Provider product, 20 December 2026 (workspace state)

`docs/product/products/PROVIDER.md` is now a real specification: actors, the server-side
access gate, a full reading of `SignClinicalRecord`'s five guarantees, five gaps and four
owner decisions.

`DischargeView` can now approve a pending summary via the served
`/discharge-management/{id}/approve` route — previously `approved` was a state the screen
filtered on but nothing could produce.

**Two gaps traced to the API rather than papered over.** Signing is reachable from only one
generic records table and not from the encounter chart (P-01); and no route lists signatures
(P-02), so signed history cannot be rendered at all until a `GET …/signatures` exists. No
signature UI was built against a shape that does not exist.

Checks: `pnpm typecheck` and `eslint` clean in `apps/provider`. No tests (owner instruction);
no browser run, so the approve action is unverified against a live API.

## Connect product, 20 December 2026 (workspace state)

`docs/product/products/CONNECT.md` is now a real specification: actors, the 42-route
inventory with its lifecycle verbs, the national connector's disabled-by-configuration
posture, five gaps and four decisions.

`ShrConnectorView` on the admin FHIR page now shows whether the outbound Shared Health
Record connector is enabled, whether an endpoint is configured, and which implementation
guide it targets (`bd.fhir.core 0.2.0`), plus the submission list with digest, attempts and
failure detail, and retry for failures. Nothing was invented: an operator can now tell a
deliberate shutdown from a broken integration.

**CO-02 flagged, not touched:** whether `patient-matching/{id}/review` can merge two
patients is unverified. No merge UI was built. The spec recommends link-only.

Checks: `pnpm typecheck` and `eslint` clean in `apps/admin`. No tests (owner instruction);
no browser run, so the panel is unverified against a live API.

## Finance product, 20 December 2026 (workspace state)

`docs/product/products/FINANCE.md` is now a real specification: actors, the billing /
invoice / payment / refund / settlement state machines, the served route inventory, 30
finance screens, five gaps and five decisions.

Two findings, both measured:

1. **No payment can complete.** Payment intents return a record with no gateway redirect;
   no gateway client exists. Confirmation arrives only as a signed, time-bounded callback,
   and the webhook secret is empty by default. Blocked on owner decision **D2**.
2. **Refunds had no ceiling** — the one place in the platform where a bug is denominated in
   money. `CreateRefund` now locks the payment, refuses a refund on money not received,
   refuses zero, and refuses any refund beyond the payment's remaining balance, with a
   currency match. `approve` and `decline` are now on the refunds board.

Checks: `php -l` on the changed action and `pnpm typecheck` / `eslint` in `apps/provider`.
No tests (owner instruction); no browser run. The refund guard's behaviour under concurrent
requests was reasoned from the lock, not observed.

The same two missing verbs were added to the admin refunds board, so both apps offer
approve, decline and complete over the served routes.

## Supply product, 20 December 2026 (workspace state)

`docs/product/products/SUPPLY.md` is now a real specification: actors, the supplier /
batch / requisition / purchase-order / receipt / transfer / distribution / recall state
machines, the served route inventory, measured board coverage, eight gaps and four
decisions.

The recall board — a patient-safety control — now works: creation with a validated severity
picker, the real `active | closed` vocabulary, and the served `close` verb. Previously a
recall could not be raised and could never be closed.

Four more boards gained their served verbs: receiving, distribution, transfers, returns.
Ten of fifteen boards previously had no actions at all.

Checks: `pnpm typecheck` and `eslint` clean in `apps/provider`. No tests (owner instruction);
no browser run. No recall was exercised end to end, so the automatic-quarantine behaviour
proposed as SU-D1 does not exist yet — the spec states it as a decision, not a feature.

## Professional card crash, 20 December 2026

Fixed the `TypeError` on `/professionals`. Consumers no longer trust a required
`practices` field: `professional-card.tsx` and `professional-details.tsx` both read it
defensively, so a payload without it renders no place instead of throwing.

Verified: `pnpm typecheck` exit `0` and `eslint` clean in `apps/web`.

Unverified: the root cause at runtime. The discovery controller and resource as read do emit
`practices`; a response without it therefore suggests a stale API process, which was not
confirmed. No browser run was made and no request was issued.

### Root cause confirmed after the first fix: the running API is stale

A live request to the API that the app actually calls settled it:

```
GET /api/v1/discovery/professionals?perPage=1  →  HTTP 200
keys: bio, id, name, nextAvailableAt, photoUrl, practiceSinceYear,
      professionCode, publicGender, qualificationsSummary, slug,
      specialties, verified
```

`practices`, `feeFrom`, `visitModes` and `languages` are **all absent from the live
response**, while the repository's `PublicProfessionalResource` emits every one of them. So
the process serving the app predates that resource — a stale backend, not a code defect in
the contract.

The first fix guarded only `practices`, which the evidence shows would have moved the crash
to the next line (`visitModes.map`). Both lists are now guarded in both components, so the
card degrades to "no place, no modes" and renders.

Still required, and not something a guard can do: **restart the API** so it serves current
code. Until then the directory silently shows less than it holds.

`languages` was read unguarded at `professional-details.tsx:88` and is also absent from the
live payload; it is now guarded as well. `specialties` is present live, so it is left typed
and unguarded.
