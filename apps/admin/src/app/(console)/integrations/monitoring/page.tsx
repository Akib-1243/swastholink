import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsMonitoringView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Monitoring" }

export default function IntegrationsMonitoringPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Monitoring"}
        description={"Synchronization runs across connected systems."}
      />
      <QueryProvider>
        <IntegrationsMonitoringView />
      </QueryProvider>
    </Container>
  )
}
