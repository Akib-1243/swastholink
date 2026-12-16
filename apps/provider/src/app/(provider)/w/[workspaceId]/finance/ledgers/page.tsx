import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Ledgers" }

export default function FinanceLedgersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Ledgers" description="Finance — Ledgers." />
      {/* Future implementation (SL-PG-PROVIDER-079): <FinanceLedgersContent /> */}
    </Container>
  )
}
