# SwasthoLink — Hackathon MVP Route Registry

Revision: 2026-12-14 | Status: proposed route contract + static source inventory; not a runtime route list.

Sources: PROJECT_IDEA.md, MVP_SCOPE.md, swastholink-mvp-complete-structure.zip (current MVP), swastholink-complete-full-and-mvp.zip (historical full scaffold and full-inventory.json). Historical source references retained. Active scope: verified 190 page paths after the approved eleven additions; full scaffold is not an approved replacement.

## 1. Topology and routing rules

| Surface  | Proposed origin                              | Purpose         |
| -------- | -------------------------------------------- | --------------- |
| web      | https://app.swastholink.workers.dev          | Next.js pages   |
| account  | https://app.swastholink.workers.dev/account  | Next.js pages   |
| portal   | https://app.swastholink.workers.dev/portal   | Next.js pages   |
| provider | https://app.swastholink.workers.dev/provider | Next.js pages   |
| admin    | https://app.swastholink.workers.dev/admin    | Next.js pages   |
| API      | https://app.swastholink.workers.dev/api      | Laravel /api/v1 |
| AI       | Private service origin                       | FastAPI /v1     |

Origins are illustrative, not verified DNS. No locale prefix, developer app, or n8n. Next.js route groups are omitted from URLs. `[param]` is App Router notation; `{param}` is API notation. Pages use GET navigation (HEAD handled by framework where supported); form actions call API methods, not POST page URLs. All paths below are relative to their own origin.

## 2. Application route inventory

MVP page paths are verified against the current source inventory. A source file does not prove usable UI or authorization. P0 candidate denotes planned prioritization, not dedicated demo functionality.

### Web — 23 page paths

| Method | URL                                        | Access target | Priority / scope | Source file                                                                     |
| ------ | ------------------------------------------ | ------------- | ---------------- | ------------------------------------------------------------------------------- |
| GET    | `/`                                        | Public        | P0 candidate     | `apps/web/src/app/(marketing)/page.tsx`                                         |
| GET    | `/about`                                   | Public        | P1               | `apps/web/src/app/(marketing)/about/page.tsx`                                   |
| GET    | `/contact`                                 | Public        | P1               | `apps/web/src/app/(marketing)/contact/page.tsx`                                 |
| GET    | `/faq`                                     | Public        | P1               | `apps/web/src/app/(marketing)/faq/page.tsx`                                     |
| GET    | `/how-it-works`                            | Public        | P1               | `apps/web/src/app/(marketing)/how-it-works/page.tsx`                            |
| GET    | `/organizations`                           | Public        | P0 candidate     | `apps/web/src/app/(discovery)/organizations/page.tsx`                           |
| GET    | `/organizations/[organizationType]`        | Public        | P0 candidate     | `apps/web/src/app/(discovery)/organizations/[organizationType]/page.tsx`        |
| GET    | `/organizations/[organizationType]/[slug]` | Public        | P0 candidate     | `apps/web/src/app/(discovery)/organizations/[organizationType]/[slug]/page.tsx` |
| GET    | `/packages`                                | Public        | P0 candidate     | `apps/web/src/app/(discovery)/packages/page.tsx`                                |
| GET    | `/packages/[slug]`                         | Public        | P0 candidate     | `apps/web/src/app/(discovery)/packages/[slug]/page.tsx`                         |
| GET    | `/partners`                                | Public        | P1               | `apps/web/src/app/(marketing)/partners/page.tsx`                                |
| GET    | `/privacy`                                 | Public        | P0 candidate     | `apps/web/src/app/(legal)/privacy/page.tsx`                                     |
| GET    | `/professionals`                           | Public        | P0 candidate     | `apps/web/src/app/(discovery)/professionals/page.tsx`                           |
| GET    | `/professionals/[profession]`              | Public        | P0 candidate     | `apps/web/src/app/(discovery)/professionals/[profession]/page.tsx`              |
| GET    | `/professionals/[profession]/[slug]`       | Public        | P0 candidate     | `apps/web/src/app/(discovery)/professionals/[profession]/[slug]/page.tsx`       |
| GET    | `/search`                                  | Public        | P0 candidate     | `apps/web/src/app/(discovery)/search/page.tsx`                                  |
| GET    | `/services`                                | Public        | P0 candidate     | `apps/web/src/app/(discovery)/services/page.tsx`                                |
| GET    | `/services/[slug]`                         | Public        | P0 candidate     | `apps/web/src/app/(discovery)/services/[slug]/page.tsx`                         |
| GET    | `/specialties`                             | Public        | P0 candidate     | `apps/web/src/app/(discovery)/specialties/page.tsx`                             |
| GET    | `/specialties/[slug]`                      | Public        | P0 candidate     | `apps/web/src/app/(discovery)/specialties/[slug]/page.tsx`                      |
| GET    | `/terms`                                   | Public        | P0 candidate     | `apps/web/src/app/(legal)/terms/page.tsx`                                       |
| GET    | `/tests`                                   | Public        | P0 candidate     | `apps/web/src/app/(discovery)/tests/page.tsx`                                   |
| GET    | `/tests/[slug]`                            | Public        | P0 candidate     | `apps/web/src/app/(discovery)/tests/[slug]/page.tsx`                            |

### Account — 20 page paths

| Method | URL                        | Access target                       | Priority / scope | Source file                                                          |
| ------ | -------------------------- | ----------------------------------- | ---------------- | -------------------------------------------------------------------- |
| GET    | `/`                        | Own identity / session              | P0 candidate     | `apps/account/src/app/page.tsx`                                      |
| GET    | `/forgot-password`         | Guest / challenge or callback token | P0 candidate     | `apps/account/src/app/(auth)/forgot-password/page.tsx`               |
| GET    | `/identity`                | Own identity / session              | P0 candidate     | `apps/account/src/app/(account)/identity/page.tsx`                   |
| GET    | `/login`                   | Guest / challenge or callback token | P0 candidate     | `apps/account/src/app/(auth)/login/page.tsx`                         |
| GET    | `/memberships`             | Own identity / session              | P0 candidate     | `apps/account/src/app/(account)/memberships/page.tsx`                |
| GET    | `/onboarding/account-type` | Own identity / session              | P0 candidate     | `apps/account/src/app/(onboarding)/onboarding/account-type/page.tsx` |
| GET    | `/onboarding/complete`     | Own identity / session              | P0 candidate     | `apps/account/src/app/(onboarding)/onboarding/complete/page.tsx`     |
| GET    | `/onboarding/organization` | Own identity / session              | P0 candidate     | `apps/account/src/app/(onboarding)/onboarding/organization/page.tsx` |
| GET    | `/onboarding/patient`      | Own identity / session              | P0 candidate     | `apps/account/src/app/(onboarding)/onboarding/patient/page.tsx`      |
| GET    | `/onboarding/professional` | Own identity / session              | P0 candidate     | `apps/account/src/app/(onboarding)/onboarding/professional/page.tsx` |
| GET    | `/organizations`           | Own identity / session              | P0 candidate     | `apps/account/src/app/(account)/organizations/page.tsx`              |
| GET    | `/overview`                | Own identity / session              | P0 candidate     | `apps/account/src/app/(account)/overview/page.tsx`                   |
| GET    | `/participation`           | Own identity / session              | P0 candidate     | `apps/account/src/app/(account)/participation/page.tsx`              |
| GET    | `/profile`                 | Own identity / session              | P0 candidate     | `apps/account/src/app/(account)/profile/page.tsx`                    |
| GET    | `/register`                | Guest / challenge or callback token | P0 candidate     | `apps/account/src/app/(auth)/register/page.tsx`                      |
| GET    | `/reset-password`          | Guest / challenge or callback token | P0 candidate     | `apps/account/src/app/(auth)/reset-password/page.tsx`                |
| GET    | `/security/password`       | Own identity / session              | P0 candidate     | `apps/account/src/app/(security)/security/password/page.tsx`         |
| GET    | `/security/sessions`       | Own identity / session              | P0 candidate     | `apps/account/src/app/(security)/security/sessions/page.tsx`         |
| GET    | `/verification`            | Own identity / session              | P0 candidate     | `apps/account/src/app/(account)/verification/page.tsx`               |
| GET    | `/verify-email`            | Guest / challenge or callback token | P0 candidate     | `apps/account/src/app/(auth)/verify-email/page.tsx`                  |

### Portal — 53 page paths

| Method | URL                                      | Access target                                                                | Priority / scope          | Source file                                                                    |
| ------ | ---------------------------------------- | ---------------------------------------------------------------------------- | ------------------------- | ------------------------------------------------------------------------------ |
| GET    | `/`                                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/page.tsx`                                                 |
| GET    | `/appointments/[appointmentId]`          | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/appointments/[appointmentId]/page.tsx`          |
| GET    | `/appointments/book`                     | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/appointments/book/page.tsx`                     |
| GET    | `/appointments/past`                     | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/appointments/past/page.tsx`                     |
| GET    | `/appointments/upcoming`                 | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/appointments/upcoming/page.tsx`                 |
| GET    | `/consultations/[consultationId]`        | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/consultations/[consultationId]/page.tsx`        |
| GET    | `/dashboard`                             | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/dashboard/page.tsx`                             |
| GET    | `/documents`                             | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/documents/page.tsx`                             |
| GET    | `/documents/[documentId]`                | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/documents/[documentId]/page.tsx`                |
| GET    | `/documents/upload`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/documents/upload/page.tsx`                      |
| GET    | `/family/access`                         | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/family/access/page.tsx`                         |
| GET    | `/family/add`                            | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/family/add/page.tsx`                            |
| GET    | `/family/members`                        | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/family/members/page.tsx`                        |
| GET    | `/family/members/[memberId]`             | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/family/members/[memberId]/page.tsx`             |
| GET    | `/health/allergies`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/allergies/page.tsx`                      |
| GET    | `/health/diagnoses`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/diagnoses/page.tsx`                      |
| GET    | `/health/diagnostics`                    | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/diagnostics/page.tsx`                    |
| GET    | `/health/documents`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/documents/page.tsx`                      |
| GET    | `/health/graph`                          | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/graph/page.tsx`                          |
| GET    | `/health/lab-reports`                    | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/lab-reports/page.tsx`                    |
| GET    | `/health/lab-reports/[reportId]`         | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/lab-reports/[reportId]/page.tsx`         |
| GET    | `/health/medical-history`                | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/medical-history/page.tsx`                |
| GET    | `/health/overview`                       | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/overview/page.tsx`                       |
| GET    | `/health/passport`                       | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/passport/page.tsx`                       |
| GET    | `/health/prescriptions`                  | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/health/prescriptions/page.tsx`                  |
| GET    | `/health/prescriptions/[prescriptionId]` | Patient / delegated scope                                                    | P1                        | `apps/portal/src/app/(patient)/health/prescriptions/[prescriptionId]/page.tsx` |
| GET    | `/health/records`                        | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/records/page.tsx`                        |
| GET    | `/health/records/[recordId]`             | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/records/[recordId]/page.tsx`             |
| GET    | `/health/timeline`                       | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/timeline/page.tsx`                       |
| GET    | `/health/vitals`                         | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/health/vitals/page.tsx`                         |
| GET    | `/healthcare/organizations`              | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/healthcare/organizations/page.tsx`              |
| GET    | `/healthcare/packages`                   | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/healthcare/packages/page.tsx`                   |
| GET    | `/healthcare/professionals`              | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/healthcare/professionals/page.tsx`              |
| GET    | `/healthcare/services`                   | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/healthcare/services/page.tsx`                   |
| GET    | `/healthcare/specialties`                | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/healthcare/specialties/page.tsx`                |
| GET    | `/healthcare/tests`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/healthcare/tests/page.tsx`                      |
| GET    | `/intelligence`                          | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/intelligence/page.tsx`                          |
| GET    | `/intelligence/assistant`                | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/intelligence/assistant/page.tsx`                |
| GET    | `/intelligence/report-analysis`          | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/intelligence/report-analysis/page.tsx`          |
| GET    | `/providers/[connectionId]`              | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/providers/[connectionId]/page.tsx`              |
| GET    | `/providers/connect`                     | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/providers/connect/page.tsx`                     |
| GET    | `/providers/connected`                   | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/providers/connected/page.tsx`                   |
| GET    | `/providers/requests`                    | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/providers/requests/page.tsx`                    |
| GET    | `/settings/access`                       | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/settings/access/page.tsx`                       |
| GET    | `/settings/consent`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/settings/consent/page.tsx`                      |
| GET    | `/settings/privacy`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/settings/privacy/page.tsx`                      |
| GET    | `/settings/profile`                      | Patient / delegated scope                                                    | P0 candidate              | `apps/portal/src/app/(patient)/settings/profile/page.tsx`                      |
| GET    | `/share/[token]`                         | Share token + policy; no shared caching                                      | P0 candidate              | `apps/portal/src/app/(sharing)/share/[token]/page.tsx`                         |
| GET    | `/health`                                | Patient / delegated scope (consultation list: verified patient session only) | R01–R10 approved addition | `apps/portal/src/app/(patient)/health/page.tsx`                                |
| GET    | `/appointments`                          | Patient / delegated scope (consultation list: verified patient session only) | R01–R10 approved addition | `apps/portal/src/app/(patient)/appointments/page.tsx`                          |
| GET    | `/providers`                             | Patient / delegated scope (consultation list: verified patient session only) | R01–R10 approved addition | `apps/portal/src/app/(patient)/providers/page.tsx`                             |
| GET    | `/healthcare`                            | Patient / delegated scope (consultation list: verified patient session only) | R01–R10 approved addition | `apps/portal/src/app/(patient)/healthcare/page.tsx`                            |
| GET    | `/consultations`                         | Patient / delegated scope (consultation list: verified patient session only) | R01–R10 approved addition | `apps/portal/src/app/(patient)/consultations/page.tsx`                         |

### Provider — 59 page paths

| Method | URL                                                        | Access target                     | Priority / scope          | Source file                                                                                         |
| ------ | ---------------------------------------------------------- | --------------------------------- | ------------------------- | --------------------------------------------------------------------------------------------------- |
| GET    | `/`                                                        | Identity / workspace entry        | P0 candidate              | `apps/provider/src/app/page.tsx`                                                                    |
| GET    | `/join`                                                    | Identity / workspace entry        | P0 candidate              | `apps/provider/src/app/(onboarding)/join/page.tsx`                                                  |
| GET    | `/onboarding/organization`                                 | Identity / workspace entry        | P0 candidate              | `apps/provider/src/app/(onboarding)/onboarding/organization/page.tsx`                               |
| GET    | `/onboarding/professional`                                 | Identity / workspace entry        | P0 candidate              | `apps/provider/src/app/(onboarding)/onboarding/professional/page.tsx`                               |
| GET    | `/w/[workspaceId]`                                         | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/page.tsx`                                         |
| GET    | `/w/[workspaceId]/analytics`                               | Workspace membership + capability | P2                        | `apps/provider/src/app/(provider)/w/[workspaceId]/analytics/page.tsx`                               |
| GET    | `/w/[workspaceId]/appointments/[appointmentId]`            | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/[appointmentId]/page.tsx`            |
| GET    | `/w/[workspaceId]/appointments/availability`               | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/availability/page.tsx`               |
| GET    | `/w/[workspaceId]/appointments/calendar`                   | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/calendar/page.tsx`                   |
| GET    | `/w/[workspaceId]/appointments/requests`                   | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/requests/page.tsx`                   |
| GET    | `/w/[workspaceId]/appointments/upcoming`                   | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/upcoming/page.tsx`                   |
| GET    | `/w/[workspaceId]/clinical/allergies`                      | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/allergies/page.tsx`                      |
| GET    | `/w/[workspaceId]/clinical/diagnoses`                      | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/diagnoses/page.tsx`                      |
| GET    | `/w/[workspaceId]/clinical/encounters`                     | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/page.tsx`                     |
| GET    | `/w/[workspaceId]/clinical/encounters/[encounterId]`       | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/[encounterId]/page.tsx`       |
| GET    | `/w/[workspaceId]/clinical/notes`                          | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/notes/page.tsx`                          |
| GET    | `/w/[workspaceId]/clinical/observations`                   | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/observations/page.tsx`                   |
| GET    | `/w/[workspaceId]/dashboard`                               | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/dashboard/page.tsx`                               |
| GET    | `/w/[workspaceId]/diagnostics/orders`                      | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/page.tsx`                      |
| GET    | `/w/[workspaceId]/diagnostics/orders/[orderId]`            | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/[orderId]/page.tsx`            |
| GET    | `/w/[workspaceId]/diagnostics/reports`                     | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/reports/page.tsx`                     |
| GET    | `/w/[workspaceId]/diagnostics/results`                     | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/page.tsx`                     |
| GET    | `/w/[workspaceId]/diagnostics/results/[resultId]`          | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/[resultId]/page.tsx`          |
| GET    | `/w/[workspaceId]/documents`                               | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/documents/page.tsx`                               |
| GET    | `/w/[workspaceId]/integrations`                            | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/page.tsx`                            |
| GET    | `/w/[workspaceId]/integrations/connections`                | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/page.tsx`                |
| GET    | `/w/[workspaceId]/integrations/connections/[connectionId]` | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/[connectionId]/page.tsx` |
| GET    | `/w/[workspaceId]/integrations/exchanges`                  | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/page.tsx`                  |
| GET    | `/w/[workspaceId]/integrations/exchanges/[exchangeId]`     | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/[exchangeId]/page.tsx`     |
| GET    | `/w/[workspaceId]/integrations/synchronization`            | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/synchronization/page.tsx`            |
| GET    | `/w/[workspaceId]/integrations/systems`                    | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/systems/page.tsx`                    |
| GET    | `/w/[workspaceId]/intelligence`                            | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/page.tsx`                            |
| GET    | `/w/[workspaceId]/intelligence/clinical-summary`           | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/clinical-summary/page.tsx`           |
| GET    | `/w/[workspaceId]/patients/[patientId]/access`             | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/access/page.tsx`             |
| GET    | `/w/[workspaceId]/patients/[patientId]/diagnostics`        | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/diagnostics/page.tsx`        |
| GET    | `/w/[workspaceId]/patients/[patientId]/encounters`         | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/encounters/page.tsx`         |
| GET    | `/w/[workspaceId]/patients/[patientId]/health-profile`     | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/health-profile/page.tsx`     |
| GET    | `/w/[workspaceId]/patients/[patientId]/prescriptions`      | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/prescriptions/page.tsx`      |
| GET    | `/w/[workspaceId]/patients/[patientId]/profile`            | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/profile/page.tsx`            |
| GET    | `/w/[workspaceId]/patients/[patientId]/timeline`           | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/timeline/page.tsx`           |
| GET    | `/w/[workspaceId]/patients/connect`                        | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/connect/page.tsx`                        |
| GET    | `/w/[workspaceId]/patients/directory`                      | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/directory/page.tsx`                      |
| GET    | `/w/[workspaceId]/patients/registration`                   | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/registration/page.tsx`                   |
| GET    | `/w/[workspaceId]/patients/requests`                       | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/requests/page.tsx`                       |
| GET    | `/w/[workspaceId]/patients/search`                         | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/search/page.tsx`                         |
| GET    | `/w/[workspaceId]/practice/credentials`                    | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/credentials/page.tsx`                    |
| GET    | `/w/[workspaceId]/practice/profile`                        | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/profile/page.tsx`                        |
| GET    | `/w/[workspaceId]/practice/schedule`                       | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/practice/schedule/page.tsx`                       |
| GET    | `/w/[workspaceId]/prescriptions`                           | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/page.tsx`                           |
| GET    | `/w/[workspaceId]/prescriptions/[prescriptionId]`          | Workspace membership + capability | P1                        | `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/[prescriptionId]/page.tsx`          |
| GET    | `/w/[workspaceId]/settings`                                | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/settings/page.tsx`                                |
| GET    | `/w/[workspaceId]/workspace/locations`                     | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/page.tsx`                     |
| GET    | `/w/[workspaceId]/workspace/members`                       | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/page.tsx`                       |
| GET    | `/w/[workspaceId]/workspace/profile`                       | Workspace membership + capability | P0 candidate              | `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/profile/page.tsx`                       |
| GET    | `/workspaces`                                              | Identity / workspace entry        | P0 candidate              | `apps/provider/src/app/(provider)/workspaces/page.tsx`                                              |
| GET    | `/w/[workspaceId]/patients`                                | Workspace membership + capability | R01–R10 approved addition | `apps/provider/src/app/(provider)/w/[workspaceId]/patients/page.tsx`                                |
| GET    | `/w/[workspaceId]/appointments`                            | Workspace membership + capability | R01–R10 approved addition | `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/page.tsx`                            |
| GET    | `/w/[workspaceId]/clinical`                                | Workspace membership + capability | R01–R10 approved addition | `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/page.tsx`                                |
| GET    | `/w/[workspaceId]/diagnostics`                             | Workspace membership + capability | R01–R10 approved addition | `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/page.tsx`                             |

### Admin — 35 page paths

| Method | URL                               | Access target                | Priority / scope          | Source file                                                            |
| ------ | --------------------------------- | ---------------------------- | ------------------------- | ---------------------------------------------------------------------- |
| GET    | `/`                               | Explicit platform capability | P0 candidate              | `apps/admin/src/app/page.tsx`                                          |
| GET    | `/analytics`                      | Explicit platform capability | P2                        | `apps/admin/src/app/(console)/analytics/page.tsx`                      |
| GET    | `/dashboard`                      | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/dashboard/page.tsx`                      |
| GET    | `/governance/organization-types`  | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/governance/organization-types/page.tsx`  |
| GET    | `/governance/packages`            | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/governance/packages/page.tsx`            |
| GET    | `/governance/professions`         | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/governance/professions/page.tsx`         |
| GET    | `/governance/services`            | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/governance/services/page.tsx`            |
| GET    | `/governance/specialties`         | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/governance/specialties/page.tsx`         |
| GET    | `/governance/tests`               | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/governance/tests/page.tsx`               |
| GET    | `/integrations`                   | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/page.tsx`                   |
| GET    | `/integrations/connections`       | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/connections/page.tsx`       |
| GET    | `/integrations/fhir`              | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/fhir/page.tsx`              |
| GET    | `/integrations/monitoring`        | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/monitoring/page.tsx`        |
| GET    | `/integrations/organizations`     | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/organizations/page.tsx`     |
| GET    | `/integrations/synchronization`   | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/synchronization/page.tsx`   |
| GET    | `/integrations/systems`           | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/systems/page.tsx`           |
| GET    | `/integrations/transactions`      | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/integrations/transactions/page.tsx`      |
| GET    | `/operations/appointments`        | Explicit platform capability | P1                        | `apps/admin/src/app/(console)/operations/appointments/page.tsx`        |
| GET    | `/operations/diagnostics`         | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/operations/diagnostics/page.tsx`         |
| GET    | `/organizations/[organizationId]` | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/organizations/[organizationId]/page.tsx` |
| GET    | `/organizations/pending`          | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/organizations/pending/page.tsx`          |
| GET    | `/organizations/verification`     | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/organizations/verification/page.tsx`     |
| GET    | `/organizations/verified`         | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/organizations/verified/page.tsx`         |
| GET    | `/professionals/[professionalId]` | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/professionals/[professionalId]/page.tsx` |
| GET    | `/professionals/pending`          | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/professionals/pending/page.tsx`          |
| GET    | `/professionals/verification`     | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/professionals/verification/page.tsx`     |
| GET    | `/professionals/verified`         | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/professionals/verified/page.tsx`         |
| GET    | `/security/audit-logs`            | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/security/audit-logs/page.tsx`            |
| GET    | `/security/permissions`           | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/security/permissions/page.tsx`           |
| GET    | `/security/roles`                 | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/security/roles/page.tsx`                 |
| GET    | `/settings`                       | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/settings/page.tsx`                       |
| GET    | `/users`                          | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/users/page.tsx`                          |
| GET    | `/users/[userId]`                 | Explicit platform capability | P0 candidate              | `apps/admin/src/app/(console)/users/[userId]/page.tsx`                 |
| GET    | `/professionals`                  | Admin governance access      | R01–R10 approved addition | `apps/admin/src/app/(console)/professionals/page.tsx`                  |
| GET    | `/organizations`                  | Admin governance access      | R01–R10 approved addition | `apps/admin/src/app/(console)/organizations/page.tsx`                  |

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

Recommended additional handlers only if required: Account `GET /callback` (one-time state-bound identity callback); Web `GET /robots.txt`, `GET /sitemap.xml` (public URLs only). Next.js BFF route handlers are optional, not a duplicate Laravel API. No public proxy to AI. Private pages must not be indexed.

## 3. Source-declared Laravel and AI routes (current MVP)

| Surface | Method | Path                  | Status / access                                     |
| ------- | ------ | --------------------- | --------------------------------------------------- |
| Laravel | GET    | /                     | JSON service status; source-declared                |
| Laravel | GET    | /up                   | Framework health; source-declared                   |
| Laravel | GET    | /ready                | Readiness; source-declared                          |
| Laravel | GET    | /api/health           | Health; source-declared                             |
| Laravel | GET    | /api/health/live      | Liveness; source-declared                           |
| Laravel | GET    | /api/health/ready     | Readiness; source-declared                          |
| Laravel | GET    | /api/v1/health        | Health; source-declared                             |
| Laravel | GET    | /api/health/ai        | Distinct probe bearer token; throttle 10/min        |
| AI      | GET    | /v1/health            | Source-declared; protected service                  |
| AI      | GET    | /health/live          | Source-declared; operational probe                  |
| AI      | GET    | /health/ready         | Source-declared; operational probe                  |
| AI      | GET    | /docs                 | Local only                                          |
| AI      | GET    | /openapi.json         | Local only                                          |
| AI      | GET    | /docs/oauth2-redirect | Framework-generated if docs enabled; runtime verify |

Platform browser-session routes are implemented in part; remaining business route files are intentionally disabled pending implementation. See API_INVENTORY.md at repository root for static reconciliation. `routes/console.php` declares Artisan `inspire` (CLI, not HTTP). Full scaffold itself declares Laravel GET /api/v1/health and FastAPI GET /health only in its main API/main.py files; verify runtime registration separately. HEAD/OPTIONS framework behavior is not counted as independent business operations.

## 4. Proposed Laravel business API — methods and paths

All 190 operations in this section are the original business contract baseline. Some have source implementations; consult the root API_INVENTORY.md for direct matches, supporting operations and unimplemented contracts. Static declarations are not runtime evidence. Module route ownership is `services/api/routes/modules/<domain-kebab>.php`; implementation belongs to `app/Modules/<Domain>/<Module>`. IDs must be validated and scoped; `{id}` means the module-owned identifier. Each row is a distinct method/path. Reads do not mutate state. No unrestricted delete or arbitrary status updates.

### Platform — 8 modules, 30 operations

| Module         | Method | Path                                                          | Purpose                               | Access target                                             | Scope |
| -------------- | ------ | ------------------------------------------------------------- | ------------------------------------- | --------------------------------------------------------- | ----- |
| Identity       | GET    | `/api/v1/identity/me`                                         | me                                    | Own identity/session; scoped                              | MVP   |
| Identity       | PATCH  | `/api/v1/identity/me`                                         | me                                    | Own identity/session; scoped                              | MVP   |
| Authentication | POST   | `/api/v1/auth/register`                                       | register                              | Guest / own session; per operation                        | MVP   |
| Authentication | POST   | `/api/v1/auth/login`                                          | login                                 | Guest / own session; per operation                        | MVP   |
| Authentication | GET    | `/api/v1/auth/session`                                        | session                               | Guest / own session; per operation                        | MVP   |
| Authentication | POST   | `/api/v1/auth/logout`                                         | logout                                | Guest / own session; per operation                        | MVP   |
| Authentication | POST   | `/api/v1/auth/password/forgot`                                | password/forgot                       | Guest / own session; per operation                        | MVP   |
| Authentication | POST   | `/api/v1/auth/password/reset`                                 | password/reset                        | Guest / own session; per operation                        | MVP   |
| Authentication | POST   | `/api/v1/auth/email/verify`                                   | email/verify                          | Guest / own session; per operation                        | MVP   |
| Authentication | POST   | `/api/v1/auth/email/resend`                                   | email/resend                          | Guest / own session; per operation                        | MVP   |
| Authorization  | GET    | `/api/v1/authorization/capabilities`                          | capabilities                          | Own identity/session; scoped                              | MVP   |
| Authorization  | GET    | `/api/v1/authorization/workspaces/{workspaceId}/capabilities` | workspaces/{workspaceId}/capabilities | Own identity/session; scoped                              | MVP   |
| Organizations  | GET    | `/api/v1/platform/organizations`                              | List scoped records                   | Authenticated; module capability + object/workspace scope | MVP   |
| Organizations  | GET    | `/api/v1/platform/organizations/{id}`                         | Read scoped record                    | Authenticated; module capability + object/workspace scope | MVP   |
| Organizations  | POST   | `/api/v1/platform/organizations`                              | Create authorized record/request      | Authenticated; module capability + object/workspace scope | MVP   |
| Organizations  | PATCH  | `/api/v1/platform/organizations/{id}`                         | Update allowlisted mutable fields     | Authenticated; module capability + object/workspace scope | MVP   |
| Memberships    | GET    | `/api/v1/memberships`                                         | List scoped records                   | Authenticated; module capability + object/workspace scope | MVP   |
| Memberships    | GET    | `/api/v1/memberships/{id}`                                    | Read scoped record                    | Authenticated; module capability + object/workspace scope | MVP   |
| Memberships    | POST   | `/api/v1/memberships`                                         | Create authorized record/request      | Authenticated; module capability + object/workspace scope | MVP   |
| Memberships    | POST   | `/api/v1/memberships/{id}/revoke`                             | {id}/revoke                           | Authenticated; module capability + object/workspace scope | MVP   |
| Workspaces     | GET    | `/api/v1/workspaces`                                          | List scoped records                   | Authenticated; module capability + object/workspace scope | MVP   |
| Workspaces     | GET    | `/api/v1/workspaces/{id}`                                     | Read scoped record                    | Authenticated; module capability + object/workspace scope | MVP   |
| Workspaces     | PATCH  | `/api/v1/workspaces/{id}`                                     | {id}                                  | Authenticated; module capability + object/workspace scope | MVP   |
| Verification   | GET    | `/api/v1/verification-requests`                               | List scoped records                   | Explicit admin/governance capability; scoped              | MVP   |
| Verification   | GET    | `/api/v1/verification-requests/{id}`                          | Read scoped record                    | Explicit admin/governance capability; scoped              | MVP   |
| Verification   | POST   | `/api/v1/verification-requests`                               | Create authorized record/request      | Explicit admin/governance capability; scoped              | MVP   |
| Verification   | POST   | `/api/v1/verification-requests/{id}/approve`                  | {id}/approve                          | Explicit admin/governance capability; scoped              | MVP   |
| Verification   | POST   | `/api/v1/verification-requests/{id}/reject`                   | {id}/reject                           | Explicit admin/governance capability; scoped              | MVP   |
| Audit          | GET    | `/api/v1/audit-events`                                        | List scoped records                   | Explicit admin/governance capability; scoped              | MVP   |
| Audit          | GET    | `/api/v1/audit-events/{id}`                                   | Read scoped record                    | Explicit admin/governance capability; scoped              | MVP   |

### HealthcareNetwork — 8 modules, 34 operations

| Module                  | Method | Path                                           | Purpose                           | Access target                                                      | Scope |
| ----------------------- | ------ | ---------------------------------------------- | --------------------------------- | ------------------------------------------------------------------ | ----- |
| Patients                | GET    | `/api/v1/patients`                             | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP   |
| Patients                | GET    | `/api/v1/patients/{id}`                        | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP   |
| Patients                | POST   | `/api/v1/patients`                             | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP   |
| Patients                | PATCH  | `/api/v1/patients/{id}`                        | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP   |
| PatientRelationships    | GET    | `/api/v1/patient-relationships`                | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientRelationships    | GET    | `/api/v1/patient-relationships/{id}`           | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientRelationships    | POST   | `/api/v1/patient-relationships`                | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientRelationships    | POST   | `/api/v1/patient-relationships/{id}/revoke`    | {id}/revoke                       | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientConnections      | GET    | `/api/v1/patient-connections`                  | List scoped records               | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientConnections      | GET    | `/api/v1/patient-connections/{id}`             | Read scoped record                | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientConnections      | POST   | `/api/v1/patient-connections`                  | Create authorized record/request  | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/accept`      | {id}/accept                       | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/reject`      | {id}/reject                       | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| PatientConnections      | POST   | `/api/v1/patient-connections/{id}/disconnect`  | {id}/disconnect                   | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| Professionals           | GET    | `/api/v1/professionals`                        | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP   |
| Professionals           | GET    | `/api/v1/professionals/{id}`                   | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP   |
| Professionals           | POST   | `/api/v1/professionals`                        | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP   |
| Professionals           | PATCH  | `/api/v1/professionals/{id}`                   | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP   |
| ProfessionalCredentials | GET    | `/api/v1/professional-credentials`             | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP   |
| ProfessionalCredentials | GET    | `/api/v1/professional-credentials/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP   |
| ProfessionalCredentials | POST   | `/api/v1/professional-credentials`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP   |
| ProfessionalCredentials | POST   | `/api/v1/professional-credentials/{id}/submit` | {id}/submit                       | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareOrganizations | GET    | `/api/v1/healthcare-organizations`             | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareOrganizations | GET    | `/api/v1/healthcare-organizations/{id}`        | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareOrganizations | POST   | `/api/v1/healthcare-organizations`             | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareOrganizations | PATCH  | `/api/v1/healthcare-organizations/{id}`        | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareFacilities    | GET    | `/api/v1/healthcare-facilities`                | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareFacilities    | GET    | `/api/v1/healthcare-facilities/{id}`           | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareFacilities    | POST   | `/api/v1/healthcare-facilities`                | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP   |
| HealthcareFacilities    | PATCH  | `/api/v1/healthcare-facilities/{id}`           | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP   |
| Specialties             | GET    | `/api/v1/specialties`                          | List scoped records               | Authenticated; module capability + object/workspace scope          | MVP   |
| Specialties             | GET    | `/api/v1/specialties/{id}`                     | Read scoped record                | Authenticated; module capability + object/workspace scope          | MVP   |
| Specialties             | POST   | `/api/v1/specialties`                          | Create authorized record/request  | Authenticated; module capability + object/workspace scope          | MVP   |
| Specialties             | PATCH  | `/api/v1/specialties/{id}`                     | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope          | MVP   |

### PersonalHealth — 5 modules, 9 operations

| Module         | Method | Path                                                    | Purpose                          | Access target                                                                | Scope |
| -------------- | ------ | ------------------------------------------------------- | -------------------------------- | ---------------------------------------------------------------------------- | ----- |
| HealthProfiles | GET    | `/api/v1/patients/{patientId}/health-profile`           | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| HealthTimeline | GET    | `/api/v1/patients/{patientId}/health-timeline`          | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| HealthGraph    | GET    | `/api/v1/patients/{patientId}/health-graph`             | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| HealthPassport | GET    | `/api/v1/patients/{patientId}/health-passport`          | Read projection                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| HealthPassport | POST   | `/api/v1/patients/{patientId}/health-passport/generate` | generate                         | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| FamilyHealth   | GET    | `/api/v1/family-members`                                | List scoped records              | Patient/authorized delegate or scoped participant; explicit policy           | MVP   |
| FamilyHealth   | GET    | `/api/v1/family-members/{id}`                           | Read scoped record               | Patient/authorized delegate or scoped participant; explicit policy           | MVP   |
| FamilyHealth   | POST   | `/api/v1/family-members`                                | Create authorized record/request | Patient/authorized delegate or scoped participant; explicit policy           | MVP   |
| FamilyHealth   | POST   | `/api/v1/family-members/{id}/revoke`                    | {id}/revoke                      | Patient/authorized delegate or scoped participant; explicit policy           | MVP   |

### Clinical — 6 modules, 25 operations

| Module         | Method | Path                                      | Purpose                          | Access target                                                                | Scope |
| -------------- | ------ | ----------------------------------------- | -------------------------------- | ---------------------------------------------------------------------------- | ----- |
| PatientRecords | GET    | `/api/v1/patient-records`                 | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| PatientRecords | GET    | `/api/v1/patient-records/{id}`            | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| PatientRecords | POST   | `/api/v1/patient-records`                 | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| PatientRecords | POST   | `/api/v1/patient-records/{id}/amendments` | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Encounters     | GET    | `/api/v1/encounters`                      | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Encounters     | GET    | `/api/v1/encounters/{id}`                 | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Encounters     | POST   | `/api/v1/encounters`                      | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Encounters     | POST   | `/api/v1/encounters/{id}/complete`        | {id}/complete                    | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Encounters     | POST   | `/api/v1/encounters/{id}/amendments`      | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| ClinicalNotes  | GET    | `/api/v1/clinical-notes`                  | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| ClinicalNotes  | GET    | `/api/v1/clinical-notes/{id}`             | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| ClinicalNotes  | POST   | `/api/v1/clinical-notes`                  | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| ClinicalNotes  | POST   | `/api/v1/clinical-notes/{id}/amendments`  | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Diagnoses      | GET    | `/api/v1/diagnoses`                       | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Diagnoses      | GET    | `/api/v1/diagnoses/{id}`                  | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Diagnoses      | POST   | `/api/v1/diagnoses`                       | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Diagnoses      | POST   | `/api/v1/diagnoses/{id}/amendments`       | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Allergies      | GET    | `/api/v1/allergies`                       | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Allergies      | GET    | `/api/v1/allergies/{id}`                  | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Allergies      | POST   | `/api/v1/allergies`                       | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Allergies      | POST   | `/api/v1/allergies/{id}/amendments`       | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Observations   | GET    | `/api/v1/observations`                    | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Observations   | GET    | `/api/v1/observations/{id}`               | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Observations   | POST   | `/api/v1/observations`                    | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Observations   | POST   | `/api/v1/observations/{id}/amendments`    | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |

### CareDelivery — 3 modules, 15 operations

| Module        | Method | Path                                   | Purpose                           | Access target                                             | Scope |
| ------------- | ------ | -------------------------------------- | --------------------------------- | --------------------------------------------------------- | ----- |
| Appointments  | GET    | `/api/v1/appointments`                 | List scoped records               | Authenticated; module capability + object/workspace scope | MVP   |
| Appointments  | GET    | `/api/v1/appointments/{id}`            | Read scoped record                | Authenticated; module capability + object/workspace scope | MVP   |
| Appointments  | POST   | `/api/v1/appointments`                 | Create authorized record/request  | Authenticated; module capability + object/workspace scope | MVP   |
| Appointments  | POST   | `/api/v1/appointments/{id}/confirm`    | {id}/confirm                      | Authenticated; module capability + object/workspace scope | MVP   |
| Appointments  | POST   | `/api/v1/appointments/{id}/cancel`     | {id}/cancel                       | Authenticated; module capability + object/workspace scope | MVP   |
| Appointments  | POST   | `/api/v1/appointments/{id}/reschedule` | {id}/reschedule                   | Authenticated; module capability + object/workspace scope | MVP   |
| Scheduling    | GET    | `/api/v1/schedules`                    | List scoped records               | Authenticated; module capability + object/workspace scope | MVP   |
| Scheduling    | GET    | `/api/v1/schedules/{id}`               | Read scoped record                | Authenticated; module capability + object/workspace scope | MVP   |
| Scheduling    | POST   | `/api/v1/schedules`                    | Create authorized record/request  | Authenticated; module capability + object/workspace scope | MVP   |
| Scheduling    | PATCH  | `/api/v1/schedules/{id}`               | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope | MVP   |
| Scheduling    | GET    | `/api/v1/schedules/{id}/slots`         | {id}/slots                        | Authenticated; module capability + object/workspace scope | MVP   |
| Consultations | GET    | `/api/v1/consultations`                | List scoped records               | Authenticated; module capability + object/workspace scope | MVP   |
| Consultations | GET    | `/api/v1/consultations/{id}`           | Read scoped record                | Authenticated; module capability + object/workspace scope | MVP   |
| Consultations | POST   | `/api/v1/consultations`                | Create authorized record/request  | Authenticated; module capability + object/workspace scope | MVP   |
| Consultations | POST   | `/api/v1/consultations/{id}/complete`  | {id}/complete                     | Authenticated; module capability + object/workspace scope | MVP   |

### Diagnostics — 3 modules, 12 operations

| Module            | Method | Path                                         | Purpose                           | Access target                                                                | Scope |
| ----------------- | ------ | -------------------------------------------- | --------------------------------- | ---------------------------------------------------------------------------- | ----- |
| TestCatalog       | GET    | `/api/v1/test-catalog`                       | List scoped records               | Authenticated; module capability + object/workspace scope                    | MVP   |
| TestCatalog       | GET    | `/api/v1/test-catalog/{id}`                  | Read scoped record                | Authenticated; module capability + object/workspace scope                    | MVP   |
| TestCatalog       | POST   | `/api/v1/test-catalog`                       | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | MVP   |
| TestCatalog       | PATCH  | `/api/v1/test-catalog/{id}`                  | Update allowlisted mutable fields | Authenticated; module capability + object/workspace scope                    | MVP   |
| DiagnosticOrders  | GET    | `/api/v1/diagnostic-orders`                  | List scoped records               | Authenticated; module capability + object/workspace scope                    | MVP   |
| DiagnosticOrders  | GET    | `/api/v1/diagnostic-orders/{id}`             | Read scoped record                | Authenticated; module capability + object/workspace scope                    | MVP   |
| DiagnosticOrders  | POST   | `/api/v1/diagnostic-orders`                  | Create authorized record/request  | Authenticated; module capability + object/workspace scope                    | MVP   |
| DiagnosticOrders  | POST   | `/api/v1/diagnostic-orders/{id}/cancel`      | {id}/cancel                       | Authenticated; module capability + object/workspace scope                    | MVP   |
| DiagnosticResults | GET    | `/api/v1/diagnostic-results`                 | List scoped records               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| DiagnosticResults | GET    | `/api/v1/diagnostic-results/{id}`            | Read scoped record                | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| DiagnosticResults | POST   | `/api/v1/diagnostic-results`                 | Create authorized record/request  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| DiagnosticResults | POST   | `/api/v1/diagnostic-results/{id}/amendments` | {id}/amendments                   | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |

### MedicationManagement — 1 modules, 5 operations

| Module        | Method | Path                                    | Purpose                          | Access target                                                                | Scope |
| ------------- | ------ | --------------------------------------- | -------------------------------- | ---------------------------------------------------------------------------- | ----- |
| Prescriptions | GET    | `/api/v1/prescriptions`                 | List scoped records              | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Prescriptions | GET    | `/api/v1/prescriptions/{id}`            | Read scoped record               | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Prescriptions | POST   | `/api/v1/prescriptions`                 | Create authorized record/request | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Prescriptions | POST   | `/api/v1/prescriptions/{id}/amendments` | {id}/amendments                  | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |
| Prescriptions | POST   | `/api/v1/prescriptions/{id}/cancel`     | {id}/cancel                      | Patient self read or scoped clinician; consent/policy; clinician writes only | MVP   |

### HealthcareAccess — 3 modules, 21 operations

| Module             | Method | Path                                                        | Purpose                                 | Access target                                             | Scope |
| ------------------ | ------ | ----------------------------------------------------------- | --------------------------------------- | --------------------------------------------------------- | ----- |
| ServiceCatalog     | GET    | `/api/v1/service-catalog`                                   | List scoped records                     | Authenticated; module capability + object/workspace scope | MVP   |
| ServiceCatalog     | GET    | `/api/v1/service-catalog/{id}`                              | Read scoped record                      | Authenticated; module capability + object/workspace scope | MVP   |
| ServiceCatalog     | POST   | `/api/v1/service-catalog`                                   | Create authorized record/request        | Authenticated; module capability + object/workspace scope | MVP   |
| ServiceCatalog     | PATCH  | `/api/v1/service-catalog/{id}`                              | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | MVP   |
| HealthcarePackages | GET    | `/api/v1/healthcare-packages`                               | List scoped records                     | Authenticated; module capability + object/workspace scope | MVP   |
| HealthcarePackages | GET    | `/api/v1/healthcare-packages/{id}`                          | Read scoped record                      | Authenticated; module capability + object/workspace scope | MVP   |
| HealthcarePackages | POST   | `/api/v1/healthcare-packages`                               | Create authorized record/request        | Authenticated; module capability + object/workspace scope | MVP   |
| HealthcarePackages | PATCH  | `/api/v1/healthcare-packages/{id}`                          | Update allowlisted mutable fields       | Authenticated; module capability + object/workspace scope | MVP   |
| Discovery          | GET    | `/api/v1/discovery`                                         | Read projection                         | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/professionals`                           | professionals                           | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/professionals/{profession}/{slug}`       | professionals/{profession}/{slug}       | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/organizations`                           | organizations                           | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/organizations/{organizationType}/{slug}` | organizations/{organizationType}/{slug} | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/specialties`                             | specialties                             | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/specialties/{slug}`                      | specialties/{slug}                      | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/services`                                | services                                | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/services/{slug}`                         | services/{slug}                         | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/tests`                                   | tests                                   | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/tests/{slug}`                            | tests/{slug}                            | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/packages`                                | packages                                | Public catalogue only                                     | MVP   |
| Discovery          | GET    | `/api/v1/discovery/packages/{slug}`                         | packages/{slug}                         | Public catalogue only                                     | MVP   |

### Interoperability — 5 modules, 18 operations

| Module               | Method | Path                                       | Purpose                           | Access target                                                                | Scope |
| -------------------- | ------ | ------------------------------------------ | --------------------------------- | ---------------------------------------------------------------------------- | ----- |
| ExternalSystems      | GET    | `/api/v1/external-systems`                 | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ExternalSystems      | GET    | `/api/v1/external-systems/{id}`            | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ExternalSystems      | POST   | `/api/v1/external-systems`                 | Create authorized record/request  | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ExternalSystems      | PATCH  | `/api/v1/external-systems/{id}`            | Update allowlisted mutable fields | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ExternalSystems      | POST   | `/api/v1/external-systems/{id}/disable`    | {id}/disable                      | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ConnectionManagement | GET    | `/api/v1/system-connections`               | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ConnectionManagement | GET    | `/api/v1/system-connections/{id}`          | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ConnectionManagement | POST   | `/api/v1/system-connections`               | Create authorized record/request  | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ConnectionManagement | POST   | `/api/v1/system-connections/{id}/activate` | {id}/activate                     | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| ConnectionManagement | POST   | `/api/v1/system-connections/{id}/revoke`   | {id}/revoke                       | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| DataExchange         | GET    | `/api/v1/exchanges`                        | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| DataExchange         | GET    | `/api/v1/exchanges/{id}`                   | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| DataExchange         | POST   | `/api/v1/exchanges/fhir/bundles`           | fhir/bundles                      | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| DataExchange         | POST   | `/api/v1/exchanges/{id}/retry`             | {id}/retry                        | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| DataTransformation   | GET    | `/api/v1/transformations/{id}`             | {id}                              | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| Synchronization      | GET    | `/api/v1/synchronizations`                 | List scoped records               | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| Synchronization      | GET    | `/api/v1/synchronizations/{id}`            | Read scoped record                | Integration capability; workspace scope; exchange ingress service credential | MVP   |
| Synchronization      | POST   | `/api/v1/synchronizations/{id}/retry`      | {id}/retry                        | Integration capability; workspace scope; exchange ingress service credential | MVP   |

### Intelligence — 1 modules, 3 operations

| Module     | Method | Path                                   | Purpose           | Access target                                 | Scope |
| ---------- | ------ | -------------------------------------- | ----------------- | --------------------------------------------- | ----- |
| Assistance | POST   | `/api/v1/assistance/explain-report`    | explain report    | Patient/clinician; authorized minimal context | MVP   |
| Assistance | POST   | `/api/v1/assistance/summarize-records` | summarize records | Patient/clinician; authorized minimal context | MVP   |
| Assistance | POST   | `/api/v1/assistance/messages`          | messages          | Patient/clinician; authorized minimal context | MVP   |

### Privacy — 2 modules, 10 operations

| Module            | Method | Path                                | Purpose                          | Access target                                                      | Scope |
| ----------------- | ------ | ----------------------------------- | -------------------------------- | ------------------------------------------------------------------ | ----- |
| ConsentManagement | GET    | `/api/v1/consents`                  | List scoped records              | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| ConsentManagement | GET    | `/api/v1/consents/{id}`             | Read scoped record               | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| ConsentManagement | POST   | `/api/v1/consents`                  | Create authorized record/request | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| ConsentManagement | POST   | `/api/v1/consents/{id}/deny`        | {id}/deny                        | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| ConsentManagement | POST   | `/api/v1/consents/{id}/revoke`      | {id}/revoke                      | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| RecordSharing     | GET    | `/api/v1/record-shares`             | List scoped records              | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| RecordSharing     | GET    | `/api/v1/record-shares/{id}`        | Read scoped record               | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| RecordSharing     | POST   | `/api/v1/record-shares`             | Create authorized record/request | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| RecordSharing     | POST   | `/api/v1/record-shares/{id}/revoke` | {id}/revoke                      | Patient/authorized delegate or scoped participant; explicit policy | MVP   |
| RecordSharing     | POST   | `/api/v1/record-shares/resolve`     | resolve                          | Patient/authorized delegate or scoped participant; explicit policy | MVP   |

### Analytics — 1 modules, 3 operations

| Module     | Method | Path                           | Purpose   | Access target                                             | Scope |
| ---------- | ------ | ------------------------------ | --------- | --------------------------------------------------------- | ----- |
| Dashboards | GET    | `/api/v1/dashboards/patient`   | patient   | Authenticated; module capability + object/workspace scope | MVP   |
| Dashboards | GET    | `/api/v1/dashboards/workspace` | workspace | Authenticated; module capability + object/workspace scope | MVP   |
| Dashboards | GET    | `/api/v1/dashboards/admin`     | admin     | Authenticated; module capability + object/workspace scope | MVP   |

### SharedServices — 1 modules, 5 operations

| Module             | Method | Path                              | Purpose                          | Access target                                             | Scope |
| ------------------ | ------ | --------------------------------- | -------------------------------- | --------------------------------------------------------- | ----- |
| DocumentManagement | GET    | `/api/v1/documents`               | List scoped records              | Authenticated; module capability + object/workspace scope | MVP   |
| DocumentManagement | GET    | `/api/v1/documents/{id}`          | Read scoped record               | Authenticated; module capability + object/workspace scope | MVP   |
| DocumentManagement | POST   | `/api/v1/documents`               | Create authorized record/request | Authenticated; module capability + object/workspace scope | MVP   |
| DocumentManagement | GET    | `/api/v1/documents/{id}/download` | {id}/download                    | Authenticated; module capability + object/workspace scope | MVP   |
| DocumentManagement | POST   | `/api/v1/documents/{id}/archive`  | {id}/archive                     | Authenticated; module capability + object/workspace scope | MVP   |

### Request and response conventions

GET collections: `q`, allowlisted `filter[...]`, `sort` (allowlisted, `-` descending), `page`, bounded `per_page`; filter and paginate after authorization. Discovery may use category, profession, organizationType, specialty and location; only public fields. No arbitrary SQL column or URL parameters. POST JSON validated by module Requests; file upload multipart with size/type checks; PATCH allowlisted fields and optimistic concurrency for mutable records. Clinical changes use amendment records and provenance. `Idempotency-Key` for retryable writes/exchanges; no automatic retry of non-idempotent operations without protection. Proposed responses: 200 read/update, 201 create, 202 queued, 204 no content, 400 malformed, 401 unauthenticated, 403 forbidden, 404 absent or concealed, 409 conflict, 422 validation, 429 throttled, 503 dependency unavailable. Normalize errors without PHI; include correlation ID. Exact payload schemas remain to be approved in OpenAPI.

## 5. Proposed private FastAPI routes

Laravel is the only application gateway. Service identity, scoped purpose, minimal authorized context and correlation ID are required. No direct browser requests, unrestricted patient lookup or autonomous clinical writes. These operations are target interfaces, not live routes.

| Feature               | Method | Path                                       | Access                                      | Priority            |
| --------------------- | ------ | ------------------------------------------ | ------------------------------------------- | ------------------- |
| assistant             | POST   | /v1/assistant/messages                     | Service token + purpose; safety/size limits | P0 candidate        |
| assistant             | POST   | /v1/assistant/explain-report               | Service token + purpose; safety/size limits | P0 candidate        |
| clinical_intelligence | POST   | /v1/clinical-intelligence/clinical-summary | Service token + purpose; safety/size limits | Optional / deferred |
| documents             | POST   | /v1/documents/analyze                      | Service token + purpose; safety/size limits | Optional / deferred |
| extraction            | POST   | /v1/extraction/extract                     | Service token + purpose; safety/size limits | Optional / deferred |
| summarization         | POST   | /v1/summarization/summarize                | Service token + purpose; safety/size limits | P0 candidate        |
| retrieval             | POST   | /v1/retrieval/search                       | Service token + purpose; safety/size limits | Optional / deferred |
| safety                | POST   | /v1/safety/check                           | Service token + purpose; safety/size limits | P0 candidate        |
| evaluation            | POST   | /v1/evaluation/evaluate                    | Service token + purpose; safety/size limits | Optional / deferred |

AI result contract: task/request ID, source references, output, warnings, model/demo mode, status. Evaluation uses synthetic fixtures; restrict to internal operator/service scope. Long-running jobs may use queued Laravel orchestration; do not expose raw model credentials or prompts.

## 6. Interoperability and other ingress

| Method | Path / interface               | Policy                                                                                                                                                             |
| ------ | ------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| POST   | /api/v1/exchanges/fhir/bundles | Proposed limited FHIR R4 Patient, Observation, DiagnosticReport, Bundle; authenticated external system, connection scope, patient mapping, provenance, idempotency |
| GET    | /api/v1/exchanges/{id}         | Scoped exchange status                                                                                                                                             |
| POST   | /api/v1/exchanges/{id}/retry   | Authorized retry, idempotency                                                                                                                                      |
| GET    | /api/v1/transformations/{id}   | Scoped mapping outcome; transformation itself internal                                                                                                             |
| POST   | /api/v1/record-shares/resolve  | Token in body; validate expiry, revocation, recipient and purpose                                                                                                  |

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
| web      | 23                |
| account  | 20                |
| portal   | 53                |
| provider | 59                |
| admin    | 35                |
| Total    | 190               |

| API domain           | Module boundaries | Proposed HTTP operations |
| -------------------- | ----------------- | ------------------------ |
| Platform             | 8                 | 30                       |
| HealthcareNetwork    | 8                 | 34                       |
| PersonalHealth       | 5                 | 9                        |
| Clinical             | 6                 | 25                       |
| CareDelivery         | 3                 | 15                       |
| Diagnostics          | 3                 | 12                       |
| MedicationManagement | 1                 | 5                        |
| HealthcareAccess     | 3                 | 21                       |
| Interoperability     | 5                 | 18                       |
| Intelligence         | 1                 | 3                        |
| Privacy              | 2                 | 10                       |
| Analytics            | 1                 | 3                        |
| SharedServices       | 1                 | 5                        |
| Total                | 47                | 190                      |

AI feature boundaries: 8; proposed AI operations: 9. Counts exclude framework metadata, health, optional callbacks and CLI. Full registry includes MVP route families; proposed API operations are not a claim of an exhaustive final business contract. Some full modules have conservative read/list or create-request interfaces pending workflow approval.

Acceptance: reconcile Laravel `php artisan route:list`, FastAPI OpenAPI in local environment, Next.js build route manifest, package exports, schema and policy tests. Test unauthorized cross-workspace access, revoked consent, public field leakage, malformed/duplicate exchange, session expiry and AI source grounding. Full dependency/runtime builds were not executed for this documentation task. Historical routes and old naming require migration review; no automatic deletion or redirection.
