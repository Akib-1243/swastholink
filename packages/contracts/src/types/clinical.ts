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

/** A long-standing problem the patient has. */
export interface ConditionContent {
  readonly encounterId: string | null
  readonly codingSystem: "icd-10" | "icd-11" | "snomed-ct" | null
  readonly code: string | null
  readonly display: string
  readonly clinicalStatus: ClinicalStatus
  readonly onsetDate: string | null
  readonly note: string | null
}

/** Something that was done to the patient. */
export interface ProcedureContent {
  readonly encounterId: string | null
  readonly codingSystem: "icd-10" | "icd-11" | "snomed-ct" | null
  readonly code: string | null
  readonly display: string
  readonly clinicalStatus: ClinicalStatus
  readonly note: string | null
}

/** A vaccine the patient was given. */
export interface ImmunizationContent {
  readonly encounterId: string | null
  readonly codingSystem: "cpt" | "icd-10" | "snomed-ct" | null
  readonly code: string | null
  readonly display: string
  readonly clinicalStatus: ClinicalStatus
  readonly lotNumber: string | null
  readonly manufacturer: string | null
  readonly site: string | null
  readonly route: string | null
}

/** The agreed course of treatment for a patient. */
export interface CarePlanContent {
  readonly title: string
  readonly goalText: string | null
  readonly startsOn: string | null
  readonly endsOn: string | null
}

/** What a prescription says. A patient reads it; only a clinician may write one. */
export interface PrescriptionContent {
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

export interface Consultation {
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
  readonly createdAt: string | null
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
export interface HealthMonitoringPlan {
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
export interface HealthMeasurement {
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
  readonly plan: HealthMonitoringPlan
  readonly measurements: readonly HealthMeasurement[]
}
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
