import type { IsoTimestamp } from "../common/timestamps"

export type AccountParticipationKind =
  | "patient"
  | "professional"
  | "organization"

export interface AccountIdentity {
  readonly id: string
  readonly name: string
  readonly email: string
  readonly emailVerified: boolean
  readonly status: "active" | "suspended" | "closed"
}

export interface AccountParticipation {
  readonly id: string
  readonly kind: AccountParticipationKind
  readonly status: string
  readonly workspaceId?: string
}

export interface AccountMembershipSummary {
  readonly id: string
  readonly workspaceId: string
  readonly workspaceName: string
  readonly organizationId: string | null
  readonly status: string
  readonly roles: readonly string[]
}

export interface AccountCapability {
  readonly code: string
  readonly scope: "platform" | "workspace"
  readonly workspaceId?: string
}

export interface AccountSessionResponse {
  readonly sessionId: string
  readonly identity: AccountIdentity
  readonly participations: readonly AccountParticipation[]
  readonly memberships: readonly AccountMembershipSummary[]
  readonly capabilities: readonly AccountCapability[]
  readonly expiresAt: IsoTimestamp
}

export interface AccountOrganization {
  readonly id: string
  readonly name: string
  readonly slug: string
  readonly status: string
}

export interface AccountWorkspace {
  readonly id: string
  readonly name: string
  readonly status: string
  readonly organizationId: string | null
}

export interface AccountMembershipItem {
  readonly id: string
  readonly workspaceId: string
  readonly workspaceName: string
  readonly userId: string
  readonly status: string
  readonly roles: readonly string[]
}

export interface AccountVerificationRequest {
  readonly id: string
  readonly subjectType: "professional" | "organization"
  readonly subjectId: string
  readonly professionalCredentialId: string | null
  readonly status: "draft" | "submitted" | "approved" | "rejected"
  readonly reasonCode: string | null
  readonly decisionAt: string | null
  readonly createdAt: string | null
}

export interface AccountSessionSummary {
  readonly revocationHandle: string
  readonly deviceLabel: string
  readonly lastActiveAt: string
  readonly isCurrent: boolean
}

export interface AccountAuditSummary {
  readonly id: string
  readonly action: string
  readonly outcome: string
  readonly occurredAt: string
  readonly reasonCode: string | null
  readonly targetType?: string
  readonly targetId?: string | null
}

export interface OffsetPageMeta {
  readonly page: number
  readonly perPage: number
  readonly total: number
}

export interface OffsetPage<T> {
  readonly data: readonly T[]
  readonly meta: OffsetPageMeta
}

function isRecord(value: unknown): value is Record<string, unknown> {
  return typeof value === "object" && value !== null && !Array.isArray(value)
}

export function parseAccountSessionResponse(
  payload: unknown
): AccountSessionResponse {
  if (!isRecord(payload) || !isRecord(payload.identity)) {
    throw new Error("Invalid account session payload")
  }
  const { sessionId, expiresAt, identity } = payload
  if (
    typeof sessionId !== "string" ||
    typeof expiresAt !== "string" ||
    typeof identity.id !== "string" ||
    typeof identity.name !== "string" ||
    typeof identity.email !== "string" ||
    typeof identity.emailVerified !== "boolean" ||
    typeof identity.status !== "string"
  ) {
    throw new Error("Invalid account session fields")
  }

  return payload as unknown as AccountSessionResponse
}
