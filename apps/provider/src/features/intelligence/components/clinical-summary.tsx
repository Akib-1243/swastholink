import { EmptyState } from "@swastholink/ui/components/empty-state"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"
import { summarySections } from "../utils/summary-sections"

export function ClinicalSummary() {
  return (
    <div className="space-y-6">
      <SectionCard title="Clinical record">
        <PanelTabs
          panels={summarySections.map((section) => ({
            label: section.label,
            content: (
              <EmptyState
                icon={section.icon}
                title={section.title}
                description={section.description}
              />
            ),
          }))}
        />
      </SectionCard>
      <div className="grid gap-6 lg:grid-cols-2">
        <SectionCard title="Observation trends">
          <EmptyState
            icon="chart"
            title="No trends to show"
            description="Recorded observations will be drawn here by date."
          />
        </SectionCard>
        <SectionCard title="Recent clinical activity">
          <EmptyState
            icon="calendar"
            title="No activity to show"
            description="Recent encounters and updates will be listed here."
          />
        </SectionCard>
      </div>
    </div>
  )
}
