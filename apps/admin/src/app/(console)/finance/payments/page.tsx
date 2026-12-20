import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { FinancePaymentsView } from "@/features/finance"

export const metadata: Metadata = { title: "Payments" }

export default function FinancePaymentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Payments"}
        description={"Incoming and outgoing platform payments."}
      />
      <QueryProvider>
        <FinancePaymentsView />
      </QueryProvider>
    </Container>
  )
}
