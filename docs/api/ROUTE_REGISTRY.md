# SwasthoLink — Full Product Route Registry

**Status:** Canonical target inventory for implementation; registration and release evidence required.

## 1. Routing and deployment

Use the existing single public origin with native mounts `/account`, `/portal`, `/provider`, `/admin`; Web owns `/`, Laravel `/api/*`, FastAPI is private. Page paths below are app-relative. The current candidate origin is `https://swastholink.vercel.app`; a custom production origin requires controlled migration, DNS, TLS, cookies and redirect verification. No locale prefix, developer app, or n8n. Route groups are not URL segments. All pages are GET navigation; mutations use APIs.

## 2. Frontend pages

### Web — 30 pages

| Method | App-relative path                          | Access target | Target file (source-derived)                                                    |
| ------ | ------------------------------------------ | ------------- | ------------------------------------------------------------------------------- |
| GET    | `/`                                        | Public        | `apps/web/src/app/(marketing)/page.tsx`                                         |
| GET    | `/about`                                   | Public        | `apps/web/src/app/(marketing)/about/page.tsx`                                   |
| GET    | `/careers`                                 | Public        | `apps/web/src/app/(marketing)/careers/page.tsx`                                 |
| GET    | `/careers/[slug]`                          | Public        | `apps/web/src/app/(marketing)/careers/[slug]/page.tsx`                          |
| GET    | `/contact`                                 | Public        | `apps/web/src/app/(marketing)/contact/page.tsx`                                 |
| GET    | `/cookies`                                 | Public        | `apps/web/src/app/(legal)/cookies/page.tsx`                                     |
| GET    | `/faq`                                     | Public        | `apps/web/src/app/(marketing)/faq/page.tsx`                                     |
| GET    | `/help`                                    | Public        | `apps/web/src/app/(marketing)/help/page.tsx`                                    |
| GET    | `/help/[slug]`                             | Public        | `apps/web/src/app/(marketing)/help/[slug]/page.tsx`                             |
| GET    | `/how-it-works`                            | Public        | `apps/web/src/app/(marketing)/how-it-works/page.tsx`                            |
| GET    | `/news`                                    | Public        | `apps/web/src/app/(marketing)/news/page.tsx`                                    |
| GET    | `/news/[slug]`                             | Public        | `apps/web/src/app/(marketing)/news/[slug]/page.tsx`                             |
| GET    | `/organizations`                           | Public        | `apps/web/src/app/(discovery)/organizations/page.tsx`                           |
| GET    | `/organizations/[organizationType]`        | Public        | `apps/web/src/app/(discovery)/organizations/[organizationType]/page.tsx`        |
| GET    | `/organizations/[organizationType]/[slug]` | Public        | `apps/web/src/app/(discovery)/organizations/[organizationType]/[slug]/page.tsx` |
| GET    | `/packages`                                | Public        | `apps/web/src/app/(discovery)/packages/page.tsx`                                |
| GET    | `/packages/[slug]`                         | Public        | `apps/web/src/app/(discovery)/packages/[slug]/page.tsx`                         |
| GET    | `/partners`                                | Public        | `apps/web/src/app/(marketing)/partners/page.tsx`                                |
| GET    | `/privacy`                                 | Public        | `apps/web/src/app/(legal)/privacy/page.tsx`                                     |
| GET    | `/professionals`                           | Public        | `apps/web/src/app/(discovery)/professionals/page.tsx`                           |
| GET    | `/professionals/[profession]`              | Public        | `apps/web/src/app/(discovery)/professionals/[profession]/page.tsx`              |
| GET    | `/professionals/[profession]/[slug]`       | Public        | `apps/web/src/app/(discovery)/professionals/[profession]/[slug]/page.tsx`       |
| GET    | `/search`                                  | Public        | `apps/web/src/app/(discovery)/search/page.tsx`                                  |
| GET    | `/services`                                | Public        | `apps/web/src/app/(discovery)/services/page.tsx`                                |
| GET    | `/services/[slug]`                         | Public        | `apps/web/src/app/(discovery)/services/[slug]/page.tsx`                         |
| GET    | `/specialties`                             | Public        | `apps/web/src/app/(discovery)/specialties/page.tsx`                             |
| GET    | `/specialties/[slug]`                      | Public        | `apps/web/src/app/(discovery)/specialties/[slug]/page.tsx`                      |
| GET    | `/terms`                                   | Public        | `apps/web/src/app/(legal)/terms/page.tsx`                                       |
| GET    | `/tests`                                   | Public        | `apps/web/src/app/(discovery)/tests/page.tsx`                                   |
| GET    | `/tests/[slug]`                            | Public        | `apps/web/src/app/(discovery)/tests/[slug]/page.tsx`                            |

### Account — 39 pages

| Method | App-relative path          | Access target                       | Target file (source-derived)                                         |
| ------ | -------------------------- | ----------------------------------- | -------------------------------------------------------------------- |
| GET    | `/`                        | Own identity / session              | `apps/account/src/app/page.tsx`                                      |
| GET    | `/access`                  | Own identity / session              | `apps/account/src/app/(account)/access/page.tsx`                     |
| GET    | `/connected-apps`          | Own identity / session              | `apps/account/src/app/(account)/connected-apps/page.tsx`             |
| GET    | `/forgot-password`         | Guest / challenge or callback token | `apps/account/src/app/(auth)/forgot-password/page.tsx`               |
| GET    | `/identity`                | Own identity / session              | `apps/account/src/app/(account)/identity/page.tsx`                   |
| GET    | `/invitations`             | Own identity / session              | `apps/account/src/app/(account)/invitations/page.tsx`                |
| GET    | `/login`                   | Guest / challenge or callback token | `apps/account/src/app/(auth)/login/page.tsx`                         |
| GET    | `/memberships`             | Own identity / session              | `apps/account/src/app/(account)/memberships/page.tsx`                |
| GET    | `/mfa`                     | Guest / challenge or callback token | `apps/account/src/app/(auth)/mfa/page.tsx`                           |
| GET    | `/notifications`           | Own identity / session              | `apps/account/src/app/(account)/notifications/page.tsx`              |
| GET    | `/onboarding/account-type` | Own identity / session              | `apps/account/src/app/(onboarding)/onboarding/account-type/page.tsx` |
| GET    | `/onboarding/complete`     | Own identity / session              | `apps/account/src/app/(onboarding)/onboarding/complete/page.tsx`     |
| GET    | `/onboarding/identity`     | Own identity / session              | `apps/account/src/app/(onboarding)/onboarding/identity/page.tsx`     |
| GET    | `/onboarding/organization` | Own identity / session              | `apps/account/src/app/(onboarding)/onboarding/organization/page.tsx` |
| GET    | `/onboarding/patient`      | Own identity / session              | `apps/account/src/app/(onboarding)/onboarding/patient/page.tsx`      |
| GET    | `/onboarding/professional` | Own identity / session              | `apps/account/src/app/(onboarding)/onboarding/professional/page.tsx` |
| GET    | `/onboarding/provider`     | Own identity / session              | `apps/account/src/app/(onboarding)/onboarding/provider/page.tsx`     |
| GET    | `/organizations`           | Own identity / session              | `apps/account/src/app/(account)/organizations/page.tsx`              |
| GET    | `/overview`                | Own identity / session              | `apps/account/src/app/(account)/overview/page.tsx`                   |
| GET    | `/participation`           | Own identity / session              | `apps/account/src/app/(account)/participation/page.tsx`              |
| GET    | `/preferences`             | Own identity / session              | `apps/account/src/app/(account)/preferences/page.tsx`                |
| GET    | `/privacy`                 | Own identity / session              | `apps/account/src/app/(account)/privacy/page.tsx`                    |
| GET    | `/profile`                 | Own identity / session              | `apps/account/src/app/(account)/profile/page.tsx`                    |
| GET    | `/register`                | Guest / challenge or callback token | `apps/account/src/app/(auth)/register/page.tsx`                      |
| GET    | `/reset-password`          | Guest / challenge or callback token | `apps/account/src/app/(auth)/reset-password/page.tsx`                |
| GET    | `/security`                | Own identity / session              | `apps/account/src/app/(security)/security/page.tsx`                  |
| GET    | `/security/activity`       | Own identity / session              | `apps/account/src/app/(security)/security/activity/page.tsx`         |
| GET    | `/security/authenticator`  | Own identity / session              | `apps/account/src/app/(security)/security/authenticator/page.tsx`    |
| GET    | `/security/backup-codes`   | Own identity / session              | `apps/account/src/app/(security)/security/backup-codes/page.tsx`     |
| GET    | `/security/devices`        | Own identity / session              | `apps/account/src/app/(security)/security/devices/page.tsx`          |
| GET    | `/security/mfa`            | Own identity / session              | `apps/account/src/app/(security)/security/mfa/page.tsx`              |
| GET    | `/security/password`       | Own identity / session              | `apps/account/src/app/(security)/security/password/page.tsx`         |
| GET    | `/security/recovery`       | Own identity / session              | `apps/account/src/app/(security)/security/recovery/page.tsx`         |
| GET    | `/security/sessions`       | Own identity / session              | `apps/account/src/app/(security)/security/sessions/page.tsx`         |
| GET    | `/verification`            | Own identity / session              | `apps/account/src/app/(account)/verification/page.tsx`               |
| GET    | `/verify-email`            | Guest / challenge or callback token | `apps/account/src/app/(auth)/verify-email/page.tsx`                  |
| GET    | `/verify-otp`              | Guest / challenge or callback token | `apps/account/src/app/(auth)/verify-otp/page.tsx`                    |
| GET    | `/verify-phone`            | Guest / challenge or callback token | `apps/account/src/app/(auth)/verify-phone/page.tsx`                  |
| GET    | `/welcome`                 | Own identity / session              | `apps/account/src/app/(onboarding)/welcome/page.tsx`                 |

### Portal — 97 pages

| Method | App-relative path                         | Access target                           | Target file (source-derived)                                                    |
| ------ | ----------------------------------------- | --------------------------------------- | ------------------------------------------------------------------------------- |
| GET    | `/`                                       | Patient / delegated scope               | `apps/portal/src/app/page.tsx`                                                  |
| GET    | `/appointments`                           | Patient / delegated scope               | `apps/portal/src/app/(patient)/appointments/page.tsx`                           |
| GET    | `/appointments/[appointmentId]`           | Patient / delegated scope               | `apps/portal/src/app/(patient)/appointments/[appointmentId]/page.tsx`           |
| GET    | `/appointments/book`                      | Patient / delegated scope               | `apps/portal/src/app/(patient)/appointments/book/page.tsx`                      |
| GET    | `/appointments/past`                      | Patient / delegated scope               | `apps/portal/src/app/(patient)/appointments/past/page.tsx`                      |
| GET    | `/appointments/upcoming`                  | Patient / delegated scope               | `apps/portal/src/app/(patient)/appointments/upcoming/page.tsx`                  |
| GET    | `/billing`                                | Patient / delegated scope               | `apps/portal/src/app/(patient)/billing/page.tsx`                                |
| GET    | `/billing/invoices`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/billing/invoices/page.tsx`                       |
| GET    | `/billing/invoices/[invoiceId]`           | Patient / delegated scope               | `apps/portal/src/app/(patient)/billing/invoices/[invoiceId]/page.tsx`           |
| GET    | `/billing/receivables`                    | Patient / delegated scope               | `apps/portal/src/app/(patient)/billing/receivables/page.tsx`                    |
| GET    | `/bookings`                               | Patient / delegated scope               | `apps/portal/src/app/(patient)/bookings/page.tsx`                               |
| GET    | `/bookings/[bookingId]`                   | Patient / delegated scope               | `apps/portal/src/app/(patient)/bookings/[bookingId]/page.tsx`                   |
| GET    | `/bookings/new`                           | Patient / delegated scope               | `apps/portal/src/app/(patient)/bookings/new/page.tsx`                           |
| GET    | `/consultations`                          | Patient / delegated scope               | `apps/portal/src/app/(patient)/consultations/page.tsx`                          |
| GET    | `/consultations/[consultationId]`         | Patient / delegated scope               | `apps/portal/src/app/(patient)/consultations/[consultationId]/page.tsx`         |
| GET    | `/consultations/[consultationId]/session` | Patient / delegated scope               | `apps/portal/src/app/(patient)/consultations/[consultationId]/session/page.tsx` |
| GET    | `/dashboard`                              | Patient / delegated scope               | `apps/portal/src/app/(patient)/dashboard/page.tsx`                              |
| GET    | `/documents`                              | Patient / delegated scope               | `apps/portal/src/app/(patient)/documents/page.tsx`                              |
| GET    | `/documents/[documentId]`                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/documents/[documentId]/page.tsx`                 |
| GET    | `/documents/upload`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/documents/upload/page.tsx`                       |
| GET    | `/emergency`                              | Patient / delegated scope               | `apps/portal/src/app/(emergency)/emergency/page.tsx`                            |
| GET    | `/emergency/[requestId]`                  | Patient / delegated scope               | `apps/portal/src/app/(emergency)/emergency/[requestId]/page.tsx`                |
| GET    | `/family`                                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/family/page.tsx`                                 |
| GET    | `/family/access`                          | Patient / delegated scope               | `apps/portal/src/app/(patient)/family/access/page.tsx`                          |
| GET    | `/family/add`                             | Patient / delegated scope               | `apps/portal/src/app/(patient)/family/add/page.tsx`                             |
| GET    | `/family/invitations`                     | Patient / delegated scope               | `apps/portal/src/app/(patient)/family/invitations/page.tsx`                     |
| GET    | `/family/members`                         | Patient / delegated scope               | `apps/portal/src/app/(patient)/family/members/page.tsx`                         |
| GET    | `/family/members/[memberId]`              | Patient / delegated scope               | `apps/portal/src/app/(patient)/family/members/[memberId]/page.tsx`              |
| GET    | `/health`                                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/page.tsx`                                 |
| GET    | `/health-tracking`                        | Patient / delegated scope               | `apps/portal/src/app/(patient)/health-tracking/page.tsx`                        |
| GET    | `/health-tracking/maternal`               | Patient / delegated scope               | `apps/portal/src/app/(patient)/health-tracking/maternal/page.tsx`               |
| GET    | `/health-tracking/maternal/[episodeId]`   | Patient / delegated scope               | `apps/portal/src/app/(patient)/health-tracking/maternal/[episodeId]/page.tsx`   |
| GET    | `/health-tracking/monitoring`             | Patient / delegated scope               | `apps/portal/src/app/(patient)/health-tracking/monitoring/page.tsx`             |
| GET    | `/health-tracking/monitoring/[metricId]`  | Patient / delegated scope               | `apps/portal/src/app/(patient)/health-tracking/monitoring/[metricId]/page.tsx`  |
| GET    | `/health-tracking/preventive`             | Patient / delegated scope               | `apps/portal/src/app/(patient)/health-tracking/preventive/page.tsx`             |
| GET    | `/health/allergies`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/allergies/page.tsx`                       |
| GET    | `/health/care-plans`                      | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/care-plans/page.tsx`                      |
| GET    | `/health/care-plans/[carePlanId]`         | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/care-plans/[carePlanId]/page.tsx`         |
| GET    | `/health/conditions`                      | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/conditions/page.tsx`                      |
| GET    | `/health/diagnoses`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/diagnoses/page.tsx`                       |
| GET    | `/health/diagnostics`                     | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/diagnostics/page.tsx`                     |
| GET    | `/health/diagnostics/[diagnosticId]`      | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/diagnostics/[diagnosticId]/page.tsx`      |
| GET    | `/health/documents`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/documents/page.tsx`                       |
| GET    | `/health/graph`                           | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/graph/page.tsx`                           |
| GET    | `/health/imaging`                         | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/imaging/page.tsx`                         |
| GET    | `/health/immunizations`                   | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/immunizations/page.tsx`                   |
| GET    | `/health/lab-reports`                     | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/lab-reports/page.tsx`                     |
| GET    | `/health/lab-reports/[reportId]`          | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/lab-reports/[reportId]/page.tsx`          |
| GET    | `/health/medical-history`                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/medical-history/page.tsx`                 |
| GET    | `/health/medications`                     | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/medications/page.tsx`                     |
| GET    | `/health/medications/[medicationId]`      | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/medications/[medicationId]/page.tsx`      |
| GET    | `/health/overview`                        | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/overview/page.tsx`                        |
| GET    | `/health/passport`                        | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/passport/page.tsx`                        |
| GET    | `/health/prescriptions`                   | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/prescriptions/page.tsx`                   |
| GET    | `/health/prescriptions/[prescriptionId]`  | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/prescriptions/[prescriptionId]/page.tsx`  |
| GET    | `/health/procedures`                      | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/procedures/page.tsx`                      |
| GET    | `/health/records`                         | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/records/page.tsx`                         |
| GET    | `/health/records/[recordId]`              | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/records/[recordId]/page.tsx`              |
| GET    | `/health/timeline`                        | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/timeline/page.tsx`                        |
| GET    | `/health/vitals`                          | Patient / delegated scope               | `apps/portal/src/app/(patient)/health/vitals/page.tsx`                          |
| GET    | `/health/visits/[encounterId]`            | Patient / own patient profile           | `apps/portal/src/app/(patient)/health/visits/[encounterId]/page.tsx`            |
| GET    | `/healthcare`                             | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/page.tsx`                             |
| GET    | `/healthcare/organizations`               | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/organizations/page.tsx`               |
| GET    | `/healthcare/packages`                    | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/packages/page.tsx`                    |
| GET    | `/healthcare/professionals`               | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/professionals/page.tsx`               |
| GET    | `/healthcare/services`                    | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/services/page.tsx`                    |
| GET    | `/healthcare/specialties`                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/specialties/page.tsx`                 |
| GET    | `/healthcare/telemedicine`                | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/telemedicine/page.tsx`                |
| GET    | `/healthcare/tests`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/healthcare/tests/page.tsx`                       |
| GET    | `/intelligence`                           | Patient / delegated scope               | `apps/portal/src/app/(patient)/intelligence/page.tsx`                           |
| GET    | `/intelligence/[conversationId]`          | Patient / delegated scope               | `apps/portal/src/app/(patient)/intelligence/[conversationId]/page.tsx`          |
| GET    | `/intelligence/assistant`                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/intelligence/assistant/page.tsx`                 |
| GET    | `/intelligence/report-analysis`           | Patient / delegated scope               | `apps/portal/src/app/(patient)/intelligence/report-analysis/page.tsx`           |
| GET    | `/messages`                               | Patient / delegated scope               | `apps/portal/src/app/(patient)/messages/page.tsx`                               |
| GET    | `/messages/[conversationId]`              | Patient / delegated scope               | `apps/portal/src/app/(patient)/messages/[conversationId]/page.tsx`              |
| GET    | `/notifications`                          | Patient / delegated scope               | `apps/portal/src/app/(patient)/notifications/page.tsx`                          |
| GET    | `/orders`                                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/orders/page.tsx`                                 |
| GET    | `/orders/[orderId]`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/orders/[orderId]/page.tsx`                       |
| GET    | `/payments`                               | Patient / delegated scope               | `apps/portal/src/app/(patient)/payments/page.tsx`                               |
| GET    | `/payments/[paymentId]`                   | Patient / delegated scope               | `apps/portal/src/app/(patient)/payments/[paymentId]/page.tsx`                   |
| GET    | `/providers`                              | Patient / delegated scope               | `apps/portal/src/app/(patient)/providers/page.tsx`                              |
| GET    | `/providers/[connectionId]`               | Patient / delegated scope               | `apps/portal/src/app/(patient)/providers/[connectionId]/page.tsx`               |
| GET    | `/providers/connect`                      | Patient / delegated scope               | `apps/portal/src/app/(patient)/providers/connect/page.tsx`                      |
| GET    | `/providers/connected`                    | Patient / delegated scope               | `apps/portal/src/app/(patient)/providers/connected/page.tsx`                    |
| GET    | `/providers/requests`                     | Patient / delegated scope               | `apps/portal/src/app/(patient)/providers/requests/page.tsx`                     |
| GET    | `/settings`                               | Patient / delegated scope               | `apps/portal/src/app/(patient)/settings/page.tsx`                               |
| GET    | `/settings/access`                        | Patient / delegated scope               | `apps/portal/src/app/(patient)/settings/access/page.tsx`                        |
| GET    | `/settings/access/[grantId]`              | Patient / delegated scope               | `apps/portal/src/app/(patient)/settings/access/[grantId]/page.tsx`              |
| GET    | `/settings/consent`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/settings/consent/page.tsx`                       |
| GET    | `/settings/notifications`                 | Patient / delegated scope               | `apps/portal/src/app/(patient)/settings/notifications/page.tsx`                 |
| GET    | `/settings/privacy`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/settings/privacy/page.tsx`                       |
| GET    | `/settings/profile`                       | Patient / delegated scope               | `apps/portal/src/app/(patient)/settings/profile/page.tsx`                       |
| GET    | `/share`                                  | Patient / delegated scope               | `apps/portal/src/app/(sharing)/share/page.tsx`                                  |
| GET    | `/share/[token]`                          | Share token + policy; no shared caching | `apps/portal/src/app/(sharing)/share/[token]/page.tsx`                          |
| GET    | `/support`                                | Patient / delegated scope               | `apps/portal/src/app/(patient)/support/page.tsx`                                |
| GET    | `/support/[requestId]`                    | Patient / delegated scope               | `apps/portal/src/app/(patient)/support/[requestId]/page.tsx`                    |
| GET    | `/support/new`                            | Patient / delegated scope               | `apps/portal/src/app/(patient)/support/new/page.tsx`                            |

### Provider — 200 pages

| Method | App-relative path                                           | Access target                     | Target file (source-derived)                                                                               |
| ------ | ----------------------------------------------------------- | --------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| GET    | `/`                                                         | Identity / workspace entry        | `apps/provider/src/app/page.tsx`                                                                           |
| GET    | `/invitations`                                              | Identity / workspace entry        | `apps/provider/src/app/(onboarding)/invitations/page.tsx`                                                  |
| GET    | `/join`                                                     | Identity / workspace entry        | `apps/provider/src/app/(onboarding)/join/page.tsx`                                                         |
| GET    | `/notifications`                                            | Identity / workspace entry        | `apps/provider/src/app/(provider)/notifications/page.tsx`                                                  |
| GET    | `/onboarding/organization`                                  | Identity / workspace entry        | `apps/provider/src/app/(onboarding)/onboarding/organization/page.tsx`                                      |
| GET    | `/onboarding/professional`                                  | Identity / workspace entry        | `apps/provider/src/app/(onboarding)/onboarding/professional/page.tsx`                                      |
| GET    | `/settings`                                                 | Identity / workspace entry        | `apps/provider/src/app/(provider)/settings/page.tsx`                                                       |
| GET    | `/w/[workspaceId]`                                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/page.tsx`                                                |
| GET    | `/w/[workspaceId]/admissions`                               | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/admissions/page.tsx`               |
| GET    | `/w/[workspaceId]/admissions/[admissionId]`                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/admissions/[admissionId]/page.tsx` |
| GET    | `/w/[workspaceId]/analytics`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/analytics/page.tsx`                                      |
| GET    | `/w/[workspaceId]/appointments`                             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/page.tsx`                                   |
| GET    | `/w/[workspaceId]/appointments/[appointmentId]`             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/[appointmentId]/page.tsx`                   |
| GET    | `/w/[workspaceId]/appointments/availability`                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/availability/page.tsx`                      |
| GET    | `/w/[workspaceId]/appointments/calendar`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/calendar/page.tsx`                          |
| GET    | `/w/[workspaceId]/appointments/completed`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/completed/page.tsx`                         |
| GET    | `/w/[workspaceId]/appointments/requests`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/requests/page.tsx`                          |
| GET    | `/w/[workspaceId]/appointments/upcoming`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/upcoming/page.tsx`                          |
| GET    | `/w/[workspaceId]/availability`                             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/availability/page.tsx`              |
| GET    | `/w/[workspaceId]/beds`                                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/beds/page.tsx`                     |
| GET    | `/w/[workspaceId]/billing`                                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/billing/page.tsx`                                        |
| GET    | `/w/[workspaceId]/billing/charges`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/billing/charges/page.tsx`                                |
| GET    | `/w/[workspaceId]/billing/estimates`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/billing/estimates/page.tsx`                              |
| GET    | `/w/[workspaceId]/billing/invoices`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/billing/invoices/page.tsx`                               |
| GET    | `/w/[workspaceId]/billing/invoices/[invoiceId]`             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/billing/invoices/[invoiceId]/page.tsx`                   |
| GET    | `/w/[workspaceId]/billing/pricing`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/billing/pricing/page.tsx`                                |
| GET    | `/w/[workspaceId]/blood-services`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/blood-services/page.tsx`                                 |
| GET    | `/w/[workspaceId]/bookings`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/bookings/page.tsx`                  |
| GET    | `/w/[workspaceId]/bookings/[bookingId]`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/bookings/[bookingId]/page.tsx`      |
| GET    | `/w/[workspaceId]/care`                                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/page.tsx`                                           |
| GET    | `/w/[workspaceId]/care/caregivers`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/caregivers/page.tsx`                                |
| GET    | `/w/[workspaceId]/care/enrollment`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/enrollment/page.tsx`                                |
| GET    | `/w/[workspaceId]/care/episodes`                            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/episodes/page.tsx`                                  |
| GET    | `/w/[workspaceId]/care/episodes/[episodeId]`                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/episodes/[episodeId]/page.tsx`                      |
| GET    | `/w/[workspaceId]/care/escalations`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/escalations/page.tsx`                               |
| GET    | `/w/[workspaceId]/care/medication-support`                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/medication-support/page.tsx`                        |
| GET    | `/w/[workspaceId]/care/monitoring`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/monitoring/page.tsx`                                |
| GET    | `/w/[workspaceId]/care/patients`                            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/patients/page.tsx`                                  |
| GET    | `/w/[workspaceId]/care/plans`                               | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/plans/page.tsx`                                     |
| GET    | `/w/[workspaceId]/care/plans/[carePlanId]`                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/plans/[carePlanId]/page.tsx`                        |
| GET    | `/w/[workspaceId]/care/programs`                            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/programs/page.tsx`                                  |
| GET    | `/w/[workspaceId]/care/rehabilitation`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/rehabilitation/page.tsx`                            |
| GET    | `/w/[workspaceId]/care/tasks`                               | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/tasks/page.tsx`                                     |
| GET    | `/w/[workspaceId]/care/transitions`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/transitions/page.tsx`                               |
| GET    | `/w/[workspaceId]/care/visits`                              | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/care/visits/page.tsx`                                    |
| GET    | `/w/[workspaceId]/clinical`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/page.tsx`                                       |
| GET    | `/w/[workspaceId]/clinical/allergies`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/allergies/page.tsx`                             |
| GET    | `/w/[workspaceId]/clinical/care-plans`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/care-plans/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical/collaboration`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/collaboration/page.tsx`                         |
| GET    | `/w/[workspaceId]/clinical/conditions`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/conditions/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical/diagnoses`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/diagnoses/page.tsx`                             |
| GET    | `/w/[workspaceId]/clinical/encounters`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical/encounters/[encounterId]`        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/[encounterId]/page.tsx`              |
| GET    | `/w/[workspaceId]/clinical/notes`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/notes/page.tsx`                                 |
| GET    | `/w/[workspaceId]/clinical/observations`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/observations/page.tsx`                          |
| GET    | `/w/[workspaceId]/clinical/procedures`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/procedures/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical/referrals`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/referrals/page.tsx`                             |
| GET    | `/w/[workspaceId]/critical-care`                            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/critical-care/page.tsx`            |
| GET    | `/w/[workspaceId]/dashboard`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/dashboard/page.tsx`                                      |
| GET    | `/w/[workspaceId]/diagnostics`                              | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/page.tsx`                                    |
| GET    | `/w/[workspaceId]/diagnostics/imaging`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/imaging/page.tsx`                            |
| GET    | `/w/[workspaceId]/diagnostics/laboratory`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/laboratory/page.tsx`                         |
| GET    | `/w/[workspaceId]/diagnostics/orders`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/page.tsx`                             |
| GET    | `/w/[workspaceId]/diagnostics/orders/[orderId]`             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/[orderId]/page.tsx`                   |
| GET    | `/w/[workspaceId]/diagnostics/processing`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/processing/page.tsx`                         |
| GET    | `/w/[workspaceId]/diagnostics/reports`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/reports/page.tsx`                            |
| GET    | `/w/[workspaceId]/diagnostics/results`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/page.tsx`                            |
| GET    | `/w/[workspaceId]/diagnostics/results/[resultId]`           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/[resultId]/page.tsx`                 |
| GET    | `/w/[workspaceId]/diagnostics/specimens`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/specimens/page.tsx`                          |
| GET    | `/w/[workspaceId]/discharge`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/discharge/page.tsx`                |
| GET    | `/w/[workspaceId]/documents`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/documents/page.tsx`                                      |
| GET    | `/w/[workspaceId]/documents/[documentId]`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/documents/[documentId]/page.tsx`                         |
| GET    | `/w/[workspaceId]/emergency`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/emergency/page.tsx`                |
| GET    | `/w/[workspaceId]/finance`                                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/page.tsx`                                        |
| GET    | `/w/[workspaceId]/finance/accounting`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/accounting/page.tsx`                             |
| GET    | `/w/[workspaceId]/finance/claims`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/claims/page.tsx`                                 |
| GET    | `/w/[workspaceId]/finance/compensation`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/compensation/page.tsx`                           |
| GET    | `/w/[workspaceId]/finance/coverage`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/coverage/page.tsx`                               |
| GET    | `/w/[workspaceId]/finance/ledgers`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/ledgers/page.tsx`                                |
| GET    | `/w/[workspaceId]/finance/payables`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/payables/page.tsx`                               |
| GET    | `/w/[workspaceId]/finance/payments`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/payments/page.tsx`                               |
| GET    | `/w/[workspaceId]/finance/receivables`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/receivables/page.tsx`                            |
| GET    | `/w/[workspaceId]/finance/reconciliation`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/reconciliation/page.tsx`                         |
| GET    | `/w/[workspaceId]/finance/refunds`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/refunds/page.tsx`                                |
| GET    | `/w/[workspaceId]/finance/settlements`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/finance/settlements/page.tsx`                            |
| GET    | `/w/[workspaceId]/fulfillment`                              | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/fulfillment/page.tsx`               |
| GET    | `/w/[workspaceId]/governance`                               | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/governance/page.tsx`                                     |
| GET    | `/w/[workspaceId]/inpatient`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/inpatient/page.tsx`                |
| GET    | `/w/[workspaceId]/integrations`                             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/page.tsx`                                   |
| GET    | `/w/[workspaceId]/integrations/connections`                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/page.tsx`                       |
| GET    | `/w/[workspaceId]/integrations/connections/[connectionId]`  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/[connectionId]/page.tsx`        |
| GET    | `/w/[workspaceId]/integrations/exchanges`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/page.tsx`                         |
| GET    | `/w/[workspaceId]/integrations/exchanges/[exchangeId]`      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/[exchangeId]/page.tsx`            |
| GET    | `/w/[workspaceId]/integrations/mappings`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/mappings/page.tsx`                          |
| GET    | `/w/[workspaceId]/integrations/reconciliation`              | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/reconciliation/page.tsx`                    |
| GET    | `/w/[workspaceId]/integrations/synchronization`             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/synchronization/page.tsx`                   |
| GET    | `/w/[workspaceId]/integrations/systems`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/systems/page.tsx`                           |
| GET    | `/w/[workspaceId]/intelligence`                             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/page.tsx`                                   |
| GET    | `/w/[workspaceId]/intelligence/assistant`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/assistant/page.tsx`                         |
| GET    | `/w/[workspaceId]/intelligence/assistant/[conversationId]`  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/assistant/[conversationId]/page.tsx`        |
| GET    | `/w/[workspaceId]/intelligence/clinical-summary`            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/clinical-summary/page.tsx`                  |
| GET    | `/w/[workspaceId]/intelligence/history`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/history/page.tsx`                           |
| GET    | `/w/[workspaceId]/intelligence/knowledge`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/knowledge/page.tsx`                         |
| GET    | `/w/[workspaceId]/intelligence/tasks`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/tasks/page.tsx`                             |
| GET    | `/w/[workspaceId]/intelligence/workflows`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/workflows/page.tsx`                         |
| GET    | `/w/[workspaceId]/listings`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/listings/page.tsx`                  |
| GET    | `/w/[workspaceId]/listings/[listingId]`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/listings/[listingId]/page.tsx`      |
| GET    | `/w/[workspaceId]/messages`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/messages/page.tsx`                                       |
| GET    | `/w/[workspaceId]/messages/[conversationId]`                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/messages/[conversationId]/page.tsx`                      |
| GET    | `/w/[workspaceId]/nursing`                                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/nursing/page.tsx`                  |
| GET    | `/w/[workspaceId]/offerings`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/offerings/page.tsx`                 |
| GET    | `/w/[workspaceId]/offerings/[offeringId]`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/offerings/[offeringId]/page.tsx`    |
| GET    | `/w/[workspaceId]/orders`                                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/orders/page.tsx`                    |
| GET    | `/w/[workspaceId]/orders/[orderId]`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/orders/[orderId]/page.tsx`          |
| GET    | `/w/[workspaceId]/outpatient`                               | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/outpatient/page.tsx`               |
| GET    | `/w/[workspaceId]/packages`                                 | Provider workspace capability     | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/packages/page.tsx`                  |
| GET    | `/w/[workspaceId]/patients`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/page.tsx`                                       |
| GET    | `/w/[workspaceId]/patients/[patientId]`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/page.tsx`                           |
| GET    | `/w/[workspaceId]/patients/[patientId]/access`              | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/access/page.tsx`                    |
| GET    | `/w/[workspaceId]/patients/[patientId]/care-plans`          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/care-plans/page.tsx`                |
| GET    | `/w/[workspaceId]/patients/[patientId]/diagnostics`         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/diagnostics/page.tsx`               |
| GET    | `/w/[workspaceId]/patients/[patientId]/documents`           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/documents/page.tsx`                 |
| GET    | `/w/[workspaceId]/patients/[patientId]/encounters`          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/encounters/page.tsx`                |
| GET    | `/w/[workspaceId]/patients/[patientId]/health-profile`      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/health-profile/page.tsx`            |
| GET    | `/w/[workspaceId]/patients/[patientId]/prescriptions`       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/prescriptions/page.tsx`             |
| GET    | `/w/[workspaceId]/patients/[patientId]/profile`             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/profile/page.tsx`                   |
| GET    | `/w/[workspaceId]/patients/[patientId]/timeline`            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/timeline/page.tsx`                  |
| GET    | `/w/[workspaceId]/patients/connect`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/connect/page.tsx`                               |
| GET    | `/w/[workspaceId]/patients/directory`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/directory/page.tsx`                             |
| GET    | `/w/[workspaceId]/patients/registration`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/registration/page.tsx`                          |
| GET    | `/w/[workspaceId]/patients/requests`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/requests/page.tsx`                              |
| GET    | `/w/[workspaceId]/patients/search`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/search/page.tsx`                                |
| GET    | `/w/[workspaceId]/pharmacy`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/page.tsx`                                       |
| GET    | `/w/[workspaceId]/pharmacy/catalog`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/catalog/page.tsx`                               |
| GET    | `/w/[workspaceId]/pharmacy/dispensing`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/dispensing/page.tsx`                            |
| GET    | `/w/[workspaceId]/pharmacy/inventory`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/inventory/page.tsx`                             |
| GET    | `/w/[workspaceId]/pharmacy/refills`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/refills/page.tsx`                               |
| GET    | `/w/[workspaceId]/practice`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/page.tsx`                                       |
| GET    | `/w/[workspaceId]/practice/credentials`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/credentials/page.tsx`                           |
| GET    | `/w/[workspaceId]/practice/profile`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/profile/page.tsx`                               |
| GET    | `/w/[workspaceId]/practice/schedule`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/schedule/page.tsx`                              |
| GET    | `/w/[workspaceId]/practice/specialties`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/specialties/page.tsx`                           |
| GET    | `/w/[workspaceId]/prescriptions`                            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/page.tsx`                                  |
| GET    | `/w/[workspaceId]/prescriptions/[prescriptionId]`           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/[prescriptionId]/page.tsx`                 |
| GET    | `/w/[workspaceId]/promotions`                               | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/promotions/page.tsx`                |
| GET    | `/w/[workspaceId]/quality`                                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/quality/page.tsx`                                        |
| GET    | `/w/[workspaceId]/queues`                                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/queues/page.tsx`                   |
| GET    | `/w/[workspaceId]/reports`                                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/reports/page.tsx`                                        |
| GET    | `/w/[workspaceId]/reservations`                             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/reservations/page.tsx`              |
| GET    | `/w/[workspaceId]/response`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/page.tsx`                                       |
| GET    | `/w/[workspaceId]/response/active-responses`                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/active-responses/page.tsx`                      |
| GET    | `/w/[workspaceId]/response/assignments`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/assignments/page.tsx`                           |
| GET    | `/w/[workspaceId]/response/coverage`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/coverage/page.tsx`                              |
| GET    | `/w/[workspaceId]/response/dispatch`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/dispatch/page.tsx`                              |
| GET    | `/w/[workspaceId]/response/fleet`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/fleet/page.tsx`                                 |
| GET    | `/w/[workspaceId]/response/handovers`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/handovers/page.tsx`                             |
| GET    | `/w/[workspaceId]/response/incidents`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/incidents/page.tsx`                             |
| GET    | `/w/[workspaceId]/response/medical-transfers`               | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/medical-transfers/page.tsx`                     |
| GET    | `/w/[workspaceId]/response/prehospital`                     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/prehospital/page.tsx`                           |
| GET    | `/w/[workspaceId]/response/readiness`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/readiness/page.tsx`                             |
| GET    | `/w/[workspaceId]/response/requests`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/requests/page.tsx`                              |
| GET    | `/w/[workspaceId]/response/requests/[requestId]`            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/requests/[requestId]/page.tsx`                  |
| GET    | `/w/[workspaceId]/response/responders`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/responders/page.tsx`                            |
| GET    | `/w/[workspaceId]/response/transportation`                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/response/transportation/page.tsx`                        |
| GET    | `/w/[workspaceId]/reviews`                                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/reviews/page.tsx`                   |
| GET    | `/w/[workspaceId]/safety`                                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/safety/page.tsx`                                         |
| GET    | `/w/[workspaceId]/settings`                                 | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/settings/page.tsx`                                       |
| GET    | `/w/[workspaceId]/supply`                                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/page.tsx`                                         |
| GET    | `/w/[workspaceId]/supply/batches`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/batches/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/catalog`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/catalog/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/distribution`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/distribution/page.tsx`                            |
| GET    | `/w/[workspaceId]/supply/inventory`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/inventory/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/procurement`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/procurement/page.tsx`                             |
| GET    | `/w/[workspaceId]/supply/purchase-orders`                   | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/purchase-orders/page.tsx`                         |
| GET    | `/w/[workspaceId]/supply/purchase-orders/[purchaseOrderId]` | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/purchase-orders/[purchaseOrderId]/page.tsx`       |
| GET    | `/w/[workspaceId]/supply/recalls`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/recalls/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/receiving`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/receiving/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/requisitions`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/requisitions/page.tsx`                            |
| GET    | `/w/[workspaceId]/supply/returns`                           | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/returns/page.tsx`                                 |
| GET    | `/w/[workspaceId]/supply/suppliers`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/suppliers/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/transfers`                         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/transfers/page.tsx`                               |
| GET    | `/w/[workspaceId]/supply/warehouses`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/supply/warehouses/page.tsx`                              |
| GET    | `/w/[workspaceId]/telemedicine`                             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/page.tsx`                                   |
| GET    | `/w/[workspaceId]/telemedicine/[consultationId]`            | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/[consultationId]/page.tsx`                  |
| GET    | `/w/[workspaceId]/telemedicine/[consultationId]/session`    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/[consultationId]/session/page.tsx`          |
| GET    | `/w/[workspaceId]/theatre`                                  | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/theatre/page.tsx`                  |
| GET    | `/w/[workspaceId]/transfers`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/transfers/page.tsx`                |
| GET    | `/w/[workspaceId]/wards`                                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/wards/page.tsx`                    |
| GET    | `/w/[workspaceId]/workspace`                                | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/page.tsx`                                      |
| GET    | `/w/[workspaceId]/workspace/departments`                    | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/departments/page.tsx`                          |
| GET    | `/w/[workspaceId]/workspace/departments/[departmentId]`     | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/departments/[departmentId]/page.tsx`           |
| GET    | `/w/[workspaceId]/workspace/locations`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/page.tsx`                            |
| GET    | `/w/[workspaceId]/workspace/locations/[locationId]`         | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/[locationId]/page.tsx`               |
| GET    | `/w/[workspaceId]/workspace/members`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/page.tsx`                              |
| GET    | `/w/[workspaceId]/workspace/members/[memberId]`             | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/[memberId]/page.tsx`                   |
| GET    | `/w/[workspaceId]/workspace/profile`                        | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/profile/page.tsx`                              |
| GET    | `/w/[workspaceId]/workspace/resources`                      | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/resources/page.tsx`                            |
| GET    | `/w/[workspaceId]/workspace/roles`                          | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/roles/page.tsx`                                |
| GET    | `/w/[workspaceId]/workspace/services`                       | Workspace membership + capability | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/services/page.tsx`                             |
| GET    | `/workspaces`                                               | Identity / workspace entry        | `apps/provider/src/app/(provider)/workspaces/page.tsx`                                                     |

### Admin — 107 pages

| Method | App-relative path                  | Access target                | Target file (source-derived)                                            |
| ------ | ---------------------------------- | ---------------------------- | ----------------------------------------------------------------------- |
| GET    | `/`                                | Explicit platform capability | `apps/admin/src/app/page.tsx`                                           |
| GET    | `/analytics`                       | Explicit platform capability | `apps/admin/src/app/(console)/analytics/page.tsx`                       |
| GET    | `/clinical-safety`                 | Explicit platform capability | `apps/admin/src/app/(console)/clinical-safety/page.tsx`                 |
| GET    | `/content`                         | Explicit platform capability | `apps/admin/src/app/(console)/content/page.tsx`                         |
| GET    | `/content/banners`                 | Explicit platform capability | `apps/admin/src/app/(console)/content/banners/page.tsx`                 |
| GET    | `/content/careers`                 | Explicit platform capability | `apps/admin/src/app/(console)/content/careers/page.tsx`                 |
| GET    | `/content/editorial`               | Explicit platform capability | `apps/admin/src/app/(console)/content/editorial/page.tsx`               |
| GET    | `/content/featured-providers`      | Explicit platform capability | `apps/admin/src/app/(console)/content/featured-providers/page.tsx`      |
| GET    | `/content/pages`                   | Explicit platform capability | `apps/admin/src/app/(console)/content/pages/page.tsx`                   |
| GET    | `/content/seo`                     | Explicit platform capability | `apps/admin/src/app/(console)/content/seo/page.tsx`                     |
| GET    | `/dashboard`                       | Explicit platform capability | `apps/admin/src/app/(console)/dashboard/page.tsx`                       |
| GET    | `/finance`                         | Explicit platform capability | `apps/admin/src/app/(console)/finance/page.tsx`                         |
| GET    | `/finance/commissions`             | Explicit platform capability | `apps/admin/src/app/(console)/finance/commissions/page.tsx`             |
| GET    | `/finance/invoices`                | Explicit platform capability | `apps/admin/src/app/(console)/finance/invoices/page.tsx`                |
| GET    | `/finance/payments`                | Explicit platform capability | `apps/admin/src/app/(console)/finance/payments/page.tsx`                |
| GET    | `/finance/refunds`                 | Explicit platform capability | `apps/admin/src/app/(console)/finance/refunds/page.tsx`                 |
| GET    | `/finance/settlements`             | Explicit platform capability | `apps/admin/src/app/(console)/finance/settlements/page.tsx`             |
| GET    | `/finance/transactions`            | Explicit platform capability | `apps/admin/src/app/(console)/finance/transactions/page.tsx`            |
| GET    | `/governance`                      | Explicit platform capability | `apps/admin/src/app/(console)/governance/page.tsx`                      |
| GET    | `/governance/assurance`            | Explicit platform capability | `apps/admin/src/app/(console)/governance/assurance/page.tsx`            |
| GET    | `/governance/compliance`           | Explicit platform capability | `apps/admin/src/app/(console)/governance/compliance/page.tsx`           |
| GET    | `/governance/countries`            | Explicit platform capability | `apps/admin/src/app/(console)/governance/countries/page.tsx`            |
| GET    | `/governance/diagnostics`          | Explicit platform capability | `apps/admin/src/app/(console)/governance/diagnostics/page.tsx`          |
| GET    | `/governance/medications`          | Explicit platform capability | `apps/admin/src/app/(console)/governance/medications/page.tsx`          |
| GET    | `/governance/organization-types`   | Explicit platform capability | `apps/admin/src/app/(console)/governance/organization-types/page.tsx`   |
| GET    | `/governance/packages`             | Explicit platform capability | `apps/admin/src/app/(console)/governance/packages/page.tsx`             |
| GET    | `/governance/policies`             | Explicit platform capability | `apps/admin/src/app/(console)/governance/policies/page.tsx`             |
| GET    | `/governance/professions`          | Explicit platform capability | `apps/admin/src/app/(console)/governance/professions/page.tsx`          |
| GET    | `/governance/quality`              | Explicit platform capability | `apps/admin/src/app/(console)/governance/quality/page.tsx`              |
| GET    | `/governance/risks`                | Explicit platform capability | `apps/admin/src/app/(console)/governance/risks/page.tsx`                |
| GET    | `/governance/services`             | Explicit platform capability | `apps/admin/src/app/(console)/governance/services/page.tsx`             |
| GET    | `/governance/specialties`          | Explicit platform capability | `apps/admin/src/app/(console)/governance/specialties/page.tsx`          |
| GET    | `/governance/tests`                | Explicit platform capability | `apps/admin/src/app/(console)/governance/tests/page.tsx`                |
| GET    | `/integrations`                    | Explicit platform capability | `apps/admin/src/app/(console)/integrations/page.tsx`                    |
| GET    | `/integrations/connections`        | Explicit platform capability | `apps/admin/src/app/(console)/integrations/connections/page.tsx`        |
| GET    | `/integrations/dicom`              | Explicit platform capability | `apps/admin/src/app/(console)/integrations/dicom/page.tsx`              |
| GET    | `/integrations/failed-jobs`        | Explicit platform capability | `apps/admin/src/app/(console)/integrations/failed-jobs/page.tsx`        |
| GET    | `/integrations/fhir`               | Explicit platform capability | `apps/admin/src/app/(console)/integrations/fhir/page.tsx`               |
| GET    | `/integrations/hl7`                | Explicit platform capability | `apps/admin/src/app/(console)/integrations/hl7/page.tsx`                |
| GET    | `/integrations/mappings`           | Explicit platform capability | `apps/admin/src/app/(console)/integrations/mappings/page.tsx`           |
| GET    | `/integrations/monitoring`         | Explicit platform capability | `apps/admin/src/app/(console)/integrations/monitoring/page.tsx`         |
| GET    | `/integrations/organizations`      | Explicit platform capability | `apps/admin/src/app/(console)/integrations/organizations/page.tsx`      |
| GET    | `/integrations/patient-matching`   | Explicit platform capability | `apps/admin/src/app/(console)/integrations/patient-matching/page.tsx`   |
| GET    | `/integrations/synchronization`    | Explicit platform capability | `apps/admin/src/app/(console)/integrations/synchronization/page.tsx`    |
| GET    | `/integrations/systems`            | Explicit platform capability | `apps/admin/src/app/(console)/integrations/systems/page.tsx`            |
| GET    | `/integrations/transactions`       | Explicit platform capability | `apps/admin/src/app/(console)/integrations/transactions/page.tsx`       |
| GET    | `/integrations/webhook-deliveries` | Explicit platform capability | `apps/admin/src/app/(console)/integrations/webhook-deliveries/page.tsx` |
| GET    | `/intelligence`                    | Explicit platform capability | `apps/admin/src/app/(console)/intelligence/page.tsx`                    |
| GET    | `/notifications`                   | Explicit platform capability | `apps/admin/src/app/(console)/notifications/page.tsx`                   |
| GET    | `/operations`                      | Explicit platform capability | `apps/admin/src/app/(console)/operations/page.tsx`                      |
| GET    | `/operations/appointments`         | Explicit platform capability | `apps/admin/src/app/(console)/operations/appointments/page.tsx`         |
| GET    | `/operations/care`                 | Explicit platform capability | `apps/admin/src/app/(console)/operations/care/page.tsx`                 |
| GET    | `/operations/diagnostics`          | Explicit platform capability | `apps/admin/src/app/(console)/operations/diagnostics/page.tsx`          |
| GET    | `/operations/incidents`            | Explicit platform capability | `apps/admin/src/app/(console)/operations/incidents/page.tsx`            |
| GET    | `/operations/marketplace`          | Explicit platform capability | `apps/admin/src/app/(console)/operations/marketplace/page.tsx`          |
| GET    | `/operations/response`             | Explicit platform capability | `apps/admin/src/app/(console)/operations/response/page.tsx`             |
| GET    | `/operations/telemedicine`         | Explicit platform capability | `apps/admin/src/app/(console)/operations/telemedicine/page.tsx`         |
| GET    | `/organizations`                   | Explicit platform capability | `apps/admin/src/app/(console)/organizations/page.tsx`                   |
| GET    | `/organizations/[organizationId]`  | Explicit platform capability | `apps/admin/src/app/(console)/organizations/[organizationId]/page.tsx`  |
| GET    | `/organizations/locations`         | Explicit platform capability | `apps/admin/src/app/(console)/organizations/locations/page.tsx`         |
| GET    | `/organizations/members`           | Explicit platform capability | `apps/admin/src/app/(console)/organizations/members/page.tsx`           |
| GET    | `/organizations/pending`           | Explicit platform capability | `apps/admin/src/app/(console)/organizations/pending/page.tsx`           |
| GET    | `/organizations/rejected`          | Explicit platform capability | `apps/admin/src/app/(console)/organizations/rejected/page.tsx`          |
| GET    | `/organizations/verification`      | Explicit platform capability | `apps/admin/src/app/(console)/organizations/verification/page.tsx`      |
| GET    | `/organizations/verified`          | Explicit platform capability | `apps/admin/src/app/(console)/organizations/verified/page.tsx`          |
| GET    | `/platform`                        | Explicit platform capability | `apps/admin/src/app/(console)/platform/page.tsx`                        |
| GET    | `/platform/applications`           | Explicit platform capability | `apps/admin/src/app/(console)/platform/applications/page.tsx`           |
| GET    | `/platform/configuration`          | Explicit platform capability | `apps/admin/src/app/(console)/platform/configuration/page.tsx`          |
| GET    | `/platform/features`               | Explicit platform capability | `apps/admin/src/app/(console)/platform/features/page.tsx`               |
| GET    | `/platform/maintenance`            | Explicit platform capability | `apps/admin/src/app/(console)/platform/maintenance/page.tsx`            |
| GET    | `/platform/system-health`          | Explicit platform capability | `apps/admin/src/app/(console)/platform/system-health/page.tsx`          |
| GET    | `/privacy`                         | Explicit platform capability | `apps/admin/src/app/(console)/privacy/page.tsx`                         |
| GET    | `/professionals`                   | Explicit platform capability | `apps/admin/src/app/(console)/professionals/page.tsx`                   |
| GET    | `/professionals/[professionalId]`  | Explicit platform capability | `apps/admin/src/app/(console)/professionals/[professionalId]/page.tsx`  |
| GET    | `/professionals/credentials`       | Explicit platform capability | `apps/admin/src/app/(console)/professionals/credentials/page.tsx`       |
| GET    | `/professionals/pending`           | Explicit platform capability | `apps/admin/src/app/(console)/professionals/pending/page.tsx`           |
| GET    | `/professionals/rejected`          | Explicit platform capability | `apps/admin/src/app/(console)/professionals/rejected/page.tsx`          |
| GET    | `/professionals/verification`      | Explicit platform capability | `apps/admin/src/app/(console)/professionals/verification/page.tsx`      |
| GET    | `/professionals/verified`          | Explicit platform capability | `apps/admin/src/app/(console)/professionals/verified/page.tsx`          |
| GET    | `/providers`                       | Explicit platform capability | `apps/admin/src/app/(console)/providers/page.tsx`                       |
| GET    | `/providers/[providerId]`          | Explicit platform capability | `apps/admin/src/app/(console)/providers/[providerId]/page.tsx`          |
| GET    | `/providers/listings`              | Explicit platform capability | `apps/admin/src/app/(console)/providers/listings/page.tsx`              |
| GET    | `/providers/pending`               | Explicit platform capability | `apps/admin/src/app/(console)/providers/pending/page.tsx`               |
| GET    | `/providers/rejected`              | Explicit platform capability | `apps/admin/src/app/(console)/providers/rejected/page.tsx`              |
| GET    | `/providers/verification`          | Explicit platform capability | `apps/admin/src/app/(console)/providers/verification/page.tsx`          |
| GET    | `/providers/verified`              | Explicit platform capability | `apps/admin/src/app/(console)/providers/verified/page.tsx`              |
| GET    | `/reports`                         | Explicit platform capability | `apps/admin/src/app/(console)/reports/page.tsx`                         |
| GET    | `/security`                        | Explicit platform capability | `apps/admin/src/app/(console)/security/page.tsx`                        |
| GET    | `/security/admin-users`            | Explicit platform capability | `apps/admin/src/app/(console)/security/admin-users/page.tsx`            |
| GET    | `/security/audit-logs`             | Explicit platform capability | `apps/admin/src/app/(console)/security/audit-logs/page.tsx`             |
| GET    | `/security/compliance`             | Explicit platform capability | `apps/admin/src/app/(console)/security/compliance/page.tsx`             |
| GET    | `/security/data-access`            | Explicit platform capability | `apps/admin/src/app/(console)/security/data-access/page.tsx`            |
| GET    | `/security/login-activity`         | Explicit platform capability | `apps/admin/src/app/(console)/security/login-activity/page.tsx`         |
| GET    | `/security/permissions`            | Explicit platform capability | `apps/admin/src/app/(console)/security/permissions/page.tsx`            |
| GET    | `/security/roles`                  | Explicit platform capability | `apps/admin/src/app/(console)/security/roles/page.tsx`                  |
| GET    | `/settings`                        | Explicit platform capability | `apps/admin/src/app/(console)/settings/page.tsx`                        |
| GET    | `/support`                         | Explicit platform capability | `apps/admin/src/app/(console)/support/page.tsx`                         |
| GET    | `/support/complaints`              | Explicit platform capability | `apps/admin/src/app/(console)/support/complaints/page.tsx`              |
| GET    | `/support/disputes`                | Explicit platform capability | `apps/admin/src/app/(console)/support/disputes/page.tsx`                |
| GET    | `/support/escalations`             | Explicit platform capability | `apps/admin/src/app/(console)/support/escalations/page.tsx`             |
| GET    | `/support/tickets`                 | Explicit platform capability | `apps/admin/src/app/(console)/support/tickets/page.tsx`                 |
| GET    | `/support/tickets/[ticketId]`      | Explicit platform capability | `apps/admin/src/app/(console)/support/tickets/[ticketId]/page.tsx`      |
| GET    | `/users`                           | Explicit platform capability | `apps/admin/src/app/(console)/users/page.tsx`                           |
| GET    | `/users/[userId]`                  | Explicit platform capability | `apps/admin/src/app/(console)/users/[userId]/page.tsx`                  |
| GET    | `/users/identities`                | Explicit platform capability | `apps/admin/src/app/(console)/users/identities/page.tsx`                |
| GET    | `/users/participation`             | Explicit platform capability | `apps/admin/src/app/(console)/users/participation/page.tsx`             |
| GET    | `/users/verification`              | Explicit platform capability | `apps/admin/src/app/(console)/users/verification/page.tsx`              |

## 3. Laravel business operations

Each operation requires explicit DTOs, policy, transaction and tests; route ownership is `services/api/routes/modules/<domain-kebab>.php`, implementation `app/Modules/<Domain>/<Module>`.

### Platform — 15 modules, 98 operations

| Module           | Method | Path                                                             | Purpose                                                                      | Access target                                                                                                    |
| ---------------- | ------ | ---------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| Identity         | GET    | `/api/v1/identity/me`                                            | me                                                                           | Own identity/session; scoped                                                                                     |
| Identity         | PATCH  | `/api/v1/identity/me`                                            | me                                                                           | Own identity/session; scoped                                                                                     |
| Identity         | GET    | `/api/v1/identity/participations`                                | List own patient, professional and workspace participation                   | Signed-in, active account; policy checked on the server                                                          |
| Identity         | GET    | `/api/v1/identity/accounts`                                      | Search accounts (administration)                                             | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Identity         | GET    | `/api/v1/identity/accounts/{id}`                                 | Read one account (administration)                                            | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Identity         | POST   | `/api/v1/identity/accounts/{id}/suspend`                         | Suspend an account                                                           | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Identity         | POST   | `/api/v1/identity/accounts/{id}/restore`                         | Restore a suspended account                                                  | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Identity         | GET    | `/api/v1/identity/people/{id}`                                   | Read a person with possible duplicates                                       | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Identity         | POST   | `/api/v1/identity/people/{id}/reconcile`                         | Join a duplicate account to a person                                         | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authentication   | POST   | `/api/v1/auth/register`                                          | register                                                                     | Guest / own session; per operation                                                                               |
| Authentication   | POST   | `/api/v1/auth/login`                                             | login                                                                        | Guest / own session; per operation                                                                               |
| Authentication   | GET    | `/api/v1/auth/mfa`                                               | Two-factor status (gap G-22)                                                 | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | POST   | `/api/v1/auth/mfa/totp/setup`                                    | Start authenticator enrolment (gap G-22)                                     | Signed-in, active account; verified email and fresh password confirmation                                        |
| Authentication   | POST   | `/api/v1/auth/mfa/totp/confirm`                                  | Confirm enrolment; returns recovery codes once                               | Signed-in, active account; verified email and fresh password confirmation                                        |
| Authentication   | POST   | `/api/v1/auth/mfa/totp/disable`                                  | Disable the authenticator                                                    | Signed-in, active account; verified email and fresh password confirmation                                        |
| Authentication   | POST   | `/api/v1/auth/mfa/recovery-codes`                                | Replace recovery codes                                                       | Signed-in, active account; verified email and fresh password confirmation                                        |
| Authentication   | POST   | `/api/v1/auth/mfa/verify`                                        | Complete a sign-in with a TOTP or recovery code                              | Guest / own session; per operation                                                                               |
| Authentication   | GET    | `/api/v1/auth/session`                                           | session                                                                      | Guest / own session; per operation                                                                               |
| Authentication   | POST   | `/api/v1/auth/logout`                                            | logout                                                                       | Guest / own session; per operation                                                                               |
| Authentication   | POST   | `/api/v1/auth/password/forgot`                                   | password/forgot                                                              | Guest / own session; per operation                                                                               |
| Authentication   | POST   | `/api/v1/auth/password/reset`                                    | password/reset                                                               | Guest / own session; per operation                                                                               |
| Authentication   | POST   | `/api/v1/auth/email/verify`                                      | email/verify                                                                 | Guest / own session; per operation                                                                               |
| Authentication   | POST   | `/api/v1/auth/email/resend`                                      | email/resend                                                                 | Guest / own session; per operation                                                                               |
| Authentication   | POST   | `/api/v1/auth/confirm-password`                                  | Confirm the password before a sensitive action                               | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | PUT    | `/api/v1/auth/password`                                          | Change own password                                                          | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | POST   | `/api/v1/auth/email/change`                                      | Start an email change                                                        | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authentication   | POST   | `/api/v1/auth/email/change/confirm`                              | Confirm an email change; signs out                                           | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authentication   | GET    | `/api/v1/auth/sessions`                                          | List own sessions                                                            | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | POST   | `/api/v1/auth/sessions/revoke-others`                            | End all other own sessions                                                   | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | DELETE | `/api/v1/auth/sessions/{id}`                                     | End one own session                                                          | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | GET    | `/api/v1/auth/login-history`                                     | List own sign-in history                                                     | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | GET    | `/api/v1/auth/devices`                                           | List own devices                                                             | Signed-in, active account; policy checked on the server                                                          |
| Authentication   | DELETE | `/api/v1/auth/devices/{id}`                                      | Remove one own device                                                        | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | GET    | `/api/v1/authorization/capabilities`                             | capabilities                                                                 | Own identity/session; scoped                                                                                     |
| Authorization    | GET    | `/api/v1/authorization/workspaces/{workspaceId}/capabilities`    | workspaces/{workspaceId}/capabilities                                        | Own identity/session; scoped                                                                                     |
| Authorization    | GET    | `/api/v1/authorization/permissions`                              | Read the role and permission catalogue                                       | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | GET    | `/api/v1/authorization/accounts/{id}/roles`                      | List an account's roles                                                      | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | POST   | `/api/v1/authorization/accounts/{id}/roles/grant`                | Grant a role                                                                 | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | POST   | `/api/v1/authorization/accounts/{id}/roles/revoke`               | Remove a role                                                                | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | GET    | `/api/v1/authorization/emergency-access`                         | List emergency access for review                                             | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | POST   | `/api/v1/authorization/emergency-access`                         | Open emergency access                                                        | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | POST   | `/api/v1/authorization/emergency-access/{id}/end`                | End emergency access                                                         | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | GET    | `/api/v1/authorization/temporary-access`                         | List temporary access in a workspace                                         | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | POST   | `/api/v1/authorization/temporary-access`                         | Grant temporary access                                                       | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Authorization    | POST   | `/api/v1/authorization/temporary-access/{id}/revoke`             | End temporary access early                                                   | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| AccessManagement | GET    | `/api/v1/authorization/access-reviews`                           | List access reviews                                                          | Authenticated; module capability + object/workspace scope                                                        |
| AccessManagement | GET    | `/api/v1/authorization/access-reviews/{id}`                      | Read one access review                                                       | Authenticated; module capability + object/workspace scope                                                        |
| AccessManagement | POST   | `/api/v1/authorization/access-reviews`                           | Record an access review                                                      | Authenticated; module capability + object/workspace scope                                                        |
| AccessManagement | PATCH  | `/api/v1/authorization/access-reviews/{id}`                      | Correct an access review                                                     | Authenticated; module capability + object/workspace scope                                                        |
| Organizations    | GET    | `/api/v1/platform/organizations`                                 | List scoped records                                                          | Authenticated; module capability + object/workspace scope                                                        |
| Organizations    | GET    | `/api/v1/platform/organizations/{id}`                            | Read scoped record                                                           | Authenticated; module capability + object/workspace scope                                                        |
| Organizations    | POST   | `/api/v1/platform/organizations`                                 | Create authorized record/request                                             | Authenticated; module capability + object/workspace scope                                                        |
| Organizations    | PATCH  | `/api/v1/platform/organizations/{id}`                            | Update allowlisted mutable fields                                            | Authenticated; module capability + object/workspace scope                                                        |
| Organizations    | GET    | `/api/v1/platform/organization-directory`                        | Search organizations (administration)                                        | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Organizations    | GET    | `/api/v1/platform/organization-directory/{id}`                   | Read one organization (administration)                                       | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Organizations    | POST   | `/api/v1/platform/organizations/{id}/suspend`                    | Suspend an organization                                                      | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Organizations    | POST   | `/api/v1/platform/organizations/{id}/restore`                    | Restore an organization                                                      | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Organizations    | POST   | `/api/v1/platform/organizations/{id}/transfer`                   | Move ownership to another member                                             | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Organizations    | GET    | `/api/v1/platform/organizations/{id}/departments`                | List departments                                                             | Signed-in, active account; policy checked on the server                                                          |
| Organizations    | POST   | `/api/v1/platform/organizations/{id}/departments`                | Add a department                                                             | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Organizations    | PATCH  | `/api/v1/platform/organizations/{id}/departments/{departmentId}` | Edit a department                                                            | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Memberships      | GET    | `/api/v1/memberships`                                            | List scoped records                                                          | Authenticated; module capability + object/workspace scope                                                        |
| Memberships      | GET    | `/api/v1/memberships/{id}`                                       | Read scoped record                                                           | Authenticated; module capability + object/workspace scope                                                        |
| Memberships      | POST   | `/api/v1/memberships`                                            | Create authorized record/request                                             | Authenticated; module capability + object/workspace scope                                                        |
| Memberships      | POST   | `/api/v1/memberships/{id}/revoke`                                | {id}/revoke                                                                  | Authenticated; module capability + object/workspace scope                                                        |
| Memberships      | POST   | `/api/v1/memberships/{id}/suspend`                               | Suspend a member                                                             | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Memberships      | POST   | `/api/v1/memberships/{id}/reactivate`                            | Reactivate a member                                                          | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Memberships      | POST   | `/api/v1/memberships/{id}/leave`                                 | Leave a workspace                                                            | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Invitations      | GET    | `/api/v1/memberships/invitations/{id}`                           | Read one invitation                                                          | Authenticated; module capability + object/workspace scope                                                        |
| Invitations      | GET    | `/api/v1/memberships/invitations`                                | List open invitations                                                        | Signed-in, active account; policy checked on the server                                                          |
| Invitations      | POST   | `/api/v1/memberships/invitations`                                | Invite a member by email                                                     | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Invitations      | POST   | `/api/v1/memberships/invitations/accept`                         | Accept an invitation                                                         | Signed-in, active account; policy checked on the server                                                          |
| Invitations      | POST   | `/api/v1/memberships/invitations/{id}/revoke`                    | Cancel an invitation                                                         | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Invitations      | GET    | `/api/v1/memberships/invitations/received`                       | List or read received                                                        | Authenticated; module capability + object/workspace scope                                                        |
| Workspaces       | GET    | `/api/v1/workspaces`                                             | List scoped records                                                          | Authenticated; module capability + object/workspace scope                                                        |
| Workspaces       | GET    | `/api/v1/workspaces/{id}`                                        | Read scoped record                                                           | Authenticated; module capability + object/workspace scope                                                        |
| Workspaces       | PATCH  | `/api/v1/workspaces/{id}`                                        | {id}                                                                         | Authenticated; module capability + object/workspace scope                                                        |
| Workspaces       | POST   | `/api/v1/platform/organizations/{id}/workspaces`                 | Add a workspace to an organization                                           | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Workspaces       | GET    | `/api/v1/workspaces/{id}/operating-structure`                    | Read the organization, workspaces and departments                            | Signed-in, active account; policy checked on the server                                                          |
| Workspaces       | POST   | `/api/v1/workspaces/{id}/suspend`                                | Suspend a workspace                                                          | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Workspaces       | POST   | `/api/v1/workspaces/{id}/restore`                                | Restore a workspace                                                          | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Locations        | GET    | `/api/v1/platform/locations`                                     | List scoped records                                                          | Authenticated; module capability + object/workspace scope                                                        |
| Locations        | GET    | `/api/v1/platform/locations/{id}`                                | Read scoped record                                                           | Authenticated; module capability + object/workspace scope                                                        |
| Locations        | POST   | `/api/v1/platform/locations`                                     | Create a location                                                            | Authenticated; module capability + object/workspace scope                                                        |
| Locations        | PATCH  | `/api/v1/platform/locations/{id}`                                | Change a location                                                            | Authenticated; module capability + object/workspace scope                                                        |
| Configuration    | GET    | `/api/v1/platform/configuration`                                 | List scoped records                                                          | Explicit admin/governance capability; scoped                                                                     |
| Configuration    | GET    | `/api/v1/platform/configuration/{id}`                            | Read scoped record                                                           | Explicit admin/governance capability; scoped                                                                     |
| Configuration    | POST   | `/api/v1/platform/configuration`                                 | Create authorized record/request                                             | Explicit admin/governance capability; scoped                                                                     |
| Configuration    | PATCH  | `/api/v1/platform/configuration/{id}`                            | Update allowlisted mutable fields                                            | Explicit admin/governance capability; scoped                                                                     |
| MasterData       | GET    | `/api/v1/platform/master-data`                                   | List scoped records                                                          | Explicit admin/governance capability; scoped                                                                     |
| MasterData       | GET    | `/api/v1/platform/master-data/{id}`                              | Read scoped record                                                           | Explicit admin/governance capability; scoped                                                                     |
| MasterData       | POST   | `/api/v1/platform/master-data`                                   | Create a master data entry                                                   | Authenticated; module capability + object/workspace scope                                                        |
| MasterData       | PATCH  | `/api/v1/platform/master-data/{id}`                              | Change a master data entry                                                   | Authenticated; module capability + object/workspace scope                                                        |
| Verification     | GET    | `/api/v1/verification-requests`                                  | List scoped records                                                          | Explicit admin/governance capability; scoped                                                                     |
| Verification     | GET    | `/api/v1/verification-requests/{id}`                             | Read scoped record                                                           | Explicit admin/governance capability; scoped                                                                     |
| Verification     | POST   | `/api/v1/verification-requests`                                  | Create authorized record/request                                             | Explicit admin/governance capability; scoped                                                                     |
| Verification     | POST   | `/api/v1/verification-requests/{id}/approve`                     | {id}/approve                                                                 | Explicit admin/governance capability; scoped                                                                     |
| Verification     | POST   | `/api/v1/verification-requests/{id}/reject`                      | {id}/reject                                                                  | Explicit admin/governance capability; scoped                                                                     |
| Audit            | GET    | `/api/v1/audit-events`                                           | List scoped records                                                          | Explicit admin/governance capability; scoped                                                                     |
| Audit            | GET    | `/api/v1/audit-events/{id}`                                      | Read scoped record                                                           | Explicit admin/governance capability; scoped                                                                     |
| Audit            | GET    | `/api/v1/account/security-activity`                              | List own security activity                                                   | Signed-in, active account; policy checked on the server                                                          |
| Audit            | GET    | `/api/v1/identity/accounts/{id}/security-activity`               | List an account's security activity                                          | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Audit            | GET    | `/api/v1/audit-events/history`                                   | List who used one record                                                     | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| Audit            | GET    | `/api/v1/audit-events/export`                                    | Export audit events as CSV text                                              | Signed-in, active account; verified email and password confirmed within 10 minutes; policy checked on the server |
| MasterData       | GET    | `/api/v1/terminology/concepts`                                   | Search the cached national terminology: namespace plus optional q and limit. | Signed-in, active account.                                                                                       |

### HealthcareNetwork — 14 modules, 64 operations

| Module                  | Method | Path                                                      | Purpose                                                                             | Access target                                                                                |
| ----------------------- | ------ | --------------------------------------------------------- | ----------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| Patients                | GET    | `/api/v1/patients`                                        | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| Patients                | GET    | `/api/v1/patients/{id}`                                   | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| Patients                | POST   | `/api/v1/patients`                                        | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| Patients                | PATCH  | `/api/v1/patients/{id}`                                   | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| Patients                | GET    | `/api/v1/patients/{id}/photo`                             | 200 {jpegBase64: string or null}. Optional workspaceId UUID.                        | Active patient owner or clinician with a readable patient record in the requested workspace. |
| Patients                | POST   | `/api/v1/patients/{id}/photo`                             | Multipart photo JPEG or PNG up to 2 MiB. 200 {jpegBase64: string}.                  | Active patient owner only.                                                                   |
| Patients                | DELETE | `/api/v1/patients/{id}/photo`                             | No body. 200 {jpegBase64: null}.                                                    | Active patient owner only.                                                                   |
| Patients                | GET    | `/api/v1/patients/{id}/identifiers`                       | List a patient's identifiers, masked to the last 4 digits.                          | Patient owner or a platform reviewer.                                                        |
| Patients                | POST   | `/api/v1/patients/{id}/identifiers`                       | Record an identifier: type, value, optional issuingCountry. 201 masked identifier.  | Active patient owner only.                                                                   |
| Patients                | POST   | `/api/v1/patients/{id}/identifiers/{identifierId}/retire` | Retire a live identifier. 200 masked identifier.                                    | Active patient owner only.                                                                   |
| Patients                | GET    | `/api/v1/patients/{id}/identifiers/{identifierId}/reveal` | Reveal the full normalised value. 200 {value: string}.                              | Active patient owner only.                                                                   |
| Patients                | POST   | `/api/v1/patients/{id}/identifiers/{identifierId}/verify` | Verify an identifier; optional method document_seen or dghs. 200 masked identifier. | Platform capability verification.review.                                                     |
| Patients                | POST   | `/api/v1/onboarding/patient`                              | Create own patient profile                                                          | Signed-in, active account; policy checked on the server                                      |
| PatientRelationships    | GET    | `/api/v1/patient-relationships`                           | List scoped records                                                                 | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientRelationships    | GET    | `/api/v1/patient-relationships/{id}`                      | Read scoped record                                                                  | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientRelationships    | POST   | `/api/v1/patient-relationships`                           | Create authorized record/request                                                    | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientRelationships    | POST   | `/api/v1/patient-relationships/{id}/revoke`               | {id}/revoke                                                                         | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientRelationships    | POST   | `/api/v1/patient-relationships/{id}/accept`               | Accept: patient relationship                                                        | Authenticated; module capability + object/workspace scope                                    |
| PatientRelationships    | POST   | `/api/v1/patient-relationships/{id}/decline`              | Decline: patient relationship                                                       | Authenticated; module capability + object/workspace scope                                    |
| PatientConnections      | GET    | `/api/v1/patient-connections`                             | List scoped records                                                                 | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientConnections      | GET    | `/api/v1/patient-connections/{id}`                        | Read scoped record                                                                  | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientConnections      | POST   | `/api/v1/patient-connections`                             | Create authorized record/request                                                    | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/accept`                 | {id}/accept                                                                         | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/reject`                 | {id}/reject                                                                         | Patient/authorized delegate or scoped participant; explicit policy                           |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/disconnect`             | {id}/disconnect                                                                     | Patient/authorized delegate or scoped participant; explicit policy                           |
| Professionals           | GET    | `/api/v1/professionals`                                   | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| Professionals           | GET    | `/api/v1/professionals/{id}`                              | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| Professionals           | POST   | `/api/v1/professionals`                                   | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| Professionals           | PATCH  | `/api/v1/professionals/{id}`                              | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| Professionals           | POST   | `/api/v1/onboarding/professional`                         | Apply as a professional                                                             | Signed-in, active account; policy checked on the server                                      |
| ProfessionalCredentials | GET    | `/api/v1/professional-credentials`                        | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalCredentials | GET    | `/api/v1/professional-credentials/{id}`                   | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalCredentials | POST   | `/api/v1/professional-credentials`                        | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalCredentials | POST   | `/api/v1/professional-credentials/{id}/submit`            | {id}/submit                                                                         | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalPractice    | GET    | `/api/v1/healthcare-network/professional-practice`        | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalPractice    | GET    | `/api/v1/healthcare-network/professional-practice/{id}`   | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalPractice    | POST   | `/api/v1/healthcare-network/professional-practice`        | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalPractice    | PATCH  | `/api/v1/healthcare-network/professional-practice/{id}`   | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalScopes      | GET    | `/api/v1/healthcare-network/professional-scopes`          | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalScopes      | GET    | `/api/v1/healthcare-network/professional-scopes/{id}`     | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalScopes      | POST   | `/api/v1/healthcare-network/professional-scopes`          | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| ProfessionalScopes      | PATCH  | `/api/v1/healthcare-network/professional-scopes/{id}`     | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| Professions             | GET    | `/api/v1/healthcare-network/professions`                  | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| Professions             | GET    | `/api/v1/healthcare-network/professions/{id}`             | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| Professions             | POST   | `/api/v1/healthcare-network/professions`                  | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| Professions             | PATCH  | `/api/v1/healthcare-network/professions/{id}`             | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| Providers               | GET    | `/api/v1/healthcare-network/providers`                    | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| Providers               | GET    | `/api/v1/healthcare-network/providers/{id}`               | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| Providers               | POST   | `/api/v1/healthcare-network/providers`                    | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| Providers               | PATCH  | `/api/v1/healthcare-network/providers/{id}`               | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| HealthcareOrganizations | GET    | `/api/v1/healthcare-organizations`                        | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| HealthcareOrganizations | GET    | `/api/v1/healthcare-organizations/{id}`                   | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| HealthcareOrganizations | POST   | `/api/v1/healthcare-organizations`                        | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| HealthcareOrganizations | PATCH  | `/api/v1/healthcare-organizations/{id}`                   | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| HealthcareOrganizations | POST   | `/api/v1/onboarding/organization`                         | Apply as an organization                                                            | Signed-in, active account; policy checked on the server                                      |
| HealthcareFacilities    | GET    | `/api/v1/healthcare-facilities`                           | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| HealthcareFacilities    | GET    | `/api/v1/healthcare-facilities/{id}`                      | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| HealthcareFacilities    | POST   | `/api/v1/healthcare-facilities`                           | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| HealthcareFacilities    | PATCH  | `/api/v1/healthcare-facilities/{id}`                      | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| OrganizationTypes       | GET    | `/api/v1/healthcare-network/organization-types`           | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| OrganizationTypes       | GET    | `/api/v1/healthcare-network/organization-types/{id}`      | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| OrganizationTypes       | POST   | `/api/v1/healthcare-network/organization-types`           | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| OrganizationTypes       | PATCH  | `/api/v1/healthcare-network/organization-types/{id}`      | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| Specialties             | GET    | `/api/v1/specialties`                                     | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| Specialties             | GET    | `/api/v1/specialties/{id}`                                | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| Specialties             | POST   | `/api/v1/specialties`                                     | Create authorized record/request                                                    | Authenticated; module capability + object/workspace scope                                    |
| Specialties             | PATCH  | `/api/v1/specialties/{id}`                                | Update allowlisted mutable fields                                                   | Authenticated; module capability + object/workspace scope                                    |
| HealthcareDirectory     | GET    | `/api/v1/healthcare-network/healthcare-directory`         | List scoped records                                                                 | Authenticated; module capability + object/workspace scope                                    |
| HealthcareDirectory     | GET    | `/api/v1/healthcare-network/healthcare-directory/{id}`    | Read scoped record                                                                  | Authenticated; module capability + object/workspace scope                                    |
| Patients                | GET    | `/api/v1/patients/{id}/photo`                             | Read a patient profile photo                                                        | Patient owner or clinician with a readable record in the requested workspace                 |
| Patients                | POST   | `/api/v1/patients/{id}/photo`                             | Upload or replace own patient profile photo                                         | Active patient owner only                                                                    |
| Patients                | DELETE | `/api/v1/patients/{id}/photo`                             | Remove own patient profile photo                                                    | Active patient owner only                                                                    |

### PersonalHealth — 8 modules, 27 operations

| Module           | Method | Path                                                          | Purpose                           | Access target                                                                |
| ---------------- | ------ | ------------------------------------------------------------- | --------------------------------- | ---------------------------------------------------------------------------- |
| HealthProfiles   | GET    | `/api/v1/patients/{patientId}/health-profile`                 | Read projection                   | Patient self read or scoped clinician; consent/policy; clinician writes only |
| HealthTimeline   | GET    | `/api/v1/patients/{patientId}/health-timeline`                | Read projection                   | Patient self read or scoped clinician; consent/policy; clinician writes only |
| HealthGraph      | GET    | `/api/v1/patients/{patientId}/health-graph`                   | Read projection                   | Patient self read or scoped clinician; consent/policy; clinician writes only |
| HealthPassport   | GET    | `/api/v1/patients/{patientId}/health-passport`                | Read projection                   | Patient self read or scoped clinician; consent/policy; clinician writes only |
| HealthPassport   | POST   | `/api/v1/patients/{patientId}/health-passport/generate`       | generate                          | Patient self read or scoped clinician; consent/policy; clinician writes only |
| HealthMonitoring | GET    | `/api/v1/personal-health/health-monitoring`                   | List scoped records               | Authenticated; module capability + object/workspace scope                    |
| HealthMonitoring | GET    | `/api/v1/personal-health/health-monitoring/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope                    |
| HealthMonitoring | POST   | `/api/v1/personal-health/health-monitoring`                   | Create a monitoring plan          | Authenticated; module capability + object/workspace scope                    |
| HealthMonitoring | POST   | `/api/v1/personal-health/health-monitoring/{id}/pause`        | Pause: monitoring plan            | Authenticated; module capability + object/workspace scope                    |
| HealthMonitoring | POST   | `/api/v1/personal-health/health-monitoring/{id}/resume`       | Resume: monitoring plan           | Authenticated; module capability + object/workspace scope                    |
| HealthMonitoring | POST   | `/api/v1/personal-health/health-monitoring/{id}/end`          | End: monitoring plan              | Authenticated; module capability + object/workspace scope                    |
| HealthMonitoring | POST   | `/api/v1/personal-health/health-monitoring/{id}/measurements` | Create measurements               | Authenticated; module capability + object/workspace scope                    |
| PreventiveHealth | GET    | `/api/v1/personal-health/preventive-health`                   | List scoped records               | Authenticated; module capability + object/workspace scope                    |
| PreventiveHealth | GET    | `/api/v1/personal-health/preventive-health/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope                    |
| PreventiveHealth | POST   | `/api/v1/personal-health/preventive-health`                   | Create a preventive health plan   | Authenticated; module capability + object/workspace scope                    |
| PreventiveHealth | POST   | `/api/v1/personal-health/preventive-health/{id}/complete`     | Complete: preventive health plan  | Authenticated; module capability + object/workspace scope                    |
| PreventiveHealth | POST   | `/api/v1/personal-health/preventive-health/{id}/decline`      | Decline: preventive health plan   | Authenticated; module capability + object/workspace scope                    |
| PreventiveHealth | POST   | `/api/v1/personal-health/preventive-health/{id}/cancel`       | Cancel: preventive health plan    | Authenticated; module capability + object/workspace scope                    |
| MaternalHealth   | GET    | `/api/v1/personal-health/maternal-health`                     | List scoped records               | Authenticated; module capability + object/workspace scope                    |
| MaternalHealth   | GET    | `/api/v1/personal-health/maternal-health/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope                    |
| MaternalHealth   | POST   | `/api/v1/personal-health/maternal-health`                     | Create a maternal health episode  | Authenticated; module capability + object/workspace scope                    |
| MaternalHealth   | POST   | `/api/v1/personal-health/maternal-health/{id}/complete`       | Complete: maternal health episode | Authenticated; module capability + object/workspace scope                    |
| MaternalHealth   | POST   | `/api/v1/personal-health/maternal-health/{id}/end`            | End: maternal health episode      | Authenticated; module capability + object/workspace scope                    |
| FamilyHealth     | GET    | `/api/v1/family-members`                                      | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy           |
| FamilyHealth     | GET    | `/api/v1/family-members/{id}`                                 | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy           |
| FamilyHealth     | POST   | `/api/v1/family-members`                                      | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy           |
| FamilyHealth     | POST   | `/api/v1/family-members/{id}/revoke`                          | {id}/revoke                       | Patient/authorized delegate or scoped participant; explicit policy           |

### Clinical — 13 modules, 60 operations

| Module                  | Method | Path                                                     | Purpose                          | Access target                                                                                                              |
| ----------------------- | ------ | -------------------------------------------------------- | -------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| PatientRecords          | GET    | `/api/v1/patient-records`                                | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| PatientRecords          | GET    | `/api/v1/patient-records/{id}`                           | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| PatientRecords          | POST   | `/api/v1/patient-records`                                | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| PatientRecords          | POST   | `/api/v1/patient-records/{id}/amendments`                | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| PatientRecords          | POST   | `/api/v1/patient-records/{id}/sign`                      | Sign the current version of a    | Signed-in, active account; consent write; 409 stale version                                                                |
| Encounters              | GET    | `/api/v1/encounters`                                     | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Encounters              | GET    | `/api/v1/encounters/{id}`                                | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Encounters              | POST   | `/api/v1/encounters`                                     | Create encounter                 | Assigned verified provider; encounter write consent for linked start                                                       |
| Encounters              | POST   | `/api/v1/encounters/{id}/complete`                       | {id}/complete                    | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Encounters              | POST   | `/api/v1/encounters/{id}/amendments`                     | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalNotes           | GET    | `/api/v1/clinical-notes`                                 | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalNotes           | GET    | `/api/v1/clinical-notes/{id}`                            | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalNotes           | POST   | `/api/v1/clinical-notes`                                 | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalNotes           | POST   | `/api/v1/clinical-notes/{id}/amendments`                 | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Diagnoses               | GET    | `/api/v1/diagnoses`                                      | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Diagnoses               | GET    | `/api/v1/diagnoses/{id}`                                 | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Diagnoses               | POST   | `/api/v1/diagnoses`                                      | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Diagnoses               | POST   | `/api/v1/diagnoses/{id}/amendments`                      | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Conditions              | GET    | `/api/v1/clinical/conditions`                            | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Conditions              | GET    | `/api/v1/clinical/conditions/{id}`                       | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Conditions              | POST   | `/api/v1/clinical/conditions`                            | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Conditions              | POST   | `/api/v1/clinical/conditions/{id}/amendments`            | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Allergies               | GET    | `/api/v1/allergies`                                      | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Allergies               | GET    | `/api/v1/allergies/{id}`                                 | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Allergies               | POST   | `/api/v1/allergies`                                      | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Allergies               | POST   | `/api/v1/allergies/{id}/amendments`                      | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Observations            | GET    | `/api/v1/observations`                                   | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Observations            | GET    | `/api/v1/observations/{id}`                              | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Observations            | POST   | `/api/v1/observations`                                   | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Observations            | POST   | `/api/v1/observations/{id}/amendments`                   | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Procedures              | GET    | `/api/v1/clinical/procedures`                            | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Procedures              | GET    | `/api/v1/clinical/procedures/{id}`                       | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Procedures              | POST   | `/api/v1/clinical/procedures`                            | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Procedures              | POST   | `/api/v1/clinical/procedures/{id}/amendments`            | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Immunizations           | GET    | `/api/v1/clinical/immunizations`                         | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Immunizations           | GET    | `/api/v1/clinical/immunizations/{id}`                    | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Immunizations           | POST   | `/api/v1/clinical/immunizations`                         | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| Immunizations           | POST   | `/api/v1/clinical/immunizations/{id}/amendments`         | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| CarePlans               | GET    | `/api/v1/clinical/care-plans`                            | List scoped records              | Authenticated; module capability + object/workspace scope                                                                  |
| CarePlans               | GET    | `/api/v1/clinical/care-plans/{id}`                       | Read scoped record               | Authenticated; module capability + object/workspace scope                                                                  |
| CarePlans               | POST   | `/api/v1/clinical/care-plans`                            | Create authorized record/request | Authenticated; module capability + object/workspace scope                                                                  |
| CarePlans               | POST   | `/api/v1/clinical/care-plans/{id}/amendments`            | Correct a care plan              | Signed-in clinician of the workspace; patient consent to write                                                             |
| CarePlans               | POST   | `/api/v1/clinical/care-plans/{id}/activate`              | Start or resume a care plan      | Signed-in clinician of the workspace; patient consent to write                                                             |
| CarePlans               | POST   | `/api/v1/clinical/care-plans/{id}/hold`                  | Pause a care plan                | Signed-in clinician of the workspace; patient consent to write                                                             |
| CarePlans               | POST   | `/api/v1/clinical/care-plans/{id}/complete`              | Complete a care plan             | Signed-in clinician of the workspace; patient consent to write                                                             |
| CarePlans               | POST   | `/api/v1/clinical/care-plans/{id}/cancel`                | Cancel a care plan               | Signed-in clinician of the workspace; patient consent to write                                                             |
| Referrals               | GET    | `/api/v1/clinical/referrals`                             | List scoped records              | Authenticated; module capability + object/workspace scope                                                                  |
| Referrals               | GET    | `/api/v1/clinical/referrals/{id}`                        | Read scoped record               | Authenticated; module capability + object/workspace scope                                                                  |
| Referrals               | POST   | `/api/v1/clinical/referrals`                             | Create authorized record/request | Authenticated; module capability + object/workspace scope                                                                  |
| Referrals               | POST   | `/api/v1/clinical/referrals/{id}/accept`                 | Accept a referral                | Signed-in provider the referral was sent to; patient consent to read                                                       |
| Referrals               | POST   | `/api/v1/clinical/referrals/{id}/decline`                | Decline a referral               | Signed-in provider the referral was sent to; patient consent to read                                                       |
| Referrals               | POST   | `/api/v1/clinical/referrals/{id}/complete`               | Complete a referral              | Signed-in provider the referral was sent to; patient consent to read; the sender when the recipient is outside SwasthoLink |
| Referrals               | POST   | `/api/v1/clinical/referrals/{id}/cancel`                 | Cancel a referral                | Signed-in clinician of the sending workspace; patient consent to write                                                     |
| ClinicalDocuments       | GET    | `/api/v1/clinical/clinical-documents`                    | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalDocuments       | GET    | `/api/v1/clinical/clinical-documents/{id}`               | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalDocuments       | POST   | `/api/v1/clinical/clinical-documents`                    | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalDocuments       | POST   | `/api/v1/clinical/clinical-documents/{id}/amendments`    | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only                                               |
| ClinicalDecisionSupport | GET    | `/api/v1/clinical/clinical-decision-support`             | List scoped records              | Authenticated; module capability + object/workspace scope                                                                  |
| ClinicalDecisionSupport | GET    | `/api/v1/clinical/clinical-decision-support/{id}`        | Read scoped record               | Authenticated; module capability + object/workspace scope                                                                  |
| ClinicalDecisionSupport | POST   | `/api/v1/clinical/clinical-decision-support/{id}/accept` | Accept: decision review          | Authenticated; module capability + object/workspace scope                                                                  |
| ClinicalDecisionSupport | POST   | `/api/v1/clinical/clinical-decision-support/{id}/reject` | Reject: decision review          | Authenticated; module capability + object/workspace scope                                                                  |

### CareDelivery — 18 modules, 97 operations

| Module            | Method | Path                                                      | Purpose                             | Access target                                                                        |
| ----------------- | ------ | --------------------------------------------------------- | ----------------------------------- | ------------------------------------------------------------------------------------ |
| Appointments      | GET    | `/api/v1/appointments`                                    | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| Appointments      | GET    | `/api/v1/appointments/{id}`                               | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments`                                    | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments/{id}/confirm`                       | {id}/confirm                        | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments/{id}/cancel`                        | {id}/cancel                         | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments/{id}/reschedule`                    | {id}/reschedule                     | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments/{id}/decline`                       | Provider declines a request         | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments/{id}/check-in`                      | Provider records arrival            | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments/{id}/complete`                      | Provider closes the visit           | Authenticated; module capability + object/workspace scope                            |
| Appointments      | POST   | `/api/v1/appointments/{id}/no-show`                       | Provider records a missed visit     | Authenticated; module capability + object/workspace scope                            |
| Appointments      | GET    | `/api/v1/my/appointments/{id}`                            | Patient reads own appointment       | Authenticated; own patient record only                                               |
| Appointments      | PATCH  | `/api/v1/my/appointments/{id}`                            | Patient edits reason or visit type  | Authenticated; own patient record only                                               |
| Appointments      | POST   | `/api/v1/my/appointments/{id}/reschedule`                 | Patient moves to another slot       | Authenticated; own patient record only                                               |
| Appointments      | GET    | `/api/v1/platform/appointments`                           | Staff read-only list                | Platform capability operations.read; password confirmed                              |
| Appointments      | GET    | `/api/v1/platform/bookings`                               | Staff read-only booking list        | Platform capability operations.read; password confirmed                              |
| Scheduling        | GET    | `/api/v1/schedules`                                       | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| Scheduling        | GET    | `/api/v1/schedules/{id}`                                  | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| Scheduling        | POST   | `/api/v1/schedules`                                       | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| Scheduling        | PATCH  | `/api/v1/schedules/{id}`                                  | Update allowlisted mutable fields   | Authenticated; module capability + object/workspace scope                            |
| Scheduling        | GET    | `/api/v1/schedules/{id}/slots`                            | {id}/slots                          | Authenticated; module capability + object/workspace scope                            |
| Consultations     | GET    | `/api/v1/consultations`                                   | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| Consultations     | GET    | `/api/v1/consultations/{id}`                              | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| Consultations     | POST   | `/api/v1/consultations`                                   | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| Consultations     | POST   | `/api/v1/consultations/{id}/complete`                     | {id}/complete                       | Authenticated; module capability + object/workspace scope                            |
| Consultations     | POST   | `/api/v1/consultations/{id}/cancel`                       | Cancel a consultation               | Signed-in clinician of the workspace; patient consent to write encounters            |
| Telehealth        | GET    | `/api/v1/care-delivery/telehealth`                        | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| Telehealth        | GET    | `/api/v1/care-delivery/telehealth/{id}`                   | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| Telehealth        | POST   | `/api/v1/care-delivery/telehealth/{id}/join`              | {id}/join                           | Authenticated; module capability + object/workspace scope                            |
| Telehealth        | POST   | `/api/v1/care-delivery/telehealth`                        | Create a telehealth session         | Authenticated; module capability + object/workspace scope                            |
| Telehealth        | POST   | `/api/v1/care-delivery/telehealth/{id}/end`               | End: telehealth session             | Authenticated; module capability + object/workspace scope                            |
| CareCoordination  | GET    | `/api/v1/care-delivery/care-coordination`                 | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CareCoordination  | GET    | `/api/v1/care-delivery/care-coordination/{id}`            | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CareCoordination  | POST   | `/api/v1/care-delivery/care-coordination`                 | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CareCoordination  | POST   | `/api/v1/care-delivery/care-coordination/{id}/close`      | Close a coordination case           | Signed-in clinician of the workspace; patient consent to write care plans            |
| CarePrograms      | GET    | `/api/v1/care-delivery/care-programs`                     | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CarePrograms      | GET    | `/api/v1/care-delivery/care-programs/{id}`                | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CarePrograms      | POST   | `/api/v1/care-delivery/care-programs`                     | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CarePrograms      | POST   | `/api/v1/care-delivery/care-programs/{id}/activate`       | Open a program for patients         | Signed-in manager of the workspace                                                   |
| CarePrograms      | POST   | `/api/v1/care-delivery/care-programs/{id}/close`          | Close a program                     | Signed-in manager of the workspace                                                   |
| CareEnrollment    | GET    | `/api/v1/care-delivery/care-enrollment`                   | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CareEnrollment    | GET    | `/api/v1/care-delivery/care-enrollment/{id}`              | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CareEnrollment    | POST   | `/api/v1/care-delivery/care-enrollment`                   | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CareEnrollment    | POST   | `/api/v1/care-delivery/care-enrollment/{id}/complete`     | Complete an enrolment               | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareEnrollment    | POST   | `/api/v1/care-delivery/care-enrollment/{id}/withdraw`     | End an enrolment early              | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareEpisodes      | GET    | `/api/v1/care-delivery/care-episodes`                     | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CareEpisodes      | GET    | `/api/v1/care-delivery/care-episodes/{id}`                | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CareEpisodes      | POST   | `/api/v1/care-delivery/care-episodes`                     | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CareEpisodes      | POST   | `/api/v1/care-delivery/care-episodes/{id}/activate`       | Start or resume an episode          | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareEpisodes      | POST   | `/api/v1/care-delivery/care-episodes/{id}/hold`           | Pause an episode                    | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareEpisodes      | POST   | `/api/v1/care-delivery/care-episodes/{id}/complete`       | Complete an episode                 | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareEpisodes      | POST   | `/api/v1/care-delivery/care-episodes/{id}/cancel`         | Cancel an episode                   | Signed-in clinician of the workspace; patient consent to write care plans            |
| Caregivers        | GET    | `/api/v1/care-delivery/caregivers`                        | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| Caregivers        | GET    | `/api/v1/care-delivery/caregivers/{id}`                   | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| Caregivers        | POST   | `/api/v1/care-delivery/caregivers`                        | Assign a caregiver                  | Signed-in clinician of the workspace; patient consent to write care plans            |
| Caregivers        | POST   | `/api/v1/care-delivery/caregivers/{id}/end`               | End an assignment                   | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareVisits        | GET    | `/api/v1/care-delivery/care-visits`                       | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CareVisits        | GET    | `/api/v1/care-delivery/care-visits/{id}`                  | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CareVisits        | POST   | `/api/v1/care-delivery/care-visits`                       | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CareVisits        | POST   | `/api/v1/care-delivery/care-visits/{id}/start`            | Record the arrival                  | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareVisits        | POST   | `/api/v1/care-delivery/care-visits/{id}/complete`         | Complete a visit                    | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareVisits        | POST   | `/api/v1/care-delivery/care-visits/{id}/miss`             | Mark a visit as missed              | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareVisits        | POST   | `/api/v1/care-delivery/care-visits/{id}/cancel`           | Cancel a visit                      | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareTasks         | GET    | `/api/v1/care-delivery/care-tasks`                        | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CareTasks         | GET    | `/api/v1/care-delivery/care-tasks/{id}`                   | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CareTasks         | POST   | `/api/v1/care-delivery/care-tasks`                        | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CareTasks         | POST   | `/api/v1/care-delivery/care-tasks/{id}/complete`          | Complete a task                     | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareTasks         | POST   | `/api/v1/care-delivery/care-tasks/{id}/cancel`            | Cancel a task                       | Signed-in clinician of the workspace; patient consent to write care plans            |
| HomeCare          | GET    | `/api/v1/care-delivery/home-care`                         | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| HomeCare          | GET    | `/api/v1/care-delivery/home-care/{id}`                    | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| HomeCare          | POST   | `/api/v1/care-delivery/home-care`                         | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| HomeCare          | POST   | `/api/v1/care-delivery/home-care/{id}/activate`           | Start a home care plan              | Signed-in clinician of the workspace; patient consent to write care plans            |
| HomeCare          | POST   | `/api/v1/care-delivery/home-care/{id}/end`                | End a home care plan                | Signed-in clinician of the workspace; patient consent to write care plans            |
| Rehabilitation    | GET    | `/api/v1/care-delivery/rehabilitation`                    | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| Rehabilitation    | GET    | `/api/v1/care-delivery/rehabilitation/{id}`               | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| Rehabilitation    | POST   | `/api/v1/care-delivery/rehabilitation`                    | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| Rehabilitation    | POST   | `/api/v1/care-delivery/rehabilitation/{id}/complete`      | Complete a session                  | Signed-in clinician of the workspace; patient consent to write care plans            |
| Rehabilitation    | POST   | `/api/v1/care-delivery/rehabilitation/{id}/miss`          | Mark a session as missed            | Signed-in clinician of the workspace; patient consent to write care plans            |
| Rehabilitation    | POST   | `/api/v1/care-delivery/rehabilitation/{id}/cancel`        | Cancel a session                    | Signed-in clinician of the workspace; patient consent to write care plans            |
| MedicationSupport | GET    | `/api/v1/care-delivery/medication-support`                | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| MedicationSupport | GET    | `/api/v1/care-delivery/medication-support/{id}`           | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| MedicationSupport | POST   | `/api/v1/care-delivery/medication-support`                | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| MedicationSupport | POST   | `/api/v1/care-delivery/medication-support/{id}/take`      | Record that the patient took a dose | Signed-in clinician of the workspace; patient consent to write care plans            |
| MedicationSupport | POST   | `/api/v1/care-delivery/medication-support/{id}/miss`      | Mark a dose as missed               | Signed-in clinician of the workspace; patient consent to write care plans            |
| MedicationSupport | POST   | `/api/v1/care-delivery/medication-support/{id}/skip`      | Leave out a dose on purpose         | Signed-in clinician of the workspace; patient consent to write care plans            |
| PatientEngagement | GET    | `/api/v1/care-delivery/patient-engagement`                | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| PatientEngagement | GET    | `/api/v1/care-delivery/patient-engagement/{id}`           | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| PatientEngagement | POST   | `/api/v1/care-delivery/patient-engagement`                | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| FollowUps         | GET    | `/api/v1/care-delivery/follow-ups`                        | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| FollowUps         | GET    | `/api/v1/care-delivery/follow-ups/{id}`                   | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| FollowUps         | POST   | `/api/v1/care-delivery/follow-ups`                        | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| FollowUps         | POST   | `/api/v1/care-delivery/follow-ups/{id}/book`              | Link the booked visit               | Signed-in clinician of the workspace; patient consent to write care plans            |
| FollowUps         | POST   | `/api/v1/care-delivery/follow-ups/{id}/complete`          | Complete a follow-up                | Signed-in clinician of the workspace; patient consent to write care plans            |
| FollowUps         | POST   | `/api/v1/care-delivery/follow-ups/{id}/miss`              | Mark a follow-up as missed          | Signed-in clinician of the workspace; patient consent to write care plans            |
| FollowUps         | POST   | `/api/v1/care-delivery/follow-ups/{id}/cancel`            | Cancel a follow-up                  | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareEscalations   | GET    | `/api/v1/care-delivery/care-escalations`                  | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CareEscalations   | GET    | `/api/v1/care-delivery/care-escalations/{id}`             | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CareEscalations   | POST   | `/api/v1/care-delivery/care-escalations`                  | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CareEscalations   | POST   | `/api/v1/care-delivery/care-escalations/{id}/acknowledge` | Acknowledge an escalation           | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareEscalations   | POST   | `/api/v1/care-delivery/care-escalations/{id}/resolve`     | Resolve an escalation               | Signed-in clinician of the workspace; patient consent to write care plans            |
| CareTransitions   | GET    | `/api/v1/care-delivery/care-transitions`                  | List scoped records                 | Authenticated; module capability + object/workspace scope                            |
| CareTransitions   | GET    | `/api/v1/care-delivery/care-transitions/{id}`             | Read scoped record                  | Authenticated; module capability + object/workspace scope                            |
| CareTransitions   | POST   | `/api/v1/care-delivery/care-transitions`                  | Create authorized record/request    | Authenticated; module capability + object/workspace scope                            |
| CareTransitions   | POST   | `/api/v1/care-delivery/care-transitions/{id}/accept`      | Accept a handover                   | Signed-in provider of the receiving workspace; patient consent to read care plans    |
| CareTransitions   | POST   | `/api/v1/care-delivery/care-transitions/{id}/decline`     | Decline a handover                  | Signed-in provider of the receiving workspace; patient consent to read care plans    |
| CareTransitions   | POST   | `/api/v1/care-delivery/care-transitions/{id}/complete`    | Complete a handover                 | Signed-in provider of the receiving workspace; patient consent to read care plans    |
| CareTransitions   | POST   | `/api/v1/care-delivery/care-transitions/{id}/cancel`      | Cancel a handover                   | Signed-in clinician of the requesting workspace; patient consent to write care plans |

### Diagnostics — 9 modules, 41 operations

| Module               | Method | Path                                                   | Purpose                              | Access target                                                                |
| -------------------- | ------ | ------------------------------------------------------ | ------------------------------------ | ---------------------------------------------------------------------------- |
| TestCatalog          | GET    | `/api/v1/test-catalog`                                 | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| TestCatalog          | GET    | `/api/v1/test-catalog/{id}`                            | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| TestCatalog          | POST   | `/api/v1/test-catalog`                                 | Create authorized record/request     | Authenticated; module capability + object/workspace scope                    |
| TestCatalog          | PATCH  | `/api/v1/test-catalog/{id}`                            | Update allowlisted mutable fields    | Authenticated; module capability + object/workspace scope                    |
| TestCatalog          | GET    | `/api/v1/test-offerings`                               | List offerings                       | Signed in; own workspaces plus published offerings                           |
| TestCatalog          | GET    | `/api/v1/test-offerings/{id}`                          | Read one offering                    | Signed in; own workspaces plus published offerings                           |
| TestCatalog          | POST   | `/api/v1/test-offerings`                               | Offer a catalog test                 | Authenticated; workspace.manage capability on the offering's workspace       |
| TestCatalog          | PATCH  | `/api/v1/test-offerings/{id}`                          | Change, price or publish an offering | Authenticated; workspace.manage capability on the offering's workspace       |
| DiagnosticOrders     | GET    | `/api/v1/diagnostic-orders`                            | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| DiagnosticOrders     | GET    | `/api/v1/diagnostic-orders/{id}`                       | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| DiagnosticOrders     | POST   | `/api/v1/diagnostic-orders`                            | Create authorized record/request     | Authenticated; module capability + object/workspace scope                    |
| DiagnosticOrders     | POST   | `/api/v1/diagnostic-orders/{id}/cancel`                | {id}/cancel                          | Authenticated; module capability + object/workspace scope                    |
| Laboratory           | GET    | `/api/v1/diagnostics/laboratory`                       | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| Laboratory           | GET    | `/api/v1/diagnostics/laboratory/{id}`                  | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| Laboratory           | POST   | `/api/v1/diagnostics/laboratory`                       | Create authorized record/request     | Authenticated; module capability + object/workspace scope                    |
| Laboratory           | POST   | `/api/v1/diagnostics/laboratory/{id}/start`            | Start: laboratory work item          | Authenticated; module capability + object/workspace scope                    |
| Laboratory           | POST   | `/api/v1/diagnostics/laboratory/{id}/submit-review`    | Submit review: laboratory work item  | Authenticated; module capability + object/workspace scope                    |
| Laboratory           | POST   | `/api/v1/diagnostics/laboratory/{id}/complete`         | Complete: laboratory work item       | Authenticated; module capability + object/workspace scope                    |
| Laboratory           | POST   | `/api/v1/diagnostics/laboratory/{id}/cancel`           | Cancel: laboratory work item         | Authenticated; module capability + object/workspace scope                    |
| Imaging              | GET    | `/api/v1/diagnostics/imaging`                          | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| Imaging              | GET    | `/api/v1/diagnostics/imaging/{id}`                     | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| Imaging              | POST   | `/api/v1/diagnostics/imaging`                          | Create authorized record/request     | Authenticated; module capability + object/workspace scope                    |
| Imaging              | POST   | `/api/v1/diagnostics/imaging/{id}/make-available`      | Make available: imaging study        | Authenticated; module capability + object/workspace scope                    |
| Imaging              | POST   | `/api/v1/diagnostics/imaging/{id}/report`              | Report: imaging study                | Authenticated; module capability + object/workspace scope                    |
| Imaging              | POST   | `/api/v1/diagnostics/imaging/{id}/cancel`              | Cancel: imaging study                | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | GET    | `/api/v1/diagnostics/specimen-management`              | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | GET    | `/api/v1/diagnostics/specimen-management/{id}`         | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | GET    | `/api/v1/diagnostics/specimen-management/{id}/events`  | Specimen event chain (gap G-18)      | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | GET    | `/api/v1/diagnostics/specimen-management/search`       | Accession search (gap G-18)          | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | POST   | `/api/v1/diagnostics/specimen-management`              | Create authorized record/request     | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | POST   | `/api/v1/diagnostics/specimen-management/{id}/collect` | Collect: specimen                    | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | POST   | `/api/v1/diagnostics/specimen-management/{id}/receive` | Receive: specimen                    | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | POST   | `/api/v1/diagnostics/specimen-management/{id}/reject`  | Reject: specimen                     | Authenticated; module capability + object/workspace scope                    |
| SpecimenManagement   | POST   | `/api/v1/diagnostics/specimen-management/{id}/discard` | Discard: specimen                    | Authenticated; module capability + object/workspace scope                    |
| DiagnosticProcessing | GET    | `/api/v1/diagnostics/diagnostic-processing`            | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| DiagnosticProcessing | GET    | `/api/v1/diagnostics/diagnostic-processing/{id}`       | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| DiagnosticProcessing | POST   | `/api/v1/diagnostics/diagnostic-processing`            | Create authorized record/request     | Authenticated; module capability + object/workspace scope                    |
| DiagnosticResults    | GET    | `/api/v1/diagnostic-results`                           | List scoped records                  | Patient self read or scoped clinician; consent/policy; clinician writes only |
| DiagnosticResults    | GET    | `/api/v1/diagnostic-results/{id}`                      | Read scoped record                   | Patient self read or scoped clinician; consent/policy; clinician writes only |
| DiagnosticResults    | POST   | `/api/v1/diagnostic-results`                           | Create authorized record/request     | Patient self read or scoped clinician; consent/policy; clinician writes only |
| DiagnosticResults    | POST   | `/api/v1/diagnostic-results/{id}/amendments`           | {id}/amendments                      | Patient self read or scoped clinician; consent/policy; clinician writes only |
| DiagnosticReports    | GET    | `/api/v1/diagnostics/diagnostic-reports`               | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| DiagnosticReports    | GET    | `/api/v1/diagnostics/diagnostic-reports/{id}`          | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| DiagnosticReports    | POST   | `/api/v1/diagnostics/diagnostic-reports`               | Create authorized record/request     | Authenticated; module capability + object/workspace scope                    |
| DiagnosticQuality    | GET    | `/api/v1/diagnostics/diagnostic-quality`               | List scoped records                  | Authenticated; module capability + object/workspace scope                    |
| DiagnosticQuality    | GET    | `/api/v1/diagnostics/diagnostic-quality/{id}`          | Read scoped record                   | Authenticated; module capability + object/workspace scope                    |
| DiagnosticQuality    | POST   | `/api/v1/diagnostics/diagnostic-quality`               | Create a diagnostic quality review   | Authenticated; module capability + object/workspace scope                    |

### MedicationManagement — 7 modules, 37 operations

| Module                   | Method | Path                                                                         | Purpose                                              | Access target                                                                            |
| ------------------------ | ------ | ---------------------------------------------------------------------------- | ---------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| MedicationCatalog        | GET    | `/api/v1/medication-management/medication-catalog`                           | List scoped records                                  | Authenticated; module capability + object/workspace scope                                |
| MedicationCatalog        | GET    | `/api/v1/medication-management/medication-catalog/{id}`                      | Read scoped record                                   | Authenticated; module capability + object/workspace scope                                |
| MedicationCatalog        | POST   | `/api/v1/medication-management/medication-catalog`                           | Create authorized record/request                     | Authenticated; module capability + object/workspace scope                                |
| MedicationCatalog        | PATCH  | `/api/v1/medication-management/medication-catalog/{id}`                      | Update allowlisted mutable fields                    | Authenticated; module capability + object/workspace scope                                |
| Prescriptions            | GET    | `/api/v1/prescriptions`                                                      | List scoped records                                  | Patient self read or scoped clinician; consent/policy; clinician writes only             |
| Prescriptions            | GET    | `/api/v1/prescriptions/{id}`                                                 | Read scoped record                                   | Patient self read or scoped clinician; consent/policy; clinician writes only             |
| Prescriptions            | POST   | `/api/v1/prescriptions`                                                      | Create authorized record/request                     | Patient self read or scoped clinician; consent/policy; clinician writes only             |
| Prescriptions            | POST   | `/api/v1/prescriptions/{id}/amendments`                                      | {id}/amendments                                      | Patient self read or scoped clinician; consent/policy; clinician writes only             |
| Prescriptions            | POST   | `/api/v1/prescriptions/{id}/cancel`                                          | {id}/cancel                                          | Patient self read or scoped clinician; consent/policy; clinician writes only             |
| Prescriptions            | GET    | `/api/v1/prescriptions/{id}/verify`                                          | Read-only pharmacy verification (validity and lines) | Patient self read or scoped clinician; consent/policy; clinician writes only             |
| MedicationDispensing     | GET    | `/api/v1/medication-management/medication-dispensing`                        | List scoped records                                  | Authenticated; module capability + object/workspace scope                                |
| MedicationDispensing     | GET    | `/api/v1/medication-management/medication-dispensing/{id}`                   | Read scoped record                                   | Authenticated; module capability + object/workspace scope                                |
| MedicationDispensing     | POST   | `/api/v1/medication-management/medication-dispensing`                        | Create authorized record/request                     | Authenticated; module capability + object/workspace scope                                |
| MedicationDispensing     | POST   | `/api/v1/medication-management/medication-dispensing/{id}/return`            | Record returned medicine                             | Signed-in clinician of the dispensing workspace; patient consent to read prescriptions   |
| MedicationDispensing     | POST   | `/api/v1/medication-management/medication-dispensing/{id}/mark-in-error`     | Mark a dispense as entered in error                  | Signed-in clinician of the dispensing workspace; patient consent to read prescriptions   |
| MedicationAdministration | GET    | `/api/v1/medication-management/medication-administration`                    | List scoped records                                  | Authenticated; module capability + object/workspace scope                                |
| MedicationAdministration | GET    | `/api/v1/medication-management/medication-administration/{id}`               | Read scoped record                                   | Authenticated; module capability + object/workspace scope                                |
| MedicationAdministration | POST   | `/api/v1/medication-management/medication-administration`                    | Create authorized record/request                     | Authenticated; module capability + object/workspace scope                                |
| MedicationAdministration | POST   | `/api/v1/medication-management/medication-administration/{id}/give`          | Record that a planned dose was given                 | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| MedicationAdministration | POST   | `/api/v1/medication-management/medication-administration/{id}/miss`          | Mark a dose as missed                                | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| MedicationAdministration | POST   | `/api/v1/medication-management/medication-administration/{id}/refuse`        | Record that the patient refused a dose               | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| MedicationAdministration | POST   | `/api/v1/medication-management/medication-administration/{id}/mark-in-error` | Mark a dose as entered in error                      | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| MedicationReconciliation | GET    | `/api/v1/medication-management/medication-reconciliation`                    | List scoped records                                  | Authenticated; module capability + object/workspace scope                                |
| MedicationReconciliation | GET    | `/api/v1/medication-management/medication-reconciliation/{id}`               | Read scoped record                                   | Authenticated; module capability + object/workspace scope                                |
| MedicationReconciliation | POST   | `/api/v1/medication-management/medication-reconciliation`                    | Create authorized record/request                     | Authenticated; module capability + object/workspace scope                                |
| MedicationReconciliation | POST   | `/api/v1/medication-management/medication-reconciliation/{id}/amendments`    | Correct a medicine review                            | Signed-in author with clinical write; patient consent to write medicine reviews          |
| MedicationReconciliation | POST   | `/api/v1/medication-management/medication-reconciliation/{id}/complete`      | Complete a medicine review                           | Signed-in clinician of the workspace; patient consent to write medicine reviews          |
| MedicationSafety         | GET    | `/api/v1/medication-management/medication-safety`                            | List scoped records                                  | Authenticated; module capability + object/workspace scope                                |
| MedicationSafety         | GET    | `/api/v1/medication-management/medication-safety/{id}`                       | Read scoped record                                   | Authenticated; module capability + object/workspace scope                                |
| MedicationSafety         | POST   | `/api/v1/medication-management/medication-safety`                            | Create authorized record/request                     | Authenticated; module capability + object/workspace scope                                |
| MedicationSafety         | POST   | `/api/v1/medication-management/medication-safety/{id}/accept`                | Agree with a safety alert                            | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| MedicationSafety         | POST   | `/api/v1/medication-management/medication-safety/{id}/override`              | Keep the prescription despite an alert               | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| Refills                  | GET    | `/api/v1/medication-management/refills`                                      | List scoped records                                  | Authenticated; module capability + object/workspace scope                                |
| Refills                  | GET    | `/api/v1/medication-management/refills/{id}`                                 | Read scoped record                                   | Authenticated; module capability + object/workspace scope                                |
| Refills                  | POST   | `/api/v1/medication-management/refills`                                      | Create authorized record/request                     | Authenticated; module capability + object/workspace scope                                |
| Refills                  | POST   | `/api/v1/medication-management/refills/{id}/approve`                         | Approve a refill                                     | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| Refills                  | POST   | `/api/v1/medication-management/refills/{id}/decline`                         | Decline a refill                                     | Signed-in clinician of the prescribing workspace; patient consent to write prescriptions |
| Refills                  | POST   | `/api/v1/medication-management/refills/{id}/cancel`                          | Cancel an own refill request                         | Signed-in person who asked for the refill                                                |

### HealthcareOperations — 18 modules, 99 operations

| Module                  | Method | Path                                                                                 | Purpose                           | Access target                                             |
| ----------------------- | ------ | ------------------------------------------------------------------------------------ | --------------------------------- | --------------------------------------------------------- |
| InstitutionalManagement | GET    | `/api/v1/healthcare-operations/institutional-management`                             | List scoped records               | Authenticated; module capability + object/workspace scope |
| InstitutionalManagement | GET    | `/api/v1/healthcare-operations/institutional-management/{id}`                        | Read scoped record                | Authenticated; module capability + object/workspace scope |
| InstitutionalManagement | POST   | `/api/v1/healthcare-operations/institutional-management`                             | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| InstitutionalManagement | PATCH  | `/api/v1/healthcare-operations/institutional-management/{id}`                        | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| DepartmentManagement    | GET    | `/api/v1/platform/organizations/{id}/departments/{departmentId}`                     | Read one department               | Authenticated; module capability + object/workspace scope |
| OutpatientManagement    | GET    | `/api/v1/healthcare-operations/outpatient-management`                                | List scoped records               | Authenticated; module capability + object/workspace scope |
| OutpatientManagement    | GET    | `/api/v1/healthcare-operations/outpatient-management/{id}`                           | Read scoped record                | Authenticated; module capability + object/workspace scope |
| OutpatientManagement    | POST   | `/api/v1/healthcare-operations/outpatient-management`                                | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| OutpatientManagement    | POST   | `/api/v1/healthcare-operations/outpatient-management/{id}/start`                     | Start: outpatient visit           | Authenticated; module capability + object/workspace scope |
| OutpatientManagement    | POST   | `/api/v1/healthcare-operations/outpatient-management/{id}/complete`                  | Complete: outpatient visit        | Authenticated; module capability + object/workspace scope |
| OutpatientManagement    | POST   | `/api/v1/healthcare-operations/outpatient-management/{id}/cancel`                    | Cancel: outpatient visit          | Authenticated; module capability + object/workspace scope |
| InpatientManagement     | GET    | `/api/v1/healthcare-operations/inpatient-management`                                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| InpatientManagement     | GET    | `/api/v1/healthcare-operations/inpatient-management/{id}`                            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| InpatientManagement     | POST   | `/api/v1/healthcare-operations/inpatient-management`                                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| InpatientManagement     | POST   | `/api/v1/healthcare-operations/inpatient-management/{id}/discharge`                  | Discharge: inpatient stay         | Authenticated; module capability + object/workspace scope |
| InpatientManagement     | POST   | `/api/v1/healthcare-operations/inpatient-management/{id}/cancel`                     | Cancel: inpatient stay            | Authenticated; module capability + object/workspace scope |
| AdmissionManagement     | GET    | `/api/v1/healthcare-operations/admission-management`                                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| AdmissionManagement     | GET    | `/api/v1/healthcare-operations/admission-management/{id}`                            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| AdmissionManagement     | POST   | `/api/v1/healthcare-operations/admission-management`                                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| AdmissionManagement     | POST   | `/api/v1/healthcare-operations/admission-management/{id}/approve`                    | Approve: admission request        | Authenticated; module capability + object/workspace scope |
| AdmissionManagement     | POST   | `/api/v1/healthcare-operations/admission-management/{id}/decline`                    | Decline: admission request        | Authenticated; module capability + object/workspace scope |
| AdmissionManagement     | POST   | `/api/v1/healthcare-operations/admission-management/{id}/admit`                      | Admit: admission request          | Authenticated; module capability + object/workspace scope |
| AdmissionManagement     | POST   | `/api/v1/healthcare-operations/admission-management/{id}/cancel`                     | Cancel: admission request         | Authenticated; module capability + object/workspace scope |
| DischargeManagement     | GET    | `/api/v1/healthcare-operations/discharge-management`                                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| DischargeManagement     | GET    | `/api/v1/healthcare-operations/discharge-management/{id}`                            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| DischargeManagement     | POST   | `/api/v1/healthcare-operations/discharge-management`                                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| DischargeManagement     | PATCH  | `/api/v1/healthcare-operations/discharge-management/{id}`                            | Change a discharge summary        | Authenticated; module capability + object/workspace scope |
| DischargeManagement     | POST   | `/api/v1/healthcare-operations/discharge-management/{id}/approve`                    | Approve: discharge summary        | Authenticated; module capability + object/workspace scope |
| TransferManagement      | GET    | `/api/v1/healthcare-operations/transfer-management`                                  | List scoped records               | Authenticated; module capability + object/workspace scope |
| TransferManagement      | GET    | `/api/v1/healthcare-operations/transfer-management/{id}`                             | Read scoped record                | Authenticated; module capability + object/workspace scope |
| TransferManagement      | POST   | `/api/v1/healthcare-operations/transfer-management`                                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| TransferManagement      | POST   | `/api/v1/healthcare-operations/transfer-management/{id}/accept`                      | Accept: patient transfer          | Authenticated; module capability + object/workspace scope |
| TransferManagement      | POST   | `/api/v1/healthcare-operations/transfer-management/{id}/decline`                     | Decline: patient transfer         | Authenticated; module capability + object/workspace scope |
| TransferManagement      | POST   | `/api/v1/healthcare-operations/transfer-management/{id}/complete`                    | Complete: patient transfer        | Authenticated; module capability + object/workspace scope |
| TransferManagement      | POST   | `/api/v1/healthcare-operations/transfer-management/{id}/cancel`                      | Cancel: patient transfer          | Authenticated; module capability + object/workspace scope |
| QueueManagement         | GET    | `/api/v1/healthcare-operations/queue-management`                                     | List scoped records               | Authenticated; module capability + object/workspace scope |
| QueueManagement         | GET    | `/api/v1/healthcare-operations/queue-management/{id}`                                | Read scoped record                | Authenticated; module capability + object/workspace scope |
| QueueManagement         | POST   | `/api/v1/healthcare-operations/queue-management`                                     | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| QueueManagement         | POST   | `/api/v1/healthcare-operations/queue-management/{id}/call`                           | Call: queue ticket                | Authenticated; module capability + object/workspace scope |
| QueueManagement         | POST   | `/api/v1/healthcare-operations/queue-management/{id}/start`                          | Start: queue ticket               | Authenticated; module capability + object/workspace scope |
| QueueManagement         | POST   | `/api/v1/healthcare-operations/queue-management/{id}/complete`                       | Complete: queue ticket            | Authenticated; module capability + object/workspace scope |
| QueueManagement         | POST   | `/api/v1/healthcare-operations/queue-management/{id}/skip`                           | Skip: queue ticket                | Authenticated; module capability + object/workspace scope |
| QueueManagement         | POST   | `/api/v1/healthcare-operations/queue-management/{id}/cancel`                         | Cancel: queue ticket              | Authenticated; module capability + object/workspace scope |
| BedManagement           | GET    | `/api/v1/healthcare-operations/bed-management`                                       | List scoped records               | Authenticated; module capability + object/workspace scope |
| BedManagement           | GET    | `/api/v1/healthcare-operations/bed-management/{id}`                                  | Read scoped record                | Authenticated; module capability + object/workspace scope |
| BedManagement           | POST   | `/api/v1/healthcare-operations/bed-management`                                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| BedManagement           | PATCH  | `/api/v1/healthcare-operations/bed-management/{id}`                                  | Change a bed                      | Authenticated; module capability + object/workspace scope |
| BedManagement           | POST   | `/api/v1/healthcare-operations/bed-management/{id}/assign`                           | Assign: bed                       | Authenticated; module capability + object/workspace scope |
| BedManagement           | POST   | `/api/v1/healthcare-operations/bed-management/{id}/release`                          | Release: bed                      | Authenticated; module capability + object/workspace scope |
| WardManagement          | GET    | `/api/v1/healthcare-operations/ward-management`                                      | List scoped records               | Authenticated; module capability + object/workspace scope |
| WardManagement          | GET    | `/api/v1/healthcare-operations/ward-management/{id}`                                 | Read scoped record                | Authenticated; module capability + object/workspace scope |
| WardManagement          | POST   | `/api/v1/healthcare-operations/ward-management`                                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| WardManagement          | PATCH  | `/api/v1/healthcare-operations/ward-management/{id}`                                 | Change a ward                     | Authenticated; module capability + object/workspace scope |
| NursingManagement       | GET    | `/api/v1/healthcare-operations/nursing-management`                                   | List scoped records               | Authenticated; module capability + object/workspace scope |
| NursingManagement       | GET    | `/api/v1/healthcare-operations/nursing-management/{id}`                              | Read scoped record                | Authenticated; module capability + object/workspace scope |
| NursingManagement       | POST   | `/api/v1/healthcare-operations/nursing-management`                                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| NursingManagement       | POST   | `/api/v1/healthcare-operations/nursing-management/{id}/amendments`                   | Amendments: nursing note          | Authenticated; module capability + object/workspace scope |
| EmergencyManagement     | GET    | `/api/v1/healthcare-operations/emergency-management`                                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| EmergencyManagement     | GET    | `/api/v1/healthcare-operations/emergency-management/{id}`                            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| EmergencyManagement     | POST   | `/api/v1/healthcare-operations/emergency-management`                                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| EmergencyManagement     | POST   | `/api/v1/healthcare-operations/emergency-management/{id}/start`                      | Start: emergency visit            | Authenticated; module capability + object/workspace scope |
| EmergencyManagement     | POST   | `/api/v1/healthcare-operations/emergency-management/{id}/complete`                   | Complete: emergency visit         | Authenticated; module capability + object/workspace scope |
| CriticalCare            | GET    | `/api/v1/healthcare-operations/critical-care`                                        | List scoped records               | Authenticated; module capability + object/workspace scope |
| CriticalCare            | GET    | `/api/v1/healthcare-operations/critical-care/{id}`                                   | Read scoped record                | Authenticated; module capability + object/workspace scope |
| CriticalCare            | POST   | `/api/v1/healthcare-operations/critical-care`                                        | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| CriticalCare            | POST   | `/api/v1/healthcare-operations/critical-care/{id}/end`                               | End: critical care stay           | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | GET    | `/api/v1/healthcare-operations/operating-room-management`                            | List scoped records               | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | GET    | `/api/v1/healthcare-operations/operating-room-management/{id}`                       | Read scoped record                | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | POST   | `/api/v1/healthcare-operations/operating-room-management`                            | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | POST   | `/api/v1/healthcare-operations/operating-room-management/{id}/confirm`               | Confirm: operation booking        | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | POST   | `/api/v1/healthcare-operations/operating-room-management/{id}/start`                 | Start: operation booking          | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | POST   | `/api/v1/healthcare-operations/operating-room-management/{id}/complete`              | Complete: operation booking       | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | POST   | `/api/v1/healthcare-operations/operating-room-management/{id}/cancel`                | Cancel: operation booking         | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | POST   | `/api/v1/healthcare-operations/operating-room-management/rooms`                      | Create rooms                      | Authenticated; module capability + object/workspace scope |
| OperatingRoomManagement | PATCH  | `/api/v1/healthcare-operations/operating-room-management/rooms/{roomId}`             | Change rooms                      | Authenticated; module capability + object/workspace scope |
| BloodServices           | GET    | `/api/v1/healthcare-operations/blood-services`                                       | List scoped records               | Authenticated; module capability + object/workspace scope |
| BloodServices           | GET    | `/api/v1/healthcare-operations/blood-services/{id}`                                  | Read scoped record                | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services`                                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/{id}/match`                            | Match: blood request              | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/{id}/issue`                            | Issue: blood request              | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/{id}/complete`                         | Complete: blood request           | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/{id}/cancel`                           | Cancel: blood request             | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/units`                                 | Create units                      | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/units/{unitId}/release`                | Release: units                    | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/units/{unitId}/discard`                | Discard: units                    | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/crossmatches/{crossmatchId}/transfuse` | Transfuse: crossmatches           | Authenticated; module capability + object/workspace scope |
| BloodServices           | POST   | `/api/v1/healthcare-operations/blood-services/crossmatches/{crossmatchId}/return`    | Return: crossmatches              | Authenticated; module capability + object/workspace scope |
| WorkforceManagement     | GET    | `/api/v1/healthcare-operations/workforce-management`                                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| WorkforceManagement     | GET    | `/api/v1/healthcare-operations/workforce-management/{id}`                            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| WorkforceManagement     | POST   | `/api/v1/healthcare-operations/workforce-management`                                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| WorkforceManagement     | PATCH  | `/api/v1/healthcare-operations/workforce-management/{id}`                            | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| FacilityManagement      | GET    | `/api/v1/healthcare-operations/facility-management`                                  | List scoped records               | Authenticated; module capability + object/workspace scope |
| FacilityManagement      | GET    | `/api/v1/healthcare-operations/facility-management/{id}`                             | Read scoped record                | Authenticated; module capability + object/workspace scope |
| FacilityManagement      | POST   | `/api/v1/healthcare-operations/facility-management`                                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| FacilityManagement      | PATCH  | `/api/v1/healthcare-operations/facility-management/{id}`                             | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| EquipmentManagement     | GET    | `/api/v1/healthcare-operations/equipment-management`                                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| EquipmentManagement     | GET    | `/api/v1/healthcare-operations/equipment-management/{id}`                            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| EquipmentManagement     | POST   | `/api/v1/healthcare-operations/equipment-management`                                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| EquipmentManagement     | PATCH  | `/api/v1/healthcare-operations/equipment-management/{id}`                            | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |

### MedicalResponse — 13 modules, 66 operations

| Module                | Method | Path                                                          | Purpose                           | Access target                                             |
| --------------------- | ------ | ------------------------------------------------------------- | --------------------------------- | --------------------------------------------------------- |
| ResponseRequests      | GET    | `/api/v1/medical-response/response-requests`                  | List scoped records               | Authenticated; module capability + object/workspace scope |
| ResponseRequests      | GET    | `/api/v1/medical-response/response-requests/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope |
| ResponseRequests      | POST   | `/api/v1/medical-response/response-requests`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| ResponseRequests      | POST   | `/api/v1/medical-response/response-requests/{id}/cancel`      | {id}/cancel                       | Authenticated; module capability + object/workspace scope |
| ResponseRequests      | POST   | `/api/v1/medical-response/response-requests/{id}/accept`      | Accept: response request          | Authenticated; module capability + object/workspace scope |
| ResponseRequests      | POST   | `/api/v1/medical-response/response-requests/{id}/decline`     | Decline: response request         | Authenticated; module capability + object/workspace scope |
| Dispatch              | GET    | `/api/v1/medical-response/dispatch`                           | List scoped records               | Authenticated; module capability + object/workspace scope |
| Dispatch              | GET    | `/api/v1/medical-response/dispatch/{id}`                      | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Dispatch              | POST   | `/api/v1/medical-response/dispatch/assignments`               | assignments                       | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | GET    | `/api/v1/medical-response/active-responses`                   | List scoped records               | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | GET    | `/api/v1/medical-response/active-responses/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses`                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses/{id}/dispatch`     | Dispatch: response                | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses/{id}/arrive`       | Arrive: response                  | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses/{id}/transport`    | Transport: response               | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses/{id}/hand-over`    | Hand over: response               | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses/{id}/end`          | End: response                     | Authenticated; module capability + object/workspace scope |
| ActiveResponses       | POST   | `/api/v1/medical-response/active-responses/{id}/cancel`       | Cancel: response                  | Authenticated; module capability + object/workspace scope |
| ResponseAssignments   | GET    | `/api/v1/medical-response/response-assignments`               | List scoped records               | Authenticated; module capability + object/workspace scope |
| ResponseAssignments   | GET    | `/api/v1/medical-response/response-assignments/{id}`          | Read scoped record                | Authenticated; module capability + object/workspace scope |
| ResponseAssignments   | POST   | `/api/v1/medical-response/response-assignments`               | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| ResponseAssignments   | POST   | `/api/v1/medical-response/response-assignments/{id}/accept`   | Accept: response assignment       | Authenticated; module capability + object/workspace scope |
| ResponseAssignments   | POST   | `/api/v1/medical-response/response-assignments/{id}/decline`  | Decline: response assignment      | Authenticated; module capability + object/workspace scope |
| ResponseAssignments   | POST   | `/api/v1/medical-response/response-assignments/{id}/release`  | Release: response assignment      | Authenticated; module capability + object/workspace scope |
| ResponseIncidents     | GET    | `/api/v1/medical-response/response-incidents`                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| ResponseIncidents     | GET    | `/api/v1/medical-response/response-incidents/{id}`            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| ResponseIncidents     | POST   | `/api/v1/medical-response/response-incidents`                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| ResponseIncidents     | POST   | `/api/v1/medical-response/response-incidents/{id}/resolve`    | Resolve: response incident        | Authenticated; module capability + object/workspace scope |
| PrehospitalCare       | GET    | `/api/v1/medical-response/prehospital-care`                   | List scoped records               | Authenticated; module capability + object/workspace scope |
| PrehospitalCare       | GET    | `/api/v1/medical-response/prehospital-care/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope |
| PrehospitalCare       | POST   | `/api/v1/medical-response/prehospital-care`                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| PrehospitalCare       | POST   | `/api/v1/medical-response/prehospital-care/{id}/amendments`   | Amendments: prehospital record    | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | GET    | `/api/v1/medical-response/medical-transfers`                  | List scoped records               | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | GET    | `/api/v1/medical-response/medical-transfers/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | POST   | `/api/v1/medical-response/medical-transfers`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | POST   | `/api/v1/medical-response/medical-transfers/{id}/accept`      | Accept: medical transfer          | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | POST   | `/api/v1/medical-response/medical-transfers/{id}/decline`     | Decline: medical transfer         | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | POST   | `/api/v1/medical-response/medical-transfers/{id}/start`       | Start: medical transfer           | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | POST   | `/api/v1/medical-response/medical-transfers/{id}/complete`    | Complete: medical transfer        | Authenticated; module capability + object/workspace scope |
| MedicalTransfers      | POST   | `/api/v1/medical-response/medical-transfers/{id}/cancel`      | Cancel: medical transfer          | Authenticated; module capability + object/workspace scope |
| MedicalTransportation | GET    | `/api/v1/medical-response/medical-transportation`             | List scoped records               | Authenticated; module capability + object/workspace scope |
| MedicalTransportation | GET    | `/api/v1/medical-response/medical-transportation/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope |
| MedicalTransportation | POST   | `/api/v1/medical-response/medical-transportation`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| MedicalTransportation | POST   | `/api/v1/medical-response/medical-transportation/{id}/start`  | Start: medical transport trip     | Authenticated; module capability + object/workspace scope |
| MedicalTransportation | POST   | `/api/v1/medical-response/medical-transportation/{id}/arrive` | Arrive: medical transport trip    | Authenticated; module capability + object/workspace scope |
| MedicalTransportation | POST   | `/api/v1/medical-response/medical-transportation/{id}/cancel` | Cancel: medical transport trip    | Authenticated; module capability + object/workspace scope |
| MedicalHandovers      | GET    | `/api/v1/medical-response/medical-handovers`                  | List scoped records               | Authenticated; module capability + object/workspace scope |
| MedicalHandovers      | GET    | `/api/v1/medical-response/medical-handovers/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope |
| MedicalHandovers      | POST   | `/api/v1/medical-response/medical-handovers`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| MedicalHandovers      | POST   | `/api/v1/medical-response/medical-handovers/{id}/accept`      | Accept: medical handover          | Authenticated; module capability + object/workspace scope |
| MedicalHandovers      | POST   | `/api/v1/medical-response/medical-handovers/{id}/refuse`      | Refuse: medical handover          | Authenticated; module capability + object/workspace scope |
| Responders            | GET    | `/api/v1/medical-response/responders`                         | List scoped records               | Authenticated; module capability + object/workspace scope |
| Responders            | GET    | `/api/v1/medical-response/responders/{id}`                    | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Responders            | POST   | `/api/v1/medical-response/responders`                         | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Responders            | PATCH  | `/api/v1/medical-response/responders/{id}`                    | Change a responder                | Authenticated; module capability + object/workspace scope |
| FleetManagement       | GET    | `/api/v1/medical-response/fleet-management`                   | List scoped records               | Authenticated; module capability + object/workspace scope |
| FleetManagement       | GET    | `/api/v1/medical-response/fleet-management/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope |
| FleetManagement       | POST   | `/api/v1/medical-response/fleet-management`                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| FleetManagement       | PATCH  | `/api/v1/medical-response/fleet-management/{id}`              | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| Coverage              | GET    | `/api/v1/medical-response/coverage`                           | List scoped records               | Authenticated; module capability + object/workspace scope |
| Coverage              | GET    | `/api/v1/medical-response/coverage/{id}`                      | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Coverage              | POST   | `/api/v1/medical-response/coverage`                           | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Coverage              | PATCH  | `/api/v1/medical-response/coverage/{id}`                      | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| Readiness             | GET    | `/api/v1/medical-response/readiness`                          | List scoped records               | Authenticated; module capability + object/workspace scope |
| Readiness             | GET    | `/api/v1/medical-response/readiness/{id}`                     | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Readiness             | POST   | `/api/v1/medical-response/readiness`                          | Create a readiness check          | Authenticated; module capability + object/workspace scope |

### HealthcareAccess — 12 modules, 65 operations

| Module             | Method | Path                                                           | Purpose                                 | Access target                                             |
| ------------------ | ------ | -------------------------------------------------------------- | --------------------------------------- | --------------------------------------------------------- |
| ServiceCatalog     | GET    | `/api/v1/service-catalog`                                      | List scoped records                     | Authenticated; module capability + object/workspace scope |
| ServiceCatalog     | GET    | `/api/v1/service-catalog/{id}`                                 | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| ServiceCatalog     | POST   | `/api/v1/service-catalog`                                      | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| ServiceCatalog     | PATCH  | `/api/v1/service-catalog/{id}`                                 | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope |
| HealthcarePackages | GET    | `/api/v1/healthcare-packages`                                  | List scoped records                     | Authenticated; module capability + object/workspace scope |
| HealthcarePackages | GET    | `/api/v1/healthcare-packages/{id}`                             | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| HealthcarePackages | POST   | `/api/v1/healthcare-packages`                                  | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| HealthcarePackages | PATCH  | `/api/v1/healthcare-packages/{id}`                             | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope |
| Listings           | GET    | `/api/v1/healthcare-access/listings`                           | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Listings           | GET    | `/api/v1/healthcare-access/listings/{id}`                      | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Listings           | POST   | `/api/v1/healthcare-access/listings`                           | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Listings           | PATCH  | `/api/v1/healthcare-access/listings/{id}`                      | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope |
| Offerings          | GET    | `/api/v1/healthcare-access/offerings`                          | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Offerings          | GET    | `/api/v1/healthcare-access/offerings/{id}`                     | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Offerings          | POST   | `/api/v1/healthcare-access/offerings`                          | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Offerings          | PATCH  | `/api/v1/healthcare-access/offerings/{id}`                     | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope |
| Availability       | GET    | `/api/v1/healthcare-access/availability`                       | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Availability       | GET    | `/api/v1/healthcare-access/availability/{id}`                  | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Availability       | POST   | `/api/v1/healthcare-access/availability`                       | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Availability       | PATCH  | `/api/v1/healthcare-access/availability/{id}`                  | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope |
| Bookings           | GET    | `/api/v1/healthcare-access/bookings`                           | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Bookings           | GET    | `/api/v1/healthcare-access/bookings/{id}`                      | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Bookings           | POST   | `/api/v1/healthcare-access/bookings`                           | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Bookings           | POST   | `/api/v1/healthcare-access/bookings/{id}/confirm`              | Confirm: booking                        | Authenticated; module capability + object/workspace scope |
| Bookings           | POST   | `/api/v1/healthcare-access/bookings/{id}/complete`             | Complete: booking                       | Authenticated; module capability + object/workspace scope |
| Bookings           | POST   | `/api/v1/healthcare-access/bookings/{id}/cancel`               | Cancel: booking                         | Authenticated; module capability + object/workspace scope |
| Bookings           | POST   | `/api/v1/healthcare-access/bookings/{id}/no-show`              | No show: booking                        | Authenticated; module capability + object/workspace scope |
| Reservations       | GET    | `/api/v1/healthcare-access/reservations`                       | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Reservations       | GET    | `/api/v1/healthcare-access/reservations/{id}`                  | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Reservations       | POST   | `/api/v1/healthcare-access/reservations`                       | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Reservations       | POST   | `/api/v1/healthcare-access/reservations/{id}/use`              | Use: reservation                        | Authenticated; module capability + object/workspace scope |
| Reservations       | POST   | `/api/v1/healthcare-access/reservations/{id}/release`          | Release: reservation                    | Authenticated; module capability + object/workspace scope |
| Orders             | GET    | `/api/v1/healthcare-access/orders`                             | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Orders             | GET    | `/api/v1/healthcare-access/orders/{id}`                        | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Orders             | POST   | `/api/v1/healthcare-access/orders`                             | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Orders             | POST   | `/api/v1/healthcare-access/orders/{id}/place`                  | Place: access order                     | Authenticated; module capability + object/workspace scope |
| Orders             | POST   | `/api/v1/healthcare-access/orders/{id}/accept`                 | Accept: access order                    | Authenticated; module capability + object/workspace scope |
| Orders             | POST   | `/api/v1/healthcare-access/orders/{id}/complete`               | Complete: access order                  | Authenticated; module capability + object/workspace scope |
| Orders             | POST   | `/api/v1/healthcare-access/orders/{id}/cancel`                 | Cancel: access order                    | Authenticated; module capability + object/workspace scope |
| Fulfillment        | GET    | `/api/v1/healthcare-access/fulfillment`                        | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Fulfillment        | GET    | `/api/v1/healthcare-access/fulfillment/{id}`                   | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Fulfillment        | POST   | `/api/v1/healthcare-access/fulfillment`                        | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Promotions         | GET    | `/api/v1/healthcare-access/promotions`                         | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Promotions         | GET    | `/api/v1/healthcare-access/promotions/{id}`                    | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Promotions         | POST   | `/api/v1/healthcare-access/promotions`                         | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Promotions         | PATCH  | `/api/v1/healthcare-access/promotions/{id}`                    | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope |
| Reviews            | GET    | `/api/v1/healthcare-access/reviews`                            | List scoped records                     | Authenticated; module capability + object/workspace scope |
| Reviews            | GET    | `/api/v1/healthcare-access/reviews/{id}`                       | Read scoped record                      | Authenticated; module capability + object/workspace scope |
| Reviews            | POST   | `/api/v1/healthcare-access/reviews`                            | Create authorized record/request        | Authenticated; module capability + object/workspace scope |
| Reviews            | POST   | `/api/v1/healthcare-access/reviews/{id}/report`                | {id}/report                             | Authenticated; module capability + object/workspace scope |
| Reviews            | POST   | `/api/v1/healthcare-access/reviews/reports/{reportId}/uphold`  | Uphold: reports                         | Authenticated; module capability + object/workspace scope |
| Reviews            | POST   | `/api/v1/healthcare-access/reviews/reports/{reportId}/dismiss` | Dismiss: reports                        | Authenticated; module capability + object/workspace scope |
| Discovery          | GET    | `/api/v1/discovery`                                            | Read projection                         | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/professionals`                              | professionals                           | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/professionals/{profession}/{slug}`          | professionals/{profession}/{slug}       | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/organizations`                              | organizations                           | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/organizations/{organizationType}/{slug}`    | organizations/{organizationType}/{slug} | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/specialties`                                | specialties                             | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/specialties/{slug}`                         | specialties/{slug}                      | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/services`                                   | services                                | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/services/{slug}`                            | services/{slug}                         | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/tests`                                      | tests                                   | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/tests/{slug}`                               | tests/{slug}                            | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/packages`                                   | packages                                | Public catalogue only                                     |
| Discovery          | GET    | `/api/v1/discovery/packages/{slug}`                            | packages/{slug}                         | Public catalogue only                                     |

### Finance — 20 modules, 91 operations

| Module                  | Method | Path                                                  | Purpose                           | Access target                                             |
| ----------------------- | ------ | ----------------------------------------------------- | --------------------------------- | --------------------------------------------------------- |
| ServicePricing          | GET    | `/api/v1/finance/service-pricing`                     | List scoped records               | Authenticated; module capability + object/workspace scope |
| ServicePricing          | GET    | `/api/v1/finance/service-pricing/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope |
| ServicePricing          | POST   | `/api/v1/finance/service-pricing`                     | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| ServicePricing          | PATCH  | `/api/v1/finance/service-pricing/{id}`                | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| Estimates               | GET    | `/api/v1/finance/estimates`                           | List scoped records               | Authenticated; module capability + object/workspace scope |
| Estimates               | GET    | `/api/v1/finance/estimates/{id}`                      | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Estimates               | POST   | `/api/v1/finance/estimates`                           | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Estimates               | POST   | `/api/v1/finance/estimates/{id}/send`                 | Send: estimate                    | Authenticated; module capability + object/workspace scope |
| Estimates               | POST   | `/api/v1/finance/estimates/{id}/accept`               | Accept: estimate                  | Authenticated; module capability + object/workspace scope |
| Estimates               | POST   | `/api/v1/finance/estimates/{id}/decline`              | Decline: estimate                 | Authenticated; module capability + object/workspace scope |
| Charges                 | GET    | `/api/v1/finance/charges`                             | List scoped records               | Authenticated; module capability + object/workspace scope |
| Charges                 | GET    | `/api/v1/finance/charges/{id}`                        | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Charges                 | POST   | `/api/v1/finance/charges`                             | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Charges                 | POST   | `/api/v1/finance/charges/{id}/void`                   | Void: charge                      | Authenticated; module capability + object/workspace scope |
| Billing                 | GET    | `/api/v1/finance/billing`                             | List scoped records               | Authenticated; module capability + object/workspace scope |
| Billing                 | GET    | `/api/v1/finance/billing/{id}`                        | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Billing                 | POST   | `/api/v1/finance/billing`                             | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Billing                 | POST   | `/api/v1/finance/billing/{id}/close`                  | Close: billing account            | Authenticated; module capability + object/workspace scope |
| Invoicing               | GET    | `/api/v1/finance/invoicing`                           | List scoped records               | Authenticated; module capability + object/workspace scope |
| Invoicing               | GET    | `/api/v1/finance/invoicing/{id}`                      | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Invoicing               | POST   | `/api/v1/finance/invoicing`                           | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Invoicing               | POST   | `/api/v1/finance/invoicing/{id}/issue`                | Issue: invoice                    | Authenticated; module capability + object/workspace scope |
| Invoicing               | POST   | `/api/v1/finance/invoicing/{id}/void`                 | Void: invoice                     | Authenticated; module capability + object/workspace scope |
| Payments                | POST   | `/api/v1/finance/payments/intents`                    | intents                           | Authenticated; module capability + object/workspace scope |
| Payments                | GET    | `/api/v1/finance/payments/{id}`                       | {id}                              | Authenticated; module capability + object/workspace scope |
| Payments                | GET    | `/api/v1/finance/payments`                            | Read projection                   | Authenticated; module capability + object/workspace scope |
| Payments                | POST   | `/api/v1/finance/payments/{id}/cancel`                | Cancel: payment                   | Authenticated; module capability + object/workspace scope |
| Payments                | POST   | `/api/v1/finance/payments/provider-events`            | Create provider events            | Authenticated; module capability + object/workspace scope |
| Refunds                 | GET    | `/api/v1/finance/refunds`                             | List scoped records               | Authenticated; module capability + object/workspace scope |
| Refunds                 | GET    | `/api/v1/finance/refunds/{id}`                        | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Refunds                 | POST   | `/api/v1/finance/refunds`                             | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Refunds                 | POST   | `/api/v1/finance/refunds/{id}/approve`                | {id}/approve                      | Authenticated; module capability + object/workspace scope |
| Refunds                 | POST   | `/api/v1/finance/refunds/{id}/decline`                | Decline: refund                   | Authenticated; module capability + object/workspace scope |
| Refunds                 | POST   | `/api/v1/finance/refunds/{id}/complete`               | Complete: refund                  | Authenticated; module capability + object/workspace scope |
| Insurance               | GET    | `/api/v1/finance/insurance`                           | List scoped records               | Authenticated; module capability + object/workspace scope |
| Insurance               | GET    | `/api/v1/finance/insurance/{id}`                      | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Insurance               | POST   | `/api/v1/finance/insurance`                           | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Insurance               | PATCH  | `/api/v1/finance/insurance/{id}`                      | Change an insurer                 | Authenticated; module capability + object/workspace scope |
| Coverage                | GET    | `/api/v1/finance/coverage`                            | List scoped records               | Authenticated; module capability + object/workspace scope |
| Coverage                | GET    | `/api/v1/finance/coverage/{id}`                       | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Coverage                | POST   | `/api/v1/finance/coverage`                            | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Coverage                | PATCH  | `/api/v1/finance/coverage/{id}`                       | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| Claims                  | GET    | `/api/v1/finance/claims`                              | List scoped records               | Authenticated; module capability + object/workspace scope |
| Claims                  | GET    | `/api/v1/finance/claims/{id}`                         | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Claims                  | POST   | `/api/v1/finance/claims`                              | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Claims                  | POST   | `/api/v1/finance/claims/{id}/submit`                  | {id}/submit                       | Authenticated; module capability + object/workspace scope |
| Claims                  | POST   | `/api/v1/finance/claims/{id}/review`                  | {id}/review                       | Authenticated; module capability + object/workspace scope |
| Reimbursements          | GET    | `/api/v1/finance/reimbursements`                      | List scoped records               | Authenticated; module capability + object/workspace scope |
| Reimbursements          | GET    | `/api/v1/finance/reimbursements/{id}`                 | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Reimbursements          | POST   | `/api/v1/finance/reimbursements`                      | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Reimbursements          | POST   | `/api/v1/finance/reimbursements/{id}/receive`         | Receive: reimbursement            | Authenticated; module capability + object/workspace scope |
| Reimbursements          | POST   | `/api/v1/finance/reimbursements/{id}/cancel`          | Cancel: reimbursement             | Authenticated; module capability + object/workspace scope |
| Receivables             | GET    | `/api/v1/finance/receivables`                         | List scoped records               | Authenticated; module capability + object/workspace scope |
| Receivables             | GET    | `/api/v1/finance/receivables/{id}`                    | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Receivables             | POST   | `/api/v1/finance/receivables`                         | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Payables                | GET    | `/api/v1/finance/payables`                            | List scoped records               | Authenticated; module capability + object/workspace scope |
| Payables                | GET    | `/api/v1/finance/payables/{id}`                       | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Payables                | POST   | `/api/v1/finance/payables`                            | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Payables                | POST   | `/api/v1/finance/payables/{id}/approve`               | Approve: payable                  | Authenticated; module capability + object/workspace scope |
| Payables                | POST   | `/api/v1/finance/payables/{id}/pay`                   | Pay: payable                      | Authenticated; module capability + object/workspace scope |
| Payables                | POST   | `/api/v1/finance/payables/{id}/cancel`                | Cancel: payable                   | Authenticated; module capability + object/workspace scope |
| Compensation            | GET    | `/api/v1/finance/compensation`                        | List scoped records               | Authenticated; module capability + object/workspace scope |
| Compensation            | GET    | `/api/v1/finance/compensation/{id}`                   | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Compensation            | POST   | `/api/v1/finance/compensation`                        | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Compensation            | POST   | `/api/v1/finance/compensation/{id}/approve`           | Approve: compensation entry       | Authenticated; module capability + object/workspace scope |
| Compensation            | POST   | `/api/v1/finance/compensation/{id}/pay`               | Pay: compensation entry           | Authenticated; module capability + object/workspace scope |
| Compensation            | POST   | `/api/v1/finance/compensation/{id}/cancel`            | Cancel: compensation entry        | Authenticated; module capability + object/workspace scope |
| Commissions             | GET    | `/api/v1/finance/commissions`                         | List scoped records               | Authenticated; module capability + object/workspace scope |
| Commissions             | GET    | `/api/v1/finance/commissions/{id}`                    | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Commissions             | POST   | `/api/v1/finance/commissions`                         | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Commissions             | POST   | `/api/v1/finance/commissions/{id}/settle`             | Settle: commission                | Authenticated; module capability + object/workspace scope |
| Commissions             | POST   | `/api/v1/finance/commissions/{id}/reverse`            | Reverse: commission               | Authenticated; module capability + object/workspace scope |
| Settlements             | GET    | `/api/v1/finance/settlements`                         | List scoped records               | Authenticated; module capability + object/workspace scope |
| Settlements             | GET    | `/api/v1/finance/settlements/{id}`                    | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Settlements             | POST   | `/api/v1/finance/settlements`                         | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Settlements             | POST   | `/api/v1/finance/settlements/{id}/receive`            | Receive: settlement               | Authenticated; module capability + object/workspace scope |
| Settlements             | POST   | `/api/v1/finance/settlements/{id}/reconcile`          | Reconcile: settlement             | Authenticated; module capability + object/workspace scope |
| Accounting              | GET    | `/api/v1/finance/accounting`                          | List scoped records               | Authenticated; module capability + object/workspace scope |
| Accounting              | GET    | `/api/v1/finance/accounting/{id}`                     | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Accounting              | POST   | `/api/v1/finance/accounting`                          | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Accounting              | POST   | `/api/v1/finance/accounting/{id}/close`               | Close: ledger account             | Authenticated; module capability + object/workspace scope |
| Ledgers                 | GET    | `/api/v1/finance/ledgers`                             | List scoped records               | Authenticated; module capability + object/workspace scope |
| Ledgers                 | GET    | `/api/v1/finance/ledgers/{id}`                        | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Ledgers                 | POST   | `/api/v1/finance/ledgers`                             | Create a journal entry            | Authenticated; module capability + object/workspace scope |
| Ledgers                 | POST   | `/api/v1/finance/ledgers/{id}/post`                   | Post: journal entry               | Authenticated; module capability + object/workspace scope |
| FinancialReconciliation | GET    | `/api/v1/finance/financial-reconciliation`            | List scoped records               | Authenticated; module capability + object/workspace scope |
| FinancialReconciliation | GET    | `/api/v1/finance/financial-reconciliation/{id}`       | Read scoped record                | Authenticated; module capability + object/workspace scope |
| FinancialReconciliation | POST   | `/api/v1/finance/financial-reconciliation`            | Create a financial reconciliation | Authenticated; module capability + object/workspace scope |
| FinancialReconciliation | POST   | `/api/v1/finance/financial-reconciliation/{id}/close` | Close: financial reconciliation   | Authenticated; module capability + object/workspace scope |
| FinancialReporting      | GET    | `/api/v1/finance/financial-reporting`                 | List scoped records               | Authenticated; module capability + object/workspace scope |
| FinancialReporting      | GET    | `/api/v1/finance/financial-reporting/{id}`            | Read scoped record                | Authenticated; module capability + object/workspace scope |
| FinancialReporting      | POST   | `/api/v1/finance/financial-reporting`                 | Create a financial report         | Authenticated; module capability + object/workspace scope |

### SupplyChain — 13 modules, 73 operations

| Module         | Method | Path                                                      | Purpose                           | Access target                                             |
| -------------- | ------ | --------------------------------------------------------- | --------------------------------- | --------------------------------------------------------- |
| ProductCatalog | GET    | `/api/v1/supply-chain/product-catalog`                    | List scoped records               | Authenticated; module capability + object/workspace scope |
| ProductCatalog | GET    | `/api/v1/supply-chain/product-catalog/{id}`               | Read scoped record                | Authenticated; module capability + object/workspace scope |
| ProductCatalog | POST   | `/api/v1/supply-chain/product-catalog`                    | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| ProductCatalog | PATCH  | `/api/v1/supply-chain/product-catalog/{id}`               | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| Inventory      | GET    | `/api/v1/supply-chain/inventory`                          | List scoped records               | Authenticated; module capability + object/workspace scope |
| Inventory      | GET    | `/api/v1/supply-chain/inventory/{id}`                     | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Inventory      | POST   | `/api/v1/supply-chain/inventory`                          | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Inventory      | GET    | `/api/v1/supply-chain/inventory/counts`                   | List or read counts               | Authenticated; module capability + object/workspace scope |
| Inventory      | POST   | `/api/v1/supply-chain/inventory/counts`                   | Create counts                     | Authenticated; module capability + object/workspace scope |
| Inventory      | POST   | `/api/v1/supply-chain/inventory/counts/{countId}/submit`  | Submit: counts                    | Authenticated; module capability + object/workspace scope |
| Inventory      | POST   | `/api/v1/supply-chain/inventory/counts/{countId}/approve` | Approve: counts                   | Authenticated; module capability + object/workspace scope |
| Inventory      | POST   | `/api/v1/supply-chain/inventory/counts/{countId}/cancel`  | Cancel: counts                    | Authenticated; module capability + object/workspace scope |
| Batches        | GET    | `/api/v1/supply-chain/batches`                            | List scoped records               | Authenticated; module capability + object/workspace scope |
| Batches        | GET    | `/api/v1/supply-chain/batches/{id}`                       | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Batches        | POST   | `/api/v1/supply-chain/batches`                            | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Batches        | POST   | `/api/v1/supply-chain/batches/{id}/quarantine`            | Quarantine: batch                 | Authenticated; module capability + object/workspace scope |
| Batches        | POST   | `/api/v1/supply-chain/batches/{id}/release`               | Release: batch                    | Authenticated; module capability + object/workspace scope |
| Warehouses     | GET    | `/api/v1/supply-chain/warehouses`                         | List scoped records               | Authenticated; module capability + object/workspace scope |
| Warehouses     | GET    | `/api/v1/supply-chain/warehouses/{id}`                    | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Warehouses     | POST   | `/api/v1/supply-chain/warehouses`                         | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Warehouses     | PATCH  | `/api/v1/supply-chain/warehouses/{id}`                    | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| Suppliers      | GET    | `/api/v1/supply-chain/suppliers`                          | List scoped records               | Authenticated; module capability + object/workspace scope |
| Suppliers      | GET    | `/api/v1/supply-chain/suppliers/{id}`                     | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Suppliers      | POST   | `/api/v1/supply-chain/suppliers`                          | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Suppliers      | PATCH  | `/api/v1/supply-chain/suppliers/{id}`                     | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| Suppliers      | POST   | `/api/v1/supply-chain/suppliers/{id}/approve`             | Approve: supplier                 | Authenticated; module capability + object/workspace scope |
| Suppliers      | POST   | `/api/v1/supply-chain/suppliers/{id}/suspend`             | Suspend: supplier                 | Authenticated; module capability + object/workspace scope |
| Procurement    | GET    | `/api/v1/supply-chain/procurement`                        | List scoped records               | Authenticated; module capability + object/workspace scope |
| Procurement    | GET    | `/api/v1/supply-chain/procurement/{id}`                   | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Procurement    | POST   | `/api/v1/supply-chain/procurement`                        | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Procurement    | POST   | `/api/v1/supply-chain/procurement/{id}/complete`          | Complete: procurement case        | Authenticated; module capability + object/workspace scope |
| Procurement    | POST   | `/api/v1/supply-chain/procurement/{id}/cancel`            | Cancel: procurement case          | Authenticated; module capability + object/workspace scope |
| Requisitions   | GET    | `/api/v1/supply-chain/requisitions`                       | List scoped records               | Authenticated; module capability + object/workspace scope |
| Requisitions   | GET    | `/api/v1/supply-chain/requisitions/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Requisitions   | POST   | `/api/v1/supply-chain/requisitions`                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Requisitions   | POST   | `/api/v1/supply-chain/requisitions/{id}/submit`           | Submit: requisition               | Authenticated; module capability + object/workspace scope |
| Requisitions   | POST   | `/api/v1/supply-chain/requisitions/{id}/approve`          | Approve: requisition              | Authenticated; module capability + object/workspace scope |
| Requisitions   | POST   | `/api/v1/supply-chain/requisitions/{id}/decline`          | Decline: requisition              | Authenticated; module capability + object/workspace scope |
| Requisitions   | POST   | `/api/v1/supply-chain/requisitions/{id}/cancel`           | Cancel: requisition               | Authenticated; module capability + object/workspace scope |
| PurchaseOrders | GET    | `/api/v1/supply-chain/purchase-orders`                    | List scoped records               | Authenticated; module capability + object/workspace scope |
| PurchaseOrders | GET    | `/api/v1/supply-chain/purchase-orders/{id}`               | Read scoped record                | Authenticated; module capability + object/workspace scope |
| PurchaseOrders | POST   | `/api/v1/supply-chain/purchase-orders`                    | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| PurchaseOrders | POST   | `/api/v1/supply-chain/purchase-orders/{id}/approve`       | Approve: purchase order           | Authenticated; module capability + object/workspace scope |
| PurchaseOrders | POST   | `/api/v1/supply-chain/purchase-orders/{id}/send`          | Send: purchase order              | Authenticated; module capability + object/workspace scope |
| PurchaseOrders | POST   | `/api/v1/supply-chain/purchase-orders/{id}/cancel`        | Cancel: purchase order            | Authenticated; module capability + object/workspace scope |
| Receiving      | GET    | `/api/v1/supply-chain/receiving`                          | List scoped records               | Authenticated; module capability + object/workspace scope |
| Receiving      | GET    | `/api/v1/supply-chain/receiving/{id}`                     | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Receiving      | POST   | `/api/v1/supply-chain/receiving`                          | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Receiving      | POST   | `/api/v1/supply-chain/receiving/{id}/accept`              | Accept: receipt                   | Authenticated; module capability + object/workspace scope |
| Receiving      | POST   | `/api/v1/supply-chain/receiving/{id}/reject`              | Reject: receipt                   | Authenticated; module capability + object/workspace scope |
| StockTransfers | GET    | `/api/v1/supply-chain/stock-transfers`                    | List scoped records               | Authenticated; module capability + object/workspace scope |
| StockTransfers | GET    | `/api/v1/supply-chain/stock-transfers/{id}`               | Read scoped record                | Authenticated; module capability + object/workspace scope |
| StockTransfers | POST   | `/api/v1/supply-chain/stock-transfers`                    | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| StockTransfers | POST   | `/api/v1/supply-chain/stock-transfers/{id}/send`          | Send: stock transfer              | Authenticated; module capability + object/workspace scope |
| StockTransfers | POST   | `/api/v1/supply-chain/stock-transfers/{id}/receive`       | Receive: stock transfer           | Authenticated; module capability + object/workspace scope |
| StockTransfers | POST   | `/api/v1/supply-chain/stock-transfers/{id}/cancel`        | Cancel: stock transfer            | Authenticated; module capability + object/workspace scope |
| Distribution   | GET    | `/api/v1/supply-chain/distribution`                       | List scoped records               | Authenticated; module capability + object/workspace scope |
| Distribution   | GET    | `/api/v1/supply-chain/distribution/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Distribution   | POST   | `/api/v1/supply-chain/distribution`                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Distribution   | POST   | `/api/v1/supply-chain/distribution/{id}/approve`          | Approve: distribution order       | Authenticated; module capability + object/workspace scope |
| Distribution   | POST   | `/api/v1/supply-chain/distribution/{id}/dispatch`         | Dispatch: distribution order      | Authenticated; module capability + object/workspace scope |
| Distribution   | POST   | `/api/v1/supply-chain/distribution/{id}/deliver`          | Deliver: distribution order       | Authenticated; module capability + object/workspace scope |
| Distribution   | POST   | `/api/v1/supply-chain/distribution/{id}/cancel`           | Cancel: distribution order        | Authenticated; module capability + object/workspace scope |
| Returns        | GET    | `/api/v1/supply-chain/returns`                            | List scoped records               | Authenticated; module capability + object/workspace scope |
| Returns        | GET    | `/api/v1/supply-chain/returns/{id}`                       | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Returns        | POST   | `/api/v1/supply-chain/returns`                            | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Returns        | POST   | `/api/v1/supply-chain/returns/{id}/accept`                | Accept: stock return              | Authenticated; module capability + object/workspace scope |
| Returns        | POST   | `/api/v1/supply-chain/returns/{id}/reject`                | Reject: stock return              | Authenticated; module capability + object/workspace scope |
| Returns        | POST   | `/api/v1/supply-chain/returns/{id}/complete`              | Complete: stock return            | Authenticated; module capability + object/workspace scope |
| Recalls        | GET    | `/api/v1/supply-chain/recalls`                            | List scoped records               | Authenticated; module capability + object/workspace scope |
| Recalls        | GET    | `/api/v1/supply-chain/recalls/{id}`                       | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Recalls        | POST   | `/api/v1/supply-chain/recalls`                            | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Recalls        | POST   | `/api/v1/supply-chain/recalls/{id}/close`                 | Close: product recall             | Authenticated; module capability + object/workspace scope |

### Interoperability — 9 modules, 32 operations

| Module                | Method | Path                                                    | Purpose                                                            | Access target                                                                |
| --------------------- | ------ | ------------------------------------------------------- | ------------------------------------------------------------------ | ---------------------------------------------------------------------------- |
| IntegrationGateway    | GET    | `/api/v1/interoperability/integration-gateway`          | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| IntegrationGateway    | GET    | `/api/v1/interoperability/integration-gateway/{id}`     | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| IntegrationGateway    | POST   | `/api/v1/interoperability/integration-gateway`          | Create authorized record/request                                   | Integration capability; workspace scope; exchange ingress service credential |
| ExternalOrganizations | GET    | `/api/v1/interoperability/external-organizations`       | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| ExternalOrganizations | GET    | `/api/v1/interoperability/external-organizations/{id}`  | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| ExternalOrganizations | POST   | `/api/v1/interoperability/external-organizations`       | Create authorized record/request                                   | Integration capability; workspace scope; exchange ingress service credential |
| ExternalOrganizations | PATCH  | `/api/v1/interoperability/external-organizations/{id}`  | Update allowlisted mutable fields                                  | Integration capability; workspace scope; exchange ingress service credential |
| ExternalSystems       | GET    | `/api/v1/external-systems`                              | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| ExternalSystems       | GET    | `/api/v1/external-systems/{id}`                         | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| ExternalSystems       | POST   | `/api/v1/external-systems`                              | Create authorized record/request                                   | Integration capability; workspace scope; exchange ingress service credential |
| ExternalSystems       | PATCH  | `/api/v1/external-systems/{id}`                         | Update allowlisted mutable fields                                  | Integration capability; workspace scope; exchange ingress service credential |
| ExternalSystems       | POST   | `/api/v1/external-systems/{id}/disable`                 | {id}/disable                                                       | Integration capability; workspace scope; exchange ingress service credential |
| ConnectionManagement  | GET    | `/api/v1/system-connections`                            | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| ConnectionManagement  | GET    | `/api/v1/system-connections/{id}`                       | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| ConnectionManagement  | POST   | `/api/v1/system-connections`                            | Create authorized record/request                                   | Integration capability; workspace scope; exchange ingress service credential |
| ConnectionManagement  | POST   | `/api/v1/system-connections/{id}/activate`              | {id}/activate                                                      | Integration capability; workspace scope; exchange ingress service credential |
| ConnectionManagement  | POST   | `/api/v1/system-connections/{id}/revoke`                | {id}/revoke                                                        | Integration capability; workspace scope; exchange ingress service credential |
| DataExchange          | GET    | `/api/v1/exchanges`                                     | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| DataExchange          | GET    | `/api/v1/exchanges/{id}`                                | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| DataExchange          | POST   | `/api/v1/exchanges/fhir/bundles`                        | fhir/bundles                                                       | Integration capability; workspace scope; exchange ingress service credential |
| DataExchange          | POST   | `/api/v1/exchanges/{id}/retry`                          | {id}/retry                                                         | Integration capability; workspace scope; exchange ingress service credential |
| DataTransformation    | GET    | `/api/v1/transformations/{id}`                          | {id}                                                               | Integration capability; workspace scope; exchange ingress service credential |
| PatientMatching       | GET    | `/api/v1/interoperability/patient-matching`             | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| PatientMatching       | GET    | `/api/v1/interoperability/patient-matching/{id}`        | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| PatientMatching       | POST   | `/api/v1/interoperability/patient-matching/candidates`  | candidates                                                         | Integration capability; workspace scope; exchange ingress service credential |
| PatientMatching       | POST   | `/api/v1/interoperability/patient-matching/{id}/review` | {id}/review                                                        | Integration capability; workspace scope; exchange ingress service credential |
| ExternalIdentifiers   | GET    | `/api/v1/interoperability/external-identifiers`         | List partner id mappings (gap G-11)                                | Integration capability; workspace scope; exchange ingress service credential |
| ExternalIdentifiers   | GET    | `/api/v1/interoperability/external-identifiers/{id}`    | Read one partner id mapping                                        | Integration capability; workspace scope; exchange ingress service credential |
| ExternalIdentifiers   | POST   | `/api/v1/interoperability/external-identifiers`         | Map a partner id (upsert; 409 on conflict)                         | Integration capability; workspace scope; exchange ingress service credential |
| InboundMessages       | GET    | `/api/v1/interoperability/inbound-messages`             | Inbound message store (gap G-19)                                   | Authenticated; workspace managers replay, readers read                       |
| InboundMessages       | GET    | `/api/v1/interoperability/inbound-messages/{id}`        | Read one inbound message (gap G-19)                                | Authenticated; workspace managers replay, readers read                       |
| InboundMessages       | POST   | `/api/v1/interoperability/inbound-messages/{id}/replay` | Replay a failed inbound message from its stored payload (gap G-19) | Authenticated; workspace managers only; 409 when not replayable              |
| ShrConnector          | GET    | `/api/v1/interoperability/shr/status`                   | SHR connector status (gap G-20)                                    | Authenticated                                                                |
| ShrConnector          | GET    | `/api/v1/interoperability/shr/submissions`              | SHR submissions in the caller's workspaces                         | Authenticated; workspace readers read, managers send                         |
| ShrConnector          | GET    | `/api/v1/interoperability/shr/submissions/{id}`         | Read one SHR submission (gap G-20)                                 | Authenticated; workspace scope                                               |
| ShrConnector          | POST   | `/api/v1/interoperability/shr/submissions`              | Send a patient's records to the SHR (503 while disabled)           | Authenticated; workspace managers only; disabled flag answers 503            |
| ShrConnector          | POST   | `/api/v1/interoperability/shr/submissions/{id}/retry`   | Retry a failed SHR submission (gap G-20)                           | Authenticated; workspace managers only; 409 when not failed                  |
| Synchronization       | GET    | `/api/v1/synchronizations`                              | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| Synchronization       | GET    | `/api/v1/synchronizations/{id}`                         | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| Synchronization       | POST   | `/api/v1/synchronizations/{id}/retry`                   | {id}/retry                                                         | Integration capability; workspace scope; exchange ingress service credential |
| Reconciliation        | GET    | `/api/v1/interoperability/reconciliation`               | List scoped records                                                | Integration capability; workspace scope; exchange ingress service credential |
| Reconciliation        | GET    | `/api/v1/interoperability/reconciliation/{id}`          | Read scoped record                                                 | Integration capability; workspace scope; exchange ingress service credential |
| Reconciliation        | POST   | `/api/v1/interoperability/reconciliation/{id}/resolve`  | Resolve: exchange difference                                       | Authenticated; module capability + object/workspace scope                    |

### Intelligence — 9 modules, 35 operations

| Module            | Method | Path                                                   | Purpose                           | Access target                                             |
| ----------------- | ------ | ------------------------------------------------------ | --------------------------------- | --------------------------------------------------------- |
| Conversations     | GET    | `/api/v1/intelligence/conversations`                   | List scoped records               | Authenticated; module capability + object/workspace scope |
| Conversations     | GET    | `/api/v1/intelligence/conversations/{id}`              | Read scoped record                | Authenticated; module capability + object/workspace scope |
| Conversations     | POST   | `/api/v1/intelligence/conversations`                   | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| Conversations     | POST   | `/api/v1/intelligence/conversations/{id}/archive`      | Archive: conversation             | Authenticated; module capability + object/workspace scope |
| Assistance        | POST   | `/api/v1/assistance/explain-report`                    | explain report                    | Patient/clinician; authorized minimal context             |
| Assistance        | POST   | `/api/v1/assistance/summarize-records`                 | summarize records                 | Patient/clinician; authorized minimal context             |
| Assistance        | POST   | `/api/v1/assistance/messages`                          | messages                          | Patient/clinician; authorized minimal context             |
| AssistedTasks     | GET    | `/api/v1/intelligence/assisted-tasks`                  | List scoped records               | Authenticated; module capability + object/workspace scope |
| AssistedTasks     | GET    | `/api/v1/intelligence/assisted-tasks/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope |
| AssistedTasks     | POST   | `/api/v1/intelligence/assisted-tasks`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| AssistedTasks     | POST   | `/api/v1/intelligence/assisted-tasks/{id}/accept`      | Accept: assisted task             | Authenticated; module capability + object/workspace scope |
| AssistedTasks     | POST   | `/api/v1/intelligence/assisted-tasks/{id}/reject`      | Reject: assisted task             | Authenticated; module capability + object/workspace scope |
| AssistedTasks     | POST   | `/api/v1/intelligence/assisted-tasks/{id}/complete`    | Complete: assisted task           | Authenticated; module capability + object/workspace scope |
| AssistedWorkflows | GET    | `/api/v1/intelligence/assisted-workflows`              | List scoped records               | Authenticated; module capability + object/workspace scope |
| AssistedWorkflows | GET    | `/api/v1/intelligence/assisted-workflows/{id}`         | Read scoped record                | Authenticated; module capability + object/workspace scope |
| AssistedWorkflows | POST   | `/api/v1/intelligence/assisted-workflows`              | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| AssistedWorkflows | POST   | `/api/v1/intelligence/assisted-workflows/{id}/approve` | Approve: assisted workflow        | Authenticated; module capability + object/workspace scope |
| AssistedWorkflows | POST   | `/api/v1/intelligence/assisted-workflows/{id}/retire`  | Retire: assisted workflow         | Authenticated; module capability + object/workspace scope |
| KnowledgeAccess   | GET    | `/api/v1/intelligence/knowledge-access`                | List scoped records               | Authenticated; module capability + object/workspace scope |
| KnowledgeAccess   | GET    | `/api/v1/intelligence/knowledge-access/{id}`           | Read scoped record                | Authenticated; module capability + object/workspace scope |
| KnowledgeAccess   | POST   | `/api/v1/intelligence/knowledge-access`                | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| KnowledgeAccess   | POST   | `/api/v1/intelligence/knowledge-access/{id}/approve`   | Approve: knowledge source         | Authenticated; module capability + object/workspace scope |
| KnowledgeAccess   | POST   | `/api/v1/intelligence/knowledge-access/{id}/retire`    | Retire: knowledge source          | Authenticated; module capability + object/workspace scope |
| AISettings        | GET    | `/api/v1/intelligence/ai-settings`                     | List scoped records               | Authenticated; module capability + object/workspace scope |
| AISettings        | GET    | `/api/v1/intelligence/ai-settings/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope |
| AISettings        | POST   | `/api/v1/intelligence/ai-settings`                     | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| AISettings        | PATCH  | `/api/v1/intelligence/ai-settings/{id}`                | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope |
| AIUsage           | GET    | `/api/v1/intelligence/ai-usage`                        | List scoped records               | Authenticated; module capability + object/workspace scope |
| AIUsage           | GET    | `/api/v1/intelligence/ai-usage/{id}`                   | Read scoped record                | Authenticated; module capability + object/workspace scope |
| AIFeedback        | GET    | `/api/v1/intelligence/ai-feedback`                     | List scoped records               | Authenticated; module capability + object/workspace scope |
| AIFeedback        | GET    | `/api/v1/intelligence/ai-feedback/{id}`                | Read scoped record                | Authenticated; module capability + object/workspace scope |
| AIFeedback        | POST   | `/api/v1/intelligence/ai-feedback`                     | Create authorized record/request  | Authenticated; module capability + object/workspace scope |
| AIReview          | GET    | `/api/v1/intelligence/ai-review`                       | List scoped records               | Authenticated; module capability + object/workspace scope |
| AIReview          | GET    | `/api/v1/intelligence/ai-review/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope |
| AIReview          | POST   | `/api/v1/intelligence/ai-review`                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope |

### Privacy — 6 modules, 27 operations

| Module              | Method | Path                                                  | Purpose                                                   | Access target                                                      |
| ------------------- | ------ | ----------------------------------------------------- | --------------------------------------------------------- | ------------------------------------------------------------------ |
| ConsentManagement   | GET    | `/api/v1/consents`                                    | List scoped records                                       | Patient/authorized delegate or scoped participant; explicit policy |
| ConsentManagement   | GET    | `/api/v1/consents/{id}`                               | Read scoped record                                        | Patient/authorized delegate or scoped participant; explicit policy |
| ConsentManagement   | POST   | `/api/v1/consents`                                    | Create authorized record/request                          | Patient/authorized delegate or scoped participant; explicit policy |
| ConsentManagement   | POST   | `/api/v1/consents/{id}/deny`                          | {id}/deny                                                 | Patient/authorized delegate or scoped participant; explicit policy |
| ConsentManagement   | POST   | `/api/v1/consents/{id}/revoke`                        | {id}/revoke                                               | Patient/authorized delegate or scoped participant; explicit policy |
| AccessGrants        | GET    | `/api/v1/privacy/access-grants`                       | List scoped records                                       | Patient/authorized delegate or scoped participant; explicit policy |
| AccessGrants        | GET    | `/api/v1/privacy/access-grants/{id}`                  | Read scoped record                                        | Patient/authorized delegate or scoped participant; explicit policy |
| AccessGrants        | POST   | `/api/v1/privacy/access-grants`                       | Create authorized record/request                          | Patient/authorized delegate or scoped participant; explicit policy |
| AccessGrants        | POST   | `/api/v1/privacy/access-grants/{id}/revoke`           | {id}/revoke                                               | Patient/authorized delegate or scoped participant; explicit policy |
| RecordSharing       | GET    | `/api/v1/record-shares`                               | List scoped records                                       | Patient/authorized delegate or scoped participant; explicit policy |
| RecordSharing       | GET    | `/api/v1/record-shares/{id}`                          | Read scoped record                                        | Patient/authorized delegate or scoped participant; explicit policy |
| RecordSharing       | POST   | `/api/v1/record-shares`                               | Create authorized record/request                          | Patient/authorized delegate or scoped participant; explicit policy |
| RecordSharing       | POST   | `/api/v1/record-shares/{id}/revoke`                   | {id}/revoke                                               | Patient/authorized delegate or scoped participant; explicit policy |
| RecordSharing       | POST   | `/api/v1/record-shares/resolve`                       | resolve                                                   | Patient/authorized delegate or scoped participant; explicit policy |
| PrivacyPreferences  | GET    | `/api/v1/privacy/privacy-preferences`                 | List scoped records                                       | Authenticated; module capability + object/workspace scope          |
| PrivacyPreferences  | GET    | `/api/v1/privacy/privacy-preferences/{id}`            | Read scoped record                                        | Authenticated; module capability + object/workspace scope          |
| PrivacyPreferences  | POST   | `/api/v1/privacy/privacy-preferences`                 | Create authorized record/request                          | Authenticated; module capability + object/workspace scope          |
| PrivacyPreferences  | PATCH  | `/api/v1/privacy/privacy-preferences/{id}`            | Update allowlisted mutable fields                         | Authenticated; module capability + object/workspace scope          |
| DataSubjectRequests | GET    | `/api/v1/privacy/data-subject-requests`               | List scoped records                                       | Authenticated; module capability + object/workspace scope          |
| DataSubjectRequests | GET    | `/api/v1/privacy/data-subject-requests/{id}`          | Read scoped record                                        | Authenticated; module capability + object/workspace scope          |
| DataSubjectRequests | POST   | `/api/v1/privacy/data-subject-requests`               | Create authorized record/request                          | Authenticated; module capability + object/workspace scope          |
| DataSubjectRequests | POST   | `/api/v1/privacy/data-subject-requests/{id}/complete` | Complete: data request                                    | Authenticated; module capability + object/workspace scope          |
| DataSubjectRequests | POST   | `/api/v1/privacy/data-subject-requests/{id}/refuse`   | Refuse: data request                                      | Authenticated; module capability + object/workspace scope          |
| DataRetention       | GET    | `/api/v1/privacy/data-retention`                      | List scoped records                                       | Authenticated; module capability + object/workspace scope          |
| DataRetention       | GET    | `/api/v1/privacy/data-retention/{id}`                 | Read scoped record                                        | Authenticated; module capability + object/workspace scope          |
| DataRetention       | POST   | `/api/v1/privacy/data-retention/{id}/review`          | {id}/review                                               | Authenticated; module capability + object/workspace scope          |
| ProcessingRecords   | GET    | `/api/v1/privacy/processing-records`                  | List records of processing activities (PDPO s.18–19)      | Authenticated; module capability + object/workspace scope          |
| ProcessingRecords   | GET    | `/api/v1/privacy/processing-records/{id}`             | Read one record of processing activity                    | Authenticated; module capability + object/workspace scope          |
| ProcessingRecords   | POST   | `/api/v1/privacy/processing-records`                  | Record a processing activity (retention at least 5 years) | Authenticated; module capability + object/workspace scope          |
| DataRetention       | POST   | `/api/v1/privacy/data-retention`                      | Create a retention rule                                   | Authenticated; module capability + object/workspace scope          |

### Governance — 10 modules, 54 operations

| Module             | Method | Path                                                                | Purpose                                                                | Access target                                             |
| ------------------ | ------ | ------------------------------------------------------------------- | ---------------------------------------------------------------------- | --------------------------------------------------------- |
| Policies           | GET    | `/api/v1/governance/policies`                                       | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| Policies           | GET    | `/api/v1/governance/policies/{id}`                                  | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| Policies           | POST   | `/api/v1/governance/policies`                                       | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| Policies           | PATCH  | `/api/v1/governance/policies/{id}`                                  | Update allowlisted mutable fields                                      | Explicit admin/governance capability; scoped              |
| Policies           | POST   | `/api/v1/governance/policies/{id}/approve`                          | Approve: governance policy                                             | Authenticated; module capability + object/workspace scope |
| Policies           | POST   | `/api/v1/governance/policies/{id}/retire`                           | Retire: governance policy                                              | Authenticated; module capability + object/workspace scope |
| Compliance         | GET    | `/api/v1/governance/compliance`                                     | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| Compliance         | GET    | `/api/v1/governance/compliance/{id}`                                | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| Compliance         | POST   | `/api/v1/governance/compliance`                                     | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| Compliance         | PATCH  | `/api/v1/governance/compliance/{id}`                                | Update allowlisted mutable fields                                      | Explicit admin/governance capability; scoped              |
| Assurance          | GET    | `/api/v1/governance/assurance`                                      | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| Assurance          | GET    | `/api/v1/governance/assurance/{id}`                                 | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| Assurance          | POST   | `/api/v1/governance/assurance`                                      | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| QualityManagement  | GET    | `/api/v1/governance/quality-management`                             | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| QualityManagement  | GET    | `/api/v1/governance/quality-management/{id}`                        | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| QualityManagement  | POST   | `/api/v1/governance/quality-management`                             | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| QualityManagement  | POST   | `/api/v1/governance/quality-management/{id}/review`                 | Review: quality event                                                  | Authenticated; module capability + object/workspace scope |
| QualityManagement  | POST   | `/api/v1/governance/quality-management/{id}/close`                  | Close: quality event                                                   | Authenticated; module capability + object/workspace scope |
| QualityManagement  | POST   | `/api/v1/governance/quality-management/{id}/actions`                | Create actions                                                         | Authenticated; module capability + object/workspace scope |
| QualityManagement  | POST   | `/api/v1/governance/quality-management/actions/{actionId}/complete` | Complete: actions                                                      | Authenticated; module capability + object/workspace scope |
| QualityManagement  | POST   | `/api/v1/governance/quality-management/actions/{actionId}/verify`   | Verify: actions                                                        | Authenticated; module capability + object/workspace scope |
| QualityManagement  | POST   | `/api/v1/governance/quality-management/actions/{actionId}/cancel`   | Cancel: actions                                                        | Authenticated; module capability + object/workspace scope |
| RiskManagement     | GET    | `/api/v1/governance/risk-management`                                | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| RiskManagement     | GET    | `/api/v1/governance/risk-management/{id}`                           | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| RiskManagement     | POST   | `/api/v1/governance/risk-management`                                | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| RiskManagement     | POST   | `/api/v1/governance/risk-management/{id}/accept`                    | Accept: risk                                                           | Authenticated; module capability + object/workspace scope |
| RiskManagement     | POST   | `/api/v1/governance/risk-management/{id}/reduce`                    | Reduce: risk                                                           | Authenticated; module capability + object/workspace scope |
| RiskManagement     | POST   | `/api/v1/governance/risk-management/{id}/close`                     | Close: risk                                                            | Authenticated; module capability + object/workspace scope |
| ClinicalSafety     | GET    | `/api/v1/governance/clinical-safety`                                | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| ClinicalSafety     | GET    | `/api/v1/governance/clinical-safety/{id}`                           | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| ClinicalSafety     | POST   | `/api/v1/governance/clinical-safety`                                | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| ClinicalSafety     | POST   | `/api/v1/governance/clinical-safety/{id}/submit`                    | Submit: clinical safety case                                           | Authenticated; module capability + object/workspace scope |
| ClinicalSafety     | POST   | `/api/v1/governance/clinical-safety/{id}/approve`                   | Approve: clinical safety case                                          | Authenticated; module capability + object/workspace scope |
| ClinicalSafety     | POST   | `/api/v1/governance/clinical-safety/{id}/close`                     | Close: clinical safety case                                            | Authenticated; module capability + object/workspace scope |
| IncidentManagement | GET    | `/api/v1/governance/incident-management`                            | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| IncidentManagement | GET    | `/api/v1/governance/incident-management/{id}`                       | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| IncidentManagement | POST   | `/api/v1/governance/incident-management`                            | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| IncidentManagement | POST   | `/api/v1/governance/incident-management/{id}/contain`               | Contain: incident                                                      | Authenticated; module capability + object/workspace scope |
| IncidentManagement | POST   | `/api/v1/governance/incident-management/{id}/close`                 | Close: incident                                                        | Authenticated; module capability + object/workspace scope |
| IncidentManagement | POST   | `/api/v1/governance/incident-management/{id}/notify-authority`      | PDPO s.20: record that the authority was told about this breach        | Authenticated; module capability + object/workspace scope |
| IncidentManagement | POST   | `/api/v1/governance/incident-management/{id}/notify-people`         | PDPO s.20: record that the people affected were told about this breach | Authenticated; module capability + object/workspace scope |
| AIGovernance       | GET    | `/api/v1/governance/ai-governance`                                  | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| AIGovernance       | GET    | `/api/v1/governance/ai-governance/{id}`                             | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| AIGovernance       | POST   | `/api/v1/governance/ai-governance`                                  | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| Complaints         | GET    | `/api/v1/governance/complaints`                                     | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| Complaints         | GET    | `/api/v1/governance/complaints/{id}`                                | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| Complaints         | POST   | `/api/v1/governance/complaints`                                     | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| Complaints         | POST   | `/api/v1/governance/complaints/{id}/review`                         | Review: complaint                                                      | Authenticated; module capability + object/workspace scope |
| Complaints         | POST   | `/api/v1/governance/complaints/{id}/answer`                         | Answer: complaint                                                      | Authenticated; module capability + object/workspace scope |
| Complaints         | POST   | `/api/v1/governance/complaints/{id}/close`                          | Close: complaint                                                       | Authenticated; module capability + object/workspace scope |
| Disputes           | GET    | `/api/v1/governance/disputes`                                       | List scoped records                                                    | Explicit admin/governance capability; scoped              |
| Disputes           | GET    | `/api/v1/governance/disputes/{id}`                                  | Read scoped record                                                     | Explicit admin/governance capability; scoped              |
| Disputes           | POST   | `/api/v1/governance/disputes`                                       | Create authorized record/request                                       | Explicit admin/governance capability; scoped              |
| Disputes           | POST   | `/api/v1/governance/disputes/{id}/review`                           | Review: dispute                                                        | Authenticated; module capability + object/workspace scope |
| Disputes           | POST   | `/api/v1/governance/disputes/{id}/resolve`                          | Resolve: dispute                                                       | Authenticated; module capability + object/workspace scope |
| Disputes           | POST   | `/api/v1/governance/disputes/{id}/reject`                           | Reject: dispute                                                        | Authenticated; module capability + object/workspace scope |

### Analytics — 6 modules, 14 operations

| Module               | Method | Path                                           | Purpose             | Access target                                             |
| -------------------- | ------ | ---------------------------------------------- | ------------------- | --------------------------------------------------------- |
| BusinessAnalytics    | GET    | `/api/v1/analytics/business-analytics`         | List scoped records | Authenticated; module capability + object/workspace scope |
| BusinessAnalytics    | GET    | `/api/v1/analytics/business-analytics/{id}`    | Read scoped record  | Authenticated; module capability + object/workspace scope |
| ClinicalAnalytics    | GET    | `/api/v1/analytics/clinical-analytics`         | List scoped records | Authenticated; module capability + object/workspace scope |
| ClinicalAnalytics    | GET    | `/api/v1/analytics/clinical-analytics/{id}`    | Read scoped record  | Authenticated; module capability + object/workspace scope |
| OperationalAnalytics | GET    | `/api/v1/analytics/operational-analytics`      | List scoped records | Authenticated; module capability + object/workspace scope |
| OperationalAnalytics | GET    | `/api/v1/analytics/operational-analytics/{id}` | Read scoped record  | Authenticated; module capability + object/workspace scope |
| PopulationHealth     | GET    | `/api/v1/analytics/population-health`          | List scoped records | Authenticated; module capability + object/workspace scope |
| PopulationHealth     | GET    | `/api/v1/analytics/population-health/{id}`     | Read scoped record  | Authenticated; module capability + object/workspace scope |
| Dashboards           | GET    | `/api/v1/dashboards/patient`                   | patient             | Authenticated; module capability + object/workspace scope |
| Dashboards           | GET    | `/api/v1/dashboards/workspace`                 | workspace           | Authenticated; module capability + object/workspace scope |
| Dashboards           | GET    | `/api/v1/dashboards/admin`                     | admin               | Authenticated; module capability + object/workspace scope |
| Reporting            | GET    | `/api/v1/analytics/reporting`                  | List scoped records | Authenticated; module capability + object/workspace scope |
| Reporting            | GET    | `/api/v1/analytics/reporting/{id}`             | Read scoped record  | Authenticated; module capability + object/workspace scope |
| Reporting            | POST   | `/api/v1/analytics/reporting`                  | Create a report     | Authenticated; module capability + object/workspace scope |

### ContentManagement — 7 modules, 38 operations

| Module          | Method | Path                                                         | Purpose                           | Access target                                             |
| --------------- | ------ | ------------------------------------------------------------ | --------------------------------- | --------------------------------------------------------- |
| Pages           | GET    | `/api/v1/content-management/pages`                           | List scoped records               | Explicit admin/governance capability; scoped              |
| Pages           | GET    | `/api/v1/content-management/pages/{id}`                      | Read scoped record                | Explicit admin/governance capability; scoped              |
| Pages           | POST   | `/api/v1/content-management/pages`                           | Create authorized record/request  | Explicit admin/governance capability; scoped              |
| Pages           | PATCH  | `/api/v1/content-management/pages/{id}`                      | Update allowlisted mutable fields | Explicit admin/governance capability; scoped              |
| Pages           | POST   | `/api/v1/content-management/pages/{id}/publish`              | {id}/publish                      | Explicit admin/governance capability; scoped              |
| Pages           | POST   | `/api/v1/content-management/pages/{id}/unpublish`            | Unpublish: page                   | Authenticated; module capability + object/workspace scope |
| Pages           | POST   | `/api/v1/content-management/pages/{id}/archive`              | Archive: page (for good)          | Authenticated; module capability + object/workspace scope |
| Pages           | GET    | `/api/v1/content-management/pages/job-openings`              | List or read job openings         | Authenticated; module capability + object/workspace scope |
| Pages           | GET    | `/api/v1/content-management/pages/job-openings/{id}`         | List or read job openings         | Authenticated; module capability + object/workspace scope |
| Pages           | POST   | `/api/v1/content-management/pages/job-openings`              | Create job openings               | Authenticated; module capability + object/workspace scope |
| Pages           | PATCH  | `/api/v1/content-management/pages/job-openings/{id}`         | Change job openings               | Authenticated; module capability + object/workspace scope |
| Articles        | GET    | `/api/v1/content-management/articles`                        | List scoped records               | Explicit admin/governance capability; scoped              |
| Articles        | GET    | `/api/v1/content-management/articles/{id}`                   | Read scoped record                | Explicit admin/governance capability; scoped              |
| Articles        | POST   | `/api/v1/content-management/articles`                        | Create authorized record/request  | Explicit admin/governance capability; scoped              |
| Articles        | PATCH  | `/api/v1/content-management/articles/{id}`                   | Update allowlisted mutable fields | Explicit admin/governance capability; scoped              |
| Articles        | POST   | `/api/v1/content-management/articles/{id}/publish`           | {id}/publish                      | Explicit admin/governance capability; scoped              |
| Articles        | POST   | `/api/v1/content-management/articles/{id}/unpublish`         | Unpublish: article                | Authenticated; module capability + object/workspace scope |
| Articles        | POST   | `/api/v1/content-management/articles/{id}/archive`           | Archive: article (for good)       | Authenticated; module capability + object/workspace scope |
| Pages           | POST   | `/api/v1/content-management/pages/job-openings/{id}/publish` | Publish: job opening              | Authenticated; module capability + object/workspace scope |
| Pages           | POST   | `/api/v1/content-management/pages/job-openings/{id}/close`   | Close: job opening (for good)     | Authenticated; module capability + object/workspace scope |
| Announcements   | GET    | `/api/v1/content-management/announcements`                   | List scoped records               | Explicit admin/governance capability; scoped              |
| Announcements   | GET    | `/api/v1/content-management/announcements/{id}`              | Read scoped record                | Explicit admin/governance capability; scoped              |
| Announcements   | POST   | `/api/v1/content-management/announcements`                   | Create authorized record/request  | Explicit admin/governance capability; scoped              |
| Announcements   | PATCH  | `/api/v1/content-management/announcements/{id}`              | Update allowlisted mutable fields | Explicit admin/governance capability; scoped              |
| Announcements   | POST   | `/api/v1/content-management/announcements/{id}/publish`      | {id}/publish                      | Explicit admin/governance capability; scoped              |
| Announcements   | POST   | `/api/v1/content-management/announcements/{id}/archive`      | Archive: announcement             | Authenticated; module capability + object/workspace scope |
| Banners         | GET    | `/api/v1/content-management/banners`                         | List scoped records               | Explicit admin/governance capability; scoped              |
| Banners         | GET    | `/api/v1/content-management/banners/{id}`                    | Read scoped record                | Explicit admin/governance capability; scoped              |
| Banners         | POST   | `/api/v1/content-management/banners`                         | Create authorized record/request  | Explicit admin/governance capability; scoped              |
| Banners         | PATCH  | `/api/v1/content-management/banners/{id}`                    | Update allowlisted mutable fields | Explicit admin/governance capability; scoped              |
| FeaturedContent | GET    | `/api/v1/content-management/featured-content`                | List scoped records               | Explicit admin/governance capability; scoped              |
| FeaturedContent | GET    | `/api/v1/content-management/featured-content/{id}`           | Read scoped record                | Explicit admin/governance capability; scoped              |
| FeaturedContent | POST   | `/api/v1/content-management/featured-content`                | Create authorized record/request  | Explicit admin/governance capability; scoped              |
| FeaturedContent | PATCH  | `/api/v1/content-management/featured-content/{id}`           | Update allowlisted mutable fields | Explicit admin/governance capability; scoped              |
| Media           | GET    | `/api/v1/content-management/media`                           | List scoped records               | Explicit admin/governance capability; scoped              |
| Media           | GET    | `/api/v1/content-management/media/{id}`                      | Read scoped record                | Explicit admin/governance capability; scoped              |
| Media           | POST   | `/api/v1/content-management/media`                           | Create authorized record/request  | Explicit admin/governance capability; scoped              |
| Media           | POST   | `/api/v1/content-management/media/{id}/archive`              | Archive: media file               | Authenticated; module capability + object/workspace scope |
| SEO             | GET    | `/api/v1/content-management/seo`                             | List scoped records               | Explicit admin/governance capability; scoped              |
| SEO             | GET    | `/api/v1/content-management/seo/{id}`                        | Read scoped record                | Explicit admin/governance capability; scoped              |
| SEO             | POST   | `/api/v1/content-management/seo`                             | Create authorized record/request  | Explicit admin/governance capability; scoped              |
| SEO             | PATCH  | `/api/v1/content-management/seo/{id}`                        | Update allowlisted mutable fields | Explicit admin/governance capability; scoped              |

### SharedServices — 8 modules, 40 operations

| Module             | Method | Path                                                                  | Purpose                                                      | Access target                                             |
| ------------------ | ------ | --------------------------------------------------------------------- | ------------------------------------------------------------ | --------------------------------------------------------- |
| Communication      | GET    | `/api/v1/shared-services/communication`                               | List scoped records                                          | Authenticated; module capability + object/workspace scope |
| Communication      | GET    | `/api/v1/shared-services/communication/{id}`                          | Read scoped record                                           | Authenticated; module capability + object/workspace scope |
| Communication      | POST   | `/api/v1/shared-services/communication`                               | Create authorized record/request                             | Authenticated; module capability + object/workspace scope |
| Notifications      | GET    | `/api/v1/shared-services/notifications`                               | List scoped records                                          | Authenticated; module capability + object/workspace scope |
| Notifications      | GET    | `/api/v1/shared-services/notifications/{id}`                          | Read scoped record                                           | Authenticated; module capability + object/workspace scope |
| Notifications      | POST   | `/api/v1/shared-services/notifications/{id}/read`                     | {id}/read                                                    | Authenticated; module capability + object/workspace scope |
| Messaging          | GET    | `/api/v1/shared-services/messaging`                                   | List scoped records                                          | Authenticated; module capability + object/workspace scope |
| Messaging          | GET    | `/api/v1/shared-services/messaging/{id}`                              | Read scoped record                                           | Authenticated; module capability + object/workspace scope |
| Messaging          | POST   | `/api/v1/shared-services/messaging`                                   | Read projection                                              | Authenticated; module capability + object/workspace scope |
| Messaging          | GET    | `/api/v1/shared-services/messaging/{id}/messages`                     | List or read messages                                        | Authenticated; module capability + object/workspace scope |
| Messaging          | POST   | `/api/v1/shared-services/messaging/{id}/messages`                     | Create messages                                              | Authenticated; module capability + object/workspace scope |
| Messaging          | POST   | `/api/v1/shared-services/messaging/{id}/close`                        | Close: conversation                                          | Authenticated; module capability + object/workspace scope |
| Messaging          | POST   | `/api/v1/shared-services/messaging/{id}/leave`                        | Leave: conversation                                          | Authenticated; module capability + object/workspace scope |
| DocumentManagement | GET    | `/api/v1/documents`                                                   | List scoped records                                          | Authenticated; module capability + object/workspace scope |
| DocumentManagement | GET    | `/api/v1/documents/{id}`                                              | Read scoped record                                           | Authenticated; module capability + object/workspace scope |
| DocumentManagement | POST   | `/api/v1/documents`                                                   | Create authorized record/request                             | Authenticated; module capability + object/workspace scope |
| DocumentManagement | GET    | `/api/v1/documents/{id}/download`                                     | {id}/download                                                | Authenticated; module capability + object/workspace scope |
| DocumentManagement | POST   | `/api/v1/documents/{id}/archive`                                      | {id}/archive                                                 | Authenticated; module capability + object/workspace scope |
| Search             | GET    | `/api/v1/shared-services/search`                                      | Read projection                                              | Authenticated; module capability + object/workspace scope |
| Workflow           | GET    | `/api/v1/shared-services/workflow`                                    | List scoped records                                          | Authenticated; module capability + object/workspace scope |
| Workflow           | GET    | `/api/v1/shared-services/workflow/{id}`                               | Read scoped record                                           | Authenticated; module capability + object/workspace scope |
| Workflow           | POST   | `/api/v1/shared-services/workflow`                                    | Create authorized record/request                             | Authenticated; module capability + object/workspace scope |
| Workflow           | POST   | `/api/v1/shared-services/workflow/{id}/cancel`                        | Cancel: workflow                                             | Authenticated; module capability + object/workspace scope |
| Workflow           | POST   | `/api/v1/shared-services/workflow/{id}/steps/{stepId}/complete`       | Complete: steps                                              | Authenticated; module capability + object/workspace scope |
| Webhooks           | GET    | `/api/v1/shared-services/webhooks`                                    | List scoped records                                          | Authenticated; module capability + object/workspace scope |
| Webhooks           | GET    | `/api/v1/shared-services/webhooks/{id}`                               | Read scoped record                                           | Authenticated; module capability + object/workspace scope |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks`                                    | Create authorized record/request                             | Authenticated; module capability + object/workspace scope |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks/{id}/rotate-secret`                 | {id}/rotate secret                                           | Authenticated; module capability + object/workspace scope |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks/{id}/disable`                       | {id}/disable                                                 | Authenticated; module capability + object/workspace scope |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks/{id}/enable`                        | Enable: webhook                                              | Authenticated; module capability + object/workspace scope |
| Webhooks           | GET    | `/api/v1/shared-services/webhooks/deliveries`                         | List webhook deliveries with their status (dead-letter view) | Authenticated; module capability + object/workspace scope |
| Webhooks           | GET    | `/api/v1/shared-services/webhooks/deliveries/{id}`                    | Read one webhook delivery                                    | Authenticated; module capability + object/workspace scope |
| Webhooks           | POST   | `/api/v1/shared-services/webhooks/deliveries/{id}/retry`              | Re-queue a failed webhook delivery                           | Authenticated; module capability + object/workspace scope |
| Support            | GET    | `/api/v1/shared-services/support`                                     | List scoped records                                          | Authenticated; module capability + object/workspace scope |
| Support            | GET    | `/api/v1/shared-services/support/{id}`                                | Read scoped record                                           | Authenticated; module capability + object/workspace scope |
| Support            | POST   | `/api/v1/shared-services/support`                                     | Create authorized record/request                             | Authenticated; module capability + object/workspace scope |
| Support            | POST   | `/api/v1/shared-services/support/{id}/escalate`                       | Escalate: support ticket                                     | Authenticated; module capability + object/workspace scope |
| Support            | POST   | `/api/v1/shared-services/support/{id}/resolve`                        | Resolve: support ticket                                      | Authenticated; module capability + object/workspace scope |
| Support            | POST   | `/api/v1/shared-services/support/{id}/close`                          | Close: support ticket                                        | Authenticated; module capability + object/workspace scope |
| Support            | POST   | `/api/v1/shared-services/support/{id}/messages`                       | Create messages                                              | Authenticated; module capability + object/workspace scope |
| Support            | POST   | `/api/v1/shared-services/support/contact-messages`                    | Create contact messages                                      | Public, rate limited                                      |
| Support            | GET    | `/api/v1/shared-services/support/contact-messages`                    | List or read contact messages                                | Authenticated; module capability + object/workspace scope |
| Support            | POST   | `/api/v1/shared-services/support/contact-messages/{messageId}/handle` | Handle: contact messages                                     | Authenticated; module capability + object/workspace scope |

### Replaced operations

These 14 planned operations were never built and did the same job as another one. Do not build them. Their IDs stay reserved and are not counted.

| Operation ID | Planned method/path                                              | Use instead                                                                                                                          |
| ------------ | ---------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| SL-API-017   | `GET /api/v1/platform/participation`                             | `GET /api/v1/identity/participations` (SL-API-727)                                                                                   |
| SL-API-018   | `GET /api/v1/platform/participation/{id}`                        | `GET /api/v1/memberships/{id}` (SL-API-026), `GET /api/v1/patients/{id}` (SL-API-056), `GET /api/v1/professionals/{id}` (SL-API-070) |
| SL-API-019   | `POST /api/v1/platform/participation`                            | `POST /api/v1/onboarding/patient` (SL-API-777), `POST /api/v1/onboarding/professional` (SL-API-778)                                  |
| SL-API-020   | `PATCH /api/v1/platform/participation/{id}`                      | `PATCH /api/v1/patients/{id}` (SL-API-058), `PATCH /api/v1/professionals/{id}` (SL-API-072)                                          |
| SL-API-029   | `GET /api/v1/platform/invitations`                               | `GET /api/v1/memberships/invitations` (SL-API-765)                                                                                   |
| SL-API-031   | `POST /api/v1/platform/invitations`                              | `POST /api/v1/memberships/invitations` (SL-API-766)                                                                                  |
| SL-API-032   | `POST /api/v1/platform/invitations/{id}/accept`                  | `POST /api/v1/memberships/invitations/accept` (SL-API-767)                                                                           |
| SL-API-033   | `POST /api/v1/platform/invitations/{id}/revoke`                  | `POST /api/v1/memberships/invitations/{id}/revoke` (SL-API-768)                                                                      |
| SL-API-050   | `GET /api/v1/platform/security/events`                           | `GET /api/v1/account/security-activity` (SL-API-773)                                                                                 |
| SL-API-051   | `GET /api/v1/platform/security/sessions`                         | `GET /api/v1/auth/sessions` (SL-API-738)                                                                                             |
| SL-API-052   | `POST /api/v1/platform/security/sessions/{id}/revoke`            | `DELETE /api/v1/auth/sessions/{id}` (SL-API-740)                                                                                     |
| SL-API-291   | `GET /api/v1/healthcare-operations/department-management`        | `GET /api/v1/platform/organizations/{id}/departments` (SL-API-759)                                                                   |
| SL-API-293   | `POST /api/v1/healthcare-operations/department-management`       | `POST /api/v1/platform/organizations/{id}/departments` (SL-API-760)                                                                  |
| SL-API-294   | `PATCH /api/v1/healthcare-operations/department-management/{id}` | `PATCH /api/v1/platform/organizations/{id}/departments/{departmentId}` (SL-API-761)                                                  |

## 4. Private FastAPI operations

| Feature                  | Method | Path                                       | Access                                      |
| ------------------------ | ------ | ------------------------------------------ | ------------------------------------------- |
| assistant                | POST   | /v1/assistant/messages                     | Service token + purpose; safety/size limits |
| assistant                | POST   | /v1/assistant/explain-report               | Service token + purpose; safety/size limits |
| agents                   | POST   | /v1/agents/runs                            | Service token + purpose; safety/size limits |
| clinical_intelligence    | POST   | /v1/clinical-intelligence/clinical-summary | Service token + purpose; safety/size limits |
| operational_intelligence | POST   | /v1/operational-intelligence/summarize     | Service token + purpose; safety/size limits |
| population_health        | POST   | /v1/population-health/aggregate-insights   | Service token + purpose; safety/size limits |
| knowledge                | POST   | /v1/knowledge/search                       | Service token + purpose; safety/size limits |
| retrieval                | POST   | /v1/retrieval/search                       | Service token + purpose; safety/size limits |
| embeddings               | POST   | /v1/embeddings/embed                       | Service token + purpose; safety/size limits |
| documents                | POST   | /v1/documents/analyze                      | Service token + purpose; safety/size limits |
| summarization            | POST   | /v1/summarization/summarize                | Service token + purpose; safety/size limits |
| extraction               | POST   | /v1/extraction/extract                     | Service token + purpose; safety/size limits |
| classification           | POST   | /v1/classification/classify                | Service token + purpose; safety/size limits |
| recommendations          | POST   | /v1/recommendations/suggest                | Service token + purpose; safety/size limits |
| workflows                | POST   | /v1/workflows/runs                         | Service token + purpose; safety/size limits |
| executions               | POST   | /v1/executions/status                      | Service token + purpose; safety/size limits |
| safety                   | POST   | /v1/safety/check                           | Service token + purpose; safety/size limits |
| evaluation               | POST   | /v1/evaluation/evaluate                    | Service token + purpose; safety/size limits |

## 5. Supporting routes and external ingress

Framework health, CSRF, callbacks, metadata and operational endpoints are separate from business counts. Existing supporting endpoints must be reconciled against the real source and not silently removed. No dedicated demonstration endpoint belongs in production. External ingress and cross-application integration follow the source-derived rules below.

| Method | Path / interface                                                 | Policy                                                                                                                                                             |
| ------ | ---------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| GET    | Laravel `/api/docs`, `/api/openapi.json`                         | Public. Documents only the public Laravel health routes listed below.                                                                                             |
| GET    | Laravel `/docs`, `/openapi.json`                                 | Local development only. Swagger UI displays the business inventory without executing requests.                                                                   |
| GET    | FastAPI `/docs`, `/openapi.json`                                 | Local development only. Swagger UI displays the schema for the currently registered AI routes.                                                                   |
| GET    | /api/health, /api/health/live, /api/health/ready, /api/v1/health | Public; process and readiness status only                                                                                                                          |
| GET    | /api/health/ai                                                   | Public, 10 requests a minute; reports only whether the AI service answers                                                                                          |
| GET    | /api/v1/auth/csrf                                                | Public; CSRF token for the current browser session                                                                                                                 |
| POST   | /api/v1/exchanges/fhir/bundles                                   | Proposed limited FHIR R4 Patient, Observation, DiagnosticReport, Bundle; authenticated external system, connection scope, patient mapping, provenance, idempotency |
| GET    | /api/v1/exchanges/{id}                                           | Scoped exchange status                                                                                                                                             |
| POST   | /api/v1/exchanges/{id}/retry                                     | Authorized retry, idempotency                                                                                                                                      |
| GET    | /api/v1/transformations/{id}                                     | Scoped mapping outcome; transformation itself internal                                                                                                             |
| POST   | /api/v1/record-shares/resolve                                    | Token in body; validate expiry, revocation, recipient and purpose                                                                                                  |
| POST   | /api/v1/integrations/webhooks/{connectionId}                     | Target inbound adapter; verify signature, replay protection and allowlist                                                                                          |
| POST   | /api/v1/finance/payment-callbacks/{provider}                     | Target payment callback; verify provider signature, replay protection, reconcile against ledger                                                                    |

No claim of full FHIR REST server or conformance. HL7 v2, DICOM and real partner interfaces are deferred until explicit integration contracts. Background workers, scheduler, database and Redis are internal processes, not public HTTP routes. Webhook callbacks require separate approval before exposure.

## 6. Cross-application integration

| Consumer | Route family                                                      | Shared ownership                                    |
| -------- | ----------------------------------------------------------------- | --------------------------------------------------- |
| Web      | Discovery public GET                                              | api-client/endpoints/healthcare-access + contracts  |
| Account  | Auth, identity, verification, memberships                         | auth + platform endpoints                           |
| Portal   | Personal health, connections, consent, clinical reads, assistance | domain endpoints + contracts                        |
| Provider | Workspace, clinical, diagnostic, integration operations           | domain endpoints + workspace policies               |
| Admin    | Verification, catalogues, audit, governance                       | domain endpoints + explicit admin permissions       |
| Laravel  | Private AI and external exchange                                  | server-only gateway; no frontend client credentials |

Feature-level api/ contains query keys/cache invalidation and calls shared endpoints. Shared api-client owns transport and query serialization; contracts owns schemas; auth owns session helpers; permissions owns UI visibility only. Laravel enforces authorization, consent, role and object scope on every request.

## Added 2026-12-20: provider and admin actions (Web plan F8)

| Method     | Path                                                                   | Body and rule                                                                                                                                              |
| ---------- | ---------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- |
| GET        | `/api/v1/schedule-plans/{id}`                                          | One own plan with rules and exceptions                                                                                                                     |
| PATCH      | `/api/v1/schedule-plans/{id}`                                          | version; facilityId, departmentId, slotMinutes, bookingMode, feeMinor; 409 when ended or stale                                                             |
| POST       | `/api/v1/schedule-plans/{id}/pause`                                    | version; active → paused; future open slots blocked                                                                                                        |
| POST       | `/api/v1/schedule-plans/{id}/resume`                                   | version; paused → active; blocked slots reopen unless a closed period covers them                                                                          |
| POST       | `/api/v1/schedule-plans/{id}/end`                                      | version; active or paused → ended; future unbooked slots cancelled, bookings stand                                                                         |
| POST       | `/api/v1/schedule-plans/{id}/rules/{ruleId}/end`                       | from (Dhaka date, today or later); rule kept, ends the day before; future unbooked open slots from it cancelled                                            |
| POST       | `/api/v1/schedule-slots/{id}/block`                                    | version; open → blocked; own future slot only                                                                                                              |
| POST       | `/api/v1/schedule-slots/{id}/open`                                     | version; blocked → open; plan active and no closed period                                                                                                  |
| POST       | `/api/v1/schedule-slots/{id}/cancel`                                   | version; open or blocked → cancelled; 409 while a booking holds it                                                                                         |
| POST       | `/api/v1/healthcare-packages/{id}/archive`                             | version; draft or published → archived, for good                                                                                                           |
| DELETE     | `/api/v1/healthcare-packages/{id}`                                     | version; only a draft never published and not used by listings or prices                                                                                   |
| POST       | `/api/v1/professionals/{id}/suspend`                                   | version, reasonCode; platform `verification.review`; published or draft → suspended                                                                        |
| POST       | `/api/v1/professionals/{id}/restore`                                   | version, reasonCode; suspended → draft, then published while a credential is valid                                                                         |
| PATCH      | `/api/v1/professionals/{id}`                                           | adds bio, qualificationsSummary, practiceSinceYear, publicGender, languages, registrationPublic (not reviewed)                                             |
| PATCH      | `/api/v1/healthcare-organizations/{id}`                                | organizationType optional; adds summary, ambulanceAvailable                                                                                                |
| POST/PATCH | `/api/v1/test-catalog`                                                 | adds loincCode, isImaging, preparation                                                                                                                     |
| POST/PATCH | `/api/v1/service-catalog`                                              | adds iconKey                                                                                                                                               |
| POST       | `/api/v1/schedule-plans/{id}/fees`                                     | version, visitType (follow_up, report_review), amountMinor, followUpValidDays, effectiveFrom (not past); ends the fee in force at that moment              |
| POST       | `/api/v1/test-offerings/{id}/suspend`                                  | version, reasonCode; platform `verification.review`; hides the listing whatever its own status                                                             |
| POST       | `/api/v1/test-offerings/{id}/restore`                                  | version, reasonCode; lifts a platform suspension                                                                                                           |
| POST       | `/api/v1/healthcare-access/offerings/{id}/suspend`                     | As test offerings                                                                                                                                          |
| POST       | `/api/v1/healthcare-access/offerings/{id}/restore`                     | As test offerings                                                                                                                                          |
| POST       | `/api/v1/healthcare-packages/{id}/suspend`                             | As test offerings                                                                                                                                          |
| POST       | `/api/v1/healthcare-packages/{id}/restore`                             | As test offerings                                                                                                                                          |
| GET        | `/api/v1/discovery/professionals`                                      | practices now include followUpFee                                                                                                                          |
| GET        | `/api/v1/schedule-plans/{id}/slots`                                    | workspaceId, from (Dhaka date), days (1–14); coming times with status and version for block, open and cancel                                               |
| GET        | `/api/v1/professionals`                                                | adds `mine` to list only the caller's own profile                                                                                                          |
| GET        | `/api/v1/listing-moderation`                                           | Platform `verification.review`; kind (test_offering, service_offering, package), suspended, search; listings with provider, status, suspension and version |
| GET        | `/api/v1/content-management/articles`, `/pages`, `/pages/job-openings` | add a `publicationStatus` filter                                                                                                                           |

## Added 2026-12-20: remaining served routes (registry reconciliation)

Routes already served by Laravel, registered in `docs/api/registry/business-operations.json` in the same pass.

| Method | Path                                                     | Access                                                    |
| ------ | -------------------------------------------------------- | --------------------------------------------------------- |
| GET    | `/api/v1/auth/csrf`                                      | Public; CSRF token for the current browser session        |
| GET    | `/api/v1/discovery/articles`                             | Public; published content only                            |
| GET    | `/api/v1/discovery/articles/{slug}`                      | Public; published content only                            |
| GET    | `/api/v1/discovery/job-openings`                         | Public; published content only                            |
| GET    | `/api/v1/discovery/job-openings/{slug}`                  | Public; published content only                            |
| GET    | `/api/v1/discovery/pages`                                | Public; published content only                            |
| GET    | `/api/v1/discovery/pages/{slug}`                         | Public; published content only                            |
| GET    | `/api/v1/discovery/slots`                                | Public; published content only                            |
| GET    | `/api/v1/media-assets`                                   | Explicit admin/governance capability; scoped              |
| POST   | `/api/v1/media-assets`                                   | Explicit admin/governance capability; scoped              |
| POST   | `/api/v1/media-assets/uploads`                           | Explicit admin/governance capability; scoped              |
| POST   | `/api/v1/media-assets/{id}/archive`                      | Explicit admin/governance capability; scoped              |
| POST   | `/api/v1/media-assets/{id}/attach`                       | Explicit admin/governance capability; scoped              |
| POST   | `/api/v1/media-assets/{id}/publish`                      | Explicit admin/governance capability; scoped              |
| GET    | `/api/v1/media/{id}`                                     | Public; published content only                            |
| GET    | `/api/v1/my/appointments`                                | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/my/appointments/{id}/cancel`                    | Authenticated; module capability + object/workspace scope |
| GET    | `/api/v1/personal-health/health-monitoring/measurements` | Authenticated; module capability + object/workspace scope |
| GET    | `/api/v1/schedule-plans`                                 | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/schedule-plans`                                 | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/schedule-plans/{id}/exceptions`                 | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/schedule-plans/{id}/generate`                   | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/schedule-plans/{id}/rules`                      | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/shared-services/messaging/{id}/reply`           | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/shared-services/support/{id}/reply`             | Authenticated; module capability + object/workspace scope |
| POST   | `/api/v1/slots/{id}/book`                                | Authenticated; module capability + object/workspace scope |
