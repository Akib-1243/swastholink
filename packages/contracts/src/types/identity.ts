import type { AccountId, UserId } from "../common/identifiers"
import type { IsoTimestamp } from "../common/timestamps"

export type AccountStatus =
  | "active"
  | "pending_verification"
  | "suspended"
  | "closed"

export type ParticipationType =
  "patient" | "professional" | "organization_member" | "platform_admin"

export interface ParticipationSummary {
  readonly type: ParticipationType
  readonly verified: boolean
}

export interface IdentitySummary {
  readonly userId: UserId
  readonly accountId: AccountId
  readonly displayName: string
  readonly email: string
  readonly emailVerifiedAt: IsoTimestamp | null
  readonly status: AccountStatus
  readonly participations: readonly ParticipationSummary[]
}
