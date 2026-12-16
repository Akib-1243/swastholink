import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Inventory" }

export default function PharmacyInventoryPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Inventory" description="Provider — Inventory." />
      {/* Future implementation (SL-PG-PROVIDER-135): <PharmacyInventoryContent /> */}
    </Container>
  )
}
