import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function PatientDiagnosticList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total tests", icon: "flask" },
          { label: "Reports available", icon: "file" },
          { label: "Pending results", icon: "clock" },
        ]}
      />
      <RecordList
        title="Diagnostic records"
        description="Tests, results and reports"
        filters={[
          {
            label: "Test category",
            name: "category",
            options: [
              "All tests",
              "Laboratory",
              "Imaging",
              "Pathology",
              "Other",
            ],
          },
        ]}
        columns={[
          "Test or report",
          "Category",
          "Requested date",
          "Result status",
        ]}
        empty={{
          icon: "flask",
          title: "No diagnostic records to show",
          description:
            "Diagnostic orders and test results will be listed here.",
        }}
      />
    </div>
  )
}
