import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Bookings" }

export default function BookingsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Bookings" description="Access — Bookings." />
      {/* Future implementation (SL-PG-PROVIDER-028): <BookingsContent /> */}
    </Container>
  )
}
