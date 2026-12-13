export const sharedServicesCapabilities = [
  "shared-services:documents.read",
  "shared-services:documents.write",
] as const

export type SharedServicesCapability =
  (typeof sharedServicesCapabilities)[number]
