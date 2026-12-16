import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function AllergyList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Recorded allergies", icon: "clipboard" },
          { label: "High-risk alerts", icon: "alert" },
          { label: "Needs review", icon: "clock" },
        ]}
      />
      <RecordList
        title="Allergy records"
        description="Documented allergies and reactions"
        search="Search allergies"
        filters={[
          {
            label: "Severity",
            name: "severity",
            options: ["All severities", "High risk", "Moderate", "Low risk"],
          },
        ]}
        columns={["Substance", "Reaction", "Severity", "Status"]}
        empty={{
          icon: "shield-check",
          title: "No allergy records to show",
          description:
            "Documented allergies will be listed here. An empty list does not mean the patient has none.",
        }}
      />
    </div>
  )
}
