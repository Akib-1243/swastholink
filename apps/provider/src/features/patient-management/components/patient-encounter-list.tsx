import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function PatientEncounterList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total encounters", icon: "calendar" },
          { label: "Completed visits", icon: "check" },
          { label: "Follow-ups", icon: "clock" },
        ]}
      />
      <RecordList
        title="Encounter history"
        description="Consultations and clinical visits"
        filters={[
          {
            label: "Visit status",
            name: "status",
            options: ["All visits", "Completed", "Follow-up", "Cancelled"],
          },
        ]}
        columns={["Date", "Visit type", "Provider", "Status"]}
        empty={{
          icon: "calendar",
          title: "No encounters to show",
          description: "Clinical visits and consultations will be listed here.",
        }}
      />
    </div>
  )
}
