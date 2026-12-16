import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Receivables" }

export default function FinanceReceivablesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Receivables" description="Finance — Receivables." />
      {/* Future implementation (SL-PG-PROVIDER-082): <FinanceReceivablesContent /> */}
    </Container>
  )
}
