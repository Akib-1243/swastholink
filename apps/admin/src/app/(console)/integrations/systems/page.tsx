import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsSystemsView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Systems" }

export default function IntegrationsSystemsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Systems"}
        description={"External systems registered for exchange."}
      />
      <QueryProvider>
        <IntegrationsSystemsView />
      </QueryProvider>
    </Container>
  )
}
