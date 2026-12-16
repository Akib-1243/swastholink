import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function ExchangeList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total exchanges", icon: "database" },
          { label: "Successful", icon: "check" },
          { label: "Needs attention", icon: "alert" },
        ]}
      />
      <RecordList
        title="Exchange activity"
        description="Data received from and sent to connected systems"
        filters={[
          {
            label: "Status",
            name: "status",
            options: ["All statuses", "Successful", "Failed", "Pending"],
          },
          {
            label: "Direction",
            name: "direction",
            options: ["All directions", "Inbound", "Outbound"],
          },
        ]}
        columns={["Exchange", "Direction", "System", "Status"]}
        empty={{
          icon: "refresh",
          title: "No exchanges to show",
          description: "Data exchanges will be listed here.",
        }}
      />
    </div>
  )
}
