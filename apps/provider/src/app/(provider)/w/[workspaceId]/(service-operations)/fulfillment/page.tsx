import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Fulfillment" }

export default function FulfillmentPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Fulfillment" description="Supply — Fulfillment." />
      {/* Future implementation (SL-PG-PROVIDER-086): <FulfillmentContent /> */}
    </Container>
  )
}
