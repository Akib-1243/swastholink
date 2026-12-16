import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Telemedicine" }

export default function HealthcareTelemedicinePage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Telemedicine"
        description="Discovery — Telemedicine."
      />
      {/* Future implementation (SL-PG-PORTAL-066): <HealthcareTelemedicineContent /> */}
    </Container>
  )
}
