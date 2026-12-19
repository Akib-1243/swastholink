import type {
  AmendmentReason,
  PatientRecord,
  PatientRecordDetails,
} from "./patient-access"

export type ClinicalStatus = "active" | "inactive" | "resolved"

export interface EncounterContent {
  readonly encounterType:
    "outpatient" | "inpatient" | "emergency" | "teleconsultation" | "home_visit"
  readonly facilityId: string | null
}

export interface ClinicalNoteContent {
  readonly encounterId: string | null
  readonly body: string
}

export interface DiagnosisContent {
  readonly encounterId: string | null
  readonly codingSystem: "icd-10" | "icd-11" | "snomed-ct" | null
  readonly code: string | null
  readonly display: string
  readonly clinicalStatus: ClinicalStatus
}

export interface AllergyContent {
  readonly substance: string
  readonly reaction: string | null
  readonly criticality: "low" | "high" | "unable_to_assess" | null
  readonly clinicalStatus: ClinicalStatus
}

export interface ObservationContent {
  readonly encounterId: string | null
  readonly codeSystem: "loinc" | "snomed-ct" | null
  readonly code: string | null
  readonly display: string
  readonly valueKind: "numeric" | "text" | "boolean"
  /** A numeric value is text, so it is never rounded. */
  readonly value: string | boolean
  readonly unit: string | null
  /** UCUM */
  readonly unitCode: string | null
}

/** A long-term problem. Dates are `YYYY-MM-DD`; only a resolved condition has `resolvedOn`. */
export interface ConditionContent {
  readonly codeSystem: "icd-10" | "icd-11" | "snomed-ct" | null
  readonly code: string | null
  readonly display: string
  readonly onsetOn: string | null
  readonly resolvedOn: string | null
  readonly clinicalStatus: ClinicalStatus
}

export interface ProcedureContent {
  readonly encounterId: string | null
  readonly codeSystem: "snomed-ct" | "icd-10-pcs" | null
  readonly code: string | null
  readonly display: string
  readonly performedAt: string
  /** A professional id. Null when the person has no account here. */
  readonly performedBy: string | null
  readonly outcome: string | null
  readonly status: "completed" | "stopped"
}

export interface ImmunizationContent {
  readonly encounterId: string | null
  readonly vaccineCodeSystem: "cvx" | "snomed-ct" | "icd-11"
  readonly vaccineCode: string
  readonly display: string
  readonly doseNumber: number | null
  readonly lotNumber: string | null
  /** For a dose that was not given, the time this was decided. */
  readonly administeredAt: string
  readonly administeredBy: string | null
  readonly siteCode: string | null
  readonly routeCode: string | null
  readonly status: "completed" | "not_done"
}

export interface CarePlanContent {
  readonly title: string
  readonly goalText: string
  readonly startsOn: string
  readonly endsOn: string | null
}

export type CarePlanState = CarePlanContent & {
  readonly status: "draft" | "active" | "on_hold" | "completed" | "cancelled"
}

export interface ReferralContent {
  readonly encounterId: string | null
  readonly recipientWorkspaceId: string | null
  readonly recipientProfessionalId: string | null
  /** Only for a provider who is not on SwasthoLink, without the other two. */
  readonly recipientName: string | null
  readonly specialtyId: string | null
  readonly urgency: "routine" | "urgent" | "emergency"
  readonly reason: string
}

export type ReferralState = ReferralContent & {
  readonly referringProfessionalId: string
  readonly status: "sent" | "accepted" | "declined" | "completed" | "cancelled"
  readonly answeredAt: string | null
  readonly appointmentId: string | null
  /** Send this with a status change, not `record.version`. */
  readonly version: number
}

/** What the server returns. The extra fields come only from an imported laboratory value. */
export type ObservationState = ObservationContent & {
  readonly valueCodeSystem: "loinc" | "snomed-ct" | null
  readonly valueCode: string | null
  /** The laboratory's own flag, for example "H" for high. Never worked out here. */
  readonly interpretation:
    "N" | "A" | "AA" | "H" | "HH" | "L" | "LL" | "POS" | "NEG" | "IND" | null
  readonly referenceRange: string | null
}

/** An entry in a list. `record.version` is the version to send with a change. */
export type ClinicalEntry<TContent> = TContent & {
  readonly id: string
  readonly record: PatientRecord
}

export type ClinicalEntryDetails<TContent> = TContent & {
  readonly id: string
  readonly record: PatientRecordDetails
}

export type EncounterState = EncounterContent & {
  readonly status: "in_progress" | "completed"
  readonly endedAt: string | null
}

/** A new record, or an empty one made earlier with `patient-records`. */
export type ClinicalEntryTarget =
  | {
      patientId: string
      workspaceId: string
      eventAt: string
      recordId?: never
    }
  | {
      recordId: string
      patientId?: never
      workspaceId?: never
      eventAt?: never
    }

type NullableKeys<T> = {
  [K in keyof T]: null extends T[K] ? K : never
}[keyof T]

/** Fields that may be empty can be left out. */
export type NewClinicalContent<T> = Omit<T, NullableKeys<T>> &
  Partial<Pick<T, NullableKeys<T>>>

/** Either the corrected fields, or `enteredInError` for the whole entry. */
export type ClinicalCorrection<T> = {
  version: number
  reasonCode: AmendmentReason
} & (
  | (Partial<T> & { eventAt?: string; enteredInError?: never })
  | { enteredInError: true }
)

/** What a prescription says. A patient reads it; only a clinician may write one. */
export interface PortalPrescriptionContent {
  readonly encounterId: string | null
  readonly medication: string
  readonly instructions: string
  readonly cancelled: boolean
}

export const consultationStatuses = [
  "scheduled",
  "in_progress",
  "completed",
  "cancelled",
] as const

export type ConsultationStatus = (typeof consultationStatuses)[number]

export interface PortalConsultation {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly appointmentId: string | null
  /** How the consultation happens: in person, by video, by phone. */
  readonly modality: string
  readonly status: ConsultationStatus
  readonly statusLabel: string
  readonly startsAt: string
  readonly endedAt: string | null
  readonly summary: string | null
  readonly professional: {
    readonly id: string
    readonly name: string
  } | null
}

export const familyRelationships = [
  "spouse",
  "parent",
  "child",
  "sibling",
  "guardian",
  "caregiver",
  "other",
] as const

export type FamilyRelationship = (typeof familyRelationships)[number]

export interface FamilyMember {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly displayName: string
  readonly relationshipType: FamilyRelationship
  readonly relationshipLabel: string
  readonly phone: string | null
  readonly email: string | null
  readonly isEmergencyContact: boolean
  readonly isEmergencyPrimary: boolean
  readonly notes: string | null
  readonly revokedAt: string | null
  readonly createdAt: string | null
}

export interface PatientDelegate {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly familyMemberId: string
  readonly familyMemberName: string | null
  readonly delegateUserId: string | null
  readonly relationshipType: string
  readonly validFrom: string
  readonly validUntil: string | null
  readonly revokedAt: string | null
  /** Where the relationship stands. `legacy` means it predates invitations. */
  readonly status: RelationshipStatus
  readonly statusLabel: string
  /** When the invitation was sent. Null when the row was never an invitation. */
  readonly invitationSentAt: string | null
  /** The deadline for answering. Separate from the relationship's validity. */
  readonly expiresAt: string | null
  readonly acceptedAt: string | null
  readonly declinedAt: string | null
  readonly createdAt: string | null
}

/**
 * Where a patient relationship stands.
 *
 * `legacy` is not a stored value. It is what a relationship recorded before
 * invitations existed reads as, because its status is null. Such a
 * relationship was never sent to anybody and was never accepted.
 */
export const relationshipStatuses = [
  "pending",
  "accepted",
  "declined",
  "expired",
  "revoked",
  "legacy",
] as const

export type RelationshipStatus = (typeof relationshipStatuses)[number]

/** The body of an accept or a decline. */
export interface AnswerRelationshipInvitation {
  /** The version the invitee read. A stale version is refused. */
  readonly version: number
}

/** The body of a withdrawal. */
export interface WithdrawRelationship {
  /**
   * The version the patient read. Optional, because a relationship recorded
   * before the invitation lifecycle existed is withdrawn without one, but a
   * stale version is refused.
   */
  readonly version?: number
}

/** The kinds of value a patient can track. */
export const healthMetrics = [
  "blood_pressure",
  "blood_glucose",
  "weight",
  "heart_rate",
  "temperature",
  "spo2",
  "steps",
  "sleep",
] as const

export type HealthMetric = (typeof healthMetrics)[number]

export const healthTargetDirections = ["within", "below", "above"] as const

export type HealthTargetDirection = (typeof healthTargetDirections)[number]

/** What the patient is keeping an eye on, and the target they set themselves. */
export interface PortalHealthMonitoringPlan {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly name: string
  readonly metricType: HealthMetric
  readonly metricLabel: string
  readonly unit: string
  readonly targetValue: number | null
  readonly targetDirection: HealthTargetDirection
  readonly targetLabel: string
  readonly frequencyDays: number
  readonly startedAt: string | null
  readonly endedAt: string | null
  readonly notes: string | null
  readonly createdAt: string | null
}

/** One reading taken by the patient. */
export interface PortalHealthMeasurement {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly planId: string | null
  readonly metricType: HealthMetric
  readonly metricLabel: string
  readonly unit: string
  readonly value: number
  readonly measuredAt: string | null
  readonly source: string
  readonly notes: string | null
  readonly createdAt: string | null
}

/** One plan together with the readings recorded against it. */
export interface HealthMonitoringPlanDetails {
  readonly plan: PortalHealthMonitoringPlan
  readonly measurements: readonly PortalHealthMeasurement[]
}

export type ClinicalDecisionReviewStatus = "open" | "accepted" | "rejected"

export interface ClinicalDecisionReview {
  readonly id: string
  readonly version: number
  readonly recordId: string
  readonly aiRequestId: string | null
  readonly ruleKey: string | null
  readonly recommendation: string
  readonly status: ClinicalDecisionReviewStatus
  readonly reviewerId: string | null
  readonly reviewedAt: string | null
  readonly decisionReason: string | null
  readonly createdAt: string | null
  readonly updatedAt: string | null
}

export interface AcceptClinicalDecisionReviewInput {
  readonly version: number
  readonly decisionReason?: string | null
}

export interface RejectClinicalDecisionReviewInput {
  readonly version: number
  readonly decisionReason: string
}
