# SwasthoLink — Provider Specification

**Status:** Specification; implementation and release evidence are tracked separately.

## Purpose and layout

Workspace-scoped professional and organization operations.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against [API contracts](../api/API_CONTRACTS.md) and [schema](../database/DATABASE_SCHEMA.md).

## Full application page requirements (199 routes)

### `/`

- Access: Identity / workspace entry.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/page.tsx`.

### `/invitations`

- Access: Identity / workspace entry.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(onboarding)/invitations/page.tsx`.

### `/join`

- Access: Identity / workspace entry.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(onboarding)/join/page.tsx`.

### `/notifications`

- Access: Identity / workspace entry.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/notifications/page.tsx`.

### `/onboarding/organization`

- Access: Identity / workspace entry.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(onboarding)/onboarding/organization/page.tsx`.

### `/onboarding/professional`

- Access: Identity / workspace entry.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(onboarding)/onboarding/professional/page.tsx`.

### `/settings`

- Access: Identity / workspace entry.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/settings/page.tsx`.

### `/w/[workspaceId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/page.tsx`.

### `/w/[workspaceId]/admissions`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/admissions/page.tsx`.

### `/w/[workspaceId]/admissions/[admissionId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/admissions/[admissionId]/page.tsx`.

### `/w/[workspaceId]/analytics`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/analytics/page.tsx`.

### `/w/[workspaceId]/appointments`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/page.tsx`.

### `/w/[workspaceId]/appointments/[appointmentId]`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/[appointmentId]/page.tsx`.

### `/w/[workspaceId]/appointments/availability`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/availability/page.tsx`.

### `/w/[workspaceId]/appointments/calendar`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/calendar/page.tsx`.

### `/w/[workspaceId]/appointments/completed`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/completed/page.tsx`.

### `/w/[workspaceId]/appointments/requests`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/requests/page.tsx`.

### `/w/[workspaceId]/appointments/upcoming`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/appointments/upcoming/page.tsx`.

### `/w/[workspaceId]/availability`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/availability/page.tsx`.

### `/w/[workspaceId]/beds`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/beds/page.tsx`.

### `/w/[workspaceId]/billing`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/billing/page.tsx`.

### `/w/[workspaceId]/billing/charges`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/billing/charges/page.tsx`.

### `/w/[workspaceId]/billing/estimates`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/billing/estimates/page.tsx`.

### `/w/[workspaceId]/billing/invoices`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/billing/invoices/page.tsx`.

### `/w/[workspaceId]/billing/invoices/[invoiceId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/billing/invoices/[invoiceId]/page.tsx`.

### `/w/[workspaceId]/billing/pricing`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/billing/pricing/page.tsx`.

### `/w/[workspaceId]/blood-services`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/blood-services/page.tsx`.

### `/w/[workspaceId]/bookings`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/bookings/page.tsx`.

### `/w/[workspaceId]/bookings/[bookingId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/bookings/[bookingId]/page.tsx`.

### `/w/[workspaceId]/care`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/page.tsx`.

### `/w/[workspaceId]/care/caregivers`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/caregivers/page.tsx`.

### `/w/[workspaceId]/care/enrollment`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/enrollment/page.tsx`.

### `/w/[workspaceId]/care/episodes`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/episodes/page.tsx`.

### `/w/[workspaceId]/care/episodes/[episodeId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/episodes/[episodeId]/page.tsx`.

### `/w/[workspaceId]/care/escalations`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/escalations/page.tsx`.

### `/w/[workspaceId]/care/medication-support`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/medication-support/page.tsx`.

### `/w/[workspaceId]/care/monitoring`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/monitoring/page.tsx`.

### `/w/[workspaceId]/care/patients`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/patients/page.tsx`.

### `/w/[workspaceId]/care/plans`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/plans/page.tsx`.

### `/w/[workspaceId]/care/plans/[carePlanId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/plans/[carePlanId]/page.tsx`.

### `/w/[workspaceId]/care/programs`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/programs/page.tsx`.

### `/w/[workspaceId]/care/rehabilitation`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/rehabilitation/page.tsx`.

### `/w/[workspaceId]/care/tasks`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/tasks/page.tsx`.

### `/w/[workspaceId]/care/transitions`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/transitions/page.tsx`.

### `/w/[workspaceId]/care/visits`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/care/visits/page.tsx`.

### `/w/[workspaceId]/clinical`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/page.tsx`.

### `/w/[workspaceId]/clinical/allergies`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/allergies/page.tsx`.

### `/w/[workspaceId]/clinical/care-plans`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/care-plans/page.tsx`.

### `/w/[workspaceId]/clinical/collaboration`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/collaboration/page.tsx`.

### `/w/[workspaceId]/clinical/conditions`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/conditions/page.tsx`.

### `/w/[workspaceId]/clinical/diagnoses`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/diagnoses/page.tsx`.

### `/w/[workspaceId]/clinical/encounters`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/page.tsx`.

### `/w/[workspaceId]/clinical/encounters/[encounterId]`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/encounters/[encounterId]/page.tsx`.

### `/w/[workspaceId]/clinical/notes`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/notes/page.tsx`.

### `/w/[workspaceId]/clinical/observations`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/observations/page.tsx`.

### `/w/[workspaceId]/clinical/procedures`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/procedures/page.tsx`.

### `/w/[workspaceId]/clinical/referrals`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/clinical/referrals/page.tsx`.

### `/w/[workspaceId]/critical-care`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/critical-care/page.tsx`.

### `/w/[workspaceId]/dashboard`

- Access: Workspace membership + capability.
- Sections: Context selector, summary cards, actionable queues, recent activity, empty state.
- Fields/actions: Navigate to authorized tasks; switch context safely.
- Integration: Scoped dashboard projection; no unauthorized aggregate.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/dashboard/page.tsx`.

### `/w/[workspaceId]/diagnostics`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/page.tsx`.

### `/w/[workspaceId]/diagnostics/imaging`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/imaging/page.tsx`.

### `/w/[workspaceId]/diagnostics/laboratory`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/laboratory/page.tsx`.

### `/w/[workspaceId]/diagnostics/orders`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/page.tsx`.

### `/w/[workspaceId]/diagnostics/orders/[orderId]`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/orders/[orderId]/page.tsx`.

### `/w/[workspaceId]/diagnostics/processing`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/processing/page.tsx`.

### `/w/[workspaceId]/diagnostics/reports`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/reports/page.tsx`.

### `/w/[workspaceId]/diagnostics/results`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/page.tsx`.

### `/w/[workspaceId]/diagnostics/results/[resultId]`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/results/[resultId]/page.tsx`.

### `/w/[workspaceId]/diagnostics/specimens`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/diagnostics/specimens/page.tsx`.

### `/w/[workspaceId]/discharge`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/discharge/page.tsx`.

### `/w/[workspaceId]/documents`

- Access: Workspace membership + capability.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/documents/page.tsx`.

### `/w/[workspaceId]/documents/[documentId]`

- Access: Workspace membership + capability.
- Sections: Document list/detail, metadata, upload progress, restricted download, quarantine state.
- Fields/actions: Upload, preview/download, archive as permitted.
- Integration: DocumentManagement; private storage and authorization every use.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/documents/[documentId]/page.tsx`.

### `/w/[workspaceId]/emergency`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/emergency/page.tsx`.

### `/w/[workspaceId]/finance`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/page.tsx`.

### `/w/[workspaceId]/finance/accounting`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/accounting/page.tsx`.

### `/w/[workspaceId]/finance/claims`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/claims/page.tsx`.

### `/w/[workspaceId]/finance/compensation`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/compensation/page.tsx`.

### `/w/[workspaceId]/finance/coverage`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/coverage/page.tsx`.

### `/w/[workspaceId]/finance/ledgers`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/ledgers/page.tsx`.

### `/w/[workspaceId]/finance/payables`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/payables/page.tsx`.

### `/w/[workspaceId]/finance/payments`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/payments/page.tsx`.

### `/w/[workspaceId]/finance/receivables`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/receivables/page.tsx`.

### `/w/[workspaceId]/finance/reconciliation`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/reconciliation/page.tsx`.

### `/w/[workspaceId]/finance/refunds`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/refunds/page.tsx`.

### `/w/[workspaceId]/finance/settlements`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/finance/settlements/page.tsx`.

### `/w/[workspaceId]/fulfillment`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/fulfillment/page.tsx`.

### `/w/[workspaceId]/governance`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/governance/page.tsx`.

### `/w/[workspaceId]/inpatient`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/inpatient/page.tsx`.

### `/w/[workspaceId]/integrations`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/page.tsx`.

### `/w/[workspaceId]/integrations/connections`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/page.tsx`.

### `/w/[workspaceId]/integrations/connections/[connectionId]`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/connections/[connectionId]/page.tsx`.

### `/w/[workspaceId]/integrations/exchanges`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/page.tsx`.

### `/w/[workspaceId]/integrations/exchanges/[exchangeId]`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/exchanges/[exchangeId]/page.tsx`.

### `/w/[workspaceId]/integrations/mappings`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/mappings/page.tsx`.

### `/w/[workspaceId]/integrations/reconciliation`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/reconciliation/page.tsx`.

### `/w/[workspaceId]/integrations/synchronization`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/synchronization/page.tsx`.

### `/w/[workspaceId]/integrations/systems`

- Access: Workspace membership + capability.
- Sections: Workspace context, status summary, system/connection list or detail, exchange timeline, provenance and redacted error panel.
- Fields/actions: Configure authorized system; activate/revoke; inspect/retry eligible transaction.
- Integration: Interoperability; secret values never returned; scoped integration capability.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/integrations/systems/page.tsx`.

### `/w/[workspaceId]/intelligence`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/page.tsx`.

### `/w/[workspaceId]/intelligence/assistant`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/assistant/page.tsx`.

### `/w/[workspaceId]/intelligence/assistant/[conversationId]`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/assistant/[conversationId]/page.tsx`.

### `/w/[workspaceId]/intelligence/clinical-summary`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/clinical-summary/page.tsx`.

### `/w/[workspaceId]/intelligence/history`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/history/page.tsx`.

### `/w/[workspaceId]/intelligence/knowledge`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/knowledge/page.tsx`.

### `/w/[workspaceId]/intelligence/tasks`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/tasks/page.tsx`.

### `/w/[workspaceId]/intelligence/workflows`

- Access: Workspace membership + capability.
- Sections: Source selector, question/task input, progress, answer, source references, warnings and model and processing status.
- Fields/actions: Choose authorized records, submit, inspect evidence; no autonomous clinical action.
- Integration: Assistance via Laravel; private AI; no-store.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/intelligence/workflows/page.tsx`.

### `/w/[workspaceId]/listings`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/listings/page.tsx`.

### `/w/[workspaceId]/listings/[listingId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/listings/[listingId]/page.tsx`.

### `/w/[workspaceId]/messages`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/messages/page.tsx`.

### `/w/[workspaceId]/messages/[conversationId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/messages/[conversationId]/page.tsx`.

### `/w/[workspaceId]/nursing`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/nursing/page.tsx`.

### `/w/[workspaceId]/offerings`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/offerings/page.tsx`.

### `/w/[workspaceId]/offerings/[offeringId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/offerings/[offeringId]/page.tsx`.

### `/w/[workspaceId]/orders`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/orders/page.tsx`.

### `/w/[workspaceId]/orders/[orderId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/orders/[orderId]/page.tsx`.

### `/w/[workspaceId]/outpatient`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/outpatient/page.tsx`.

### `/w/[workspaceId]/patients`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/access`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/access/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/care-plans`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/care-plans/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/diagnostics`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/diagnostics/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/documents`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/documents/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/encounters`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/encounters/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/health-profile`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/health-profile/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/prescriptions`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/prescriptions/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/profile`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/profile/page.tsx`.

### `/w/[workspaceId]/patients/[patientId]/timeline`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/[patientId]/timeline/page.tsx`.

### `/w/[workspaceId]/patients/connect`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/connect/page.tsx`.

### `/w/[workspaceId]/patients/directory`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/directory/page.tsx`.

### `/w/[workspaceId]/patients/registration`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/registration/page.tsx`.

### `/w/[workspaceId]/patients/requests`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/requests/page.tsx`.

### `/w/[workspaceId]/patients/search`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/patients/search/page.tsx`.

### `/w/[workspaceId]/pharmacy`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/page.tsx`.

### `/w/[workspaceId]/pharmacy/catalog`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/catalog/page.tsx`.

### `/w/[workspaceId]/pharmacy/dispensing`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/dispensing/page.tsx`.

### `/w/[workspaceId]/pharmacy/inventory`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/inventory/page.tsx`.

### `/w/[workspaceId]/pharmacy/refills`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/pharmacy/refills/page.tsx`.

### `/w/[workspaceId]/practice`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/page.tsx`.

### `/w/[workspaceId]/practice/credentials`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/credentials/page.tsx`.

### `/w/[workspaceId]/practice/profile`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/profile/page.tsx`.

### `/w/[workspaceId]/practice/schedule`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/schedule/page.tsx`.

### `/w/[workspaceId]/practice/specialties`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/practice/specialties/page.tsx`.

### `/w/[workspaceId]/prescriptions`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/page.tsx`.

### `/w/[workspaceId]/prescriptions/[prescriptionId]`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/prescriptions/[prescriptionId]/page.tsx`.

### `/w/[workspaceId]/promotions`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/promotions/page.tsx`.

### `/w/[workspaceId]/quality`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/quality/page.tsx`.

### `/w/[workspaceId]/queues`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/queues/page.tsx`.

### `/w/[workspaceId]/reports`

- Access: Workspace membership + capability.
- Sections: Patient context, source and dates, list/detail or authorized projection, clinical status, provenance.
- Fields/actions: Read authorized records; clinician-only entry/amendment where route permits; patient sharing separate.
- Integration: PersonalHealth/Clinical/Diagnostics/MedicationManagement as applicable; patient/workspace/consent check.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/reports/page.tsx`.

### `/w/[workspaceId]/reservations`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/reservations/page.tsx`.

### `/w/[workspaceId]/response`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/page.tsx`.

### `/w/[workspaceId]/response/active-responses`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/active-responses/page.tsx`.

### `/w/[workspaceId]/response/assignments`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/assignments/page.tsx`.

### `/w/[workspaceId]/response/coverage`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/coverage/page.tsx`.

### `/w/[workspaceId]/response/dispatch`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/dispatch/page.tsx`.

### `/w/[workspaceId]/response/fleet`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/fleet/page.tsx`.

### `/w/[workspaceId]/response/handovers`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/handovers/page.tsx`.

### `/w/[workspaceId]/response/incidents`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/incidents/page.tsx`.

### `/w/[workspaceId]/response/medical-transfers`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/medical-transfers/page.tsx`.

### `/w/[workspaceId]/response/prehospital`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/prehospital/page.tsx`.

### `/w/[workspaceId]/response/readiness`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/readiness/page.tsx`.

### `/w/[workspaceId]/response/requests`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/requests/page.tsx`.

### `/w/[workspaceId]/response/requests/[requestId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/requests/[requestId]/page.tsx`.

### `/w/[workspaceId]/response/responders`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/responders/page.tsx`.

### `/w/[workspaceId]/response/transportation`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/response/transportation/page.tsx`.

### `/w/[workspaceId]/reviews`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(service-operations)/reviews/page.tsx`.

### `/w/[workspaceId]/safety`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/safety/page.tsx`.

### `/w/[workspaceId]/settings`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/settings/page.tsx`.

### `/w/[workspaceId]/supply`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/page.tsx`.

### `/w/[workspaceId]/supply/batches`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/batches/page.tsx`.

### `/w/[workspaceId]/supply/catalog`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/catalog/page.tsx`.

### `/w/[workspaceId]/supply/distribution`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/distribution/page.tsx`.

### `/w/[workspaceId]/supply/inventory`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/inventory/page.tsx`.

### `/w/[workspaceId]/supply/procurement`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/procurement/page.tsx`.

### `/w/[workspaceId]/supply/purchase-orders`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/purchase-orders/page.tsx`.

### `/w/[workspaceId]/supply/purchase-orders/[purchaseOrderId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/purchase-orders/[purchaseOrderId]/page.tsx`.

### `/w/[workspaceId]/supply/recalls`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/recalls/page.tsx`.

### `/w/[workspaceId]/supply/receiving`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/receiving/page.tsx`.

### `/w/[workspaceId]/supply/requisitions`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/requisitions/page.tsx`.

### `/w/[workspaceId]/supply/returns`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/returns/page.tsx`.

### `/w/[workspaceId]/supply/suppliers`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/suppliers/page.tsx`.

### `/w/[workspaceId]/supply/transfers`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/transfers/page.tsx`.

### `/w/[workspaceId]/supply/warehouses`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/supply/warehouses/page.tsx`.

### `/w/[workspaceId]/telemedicine`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/page.tsx`.

### `/w/[workspaceId]/telemedicine/[consultationId]`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/[consultationId]/page.tsx`.

### `/w/[workspaceId]/telemedicine/[consultationId]/session`

- Access: Workspace membership + capability.
- Sections: Date/calendar, appointment status, participant and time zone, details, confirmation.
- Fields/actions: Select slot, book/cancel/reschedule only via allowed transition.
- Integration: CareDelivery; concurrency and participant checks.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/telemedicine/[consultationId]/session/page.tsx`.

### `/w/[workspaceId]/theatre`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/theatre/page.tsx`.

### `/w/[workspaceId]/transfers`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/transfers/page.tsx`.

### `/w/[workspaceId]/wards`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/(facility-operations)/wards/page.tsx`.

### `/w/[workspaceId]/workspace`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/page.tsx`.

### `/w/[workspaceId]/workspace/departments`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/departments/page.tsx`.

### `/w/[workspaceId]/workspace/departments/[departmentId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/departments/[departmentId]/page.tsx`.

### `/w/[workspaceId]/workspace/locations`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/page.tsx`.

### `/w/[workspaceId]/workspace/locations/[locationId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/locations/[locationId]/page.tsx`.

### `/w/[workspaceId]/workspace/members`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/page.tsx`.

### `/w/[workspaceId]/workspace/members/[memberId]`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/members/[memberId]/page.tsx`.

### `/w/[workspaceId]/workspace/profile`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/profile/page.tsx`.

### `/w/[workspaceId]/workspace/resources`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/resources/page.tsx`.

### `/w/[workspaceId]/workspace/roles`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/roles/page.tsx`.

### `/w/[workspaceId]/workspace/services`

- Access: Workspace membership + capability.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/provider/src/app/(provider)/w/[workspaceId]/workspace/services/page.tsx`.

### `/workspaces`

- Access: Identity / workspace entry.
- Sections: Application shell, breadcrumb, feature-specific list/detail or settings panel, action area.
- Fields/actions: Read or update allowlisted fields; confirm consequential action.
- Integration: Owning module from route registry; finalize exact operation mapping before coding.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/provider/src/app/(provider)/workspaces/page.tsx`.

## Navigation and consultation refinements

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
