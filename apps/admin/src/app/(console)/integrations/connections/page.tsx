import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Connections" }

export default function IntegrationsConnectionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Connections"
        description="Interoperability — Connections."
      />
      {/* Future implementation (SL-PG-ADMIN-033): <IntegrationsConnectionsContent /> */}
    </Container>
  )
}
