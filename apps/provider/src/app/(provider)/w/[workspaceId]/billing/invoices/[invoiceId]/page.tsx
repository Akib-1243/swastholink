import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Invoices detail" }

export default function BillingInvoicesDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Invoices detail"
        description="Finance — Invoices detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-025): <BillingInvoicesDetailContent /> */}
    </Container>
  )
}
