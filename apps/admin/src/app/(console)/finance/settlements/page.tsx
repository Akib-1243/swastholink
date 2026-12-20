import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { FinanceSettlementsView } from "@/features/finance"

export const metadata: Metadata = { title: "Settlements" }

export default function FinanceSettlementsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Settlements"}
        description={"Settlement batches and their reconciliation."}
      />
      <QueryProvider>
        <FinanceSettlementsView />
      </QueryProvider>
    </Container>
  )
}
