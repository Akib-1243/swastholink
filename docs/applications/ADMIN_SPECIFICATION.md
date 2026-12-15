# SwasthoLink — Admin Specification

**Status:** Specification; implementation and release evidence are tracked separately.

## Purpose and layout

Platform verification, catalogues and operational governance; no default clinical access.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against [API contracts](../api/API_CONTRACTS.md) and [schema](../database/DATABASE_SCHEMA.md).

## Full application page requirements (103 routes)

### `/`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/page.tsx`.

### `/analytics`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/analytics/page.tsx`.

### `/clinical-safety`

- Access: Explicit platform capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/clinical-safety/page.tsx`.

### `/content`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/content/page.tsx`.

### `/content/banners`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/content/banners/page.tsx`.

### `/content/editorial`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/content/editorial/page.tsx`.

### `/content/featured-providers`

- Access: Explicit platform capability.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/content/featured-providers/page.tsx`.

### `/content/seo`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/content/seo/page.tsx`.

### `/dashboard`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/dashboard/page.tsx`.

### `/finance`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/finance/page.tsx`.

### `/finance/commissions`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/finance/commissions/page.tsx`.

### `/finance/invoices`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/finance/invoices/page.tsx`.

### `/finance/payments`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/finance/payments/page.tsx`.

### `/finance/refunds`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/finance/refunds/page.tsx`.

### `/finance/settlements`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/finance/settlements/page.tsx`.

### `/finance/transactions`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/finance/transactions/page.tsx`.

### `/governance`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/page.tsx`.

### `/governance/assurance`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/assurance/page.tsx`.

### `/governance/compliance`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/compliance/page.tsx`.

### `/governance/countries`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/countries/page.tsx`.

### `/governance/diagnostics`

- Access: Explicit platform capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/diagnostics/page.tsx`.

### `/governance/medications`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/medications/page.tsx`.

### `/governance/organization-types`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/governance/organization-types/page.tsx`.

### `/governance/packages`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/governance/packages/page.tsx`.

### `/governance/policies`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/policies/page.tsx`.

### `/governance/professions`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/governance/professions/page.tsx`.

### `/governance/quality`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/quality/page.tsx`.

### `/governance/risks`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/governance/risks/page.tsx`.

### `/governance/services`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/governance/services/page.tsx`.

### `/governance/specialties`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/governance/specialties/page.tsx`.

### `/governance/tests`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/governance/tests/page.tsx`.

### `/integrations`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/page.tsx`.

### `/integrations/connections`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/connections/page.tsx`.

### `/integrations/dicom`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/integrations/dicom/page.tsx`.

### `/integrations/failed-jobs`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/integrations/failed-jobs/page.tsx`.

### `/integrations/fhir`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/fhir/page.tsx`.

### `/integrations/hl7`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/integrations/hl7/page.tsx`.

### `/integrations/mappings`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/integrations/mappings/page.tsx`.

### `/integrations/monitoring`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/monitoring/page.tsx`.

### `/integrations/organizations`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/organizations/page.tsx`.

### `/integrations/patient-matching`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/integrations/patient-matching/page.tsx`.

### `/integrations/synchronization`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/synchronization/page.tsx`.

### `/integrations/systems`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/systems/page.tsx`.

### `/integrations/transactions`

- Access: Explicit platform capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/integrations/transactions/page.tsx`.

### `/intelligence`

- Access: Explicit platform capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/intelligence/page.tsx`.

### `/notifications`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/notifications/page.tsx`.

### `/operations`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/operations/page.tsx`.

### `/operations/appointments`

- Access: Explicit platform capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/operations/appointments/page.tsx`.

### `/operations/care`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/operations/care/page.tsx`.

### `/operations/diagnostics`

- Access: Explicit platform capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/operations/diagnostics/page.tsx`.

### `/operations/incidents`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/operations/incidents/page.tsx`.

### `/operations/marketplace`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/operations/marketplace/page.tsx`.

### `/operations/response`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/operations/response/page.tsx`.

### `/operations/telemedicine`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/operations/telemedicine/page.tsx`.

### `/organizations`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/organizations/page.tsx`.

### `/organizations/[organizationId]`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/organizations/[organizationId]/page.tsx`.

### `/organizations/locations`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/organizations/locations/page.tsx`.

### `/organizations/members`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/organizations/members/page.tsx`.

### `/organizations/pending`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/organizations/pending/page.tsx`.

### `/organizations/rejected`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/organizations/rejected/page.tsx`.

### `/organizations/verification`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/organizations/verification/page.tsx`.

### `/organizations/verified`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/organizations/verified/page.tsx`.

### `/platform`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/platform/page.tsx`.

### `/platform/applications`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/platform/applications/page.tsx`.

### `/platform/configuration`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/platform/configuration/page.tsx`.

### `/platform/features`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/platform/features/page.tsx`.

### `/platform/maintenance`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/platform/maintenance/page.tsx`.

### `/platform/system-health`

- Access: Explicit platform capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/platform/system-health/page.tsx`.

### `/privacy`

- Access: Explicit platform capability.
- Sections: Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation.
- Fields/actions: Grant/deny/revoke; resolve link only after checks; show effective access.
- Integration: Privacy; connection is not consent; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/privacy/page.tsx`.

### `/professionals`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/professionals/page.tsx`.

### `/professionals/[professionalId]`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/professionals/[professionalId]/page.tsx`.

### `/professionals/credentials`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/professionals/credentials/page.tsx`.

### `/professionals/pending`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/professionals/pending/page.tsx`.

### `/professionals/rejected`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/professionals/rejected/page.tsx`.

### `/professionals/verification`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/professionals/verification/page.tsx`.

### `/professionals/verified`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/professionals/verified/page.tsx`.

### `/providers`

- Access: Explicit platform capability.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/providers/page.tsx`.

### `/providers/[providerId]`

- Access: Explicit platform capability.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/providers/[providerId]/page.tsx`.

### `/providers/pending`

- Access: Explicit platform capability.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/providers/pending/page.tsx`.

### `/providers/rejected`

- Access: Explicit platform capability.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/providers/rejected/page.tsx`.

### `/providers/verification`

- Access: Explicit platform capability.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/providers/verification/page.tsx`.

### `/providers/verified`

- Access: Explicit platform capability.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/providers/verified/page.tsx`.

### `/reports`

- Access: Explicit platform capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/reports/page.tsx`.

### `/security`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/security/page.tsx`.

### `/security/admin-users`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/security/admin-users/page.tsx`.

### `/security/audit-logs`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/security/audit-logs/page.tsx`.

### `/security/compliance`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/security/compliance/page.tsx`.

### `/security/data-access`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/security/data-access/page.tsx`.

### `/security/login-activity`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/security/login-activity/page.tsx`.

### `/security/permissions`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/security/permissions/page.tsx`.

### `/security/roles`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/security/roles/page.tsx`.

### `/settings`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/settings/page.tsx`.

### `/support`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/support/page.tsx`.

### `/support/complaints`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/support/complaints/page.tsx`.

### `/support/disputes`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/support/disputes/page.tsx`.

### `/support/escalations`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/support/escalations/page.tsx`.

### `/support/tickets`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/support/tickets/page.tsx`.

### `/support/tickets/[ticketId]`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/support/tickets/[ticketId]/page.tsx`.

### `/users`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/users/page.tsx`.

### `/users/[userId]`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/admin/src/app/(console)/users/[userId]/page.tsx`.

### `/users/identities`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/users/identities/page.tsx`.

### `/users/participation`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/users/participation/page.tsx`.

### `/users/verification`

- Access: Explicit platform capability.
- Sections: Admin shell, governance table, filters, status, review panel and audit context.
- Fields/actions: Inspect/review/update approved governance fields; require reason for consequential decisions.
- Integration: Platform/governance module appropriate to route; no blanket clinical access.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/admin/src/app/(console)/users/verification/page.tsx`.

## Navigation and consultation refinements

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
