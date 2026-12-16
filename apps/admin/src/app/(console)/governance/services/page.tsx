import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Services" }

export default function GovernanceServicesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Services" description="Governance — Services." />
      {/* Future implementation (SL-PG-ADMIN-029): <GovernanceServicesContent /> */}
    </Container>
  )
}
