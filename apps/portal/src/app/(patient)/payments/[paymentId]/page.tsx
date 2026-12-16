import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Payments detail" }

export default function PaymentsDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Payments detail"
        description="Billing — Payments detail."
      />
      {/* Future implementation (SL-PG-PORTAL-078): <PaymentsDetailContent /> */}
    </Container>
  )
}
