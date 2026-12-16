import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Purchase Orders detail" }

export default function SupplyPurchaseOrdersDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Purchase Orders detail"
        description="Supply — Purchase Orders detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-174): <SupplyPurchaseOrdersDetailContent /> */}
    </Container>
  )
}
