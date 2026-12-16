import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Countries" }

export default function GovernanceCountriesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Countries" description="Governance — Countries." />
      {/* Future implementation (SL-PG-ADMIN-020): <GovernanceCountriesContent /> */}
    </Container>
  )
}
