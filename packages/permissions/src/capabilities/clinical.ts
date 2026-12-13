export const clinicalCapabilities = [
  "clinical:records.read",
  "clinical:records.write",
  "clinical:encounters.manage",
  "clinical:notes.write",
  "clinical:diagnoses.manage",
  "clinical:allergies.manage",
  "clinical:observations.manage",
] as const

export type ClinicalCapability = (typeof clinicalCapabilities)[number]
