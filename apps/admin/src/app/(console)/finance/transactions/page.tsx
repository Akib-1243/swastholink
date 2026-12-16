import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Transactions" }

export default function FinanceTransactionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Transactions" description="Finance — Transactions." />
      {/* Future implementation (SL-PG-ADMIN-016): <FinanceTransactionsContent /> */}
    </Container>
  )
}
