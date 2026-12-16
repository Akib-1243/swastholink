import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Telemedicine" }

export default function OperationsTelemedicinePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Telemedicine"
        description="Operations — Telemedicine."
      />
      {/* Future implementation (SL-PG-ADMIN-054): <OperationsTelemedicineContent /> */}
    </Container>
  )
}
