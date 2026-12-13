import type { OrganizationId, WorkspaceId } from "../common/identifiers"

export type PermissionDomain =
  | "platform"
  | "healthcare-network"
  | "personal-health"
  | "clinical"
  | "care-delivery"
  | "diagnostics"
  | "medication-management"
  | "healthcare-access"
  | "interoperability"
  | "intelligence"
  | "privacy"
  | "analytics"
  | "shared-services"

export type PermissionCapability = `${PermissionDomain}:${string}` | string

export type RoleKey =
  | "patient"
  | "caregiver"
  | "clinician"
  | "diagnostician"
  | "pharmacist"
  | "workspace_admin"
  | "organization_owner"
  | "organization_admin"
  | "platform_support"
  | "platform_admin"

export interface AccessGrant {
  readonly workspaceId: WorkspaceId
  readonly organizationId: OrganizationId | null
  readonly role: RoleKey
  readonly capabilities: readonly PermissionCapability[]
}
