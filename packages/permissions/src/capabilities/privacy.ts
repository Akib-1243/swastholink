export const privacyCapabilities = [
  "privacy:consent.manage",
  "privacy:sharing.manage",
] as const

export type PrivacyCapability = (typeof privacyCapabilities)[number]
