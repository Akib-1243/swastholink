import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Transfers" }

export default function SupplyTransfersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Transfers" description="Supply — Transfers." />
      {/* Future implementation (SL-PG-PROVIDER-180): <SupplyTransfersContent /> */}
    </Container>
  )
}
