import type { ReportStatus } from "../schemas/lab-report-list"

export const reportStatusLabels = {
  preliminary: "Preliminary",
  final: "Final",
} as const satisfies Record<ReportStatus, string>

export const reportStatusBadgeVariants = {
  preliminary: "warning",
  final: "success",
} as const satisfies Record<ReportStatus, "warning" | "success">
