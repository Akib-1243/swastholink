import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Finance" }

export default function FinancePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Finance" description="Manage finance." />
      {/* Future implementation (SL-PG-PROVIDER-074): <FinanceContent /> */}
    </Container>
  )
}
