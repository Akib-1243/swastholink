import type { CareRecord } from "./care-delivery"

/** One medicine of the shared list. The code never changes. */
export interface Medication {
  readonly id: string
  readonly codeSystem: "dgda" | "rxnorm" | "snomed-ct"
  readonly code: string
  readonly genericName: string
  readonly brandName: string | null
  readonly strength: string | null
  readonly form: string | null
  readonly routeCode: string | null
  readonly manufacturer: string | null
  /** Always true for antibiotics and controlled medicine. */
  readonly prescriptionRequired: boolean
  readonly isAntibiotic: boolean
  readonly isControlled: boolean
  /** The import of the national list this came from. */
  readonly release: string
  readonly status: "active" | "retired"
  readonly version: number
}

type MedicationDetails = Partial<
  Pick<
    Medication,
    | "brandName"
    | "strength"
    | "form"
    | "routeCode"
    | "manufacturer"
    | "prescriptionRequired"
    | "isAntibiotic"
    | "isControlled"
    | "status"
  >
>

export type CreateMedicationRequest = MedicationDetails &
  Pick<Medication, "codeSystem" | "code" | "genericName" | "release">

export type UpdateMedicationRequest = MedicationDetails &
  Partial<Pick<Medication, "genericName" | "release">> & {
    readonly version: number
  }

/** One medicine of a prescription. `medicationName` keeps what the doctor wrote. */
export interface PrescriptionItem {
  readonly id: string
  readonly position: number
  readonly medicationId: string | null
  readonly medicationName: string
  readonly doseQuantity: number | null
  readonly doseUnit: string | null
  readonly doseText: string
  readonly routeCode: string | null
  readonly frequencyText: string
  readonly asNeeded: boolean
  readonly durationDays: number | null
  /** The whole amount for one supply. Without it a pharmacy cannot dispense. */
  readonly quantity: number | null
  readonly quantityUnit: string | null
  readonly refillsAllowed: number
  readonly substitutionAllowed: boolean
  readonly instructions: string | null
}

/** Send `medicationId`, or `medicationName` for a medicine that is not on the list. */
export type NewPrescriptionItem = Pick<
  PrescriptionItem,
  "doseText" | "frequencyText"
> &
  Partial<Omit<PrescriptionItem, "id" | "position">>

export interface PrescriptionState {
  readonly encounterId: string | null
  readonly medication: string
  readonly instructions: string
  readonly cancelled: boolean
  /** `YYYY-MM-DD`. */
  readonly validUntil: string | null
  /** Empty for a prescription written as two texts. */
  readonly items: readonly PrescriptionItem[]
}

/** The lines, or only the two texts. */
export type PrescriptionContent = {
  readonly encounterId?: string | null
  readonly validUntil?: string | null
} & (
  | {
      readonly items: readonly NewPrescriptionItem[]
      readonly medication?: never
      readonly instructions?: never
    }
  | {
      readonly medication: string
      readonly instructions: string
      readonly items?: never
    }
)

export interface PrescriptionChange {
  readonly medication?: string
  readonly instructions?: string
  readonly validUntil?: string | null
  readonly items?: readonly NewPrescriptionItem[]
}

/** The prescription a piece of work belongs to. */
interface PrescriptionWork<TStatus extends string> extends CareRecord<TStatus> {
  readonly prescriptionId: string
  readonly prescriptionItemId: string
  readonly medicationName: string
  readonly patientId: string
  /** The workspace that wrote the prescription. */
  readonly workspaceId: string
}

export interface MedicationDispense extends CareRecord<
  "completed" | "returned" | "entered_in_error"
> {
  /** Null for medicine sold without a prescription. */
  readonly prescriptionId: string | null
  readonly prescriptionItemId: string | null
  readonly patientId: string
  /** The workspace that handed it out. */
  readonly workspaceId: string
  readonly medicationId: string
  readonly medicationName: string
  readonly quantity: number
  readonly unit: string
  /** Null when the medicine was not taken from stock. */
  readonly batchId: string | null
  readonly lotNumber: string | null
  readonly dispensedAt: string
  readonly professionalId: string | null
}

export type CreateMedicationDispenseRequest = {
  readonly workspaceId: string
  readonly medicationId: string
  readonly quantity: number
  readonly dispensedAt?: string
  /** A new UUID for each dispense. A retry with the same one returns the first answer. */
  readonly idempotencyKey: string
} & (
  | { readonly warehouseId: string; readonly batchId: string }
  | { readonly warehouseId?: never; readonly batchId?: never }
) &
  (
    | {
        readonly prescriptionItemId: string
        readonly refillRequestId?: string | null
        readonly patientId?: never
        readonly unit?: never
      }
    | {
        readonly patientId: string
        readonly unit: string
        readonly prescriptionItemId?: never
        readonly refillRequestId?: never
      }
  )

export interface MedicationAdministration extends PrescriptionWork<
  "scheduled" | "given" | "missed" | "refused" | "entered_in_error"
> {
  readonly professionalId: string | null
  readonly scheduledAt: string | null
  readonly administeredAt: string | null
  readonly doseText: string
  readonly reasonCode: string | null
}

/** `scheduledAt` plans a dose; `administeredAt` records one already given. */
export type CreateMedicationAdministrationRequest = {
  readonly prescriptionItemId: string
  readonly doseText?: string
} & (
  | { readonly scheduledAt: string; readonly administeredAt?: never }
  | { readonly administeredAt: string; readonly scheduledAt?: never }
)

export interface MedicationReconciliationItem {
  readonly id: string
  readonly prescriptionItemId: string | null
  readonly medicationName: string
  readonly doseText: string | null
  readonly source: "prescription" | "patient" | "other"
  readonly decision: "continue" | "change" | "stop"
  readonly reason: string | null
}

export interface MedicationReconciliationContent {
  readonly encounterId: string | null
  readonly point: "admission" | "transfer" | "discharge" | "visit"
  /** Empty when the patient takes nothing. */
  readonly items: readonly (Pick<
    MedicationReconciliationItem,
    "medicationName" | "source" | "decision"
  > &
    Partial<
      Pick<
        MedicationReconciliationItem,
        "prescriptionItemId" | "doseText" | "reason"
      >
    >)[]
}

export interface MedicationReconciliationState extends Pick<
  MedicationReconciliationContent,
  "encounterId" | "point"
> {
  readonly items: readonly MedicationReconciliationItem[]
  readonly reviewerProfessionalId: string
  readonly status: "draft" | "completed"
  readonly reconciledAt: string | null
}

/** Raised by a person; the system checks nothing by itself. Not shown to the patient. */
export interface MedicationSafetyReview extends CareRecord<
  "open" | "accepted" | "overridden"
> {
  readonly prescriptionId: string
  readonly prescriptionItemId: string | null
  readonly patientId: string
  readonly workspaceId: string
  readonly alertCode: string
  /** An open `serious` alert stops dispensing. */
  readonly severity: "information" | "warning" | "serious"
  readonly reviewerProfessionalId: string | null
  readonly reviewedAt: string | null
  readonly overrideReason: string | null
}

export interface CreateMedicationSafetyReviewRequest {
  readonly prescriptionId: string
  readonly prescriptionItemId?: string | null
  readonly alertCode: string
  readonly severity: MedicationSafetyReview["severity"]
}

export interface RefillRequest extends PrescriptionWork<
  "requested" | "approved" | "declined" | "dispensed" | "cancelled"
> {
  readonly pharmacyWorkspaceId: string | null
  readonly requestedAt: string
  readonly answeredAt: string | null
  readonly reasonCode: string | null
}

export interface CreateRefillRequestRequest {
  readonly prescriptionItemId: string
  readonly pharmacyWorkspaceId?: string | null
}

/** What a pharmacy reads when it verifies a prescription (gap G-17). Free-text instructions are not included. */
export interface PrescriptionVerification {
  readonly prescriptionId: string
  readonly version: number | null
  readonly validity: "valid" | "expired" | "cancelled" | "entered_in_error"
  readonly validUntil: string | null
  readonly issuedAt: string | null
  readonly patient: {
    readonly id: string | null
    readonly displayName: string | null
  }
  readonly prescriberWorkspace: {
    readonly id: string | null
    readonly name: string | null
  }
  readonly items: readonly {
    readonly id: string
    readonly medicationName: string | null
    readonly doseText: string
    readonly frequencyText: string
    readonly asNeeded: boolean
    readonly quantity: number | null
    readonly quantityUnit: string | null
    readonly refillsAllowed: number
    readonly substitutionAllowed: boolean
  }[]
  readonly dispenses: {
    readonly count: number
    readonly lastDispensedAt: string | null
  }
}
