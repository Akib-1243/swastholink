import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Past" }

export default function AppointmentsPastPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Past" description="Appointments — Past." />
      {/* Future implementation (SL-PG-PORTAL-005): <AppointmentsPastContent /> */}
    </Container>
  )
}
