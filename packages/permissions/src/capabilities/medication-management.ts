export const medicationManagementCapabilities = [
  "medication-management:prescriptions.read",
  "medication-management:prescriptions.write",
] as const

export type MedicationManagementCapability =
  (typeof medicationManagementCapabilities)[number]
