import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Synchronization" }

export default function IntegrationsSynchronizationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Synchronization"
        description="Interoperability — Synchronization."
      />
      {/* Future implementation (SL-PG-ADMIN-042): <IntegrationsSynchronizationContent /> */}
    </Container>
  )
}
