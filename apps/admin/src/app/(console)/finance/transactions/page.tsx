import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { FinanceTransactionsView } from "@/features/finance"

export const metadata: Metadata = { title: "Transactions" }

export default function FinanceTransactionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Transactions"}
        description={"Ledger entries posted across the platform."}
      />
      <QueryProvider>
        <FinanceTransactionsView />
      </QueryProvider>
    </Container>
  )
}
