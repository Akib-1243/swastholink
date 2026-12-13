export const healthcareNetworkCapabilities = [
  "healthcare-network:patients.read",
  "healthcare-network:professionals.read",
  "healthcare-network:organizations.read",
  "healthcare-network:specialties.manage",
  "healthcare-network:connections.manage",
] as const

export type HealthcareNetworkCapability =
  (typeof healthcareNetworkCapabilities)[number]
