export const platformCapabilities = [
  "admin.enter",
  "verification.review",
  "verification.read.scoped",
  "audit.read.scoped",
  "provider.enter",
  "workspace.read",
  "workspace.manage",
  "organization.manage",
  "membership.read.self",
  "membership.manage",
  "patient.self.access",
  "platform:identity.read",
  "platform:organizations.manage",
  "platform:memberships.manage",
  "platform:workspaces.manage",
  "platform:verification.review",
  "platform:audit.read",
] as const

export type PlatformCapability = (typeof platformCapabilities)[number]
