import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Bookings" }

export default function BookingsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Bookings" description="Manage bookings." />
      {/* Future implementation (SL-PG-PORTAL-010): <BookingsContent /> */}
    </Container>
  )
}
