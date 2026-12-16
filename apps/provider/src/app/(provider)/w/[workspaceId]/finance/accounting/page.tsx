import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Accounting" }

export default function FinanceAccountingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Accounting" description="Finance — Accounting." />
      {/* Future implementation (SL-PG-PROVIDER-075): <FinanceAccountingContent /> */}
    </Container>
  )
}
