import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { FinanceInvoicesView } from "@/features/finance"

export const metadata: Metadata = { title: "Invoices" }

export default function FinanceInvoicesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Invoices"}
        description={"Issued invoices and their settlement state."}
      />
      <QueryProvider>
        <FinanceInvoicesView />
      </QueryProvider>
    </Container>
  )
}
