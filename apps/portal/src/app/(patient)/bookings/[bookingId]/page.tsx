import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Bookings detail" }

export default function BookingsDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Bookings detail"
        description="Bookings — Bookings detail."
      />
      {/* Future implementation (SL-PG-PORTAL-011): <BookingsDetailContent /> */}
    </Container>
  )
}
