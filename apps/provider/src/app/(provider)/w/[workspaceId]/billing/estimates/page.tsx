import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Estimates" }

export default function BillingEstimatesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Estimates" description="Finance — Estimates." />
      {/* Future implementation (SL-PG-PROVIDER-023): <BillingEstimatesContent /> */}
    </Container>
  )
}
