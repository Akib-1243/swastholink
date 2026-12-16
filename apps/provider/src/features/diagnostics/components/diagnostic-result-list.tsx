import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function DiagnosticResultList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total results", icon: "activity" },
          { label: "Awaiting review", icon: "clock" },
          { label: "Verified", icon: "check" },
          { label: "Flagged results", icon: "alert" },
        ]}
      />
      <RecordList
        title="Results register"
        description="Diagnostic results and their review"
        search="Search results"
        filters={[
          {
            label: "Status",
            name: "status",
            options: ["All results", "Pending review", "Verified", "Flagged"],
          },
        ]}
        columns={["Result", "Patient", "Value or summary", "Status"]}
        empty={{
          icon: "activity",
          title: "No results to show",
          description: "Diagnostic results will be listed here.",
        }}
      />
    </div>
  )
}
