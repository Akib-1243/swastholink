export interface Patient {
  readonly id: string
  readonly displayName: string
  /** Null when `access` is `connected`: it needs the patient's consent. */
  readonly birthDate: string | null
  readonly administrativeGender: "female" | "male" | "other" | "unknown" | null
  readonly access: "self" | "consented" | "connected"
  readonly version: number
}

/** The name is null until a provider may know it. */
export interface PatientReference {
  readonly id: string
  readonly displayName: string | null
}

export interface ProviderReference {
  readonly kind: "professional" | "workspace"
  readonly id: string | null
  readonly name: string | null
}

export type PatientConnectionStatus =
  "requested" | "accepted" | "rejected" | "ended"

/** Knowing each other. It gives no access to records. */
export interface PatientConnection {
  readonly id: string
  readonly patient: PatientReference
  readonly provider: ProviderReference
  readonly requestedBy: "patient" | "provider"
  readonly status: PatientConnectionStatus
  readonly requestedAt: string | null
  readonly respondedAt: string | null
  readonly endedAt: string | null
}

export const clinicalRecordKinds = [
  "encounter",
  "clinical_note",
  "diagnosis",
  "allergy",
  "observation",
  "condition",
  "procedure",
  "immunization",
  "care_plan",
  "diagnostic_report",
  "prescription",
  "referral",
  "medication_reconciliation",
] as const

export type ClinicalRecordKind = (typeof clinicalRecordKinds)[number]

export type ConsentPurpose = "treatment" | "care_review" | "second_opinion"

export type ConsentStatus =
  "requested" | "denied" | "active" | "revoked" | "expired"

export type ConsentAction = "read" | "write"

export interface ConsentScope {
  readonly recordKind: ClinicalRecordKind | null
  readonly recordId: string | null
  readonly action: ConsentAction
}

export interface Consent {
  readonly id: string
  readonly patient: PatientReference
  readonly recipient: ProviderReference
  readonly purpose: ConsentPurpose
  readonly status: ConsentStatus
  readonly validFrom: string
  readonly validUntil: string
  readonly revokedAt: string | null
  readonly scopes: readonly ConsentScope[]
}

export interface ConsentDetails extends Consent {
  readonly history: readonly {
    readonly status: ConsentStatus
    readonly at: string
  }[]
}

export type ClinicalRecordStatus = "final" | "amended" | "entered_in_error"

export type AmendmentReason =
  | "wrong_time"
  | "wrong_patient"
  | "duplicate"
  | "incorrect_entry"
  | "additional_information"
  | "status_change"

export interface PatientRecord {
  readonly id: string
  readonly patientId: string
  readonly recordKind: ClinicalRecordKind
  readonly status: ClinicalRecordStatus
  readonly sourceKind: "clinician" | "external_system"
  /** Where an imported record came from. Null when it was written here. */
  readonly source: {
    readonly system: string | null
    readonly resourceType: string
    readonly externalId: string
    readonly importedAt: string
  } | null
  readonly eventAt: string
  readonly recordedAt: string
  readonly workspace: { readonly id: string; readonly name: string | null }
  readonly author: { readonly name: string } | null
  readonly version: number
  /** False until its note, diagnosis or other entry is written. */
  readonly hasContent: boolean
}

export interface PatientRecordDetails extends PatientRecord {
  readonly amendments: readonly {
    readonly reasonCode: AmendmentReason
    readonly previousEventAt: string
    readonly previousStatus: ClinicalRecordStatus
    /** The medical content before the correction. Null for an empty record. */
    readonly previousContent: Readonly<Record<string, unknown>> | null
    readonly amendedAt: string
    readonly amendedBy: string | null
  }[]
}

export type PatientIdentifierType =
  "uhid" | "national_id" | "birth_registration" | "passport"

export type PatientIdentifierStatus = "unverified" | "verified" | "retired"

/**
 * A patient identifier as the API shows it: masked to the last four digits.
 * The full value is returned only by the patient-only reveal action.
 */
export interface PatientIdentifier {
  readonly id: string
  readonly patientId: string
  readonly type: PatientIdentifierType
  readonly issuingCountry: string
  readonly last4: string
  readonly status: PatientIdentifierStatus
  readonly verifiedAt: string | null
  readonly verificationMethod: "document_seen" | "dghs" | null
  readonly retiredAt: string | null
  readonly version: number
}

/** One clinician's signature on one version of a clinical record. */
export interface ClinicalRecordSignature {
  readonly id: string
  readonly recordId: string
  readonly recordVersion: number
  readonly signedBy: { readonly id: string; readonly name: string | null }
  readonly signedAt: string
  readonly contentHash: string
}
