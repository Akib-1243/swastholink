# SwasthoLink — Admin Specification

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Purpose and layout

Platform verification, catalogues and operational governance; no default clinical access.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against API_CONTRACTS and schema.

## MVP page specification (35 routes)

### `/`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/page.tsx`.

### `/analytics`

- Access: Explicit platform capability; P2.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/analytics/page.tsx`.

### `/dashboard`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/dashboard/page.tsx`.

### `/governance/organization-types`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/governance/organization-types/page.tsx`.

### `/governance/packages`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/governance/packages/page.tsx`.

### `/governance/professions`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/governance/professions/page.tsx`.

### `/governance/services`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/governance/services/page.tsx`.

### `/governance/specialties`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/governance/specialties/page.tsx`.

### `/governance/tests`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/governance/tests/page.tsx`.

### `/integrations`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/page.tsx`.

### `/integrations/connections`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/connections/page.tsx`.

### `/integrations/fhir`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/fhir/page.tsx`.

### `/integrations/monitoring`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/monitoring/page.tsx`.

### `/integrations/organizations`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/organizations/page.tsx`.

### `/integrations/synchronization`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/synchronization/page.tsx`.

### `/integrations/systems`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/systems/page.tsx`.

### `/integrations/transactions`

- Access: Explicit platform capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/integrations/transactions/page.tsx`.

### `/operations/appointments`

- Access: Explicit platform capability; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/operations/appointments/page.tsx`.

### `/operations/diagnostics`

- Access: Explicit platform capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/operations/diagnostics/page.tsx`.

### `/organizations/[organizationId]`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/organizations/[organizationId]/page.tsx`.

### `/organizations/pending`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/organizations/pending/page.tsx`.

### `/organizations/verification`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/organizations/verification/page.tsx`.

### `/organizations/verified`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/organizations/verified/page.tsx`.

### `/professionals/[professionalId]`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/professionals/[professionalId]/page.tsx`.

### `/professionals/pending`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/professionals/pending/page.tsx`.

### `/professionals/verification`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/professionals/verification/page.tsx`.

### `/professionals/verified`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/professionals/verified/page.tsx`.

### `/security/audit-logs`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/security/audit-logs/page.tsx`.

### `/security/permissions`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/security/permissions/page.tsx`.

### `/security/roles`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/security/roles/page.tsx`.

### `/settings`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/settings/page.tsx`.

### `/users`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/users/page.tsx`.

### `/users/[userId]`

- Access: Explicit platform capability; P0 candidate.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/admin/src/app/(console)/users/[userId]/page.tsx`.

## Full-project additional page inventory

| Path                             | Access                       | Sections                                                                                                                    | Actions                                                                                               | Integration                                                                                             |
| -------------------------------- | ---------------------------- | --------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- |
| `/clinical-safety`               | Explicit platform capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/content`                       | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/content/banners`               | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/content/editorial`             | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/content/featured-providers`    | Explicit platform capability | Connection cards, status tabs, search/request form, request details                                                         | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/content/seo`                   | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/finance`                       | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/finance/commissions`           | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/finance/invoices`              | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/finance/payments`              | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/finance/refunds`               | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/finance/settlements`           | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/finance/transactions`          | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance`                    | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance/assurance`          | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance/compliance`         | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance/countries`          | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance/diagnostics`        | Explicit platform capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/governance/medications`        | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance/policies`           | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance/quality`            | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/governance/risks`              | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/integrations/dicom`            | Explicit platform capability | Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel | Configure authorized system; activate/revoke; inspect/retry eligible transaction                      | Interoperability; secret values never returned; scoped integration capability                           |
| `/integrations/failed-jobs`      | Explicit platform capability | Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel | Configure authorized system; activate/revoke; inspect/retry eligible transaction                      | Interoperability; secret values never returned; scoped integration capability                           |
| `/integrations/hl7`              | Explicit platform capability | Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel | Configure authorized system; activate/revoke; inspect/retry eligible transaction                      | Interoperability; secret values never returned; scoped integration capability                           |
| `/integrations/mappings`         | Explicit platform capability | Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel | Configure authorized system; activate/revoke; inspect/retry eligible transaction                      | Interoperability; secret values never returned; scoped integration capability                           |
| `/integrations/patient-matching` | Explicit platform capability | Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel | Configure authorized system; activate/revoke; inspect/retry eligible transaction                      | Interoperability; secret values never returned; scoped integration capability                           |
| `/intelligence`                  | Explicit platform capability | Source selector, question/task input, progress, answer, source references, warnings and model/demo label                    | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/notifications`                 | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/operations`                    | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/operations/care`               | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/operations/incidents`          | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/operations/marketplace`        | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/operations/response`           | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/operations/telemedicine`       | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/organizations`                 | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/organizations/locations`       | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/organizations/members`         | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/organizations/rejected`        | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/platform`                      | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/platform/applications`         | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/platform/configuration`        | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/platform/features`             | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/platform/maintenance`          | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/platform/system-health`        | Explicit platform capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/privacy`                       | Explicit platform capability | Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation                                      | Grant/deny/revoke; resolve link only after checks; show effective access                              | Privacy; connection is not consent; no-store                                                            |
| `/professionals`                 | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/professionals/credentials`     | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/professionals/rejected`        | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/providers`                     | Explicit platform capability | Connection cards, status tabs, search/request form, request details                                                         | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/providers/[providerId]`        | Explicit platform capability | Connection cards, status tabs, search/request form, request details                                                         | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/providers/pending`             | Explicit platform capability | Connection cards, status tabs, search/request form, request details                                                         | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/providers/rejected`            | Explicit platform capability | Connection cards, status tabs, search/request form, request details                                                         | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/providers/verification`        | Explicit platform capability | Connection cards, status tabs, search/request form, request details                                                         | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/providers/verified`            | Explicit platform capability | Connection cards, status tabs, search/request form, request details                                                         | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/reports`                       | Explicit platform capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/security`                      | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/security/admin-users`          | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/security/compliance`           | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/security/data-access`          | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/security/login-activity`       | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/support`                       | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/support/complaints`            | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/support/disputes`              | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/support/escalations`           | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/support/tickets`               | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/support/tickets/[ticketId]`    | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/users/identities`              | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/users/participation`           | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |
| `/users/verification`            | Explicit platform capability | Admin shell, governance table, filters, status, review panel and audit context                                              | Inspect/review/update approved governance fields; require reason for consequential decisions          | Platform/governance module appropriate to route; no blanket clinical access                             |

## Approved R01–R10 additions (v1.2)

### `/professionals`

- Purpose: Navigate professional governance.
- Source: `apps/admin/src/app/(console)/professionals/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Pending, Verification, Verified. No additional data or API contract.

### `/organizations`

- Purpose: Navigate organization governance.
- Source: `apps/admin/src/app/(console)/organizations/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Pending, Verification, Verified. No additional data or API contract.
