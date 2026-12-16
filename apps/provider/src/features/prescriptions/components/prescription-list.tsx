import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function PrescriptionList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "All prescriptions", icon: "clipboard" },
          { label: "Active", icon: "activity" },
          { label: "Pending", icon: "clock" },
          { label: "Completed", icon: "check" },
        ]}
      />
      <RecordList
        title="Prescription register"
        description="Medication orders and their status"
        search="Search prescriptions"
        filters={[
          {
            label: "Status",
            name: "status",
            options: ["All statuses", "Active", "Pending", "Completed"],
          },
        ]}
        columns={["Prescription", "Patient", "Created", "Status"]}
        empty={{
          icon: "pill",
          title: "No prescriptions to show",
          description: "Prescriptions will be listed here.",
        }}
      />
    </div>
  )
}
