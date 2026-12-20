import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsSynchronizationView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Synchronization" }

export default function IntegrationsSynchronizationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Synchronization"}
        description={"Data synchronization jobs with partner systems."}
      />
      <QueryProvider>
        <IntegrationsSynchronizationView />
      </QueryProvider>
    </Container>
  )
}
