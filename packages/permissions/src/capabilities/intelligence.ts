export const intelligenceCapabilities = [
  "intelligence:assistant.use",
  "intelligence:report-analysis.read",
  "intelligence:clinical-summary.read",
] as const

export type IntelligenceCapability = (typeof intelligenceCapabilities)[number]
