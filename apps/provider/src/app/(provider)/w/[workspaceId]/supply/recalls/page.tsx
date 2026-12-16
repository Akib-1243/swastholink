import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Recalls" }

export default function SupplyRecallsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Recalls" description="Supply — Recalls." />
      {/* Future implementation (SL-PG-PROVIDER-175): <SupplyRecallsContent /> */}
    </Container>
  )
}
