import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Orders" }

export default function OrdersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Orders" description="Supply — Orders." />
      {/* Future implementation (SL-PG-PROVIDER-113): <OrdersContent /> */}
    </Container>
  )
}
