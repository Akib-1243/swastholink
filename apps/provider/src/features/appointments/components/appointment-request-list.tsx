import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function AppointmentRequestList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total requests", icon: "inbox" },
          { label: "Pending requests", icon: "clock" },
          { label: "Reviewed requests", icon: "check" },
        ]}
      />
      <RecordList
        title="Request inbox"
        description="Appointment requests from patients"
        filters={[
          {
            label: "Status",
            name: "status",
            options: ["All requests", "Pending", "Accepted", "Declined"],
          },
        ]}
        columns={["Patient", "Requested time", "Reason", "Status"]}
        empty={{
          icon: "inbox",
          title: "No requests to show",
          description: "Appointment requests will be listed here.",
        }}
      />
    </div>
  )
}
