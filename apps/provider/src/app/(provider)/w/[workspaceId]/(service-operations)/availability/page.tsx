import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Availability" }

export default function AvailabilityPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Availability"
        description="Professional — Availability."
      />
      {/* Future implementation (SL-PG-PROVIDER-019): <AvailabilityContent /> */}
    </Container>
  )
}
