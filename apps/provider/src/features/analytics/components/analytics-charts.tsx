import { EmptyState } from "@swastholink/ui/components/empty-state"
import { SectionCard } from "@/components/shared/section-card"

const charts = [
  {
    title: "Appointment trends",
    description: "Appointments over the selected period",
    icon: "chart",
    empty: "Appointments will be drawn here by date.",
  },
  {
    title: "Appointment status",
    description: "Completed, pending, cancelled and no-show",
    icon: "bar-chart",
    empty: "The share of each status will be drawn here.",
  },
  {
    title: "Patient growth",
    description: "New patient registrations",
    icon: "users",
    empty: "New registrations will be drawn here by date.",
  },
  {
    title: "Practice performance",
    description: "Consultations, utilization, registrations and diagnostics",
    icon: "activity",
    empty: "Activity in your practice will be drawn here.",
  },
] as const

export function AnalyticsCharts() {
  return (
    <div className="grid gap-6 lg:grid-cols-2">
      {charts.map((chart) => (
        <SectionCard
          key={chart.title}
          title={chart.title}
          description={chart.description}
        >
          <EmptyState
            icon={chart.icon}
            title="No data to show"
            description={chart.empty}
          />
        </SectionCard>
      ))}
    </div>
  )
}
