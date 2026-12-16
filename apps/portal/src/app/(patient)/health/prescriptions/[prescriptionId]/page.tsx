import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Prescriptions detail" }

export default function HealthPrescriptionDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Prescriptions detail"
        description="Health — Prescriptions detail."
      />
      {/* Future implementation (SL-PG-PORTAL-054): <HealthPrescriptionDetailContent /> */}
    </Container>
  )
}
