export const analyticsCapabilities = ["analytics:dashboards.read"] as const

export type AnalyticsCapability = (typeof analyticsCapabilities)[number]
