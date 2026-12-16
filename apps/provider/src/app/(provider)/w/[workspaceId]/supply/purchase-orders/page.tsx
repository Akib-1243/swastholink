import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Purchase Orders" }

export default function SupplyPurchaseOrdersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Purchase Orders"
        description="Supply — Purchase Orders."
      />
      {/* Future implementation (SL-PG-PROVIDER-173): <SupplyPurchaseOrdersContent /> */}
    </Container>
  )
}
