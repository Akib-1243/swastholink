export const platformCapabilities = [
  "platform:identity.read",
  "platform:organizations.manage",
  "platform:memberships.manage",
  "platform:workspaces.manage",
  "platform:verification.review",
  "platform:audit.read",
] as const

export type PlatformCapability = (typeof platformCapabilities)[number]
