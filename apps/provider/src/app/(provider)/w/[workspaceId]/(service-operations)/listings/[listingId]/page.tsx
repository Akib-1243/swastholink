import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Listings detail" }

export default function ListingsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Listings detail"
        description="Access — Listings detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-107): <ListingsDetailContent /> */}
    </Container>
  )
}
