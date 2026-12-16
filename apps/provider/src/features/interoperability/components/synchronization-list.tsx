import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function SynchronizationList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Sync operations", icon: "refresh" },
          { label: "Successful syncs", icon: "check" },
          { label: "Failed syncs", icon: "alert" },
          { label: "Last synchronization", icon: "clock" },
        ]}
      />
      <RecordList
        title="Synchronization activity"
        description="Scheduled runs, updates, retries and errors"
        filters={[
          {
            label: "Period",
            name: "period",
            options: ["Last 24 hours", "Last 7 days", "Last 30 days"],
          },
        ]}
        columns={["Run", "System", "Finished at", "Status"]}
        empty={{
          icon: "refresh",
          title: "No synchronization to show",
          description: "Synchronization runs will be listed here.",
        }}
      />
    </div>
  )
}
