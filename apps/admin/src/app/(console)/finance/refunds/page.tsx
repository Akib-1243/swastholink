import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { FinanceRefundsView } from "@/features/finance"

export const metadata: Metadata = { title: "Refunds" }

export default function FinanceRefundsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Refunds"}
        description={"Refund requests and their decision."}
      />
      <QueryProvider>
        <FinanceRefundsView />
      </QueryProvider>
    </Container>
  )
}
