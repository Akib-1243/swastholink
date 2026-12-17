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

export type PrivacyPreferenceKey = (typeof privacyPreferenceKeys)[number]

/** One choice a person made about their own data. */
export interface PrivacyPreference {
  readonly id: string
  readonly version: number
  readonly preferenceKey: PrivacyPreferenceKey
  readonly enabled: boolean
  readonly createdAt: string | null
  readonly updatedAt: string | null
}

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

export type DataSubjectRequestStatus = (typeof dataSubjectRequestStatuses)[number]

/** One request a person raised about their own data. */
export interface DataSubjectRequest {
  readonly id: string
  readonly version: number
  readonly patientId: string | null
  readonly requestType: DataSubjectRequestType
  readonly status: DataSubjectRequestStatus
  readonly note: string | null
  readonly resolvedAt: string | null
  readonly createdAt: string | null
}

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
