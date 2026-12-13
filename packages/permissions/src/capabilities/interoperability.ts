export const interoperabilityCapabilities = [
  "interoperability:systems.manage",
  "interoperability:connections.manage",
  "interoperability:exchanges.read",
  "interoperability:synchronization.manage",
] as const

export type InteroperabilityCapability =
  (typeof interoperabilityCapabilities)[number]
