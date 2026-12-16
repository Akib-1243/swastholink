import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Refunds" }

export default function FinanceRefundsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Refunds" description="Finance — Refunds." />
      {/* Future implementation (SL-PG-PROVIDER-084): <FinanceRefundsContent /> */}
    </Container>
  )
}
