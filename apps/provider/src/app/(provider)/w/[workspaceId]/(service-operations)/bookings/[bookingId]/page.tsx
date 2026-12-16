import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Bookings detail" }

export default function BookingsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Bookings detail"
        description="Access — Bookings detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-029): <BookingsDetailContent /> */}
    </Container>
  )
}
