/** Fields every care record has. `version` goes back with each status change. */
export interface CareRecord<TStatus extends string> {
  readonly id: string
  readonly status: TStatus
  readonly version: number
  readonly createdAt: string
}

/** The patient and workspace of the episode the work belongs to. */
interface EpisodeRecord<TStatus extends string> extends CareRecord<TStatus> {
  readonly episodeId: string
  readonly patientId: string
  readonly workspaceId: string
}

export type ConsultationModality = "in_person" | "video" | "home"

export interface Consultation extends CareRecord<
  "in_progress" | "completed" | "cancelled"
> {
  readonly patientId: string
  readonly workspaceId: string
  readonly encounterId: string
  readonly appointmentId: string | null
  readonly modality: ConsultationModality
}

export interface CreateConsultationRequest {
  /** An encounter that is still in progress. */
  readonly encounterId: string
  readonly appointmentId?: string | null
  readonly modality: ConsultationModality
}

/** Not shown to the patient. */
export interface CareCoordinationCase extends CareRecord<"open" | "closed"> {
  readonly patientId: string
  readonly workspaceId: string
  readonly episodeId: string | null
  readonly coordinatorProfessionalId: string | null
  readonly summary: string | null
  readonly closedAt: string | null
}

export interface CreateCareCoordinationCaseRequest {
  readonly patientId: string
  readonly workspaceId: string
  readonly episodeId?: string | null
  readonly coordinatorProfessionalId: string
  readonly summary?: string | null
}

export interface CareProgram extends CareRecord<"draft" | "active" | "closed"> {
  readonly workspaceId: string
  readonly name: string
  readonly description: string | null
  readonly conditionCode: string | null
}

export interface CreateCareProgramRequest {
  readonly workspaceId: string
  readonly name: string
  readonly description?: string | null
  readonly conditionCode?: string | null
}

export interface CareEnrollment extends CareRecord<
  "active" | "completed" | "withdrawn"
> {
  readonly programId: string
  readonly programName: string
  readonly patientId: string
  readonly workspaceId: string
  readonly enrolledAt: string
  readonly endedAt: string | null
  readonly endReasonCode: string | null
}

export interface CreateCareEnrollmentRequest {
  readonly programId: string
  readonly patientId: string
}

export interface CareEpisode extends CareRecord<
  "planned" | "active" | "on_hold" | "completed" | "cancelled"
> {
  readonly patientId: string
  readonly workspaceId: string
  readonly enrollmentId: string | null
  readonly leadProfessionalId: string | null
  readonly title: string
  readonly startsAt: string
  /** The expected end, and after completion or cancellation the real one. */
  readonly endsAt: string | null
}

export interface CreateCareEpisodeRequest {
  readonly patientId: string
  readonly workspaceId: string
  readonly title: string
  readonly startsAt: string
  readonly endsAt?: string | null
  readonly enrollmentId?: string | null
  readonly leadProfessionalId?: string | null
}

export interface CaregiverAssignment extends EpisodeRecord<"active" | "ended"> {
  readonly professionalId: string | null
  readonly professionalName: string | null
  readonly roleCode: string
  /** `YYYY-MM-DD`. */
  readonly startsOn: string
  readonly endsOn: string | null
}

export interface CreateCaregiverAssignmentRequest {
  readonly episodeId: string
  readonly professionalId: string
  readonly roleCode: string
  readonly startsOn: string
  readonly endsOn?: string | null
}

export interface CareVisit extends EpisodeRecord<
  "planned" | "in_progress" | "completed" | "missed" | "cancelled"
> {
  readonly professionalId: string
  readonly scheduledAt: string
  readonly arrivedAt: string | null
  readonly finishedAt: string | null
  readonly encounterId: string | null
}

export interface CreateCareVisitRequest {
  readonly episodeId: string
  readonly professionalId: string
  readonly scheduledAt: string
}

export interface CareTask extends EpisodeRecord<"open" | "done" | "cancelled"> {
  readonly assignedProfessionalId: string | null
  readonly title: string
  readonly details: string | null
  readonly dueAt: string | null
  readonly completedAt: string | null
  readonly completedByProfessionalId: string | null
}

export interface CreateCareTaskRequest {
  readonly episodeId: string
  readonly title: string
  readonly details?: string | null
  readonly dueAt?: string | null
  readonly assignedProfessionalId?: string | null
}

export interface HomeCarePlan extends EpisodeRecord<
  "draft" | "active" | "ended"
> {
  readonly instructions: string | null
  /** How to get into the home. */
  readonly accessNotes: string | null
}

export interface CreateHomeCarePlanRequest {
  readonly episodeId: string
  readonly instructions: string
  readonly accessNotes?: string | null
}

export interface RehabilitationSession extends EpisodeRecord<
  "planned" | "completed" | "missed" | "cancelled"
> {
  readonly professionalId: string
  readonly sessionNumber: number
  readonly scheduledAt: string
  readonly noteRecordId: string | null
}

export interface CreateRehabilitationSessionRequest {
  readonly episodeId: string
  readonly professionalId: string
  readonly scheduledAt: string
}

/** One contact with a patient. It is never changed, and not shown to the patient. */
export interface PatientEngagementEvent {
  readonly id: string
  readonly patientId: string
  readonly workspaceId: string
  readonly channel: "in_app" | "email" | "sms" | "phone" | "visit"
  readonly eventType: string
  readonly occurredAt: string
  readonly recordedByProfessionalId: string | null
  readonly createdAt: string
}

export type CreatePatientEngagementEventRequest = Pick<
  PatientEngagementEvent,
  "patientId" | "workspaceId" | "channel" | "eventType" | "occurredAt"
>

export interface FollowUp extends CareRecord<
  "due" | "booked" | "completed" | "missed" | "cancelled"
> {
  readonly patientId: string
  readonly workspaceId: string
  readonly episodeId: string | null
  readonly sourceEncounterId: string | null
  readonly appointmentId: string | null
  readonly reason: string | null
  /** `YYYY-MM-DD`. */
  readonly dueOn: string
}

export interface CreateFollowUpRequest {
  readonly patientId: string
  readonly workspaceId: string
  readonly episodeId?: string | null
  readonly sourceEncounterId?: string | null
  readonly reason?: string | null
  readonly dueOn: string
}

/** Not shown to the patient. */
export interface CareEscalation extends EpisodeRecord<
  "open" | "acknowledged" | "resolved"
> {
  readonly reasonCode: string
  readonly severity: "low" | "medium" | "high"
  readonly raisedByProfessionalId: string | null
  readonly assignedProfessionalId: string | null
  readonly raisedAt: string
  readonly acknowledgedAt: string | null
  readonly resolvedAt: string | null
}

export interface CreateCareEscalationRequest {
  readonly episodeId: string
  readonly reasonCode: string
  readonly severity: CareEscalation["severity"]
  readonly assignedProfessionalId?: string | null
}

/** A request to another workspace to take over the care. It gives no access to records. */
export interface CareTransition extends CareRecord<
  "requested" | "accepted" | "declined" | "completed" | "cancelled"
> {
  readonly episodeId: string
  readonly episodeTitle: string
  readonly patientId: string
  readonly fromWorkspaceId: string
  readonly toWorkspaceId: string
  readonly answeredAt: string | null
}

export interface CreateCareTransitionRequest {
  readonly episodeId: string
  readonly toWorkspaceId: string
}

/** One dose the care team helps the patient to take. */
export interface MedicationSupportTask extends EpisodeRecord<
  "due" | "taken" | "missed" | "skipped"
> {
  readonly prescriptionItemId: string
  readonly medicationName: string
  readonly doseText: string
  readonly dueAt: string
  readonly confirmedAt: string | null
  readonly confirmedByProfessionalId: string | null
}

export interface CreateMedicationSupportTaskRequest {
  readonly episodeId: string
  readonly prescriptionItemId: string
  readonly dueAt: string
}

export type TelehealthSessionStatus = "scheduled" | "live" | "ended" | "failed"

export type TelehealthProvider = "internal" | "livekit" | "jitsi" | "daily"

export interface TelehealthSession {
  readonly id: string
  readonly version: number
  readonly consultationId: string
  readonly providerKey: TelehealthProvider | string
  readonly status: TelehealthSessionStatus
  readonly startsAt: string | null
  readonly endsAt: string | null
  readonly recordingAllowed: boolean
  readonly createdAt: string | null
  readonly updatedAt: string | null
}

export interface CreateTelehealthSessionInput {
  readonly consultationId: string
  readonly providerKey: TelehealthProvider
  readonly startsAt?: string | null
}

export interface EndTelehealthSessionInput {
  readonly version: number
}

// ---- Appointments (CareDelivery/Appointments and Scheduling) ----

export const appointmentStatuses = [
  "pending",
  "requested",
  "confirmed",
  "checked_in",
  "completed",
  "cancelled",
  "no_show",
  "declined",
] as const
export type AppointmentStatus = (typeof appointmentStatuses)[number]

export const appointmentVisitTypes = [
  "first",
  "follow_up",
  "report_review",
] as const
export type AppointmentVisitType = (typeof appointmentVisitTypes)[number]

export type AppointmentVisitMode = "in_person" | "video" | "home"

export const recordSharingOutcomes = [
  "not_requested",
  "granted",
  "already_shared",
  "existing_limited",
] as const
export type RecordSharing = (typeof recordSharingOutcomes)[number]

/** The answer to `POST /api/v1/slots/{id}/book`: the new appointment and what actually happened. */
export interface SlotBooking {
  readonly id: string
  readonly status: AppointmentStatus
  /** What happened to the optional record share; `existing_limited` keeps a narrower consent unchanged. */
  readonly recordSharing: RecordSharing
}

/** The booking form's body for `POST /api/v1/slots/{id}/book`. */
export interface BookSlotRequest {
  readonly reason?: string | null
  readonly visitType?: AppointmentVisitType
  /** Ticking the box asks to share the whole record with the clinic. */
  readonly shareRecord?: boolean
}

/** One of the signed-in patient's own appointments, from `/api/v1/my/appointments`. */
export interface PatientAppointment {
  readonly id: string
  readonly version: number
  readonly status: AppointmentStatus
  readonly startsAt: string | null
  readonly endsAt: string | null
  readonly visitMode: AppointmentVisitMode
  readonly visitType: AppointmentVisitType
  readonly serialNumber: number | null
  readonly reason: string | null
  readonly feeMinor: number | null
  readonly currency: string | null
  readonly cancelReasonCode: string | null
  readonly cancelledAt: string | null
  readonly rescheduledFromId: string | null
  readonly professionalId: string
  readonly professionalName: string
  readonly professionalSlug: string | null
}

/** A row of the platform staff view. Status and timing only: no patient or reason. */
export interface PlatformAppointment {
  readonly id: string
  readonly status: AppointmentStatus
  readonly startsAt: string | null
  readonly visitMode: AppointmentVisitMode
  readonly cancelReasonCode: string | null
  readonly workspaceId: string
  readonly workspaceName: string
  readonly professionalName: string
  readonly createdAt: string | null
  readonly updatedAt: string | null
}

/** A booking row of the platform staff view. */
export interface PlatformBooking {
  readonly id: string
  readonly status: string
  readonly workspaceId: string
  readonly workspaceName: string
  readonly serviceOfferingId: string | null
  readonly appointmentId: string | null
  readonly createdAt: string | null
  readonly updatedAt: string | null
}
