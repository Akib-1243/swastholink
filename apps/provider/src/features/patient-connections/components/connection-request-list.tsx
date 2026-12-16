import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function ConnectionRequestList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "All requests", icon: "inbox" },
          { label: "Pending review", icon: "clock" },
          { label: "Reviewed", icon: "check" },
        ]}
      />
      <RecordList
        title="Request inbox"
        description="Requests from patients"
        filters={[
          {
            label: "Request status",
            name: "status",
            options: ["All requests", "Pending", "Approved", "Declined"],
          },
        ]}
        columns={["Patient", "Request", "Received", "Status"]}
        empty={{
          icon: "inbox",
          title: "No requests to show",
          description: "Requests from patients will be listed here.",
        }}
      />
    </div>
  )
}
