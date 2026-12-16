import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Assurance" }

export default function GovernanceAssurancePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Assurance" description="Governance — Assurance." />
      {/* Future implementation (SL-PG-ADMIN-018): <GovernanceAssuranceContent /> */}
    </Container>
  )
}
