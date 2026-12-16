import { EmptyState } from "@swastholink/ui/components/empty-state"
import { SectionCard } from "@/components/shared/section-card"

export function RecentActivity() {
  return (
    <SectionCard
      title="Recent activity"
      description="Updates from your workspace"
    >
      <EmptyState
        icon="activity"
        title="No activity to show"
        description="Patient and practice updates will be listed here."
      />
    </SectionCard>
  )
}
