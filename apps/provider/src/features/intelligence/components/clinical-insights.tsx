import { EmptyState } from "@swastholink/ui/components/empty-state"
import { SectionCard } from "@/components/shared/section-card"

export function ClinicalInsights() {
  return (
    <SectionCard
      title="Insights"
      description="Trends, risk indicators and encounter insights"
    >
      <EmptyState
        icon="brain"
        title="No insights to show"
        description="Summaries and trends from authorized clinical records will be listed here."
      />
    </SectionCard>
  )
}
