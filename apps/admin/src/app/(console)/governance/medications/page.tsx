import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Medications" }

export default function GovernanceMedicationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Medications" description="Governance — Medications." />
      {/* Future implementation (SL-PG-ADMIN-022): <GovernanceMedicationsContent /> */}
    </Container>
  )
}
