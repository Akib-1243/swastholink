import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Integrations" }

export default function IntegrationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Integrations"
        description="Interoperability — Integrations."
      />
      {/* Future implementation (SL-PG-ADMIN-032): <IntegrationsContent /> */}
    </Container>
  )
}
