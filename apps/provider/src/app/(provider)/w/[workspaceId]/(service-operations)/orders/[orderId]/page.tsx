import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Orders detail" }

export default function OrdersDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Orders detail" description="Supply — Orders detail." />
      {/* Future implementation (SL-PG-PROVIDER-114): <OrdersDetailContent /> */}
    </Container>
  )
}
