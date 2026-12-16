import type {
  AllergyContent,
  CarePlanState,
  ClinicalNoteContent,
  ConditionContent,
  DiagnosisContent,
  EncounterState,
  ImmunizationContent,
  ObservationState,
  ProcedureContent,
  ReferralState,
} from "./clinical"
import type { DiagnosticResultContent } from "./diagnostics"
import type {
  MedicationReconciliationState,
  PrescriptionState,
} from "./medication"
import type {
  ClinicalRecordKind,
  ConsentPurpose,
  Patient,
  PatientRecord,
  ProviderReference,
} from "./patient-access"

type RecordOf<TKind extends ClinicalRecordKind, TContent> = {
  readonly record: PatientRecord & { readonly recordKind: TKind }
  readonly content: ({ readonly id: string } & TContent) | null
}

export type AllergyRecord = RecordOf<"allergy", AllergyContent>
export type DiagnosisRecord = RecordOf<"diagnosis", DiagnosisContent>
export type ObservationRecord = RecordOf<"observation", ObservationState>
export type EncounterRecord = RecordOf<"encounter", EncounterState>
export type ClinicalNoteRecord = RecordOf<"clinical_note", ClinicalNoteContent>

export type DiagnosticReportRecord = RecordOf<
  "diagnostic_report",
  DiagnosticResultContent
>

/** One record of any kind with its content. `content` is null for kinds that have none yet. */
export type HealthRecord =
  | AllergyRecord
  | DiagnosisRecord
  | ObservationRecord
  | EncounterRecord
  | ClinicalNoteRecord
  | DiagnosticReportRecord
  | RecordOf<"prescription", PrescriptionState>
  | RecordOf<"condition", ConditionContent>
  | RecordOf<"procedure", ProcedureContent>
  | RecordOf<"immunization", ImmunizationContent>
  | RecordOf<"care_plan", CarePlanState>
  | RecordOf<"referral", ReferralState>
  | RecordOf<"medication_reconciliation", MedicationReconciliationState>

export interface HealthSummarySection<TRecord> {
  /**
   * False when the reader may not open every record of this kind. Say "not shared",
   * never "none", when an incomplete section is empty.
   */
  readonly complete: boolean
  readonly total: number
  readonly items: readonly TRecord[]
}

export interface HealthSections {
  readonly allergies: HealthSummarySection<AllergyRecord>
  readonly diagnoses: HealthSummarySection<DiagnosisRecord>
  readonly observations: HealthSummarySection<ObservationRecord>
  readonly encounters: HealthSummarySection<EncounterRecord>
  readonly reports: HealthSummarySection<DiagnosticReportRecord>
}

export type HealthSectionName = keyof HealthSections

export interface HealthProfile {
  readonly patient: Patient
  readonly sections: HealthSections
}

export interface HealthPassport {
  readonly patient: Patient
  readonly generatedAt: string
  /** True when a new passport would be different. */
  readonly outdated: boolean
  readonly sections: Partial<HealthSections>
}

export interface HealthGraph {
  readonly nodes: readonly {
    readonly id: string
    readonly type: ClinicalRecordKind | "patient" | "workspace" | "professional"
    readonly label: string | null
    readonly eventAt: string | null
  }[]
  readonly edges: readonly {
    readonly from: string
    readonly to: string
    readonly type:
      | "record_of"
      | "recorded_at"
      | "recorded_by"
      | "during_encounter"
      | "part_of_report"
  }[]
  readonly meta: {
    readonly page: number
    readonly perPage: number
    readonly total: number
  }
}

export interface RecordShare {
  readonly id: string
  readonly consentId: string
  readonly recipient: ProviderReference | null
  readonly status: "active" | "expired" | "revoked"
  readonly recordIds: readonly string[]
  readonly createdAt: string | null
  readonly expiresAt: string
  readonly revokedAt: string | null
}

/** The token is returned once and cannot be read again. */
export interface CreatedRecordShare extends RecordShare {
  readonly token: string
}

export interface OpenedRecordShare {
  readonly patient: Patient
  readonly purpose: ConsentPurpose
  readonly expiresAt: string
  readonly records: readonly HealthRecord[]
}
