import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Offerings detail" }

export default function OfferingsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Offerings detail"
        description="Access — Offerings detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-112): <OfferingsDetailContent /> */}
    </Container>
  )
}
