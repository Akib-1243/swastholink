export const personalHealthCapabilities = [
  "personal-health:profile.read",
  "personal-health:profile.write",
  "personal-health:timeline.read",
  "personal-health:graph.read",
  "personal-health:passport.read",
  "personal-health:family.manage",
] as const

export type PersonalHealthCapability =
  (typeof personalHealthCapabilities)[number]
