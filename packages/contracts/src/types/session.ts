import type { WorkspaceId } from "../common/identifiers"
import type { IsoTimestamp } from "../common/timestamps"
import type { IdentitySummary } from "./identity"
import type { WorkspaceMembership } from "./workspace"

export type SessionAssuranceLevel = "standard" | "elevated"

export interface AuthSession {
  readonly sessionId: string
  readonly identity: IdentitySummary
  readonly activeWorkspaceId: WorkspaceId | null
  readonly memberships: readonly WorkspaceMembership[]
  readonly capabilities: readonly string[]
  readonly assurance: SessionAssuranceLevel
  readonly issuedAt: IsoTimestamp
  readonly expiresAt: IsoTimestamp
}
