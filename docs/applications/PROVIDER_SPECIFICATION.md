# SwasthoLink — Provider Specification

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Purpose and layout

Workspace-scoped professional and organization operations.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against API_CONTRACTS and schema.

## MVP page specification (59 routes)

### `/`

- Access: Identity / workspace entry; P0 candidate.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/page.tsx`.

### `/join`

- Access: Identity / workspace entry; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(onboarding)/join/page.tsx`.

### `/onboarding/organization`

- Access: Identity / workspace entry; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(onboarding)/onboarding/organization/page.tsx`.

### `/onboarding/professional`

- Access: Identity / workspace entry; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(onboarding)/onboarding/professional/page.tsx`.

### `/w/[workspaceId]`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/page.tsx`.

### `/w/[workspaceId]/analytics`

- Access: Workspace membership + capability; P2.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/analytics/page.tsx`.

### `/w/[workspaceId]/appointments/[appointmentId]`

- Access: Workspace membership + capability; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/[appointmentId]/page.tsx`.

### `/w/[workspaceId]/appointments/availability`

- Access: Workspace membership + capability; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/availability/page.tsx`.

### `/w/[workspaceId]/appointments/calendar`

- Access: Workspace membership + capability; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/calendar/page.tsx`.

### `/w/[workspaceId]/appointments/requests`

- Access: Workspace membership + capability; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/requests/page.tsx`.

### `/w/[workspaceId]/appointments/upcoming`

- Access: Workspace membership + capability; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/upcoming/page.tsx`.

### `/w/[workspaceId]/clinical/allergies`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/allergies/page.tsx`.

### `/w/[workspaceId]/clinical/diagnoses`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/diagnoses/page.tsx`.

### `/w/[workspaceId]/clinical/encounters`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/page.tsx`.

### `/w/[workspaceId]/clinical/encounters/[encounterId]`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/[encounterId]/page.tsx`.

### `/w/[workspaceId]/clinical/notes`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/notes/page.tsx`.

### `/w/[workspaceId]/clinical/observations`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/observations/page.tsx`.

### `/w/[workspaceId]/dashboard`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/dashboard/page.tsx`.

### `/w/[workspaceId]/diagnostics/orders`

- Access: Workspace membership + capability; P1.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/page.tsx`.

### `/w/[workspaceId]/diagnostics/orders/[orderId]`

- Access: Workspace membership + capability; P1.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/[orderId]/page.tsx`.

### `/w/[workspaceId]/diagnostics/reports`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/reports/page.tsx`.

### `/w/[workspaceId]/diagnostics/results`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/page.tsx`.

### `/w/[workspaceId]/diagnostics/results/[resultId]`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/[resultId]/page.tsx`.

### `/w/[workspaceId]/documents`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/documents/page.tsx`.

### `/w/[workspaceId]/integrations`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/page.tsx`.

### `/w/[workspaceId]/integrations/connections`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/page.tsx`.

### `/w/[workspaceId]/integrations/connections/[connectionId]`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/[connectionId]/page.tsx`.

### `/w/[workspaceId]/integrations/exchanges`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/page.tsx`.

### `/w/[workspaceId]/integrations/exchanges/[exchangeId]`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/[exchangeId]/page.tsx`.

### `/w/[workspaceId]/integrations/synchronization`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/synchronization/page.tsx`.

### `/w/[workspaceId]/integrations/systems`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/systems/page.tsx`.

### `/w/[workspaceId]/intelligence`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model/demo label.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/page.tsx`.

### `/w/[workspaceId]/intelligence/clinical-summary`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model/demo label.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/clinical-summary/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/access`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/access/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/diagnostics`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/diagnostics/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/encounters`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/encounters/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/health-profile`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/health-profile/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/prescriptions`

- Access: Workspace membership + capability; P1.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/prescriptions/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/profile`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/profile/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/timeline`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/timeline/page.tsx`.

### `/w/[workspaceId]/patients/connect`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/connect/page.tsx`.

### `/w/[workspaceId]/patients/directory`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/directory/page.tsx`.

### `/w/[workspaceId]/patients/registration`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/registration/page.tsx`.

### `/w/[workspaceId]/patients/requests`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/requests/page.tsx`.

### `/w/[workspaceId]/patients/search`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/search/page.tsx`.

### `/w/[workspaceId]/practice/credentials`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/credentials/page.tsx`.

### `/w/[workspaceId]/practice/profile`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/profile/page.tsx`.

### `/w/[workspaceId]/practice/schedule`

- Access: Workspace membership + capability; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/schedule/page.tsx`.

### `/w/[workspaceId]/prescriptions`

- Access: Workspace membership + capability; P1.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/page.tsx`.

### `/w/[workspaceId]/prescriptions/[prescriptionId]`

- Access: Workspace membership + capability; P1.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/[prescriptionId]/page.tsx`.

### `/w/[workspaceId]/settings`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/settings/page.tsx`.

### `/w/[workspaceId]/workspace/locations`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/page.tsx`.

### `/w/[workspaceId]/workspace/members`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/page.tsx`.

### `/w/[workspaceId]/workspace/profile`

- Access: Workspace membership + capability; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/profile/page.tsx`.

### `/workspaces`

- Access: Identity / workspace entry; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/provider/src/app/(provider)/workspaces/page.tsx`.

## Full-project additional page inventory

| Path                                                        | Access                            | Sections                                                                                                                    | Actions                                                                                               | Integration                                                                                             |
| ----------------------------------------------------------- | --------------------------------- | --------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- |
| `/invitations`                                              | Identity / workspace entry        | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/notifications`                                            | Identity / workspace entry        | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/settings`                                                 | Identity / workspace entry        | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/admissions`                               | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/admissions/[admissionId]`                 | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/appointments`                             | Workspace membership + capability | Date/calendar, appointment status, participant and time zone, details, confirmation                                         | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/w/[workspaceId]/appointments/completed`                   | Workspace membership + capability | Date/calendar, appointment status, participant and time zone, details, confirmation                                         | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/w/[workspaceId]/availability`                             | Workspace membership + capability | Date/calendar, appointment status, participant and time zone, details, confirmation                                         | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/w/[workspaceId]/beds`                                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/billing`                                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/billing/charges`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/billing/estimates`                        | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/billing/invoices`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/billing/invoices/[invoiceId]`             | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/billing/pricing`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/blood-services`                           | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/bookings`                                 | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/bookings/[bookingId]`                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care`                                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/caregivers`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/enrollment`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/episodes`                            | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/episodes/[episodeId]`                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/escalations`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/medication-support`                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/monitoring`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/patients`                            | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/care/plans`                               | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/plans/[carePlanId]`                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/programs`                            | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/rehabilitation`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/tasks`                               | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/transitions`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/care/visits`                              | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/clinical`                                 | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/clinical/care-plans`                      | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/clinical/collaboration`                   | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/clinical/conditions`                      | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/clinical/procedures`                      | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/clinical/referrals`                       | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/critical-care`                            | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/diagnostics`                              | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/diagnostics/imaging`                      | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/diagnostics/laboratory`                   | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/diagnostics/processing`                   | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/diagnostics/specimens`                    | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/discharge`                                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/documents/[documentId]`                   | Workspace membership + capability | Document list/detail, metadata, upload progress, restricted download, quarantine state                                      | Upload, preview/download, archive as permitted                                                        | DocumentManagement; private storage and authorization every use                                         |
| `/w/[workspaceId]/emergency`                                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance`                                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/accounting`                       | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/claims`                           | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/compensation`                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/coverage`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/ledgers`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/payables`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/payments`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/receivables`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/reconciliation`                   | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/refunds`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/finance/settlements`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/fulfillment`                              | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/governance`                               | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/inpatient`                                | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/integrations/mappings`                    | Workspace membership + capability | Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel | Configure authorized system; activate/revoke; inspect/retry eligible transaction                      | Interoperability; secret values never returned; scoped integration capability                           |
| `/w/[workspaceId]/integrations/reconciliation`              | Workspace membership + capability | Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel | Configure authorized system; activate/revoke; inspect/retry eligible transaction                      | Interoperability; secret values never returned; scoped integration capability                           |
| `/w/[workspaceId]/intelligence/assistant`                   | Workspace membership + capability | Source selector, question/task input, progress, answer, source references, warnings and model/demo label                    | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/w/[workspaceId]/intelligence/assistant/[conversationId]`  | Workspace membership + capability | Source selector, question/task input, progress, answer, source references, warnings and model/demo label                    | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/w/[workspaceId]/intelligence/history`                     | Workspace membership + capability | Source selector, question/task input, progress, answer, source references, warnings and model/demo label                    | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/w/[workspaceId]/intelligence/knowledge`                   | Workspace membership + capability | Source selector, question/task input, progress, answer, source references, warnings and model/demo label                    | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/w/[workspaceId]/intelligence/tasks`                       | Workspace membership + capability | Source selector, question/task input, progress, answer, source references, warnings and model/demo label                    | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/w/[workspaceId]/intelligence/workflows`                   | Workspace membership + capability | Source selector, question/task input, progress, answer, source references, warnings and model/demo label                    | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/w/[workspaceId]/listings`                                 | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/listings/[listingId]`                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/messages`                                 | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/messages/[conversationId]`                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/nursing`                                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/offerings`                                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/offerings/[offeringId]`                   | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/orders`                                   | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/orders/[orderId]`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/outpatient`                               | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/patients`                                 | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/patients/[patientId]`                     | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/patients/[patientId]/care-plans`          | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/patients/[patientId]/documents`           | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/pharmacy`                                 | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/pharmacy/catalog`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/pharmacy/dispensing`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/pharmacy/inventory`                       | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/pharmacy/refills`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/practice`                                 | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/practice/specialties`                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/promotions`                               | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/quality`                                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/queues`                                   | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/reports`                                  | Workspace membership + capability | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance                        | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/w/[workspaceId]/reservations`                             | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response`                                 | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/active-responses`                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/assignments`                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/coverage`                        | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/dispatch`                        | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/fleet`                           | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/handovers`                       | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/incidents`                       | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/medical-transfers`               | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/prehospital`                     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/readiness`                       | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/requests`                        | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/requests/[requestId]`            | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/responders`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/response/transportation`                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/reviews`                                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/safety`                                   | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply`                                   | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/batches`                           | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/catalog`                           | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/distribution`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/inventory`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/procurement`                       | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/purchase-orders`                   | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/purchase-orders/[purchaseOrderId]` | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/recalls`                           | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/receiving`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/requisitions`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/returns`                           | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/suppliers`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/transfers`                         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/supply/warehouses`                        | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/telemedicine`                             | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/telemedicine/[consultationId]`            | Workspace membership + capability | Date/calendar, appointment status, participant and time zone, details, confirmation                                         | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/w/[workspaceId]/telemedicine/[consultationId]/session`    | Workspace membership + capability | Date/calendar, appointment status, participant and time zone, details, confirmation                                         | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/w/[workspaceId]/theatre`                                  | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/transfers`                                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/wards`                                    | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace`                                | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace/departments`                    | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace/departments/[departmentId]`     | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace/locations/[locationId]`         | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace/members/[memberId]`             | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace/resources`                      | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace/roles`                          | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/w/[workspaceId]/workspace/services`                       | Workspace membership + capability | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area                                  | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |

## Approved R01–R10 additions (v1.2)

### `/w/[workspaceId]/patients`

- Purpose: Navigate patient management in this workspace.
- Source: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Patient directory, Search patients, Registration, Connect patients, Requests. No additional data or API contract.

### `/w/[workspaceId]/appointments`

- Purpose: Navigate scheduling in this workspace.
- Source: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Calendar, Upcoming appointments, Requests, Availability. No additional data or API contract.

### `/w/[workspaceId]/clinical`

- Purpose: Navigate clinical resources in this workspace.
- Source: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Encounters, Notes, Observations, Diagnoses, Allergies. No additional data or API contract.

### `/w/[workspaceId]/diagnostics`

- Purpose: Navigate diagnostic operations in this workspace.
- Source: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Orders, Results, Reports. No additional data or API contract.
