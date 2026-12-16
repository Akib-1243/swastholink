import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Reservations" }

export default function ReservationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Reservations" description="Access — Reservations." />
      {/* Future implementation (SL-PG-PROVIDER-148): <ReservationsContent /> */}
    </Container>
  )
}
