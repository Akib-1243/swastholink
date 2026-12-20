import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsConnectionsView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Connections" }

export default function IntegrationsConnectionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Connections"}
        description={"Connections to partner systems and their state."}
      />
      <QueryProvider>
        <IntegrationsConnectionsView />
      </QueryProvider>
    </Container>
  )
}
