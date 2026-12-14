# SwasthoLink — Full Project Route Registry

**Historical full-project reference:** not the MVP runtime inventory or a deployment requirement. Use the corresponding MVP document and actual source for current implementation.

Revision: 2026-12-14 | Status: proposed route contract + static source inventory; not a runtime route list.

Sources: PROJECT_IDEA.md, MVP_SCOPE.md, swastholink-mvp-complete-structure.zip (current MVP), swastholink-complete-full-and-mvp.zip (historical full scaffold and full-inventory.json). No repository code changed. Full scaffold is not an approved replacement for the current MVP.

## 1. Topology and routing rules

| Surface  | Proposed origin                  | Purpose         |
| -------- | -------------------------------- | --------------- |
| web      | https://swastholink.com          | Next.js pages   |
| account  | https://account.swastholink.com  | Next.js pages   |
| portal   | https://portal.swastholink.com   | Next.js pages   |
| provider | https://provider.swastholink.com | Next.js pages   |
| admin    | https://admin.swastholink.com    | Next.js pages   |
| API      | https://api.swastholink.com      | Laravel /api/v1 |
| AI       | Private service origin           | FastAPI /v1     |

Full-project origins below are historical illustrative topology; the active MVP uses the single origin `https://swastholink.vercel.app` with application mounts. See MVP_ROUTES.md for active routing. Origins are illustrative, not verified DNS. No locale prefix, developer app, or n8n. Next.js route groups are omitted from URLs. `[param]` is App Router notation; `{param}` is API notation. Pages use GET navigation (HEAD handled by framework where supported); form actions call API methods, not POST page URLs. All paths below are relative to their own origin.

## 2. Application route inventory

MVP source page paths are verified by archive filename only. Full registry unions the historical full scaffold and current MVP; a source file does not prove usable UI or authorization. P0 candidate is a recommendation, not a commitment that every screen is needed in the demo.

### Web — 30 page paths

| Method | URL                                        | Access target | Priority / scope | Source file                                                                     |
| ------ | ------------------------------------------ | ------------- | ---------------- | ------------------------------------------------------------------------------- |
| GET    | `/`                                        | Public        | MVP P0 candidate | `apps/web/src/app/(marketing)/page.tsx`                                         |
| GET    | `/about`                                   | Public        | MVP P1           | `apps/web/src/app/(marketing)/about/page.tsx`                                   |
| GET    | `/careers`                                 | Public        | Full only        | `swastholink-complete/apps/web/src/app/(marketing)/careers/page.tsx`            |
| GET    | `/careers/[slug]`                          | Public        | Full only        | `swastholink-complete/apps/web/src/app/(marketing)/careers/[slug]/page.tsx`     |
| GET    | `/contact`                                 | Public        | MVP P1           | `apps/web/src/app/(marketing)/contact/page.tsx`                                 |
| GET    | `/cookies`                                 | Public        | Full only        | `swastholink-complete/apps/web/src/app/(legal)/cookies/page.tsx`                |
| GET    | `/faq`                                     | Public        | MVP P1           | `apps/web/src/app/(marketing)/faq/page.tsx`                                     |
| GET    | `/help`                                    | Public        | Full only        | `swastholink-complete/apps/web/src/app/(marketing)/help/page.tsx`               |
| GET    | `/help/[slug]`                             | Public        | Full only        | `swastholink-complete/apps/web/src/app/(marketing)/help/[slug]/page.tsx`        |
| GET    | `/how-it-works`                            | Public        | MVP P1           | `apps/web/src/app/(marketing)/how-it-works/page.tsx`                            |
| GET    | `/news`                                    | Public        | Full only        | `swastholink-complete/apps/web/src/app/(marketing)/news/page.tsx`               |
| GET    | `/news/[slug]`                             | Public        | Full only        | `swastholink-complete/apps/web/src/app/(marketing)/news/[slug]/page.tsx`        |
| GET    | `/organizations`                           | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/organizations/page.tsx`                           |
| GET    | `/organizations/[organizationType]`        | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/organizations/[organizationType]/page.tsx`        |
| GET    | `/organizations/[organizationType]/[slug]` | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/organizations/[organizationType]/[slug]/page.tsx` |
| GET    | `/packages`                                | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/packages/page.tsx`                                |
| GET    | `/packages/[slug]`                         | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/packages/[slug]/page.tsx`                         |
| GET    | `/partners`                                | Public        | MVP P1           | `apps/web/src/app/(marketing)/partners/page.tsx`                                |
| GET    | `/privacy`                                 | Public        | MVP P0 candidate | `apps/web/src/app/(legal)/privacy/page.tsx`                                     |
| GET    | `/professionals`                           | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/professionals/page.tsx`                           |
| GET    | `/professionals/[profession]`              | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/professionals/[profession]/page.tsx`              |
| GET    | `/professionals/[profession]/[slug]`       | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/professionals/[profession]/[slug]/page.tsx`       |
| GET    | `/search`                                  | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/search/page.tsx`                                  |
| GET    | `/services`                                | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/services/page.tsx`                                |
| GET    | `/services/[slug]`                         | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/services/[slug]/page.tsx`                         |
| GET    | `/specialties`                             | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/specialties/page.tsx`                             |
| GET    | `/specialties/[slug]`                      | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/specialties/[slug]/page.tsx`                      |
| GET    | `/terms`                                   | Public        | MVP P0 candidate | `apps/web/src/app/(legal)/terms/page.tsx`                                       |
| GET    | `/tests`                                   | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/tests/page.tsx`                                   |
| GET    | `/tests/[slug]`                            | Public        | MVP P0 candidate | `apps/web/src/app/(discovery)/tests/[slug]/page.tsx`                            |

### Account — 39 page paths

| Method | URL                        | Access target                       | Priority / scope | Source file                                                                            |
| ------ | -------------------------- | ----------------------------------- | ---------------- | -------------------------------------------------------------------------------------- |
| GET    | `/`                        | Own identity / session              | MVP P0 candidate | `apps/account/src/app/page.tsx`                                                        |
| GET    | `/access`                  | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(account)/access/page.tsx`                  |
| GET    | `/connected-apps`          | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(account)/connected-apps/page.tsx`          |
| GET    | `/forgot-password`         | Guest / challenge or callback token | MVP P0 candidate | `apps/account/src/app/(auth)/forgot-password/page.tsx`                                 |
| GET    | `/identity`                | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(account)/identity/page.tsx`                                     |
| GET    | `/invitations`             | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(account)/invitations/page.tsx`             |
| GET    | `/login`                   | Guest / challenge or callback token | MVP P0 candidate | `apps/account/src/app/(auth)/login/page.tsx`                                           |
| GET    | `/memberships`             | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(account)/memberships/page.tsx`                                  |
| GET    | `/mfa`                     | Guest / challenge or callback token | Full only        | `swastholink-complete/apps/account/src/app/(auth)/mfa/page.tsx`                        |
| GET    | `/notifications`           | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(account)/notifications/page.tsx`           |
| GET    | `/onboarding/account-type` | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(onboarding)/onboarding/account-type/page.tsx`                   |
| GET    | `/onboarding/complete`     | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(onboarding)/onboarding/complete/page.tsx`                       |
| GET    | `/onboarding/identity`     | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(onboarding)/onboarding/identity/page.tsx`  |
| GET    | `/onboarding/organization` | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(onboarding)/onboarding/organization/page.tsx`                   |
| GET    | `/onboarding/patient`      | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(onboarding)/onboarding/patient/page.tsx`                        |
| GET    | `/onboarding/professional` | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(onboarding)/onboarding/professional/page.tsx`                   |
| GET    | `/onboarding/provider`     | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(onboarding)/onboarding/provider/page.tsx`  |
| GET    | `/organizations`           | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(account)/organizations/page.tsx`                                |
| GET    | `/overview`                | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(account)/overview/page.tsx`                                     |
| GET    | `/participation`           | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(account)/participation/page.tsx`                                |
| GET    | `/preferences`             | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(account)/preferences/page.tsx`             |
| GET    | `/privacy`                 | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(account)/privacy/page.tsx`                 |
| GET    | `/profile`                 | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(account)/profile/page.tsx`                                      |
| GET    | `/register`                | Guest / challenge or callback token | MVP P0 candidate | `apps/account/src/app/(auth)/register/page.tsx`                                        |
| GET    | `/reset-password`          | Guest / challenge or callback token | MVP P0 candidate | `apps/account/src/app/(auth)/reset-password/page.tsx`                                  |
| GET    | `/security`                | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(security)/security/page.tsx`               |
| GET    | `/security/activity`       | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(security)/security/activity/page.tsx`      |
| GET    | `/security/authenticator`  | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(security)/security/authenticator/page.tsx` |
| GET    | `/security/backup-codes`   | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(security)/security/backup-codes/page.tsx`  |
| GET    | `/security/devices`        | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(security)/security/devices/page.tsx`       |
| GET    | `/security/mfa`            | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(security)/security/mfa/page.tsx`           |
| GET    | `/security/password`       | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(security)/security/password/page.tsx`                           |
| GET    | `/security/recovery`       | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(security)/security/recovery/page.tsx`      |
| GET    | `/security/sessions`       | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(security)/security/sessions/page.tsx`                           |
| GET    | `/verification`            | Own identity / session              | MVP P0 candidate | `apps/account/src/app/(account)/verification/page.tsx`                                 |
| GET    | `/verify-email`            | Guest / challenge or callback token | MVP P0 candidate | `apps/account/src/app/(auth)/verify-email/page.tsx`                                    |
| GET    | `/verify-otp`              | Guest / challenge or callback token | Full only        | `swastholink-complete/apps/account/src/app/(auth)/verify-otp/page.tsx`                 |
| GET    | `/verify-phone`            | Guest / challenge or callback token | Full only        | `swastholink-complete/apps/account/src/app/(auth)/verify-phone/page.tsx`               |
| GET    | `/welcome`                 | Own identity / session              | Full only        | `swastholink-complete/apps/account/src/app/(onboarding)/welcome/page.tsx`              |

### Portal — 94 page paths

| Method | URL                                       | Access target                           | Priority / scope    | Source file                                                                                          |
| ------ | ----------------------------------------- | --------------------------------------- | ------------------- | ---------------------------------------------------------------------------------------------------- |
| GET    | `/`                                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/page.tsx`                                                                       |
| GET    | `/appointments`                           | Patient / delegated scope               | MVP v1.2 — approved | `apps/portal/src/app/(patient)/appointments/page.tsx`                                                |
| GET    | `/appointments/[appointmentId]`           | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/appointments/[appointmentId]/page.tsx`                                |
| GET    | `/appointments/book`                      | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/appointments/book/page.tsx`                                           |
| GET    | `/appointments/past`                      | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/appointments/past/page.tsx`                                           |
| GET    | `/appointments/upcoming`                  | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/appointments/upcoming/page.tsx`                                       |
| GET    | `/billing`                                | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/billing/page.tsx`                                |
| GET    | `/billing/invoices`                       | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/billing/invoices/page.tsx`                       |
| GET    | `/billing/invoices/[invoiceId]`           | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/billing/invoices/[invoiceId]/page.tsx`           |
| GET    | `/bookings`                               | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/bookings/page.tsx`                               |
| GET    | `/bookings/[bookingId]`                   | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/bookings/[bookingId]/page.tsx`                   |
| GET    | `/bookings/new`                           | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/bookings/new/page.tsx`                           |
| GET    | `/consultations`                          | Patient / delegated scope               | MVP v1.2 — approved | `apps/portal/src/app/(patient)/consultations/page.tsx`                                               |
| GET    | `/consultations/[consultationId]`         | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/consultations/[consultationId]/page.tsx`                              |
| GET    | `/consultations/[consultationId]/session` | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/consultations/[consultationId]/session/page.tsx` |
| GET    | `/dashboard`                              | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/dashboard/page.tsx`                                                   |
| GET    | `/documents`                              | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/documents/page.tsx`                                                   |
| GET    | `/documents/[documentId]`                 | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/documents/[documentId]/page.tsx`                                      |
| GET    | `/documents/upload`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/documents/upload/page.tsx`                                            |
| GET    | `/emergency`                              | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(emergency)/emergency/page.tsx`                            |
| GET    | `/emergency/[requestId]`                  | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(emergency)/emergency/[requestId]/page.tsx`                |
| GET    | `/family`                                 | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/family/page.tsx`                                 |
| GET    | `/family/access`                          | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/family/access/page.tsx`                                               |
| GET    | `/family/add`                             | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/family/add/page.tsx`                                                  |
| GET    | `/family/invitations`                     | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/family/invitations/page.tsx`                     |
| GET    | `/family/members`                         | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/family/members/page.tsx`                                              |
| GET    | `/family/members/[memberId]`              | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/family/members/[memberId]/page.tsx`                                   |
| GET    | `/health`                                 | Patient / delegated scope               | MVP v1.2 — approved | `apps/portal/src/app/(patient)/health/page.tsx`                                                      |
| GET    | `/health-tracking`                        | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health-tracking/page.tsx`                        |
| GET    | `/health-tracking/maternal`               | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health-tracking/maternal/page.tsx`               |
| GET    | `/health-tracking/maternal/[episodeId]`   | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health-tracking/maternal/[episodeId]/page.tsx`   |
| GET    | `/health-tracking/monitoring`             | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health-tracking/monitoring/page.tsx`             |
| GET    | `/health-tracking/monitoring/[metricId]`  | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health-tracking/monitoring/[metricId]/page.tsx`  |
| GET    | `/health-tracking/preventive`             | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health-tracking/preventive/page.tsx`             |
| GET    | `/health/allergies`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/allergies/page.tsx`                                            |
| GET    | `/health/care-plans`                      | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/care-plans/page.tsx`                      |
| GET    | `/health/care-plans/[carePlanId]`         | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/care-plans/[carePlanId]/page.tsx`         |
| GET    | `/health/conditions`                      | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/conditions/page.tsx`                      |
| GET    | `/health/diagnoses`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/diagnoses/page.tsx`                                            |
| GET    | `/health/diagnostics`                     | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/diagnostics/page.tsx`                                          |
| GET    | `/health/diagnostics/[diagnosticId]`      | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/diagnostics/[diagnosticId]/page.tsx`      |
| GET    | `/health/documents`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/documents/page.tsx`                                            |
| GET    | `/health/graph`                           | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/graph/page.tsx`                                                |
| GET    | `/health/imaging`                         | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/imaging/page.tsx`                         |
| GET    | `/health/immunizations`                   | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/immunizations/page.tsx`                   |
| GET    | `/health/lab-reports`                     | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/lab-reports/page.tsx`                                          |
| GET    | `/health/lab-reports/[reportId]`          | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/lab-reports/[reportId]/page.tsx`                               |
| GET    | `/health/medical-history`                 | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/medical-history/page.tsx`                                      |
| GET    | `/health/medications`                     | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/medications/page.tsx`                     |
| GET    | `/health/medications/[medicationId]`      | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/medications/[medicationId]/page.tsx`      |
| GET    | `/health/overview`                        | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/overview/page.tsx`                                             |
| GET    | `/health/passport`                        | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/passport/page.tsx`                                             |
| GET    | `/health/prescriptions`                   | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/health/prescriptions/page.tsx`                                        |
| GET    | `/health/prescriptions/[prescriptionId]`  | Patient / delegated scope               | MVP P1              | `apps/portal/src/app/(patient)/health/prescriptions/[prescriptionId]/page.tsx`                       |
| GET    | `/health/procedures`                      | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/health/procedures/page.tsx`                      |
| GET    | `/health/records`                         | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/records/page.tsx`                                              |
| GET    | `/health/records/[recordId]`              | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/records/[recordId]/page.tsx`                                   |
| GET    | `/health/timeline`                        | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/timeline/page.tsx`                                             |
| GET    | `/health/vitals`                          | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/health/vitals/page.tsx`                                               |
| GET    | `/healthcare`                             | Patient / delegated scope               | MVP v1.2 — approved | `apps/portal/src/app/(patient)/healthcare/page.tsx`                                                  |
| GET    | `/healthcare/organizations`               | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/healthcare/organizations/page.tsx`                                    |
| GET    | `/healthcare/packages`                    | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/healthcare/packages/page.tsx`                                         |
| GET    | `/healthcare/professionals`               | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/healthcare/professionals/page.tsx`                                    |
| GET    | `/healthcare/services`                    | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/healthcare/services/page.tsx`                                         |
| GET    | `/healthcare/specialties`                 | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/healthcare/specialties/page.tsx`                                      |
| GET    | `/healthcare/telemedicine`                | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/healthcare/telemedicine/page.tsx`                |
| GET    | `/healthcare/tests`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/healthcare/tests/page.tsx`                                            |
| GET    | `/intelligence`                           | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/intelligence/page.tsx`                                                |
| GET    | `/intelligence/[conversationId]`          | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/intelligence/[conversationId]/page.tsx`          |
| GET    | `/intelligence/assistant`                 | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/intelligence/assistant/page.tsx`                                      |
| GET    | `/intelligence/report-analysis`           | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/intelligence/report-analysis/page.tsx`                                |
| GET    | `/messages`                               | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/messages/page.tsx`                               |
| GET    | `/messages/[conversationId]`              | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/messages/[conversationId]/page.tsx`              |
| GET    | `/notifications`                          | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/notifications/page.tsx`                          |
| GET    | `/orders`                                 | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/orders/page.tsx`                                 |
| GET    | `/orders/[orderId]`                       | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/orders/[orderId]/page.tsx`                       |
| GET    | `/payments`                               | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/payments/page.tsx`                               |
| GET    | `/payments/[paymentId]`                   | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/payments/[paymentId]/page.tsx`                   |
| GET    | `/providers`                              | Patient / delegated scope               | MVP v1.2 — approved | `apps/portal/src/app/(patient)/providers/page.tsx`                                                   |
| GET    | `/providers/[connectionId]`               | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/providers/[connectionId]/page.tsx`                                    |
| GET    | `/providers/connect`                      | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/providers/connect/page.tsx`                                           |
| GET    | `/providers/connected`                    | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/providers/connected/page.tsx`                                         |
| GET    | `/providers/requests`                     | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/providers/requests/page.tsx`                                          |
| GET    | `/settings`                               | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/settings/page.tsx`                               |
| GET    | `/settings/access`                        | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/settings/access/page.tsx`                                             |
| GET    | `/settings/access/[grantId]`              | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/settings/access/[grantId]/page.tsx`              |
| GET    | `/settings/consent`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/settings/consent/page.tsx`                                            |
| GET    | `/settings/notifications`                 | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/settings/notifications/page.tsx`                 |
| GET    | `/settings/privacy`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/settings/privacy/page.tsx`                                            |
| GET    | `/settings/profile`                       | Patient / delegated scope               | MVP P0 candidate    | `apps/portal/src/app/(patient)/settings/profile/page.tsx`                                            |
| GET    | `/share`                                  | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(sharing)/share/page.tsx`                                  |
| GET    | `/share/[token]`                          | Share token + policy; no shared caching | MVP P0 candidate    | `apps/portal/src/app/(sharing)/share/[token]/page.tsx`                                               |
| GET    | `/support`                                | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/support/page.tsx`                                |
| GET    | `/support/[requestId]`                    | Patient / delegated scope               | Full only           | `swastholink-complete/apps/portal/src/app/(patient)/support/[requestId]/page.tsx`                    |

### Provider — 199 page paths

| Method | URL                                                         | Access target                     | Priority / scope    | Source file                                                                                                                     |
| ------ | ----------------------------------------------------------- | --------------------------------- | ------------------- | ------------------------------------------------------------------------------------------------------------------------------- |
| GET    | `/`                                                         | Identity / workspace entry        | MVP P0 candidate    | `apps/provider/src/app/page.tsx`                                                                                                |
| GET    | `/invitations`                                              | Identity / workspace entry        | Full only           | `swastholink-complete/apps/provider/src/app/(onboarding)/invitations/page.tsx`                                                  |
| GET    | `/join`                                                     | Identity / workspace entry        | MVP P0 candidate    | `apps/provider/src/app/(onboarding)/join/page.tsx`                                                                              |
| GET    | `/notifications`                                            | Identity / workspace entry        | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/notifications/page.tsx`                                                  |
| GET    | `/onboarding/organization`                                  | Identity / workspace entry        | MVP P0 candidate    | `apps/provider/src/app/(onboarding)/onboarding/organization/page.tsx`                                                           |
| GET    | `/onboarding/professional`                                  | Identity / workspace entry        | MVP P0 candidate    | `apps/provider/src/app/(onboarding)/onboarding/professional/page.tsx`                                                           |
| GET    | `/settings`                                                 | Identity / workspace entry        | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/settings/page.tsx`                                                       |
| GET    | `/w/[workspaceId]`                                          | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/page.tsx`                                                                     |
| GET    | `/w/[workspaceId]/admissions`                               | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/admissions/page.tsx`               |
| GET    | `/w/[workspaceId]/admissions/[admissionId]`                 | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/admissions/[admissionId]/page.tsx` |
| GET    | `/w/[workspaceId]/analytics`                                | Workspace membership + capability | MVP P2              | `apps/provider/src/app/(provider)/w/[workspaceId]/analytics/page.tsx`                                                           |
| GET    | `/w/[workspaceId]/appointments`                             | Workspace membership + capability | MVP v1.2 — approved | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/page.tsx`                                                        |
| GET    | `/w/[workspaceId]/appointments/[appointmentId]`             | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/[appointmentId]/page.tsx`                                        |
| GET    | `/w/[workspaceId]/appointments/availability`                | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/availability/page.tsx`                                           |
| GET    | `/w/[workspaceId]/appointments/calendar`                    | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/calendar/page.tsx`                                               |
| GET    | `/w/[workspaceId]/appointments/completed`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/appointments/completed/page.tsx`                         |
| GET    | `/w/[workspaceId]/appointments/requests`                    | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/requests/page.tsx`                                               |
| GET    | `/w/[workspaceId]/appointments/upcoming`                    | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/upcoming/page.tsx`                                               |
| GET    | `/w/[workspaceId]/availability`                             | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/availability/page.tsx`              |
| GET    | `/w/[workspaceId]/beds`                                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/beds/page.tsx`                     |
| GET    | `/w/[workspaceId]/billing`                                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/billing/page.tsx`                                        |
| GET    | `/w/[workspaceId]/billing/charges`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/billing/charges/page.tsx`                                |
| GET    | `/w/[workspaceId]/billing/estimates`                        | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/billing/estimates/page.tsx`                              |
| GET    | `/w/[workspaceId]/billing/invoices`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/billing/invoices/page.tsx`                               |
| GET    | `/w/[workspaceId]/billing/invoices/[invoiceId]`             | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/billing/invoices/[invoiceId]/page.tsx`                   |
| GET    | `/w/[workspaceId]/billing/pricing`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/billing/pricing/page.tsx`                                |
| GET    | `/w/[workspaceId]/blood-services`                           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/blood-services/page.tsx`                                 |
| GET    | `/w/[workspaceId]/bookings`                                 | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/bookings/page.tsx`                  |
| GET    | `/w/[workspaceId]/bookings/[bookingId]`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/bookings/[bookingId]/page.tsx`      |
| GET    | `/w/[workspaceId]/care`                                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/page.tsx`                                           |
| GET    | `/w/[workspaceId]/care/caregivers`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/caregivers/page.tsx`                                |
| GET    | `/w/[workspaceId]/care/enrollment`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/enrollment/page.tsx`                                |
| GET    | `/w/[workspaceId]/care/episodes`                            | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/episodes/page.tsx`                                  |
| GET    | `/w/[workspaceId]/care/episodes/[episodeId]`                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/episodes/[episodeId]/page.tsx`                      |
| GET    | `/w/[workspaceId]/care/escalations`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/escalations/page.tsx`                               |
| GET    | `/w/[workspaceId]/care/medication-support`                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/medication-support/page.tsx`                        |
| GET    | `/w/[workspaceId]/care/monitoring`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/monitoring/page.tsx`                                |
| GET    | `/w/[workspaceId]/care/patients`                            | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/patients/page.tsx`                                  |
| GET    | `/w/[workspaceId]/care/plans`                               | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/plans/page.tsx`                                     |
| GET    | `/w/[workspaceId]/care/plans/[carePlanId]`                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/plans/[carePlanId]/page.tsx`                        |
| GET    | `/w/[workspaceId]/care/programs`                            | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/programs/page.tsx`                                  |
| GET    | `/w/[workspaceId]/care/rehabilitation`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/rehabilitation/page.tsx`                            |
| GET    | `/w/[workspaceId]/care/tasks`                               | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/tasks/page.tsx`                                     |
| GET    | `/w/[workspaceId]/care/transitions`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/transitions/page.tsx`                               |
| GET    | `/w/[workspaceId]/care/visits`                              | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/care/visits/page.tsx`                                    |
| GET    | `/w/[workspaceId]/clinical`                                 | Workspace membership + capability | MVP v1.2 — approved | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/page.tsx`                                                            |
| GET    | `/w/[workspaceId]/clinical/allergies`                       | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/allergies/page.tsx`                                                  |
| GET    | `/w/[workspaceId]/clinical/care-plans`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/clinical/care-plans/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical/collaboration`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/clinical/collaboration/page.tsx`                         |
| GET    | `/w/[workspaceId]/clinical/conditions`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/clinical/conditions/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical/diagnoses`                       | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/diagnoses/page.tsx`                                                  |
| GET    | `/w/[workspaceId]/clinical/encounters`                      | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/page.tsx`                                                 |
| GET    | `/w/[workspaceId]/clinical/encounters/[encounterId]`        | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/[encounterId]/page.tsx`                                   |
| GET    | `/w/[workspaceId]/clinical/notes`                           | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/notes/page.tsx`                                                      |
| GET    | `/w/[workspaceId]/clinical/observations`                    | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/observations/page.tsx`                                               |
| GET    | `/w/[workspaceId]/clinical/procedures`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/clinical/procedures/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical/referrals`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/clinical/referrals/page.tsx`                             |
| GET    | `/w/[workspaceId]/critical-care`                            | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/critical-care/page.tsx`            |
| GET    | `/w/[workspaceId]/dashboard`                                | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/dashboard/page.tsx`                                                           |
| GET    | `/w/[workspaceId]/diagnostics`                              | Workspace membership + capability | MVP v1.2 — approved | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/page.tsx`                                                         |
| GET    | `/w/[workspaceId]/diagnostics/imaging`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/imaging/page.tsx`                            |
| GET    | `/w/[workspaceId]/diagnostics/laboratory`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/laboratory/page.tsx`                         |
| GET    | `/w/[workspaceId]/diagnostics/orders`                       | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/page.tsx`                                                  |
| GET    | `/w/[workspaceId]/diagnostics/orders/[orderId]`             | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/[orderId]/page.tsx`                                        |
| GET    | `/w/[workspaceId]/diagnostics/processing`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/processing/page.tsx`                         |
| GET    | `/w/[workspaceId]/diagnostics/reports`                      | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/reports/page.tsx`                                                 |
| GET    | `/w/[workspaceId]/diagnostics/results`                      | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/page.tsx`                                                 |
| GET    | `/w/[workspaceId]/diagnostics/results/[resultId]`           | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/[resultId]/page.tsx`                                      |
| GET    | `/w/[workspaceId]/diagnostics/specimens`                    | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/specimens/page.tsx`                          |
| GET    | `/w/[workspaceId]/discharge`                                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/discharge/page.tsx`                |
| GET    | `/w/[workspaceId]/documents`                                | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/documents/page.tsx`                                                           |
| GET    | `/w/[workspaceId]/documents/[documentId]`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/documents/[documentId]/page.tsx`                         |
| GET    | `/w/[workspaceId]/emergency`                                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/emergency/page.tsx`                |
| GET    | `/w/[workspaceId]/finance`                                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/page.tsx`                                        |
| GET    | `/w/[workspaceId]/finance/accounting`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/accounting/page.tsx`                             |
| GET    | `/w/[workspaceId]/finance/claims`                           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/claims/page.tsx`                                 |
| GET    | `/w/[workspaceId]/finance/compensation`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/compensation/page.tsx`                           |
| GET    | `/w/[workspaceId]/finance/coverage`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/coverage/page.tsx`                               |
| GET    | `/w/[workspaceId]/finance/ledgers`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/ledgers/page.tsx`                                |
| GET    | `/w/[workspaceId]/finance/payables`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/payables/page.tsx`                               |
| GET    | `/w/[workspaceId]/finance/payments`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/payments/page.tsx`                               |
| GET    | `/w/[workspaceId]/finance/receivables`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/receivables/page.tsx`                            |
| GET    | `/w/[workspaceId]/finance/reconciliation`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/reconciliation/page.tsx`                         |
| GET    | `/w/[workspaceId]/finance/refunds`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/refunds/page.tsx`                                |
| GET    | `/w/[workspaceId]/finance/settlements`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/finance/settlements/page.tsx`                            |
| GET    | `/w/[workspaceId]/fulfillment`                              | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/fulfillment/page.tsx`               |
| GET    | `/w/[workspaceId]/governance`                               | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/governance/page.tsx`                                     |
| GET    | `/w/[workspaceId]/inpatient`                                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/inpatient/page.tsx`                |
| GET    | `/w/[workspaceId]/integrations`                             | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/page.tsx`                                                        |
| GET    | `/w/[workspaceId]/integrations/connections`                 | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/page.tsx`                                            |
| GET    | `/w/[workspaceId]/integrations/connections/[connectionId]`  | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/[connectionId]/page.tsx`                             |
| GET    | `/w/[workspaceId]/integrations/exchanges`                   | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/page.tsx`                                              |
| GET    | `/w/[workspaceId]/integrations/exchanges/[exchangeId]`      | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/[exchangeId]/page.tsx`                                 |
| GET    | `/w/[workspaceId]/integrations/mappings`                    | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/integrations/mappings/page.tsx`                          |
| GET    | `/w/[workspaceId]/integrations/reconciliation`              | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/integrations/reconciliation/page.tsx`                    |
| GET    | `/w/[workspaceId]/integrations/synchronization`             | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/synchronization/page.tsx`                                        |
| GET    | `/w/[workspaceId]/integrations/systems`                     | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/systems/page.tsx`                                                |
| GET    | `/w/[workspaceId]/intelligence`                             | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/page.tsx`                                                        |
| GET    | `/w/[workspaceId]/intelligence/assistant`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/assistant/page.tsx`                         |
| GET    | `/w/[workspaceId]/intelligence/assistant/[conversationId]`  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/assistant/[conversationId]/page.tsx`        |
| GET    | `/w/[workspaceId]/intelligence/clinical-summary`            | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/clinical-summary/page.tsx`                                       |
| GET    | `/w/[workspaceId]/intelligence/history`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/history/page.tsx`                           |
| GET    | `/w/[workspaceId]/intelligence/knowledge`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/knowledge/page.tsx`                         |
| GET    | `/w/[workspaceId]/intelligence/tasks`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/tasks/page.tsx`                             |
| GET    | `/w/[workspaceId]/intelligence/workflows`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/workflows/page.tsx`                         |
| GET    | `/w/[workspaceId]/listings`                                 | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/listings/page.tsx`                  |
| GET    | `/w/[workspaceId]/listings/[listingId]`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/listings/[listingId]/page.tsx`      |
| GET    | `/w/[workspaceId]/messages`                                 | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/messages/page.tsx`                                       |
| GET    | `/w/[workspaceId]/messages/[conversationId]`                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/messages/[conversationId]/page.tsx`                      |
| GET    | `/w/[workspaceId]/nursing`                                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/nursing/page.tsx`                  |
| GET    | `/w/[workspaceId]/offerings`                                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/offerings/page.tsx`                 |
| GET    | `/w/[workspaceId]/offerings/[offeringId]`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/offerings/[offeringId]/page.tsx`    |
| GET    | `/w/[workspaceId]/orders`                                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/orders/page.tsx`                    |
| GET    | `/w/[workspaceId]/orders/[orderId]`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/orders/[orderId]/page.tsx`          |
| GET    | `/w/[workspaceId]/outpatient`                               | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/outpatient/page.tsx`               |
| GET    | `/w/[workspaceId]/patients`                                 | Workspace membership + capability | MVP v1.2 — approved | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/page.tsx`                                                            |
| GET    | `/w/[workspaceId]/patients/[patientId]`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/page.tsx`                           |
| GET    | `/w/[workspaceId]/patients/[patientId]/access`              | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/access/page.tsx`                                         |
| GET    | `/w/[workspaceId]/patients/[patientId]/care-plans`          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/care-plans/page.tsx`                |
| GET    | `/w/[workspaceId]/patients/[patientId]/diagnostics`         | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/diagnostics/page.tsx`                                    |
| GET    | `/w/[workspaceId]/patients/[patientId]/documents`           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/documents/page.tsx`                 |
| GET    | `/w/[workspaceId]/patients/[patientId]/encounters`          | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/encounters/page.tsx`                                     |
| GET    | `/w/[workspaceId]/patients/[patientId]/health-profile`      | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/health-profile/page.tsx`                                 |
| GET    | `/w/[workspaceId]/patients/[patientId]/prescriptions`       | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/prescriptions/page.tsx`                                  |
| GET    | `/w/[workspaceId]/patients/[patientId]/profile`             | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/profile/page.tsx`                                        |
| GET    | `/w/[workspaceId]/patients/[patientId]/timeline`            | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/timeline/page.tsx`                                       |
| GET    | `/w/[workspaceId]/patients/connect`                         | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/connect/page.tsx`                                                    |
| GET    | `/w/[workspaceId]/patients/directory`                       | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/directory/page.tsx`                                                  |
| GET    | `/w/[workspaceId]/patients/registration`                    | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/registration/page.tsx`                                               |
| GET    | `/w/[workspaceId]/patients/requests`                        | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/requests/page.tsx`                                                   |
| GET    | `/w/[workspaceId]/patients/search`                          | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/search/page.tsx`                                                     |
| GET    | `/w/[workspaceId]/pharmacy`                                 | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/page.tsx`                                       |
| GET    | `/w/[workspaceId]/pharmacy/catalog`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/catalog/page.tsx`                               |
| GET    | `/w/[workspaceId]/pharmacy/dispensing`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/dispensing/page.tsx`                            |
| GET    | `/w/[workspaceId]/pharmacy/inventory`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/inventory/page.tsx`                             |
| GET    | `/w/[workspaceId]/pharmacy/refills`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/refills/page.tsx`                               |
| GET    | `/w/[workspaceId]/practice`                                 | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/practice/page.tsx`                                       |
| GET    | `/w/[workspaceId]/practice/credentials`                     | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/credentials/page.tsx`                                                |
| GET    | `/w/[workspaceId]/practice/profile`                         | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/profile/page.tsx`                                                    |
| GET    | `/w/[workspaceId]/practice/schedule`                        | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/schedule/page.tsx`                                                   |
| GET    | `/w/[workspaceId]/practice/specialties`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/practice/specialties/page.tsx`                           |
| GET    | `/w/[workspaceId]/prescriptions`                            | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/page.tsx`                                                       |
| GET    | `/w/[workspaceId]/prescriptions/[prescriptionId]`           | Workspace membership + capability | MVP P1              | `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/[prescriptionId]/page.tsx`                                      |
| GET    | `/w/[workspaceId]/promotions`                               | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/promotions/page.tsx`                |
| GET    | `/w/[workspaceId]/quality`                                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/quality/page.tsx`                                        |
| GET    | `/w/[workspaceId]/queues`                                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/queues/page.tsx`                   |
| GET    | `/w/[workspaceId]/reports`                                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/reports/page.tsx`                                        |
| GET    | `/w/[workspaceId]/reservations`                             | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/reservations/page.tsx`              |
| GET    | `/w/[workspaceId]/response`                                 | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/page.tsx`                                       |
| GET    | `/w/[workspaceId]/response/active-responses`                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/active-responses/page.tsx`                      |
| GET    | `/w/[workspaceId]/response/assignments`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/assignments/page.tsx`                           |
| GET    | `/w/[workspaceId]/response/coverage`                        | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/coverage/page.tsx`                              |
| GET    | `/w/[workspaceId]/response/dispatch`                        | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/dispatch/page.tsx`                              |
| GET    | `/w/[workspaceId]/response/fleet`                           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/fleet/page.tsx`                                 |
| GET    | `/w/[workspaceId]/response/handovers`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/handovers/page.tsx`                             |
| GET    | `/w/[workspaceId]/response/incidents`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/incidents/page.tsx`                             |
| GET    | `/w/[workspaceId]/response/medical-transfers`               | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/medical-transfers/page.tsx`                     |
| GET    | `/w/[workspaceId]/response/prehospital`                     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/prehospital/page.tsx`                           |
| GET    | `/w/[workspaceId]/response/readiness`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/readiness/page.tsx`                             |
| GET    | `/w/[workspaceId]/response/requests`                        | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/requests/page.tsx`                              |
| GET    | `/w/[workspaceId]/response/requests/[requestId]`            | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/requests/[requestId]/page.tsx`                  |
| GET    | `/w/[workspaceId]/response/responders`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/responders/page.tsx`                            |
| GET    | `/w/[workspaceId]/response/transportation`                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/response/transportation/page.tsx`                        |
| GET    | `/w/[workspaceId]/reviews`                                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/reviews/page.tsx`                   |
| GET    | `/w/[workspaceId]/safety`                                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/safety/page.tsx`                                         |
| GET    | `/w/[workspaceId]/settings`                                 | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/settings/page.tsx`                                                            |
| GET    | `/w/[workspaceId]/supply`                                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/page.tsx`                                         |
| GET    | `/w/[workspaceId]/supply/batches`                           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/batches/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/catalog`                           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/catalog/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/distribution`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/distribution/page.tsx`                            |
| GET    | `/w/[workspaceId]/supply/inventory`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/inventory/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/procurement`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/procurement/page.tsx`                             |
| GET    | `/w/[workspaceId]/supply/purchase-orders`                   | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/purchase-orders/page.tsx`                         |
| GET    | `/w/[workspaceId]/supply/purchase-orders/[purchaseOrderId]` | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/purchase-orders/[purchaseOrderId]/page.tsx`       |
| GET    | `/w/[workspaceId]/supply/recalls`                           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/recalls/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/receiving`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/receiving/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/requisitions`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/requisitions/page.tsx`                            |
| GET    | `/w/[workspaceId]/supply/returns`                           | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/returns/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/suppliers`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/suppliers/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/transfers`                         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/transfers/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/warehouses`                        | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/supply/warehouses/page.tsx`                              |
| GET    | `/w/[workspaceId]/telemedicine`                             | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/page.tsx`                                   |
| GET    | `/w/[workspaceId]/telemedicine/[consultationId]`            | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/[consultationId]/page.tsx`                  |
| GET    | `/w/[workspaceId]/telemedicine/[consultationId]/session`    | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/[consultationId]/session/page.tsx`          |
| GET    | `/w/[workspaceId]/theatre`                                  | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/theatre/page.tsx`                  |
| GET    | `/w/[workspaceId]/transfers`                                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/transfers/page.tsx`                |
| GET    | `/w/[workspaceId]/wards`                                    | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/wards/page.tsx`                    |
| GET    | `/w/[workspaceId]/workspace`                                | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/page.tsx`                                      |
| GET    | `/w/[workspaceId]/workspace/departments`                    | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/departments/page.tsx`                          |
| GET    | `/w/[workspaceId]/workspace/departments/[departmentId]`     | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/departments/[departmentId]/page.tsx`           |
| GET    | `/w/[workspaceId]/workspace/locations`                      | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/page.tsx`                                                 |
| GET    | `/w/[workspaceId]/workspace/locations/[locationId]`         | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/[locationId]/page.tsx`               |
| GET    | `/w/[workspaceId]/workspace/members`                        | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/page.tsx`                                                   |
| GET    | `/w/[workspaceId]/workspace/members/[memberId]`             | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/[memberId]/page.tsx`                   |
| GET    | `/w/[workspaceId]/workspace/profile`                        | Workspace membership + capability | MVP P0 candidate    | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/profile/page.tsx`                                                   |
| GET    | `/w/[workspaceId]/workspace/resources`                      | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/resources/page.tsx`                            |
| GET    | `/w/[workspaceId]/workspace/roles`                          | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/roles/page.tsx`                                |
| GET    | `/w/[workspaceId]/workspace/services`                       | Workspace membership + capability | Full only           | `swastholink-complete/apps/provider/src/app/(provider)/w/[workspaceId]/workspace/services/page.tsx`                             |
| GET    | `/workspaces`                                               | Identity / workspace entry        | MVP P0 candidate    | `apps/provider/src/app/(provider)/workspaces/page.tsx`                                                                          |

### Admin — 103 page paths

| Method | URL                               | Access target                | Priority / scope    | Source file                                                                                |
| ------ | --------------------------------- | ---------------------------- | ------------------- | ------------------------------------------------------------------------------------------ |
| GET    | `/`                               | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/page.tsx`                                                              |
| GET    | `/analytics`                      | Explicit platform capability | MVP P2              | `apps/admin/src/app/(console)/analytics/page.tsx`                                          |
| GET    | `/clinical-safety`                | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/clinical-safety/page.tsx`               |
| GET    | `/content`                        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/content/page.tsx`                       |
| GET    | `/content/banners`                | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/content/banners/page.tsx`               |
| GET    | `/content/editorial`              | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/content/editorial/page.tsx`             |
| GET    | `/content/featured-providers`     | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/content/featured-providers/page.tsx`    |
| GET    | `/content/seo`                    | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/content/seo/page.tsx`                   |
| GET    | `/dashboard`                      | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/dashboard/page.tsx`                                          |
| GET    | `/finance`                        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/finance/page.tsx`                       |
| GET    | `/finance/commissions`            | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/finance/commissions/page.tsx`           |
| GET    | `/finance/invoices`               | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/finance/invoices/page.tsx`              |
| GET    | `/finance/payments`               | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/finance/payments/page.tsx`              |
| GET    | `/finance/refunds`                | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/finance/refunds/page.tsx`               |
| GET    | `/finance/settlements`            | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/finance/settlements/page.tsx`           |
| GET    | `/finance/transactions`           | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/finance/transactions/page.tsx`          |
| GET    | `/governance`                     | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/page.tsx`                    |
| GET    | `/governance/assurance`           | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/assurance/page.tsx`          |
| GET    | `/governance/compliance`          | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/compliance/page.tsx`         |
| GET    | `/governance/countries`           | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/countries/page.tsx`          |
| GET    | `/governance/diagnostics`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/diagnostics/page.tsx`        |
| GET    | `/governance/medications`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/medications/page.tsx`        |
| GET    | `/governance/organization-types`  | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/governance/organization-types/page.tsx`                      |
| GET    | `/governance/packages`            | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/governance/packages/page.tsx`                                |
| GET    | `/governance/policies`            | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/policies/page.tsx`           |
| GET    | `/governance/professions`         | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/governance/professions/page.tsx`                             |
| GET    | `/governance/quality`             | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/quality/page.tsx`            |
| GET    | `/governance/risks`               | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/governance/risks/page.tsx`              |
| GET    | `/governance/services`            | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/governance/services/page.tsx`                                |
| GET    | `/governance/specialties`         | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/governance/specialties/page.tsx`                             |
| GET    | `/governance/tests`               | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/governance/tests/page.tsx`                                   |
| GET    | `/integrations`                   | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/page.tsx`                                       |
| GET    | `/integrations/connections`       | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/connections/page.tsx`                           |
| GET    | `/integrations/dicom`             | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/integrations/dicom/page.tsx`            |
| GET    | `/integrations/failed-jobs`       | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/integrations/failed-jobs/page.tsx`      |
| GET    | `/integrations/fhir`              | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/fhir/page.tsx`                                  |
| GET    | `/integrations/hl7`               | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/integrations/hl7/page.tsx`              |
| GET    | `/integrations/mappings`          | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/integrations/mappings/page.tsx`         |
| GET    | `/integrations/monitoring`        | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/monitoring/page.tsx`                            |
| GET    | `/integrations/organizations`     | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/organizations/page.tsx`                         |
| GET    | `/integrations/patient-matching`  | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/integrations/patient-matching/page.tsx` |
| GET    | `/integrations/synchronization`   | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/synchronization/page.tsx`                       |
| GET    | `/integrations/systems`           | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/systems/page.tsx`                               |
| GET    | `/integrations/transactions`      | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/integrations/transactions/page.tsx`                          |
| GET    | `/intelligence`                   | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/intelligence/page.tsx`                  |
| GET    | `/notifications`                  | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/notifications/page.tsx`                 |
| GET    | `/operations`                     | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/operations/page.tsx`                    |
| GET    | `/operations/appointments`        | Explicit platform capability | MVP P1              | `apps/admin/src/app/(console)/operations/appointments/page.tsx`                            |
| GET    | `/operations/care`                | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/operations/care/page.tsx`               |
| GET    | `/operations/diagnostics`         | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/operations/diagnostics/page.tsx`                             |
| GET    | `/operations/incidents`           | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/operations/incidents/page.tsx`          |
| GET    | `/operations/marketplace`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/operations/marketplace/page.tsx`        |
| GET    | `/operations/response`            | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/operations/response/page.tsx`           |
| GET    | `/operations/telemedicine`        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/operations/telemedicine/page.tsx`       |
| GET    | `/organizations`                  | Explicit platform capability | MVP v1.2 — approved | `apps/admin/src/app/(console)/organizations/page.tsx`                                      |
| GET    | `/organizations/[organizationId]` | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/organizations/[organizationId]/page.tsx`                     |
| GET    | `/organizations/locations`        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/organizations/locations/page.tsx`       |
| GET    | `/organizations/members`          | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/organizations/members/page.tsx`         |
| GET    | `/organizations/pending`          | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/organizations/pending/page.tsx`                              |
| GET    | `/organizations/rejected`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/organizations/rejected/page.tsx`        |
| GET    | `/organizations/verification`     | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/organizations/verification/page.tsx`                         |
| GET    | `/organizations/verified`         | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/organizations/verified/page.tsx`                             |
| GET    | `/platform`                       | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/platform/page.tsx`                      |
| GET    | `/platform/applications`          | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/platform/applications/page.tsx`         |
| GET    | `/platform/configuration`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/platform/configuration/page.tsx`        |
| GET    | `/platform/features`              | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/platform/features/page.tsx`             |
| GET    | `/platform/maintenance`           | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/platform/maintenance/page.tsx`          |
| GET    | `/platform/system-health`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/platform/system-health/page.tsx`        |
| GET    | `/privacy`                        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/privacy/page.tsx`                       |
| GET    | `/professionals`                  | Explicit platform capability | MVP v1.2 — approved | `apps/admin/src/app/(console)/professionals/page.tsx`                                      |
| GET    | `/professionals/[professionalId]` | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/professionals/[professionalId]/page.tsx`                     |
| GET    | `/professionals/credentials`      | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/professionals/credentials/page.tsx`     |
| GET    | `/professionals/pending`          | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/professionals/pending/page.tsx`                              |
| GET    | `/professionals/rejected`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/professionals/rejected/page.tsx`        |
| GET    | `/professionals/verification`     | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/professionals/verification/page.tsx`                         |
| GET    | `/professionals/verified`         | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/professionals/verified/page.tsx`                             |
| GET    | `/providers`                      | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/providers/page.tsx`                     |
| GET    | `/providers/[providerId]`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/providers/[providerId]/page.tsx`        |
| GET    | `/providers/pending`              | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/providers/pending/page.tsx`             |
| GET    | `/providers/rejected`             | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/providers/rejected/page.tsx`            |
| GET    | `/providers/verification`         | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/providers/verification/page.tsx`        |
| GET    | `/providers/verified`             | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/providers/verified/page.tsx`            |
| GET    | `/reports`                        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/reports/page.tsx`                       |
| GET    | `/security`                       | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/security/page.tsx`                      |
| GET    | `/security/admin-users`           | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/security/admin-users/page.tsx`          |
| GET    | `/security/audit-logs`            | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/security/audit-logs/page.tsx`                                |
| GET    | `/security/compliance`            | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/security/compliance/page.tsx`           |
| GET    | `/security/data-access`           | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/security/data-access/page.tsx`          |
| GET    | `/security/login-activity`        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/security/login-activity/page.tsx`       |
| GET    | `/security/permissions`           | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/security/permissions/page.tsx`                               |
| GET    | `/security/roles`                 | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/security/roles/page.tsx`                                     |
| GET    | `/settings`                       | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/settings/page.tsx`                                           |
| GET    | `/support`                        | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/support/page.tsx`                       |
| GET    | `/support/complaints`             | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/support/complaints/page.tsx`            |
| GET    | `/support/disputes`               | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/support/disputes/page.tsx`              |
| GET    | `/support/escalations`            | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/support/escalations/page.tsx`           |
| GET    | `/support/tickets`                | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/support/tickets/page.tsx`               |
| GET    | `/support/tickets/[ticketId]`     | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/support/tickets/[ticketId]/page.tsx`    |
| GET    | `/users`                          | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/users/page.tsx`                                              |
| GET    | `/users/[userId]`                 | Explicit platform capability | MVP P0 candidate    | `apps/admin/src/app/(console)/users/[userId]/page.tsx`                                     |
| GET    | `/users/identities`               | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/users/identities/page.tsx`              |
| GET    | `/users/participation`            | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/users/participation/page.tsx`           |
| GET    | `/users/verification`             | Explicit platform capability | Full only           | `swastholink-complete/apps/admin/src/app/(console)/users/verification/page.tsx`            |

### Other Next.js routes and metadata

**MVP source metadata / handlers**

| App      | Method | Path         | Source                          |
| -------- | ------ | ------------ | ------------------------------- |
| account  | GET    | /robots.txt  | apps/account/src/app/robots.ts  |
| admin    | GET    | /robots.txt  | apps/admin/src/app/robots.ts    |
| portal   | GET    | /robots.txt  | apps/portal/src/app/robots.ts   |
| provider | GET    | /robots.txt  | apps/provider/src/app/robots.ts |
| web      | GET    | /robots.txt  | apps/web/src/app/robots.ts      |
| web      | GET    | /sitemap.xml | apps/web/src/app/sitemap.ts     |

**Full scaffold source metadata / handlers**

| App      | Method | Path           | Source                                                            |
| -------- | ------ | -------------- | ----------------------------------------------------------------- |
| account  | GET    | /auth/callback | swastholink-complete/apps/account/src/app/auth/callback/route.ts  |
| admin    | GET    | /auth/callback | swastholink-complete/apps/admin/src/app/auth/callback/route.ts    |
| portal   | GET    | /auth/callback | swastholink-complete/apps/portal/src/app/auth/callback/route.ts   |
| provider | GET    | /auth/callback | swastholink-complete/apps/provider/src/app/auth/callback/route.ts |
| web      | GET    | /robots.txt    | swastholink-complete/apps/web/src/app/robots.ts                   |
| web      | GET    | /sitemap.xml   | swastholink-complete/apps/web/src/app/sitemap.ts                  |

Recommended additional handlers only if required: Account `GET /callback` (one-time state-bound identity callback); Web `GET /robots.txt`, `GET /sitemap.xml` (public URLs only). Next.js BFF route handlers are optional, not a duplicate Laravel API. No public proxy to AI. Private pages must not be indexed.

## 3. Source-declared Laravel and AI routes (current MVP)

| Surface | Method | Path                   | Status / access                                                      |
| ------- | ------ | ---------------------- | -------------------------------------------------------------------- |
| Laravel | GET    | /                      | Welcome view; source-declared                                        |
| Laravel | GET    | /up                    | Framework health; source-declared                                    |
| Laravel | GET    | /api/health            | Health; source-declared                                              |
| Laravel | GET    | /api/v1/health         | Health; source-declared                                              |
| Laravel | GET    | /api/health/ai         | Distinct probe bearer token; throttle 10/min                         |
| Laravel | GET    | /api/v1/demo/discovery | Only local/testing with MVP_DEMO_ENABLED; synthetic; throttle 30/min |
| AI      | GET    | /v1/health             | Source-declared; private network                                     |
| AI      | GET    | /docs                  | Local only                                                           |
| AI      | GET    | /openapi.json          | Local only                                                           |
| AI      | GET    | /docs/oauth2-redirect  | Framework-generated if docs enabled; runtime verify                  |

Laravel business routes are disabled except the conditional demo discovery route. `routes/console.php` declares Artisan `inspire` (CLI, not HTTP). Full scaffold itself declares Laravel GET /api/v1/health and FastAPI GET /health only in its main API/main.py files; verify runtime registration separately. HEAD/OPTIONS framework behavior is not counted as independent business operations.

## 4. Proposed Laravel business API — methods and paths

All operations in this section are **proposed**, not currently registered. Module route ownership is `services/api/routes/modules/<domain-kebab>.php`; implementation belongs to `app/Modules/<Domain>/<Module>`. IDs must be validated and scoped; `{id}` means the module-owned identifier. Each row is a distinct method/path. Reads do not mutate state. No unrestricted delete or arbitrary status updates.

### Platform — 15 modules, 54 operations

| Module           | Method | Path                                                          | Purpose                               | Access target                                             | Scope           |
| ---------------- | ------ | ------------------------------------------------------------- | ------------------------------------- | --------------------------------------------------------- | --------------- |
| Identity         | GET    | `/api/v1/identity/me`                                         | me                                    | Own identity/session; scoped                              | MVP             |
| Identity         | PATCH  | `/api/v1/identity/me`                                         | me                                    | Own identity/session; scoped                              | MVP             |
| Authentication   | POST   | `/api/v1/auth/register`                                       | register                              | Guest / own session; per operation                        | MVP             |
| Authentication   | POST   | `/api/v1/auth/login`                                          | login                                 | Guest / own session; per operation                        | MVP             |
| Authentication   | GET    | `/api/v1/auth/session`                                        | session                               | Guest / own session; per operation                        | MVP             |
| Authentication   | POST   | `/api/v1/auth/logout`                                         | logout                                | Guest / own session; per operation                        | MVP             |
| Authentication   | POST   | `/api/v1/auth/password/forgot`                                | password/forgot                       | Guest / own session; per operation                        | MVP             |
| Authentication   | POST   | `/api/v1/auth/password/reset`                                 | password/reset                        | Guest / own session; per operation                        | MVP             |
| Authentication   | POST   | `/api/v1/auth/email/verify`                                   | email/verify                          | Guest / own session; per operation                        | MVP             |
| Authentication   | POST   | `/api/v1/auth/email/resend`                                   | email/resend                          | Guest / own session; per operation                        | MVP             |
| Authorization    | GET    | `/api/v1/authorization/capabilities`                          | capabilities                          | Own identity/session; scoped                              | MVP             |
| Authorization    | GET    | `/api/v1/authorization/workspaces/{workspaceId}/capabilities` | workspaces/{workspaceId}/capabilities | Own identity/session; scoped                              | MVP             |
| AccessManagement | GET    | `/api/v1/platform/access-management`                          | List scoped records                   | Authenticated; module capability + object/workspace scope | Full / deferred |
| AccessManagement | GET    | `/api/v1/platform/access-management/{id}`                     | Read scoped record                    | Authenticated; module capability + object/workspace scope | Full / deferred |
| AccessManagement | POST   | `/api/v1/platform/access-management`                          | Create authorized record/request      | Authenticated; module capability + object/workspace scope | Full / deferred |
| AccessManagement | PATCH  | `/api/v1/platform/access-management/{id}`                     | Update allowlisted mutable fields     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Participation    | GET    | `/api/v1/platform/participation`                              | List scoped records                   | Own identity/session; scoped                              | Full / deferred |
| Participation    | GET    | `/api/v1/platform/participation/{id}`                         | Read scoped record                    | Own identity/session; scoped                              | Full / deferred |
| Participation    | POST   | `/api/v1/platform/participation`                              | Create authorized record/request      | Own identity/session; scoped                              | Full / deferred |
| Participation    | PATCH  | `/api/v1/platform/participation/{id}`                         | Update allowlisted mutable fields     | Own identity/session; scoped                              | Full / deferred |
| Organizations    | GET    | `/api/v1/platform/organizations`                              | List scoped records                   | Authenticated; module capability + object/workspace scope | MVP             |
| Organizations    | GET    | `/api/v1/platform/organizations/{id}`                         | Read scoped record                    | Authenticated; module capability + object/workspace scope | MVP             |
| Organizations    | POST   | `/api/v1/platform/organizations`                              | Create authorized record/request      | Authenticated; module capability + object/workspace scope | MVP             |
| Organizations    | PATCH  | `/api/v1/platform/organizations/{id}`                         | Update allowlisted mutable fields     | Authenticated; module capability + object/workspace scope | MVP             |
| Memberships      | GET    | `/api/v1/memberships`                                         | List scoped records                   | Authenticated; module capability + object/workspace scope | MVP             |
| Memberships      | GET    | `/api/v1/memberships/{id}`                                    | Read scoped record                    | Authenticated; module capability + object/workspace scope | MVP             |
| Memberships      | POST   | `/api/v1/memberships`                                         | Create authorized record/request      | Authenticated; module capability + object/workspace scope | MVP             |
| Memberships      | POST   | `/api/v1/memberships/{id}/revoke`                             | {id}/revoke                           | Authenticated; module capability + object/workspace scope | MVP             |
| Invitations      | GET    | `/api/v1/platform/invitations`                                | List scoped records                   | Authenticated; module capability + object/workspace scope | Full / deferred |
| Invitations      | GET    | `/api/v1/platform/invitations/{id}`                           | Read scoped record                    | Authenticated; module capability + object/workspace scope | Full / deferred |
| Invitations      | POST   | `/api/v1/platform/invitations`                                | Create authorized record/request      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Invitations      | POST   | `/api/v1/platform/invitations/{id}/accept`                    | {id}/accept                           | Authenticated; module capability + object/workspace scope | Full / deferred |
| Invitations      | POST   | `/api/v1/platform/invitations/{id}/revoke`                    | {id}/revoke                           | Authenticated; module capability + object/workspace scope | Full / deferred |
| Workspaces       | GET    | `/api/v1/workspaces`                                          | List scoped records                   | Authenticated; module capability + object/workspace scope | MVP             |
| Workspaces       | GET    | `/api/v1/workspaces/{id}`                                     | Read scoped record                    | Authenticated; module capability + object/workspace scope | MVP             |
| Workspaces       | PATCH  | `/api/v1/workspaces/{id}`                                     | {id}                                  | Authenticated; module capability + object/workspace scope | MVP             |
| Locations        | GET    | `/api/v1/platform/locations`                                  | List scoped records                   | Authenticated; module capability + object/workspace scope | Full / deferred |
| Locations        | GET    | `/api/v1/platform/locations/{id}`                             | Read scoped record                    | Authenticated; module capability + object/workspace scope | Full / deferred |
| Configuration    | GET    | `/api/v1/platform/configuration`                              | List scoped records                   | Explicit admin/governance capability; scoped              | Full / deferred |
| Configuration    | GET    | `/api/v1/platform/configuration/{id}`                         | Read scoped record                    | Explicit admin/governance capability; scoped              | Full / deferred |
| Configuration    | POST   | `/api/v1/platform/configuration`                              | Create authorized record/request      | Explicit admin/governance capability; scoped              | Full / deferred |
| Configuration    | PATCH  | `/api/v1/platform/configuration/{id}`                         | Update allowlisted mutable fields     | Explicit admin/governance capability; scoped              | Full / deferred |
| MasterData       | GET    | `/api/v1/platform/master-data`                                | List scoped records                   | Explicit admin/governance capability; scoped              | Full / deferred |
| MasterData       | GET    | `/api/v1/platform/master-data/{id}`                           | Read scoped record                    | Explicit admin/governance capability; scoped              | Full / deferred |
| Verification     | GET    | `/api/v1/verification-requests`                               | List scoped records                   | Explicit admin/governance capability; scoped              | MVP             |
| Verification     | GET    | `/api/v1/verification-requests/{id}`                          | Read scoped record                    | Explicit admin/governance capability; scoped              | MVP             |
| Verification     | POST   | `/api/v1/verification-requests`                               | Create authorized record/request      | Explicit admin/governance capability; scoped              | MVP             |
| Verification     | POST   | `/api/v1/verification-requests/{id}/approve`                  | {id}/approve                          | Explicit admin/governance capability; scoped              | MVP             |
| Verification     | POST   | `/api/v1/verification-requests/{id}/reject`                   | {id}/reject                           | Explicit admin/governance capability; scoped              | MVP             |
| Security         | GET    | `/api/v1/platform/security/events`                            | events                                | Own identity/session; scoped                              | Full / deferred |
| Security         | GET    | `/api/v1/platform/security/sessions`                          | sessions                              | Own identity/session; scoped                              | Full / deferred |
| Security         | POST   | `/api/v1/platform/security/sessions/{id}/revoke`              | sessions/{id}/revoke                  | Own identity/session; scoped                              | Full / deferred |
| Audit            | GET    | `/api/v1/audit-events`                                        | List scoped records                   | Explicit admin/governance capability; scoped              | MVP             |
| Audit            | GET    | `/api/v1/audit-events/{id}`                                   | Read scoped record                    | Explicit admin/governance capability; scoped              | MVP             |

### HealthcareNetwork — 14 modules, 56 operations

| Module                  | Method | Path                                                    | Purpose                           | Access target                                                      | Scope           |
| ----------------------- | ------ | ------------------------------------------------------- | --------------------------------- | ------------------------------------------------------------------ | --------------- |
| Patients                | GET    | `/api/v1/patients`                                      | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP             |
| Patients                | GET    | `/api/v1/patients/{id}`                                 | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP             |
| Patients                | POST   | `/api/v1/patients`                                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP             |
| Patients                | PATCH  | `/api/v1/patients/{id}`                                 | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP             |
| PatientRelationships    | GET    | `/api/v1/patient-relationships`                         | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientRelationships    | GET    | `/api/v1/patient-relationships/{id}`                    | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientRelationships    | POST   | `/api/v1/patient-relationships`                         | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientRelationships    | POST   | `/api/v1/patient-relationships/{id}/revoke`             | {id}/revoke                       | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientConnections      | GET    | `/api/v1/patient-connections`                           | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientConnections      | GET    | `/api/v1/patient-connections/{id}`                      | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientConnections      | POST   | `/api/v1/patient-connections`                           | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/accept`               | {id}/accept                       | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/reject`               | {id}/reject                       | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/disconnect`           | {id}/disconnect                   | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| Professionals           | GET    | `/api/v1/professionals`                                 | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP             |
| Professionals           | GET    | `/api/v1/professionals/{id}`                            | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP             |
| Professionals           | POST   | `/api/v1/professionals`                                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP             |
| Professionals           | PATCH  | `/api/v1/professionals/{id}`                            | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP             |
| ProfessionalCredentials | GET    | `/api/v1/professional-credentials`                      | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP             |
| ProfessionalCredentials | GET    | `/api/v1/professional-credentials/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP             |
| ProfessionalCredentials | POST   | `/api/v1/professional-credentials`                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP             |
| ProfessionalCredentials | POST   | `/api/v1/professional-credentials/{id}/submit`          | {id}/submit                       | Authenticated; module capability + object/workspace scope          | MVP             |
| ProfessionalPractice    | GET    | `/api/v1/healthcare-network/professional-practice`      | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| ProfessionalPractice    | GET    | `/api/v1/healthcare-network/professional-practice/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| ProfessionalPractice    | POST   | `/api/v1/healthcare-network/professional-practice`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | Full / deferred |
| ProfessionalPractice    | PATCH  | `/api/v1/healthcare-network/professional-practice/{id}` | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | Full / deferred |
| ProfessionalScopes      | GET    | `/api/v1/healthcare-network/professional-scopes`        | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| ProfessionalScopes      | GET    | `/api/v1/healthcare-network/professional-scopes/{id}`   | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| ProfessionalScopes      | POST   | `/api/v1/healthcare-network/professional-scopes`        | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | Full / deferred |
| ProfessionalScopes      | PATCH  | `/api/v1/healthcare-network/professional-scopes/{id}`   | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Professions             | GET    | `/api/v1/healthcare-network/professions`                | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Professions             | GET    | `/api/v1/healthcare-network/professions/{id}`           | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Professions             | POST   | `/api/v1/healthcare-network/professions`                | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Professions             | PATCH  | `/api/v1/healthcare-network/professions/{id}`           | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Providers               | GET    | `/api/v1/healthcare-network/providers`                  | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Providers               | GET    | `/api/v1/healthcare-network/providers/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Providers               | POST   | `/api/v1/healthcare-network/providers`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Providers               | PATCH  | `/api/v1/healthcare-network/providers/{id}`             | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | Full / deferred |
| HealthcareOrganizations | GET    | `/api/v1/healthcare-organizations`                      | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareOrganizations | GET    | `/api/v1/healthcare-organizations/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareOrganizations | POST   | `/api/v1/healthcare-organizations`                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareOrganizations | PATCH  | `/api/v1/healthcare-organizations/{id}`                 | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareFacilities    | GET    | `/api/v1/healthcare-facilities`                         | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareFacilities    | GET    | `/api/v1/healthcare-facilities/{id}`                    | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareFacilities    | POST   | `/api/v1/healthcare-facilities`                         | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareFacilities    | PATCH  | `/api/v1/healthcare-facilities/{id}`                    | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP             |
| OrganizationTypes       | GET    | `/api/v1/healthcare-network/organization-types`         | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| OrganizationTypes       | GET    | `/api/v1/healthcare-network/organization-types/{id}`    | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| OrganizationTypes       | POST   | `/api/v1/healthcare-network/organization-types`         | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | Full / deferred |
| OrganizationTypes       | PATCH  | `/api/v1/healthcare-network/organization-types/{id}`    | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | Full / deferred |
| Specialties             | GET    | `/api/v1/specialties`                                   | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP             |
| Specialties             | GET    | `/api/v1/specialties/{id}`                              | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP             |
| Specialties             | POST   | `/api/v1/specialties`                                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP             |
| Specialties             | PATCH  | `/api/v1/specialties/{id}`                              | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP             |
| HealthcareDirectory     | GET    | `/api/v1/healthcare-network/healthcare-directory`       | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| HealthcareDirectory     | GET    | `/api/v1/healthcare-network/healthcare-directory/{id}`  | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |

### PersonalHealth — 8 modules, 15 operations

| Module           | Method | Path                                                    | Purpose                          | Access target                                                                | Scope           |
| ---------------- | ------ | ------------------------------------------------------- | -------------------------------- | ---------------------------------------------------------------------------- | --------------- |
| HealthProfiles   | GET    | `/api/v1/patients/{patientId}/health-profile`           | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| HealthTimeline   | GET    | `/api/v1/patients/{patientId}/health-timeline`          | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| HealthGraph      | GET    | `/api/v1/patients/{patientId}/health-graph`             | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| HealthPassport   | GET    | `/api/v1/patients/{patientId}/health-passport`          | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| HealthPassport   | POST   | `/api/v1/patients/{patientId}/health-passport/generate` | generate                         | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| HealthMonitoring | GET    | `/api/v1/personal-health/health-monitoring`             | List scoped records              | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| HealthMonitoring | GET    | `/api/v1/personal-health/health-monitoring/{id}`        | Read scoped record               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| PreventiveHealth | GET    | `/api/v1/personal-health/preventive-health`             | List scoped records              | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| PreventiveHealth | GET    | `/api/v1/personal-health/preventive-health/{id}`        | Read scoped record               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MaternalHealth   | GET    | `/api/v1/personal-health/maternal-health`               | List scoped records              | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MaternalHealth   | GET    | `/api/v1/personal-health/maternal-health/{id}`          | Read scoped record               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| FamilyHealth     | GET    | `/api/v1/family-members`                                | List scoped records              | Patient/authorized delegate or scoped participant; explicit policy           | MVP             |
| FamilyHealth     | GET    | `/api/v1/family-members/{id}`                           | Read scoped record               | Patient/authorized delegate or scoped participant; explicit policy           | MVP             |
| FamilyHealth     | POST   | `/api/v1/family-members`                                | Create authorized record/request | Patient/authorized delegate or scoped participant; explicit policy           | MVP             |
| FamilyHealth     | POST   | `/api/v1/family-members/{id}/revoke`                    | {id}/revoke                      | Patient/authorized delegate or scoped participant; explicit policy           | MVP             |

### Clinical — 13 modules, 49 operations

| Module                  | Method | Path                                                  | Purpose                          | Access target                                                                | Scope           |
| ----------------------- | ------ | ----------------------------------------------------- | -------------------------------- | ---------------------------------------------------------------------------- | --------------- |
| PatientRecords          | GET    | `/api/v1/patient-records`                             | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| PatientRecords          | GET    | `/api/v1/patient-records/{id}`                        | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| PatientRecords          | POST   | `/api/v1/patient-records`                             | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| PatientRecords          | POST   | `/api/v1/patient-records/{id}/amendments`             | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Encounters              | GET    | `/api/v1/encounters`                                  | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Encounters              | GET    | `/api/v1/encounters/{id}`                             | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Encounters              | POST   | `/api/v1/encounters`                                  | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Encounters              | POST   | `/api/v1/encounters/{id}/complete`                    | {id}/complete                    | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Encounters              | POST   | `/api/v1/encounters/{id}/amendments`                  | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| ClinicalNotes           | GET    | `/api/v1/clinical-notes`                              | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| ClinicalNotes           | GET    | `/api/v1/clinical-notes/{id}`                         | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| ClinicalNotes           | POST   | `/api/v1/clinical-notes`                              | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| ClinicalNotes           | POST   | `/api/v1/clinical-notes/{id}/amendments`              | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Diagnoses               | GET    | `/api/v1/diagnoses`                                   | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Diagnoses               | GET    | `/api/v1/diagnoses/{id}`                              | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Diagnoses               | POST   | `/api/v1/diagnoses`                                   | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Diagnoses               | POST   | `/api/v1/diagnoses/{id}/amendments`                   | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Conditions              | GET    | `/api/v1/clinical/conditions`                         | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Conditions              | GET    | `/api/v1/clinical/conditions/{id}`                    | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Conditions              | POST   | `/api/v1/clinical/conditions`                         | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Conditions              | POST   | `/api/v1/clinical/conditions/{id}/amendments`         | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Allergies               | GET    | `/api/v1/allergies`                                   | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Allergies               | GET    | `/api/v1/allergies/{id}`                              | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Allergies               | POST   | `/api/v1/allergies`                                   | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Allergies               | POST   | `/api/v1/allergies/{id}/amendments`                   | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Observations            | GET    | `/api/v1/observations`                                | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Observations            | GET    | `/api/v1/observations/{id}`                           | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Observations            | POST   | `/api/v1/observations`                                | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Observations            | POST   | `/api/v1/observations/{id}/amendments`                | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Procedures              | GET    | `/api/v1/clinical/procedures`                         | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Procedures              | GET    | `/api/v1/clinical/procedures/{id}`                    | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Procedures              | POST   | `/api/v1/clinical/procedures`                         | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Procedures              | POST   | `/api/v1/clinical/procedures/{id}/amendments`         | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Immunizations           | GET    | `/api/v1/clinical/immunizations`                      | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Immunizations           | GET    | `/api/v1/clinical/immunizations/{id}`                 | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Immunizations           | POST   | `/api/v1/clinical/immunizations`                      | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| Immunizations           | POST   | `/api/v1/clinical/immunizations/{id}/amendments`      | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| CarePlans               | GET    | `/api/v1/clinical/care-plans`                         | List scoped records              | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| CarePlans               | GET    | `/api/v1/clinical/care-plans/{id}`                    | Read scoped record               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| CarePlans               | POST   | `/api/v1/clinical/care-plans`                         | Create authorized record/request | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Referrals               | GET    | `/api/v1/clinical/referrals`                          | List scoped records              | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Referrals               | GET    | `/api/v1/clinical/referrals/{id}`                     | Read scoped record               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Referrals               | POST   | `/api/v1/clinical/referrals`                          | Create authorized record/request | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| ClinicalDocuments       | GET    | `/api/v1/clinical/clinical-documents`                 | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| ClinicalDocuments       | GET    | `/api/v1/clinical/clinical-documents/{id}`            | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| ClinicalDocuments       | POST   | `/api/v1/clinical/clinical-documents`                 | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| ClinicalDocuments       | POST   | `/api/v1/clinical/clinical-documents/{id}/amendments` | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | Full / deferred |
| ClinicalDecisionSupport | GET    | `/api/v1/clinical/clinical-decision-support`          | List scoped records              | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| ClinicalDecisionSupport | GET    | `/api/v1/clinical/clinical-decision-support/{id}`     | Read scoped record               | Authenticated; module capability + object/workspace scope                    | Full / deferred |

### CareDelivery — 18 modules, 59 operations

| Module            | Method | Path                                            | Purpose                           | Access target                                             | Scope           |
| ----------------- | ------ | ----------------------------------------------- | --------------------------------- | --------------------------------------------------------- | --------------- |
| Appointments      | GET    | `/api/v1/appointments`                          | List scoped records               | Authenticated; module capability + object/workspace scope | MVP             |
| Appointments      | GET    | `/api/v1/appointments/{id}`                     | Read scoped record                | Authenticated; module capability + object/workspace scope | MVP             |
| Appointments      | POST   | `/api/v1/appointments`                          | Create authorized record/request  | Authenticated; module capability + object/workspace scope | MVP             |
| Appointments      | POST   | `/api/v1/appointments/{id}/confirm`             | {id}/confirm                      | Authenticated; module capability + object/workspace scope | MVP             |
| Appointments      | POST   | `/api/v1/appointments/{id}/cancel`              | {id}/cancel                       | Authenticated; module capability + object/workspace scope | MVP             |
| Appointments      | POST   | `/api/v1/appointments/{id}/reschedule`          | {id}/reschedule                   | Authenticated; module capability + object/workspace scope | MVP             |
| Scheduling        | GET    | `/api/v1/schedules`                             | List scoped records               | Authenticated; module capability + object/workspace scope | MVP             |
| Scheduling        | GET    | `/api/v1/schedules/{id}`                        | Read scoped record                | Authenticated; module capability + object/workspace scope | MVP             |
| Scheduling        | POST   | `/api/v1/schedules`                             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | MVP             |
| Scheduling        | PATCH  | `/api/v1/schedules/{id}`                        | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | MVP             |
| Scheduling        | GET    | `/api/v1/schedules/{id}/slots`                  | {id}/slots                        | Authenticated; module capability + object/workspace scope | MVP             |
| Consultations     | GET    | `/api/v1/consultations`                         | List scoped records               | Authenticated; module capability + object/workspace scope | MVP             |
| Consultations     | GET    | `/api/v1/consultations/{id}`                    | Read scoped record                | Authenticated; module capability + object/workspace scope | MVP             |
| Consultations     | POST   | `/api/v1/consultations`                         | Create authorized record/request  | Authenticated; module capability + object/workspace scope | MVP             |
| Consultations     | POST   | `/api/v1/consultations/{id}/complete`           | {id}/complete                     | Authenticated; module capability + object/workspace scope | MVP             |
| Telehealth        | GET    | `/api/v1/care-delivery/telehealth`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Telehealth        | GET    | `/api/v1/care-delivery/telehealth/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Telehealth        | POST   | `/api/v1/care-delivery/telehealth/{id}/join`    | {id}/join                         | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareCoordination  | GET    | `/api/v1/care-delivery/care-coordination`       | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareCoordination  | GET    | `/api/v1/care-delivery/care-coordination/{id}`  | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareCoordination  | POST   | `/api/v1/care-delivery/care-coordination`       | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| CarePrograms      | GET    | `/api/v1/care-delivery/care-programs`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CarePrograms      | GET    | `/api/v1/care-delivery/care-programs/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CarePrograms      | POST   | `/api/v1/care-delivery/care-programs`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEnrollment    | GET    | `/api/v1/care-delivery/care-enrollment`         | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEnrollment    | GET    | `/api/v1/care-delivery/care-enrollment/{id}`    | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEnrollment    | POST   | `/api/v1/care-delivery/care-enrollment`         | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEpisodes      | GET    | `/api/v1/care-delivery/care-episodes`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEpisodes      | GET    | `/api/v1/care-delivery/care-episodes/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEpisodes      | POST   | `/api/v1/care-delivery/care-episodes`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Caregivers        | GET    | `/api/v1/care-delivery/caregivers`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Caregivers        | GET    | `/api/v1/care-delivery/caregivers/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareVisits        | GET    | `/api/v1/care-delivery/care-visits`             | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareVisits        | GET    | `/api/v1/care-delivery/care-visits/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareVisits        | POST   | `/api/v1/care-delivery/care-visits`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareTasks         | GET    | `/api/v1/care-delivery/care-tasks`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareTasks         | GET    | `/api/v1/care-delivery/care-tasks/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareTasks         | POST   | `/api/v1/care-delivery/care-tasks`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| HomeCare          | GET    | `/api/v1/care-delivery/home-care`               | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| HomeCare          | GET    | `/api/v1/care-delivery/home-care/{id}`          | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| HomeCare          | POST   | `/api/v1/care-delivery/home-care`               | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Rehabilitation    | GET    | `/api/v1/care-delivery/rehabilitation`          | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Rehabilitation    | GET    | `/api/v1/care-delivery/rehabilitation/{id}`     | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Rehabilitation    | POST   | `/api/v1/care-delivery/rehabilitation`          | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicationSupport | GET    | `/api/v1/care-delivery/medication-support`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicationSupport | GET    | `/api/v1/care-delivery/medication-support/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicationSupport | POST   | `/api/v1/care-delivery/medication-support`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| PatientEngagement | GET    | `/api/v1/care-delivery/patient-engagement`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| PatientEngagement | GET    | `/api/v1/care-delivery/patient-engagement/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| PatientEngagement | POST   | `/api/v1/care-delivery/patient-engagement`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| FollowUps         | GET    | `/api/v1/care-delivery/follow-ups`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| FollowUps         | GET    | `/api/v1/care-delivery/follow-ups/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| FollowUps         | POST   | `/api/v1/care-delivery/follow-ups`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEscalations   | GET    | `/api/v1/care-delivery/care-escalations`        | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEscalations   | GET    | `/api/v1/care-delivery/care-escalations/{id}`   | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareEscalations   | POST   | `/api/v1/care-delivery/care-escalations`        | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareTransitions   | GET    | `/api/v1/care-delivery/care-transitions`        | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareTransitions   | GET    | `/api/v1/care-delivery/care-transitions/{id}`   | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CareTransitions   | POST   | `/api/v1/care-delivery/care-transitions`        | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |

### Diagnostics — 9 modules, 29 operations

| Module               | Method | Path                                             | Purpose                           | Access target                                                                | Scope           |
| -------------------- | ------ | ------------------------------------------------ | --------------------------------- | ---------------------------------------------------------------------------- | --------------- |
| TestCatalog          | GET    | `/api/v1/test-catalog`                           | List scoped records               | Authenticated; module capability + object/workspace scope                    | MVP             |
| TestCatalog          | GET    | `/api/v1/test-catalog/{id}`                      | Read scoped record                | Authenticated; module capability + object/workspace scope                    | MVP             |
| TestCatalog          | POST   | `/api/v1/test-catalog`                           | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | MVP             |
| TestCatalog          | PATCH  | `/api/v1/test-catalog/{id}`                      | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope                    | MVP             |
| DiagnosticOrders     | GET    | `/api/v1/diagnostic-orders`                      | List scoped records               | Authenticated; module capability + object/workspace scope                    | MVP             |
| DiagnosticOrders     | GET    | `/api/v1/diagnostic-orders/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope                    | MVP             |
| DiagnosticOrders     | POST   | `/api/v1/diagnostic-orders`                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | MVP             |
| DiagnosticOrders     | POST   | `/api/v1/diagnostic-orders/{id}/cancel`          | {id}/cancel                       | Authenticated; module capability + object/workspace scope                    | MVP             |
| Laboratory           | GET    | `/api/v1/diagnostics/laboratory`                 | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Laboratory           | GET    | `/api/v1/diagnostics/laboratory/{id}`            | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Laboratory           | POST   | `/api/v1/diagnostics/laboratory`                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Imaging              | GET    | `/api/v1/diagnostics/imaging`                    | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Imaging              | GET    | `/api/v1/diagnostics/imaging/{id}`               | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Imaging              | POST   | `/api/v1/diagnostics/imaging`                    | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| SpecimenManagement   | GET    | `/api/v1/diagnostics/specimen-management`        | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| SpecimenManagement   | GET    | `/api/v1/diagnostics/specimen-management/{id}`   | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| SpecimenManagement   | POST   | `/api/v1/diagnostics/specimen-management`        | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticProcessing | GET    | `/api/v1/diagnostics/diagnostic-processing`      | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticProcessing | GET    | `/api/v1/diagnostics/diagnostic-processing/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticProcessing | POST   | `/api/v1/diagnostics/diagnostic-processing`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticResults    | GET    | `/api/v1/diagnostic-results`                     | List scoped records               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| DiagnosticResults    | GET    | `/api/v1/diagnostic-results/{id}`                | Read scoped record                | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| DiagnosticResults    | POST   | `/api/v1/diagnostic-results`                     | Create authorized record/request  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| DiagnosticResults    | POST   | `/api/v1/diagnostic-results/{id}/amendments`     | {id}/amendments                   | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| DiagnosticReports    | GET    | `/api/v1/diagnostics/diagnostic-reports`         | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticReports    | GET    | `/api/v1/diagnostics/diagnostic-reports/{id}`    | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticReports    | POST   | `/api/v1/diagnostics/diagnostic-reports`         | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticQuality    | GET    | `/api/v1/diagnostics/diagnostic-quality`         | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| DiagnosticQuality    | GET    | `/api/v1/diagnostics/diagnostic-quality/{id}`    | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |

### MedicationManagement — 7 modules, 24 operations

| Module                   | Method | Path                                                           | Purpose                           | Access target                                                                | Scope           |
| ------------------------ | ------ | -------------------------------------------------------------- | --------------------------------- | ---------------------------------------------------------------------------- | --------------- |
| MedicationCatalog        | GET    | `/api/v1/medication-management/medication-catalog`             | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationCatalog        | GET    | `/api/v1/medication-management/medication-catalog/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationCatalog        | POST   | `/api/v1/medication-management/medication-catalog`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationCatalog        | PATCH  | `/api/v1/medication-management/medication-catalog/{id}`        | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Prescriptions            | GET    | `/api/v1/prescriptions`                                        | List scoped records               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Prescriptions            | GET    | `/api/v1/prescriptions/{id}`                                   | Read scoped record                | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Prescriptions            | POST   | `/api/v1/prescriptions`                                        | Create authorized record/request  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Prescriptions            | POST   | `/api/v1/prescriptions/{id}/amendments`                        | {id}/amendments                   | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| Prescriptions            | POST   | `/api/v1/prescriptions/{id}/cancel`                            | {id}/cancel                       | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP             |
| MedicationDispensing     | GET    | `/api/v1/medication-management/medication-dispensing`          | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationDispensing     | GET    | `/api/v1/medication-management/medication-dispensing/{id}`     | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationDispensing     | POST   | `/api/v1/medication-management/medication-dispensing`          | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationAdministration | GET    | `/api/v1/medication-management/medication-administration`      | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationAdministration | GET    | `/api/v1/medication-management/medication-administration/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationAdministration | POST   | `/api/v1/medication-management/medication-administration`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationReconciliation | GET    | `/api/v1/medication-management/medication-reconciliation`      | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationReconciliation | GET    | `/api/v1/medication-management/medication-reconciliation/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationReconciliation | POST   | `/api/v1/medication-management/medication-reconciliation`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationSafety         | GET    | `/api/v1/medication-management/medication-safety`              | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationSafety         | GET    | `/api/v1/medication-management/medication-safety/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| MedicationSafety         | POST   | `/api/v1/medication-management/medication-safety`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Refills                  | GET    | `/api/v1/medication-management/refills`                        | List scoped records               | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Refills                  | GET    | `/api/v1/medication-management/refills/{id}`                   | Read scoped record                | Authenticated; module capability + object/workspace scope                    | Full / deferred |
| Refills                  | POST   | `/api/v1/medication-management/refills`                        | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | Full / deferred |

### HealthcareOperations — 18 modules, 59 operations

| Module                  | Method | Path                                                           | Purpose                           | Access target                                             | Scope           |
| ----------------------- | ------ | -------------------------------------------------------------- | --------------------------------- | --------------------------------------------------------- | --------------- |
| InstitutionalManagement | GET    | `/api/v1/healthcare-operations/institutional-management`       | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| InstitutionalManagement | GET    | `/api/v1/healthcare-operations/institutional-management/{id}`  | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| InstitutionalManagement | POST   | `/api/v1/healthcare-operations/institutional-management`       | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| InstitutionalManagement | PATCH  | `/api/v1/healthcare-operations/institutional-management/{id}`  | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| DepartmentManagement    | GET    | `/api/v1/healthcare-operations/department-management`          | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| DepartmentManagement    | GET    | `/api/v1/healthcare-operations/department-management/{id}`     | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| DepartmentManagement    | POST   | `/api/v1/healthcare-operations/department-management`          | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| DepartmentManagement    | PATCH  | `/api/v1/healthcare-operations/department-management/{id}`     | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| OutpatientManagement    | GET    | `/api/v1/healthcare-operations/outpatient-management`          | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| OutpatientManagement    | GET    | `/api/v1/healthcare-operations/outpatient-management/{id}`     | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| OutpatientManagement    | POST   | `/api/v1/healthcare-operations/outpatient-management`          | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| InpatientManagement     | GET    | `/api/v1/healthcare-operations/inpatient-management`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| InpatientManagement     | GET    | `/api/v1/healthcare-operations/inpatient-management/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| InpatientManagement     | POST   | `/api/v1/healthcare-operations/inpatient-management`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| AdmissionManagement     | GET    | `/api/v1/healthcare-operations/admission-management`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| AdmissionManagement     | GET    | `/api/v1/healthcare-operations/admission-management/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| AdmissionManagement     | POST   | `/api/v1/healthcare-operations/admission-management`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| DischargeManagement     | GET    | `/api/v1/healthcare-operations/discharge-management`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| DischargeManagement     | GET    | `/api/v1/healthcare-operations/discharge-management/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| DischargeManagement     | POST   | `/api/v1/healthcare-operations/discharge-management`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| TransferManagement      | GET    | `/api/v1/healthcare-operations/transfer-management`            | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| TransferManagement      | GET    | `/api/v1/healthcare-operations/transfer-management/{id}`       | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| TransferManagement      | POST   | `/api/v1/healthcare-operations/transfer-management`            | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| QueueManagement         | GET    | `/api/v1/healthcare-operations/queue-management`               | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| QueueManagement         | GET    | `/api/v1/healthcare-operations/queue-management/{id}`          | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| QueueManagement         | POST   | `/api/v1/healthcare-operations/queue-management`               | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| BedManagement           | GET    | `/api/v1/healthcare-operations/bed-management`                 | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| BedManagement           | GET    | `/api/v1/healthcare-operations/bed-management/{id}`            | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| BedManagement           | POST   | `/api/v1/healthcare-operations/bed-management`                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| WardManagement          | GET    | `/api/v1/healthcare-operations/ward-management`                | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| WardManagement          | GET    | `/api/v1/healthcare-operations/ward-management/{id}`           | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| WardManagement          | POST   | `/api/v1/healthcare-operations/ward-management`                | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| NursingManagement       | GET    | `/api/v1/healthcare-operations/nursing-management`             | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| NursingManagement       | GET    | `/api/v1/healthcare-operations/nursing-management/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| NursingManagement       | POST   | `/api/v1/healthcare-operations/nursing-management`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| EmergencyManagement     | GET    | `/api/v1/healthcare-operations/emergency-management`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| EmergencyManagement     | GET    | `/api/v1/healthcare-operations/emergency-management/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| EmergencyManagement     | POST   | `/api/v1/healthcare-operations/emergency-management`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| CriticalCare            | GET    | `/api/v1/healthcare-operations/critical-care`                  | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| CriticalCare            | GET    | `/api/v1/healthcare-operations/critical-care/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| CriticalCare            | POST   | `/api/v1/healthcare-operations/critical-care`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| OperatingRoomManagement | GET    | `/api/v1/healthcare-operations/operating-room-management`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| OperatingRoomManagement | GET    | `/api/v1/healthcare-operations/operating-room-management/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| OperatingRoomManagement | POST   | `/api/v1/healthcare-operations/operating-room-management`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| BloodServices           | GET    | `/api/v1/healthcare-operations/blood-services`                 | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| BloodServices           | GET    | `/api/v1/healthcare-operations/blood-services/{id}`            | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services`                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| WorkforceManagement     | GET    | `/api/v1/healthcare-operations/workforce-management`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| WorkforceManagement     | GET    | `/api/v1/healthcare-operations/workforce-management/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| WorkforceManagement     | POST   | `/api/v1/healthcare-operations/workforce-management`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| WorkforceManagement     | PATCH  | `/api/v1/healthcare-operations/workforce-management/{id}`      | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| FacilityManagement      | GET    | `/api/v1/healthcare-operations/facility-management`            | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| FacilityManagement      | GET    | `/api/v1/healthcare-operations/facility-management/{id}`       | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| FacilityManagement      | POST   | `/api/v1/healthcare-operations/facility-management`            | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| FacilityManagement      | PATCH  | `/api/v1/healthcare-operations/facility-management/{id}`       | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| EquipmentManagement     | GET    | `/api/v1/healthcare-operations/equipment-management`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| EquipmentManagement     | GET    | `/api/v1/healthcare-operations/equipment-management/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| EquipmentManagement     | POST   | `/api/v1/healthcare-operations/equipment-management`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| EquipmentManagement     | PATCH  | `/api/v1/healthcare-operations/equipment-management/{id}`      | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |

### MedicalResponse — 13 modules, 41 operations

| Module                | Method | Path                                                     | Purpose                           | Access target                                             | Scope           |
| --------------------- | ------ | -------------------------------------------------------- | --------------------------------- | --------------------------------------------------------- | --------------- |
| ResponseRequests      | GET    | `/api/v1/medical-response/response-requests`             | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseRequests      | GET    | `/api/v1/medical-response/response-requests/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseRequests      | POST   | `/api/v1/medical-response/response-requests`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseRequests      | POST   | `/api/v1/medical-response/response-requests/{id}/cancel` | {id}/cancel                       | Authenticated; module capability + object/workspace scope | Full / deferred |
| Dispatch              | GET    | `/api/v1/medical-response/dispatch`                      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Dispatch              | GET    | `/api/v1/medical-response/dispatch/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Dispatch              | POST   | `/api/v1/medical-response/dispatch/assignments`          | assignments                       | Authenticated; module capability + object/workspace scope | Full / deferred |
| ActiveResponses       | GET    | `/api/v1/medical-response/active-responses`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| ActiveResponses       | GET    | `/api/v1/medical-response/active-responses/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseAssignments   | GET    | `/api/v1/medical-response/response-assignments`          | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseAssignments   | GET    | `/api/v1/medical-response/response-assignments/{id}`     | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseAssignments   | POST   | `/api/v1/medical-response/response-assignments`          | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseIncidents     | GET    | `/api/v1/medical-response/response-incidents`            | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseIncidents     | GET    | `/api/v1/medical-response/response-incidents/{id}`       | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| ResponseIncidents     | POST   | `/api/v1/medical-response/response-incidents`            | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| PrehospitalCare       | GET    | `/api/v1/medical-response/prehospital-care`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| PrehospitalCare       | GET    | `/api/v1/medical-response/prehospital-care/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| PrehospitalCare       | POST   | `/api/v1/medical-response/prehospital-care`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalTransfers      | GET    | `/api/v1/medical-response/medical-transfers`             | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalTransfers      | GET    | `/api/v1/medical-response/medical-transfers/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalTransfers      | POST   | `/api/v1/medical-response/medical-transfers`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalTransportation | GET    | `/api/v1/medical-response/medical-transportation`        | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalTransportation | GET    | `/api/v1/medical-response/medical-transportation/{id}`   | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalTransportation | POST   | `/api/v1/medical-response/medical-transportation`        | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalHandovers      | GET    | `/api/v1/medical-response/medical-handovers`             | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalHandovers      | GET    | `/api/v1/medical-response/medical-handovers/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| MedicalHandovers      | POST   | `/api/v1/medical-response/medical-handovers`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Responders            | GET    | `/api/v1/medical-response/responders`                    | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Responders            | GET    | `/api/v1/medical-response/responders/{id}`               | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Responders            | POST   | `/api/v1/medical-response/responders`                    | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| FleetManagement       | GET    | `/api/v1/medical-response/fleet-management`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| FleetManagement       | GET    | `/api/v1/medical-response/fleet-management/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| FleetManagement       | POST   | `/api/v1/medical-response/fleet-management`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| FleetManagement       | PATCH  | `/api/v1/medical-response/fleet-management/{id}`         | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage              | GET    | `/api/v1/medical-response/coverage`                      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage              | GET    | `/api/v1/medical-response/coverage/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage              | POST   | `/api/v1/medical-response/coverage`                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage              | PATCH  | `/api/v1/medical-response/coverage/{id}`                 | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| Readiness             | GET    | `/api/v1/medical-response/readiness`                     | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Readiness             | GET    | `/api/v1/medical-response/readiness/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |

### HealthcareAccess — 12 modules, 53 operations

| Module             | Method | Path                                                        | Purpose                                 | Access target                                             | Scope           |
| ------------------ | ------ | ----------------------------------------------------------- | --------------------------------------- | --------------------------------------------------------- | --------------- |
| ServiceCatalog     | GET    | `/api/v1/service-catalog`                                   | List scoped records                     | Authenticated; module capability + object/workspace scope | MVP             |
| ServiceCatalog     | GET    | `/api/v1/service-catalog/{id}`                              | Read scoped record                      | Authenticated; module capability + object/workspace scope | MVP             |
| ServiceCatalog     | POST   | `/api/v1/service-catalog`                                   | Create authorized record/request        | Authenticated; module capability + object/workspace scope | MVP             |
| ServiceCatalog     | PATCH  | `/api/v1/service-catalog/{id}`                              | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | MVP             |
| HealthcarePackages | GET    | `/api/v1/healthcare-packages`                               | List scoped records                     | Authenticated; module capability + object/workspace scope | MVP             |
| HealthcarePackages | GET    | `/api/v1/healthcare-packages/{id}`                          | Read scoped record                      | Authenticated; module capability + object/workspace scope | MVP             |
| HealthcarePackages | POST   | `/api/v1/healthcare-packages`                               | Create authorized record/request        | Authenticated; module capability + object/workspace scope | MVP             |
| HealthcarePackages | PATCH  | `/api/v1/healthcare-packages/{id}`                          | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | MVP             |
| Listings           | GET    | `/api/v1/healthcare-access/listings`                        | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Listings           | GET    | `/api/v1/healthcare-access/listings/{id}`                   | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Listings           | POST   | `/api/v1/healthcare-access/listings`                        | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Listings           | PATCH  | `/api/v1/healthcare-access/listings/{id}`                   | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | Full / deferred |
| Offerings          | GET    | `/api/v1/healthcare-access/offerings`                       | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Offerings          | GET    | `/api/v1/healthcare-access/offerings/{id}`                  | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Offerings          | POST   | `/api/v1/healthcare-access/offerings`                       | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Offerings          | PATCH  | `/api/v1/healthcare-access/offerings/{id}`                  | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | Full / deferred |
| Availability       | GET    | `/api/v1/healthcare-access/availability`                    | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Availability       | GET    | `/api/v1/healthcare-access/availability/{id}`               | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Availability       | POST   | `/api/v1/healthcare-access/availability`                    | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Availability       | PATCH  | `/api/v1/healthcare-access/availability/{id}`               | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | Full / deferred |
| Bookings           | GET    | `/api/v1/healthcare-access/bookings`                        | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Bookings           | GET    | `/api/v1/healthcare-access/bookings/{id}`                   | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Bookings           | POST   | `/api/v1/healthcare-access/bookings`                        | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reservations       | GET    | `/api/v1/healthcare-access/reservations`                    | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reservations       | GET    | `/api/v1/healthcare-access/reservations/{id}`               | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reservations       | POST   | `/api/v1/healthcare-access/reservations`                    | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Orders             | GET    | `/api/v1/healthcare-access/orders`                          | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Orders             | GET    | `/api/v1/healthcare-access/orders/{id}`                     | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Orders             | POST   | `/api/v1/healthcare-access/orders`                          | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Fulfillment        | GET    | `/api/v1/healthcare-access/fulfillment`                     | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Fulfillment        | GET    | `/api/v1/healthcare-access/fulfillment/{id}`                | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Fulfillment        | POST   | `/api/v1/healthcare-access/fulfillment`                     | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Promotions         | GET    | `/api/v1/healthcare-access/promotions`                      | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Promotions         | GET    | `/api/v1/healthcare-access/promotions/{id}`                 | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Promotions         | POST   | `/api/v1/healthcare-access/promotions`                      | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Promotions         | PATCH  | `/api/v1/healthcare-access/promotions/{id}`                 | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reviews            | GET    | `/api/v1/healthcare-access/reviews`                         | List scoped records                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reviews            | GET    | `/api/v1/healthcare-access/reviews/{id}`                    | Read scoped record                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reviews            | POST   | `/api/v1/healthcare-access/reviews`                         | Create authorized record/request        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reviews            | POST   | `/api/v1/healthcare-access/reviews/{id}/report`             | {id}/report                             | Authenticated; module capability + object/workspace scope | Full / deferred |
| Discovery          | GET    | `/api/v1/discovery`                                         | Read projection                         | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/professionals`                           | professionals                           | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/professionals/{profession}/{slug}`       | professionals/{profession}/{slug}       | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/organizations`                           | organizations                           | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/organizations/{organizationType}/{slug}` | organizations/{organizationType}/{slug} | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/specialties`                             | specialties                             | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/specialties/{slug}`                      | specialties/{slug}                      | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/services`                                | services                                | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/services/{slug}`                         | services/{slug}                         | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/tests`                                   | tests                                   | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/tests/{slug}`                            | tests/{slug}                            | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/packages`                                | packages                                | Public catalogue only                                     | MVP             |
| Discovery          | GET    | `/api/v1/discovery/packages/{slug}`                         | packages/{slug}                         | Public catalogue only                                     | MVP             |

### Finance — 20 modules, 62 operations

| Module                  | Method | Path                                            | Purpose                           | Access target                                             | Scope           |
| ----------------------- | ------ | ----------------------------------------------- | --------------------------------- | --------------------------------------------------------- | --------------- |
| ServicePricing          | GET    | `/api/v1/finance/service-pricing`               | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| ServicePricing          | GET    | `/api/v1/finance/service-pricing/{id}`          | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| ServicePricing          | POST   | `/api/v1/finance/service-pricing`               | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| ServicePricing          | PATCH  | `/api/v1/finance/service-pricing/{id}`          | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| Estimates               | GET    | `/api/v1/finance/estimates`                     | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Estimates               | GET    | `/api/v1/finance/estimates/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Estimates               | POST   | `/api/v1/finance/estimates`                     | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Charges                 | GET    | `/api/v1/finance/charges`                       | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Charges                 | GET    | `/api/v1/finance/charges/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Charges                 | POST   | `/api/v1/finance/charges`                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Billing                 | GET    | `/api/v1/finance/billing`                       | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Billing                 | GET    | `/api/v1/finance/billing/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Billing                 | POST   | `/api/v1/finance/billing`                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Invoicing               | GET    | `/api/v1/finance/invoicing`                     | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Invoicing               | GET    | `/api/v1/finance/invoicing/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Invoicing               | POST   | `/api/v1/finance/invoicing`                     | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Payments                | POST   | `/api/v1/finance/payments/intents`              | intents                           | Authenticated; module capability + object/workspace scope | Full / deferred |
| Payments                | GET    | `/api/v1/finance/payments/{id}`                 | {id}                              | Authenticated; module capability + object/workspace scope | Full / deferred |
| Payments                | GET    | `/api/v1/finance/payments`                      | Read projection                   | Authenticated; module capability + object/workspace scope | Full / deferred |
| Refunds                 | GET    | `/api/v1/finance/refunds`                       | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Refunds                 | GET    | `/api/v1/finance/refunds/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Refunds                 | POST   | `/api/v1/finance/refunds`                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Refunds                 | POST   | `/api/v1/finance/refunds/{id}/approve`          | {id}/approve                      | Authenticated; module capability + object/workspace scope | Full / deferred |
| Insurance               | GET    | `/api/v1/finance/insurance`                     | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Insurance               | GET    | `/api/v1/finance/insurance/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Insurance               | POST   | `/api/v1/finance/insurance`                     | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage                | GET    | `/api/v1/finance/coverage`                      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage                | GET    | `/api/v1/finance/coverage/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage                | POST   | `/api/v1/finance/coverage`                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Coverage                | PATCH  | `/api/v1/finance/coverage/{id}`                 | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| Claims                  | GET    | `/api/v1/finance/claims`                        | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Claims                  | GET    | `/api/v1/finance/claims/{id}`                   | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Claims                  | POST   | `/api/v1/finance/claims`                        | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Claims                  | POST   | `/api/v1/finance/claims/{id}/submit`            | {id}/submit                       | Authenticated; module capability + object/workspace scope | Full / deferred |
| Claims                  | POST   | `/api/v1/finance/claims/{id}/review`            | {id}/review                       | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reimbursements          | GET    | `/api/v1/finance/reimbursements`                | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reimbursements          | GET    | `/api/v1/finance/reimbursements/{id}`           | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reimbursements          | POST   | `/api/v1/finance/reimbursements`                | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Receivables             | GET    | `/api/v1/finance/receivables`                   | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Receivables             | GET    | `/api/v1/finance/receivables/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Receivables             | POST   | `/api/v1/finance/receivables`                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Payables                | GET    | `/api/v1/finance/payables`                      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Payables                | GET    | `/api/v1/finance/payables/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Payables                | POST   | `/api/v1/finance/payables`                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Compensation            | GET    | `/api/v1/finance/compensation`                  | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Compensation            | GET    | `/api/v1/finance/compensation/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Compensation            | POST   | `/api/v1/finance/compensation`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Commissions             | GET    | `/api/v1/finance/commissions`                   | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Commissions             | GET    | `/api/v1/finance/commissions/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Commissions             | POST   | `/api/v1/finance/commissions`                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Settlements             | GET    | `/api/v1/finance/settlements`                   | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Settlements             | GET    | `/api/v1/finance/settlements/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Settlements             | POST   | `/api/v1/finance/settlements`                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Accounting              | GET    | `/api/v1/finance/accounting`                    | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Accounting              | GET    | `/api/v1/finance/accounting/{id}`               | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Accounting              | POST   | `/api/v1/finance/accounting`                    | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Ledgers                 | GET    | `/api/v1/finance/ledgers`                       | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Ledgers                 | GET    | `/api/v1/finance/ledgers/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| FinancialReconciliation | GET    | `/api/v1/finance/financial-reconciliation`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| FinancialReconciliation | GET    | `/api/v1/finance/financial-reconciliation/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| FinancialReporting      | GET    | `/api/v1/finance/financial-reporting`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| FinancialReporting      | GET    | `/api/v1/finance/financial-reporting/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |

### SupplyChain — 13 modules, 42 operations

| Module         | Method | Path                                        | Purpose                           | Access target                                             | Scope           |
| -------------- | ------ | ------------------------------------------- | --------------------------------- | --------------------------------------------------------- | --------------- |
| ProductCatalog | GET    | `/api/v1/supply-chain/product-catalog`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| ProductCatalog | GET    | `/api/v1/supply-chain/product-catalog/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| ProductCatalog | POST   | `/api/v1/supply-chain/product-catalog`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| ProductCatalog | PATCH  | `/api/v1/supply-chain/product-catalog/{id}` | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| Inventory      | GET    | `/api/v1/supply-chain/inventory`            | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Inventory      | GET    | `/api/v1/supply-chain/inventory/{id}`       | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Inventory      | POST   | `/api/v1/supply-chain/inventory`            | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Batches        | GET    | `/api/v1/supply-chain/batches`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Batches        | GET    | `/api/v1/supply-chain/batches/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Batches        | POST   | `/api/v1/supply-chain/batches`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Warehouses     | GET    | `/api/v1/supply-chain/warehouses`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Warehouses     | GET    | `/api/v1/supply-chain/warehouses/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Warehouses     | POST   | `/api/v1/supply-chain/warehouses`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Warehouses     | PATCH  | `/api/v1/supply-chain/warehouses/{id}`      | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| Suppliers      | GET    | `/api/v1/supply-chain/suppliers`            | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Suppliers      | GET    | `/api/v1/supply-chain/suppliers/{id}`       | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Suppliers      | POST   | `/api/v1/supply-chain/suppliers`            | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Suppliers      | PATCH  | `/api/v1/supply-chain/suppliers/{id}`       | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| Procurement    | GET    | `/api/v1/supply-chain/procurement`          | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Procurement    | GET    | `/api/v1/supply-chain/procurement/{id}`     | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Procurement    | POST   | `/api/v1/supply-chain/procurement`          | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Requisitions   | GET    | `/api/v1/supply-chain/requisitions`         | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Requisitions   | GET    | `/api/v1/supply-chain/requisitions/{id}`    | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Requisitions   | POST   | `/api/v1/supply-chain/requisitions`         | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| PurchaseOrders | GET    | `/api/v1/supply-chain/purchase-orders`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| PurchaseOrders | GET    | `/api/v1/supply-chain/purchase-orders/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| PurchaseOrders | POST   | `/api/v1/supply-chain/purchase-orders`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Receiving      | GET    | `/api/v1/supply-chain/receiving`            | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Receiving      | GET    | `/api/v1/supply-chain/receiving/{id}`       | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Receiving      | POST   | `/api/v1/supply-chain/receiving`            | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| StockTransfers | GET    | `/api/v1/supply-chain/stock-transfers`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| StockTransfers | GET    | `/api/v1/supply-chain/stock-transfers/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| StockTransfers | POST   | `/api/v1/supply-chain/stock-transfers`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Distribution   | GET    | `/api/v1/supply-chain/distribution`         | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Distribution   | GET    | `/api/v1/supply-chain/distribution/{id}`    | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Distribution   | POST   | `/api/v1/supply-chain/distribution`         | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Returns        | GET    | `/api/v1/supply-chain/returns`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Returns        | GET    | `/api/v1/supply-chain/returns/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Returns        | POST   | `/api/v1/supply-chain/returns`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Recalls        | GET    | `/api/v1/supply-chain/recalls`              | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Recalls        | GET    | `/api/v1/supply-chain/recalls/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Recalls        | POST   | `/api/v1/supply-chain/recalls`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |

### Interoperability — 9 modules, 31 operations

| Module                | Method | Path                                                    | Purpose                           | Access target                                                                | Scope           |
| --------------------- | ------ | ------------------------------------------------------- | --------------------------------- | ---------------------------------------------------------------------------- | --------------- |
| IntegrationGateway    | GET    | `/api/v1/interoperability/integration-gateway`          | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| IntegrationGateway    | GET    | `/api/v1/interoperability/integration-gateway/{id}`     | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| IntegrationGateway    | POST   | `/api/v1/interoperability/integration-gateway`          | Create authorized record/request  | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| ExternalOrganizations | GET    | `/api/v1/interoperability/external-organizations`       | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| ExternalOrganizations | GET    | `/api/v1/interoperability/external-organizations/{id}`  | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| ExternalOrganizations | POST   | `/api/v1/interoperability/external-organizations`       | Create authorized record/request  | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| ExternalOrganizations | PATCH  | `/api/v1/interoperability/external-organizations/{id}`  | Update allowlisted mutable fields | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| ExternalSystems       | GET    | `/api/v1/external-systems`                              | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ExternalSystems       | GET    | `/api/v1/external-systems/{id}`                         | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ExternalSystems       | POST   | `/api/v1/external-systems`                              | Create authorized record/request  | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ExternalSystems       | PATCH  | `/api/v1/external-systems/{id}`                         | Update allowlisted mutable fields | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ExternalSystems       | POST   | `/api/v1/external-systems/{id}/disable`                 | {id}/disable                      | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ConnectionManagement  | GET    | `/api/v1/system-connections`                            | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ConnectionManagement  | GET    | `/api/v1/system-connections/{id}`                       | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ConnectionManagement  | POST   | `/api/v1/system-connections`                            | Create authorized record/request  | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ConnectionManagement  | POST   | `/api/v1/system-connections/{id}/activate`              | {id}/activate                     | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| ConnectionManagement  | POST   | `/api/v1/system-connections/{id}/revoke`                | {id}/revoke                       | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| DataExchange          | GET    | `/api/v1/exchanges`                                     | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| DataExchange          | GET    | `/api/v1/exchanges/{id}`                                | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| DataExchange          | POST   | `/api/v1/exchanges/fhir/bundles`                        | fhir/bundles                      | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| DataExchange          | POST   | `/api/v1/exchanges/{id}/retry`                          | {id}/retry                        | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| DataTransformation    | GET    | `/api/v1/transformations/{id}`                          | {id}                              | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| PatientMatching       | GET    | `/api/v1/interoperability/patient-matching`             | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| PatientMatching       | GET    | `/api/v1/interoperability/patient-matching/{id}`        | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| PatientMatching       | POST   | `/api/v1/interoperability/patient-matching/candidates`  | candidates                        | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| PatientMatching       | POST   | `/api/v1/interoperability/patient-matching/{id}/review` | {id}/review                       | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| Synchronization       | GET    | `/api/v1/synchronizations`                              | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| Synchronization       | GET    | `/api/v1/synchronizations/{id}`                         | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| Synchronization       | POST   | `/api/v1/synchronizations/{id}/retry`                   | {id}/retry                        | Integration capability; workspace scope; exchange ingress service credential | MVP             |
| Reconciliation        | GET    | `/api/v1/interoperability/reconciliation`               | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |
| Reconciliation        | GET    | `/api/v1/interoperability/reconciliation/{id}`          | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | Full / deferred |

### Intelligence — 9 modules, 27 operations

| Module            | Method | Path                                           | Purpose                           | Access target                                             | Scope           |
| ----------------- | ------ | ---------------------------------------------- | --------------------------------- | --------------------------------------------------------- | --------------- |
| Conversations     | GET    | `/api/v1/intelligence/conversations`           | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Conversations     | GET    | `/api/v1/intelligence/conversations/{id}`      | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| Conversations     | POST   | `/api/v1/intelligence/conversations`           | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Assistance        | POST   | `/api/v1/assistance/explain-report`            | explain report                    | Patient/clinician; authorized minimal context             | MVP             |
| Assistance        | POST   | `/api/v1/assistance/summarize-records`         | summarize records                 | Patient/clinician; authorized minimal context             | MVP             |
| Assistance        | POST   | `/api/v1/assistance/messages`                  | messages                          | Patient/clinician; authorized minimal context             | MVP             |
| AssistedTasks     | GET    | `/api/v1/intelligence/assisted-tasks`          | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| AssistedTasks     | GET    | `/api/v1/intelligence/assisted-tasks/{id}`     | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| AssistedTasks     | POST   | `/api/v1/intelligence/assisted-tasks`          | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| AssistedWorkflows | GET    | `/api/v1/intelligence/assisted-workflows`      | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| AssistedWorkflows | GET    | `/api/v1/intelligence/assisted-workflows/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| AssistedWorkflows | POST   | `/api/v1/intelligence/assisted-workflows`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| KnowledgeAccess   | GET    | `/api/v1/intelligence/knowledge-access`        | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| KnowledgeAccess   | GET    | `/api/v1/intelligence/knowledge-access/{id}`   | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| KnowledgeAccess   | POST   | `/api/v1/intelligence/knowledge-access`        | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| AISettings        | GET    | `/api/v1/intelligence/ai-settings`             | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| AISettings        | GET    | `/api/v1/intelligence/ai-settings/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| AISettings        | POST   | `/api/v1/intelligence/ai-settings`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| AISettings        | PATCH  | `/api/v1/intelligence/ai-settings/{id}`        | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIUsage           | GET    | `/api/v1/intelligence/ai-usage`                | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIUsage           | GET    | `/api/v1/intelligence/ai-usage/{id}`           | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIFeedback        | GET    | `/api/v1/intelligence/ai-feedback`             | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIFeedback        | GET    | `/api/v1/intelligence/ai-feedback/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIFeedback        | POST   | `/api/v1/intelligence/ai-feedback`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIReview          | GET    | `/api/v1/intelligence/ai-review`               | List scoped records               | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIReview          | GET    | `/api/v1/intelligence/ai-review/{id}`          | Read scoped record                | Authenticated; module capability + object/workspace scope | Full / deferred |
| AIReview          | POST   | `/api/v1/intelligence/ai-review`               | Create authorized record/request  | Authenticated; module capability + object/workspace scope | Full / deferred |

### Privacy — 6 modules, 24 operations

| Module              | Method | Path                                         | Purpose                           | Access target                                                      | Scope           |
| ------------------- | ------ | -------------------------------------------- | --------------------------------- | ------------------------------------------------------------------ | --------------- |
| ConsentManagement   | GET    | `/api/v1/consents`                           | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| ConsentManagement   | GET    | `/api/v1/consents/{id}`                      | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| ConsentManagement   | POST   | `/api/v1/consents`                           | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| ConsentManagement   | POST   | `/api/v1/consents/{id}/deny`                 | {id}/deny                         | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| ConsentManagement   | POST   | `/api/v1/consents/{id}/revoke`               | {id}/revoke                       | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| AccessGrants        | GET    | `/api/v1/privacy/access-grants`              | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy | Full / deferred |
| AccessGrants        | GET    | `/api/v1/privacy/access-grants/{id}`         | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy | Full / deferred |
| AccessGrants        | POST   | `/api/v1/privacy/access-grants`              | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy | Full / deferred |
| AccessGrants        | POST   | `/api/v1/privacy/access-grants/{id}/revoke`  | {id}/revoke                       | Patient/authorized delegate or scoped participant; explicit policy | Full / deferred |
| RecordSharing       | GET    | `/api/v1/record-shares`                      | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| RecordSharing       | GET    | `/api/v1/record-shares/{id}`                 | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| RecordSharing       | POST   | `/api/v1/record-shares`                      | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| RecordSharing       | POST   | `/api/v1/record-shares/{id}/revoke`          | {id}/revoke                       | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| RecordSharing       | POST   | `/api/v1/record-shares/resolve`              | resolve                           | Patient/authorized delegate or scoped participant; explicit policy | MVP             |
| PrivacyPreferences  | GET    | `/api/v1/privacy/privacy-preferences`        | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| PrivacyPreferences  | GET    | `/api/v1/privacy/privacy-preferences/{id}`   | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| PrivacyPreferences  | POST   | `/api/v1/privacy/privacy-preferences`        | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | Full / deferred |
| PrivacyPreferences  | PATCH  | `/api/v1/privacy/privacy-preferences/{id}`   | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | Full / deferred |
| DataSubjectRequests | GET    | `/api/v1/privacy/data-subject-requests`      | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| DataSubjectRequests | GET    | `/api/v1/privacy/data-subject-requests/{id}` | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| DataSubjectRequests | POST   | `/api/v1/privacy/data-subject-requests`      | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | Full / deferred |
| DataRetention       | GET    | `/api/v1/privacy/data-retention`             | List scoped records               | Authenticated; module capability + object/workspace scope          | Full / deferred |
| DataRetention       | GET    | `/api/v1/privacy/data-retention/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope          | Full / deferred |
| DataRetention       | POST   | `/api/v1/privacy/data-retention/{id}/review` | {id}/review                       | Authenticated; module capability + object/workspace scope          | Full / deferred |

### Governance — 10 modules, 32 operations

| Module             | Method | Path                                          | Purpose                           | Access target                                | Scope           |
| ------------------ | ------ | --------------------------------------------- | --------------------------------- | -------------------------------------------- | --------------- |
| Policies           | GET    | `/api/v1/governance/policies`                 | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Policies           | GET    | `/api/v1/governance/policies/{id}`            | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Policies           | POST   | `/api/v1/governance/policies`                 | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Policies           | PATCH  | `/api/v1/governance/policies/{id}`            | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |
| Compliance         | GET    | `/api/v1/governance/compliance`               | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Compliance         | GET    | `/api/v1/governance/compliance/{id}`          | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Compliance         | POST   | `/api/v1/governance/compliance`               | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Compliance         | PATCH  | `/api/v1/governance/compliance/{id}`          | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |
| Assurance          | GET    | `/api/v1/governance/assurance`                | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Assurance          | GET    | `/api/v1/governance/assurance/{id}`           | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Assurance          | POST   | `/api/v1/governance/assurance`                | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| QualityManagement  | GET    | `/api/v1/governance/quality-management`       | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| QualityManagement  | GET    | `/api/v1/governance/quality-management/{id}`  | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| QualityManagement  | POST   | `/api/v1/governance/quality-management`       | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| RiskManagement     | GET    | `/api/v1/governance/risk-management`          | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| RiskManagement     | GET    | `/api/v1/governance/risk-management/{id}`     | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| RiskManagement     | POST   | `/api/v1/governance/risk-management`          | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| ClinicalSafety     | GET    | `/api/v1/governance/clinical-safety`          | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| ClinicalSafety     | GET    | `/api/v1/governance/clinical-safety/{id}`     | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| ClinicalSafety     | POST   | `/api/v1/governance/clinical-safety`          | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| IncidentManagement | GET    | `/api/v1/governance/incident-management`      | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| IncidentManagement | GET    | `/api/v1/governance/incident-management/{id}` | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| IncidentManagement | POST   | `/api/v1/governance/incident-management`      | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| AIGovernance       | GET    | `/api/v1/governance/ai-governance`            | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| AIGovernance       | GET    | `/api/v1/governance/ai-governance/{id}`       | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| AIGovernance       | POST   | `/api/v1/governance/ai-governance`            | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Complaints         | GET    | `/api/v1/governance/complaints`               | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Complaints         | GET    | `/api/v1/governance/complaints/{id}`          | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Complaints         | POST   | `/api/v1/governance/complaints`               | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Disputes           | GET    | `/api/v1/governance/disputes`                 | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Disputes           | GET    | `/api/v1/governance/disputes/{id}`            | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Disputes           | POST   | `/api/v1/governance/disputes`                 | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |

### Analytics — 6 modules, 13 operations

| Module               | Method | Path                                           | Purpose             | Access target                                             | Scope           |
| -------------------- | ------ | ---------------------------------------------- | ------------------- | --------------------------------------------------------- | --------------- |
| BusinessAnalytics    | GET    | `/api/v1/analytics/business-analytics`         | List scoped records | Authenticated; module capability + object/workspace scope | Full / deferred |
| BusinessAnalytics    | GET    | `/api/v1/analytics/business-analytics/{id}`    | Read scoped record  | Authenticated; module capability + object/workspace scope | Full / deferred |
| ClinicalAnalytics    | GET    | `/api/v1/analytics/clinical-analytics`         | List scoped records | Authenticated; module capability + object/workspace scope | Full / deferred |
| ClinicalAnalytics    | GET    | `/api/v1/analytics/clinical-analytics/{id}`    | Read scoped record  | Authenticated; module capability + object/workspace scope | Full / deferred |
| OperationalAnalytics | GET    | `/api/v1/analytics/operational-analytics`      | List scoped records | Authenticated; module capability + object/workspace scope | Full / deferred |
| OperationalAnalytics | GET    | `/api/v1/analytics/operational-analytics/{id}` | Read scoped record  | Authenticated; module capability + object/workspace scope | Full / deferred |
| PopulationHealth     | GET    | `/api/v1/analytics/population-health`          | List scoped records | Authenticated; module capability + object/workspace scope | Full / deferred |
| PopulationHealth     | GET    | `/api/v1/analytics/population-health/{id}`     | Read scoped record  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Dashboards           | GET    | `/api/v1/dashboards/patient`                   | patient             | Authenticated; module capability + object/workspace scope | MVP             |
| Dashboards           | GET    | `/api/v1/dashboards/workspace`                 | workspace           | Authenticated; module capability + object/workspace scope | MVP             |
| Dashboards           | GET    | `/api/v1/dashboards/admin`                     | admin               | Authenticated; module capability + object/workspace scope | MVP             |
| Reporting            | GET    | `/api/v1/analytics/reporting`                  | List scoped records | Authenticated; module capability + object/workspace scope | Full / deferred |
| Reporting            | GET    | `/api/v1/analytics/reporting/{id}`             | Read scoped record  | Authenticated; module capability + object/workspace scope | Full / deferred |

### ContentManagement — 7 modules, 30 operations

| Module          | Method | Path                                                    | Purpose                           | Access target                                | Scope           |
| --------------- | ------ | ------------------------------------------------------- | --------------------------------- | -------------------------------------------- | --------------- |
| Pages           | GET    | `/api/v1/content-management/pages`                      | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Pages           | GET    | `/api/v1/content-management/pages/{id}`                 | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Pages           | POST   | `/api/v1/content-management/pages`                      | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Pages           | PATCH  | `/api/v1/content-management/pages/{id}`                 | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |
| Pages           | POST   | `/api/v1/content-management/pages/{id}/publish`         | {id}/publish                      | Explicit admin/governance capability; scoped | Full / deferred |
| Articles        | GET    | `/api/v1/content-management/articles`                   | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Articles        | GET    | `/api/v1/content-management/articles/{id}`              | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Articles        | POST   | `/api/v1/content-management/articles`                   | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Articles        | PATCH  | `/api/v1/content-management/articles/{id}`              | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |
| Articles        | POST   | `/api/v1/content-management/articles/{id}/publish`      | {id}/publish                      | Explicit admin/governance capability; scoped | Full / deferred |
| Announcements   | GET    | `/api/v1/content-management/announcements`              | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Announcements   | GET    | `/api/v1/content-management/announcements/{id}`         | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Announcements   | POST   | `/api/v1/content-management/announcements`              | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Announcements   | PATCH  | `/api/v1/content-management/announcements/{id}`         | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |
| Announcements   | POST   | `/api/v1/content-management/announcements/{id}/publish` | {id}/publish                      | Explicit admin/governance capability; scoped | Full / deferred |
| Banners         | GET    | `/api/v1/content-management/banners`                    | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Banners         | GET    | `/api/v1/content-management/banners/{id}`               | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Banners         | POST   | `/api/v1/content-management/banners`                    | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| Banners         | PATCH  | `/api/v1/content-management/banners/{id}`               | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |
| FeaturedContent | GET    | `/api/v1/content-management/featured-content`           | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| FeaturedContent | GET    | `/api/v1/content-management/featured-content/{id}`      | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| FeaturedContent | POST   | `/api/v1/content-management/featured-content`           | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| FeaturedContent | PATCH  | `/api/v1/content-management/featured-content/{id}`      | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |
| Media           | GET    | `/api/v1/content-management/media`                      | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| Media           | GET    | `/api/v1/content-management/media/{id}`                 | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| Media           | POST   | `/api/v1/content-management/media`                      | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| SEO             | GET    | `/api/v1/content-management/seo`                        | List scoped records               | Explicit admin/governance capability; scoped | Full / deferred |
| SEO             | GET    | `/api/v1/content-management/seo/{id}`                   | Read scoped record                | Explicit admin/governance capability; scoped | Full / deferred |
| SEO             | POST   | `/api/v1/content-management/seo`                        | Create authorized record/request  | Explicit admin/governance capability; scoped | Full / deferred |
| SEO             | PATCH  | `/api/v1/content-management/seo/{id}`                   | Update allowlisted mutable fields | Explicit admin/governance capability; scoped | Full / deferred |

### SharedServices — 8 modules, 26 operations

| Module             | Method | Path                                                  | Purpose                          | Access target                                             | Scope           |
| ------------------ | ------ | ----------------------------------------------------- | -------------------------------- | --------------------------------------------------------- | --------------- |
| Communication      | GET    | `/api/v1/shared-services/communication`               | List scoped records              | Authenticated; module capability + object/workspace scope | Full / deferred |
| Communication      | GET    | `/api/v1/shared-services/communication/{id}`          | Read scoped record               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Communication      | POST   | `/api/v1/shared-services/communication`               | Create authorized record/request | Authenticated; module capability + object/workspace scope | Full / deferred |
| Notifications      | GET    | `/api/v1/shared-services/notifications`               | List scoped records              | Authenticated; module capability + object/workspace scope | Full / deferred |
| Notifications      | GET    | `/api/v1/shared-services/notifications/{id}`          | Read scoped record               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Notifications      | POST   | `/api/v1/shared-services/notifications/{id}/read`     | {id}/read                        | Authenticated; module capability + object/workspace scope | Full / deferred |
| Messaging          | GET    | `/api/v1/shared-services/messaging`                   | List scoped records              | Authenticated; module capability + object/workspace scope | Full / deferred |
| Messaging          | GET    | `/api/v1/shared-services/messaging/{id}`              | Read scoped record               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Messaging          | POST   | `/api/v1/shared-services/messaging`                   | Read projection                  | Authenticated; module capability + object/workspace scope | Full / deferred |
| DocumentManagement | GET    | `/api/v1/documents`                                   | List scoped records              | Authenticated; module capability + object/workspace scope | MVP             |
| DocumentManagement | GET    | `/api/v1/documents/{id}`                              | Read scoped record               | Authenticated; module capability + object/workspace scope | MVP             |
| DocumentManagement | POST   | `/api/v1/documents`                                   | Create authorized record/request | Authenticated; module capability + object/workspace scope | MVP             |
| DocumentManagement | GET    | `/api/v1/documents/{id}/download`                     | {id}/download                    | Authenticated; module capability + object/workspace scope | MVP             |
| DocumentManagement | POST   | `/api/v1/documents/{id}/archive`                      | {id}/archive                     | Authenticated; module capability + object/workspace scope | MVP             |
| Search             | GET    | `/api/v1/shared-services/search`                      | Read projection                  | Authenticated; module capability + object/workspace scope | Full / deferred |
| Workflow           | GET    | `/api/v1/shared-services/workflow`                    | List scoped records              | Authenticated; module capability + object/workspace scope | Full / deferred |
| Workflow           | GET    | `/api/v1/shared-services/workflow/{id}`               | Read scoped record               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Workflow           | POST   | `/api/v1/shared-services/workflow`                    | Create authorized record/request | Authenticated; module capability + object/workspace scope | Full / deferred |
| Webhooks           | GET    | `/api/v1/shared-services/webhooks`                    | List scoped records              | Authenticated; module capability + object/workspace scope | Full / deferred |
| Webhooks           | GET    | `/api/v1/shared-services/webhooks/{id}`               | Read scoped record               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks`                    | Create authorized record/request | Authenticated; module capability + object/workspace scope | Full / deferred |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks/{id}/rotate-secret` | {id}/rotate secret               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks/{id}/disable`       | {id}/disable                     | Authenticated; module capability + object/workspace scope | Full / deferred |
| Support            | GET    | `/api/v1/shared-services/support`                     | List scoped records              | Authenticated; module capability + object/workspace scope | Full / deferred |
| Support            | GET    | `/api/v1/shared-services/support/{id}`                | Read scoped record               | Authenticated; module capability + object/workspace scope | Full / deferred |
| Support            | POST   | `/api/v1/shared-services/support`                     | Create authorized record/request | Authenticated; module capability + object/workspace scope | Full / deferred |

### Request and response conventions

GET collections: `q`, allowlisted `filter[...]`, `sort` (allowlisted, `-` descending), `page`, bounded `per_page`; filter and paginate after authorization. Discovery may use category, profession, organizationType, specialty and location; only public fields. No arbitrary SQL column or URL parameters. POST JSON validated by module Requests; file upload multipart with size/type checks; PATCH allowlisted fields and optimistic concurrency for mutable records. Clinical changes use amendment records and provenance. `Idempotency-Key` for retryable writes/exchanges; no automatic retry of non-idempotent operations without protection. Proposed responses: 200 read/update, 201 create, 202 queued, 204 no content, 400 malformed, 401 unauthenticated, 403 forbidden, 404 absent or concealed, 409 conflict, 422 validation, 429 throttled, 503 dependency unavailable. Normalize errors without PHI; include correlation ID. Exact payload schemas remain to be approved in OpenAPI.

## 5. Proposed private FastAPI routes

Laravel is the only application gateway. Service identity, scoped purpose, minimal authorized context and correlation ID are required. No direct browser requests, unrestricted patient lookup or autonomous clinical writes. These operations are target interfaces, not live routes.

| Feature                  | Method | Path                                       | Access                                      | Priority            |
| ------------------------ | ------ | ------------------------------------------ | ------------------------------------------- | ------------------- |
| assistant                | POST   | /v1/assistant/messages                     | Service token + purpose; safety/size limits | P0 candidate        |
| assistant                | POST   | /v1/assistant/explain-report               | Service token + purpose; safety/size limits | P0 candidate        |
| agents                   | POST   | /v1/agents/runs                            | Service token + purpose; safety/size limits | Optional / deferred |
| clinical_intelligence    | POST   | /v1/clinical-intelligence/clinical-summary | Service token + purpose; safety/size limits | Optional / deferred |
| operational_intelligence | POST   | /v1/operational-intelligence/summarize     | Service token + purpose; safety/size limits | Optional / deferred |
| population_health        | POST   | /v1/population-health/aggregate-insights   | Service token + purpose; safety/size limits | Optional / deferred |
| knowledge                | POST   | /v1/knowledge/search                       | Service token + purpose; safety/size limits | Optional / deferred |
| retrieval                | POST   | /v1/retrieval/search                       | Service token + purpose; safety/size limits | Optional / deferred |
| embeddings               | POST   | /v1/embeddings/embed                       | Service token + purpose; safety/size limits | Optional / deferred |
| documents                | POST   | /v1/documents/analyze                      | Service token + purpose; safety/size limits | Optional / deferred |
| summarization            | POST   | /v1/summarization/summarize                | Service token + purpose; safety/size limits | P0 candidate        |
| extraction               | POST   | /v1/extraction/extract                     | Service token + purpose; safety/size limits | Optional / deferred |
| classification           | POST   | /v1/classification/classify                | Service token + purpose; safety/size limits | Optional / deferred |
| recommendations          | POST   | /v1/recommendations/suggest                | Service token + purpose; safety/size limits | Optional / deferred |
| workflows                | POST   | /v1/workflows/runs                         | Service token + purpose; safety/size limits | Optional / deferred |
| executions               | POST   | /v1/executions/status                      | Service token + purpose; safety/size limits | Optional / deferred |
| safety                   | POST   | /v1/safety/check                           | Service token + purpose; safety/size limits | P0 candidate        |
| evaluation               | POST   | /v1/evaluation/evaluate                    | Service token + purpose; safety/size limits | Optional / deferred |

AI result contract: task/request ID, source references, output, warnings, model/demo mode, status. Evaluation uses synthetic fixtures; restrict to internal operator/service scope. Long-running jobs may use queued Laravel orchestration; do not expose raw model credentials or prompts.

## 6. Interoperability and other ingress

| Method | Path / interface                             | Policy                                                                                                                                                             |
| ------ | -------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| POST   | /api/v1/exchanges/fhir/bundles               | Proposed limited FHIR R4 Patient, Observation, DiagnosticReport, Bundle; authenticated external system, connection scope, patient mapping, provenance, idempotency |
| GET    | /api/v1/exchanges/{id}                       | Scoped exchange status                                                                                                                                             |
| POST   | /api/v1/exchanges/{id}/retry                 | Authorized retry, idempotency                                                                                                                                      |
| GET    | /api/v1/transformations/{id}                 | Scoped mapping outcome; transformation itself internal                                                                                                             |
| POST   | /api/v1/record-shares/resolve                | Token in body; validate expiry, revocation, recipient and purpose                                                                                                  |
| POST   | /api/v1/integrations/webhooks/{connectionId} | Proposed full-only inbound adapter; verify signature, replay protection and allowlist; not part of MVP                                                             |
| POST   | /api/v1/finance/payment-callbacks/{provider} | Proposed full-only payment callback; verify provider signature, replay protection, reconcile against ledger                                                        |

No claim of full FHIR REST server or conformance. HL7 v2, DICOM and real partner interfaces are deferred until explicit integration contracts. Background workers, scheduler, database and Redis are internal processes, not public HTTP routes. Webhook callbacks require separate approval before exposure.

## 7. Cross-application integration

| Consumer | Route family                                                      | Shared ownership                                    |
| -------- | ----------------------------------------------------------------- | --------------------------------------------------- |
| Web      | Discovery public GET                                              | api-client/endpoints/healthcare-access + contracts  |
| Account  | Auth, identity, verification, memberships                         | auth + platform endpoints                           |
| Portal   | Personal health, connections, consent, clinical reads, assistance | domain endpoints + contracts                        |
| Provider | Workspace, clinical, diagnostic, integration operations           | domain endpoints + workspace policies               |
| Admin    | Verification, catalogues, audit, governance                       | domain endpoints + explicit admin permissions       |
| Laravel  | Private AI and external exchange                                  | server-only gateway; no frontend client credentials |

Feature-level api/ contains query keys/cache invalidation and calls shared endpoints. Shared api-client owns transport and query serialization; contracts owns schemas; auth owns session helpers; permissions owns UI visibility only. Laravel enforces authorization, consent, role and object scope on every request.

## 8. Counts and verification

| App      | Unique page paths |
| -------- | ----------------- |
| web      | 30                |
| account  | 39                |
| portal   | 94                |
| provider | 199               |
| admin    | 103               |
| Total    | 465               |

| API domain           | Module boundaries | Proposed HTTP operations |
| -------------------- | ----------------- | ------------------------ |
| Platform             | 15                | 54                       |
| HealthcareNetwork    | 14                | 56                       |
| PersonalHealth       | 8                 | 15                       |
| Clinical             | 13                | 49                       |
| CareDelivery         | 18                | 59                       |
| Diagnostics          | 9                 | 29                       |
| MedicationManagement | 7                 | 24                       |
| HealthcareOperations | 18                | 59                       |
| MedicalResponse      | 13                | 41                       |
| HealthcareAccess     | 12                | 53                       |
| Finance              | 20                | 62                       |
| SupplyChain          | 13                | 42                       |
| Interoperability     | 9                 | 31                       |
| Intelligence         | 9                 | 27                       |
| Privacy              | 6                 | 24                       |
| Governance           | 10                | 32                       |
| Analytics            | 6                 | 13                       |
| ContentManagement    | 7                 | 30                       |
| SharedServices       | 8                 | 26                       |
| Total                | 215               | 726                      |

AI feature boundaries: 17; proposed AI operations: 18. Counts exclude framework metadata, health, optional callbacks and CLI. Full registry includes MVP route families; proposed API operations are not a claim of an exhaustive final business contract. Some full modules have conservative read/list or create-request interfaces pending workflow approval.

Acceptance: reconcile Laravel `php artisan route:list`, FastAPI OpenAPI in local environment, Next.js build route manifest, package exports, schema and policy tests. Test unauthorized cross-workspace access, revoked consent, public field leakage, malformed/duplicate exchange, session expiry and AI source grounding. Full dependency/runtime builds were not executed for this documentation task. Historical routes and old naming require migration review; no automatic deletion or redirection.

## Active MVP inclusion revision v1.2

All eleven approved additions were already represented in this full-project registry. Their inclusion is now MVP v1.2; the historical full-project count remains 465, and the active MVP count is 190 (23/20/53/59/35). No new full-project path or business API contract. Supporting API dispositions are in the repository API_INVENTORY.md.
