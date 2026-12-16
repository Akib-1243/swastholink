import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Batches" }

export default function SupplyBatchesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Batches" description="Supply — Batches." />
      {/* Future implementation (SL-PG-PROVIDER-168): <SupplyBatchesContent /> */}
    </Container>
  )
}
