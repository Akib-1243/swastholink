import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { RecordTable } from "@/components/shared/record-table"

export function PatientAccessDetails() {
  return (
    <Card className="rounded-3xl">
      <CardContent>
        <PanelTabs
          panels={[
            {
              label: "Permissions",
              content: (
                <RecordTable
                  label="Access permissions"
                  columns={["Person or team", "Permission", "Scope", "Status"]}
                  empty={
                    <EmptyState
                      icon="lock"
                      title="No permissions to show"
                      description="People and teams with access to this record will be listed here."
                    />
                  }
                />
              ),
            },
            {
              label: "Access history",
              content: (
                <EmptyState
                  icon="clock"
                  title="No access history to show"
                  description="Each time someone opens this record, it will be listed here."
                />
              ),
            },
            {
              label: "Shared records",
              content: (
                <EmptyState
                  icon="file"
                  title="No shared records to show"
                  description="Records the patient shared with this workspace will be listed here."
                />
              ),
            },
          ]}
        />
      </CardContent>
    </Card>
  )
}
