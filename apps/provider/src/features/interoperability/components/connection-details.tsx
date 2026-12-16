import { EmptyState } from "@swastholink/ui/components/empty-state"
import { DetailList } from "@/components/shared/detail-list"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"

export function ConnectionDetails({
  connectionId,
}: {
  readonly connectionId: string
}) {
  return (
    <div className="space-y-6">
      <SectionCard title="Connection">
        <DetailList
          items={[
            { label: "Connection ID", value: connectionId },
            { label: "External service" },
            { label: "Connection state" },
            { label: "Last successful exchange" },
          ]}
        />
      </SectionCard>
      <SectionCard title="Setup and activity">
        <PanelTabs
          panels={[
            {
              label: "Configuration",
              content: (
                <ol className="list-decimal space-y-2 pl-5">
                  <li>Confirm the provider endpoint.</li>
                  <li>Set up the credentials on the server.</li>
                  <li>Define which data the connection may exchange.</li>
                  <li>Run a connection test.</li>
                </ol>
              ),
            },
            {
              label: "Permissions",
              content: (
                <DetailList
                  items={[
                    { label: "Patient information" },
                    { label: "Clinical records" },
                    { label: "Diagnostic results" },
                    { label: "Documents" },
                    { label: "Appointment data" },
                  ]}
                />
              ),
            },
            {
              label: "Activity",
              content: (
                <EmptyState
                  icon="activity"
                  title="No activity to show"
                  description="Events on this connection will be listed here."
                />
              ),
            },
          ]}
        />
      </SectionCard>
    </div>
  )
}
