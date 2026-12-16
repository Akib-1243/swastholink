import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Upcoming" }

export default function AppointmentsUpcomingPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Upcoming" description="Appointments — Upcoming." />
      {/* Future implementation (SL-PG-PORTAL-006): <AppointmentsUpcomingContent /> */}
    </Container>
  )
}
