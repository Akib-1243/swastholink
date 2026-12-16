import { EmptyState } from "@swastholink/ui/components/empty-state"
import { DetailList } from "@/components/shared/detail-list"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"
import { orderSteps } from "../utils/order-steps"

export function DiagnosticOrderDetails({
  orderId,
}: {
  readonly orderId: string
}) {
  return (
    <div className="space-y-6">
      <SectionCard title="Order">
        <DetailList
          items={[
            { label: "Order reference", value: orderId },
            { label: "Patient" },
            { label: "Requested date" },
            { label: "Test category" },
            { label: "Ordering clinician" },
            { label: "Priority" },
            { label: "Specimen" },
            { label: "Status" },
          ]}
        />
      </SectionCard>
      <SectionCard title="Progress">
        <PanelTabs
          panels={[
            {
              label: "Workflow",
              content: (
                <DetailList items={orderSteps.map((label) => ({ label }))} />
              ),
            },
            {
              label: "Specimen",
              content: (
                <EmptyState
                  icon="test-tube"
                  title="No specimen to show"
                  description="Specimen type, collection and handling will be shown here."
                />
              ),
            },
            {
              label: "Results",
              content: (
                <EmptyState
                  icon="activity"
                  title="No results to show"
                  description="Results for this order will be listed here."
                />
              ),
            },
          ]}
        />
      </SectionCard>
    </div>
  )
}
