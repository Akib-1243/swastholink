import { EmptyState } from "@swastholink/ui/components/empty-state"
import { DetailList } from "@/components/shared/detail-list"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"

export function ExchangeDetails({
  exchangeId,
}: {
  readonly exchangeId: string
}) {
  return (
    <div className="space-y-6">
      <SectionCard title="Exchange">
        <DetailList
          items={[
            { label: "Exchange ID", value: exchangeId },
            { label: "Direction" },
            { label: "Processing status" },
            { label: "Created at" },
            { label: "Source system" },
            { label: "Destination system" },
            { label: "Exchange type" },
            { label: "Correlation reference" },
          ]}
        />
      </SectionCard>
      <SectionCard title="Record">
        <PanelTabs
          panels={[
            {
              label: "Payload",
              content: (
                <EmptyState
                  icon="file-text"
                  title="No payload to show"
                  description="The exchanged data will be shown here to people who may see it."
                />
              ),
            },
            {
              label: "Events",
              content: (
                <EmptyState
                  icon="clock"
                  title="No events to show"
                  description="Validation, delivery and processing events will be listed here."
                />
              ),
            },
          ]}
        />
      </SectionCard>
    </div>
  )
}
