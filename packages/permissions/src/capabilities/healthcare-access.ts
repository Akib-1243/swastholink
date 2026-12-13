export const healthcareAccessCapabilities = [
  "healthcare-access:discovery.read",
  "healthcare-access:services.manage",
  "healthcare-access:packages.manage",
] as const

export type HealthcareAccessCapability =
  (typeof healthcareAccessCapabilities)[number]
