import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Specialties" }

export default function GovernanceSpecialtiesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Specialties" description="Governance — Specialties." />
      {/* Future implementation (SL-PG-ADMIN-030): <GovernanceSpecialtiesContent /> */}
    </Container>
  )
}
