# SwasthoLink — Portal Specification

**Status:** Specification; implementation and release evidence are tracked separately.

## Purpose and layout

Patient and explicitly delegated family health experience.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against [API contracts](../api/API_CONTRACTS.md) and [schema](../database/DATABASE_SCHEMA.md).

## Full application page requirements (94 routes)

### `/`

- Access: Patient / delegated scope.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/page.tsx`.

### `/appointments`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/appointments/page.tsx`.

### `/appointments/[appointmentId]`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/appointments/[appointmentId]/page.tsx`.

### `/appointments/book`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/appointments/book/page.tsx`.

### `/appointments/past`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/appointments/past/page.tsx`.

### `/appointments/upcoming`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/appointments/upcoming/page.tsx`.

### `/billing`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/billing/page.tsx`.

### `/billing/invoices`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/billing/invoices/page.tsx`.

### `/billing/invoices/[invoiceId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/billing/invoices/[invoiceId]/page.tsx`.

### `/bookings`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/bookings/page.tsx`.

### `/bookings/[bookingId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/bookings/[bookingId]/page.tsx`.

### `/bookings/new`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/bookings/new/page.tsx`.

### `/consultations`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/consultations/page.tsx`.

### `/consultations/[consultationId]`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/consultations/[consultationId]/page.tsx`.

### `/consultations/[consultationId]/session`

- Access: Patient / delegated scope.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/consultations/[consultationId]/session/page.tsx`.

### `/dashboard`

- Access: Patient / delegated scope.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/dashboard/page.tsx`.

### `/documents`

- Access: Patient / delegated scope.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/documents/page.tsx`.

### `/documents/[documentId]`

- Access: Patient / delegated scope.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/documents/[documentId]/page.tsx`.

### `/documents/upload`

- Access: Patient / delegated scope.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/documents/upload/page.tsx`.

### `/emergency`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(emergency)/emergency/page.tsx`.

### `/emergency/[requestId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(emergency)/emergency/[requestId]/page.tsx`.

### `/family`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/family/page.tsx`.

### `/family/access`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/family/access/page.tsx`.

### `/family/add`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/family/add/page.tsx`.

### `/family/invitations`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/family/invitations/page.tsx`.

### `/family/members`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/family/members/page.tsx`.

### `/family/members/[memberId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/family/members/[memberId]/page.tsx`.

### `/health`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/page.tsx`.

### `/health-tracking`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health-tracking/page.tsx`.

### `/health-tracking/maternal`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health-tracking/maternal/page.tsx`.

### `/health-tracking/maternal/[episodeId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health-tracking/maternal/[episodeId]/page.tsx`.

### `/health-tracking/monitoring`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health-tracking/monitoring/page.tsx`.

### `/health-tracking/monitoring/[metricId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health-tracking/monitoring/[metricId]/page.tsx`.

### `/health-tracking/preventive`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health-tracking/preventive/page.tsx`.

### `/health/allergies`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/allergies/page.tsx`.

### `/health/care-plans`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/care-plans/page.tsx`.

### `/health/care-plans/[carePlanId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/care-plans/[carePlanId]/page.tsx`.

### `/health/conditions`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/conditions/page.tsx`.

### `/health/diagnoses`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/diagnoses/page.tsx`.

### `/health/diagnostics`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/diagnostics/page.tsx`.

### `/health/diagnostics/[diagnosticId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/diagnostics/[diagnosticId]/page.tsx`.

### `/health/documents`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/documents/page.tsx`.

### `/health/graph`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/graph/page.tsx`.

### `/health/imaging`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/imaging/page.tsx`.

### `/health/immunizations`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/immunizations/page.tsx`.

### `/health/lab-reports`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/lab-reports/page.tsx`.

### `/health/lab-reports/[reportId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/lab-reports/[reportId]/page.tsx`.

### `/health/medical-history`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/medical-history/page.tsx`.

### `/health/medications`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/medications/page.tsx`.

### `/health/medications/[medicationId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/medications/[medicationId]/page.tsx`.

### `/health/overview`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/overview/page.tsx`.

### `/health/passport`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/passport/page.tsx`.

### `/health/prescriptions`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/prescriptions/page.tsx`.

### `/health/prescriptions/[prescriptionId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/prescriptions/[prescriptionId]/page.tsx`.

### `/health/procedures`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/health/procedures/page.tsx`.

### `/health/records`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/records/page.tsx`.

### `/health/records/[recordId]`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/records/[recordId]/page.tsx`.

### `/health/visits/[encounterId]`

- Access: Patient / own patient profile.
- Sections: Visit status, event date, care workspace and linked clinical notes.
- Fields/actions: Read the patient's own encounter and notes; clinical writes remain provider-only.
- Integration: Clinical encounters and clinical notes; patient identity is resolved server-side.
- Acceptance: linked prescription opens its exact visit; unauthorized encounters are not disclosed; loading/error/empty states are handled.
- Target source path: `apps/portal/src/app/(patient)/health/visits/[encounterId]/page.tsx`.

### `/health/timeline`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/timeline/page.tsx`.

### `/health/vitals`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/health/vitals/page.tsx`.

### `/healthcare`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/healthcare/page.tsx`.

### `/healthcare/organizations`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/healthcare/organizations/page.tsx`.

### `/healthcare/packages`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/healthcare/packages/page.tsx`.

### `/healthcare/professionals`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/healthcare/professionals/page.tsx`.

### `/healthcare/services`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/healthcare/services/page.tsx`.

### `/healthcare/specialties`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/healthcare/specialties/page.tsx`.

### `/healthcare/telemedicine`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/healthcare/telemedicine/page.tsx`.

### `/healthcare/tests`

- Access: Patient / delegated scope.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/healthcare/tests/page.tsx`.

### `/intelligence`

- Access: Patient / delegated scope.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/intelligence/page.tsx`.

### `/intelligence/[conversationId]`

- Access: Patient / delegated scope.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/intelligence/[conversationId]/page.tsx`.

### `/intelligence/assistant`

- Access: Patient / delegated scope.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/intelligence/assistant/page.tsx`.

### `/intelligence/report-analysis`

- Access: Patient / delegated scope.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/intelligence/report-analysis/page.tsx`.

### `/messages`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/messages/page.tsx`.

### `/messages/[conversationId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/messages/[conversationId]/page.tsx`.

### `/notifications`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/notifications/page.tsx`.

### `/orders`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/orders/page.tsx`.

### `/orders/[orderId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/orders/[orderId]/page.tsx`.

### `/payments`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/payments/page.tsx`.

### `/payments/[paymentId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/payments/[paymentId]/page.tsx`.

### `/providers`

- Access: Patient / delegated scope.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/providers/page.tsx`.

### `/providers/[connectionId]`

- Access: Patient / delegated scope.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/providers/[connectionId]/page.tsx`.

### `/providers/connect`

- Access: Patient / delegated scope.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/providers/connect/page.tsx`.

### `/providers/connected`

- Access: Patient / delegated scope.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/providers/connected/page.tsx`.

### `/providers/requests`

- Access: Patient / delegated scope.
- Sections: Connection cards, status tabs, search/request form, request details.
- Fields/actions: Request, accept/reject, disconnect; separate consent action.
- Integration: PatientConnections; recipient and patient scope checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/providers/requests/page.tsx`.

### `/settings`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/settings/page.tsx`.

### `/settings/access`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/settings/access/page.tsx`.

### `/settings/access/[grantId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/settings/access/[grantId]/page.tsx`.

### `/settings/consent`

- Access: Patient / delegated scope.
- Sections: Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation.
- Fields/actions: Grant/deny/revoke; resolve link only after checks; show effective access.
- Start visit consent replacement: retain the existing recipient and expiry, let the patient choose which read scopes to keep, and preview those scopes plus encounter-only write before confirmation. Withdraw the existing read-only treatment consent before creating its replacement; if creation fails after withdrawal, offer a grant-only retry. Booking's sharing choice remains read-only.
- Integration: Privacy; connection is not consent; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/settings/consent/page.tsx`.

### `/settings/notifications`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/settings/notifications/page.tsx`.

### `/settings/privacy`

- Access: Patient / delegated scope.
- Sections: Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation.
- Fields/actions: Grant/deny/revoke; resolve link only after checks; show effective access.
- Integration: Privacy; connection is not consent; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/settings/privacy/page.tsx`.

### `/settings/profile`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(patient)/settings/profile/page.tsx`.

### `/share`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(sharing)/share/page.tsx`.

### `/share/[token]`

- Access: Share token + policy; no shared caching.
- Sections: Recipient, purpose, explicit record scope, expiry, status, audit history, confirmation.
- Fields/actions: Grant/deny/revoke; resolve link only after checks; show effective access.
- Integration: Privacy; connection is not consent; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/portal/src/app/(sharing)/share/[token]/page.tsx`.

### `/support`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/support/page.tsx`.

### `/support/[requestId]`

- Access: Patient / delegated scope.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/portal/src/app/(patient)/support/[requestId]/page.tsx`.

## Navigation and consultation refinements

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
