import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Appointments detail" }

export default function AppointmentDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Appointments detail"
        description="Appointments — Appointments detail."
      />
      {/* Future implementation (SL-PG-PORTAL-003): <AppointmentDetailContent /> */}
    </Container>
  )
}
