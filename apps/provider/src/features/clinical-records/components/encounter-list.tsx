import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function EncounterList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total encounters", icon: "stethoscope" },
          { label: "Completed", icon: "check" },
          { label: "In progress", icon: "activity" },
          { label: "Scheduled", icon: "calendar" },
        ]}
      />
      <RecordList
        title="Encounter history"
        description="Clinical visits and consultations"
        filters={[
          {
            label: "Status",
            name: "status",
            options: ["All visits", "Completed", "In progress"],
          },
        ]}
        columns={["Encounter", "Patient", "Visit date", "Status"]}
        empty={{
          icon: "calendar",
          title: "No encounters to show",
          description: "Clinical visits will be listed here.",
        }}
      />
    </div>
  )
}
