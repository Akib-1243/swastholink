import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Organization Types" }

export default function GovernanceOrganizationTypesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Organization Types"
        description="Governance — Organization Types."
      />
      {/* Future implementation (SL-PG-ADMIN-023): <GovernanceOrganizationTypesContent /> */}
    </Container>
  )
}
