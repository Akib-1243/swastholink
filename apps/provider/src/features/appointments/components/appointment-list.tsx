import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function AppointmentList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total upcoming", icon: "calendar" },
          { label: "Today's visits", icon: "clock" },
          { label: "Pending confirmation", icon: "alert" },
        ]}
      />
      <RecordList
        title="Upcoming appointments"
        description="Your scheduled patient visits"
        filters={[
          {
            label: "Date",
            name: "date",
            options: ["All dates", "Today", "Tomorrow", "This week"],
          },
        ]}
        columns={["Patient", "Date and time", "Visit type", "Status"]}
        empty={{
          icon: "calendar",
          title: "No upcoming appointments to show",
          description: "Scheduled visits will be listed here.",
        }}
      />
    </div>
  )
}
