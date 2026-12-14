# SwasthoLink — Portal Specification

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Purpose and layout

Patient and explicitly delegated family health experience.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against API_CONTRACTS and schema.

## MVP page specification (53 routes)

### `/`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/page.tsx`.

### `/appointments/[appointmentId]`

- Access: Patient / delegated scope; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/appointments/[appointmentId]/page.tsx`.

### `/appointments/book`

- Access: Patient / delegated scope; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/appointments/book/page.tsx`.

### `/appointments/past`

- Access: Patient / delegated scope; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/appointments/past/page.tsx`.

### `/appointments/upcoming`

- Access: Patient / delegated scope; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/appointments/upcoming/page.tsx`.

### `/consultations/[consultationId]`

- Access: Patient / delegated scope; P1.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/consultations/[consultationId]/page.tsx`.

### `/dashboard`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/dashboard/page.tsx`.

### `/documents`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/documents/page.tsx`.

### `/documents/[documentId]`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/documents/[documentId]/page.tsx`.

### `/documents/upload`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/documents/upload/page.tsx`.

### `/family/access`

- Access: Patient / delegated scope; P1.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/family/access/page.tsx`.

### `/family/add`

- Access: Patient / delegated scope; P1.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/family/add/page.tsx`.

### `/family/members`

- Access: Patient / delegated scope; P1.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/family/members/page.tsx`.

### `/family/members/[memberId]`

- Access: Patient / delegated scope; P1.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/family/members/[memberId]/page.tsx`.

### `/health/allergies`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/allergies/page.tsx`.

### `/health/diagnoses`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/diagnoses/page.tsx`.

### `/health/diagnostics`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/diagnostics/page.tsx`.

### `/health/documents`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/documents/page.tsx`.

### `/health/graph`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/graph/page.tsx`.

### `/health/lab-reports`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/lab-reports/page.tsx`.

### `/health/lab-reports/[reportId]`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/lab-reports/[reportId]/page.tsx`.

### `/health/medical-history`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/medical-history/page.tsx`.

### `/health/overview`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/overview/page.tsx`.

### `/health/passport`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/passport/page.tsx`.

### `/health/prescriptions`

- Access: Patient / delegated scope; P1.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/prescriptions/page.tsx`.

### `/health/prescriptions/[prescriptionId]`

- Access: Patient / delegated scope; P1.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/prescriptions/[prescriptionId]/page.tsx`.

### `/health/records`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/records/page.tsx`.

### `/health/records/[recordId]`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/records/[recordId]/page.tsx`.

### `/health/timeline`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/timeline/page.tsx`.

### `/health/vitals`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/health/vitals/page.tsx`.

### `/healthcare/organizations`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/healthcare/organizations/page.tsx`.

### `/healthcare/packages`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/healthcare/packages/page.tsx`.

### `/healthcare/professionals`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/healthcare/professionals/page.tsx`.

### `/healthcare/services`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/healthcare/services/page.tsx`.

### `/healthcare/specialties`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/healthcare/specialties/page.tsx`.

### `/healthcare/tests`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/healthcare/tests/page.tsx`.

### `/intelligence`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model/demo label.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/intelligence/page.tsx`.

### `/intelligence/assistant`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model/demo label.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/intelligence/assistant/page.tsx`.

### `/intelligence/report-analysis`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model/demo label.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/intelligence/report-analysis/page.tsx`.

### `/providers/[connectionId]`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/providers/[connectionId]/page.tsx`.

### `/providers/connect`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/providers/connect/page.tsx`.

### `/providers/connected`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/providers/connected/page.tsx`.

### `/providers/requests`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/providers/requests/page.tsx`.

### `/settings/access`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/settings/access/page.tsx`.

### `/settings/consent`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation.
- Fields/actions: Grant/deny/revoke; resolve link only after checks; show effective access.
- Integration: Privacy; connection is not consent; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/settings/consent/page.tsx`.

### `/settings/privacy`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation.
- Fields/actions: Grant/deny/revoke; resolve link only after checks; show effective access.
- Integration: Privacy; connection is not consent; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/settings/privacy/page.tsx`.

### `/settings/profile`

- Access: Patient / delegated scope; P0 candidate.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(patient)/settings/profile/page.tsx`.

### `/share/[token]`

- Access: Share token + policy; no shared caching; P0 candidate.
- Sections: Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation.
- Fields/actions: Grant/deny/revoke; resolve link only after checks; show effective access.
- Integration: Privacy; connection is not consent; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/portal/src/app/(sharing)/share/[token]/page.tsx`.

## Full-project additional page inventory

| Path                                      | Access                    | Sections                                                                                                 | Actions                                                                                               | Integration                                                                                             |
| ----------------------------------------- | ------------------------- | -------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- |
| `/appointments`                           | Patient / delegated scope | Date/calendar, appointment status, participant and time zone, details, confirmation                      | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/billing`                                | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/billing/invoices`                       | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/billing/invoices/[invoiceId]`           | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/bookings`                               | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/bookings/[bookingId]`                   | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/bookings/new`                           | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/consultations`                          | Patient / delegated scope | Date/calendar, appointment status, participant and time zone, details, confirmation                      | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/consultations/[consultationId]/session` | Patient / delegated scope | Date/calendar, appointment status, participant and time zone, details, confirmation                      | Select slot, book/cancel/reschedule only via allowed transition                                       | CareDelivery; concurrency and participant checks                                                        |
| `/emergency`                              | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/emergency/[requestId]`                  | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/family`                                 | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/family/invitations`                     | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/health`                                 | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health-tracking`                        | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health-tracking/maternal`               | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health-tracking/maternal/[episodeId]`   | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health-tracking/monitoring`             | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health-tracking/monitoring/[metricId]`  | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health-tracking/preventive`             | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/care-plans`                      | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/care-plans/[carePlanId]`         | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/conditions`                      | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/diagnostics/[diagnosticId]`      | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/imaging`                         | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/immunizations`                   | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/medications`                     | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/medications/[medicationId]`      | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/health/procedures`                      | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/healthcare`                             | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/healthcare/telemedicine`                | Patient / delegated scope | Patient context, source and dates, list/detail or authorized projection, clinical status, provenance     | Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate | PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check |
| `/intelligence/[conversationId]`          | Patient / delegated scope | Source selector, question/task input, progress, answer, source references, warnings and model/demo label | Choose authorized records, submit, inspect evidence; no autonomous clinical action                    | Assistance via Laravel; private AI; no-store                                                            |
| `/messages`                               | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/messages/[conversationId]`              | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/notifications`                          | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/orders`                                 | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/orders/[orderId]`                       | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/payments`                               | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/payments/[paymentId]`                   | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/providers`                              | Patient / delegated scope | Connection cards, status tabs, search/request form, request details                                      | Request, accept/reject, disconnect; separate consent action                                           | PatientConnections; recipient and patient scope checks                                                  |
| `/settings`                               | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/settings/access/[grantId]`              | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/settings/notifications`                 | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/share`                                  | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/support`                                | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |
| `/support/[requestId]`                    | Patient / delegated scope | Application shell, breadcrumb, feature-specific list/detail or settings panel, action area               | Read or update allowlisted fields; confirm consequential action                                       | Owning module from route registry; finalize exact operation mapping before coding                       |

## Approved R01–R10 additions (v1.2)

### `/health`

- Purpose: Explore your personal health information.
- Source: `apps/portal/src/app/(patient)/health/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Health overview, Timeline, Health graph, Health passport, Medical records, Prescriptions, Lab reports, Vitals, Allergies, Diagnoses. No additional data or API contract.

### `/appointments`

- Purpose: Manage scheduled care.
- Source: `apps/portal/src/app/(patient)/appointments/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Upcoming appointments, Past appointments, Book an appointment. No additional data or API contract.

### `/providers`

- Purpose: Manage your healthcare connections.
- Source: `apps/portal/src/app/(patient)/providers/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Connected providers, Connection requests, Connect to a provider. No additional data or API contract.

### `/healthcare`

- Purpose: Explore healthcare resources.
- Source: `apps/portal/src/app/(patient)/healthcare/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Navigation: Professionals, Organizations, Specialties, Services, Tests, Packages. No additional data or API contract.

### `/consultations`

- Purpose: Authorized consultation list; unavailable until backend and DTO verified.
- Source: `apps/portal/src/app/(patient)/consultations/page.tsx`.
- Access: existing protected layout; destination policies remain authoritative.
- Integration: existing GET `/api/v1/consultations`; own verified patient scope, candidate envelope validation, safe unavailable state. Backend implementation, policy, DTO and detail view remain blocked.
