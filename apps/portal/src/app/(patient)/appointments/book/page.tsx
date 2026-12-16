import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Book" }

export default function AppointmentsBookPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Book" description="Appointments — Book." />
      {/* Future implementation (SL-PG-PORTAL-004): <AppointmentsBookContent /> */}
    </Container>
  )
}
