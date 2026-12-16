import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "New" }

export default function BookingsNewPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="New" description="Bookings — New." />
      {/* Future implementation (SL-PG-PORTAL-012): <BookingsNewContent /> */}
    </Container>
  )
}
