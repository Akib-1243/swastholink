import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Payments" }

export default function FinancePaymentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Payments" description="Finance — Payments." />
      {/* Future implementation (SL-PG-PROVIDER-081): <FinancePaymentsContent /> */}
    </Container>
  )
}
