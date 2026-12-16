import type {
  LabReportListItem,
  ReportStatus,
} from "../schemas/lab-report-list"

const reportStatusLabels = {
  preliminary: "Preliminary",
  final: "Final",
} as const satisfies Record<ReportStatus, string>

const reportStatusBadgeVariants = {
  preliminary: "warning",
  final: "success",
} as const satisfies Record<ReportStatus, "warning" | "success">

/** A report entered in error never reads as final or preliminary. */
export function reportBadge({
  reportStatus,
  record,
}: Pick<LabReportListItem, "reportStatus" | "record">) {
  return record.status === "entered_in_error"
    ? ({ label: "Entered in error", variant: "destructive" } as const)
    : {
        label: reportStatusLabels[reportStatus],
        variant: reportStatusBadgeVariants[reportStatus],
      }
}
