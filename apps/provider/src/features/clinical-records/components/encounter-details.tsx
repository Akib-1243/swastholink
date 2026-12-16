import { EmptyState } from "@swastholink/ui/components/empty-state"
import { DetailList } from "@/components/shared/detail-list"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"

export function EncounterDetails({
  encounterId,
}: {
  readonly encounterId: string
}) {
  return (
    <div className="space-y-6">
      <SectionCard title="Encounter">
        <DetailList
          items={[
            { label: "Encounter reference", value: encounterId },
            { label: "Patient" },
            { label: "Visit date" },
            { label: "Record status" },
          ]}
        />
      </SectionCard>
      <SectionCard title="Visit record">
        <PanelTabs
          panels={[
            {
              label: "Overview",
              content: (
                <DetailList
                  items={[
                    { label: "Visit summary" },
                    { label: "Care team" },
                    { label: "Start time" },
                    { label: "End time" },
                    { label: "Duration" },
                    { label: "Clinical status" },
                  ]}
                />
              ),
            },
            {
              label: "Clinical notes",
              content: (
                <EmptyState
                  icon="file-text"
                  title="No notes to show"
                  description="Notes from this encounter will be listed here."
                />
              ),
            },
            {
              label: "Diagnoses",
              content: (
                <EmptyState
                  icon="clipboard-check"
                  title="No diagnoses to show"
                  description="Diagnoses from this encounter will be listed here."
                />
              ),
            },
            {
              label: "Observations",
              content: (
                <EmptyState
                  icon="activity"
                  title="No observations to show"
                  description="Vital signs and other measurements from this encounter will be listed here."
                />
              ),
            },
          ]}
        />
      </SectionCard>
    </div>
  )
}
