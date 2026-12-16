import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Immunizations" }

export default function HealthImmunizationsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Immunizations" description="Health — Immunizations." />
      {/* Future implementation (SL-PG-PORTAL-045): <HealthImmunizationsContent /> */}
    </Container>
  )
}
