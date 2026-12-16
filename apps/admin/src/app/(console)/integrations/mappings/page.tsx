import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Mappings" }

export default function IntegrationsMappingsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Mappings" description="Interoperability — Mappings." />
      {/* Future implementation (SL-PG-ADMIN-038): <IntegrationsMappingsContent /> */}
    </Container>
  )
}
