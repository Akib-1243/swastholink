import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Pricing" }

export default function BillingPricingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Pricing" description="Finance — Pricing." />
      {/* Future implementation (SL-PG-PROVIDER-026): <BillingPricingContent /> */}
    </Container>
  )
}
