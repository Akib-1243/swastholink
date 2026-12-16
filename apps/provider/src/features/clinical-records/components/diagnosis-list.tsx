import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function DiagnosisList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total diagnoses", icon: "clipboard-check" },
          { label: "Active conditions", icon: "activity" },
          { label: "Under review", icon: "clock" },
        ]}
      />
      <RecordList
        title="Diagnosis register"
        description="Conditions and their codes"
        search="Search diagnoses"
        filters={[
          {
            label: "Status",
            name: "status",
            options: ["All statuses", "Active", "Resolved", "Under review"],
          },
          {
            label: "Code system",
            name: "codeSystem",
            options: [
              "All code systems",
              "ICD-10",
              "SNOMED CT",
              "Local terminology",
            ],
          },
        ]}
        columns={["Condition", "Code system", "Clinical status", "Recorded"]}
        empty={{
          icon: "clipboard-check",
          title: "No diagnoses to show",
          description: "Documented diagnoses will be listed here.",
        }}
      />
    </div>
  )
}
