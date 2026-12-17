export const platformCapabilities = [
  "account.manage",
  "account.read",
  "catalog.manage",
  "retention.manage",
  "support.manage",
  "role.manage",
  "organization.lifecycle",
  "admin.enter",
  "ai.manage",
  "verification.review",
  "verification.read.scoped",
  "audit.read.scoped",
  "provider.enter",
  "audit.read.workspace",
  "workspace.read",
  "workspace.manage",
  "organization.manage",
  "membership.read.self",
  "membership.manage",
  "patient.self.access",
] as const

export type PlatformCapability = (typeof platformCapabilities)[number]
