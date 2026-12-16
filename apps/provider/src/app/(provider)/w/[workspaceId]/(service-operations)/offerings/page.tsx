import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Offerings" }

export default function OfferingsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Offerings" description="Access — Offerings." />
      {/* Future implementation (SL-PG-PROVIDER-111): <OfferingsContent /> */}
    </Container>
  )
}
