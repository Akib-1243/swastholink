export const diagnosticsCapabilities = [
  "diagnostics:tests.read",
  "diagnostics:orders.manage",
  "diagnostics:results.read",
  "diagnostics:results.publish",
] as const

export type DiagnosticsCapability = (typeof diagnosticsCapabilities)[number]
