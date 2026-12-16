import { StatGrid } from "@/components/shared/stat-grid"

export function DashboardSummary() {
  return (
    <StatGrid
      stats={[
        {
          label: "Total patients",
          note: "Registered patient profiles",
          icon: "users",
        },
        {
          label: "Today's appointments",
          note: "Scheduled for today",
          icon: "calendar",
        },
        {
          label: "Pending appointments",
          note: "Awaiting confirmation",
          icon: "clock",
        },
        {
          label: "Completed visits",
          note: "Completed consultations",
          icon: "activity",
        },
      ]}
    />
  )
}
