import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Orders" }

export default function OrdersPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Orders" description="Manage orders." />
      {/* Future implementation (SL-PG-PORTAL-075): <OrdersContent /> */}
    </Container>
  )
}
