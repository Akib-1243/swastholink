import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function DiagnosticReportList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "All reports", icon: "file-text" },
          { label: "Verified reports", icon: "shield-check" },
          { label: "Awaiting review", icon: "clock" },
        ]}
      />
      <RecordList
        title="Report library"
        description="Diagnostic reports by type"
        search="Search reports"
        filters={[
          {
            label: "Report type",
            name: "type",
            options: ["All report types", "Laboratory", "Imaging", "Pathology"],
          },
        ]}
        columns={["Report", "Patient", "Report type", "Date"]}
        empty={{
          icon: "file-text",
          title: "No reports to show",
          description: "Diagnostic reports will be listed here.",
        }}
      />
    </div>
  )
}
