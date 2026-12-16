import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Billing" }

export default function BillingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Billing" description="Finance — Billing." />
      {/* Future implementation (SL-PG-PROVIDER-021): <BillingContent /> */}
    </Container>
  )
}
