import type { Consent } from "./patient-access"

export type PrivacyPreferenceKey = "ai_assistance" | "analytics" | "marketing"

/** A missing preference means no. */
export interface PrivacyPreference {
  readonly id: string
  readonly preferenceKey: PrivacyPreferenceKey
  readonly enabled: boolean
  readonly updatedAt: string | null
  readonly version: number
}

/** A consent that is active today. `id` is the consent id. */
export interface PatientAccessGrant extends Pick<
  Consent,
  | "id"
  | "recipient"
  | "purpose"
  | "status"
  | "validFrom"
  | "validUntil"
  | "scopes"
> {
  readonly patientId: string
}

export type DataRequestType =
  "access" | "correction" | "portability" | "erasure"

export type DataRequestStatus =
  "received" | "in_review" | "completed" | "refused"

export interface DataSubjectRequest {
  readonly id: string
  readonly patientId: string | null
  readonly requestType: DataRequestType
  readonly details: string | null
  readonly status: DataRequestStatus
  readonly dueAt: string
  readonly reasonCode: string | null
  readonly resolvedAt: string | null
  readonly createdAt: string | null
}

export interface RetentionRule {
  readonly id: string
  readonly recordKind: string
  readonly jurisdiction: string
  readonly policyVersion: string
  readonly retentionDays: number | null
  readonly action: "delete" | "anonymise" | "keep"
  readonly legalBasis: string
  readonly approvedBy: string | null
  readonly status: "draft" | "active" | "retired"
  readonly version: number
}

/** Where an access grant stands. */
export const accessGrantStatuses = [
  "requested",
  "denied",
  "active",
  "revoked",
  "expired",
] as const

export type AccessGrantStatus = (typeof accessGrantStatuses)[number]

/** What the recipient may do with a record. */
export const accessGrantScopeActions = ["read", "write"] as const

export type AccessGrantScopeAction = (typeof accessGrantScopeActions)[number]

/** One kind of record, or one single record, the recipient may see. */
export interface AccessGrantScope {
  readonly recordKind: string | null
  readonly recordId: string | null
  readonly action: AccessGrantScopeAction
}

/** Who the patient gave access to. */
export interface AccessGrantRecipient {
  readonly kind: "workspace" | "professional"
  readonly workspaceId: string | null
  readonly professionalId: string | null
  readonly name: string | null
}

/** One access the patient granted to another party. */
export interface PrivacyAccessGrant {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly purpose: string
  readonly status: AccessGrantStatus
  readonly validFrom: string | null
  readonly validUntil: string | null
  readonly revokedAt: string | null
  readonly recipient: AccessGrantRecipient
  readonly scopes: readonly AccessGrantScope[]
  readonly createdAt: string | null
}

/** How many grants the patient has in each state. Derived by the server. */
export interface AccessGrantCounts {
  readonly active: number
  readonly expired: number
  readonly revoked: number
  readonly denied: number
  readonly total: number
}

/** The access grant list, with the counts the page shows above it. */
export interface PrivacyAccessGrantPage {
  readonly data: readonly PrivacyAccessGrant[]
  readonly meta: {
    readonly page: number
    readonly perPage: number
    readonly total: number
  }
  readonly counts: AccessGrantCounts
}

/** The choices a person may make about their own data. */
export const privacyPreferenceKeys = [
  "analytics",
  "research",
  "marketing",
  "care_sharing",
  "activity_visibility",
  "personalisation",
] as const

/** What a person asks the platform to do with their data. */
export const dataSubjectRequestTypes = [
  "access",
  "correction",
  "deletion",
  "restriction",
  "portability",
] as const

export type DataSubjectRequestType = (typeof dataSubjectRequestTypes)[number]

/** Where a request stands. */
export const dataSubjectRequestStatuses = [
  "open",
  "in_progress",
  "resolved",
  "rejected",
] as const

export type DataSubjectRequestStatus =
  (typeof dataSubjectRequestStatuses)[number]

/** A reason why data is kept longer than its rule allows. */
export interface LegalHold {
  readonly id: string
  readonly reason: string
  readonly placedAt: string | null
  readonly releasedAt: string | null
}

/** How long a kind of data is kept. */
export interface DataRetentionRule {
  readonly id: string
  readonly version: number
  readonly scope: string
  readonly retentionDays: number
  readonly onHold: boolean
  readonly legalHolds: readonly LegalHold[]
  readonly reviewedAt: string | null
}

/** The legal bases a processing record may cite. */
export type ProcessingRecordLegalBasis =
  | "consent"
  | "contract"
  | "legal_obligation"
  | "vital_interest"
  | "public_task"
  | "legitimate_interest"

/** One record of processing activity (PDPO s.18–19): what is processed, why, and for how long it is kept. */
export interface ProcessingRecord {
  readonly id: string
  readonly workspaceId: string | null
  readonly purpose: string
  readonly dataCategories: readonly string[]
  readonly legalBasis: ProcessingRecordLegalBasis
  readonly retentionDays: number
  readonly crossBorderTransfer: boolean
  readonly version: number
  readonly recordedBy: string | null
  readonly reviewedAt: string | null
  readonly createdAt: string | null
}
