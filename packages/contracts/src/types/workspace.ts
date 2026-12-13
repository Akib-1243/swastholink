import type { OrganizationId, WorkspaceId } from "../common/identifiers"
import type { RoleKey } from "./permissions"

export type WorkspaceKind = "personal" | "practice" | "organization" | "admin"

export type MembershipStatus = "active" | "invited" | "suspended"

export interface WorkspaceContext {
  readonly workspaceId: WorkspaceId
  readonly organizationId: OrganizationId | null
  readonly slug: string
  readonly name: string
  readonly kind: WorkspaceKind
}

export interface WorkspaceMembership {
  readonly workspace: WorkspaceContext
  readonly role: RoleKey
  readonly status: MembershipStatus
  readonly capabilities: readonly string[]
}
