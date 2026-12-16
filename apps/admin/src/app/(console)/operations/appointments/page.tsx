import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Appointments" }

export default function OperationsAppointmentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Appointments"
        description="Operations — Appointments."
      />
      {/* Future implementation (SL-PG-ADMIN-048): <OperationsAppointmentsContent /> */}
    </Container>
  )
}
