import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Risks" }

export default function GovernanceRisksPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Risks" description="Governance — Risks." />
      {/* Future implementation (SL-PG-ADMIN-028): <GovernanceRisksContent /> */}
    </Container>
  )
}
