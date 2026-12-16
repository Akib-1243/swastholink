import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Payables" }

export default function FinancePayablesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Payables" description="Finance — Payables." />
      {/* Future implementation (SL-PG-PROVIDER-080): <FinancePayablesContent /> */}
    </Container>
  )
}
