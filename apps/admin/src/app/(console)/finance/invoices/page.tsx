import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Invoices" }

export default function FinanceInvoicesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Invoices" description="Finance — Invoices." />
      {/* Future implementation (SL-PG-ADMIN-012): <FinanceInvoicesContent /> */}
    </Container>
  )
}
