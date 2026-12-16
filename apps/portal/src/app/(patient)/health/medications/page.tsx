import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Medications" }

export default function HealthMedicationsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Medications" description="Health — Medications." />
      {/* Future implementation (SL-PG-PORTAL-049): <HealthMedicationsContent /> */}
    </Container>
  )
}
