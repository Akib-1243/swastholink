import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Procurement" }

export default function SupplyProcurementPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Procurement" description="Supply — Procurement." />
      {/* Future implementation (SL-PG-PROVIDER-172): <SupplyProcurementContent /> */}
    </Container>
  )
}
