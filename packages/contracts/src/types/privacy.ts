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
