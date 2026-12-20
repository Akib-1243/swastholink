import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsTransactionsView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Transactions" }

export default function IntegrationsTransactionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Transactions"}
        description={"Records exchanged with partner systems."}
      />
      <QueryProvider>
        <IntegrationsTransactionsView />
      </QueryProvider>
    </Container>
  )
}
