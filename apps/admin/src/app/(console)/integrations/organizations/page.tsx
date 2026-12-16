import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Organizations" }

export default function IntegrationsOrganizationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Organizations"
        description="Interoperability — Organizations."
      />
      {/* Future implementation (SL-PG-ADMIN-040): <IntegrationsOrganizationsContent /> */}
    </Container>
  )
}
