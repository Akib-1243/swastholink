import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Compliance" }

export default function GovernanceCompliancePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Compliance" description="Governance — Compliance." />
      {/* Future implementation (SL-PG-ADMIN-019): <GovernanceComplianceContent /> */}
    </Container>
  )
}
