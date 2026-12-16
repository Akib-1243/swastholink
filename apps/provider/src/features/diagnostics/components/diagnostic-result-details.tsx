import { EmptyState } from "@swastholink/ui/components/empty-state"
import { DetailList } from "@/components/shared/detail-list"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"

export function DiagnosticResultDetails({
  resultId,
}: {
  readonly resultId: string
}) {
  return (
    <div className="space-y-6">
      <SectionCard title="Result">
        <DetailList
          items={[
            { label: "Result reference", value: resultId },
            { label: "Patient" },
            { label: "Test date" },
            { label: "Result status" },
            { label: "Verification" },
            { label: "Interpretation" },
          ]}
        />
      </SectionCard>
      <SectionCard title="Review">
        <PanelTabs
          panels={[
            {
              label: "Findings",
              content: (
                <EmptyState
                  icon="microscope"
                  title="No findings to show"
                  description="Individual test findings will be listed here."
                />
              ),
            },
            {
              label: "Reference ranges",
              content: (
                <EmptyState
                  icon="gauge"
                  title="No reference ranges to show"
                  description="Reference intervals and units will be listed here."
                />
              ),
            },
            {
              label: "Review history",
              content: (
                <EmptyState
                  icon="history"
                  title="No reviews to show"
                  description="Verification and review events will be listed here."
                />
              ),
            },
          ]}
        />
      </SectionCard>
    </div>
  )
}
