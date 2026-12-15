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
