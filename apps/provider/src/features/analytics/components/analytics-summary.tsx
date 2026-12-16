import { StatGrid } from "@/components/shared/stat-grid"

export function AnalyticsSummary() {
  return (
    <StatGrid
      stats={[
        {
          label: "Total patients",
          note: "Registered patient profiles",
          icon: "users",
        },
        {
          label: "Appointments",
          note: "In the selected period",
          icon: "calendar",
        },
        {
          label: "Completed visits",
          note: "Completed consultations",
          icon: "activity",
        },
        {
          label: "Pending appointments",
          note: "Awaiting confirmation",
          icon: "clock",
        },
      ]}
    />
  )
}
