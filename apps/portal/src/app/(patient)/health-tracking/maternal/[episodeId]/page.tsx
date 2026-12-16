import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Maternal detail" }

export default function HealthTrackingMaternalDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Maternal detail"
        description="Health — Maternal detail."
      />
      {/* Future implementation (SL-PG-PORTAL-031): <HealthTrackingMaternalDetailContent /> */}
    </Container>
  )
}
