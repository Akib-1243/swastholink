import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Warehouses" }

export default function SupplyWarehousesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Warehouses" description="Supply — Warehouses." />
      {/* Future implementation (SL-PG-PROVIDER-181): <SupplyWarehousesContent /> */}
    </Container>
  )
}
