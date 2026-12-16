import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Professions" }

export default function GovernanceProfessionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Professions" description="Governance — Professions." />
      {/* Future implementation (SL-PG-ADMIN-026): <GovernanceProfessionsContent /> */}
    </Container>
  )
}
